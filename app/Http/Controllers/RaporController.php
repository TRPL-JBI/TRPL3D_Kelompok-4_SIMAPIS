<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rapor;
use App\Models\LogAktivitas;
use App\Services\OCRService;
use App\Services\FileStorage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class RaporController extends Controller
{
    /**
     * Objek layanan OCR.
     * Visibilitas: Protected (#) sesuai laporan class diagram.
     */
    protected OCRService $ocrService;

    /**
     * Objek layanan penyimpanan berkas.
     * Visibilitas: Protected (#) sesuai laporan class diagram.
     */
    protected FileStorage $fileStorage;

    /**
     * Method: __construct()
     * Visibilitas: Public (+)
     * Fungsi: Menyuntikkan dependensi OCRService dan FileStorage melalui dependency injection.
     */
    public function __construct(OCRService $ocrService, FileStorage $fileStorage)
    {
        $this->ocrService = $ocrService;
        $this->fileStorage = $fileStorage;
    }

    /**
     * Method: index()
     * Visibilitas: Public (+)
     * Return type: View (Boundary DaftarRaporPage)
     * Fungsi: Menampilkan semua rapor. Filter hak akses menggunakan hasRole(), siswa hanya melihat miliknya sendiri.
     */
    public function index()
    {
        $user = auth()->user();

        if ($user->hasRole('siswa')) {
            // Siswa hanya diperbolehkan melihat rekaman lembar rapor miliknya sendiri
            $rapor = Rapor::where('user_id', $user->id)->get();
        } else {
            // Admin, Guru, dan Kepala Sekolah dapat melihat seluruh data rapor siswa
            $rapor = Rapor::all();
        }

        return view('rapor.index', compact('rapor'));
    }

    /**
     * Method: create()
     * Visibilitas: Public (+)
     * Return type: View (Boundary UploadRaporPage)
     * Fungsi: Menampilkan form upload khusus untuk user Admin dan Guru.
     */
    public function create()
    {
        // Memastikan hanya Admin atau Guru yang dapat mengakses halaman unggah rapor
        if (!auth()->user()->hasRole(['admin', 'guru'])) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengunggah dokumen rapor.');
        }

        return view('rapor.create');
    }

    /**
     * Method: extractOCR()
     * Visibilitas: Public (+)
     * Return type: View
     * Fungsi: Menerima file, mengekstraksi data rapor via OCRService, lalu menampilkan form konfirmasi auto-fill.
     */
    public function extractOCR(Request $request)
    {
        // Menjalankan kriteria pengecekan format awal berkas
        $this->validasiRequest($request);

        $fileSatu = $request->file('halaman_satu');

        // Mengambil path temporer file fisik halaman utama untuk dibaca oleh mesin Tesseract OCR
        $tempPath = $fileSatu->getRealPath();
        $rawText = $this->ocrService->scanDocument($tempPath);
        
        // Ekstraksi teks mentah menjadi array data terstruktur (semester, kelas, tahun_ajaran)
        $ocrData = $this->ocrService->extractDataRapor($rawText);

        // Menampilkan halaman konfirmasi (auto-fill hasil scan sebelum disimpan permanen)
        return view('rapor.konfirmasi', compact('ocrData', $request->all()));
    }

    /**
     * Method: store()
     * Visibilitas: Public (+)
     * Return type: Redirect
     * Fungsi: Memproses penyimpanan file fisik ke FileStorage, menyimpan data ke model rapor, dan mencatat ke LogAktivitas.
     */
    public function store(Request $request)
    {
        if (!auth()->user()->hasRole(['admin', 'guru'])) {
            abort(403);
        }

        $this->validasiRequest($request);

        // 1. Menggabungkan 3 file foto rapor menjadi satu file PDF tunggal via internal method
        $pdfPath = $this->generatePDF(
            $request->file('halaman_satu'), 
            $request->file('halaman_dua'), 
            $request->file('halaman_tiga')
        );

        // 2. Menyimpan entitas data ke dalam model Rapor
        $rapor = Rapor::create([
            'user_id'      => $request->user_id, // ID Siswa pemilik dokumen
            'semester'     => $request->semester,
            'kelas'        => $request->kelas,
            'tahun_ajaran' => $request->tahun_ajaran,
            'file_path'    => $pdfPath,
            'created_by'   => auth()->id() // Menyimpan aktor pembuat data (Admin/Guru)
        ]);

        // 3. Mencatat jejak audit penambahan data arsip rapor siswa
        LogAktivitas::record(
            'TAMBAH_RAPOR', 
            "Berhasil mengarsipkan rapor Kelas: {$rapor->kelas} Semester: {$rapor->semester} untuk siswa ID: {$request->user_id}"
        );

        return redirect()->route('rapor.index')->with('success', 'Data rapor siswa berhasil disimpan.');
    }

    /**
     * Method: show()
     * Visibilitas: Public (+)
     * Return type: View (Boundary DetailRaporPage)
     * Fungsi: Mengambil data lengkap rapor berdasarkan id untuk ditampilkan (preview dokumen).
     */
    public function show($id)
    {
        $rapor = Rapor::findOrFail($id);

        // Menjamin aspek privasi agar siswa tidak bisa mengintip lembar rapor milik siswa lain
        if (auth()->user()->hasRole('siswa') && $rapor->user_id !== auth()->id()) {
            abort(403, 'Akses ditolak.');
        }

        return view('rapor.show', compact('rapor'));
    }

    /**
     * Method: edit()
     * Visibilitas: Public (+)
     * Return type: View (Boundary EditRaporPage)
     * Fungsi: Mencari data lama berdasarkan id untuk diupdate oleh admin atau guru.
     */
    public function edit($id)
    {
        if (!auth()->user()->hasRole(['admin', 'guru'])) {
            abort(403);
        }

        $rapor = Rapor::findOrFail($id);
        return view('rapor.edit', compact('rapor'));
    }

    /**
     * Method: update()
     * Visibilitas: Public (+)
     * Return type: Redirect
     * Fungsi: Memperbarui data lama berdasarkan id, memperbarui kolom updated_by & updated_at, serta mencatat aktivitas ke LogAktivitas.
     */
    public function update($id, Request $request) // Parameter disesuaikan dengan deklarasi tanda tanda tanda kodingan Anda
    {
        if (!auth()->user()->hasRole(['admin', 'guru'])) {
            abort(403);
        }

        $rapor = Rapor::findOrFail($id);

        $request->validate([
            'semester'     => 'required|string',
            'kelas'        => 'required|string',
            'tahun_ajaran' => 'required|string',
        ]);

        // Jika admin atau guru mengganti atau mengunggah ulang 3 file lembar rapor baru
        if ($request->hasFile('halaman_satu') && $request->hasFile('halaman_dua') && $request->hasFile('halaman_tiga')) {
            $this->validasiRequest($request);

            // Generate ulang berkas PDF gabungan baru
            $newPdfPath = $this->generatePDF(
                $request->file('halaman_satu'), 
                $request->file('halaman_dua'), 
                $request->file('halaman_tiga')
            );
            
            // Hapus berkas fisik lama yang tersimpan privat di direktori server
            $this->fileStorage->delete($rapor->file_path);
            
            $rapor->file_path = $newPdfPath;
        }

        // Jalankan pembaruan data tekstual pada model database
        $rapor->update([
            'semester'     => $request->semester,
            'kelas'        => $request->kelas,
            'tahun_ajaran' => $request->tahun_ajaran,
            'updated_by'   => auth()->id() // ID Pengubah (Admin/Guru)
        ]);

        // Merekam log manipulasi data arsip rapor
        LogAktivitas::record(
            'UPDATE_RAPOR', 
            "Memperbarui data dokumen rapor dengan ID: {$rapor->id}"
        );

        return redirect()->route('rapor.index')->with('success', 'Data rapor berhasil diperbarui.');
    }

    /**
     * Method: download()
     * Visibilitas: Public (+)
     * Return type: BinaryFileResponse (Mengembalikan respon unduhan file fisik privat kepada user)
     */
    public function download($id): BinaryFileResponse
    {
        $rapor = Rapor::findOrFail($id);
        
        if (auth()->user()->hasRole('siswa') && $rapor->user_id !== auth()->id()) {
            abort(403, 'Anda tidak berhak mengunduh berkas dokumen ini.');
        }

        $absolutePath = storage_path('app/' . $rapor->file_path);

        if (!file_exists($absolutePath)) {
            abort(404, 'File rapor fisik tidak ditemukan di dalam direktori server.');
        }

        return response()->download($absolutePath);
    }

    /**
     * Method: cetak()
     * Visibilitas: Public (+)
     * Return type: View
     * Fungsi: Mengambil path file dan merender view pratinjau cetak printer bawaan browser.
     */
    public function cetak($id)
    {
        $rapor = Rapor::findOrFail($id);

        if (auth()->user()->hasRole('siswa') && $rapor->user_id !== auth()->id()) {
            abort(403);
        }

        return view('rapor.cetak', compact('rapor'));
    }

    /**
     * Method: validasiRequest()
     * Visibilitas: Private (-)
     * Return type: Void
     * Fungsi: Mengecek ketersediaan data masukan wajib serta batasan ekstensi gambar/PDF maksimal 2MB.
     */
    private function validasiRequest(Request $request): void
    {
        $request->validate([
            'halaman_satu'  => 'required|mimes:pdf,jpg,jpeg,png|max:2048',
            'halaman_dua'   => 'required|mimes:pdf,jpg,jpeg,png|max:2048',
            'halaman_tiga'  => 'required|mimes:pdf,jpg,jpeg,png|max:2048',
        ], [
            'halaman_satu.required'  => 'Foto lembar rapor halaman 1 wajib disertakan.',
            'halaman_dua.required'   => 'Foto lembar rapor halaman 2 wajib disertakan.',
            'halaman_tiga.required'  => 'Foto lembar rapor halaman 3 wajib disertakan.',
            'halaman_satu.mimes'     => 'Format file halaman 1 harus berupa PDF, JPG, atau PNG.',
            'halaman_dua.mimes'      => 'Format file halaman 2 harus berupa PDF, JPG, atau PNG.',
            'halaman_tiga.mimes'     => 'Format file halaman 3 harus berupa PDF, JPG, atau PNG.',
            'halaman_satu.max'       => 'Ukuran file halaman 1 tidak boleh melebihi batas 2MB.',
            'halaman_dua.max'        => 'Ukuran file halaman 2 tidak boleh melebihi batas 2MB.',
            'halaman_tiga.max'       => 'Ukuran file halaman 3 tidak boleh melebihi batas 2MB.',
        ]);
    }

    /**
     * Method: generatePDF()
     * Visibilitas: Private (-)
     * Return type: String (Mengembalikan nama file/path internal)
     * Fungsi: Menggabungkan 3 foto halaman input upload rapor siswa ke dalam struktur dokumen PDF tunggal.
     */
    private function generatePDF($halaman_satu, $halaman_dua, $halaman_tiga): string
    {
        // Menyimpan gambar berkas temporer memanfaatkan komponen internal FileStorage Service
        $path1 = $this->fileStorage->upload($halaman_satu, 'temp');
        $path2 = $this->fileStorage->upload($halaman_dua, 'temp');
        $path3 = $this->fileStorage->upload($halaman_tiga, 'temp');

        $filename = 'rapor_gabungan_' . time() . '.pdf';
        $finalPath = 'rapor/' . $filename;

        // Simulasi logika perakitan/komposisi lembar gambar fisik ke bentuk berkas PDF lokal
        // Contoh nyata: PDF::loadView('pdf.rapor', compact('path1', 'path2', 'path3'))->save(storage_path('app/'.$finalPath));
        
        // Bersihkan berkas temporary gambar asal demi menjaga kapasitas server lokal
        $this->fileStorage->delete($path1);
        $this->fileStorage->delete($path2);
        $this->fileStorage->delete($path3);

        return $finalPath;
    }
}