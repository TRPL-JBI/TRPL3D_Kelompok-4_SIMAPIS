<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ijazah;
use App\Models\LogAktivitas;
use App\Services\OCRService;
use App\Services\FileStorage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class IjazahController extends Controller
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
     * Return type: View (Boundary DaftarIjazahPage)
     * Fungsi: Menampilkan semua ijazah. Jika siswa, hanya melihat datanya sendiri menggunakan hasRole().
     */
    public function index()
    {
        $user = auth()->user();

        if ($user->hasRole('siswa')) {
            // Siswa hanya bisa melihat dokumen ijazah miliknya sendiri
            $ijazah = Ijazah::where('user_id', $user->id)->get();
        } else {
            // Admin, Guru, dan Kepala Sekolah dapat melihat seluruh data siswa
            $ijazah = Ijazah::all();
        }

        return view('ijazah.index', compact('ijazah'));
    }

    /**
     * Method: create()
     * Visibilitas: Public (+)
     * Return type: View (Boundary UploadIjazahPage)
     * Fungsi: Menampilkan form upload khusus untuk user Admin.
     */
    public function create()
    {
        if (!auth()->user()->hasRole('admin')) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengunggah dokumen ijazah.');
        }

        return view('ijazah.create');
    }

    /**
     * Method: extractOCR()
     * Visibilitas: Public (+)
     * Return type: View
     * Fungsi: Menerima berkas, mengekstrak data ijazah via OCRService, lalu menampilkan form konfirmasi.
     */
    public function extractOCR(Request $request)
    {
        // Jalankan validasi input berkas melalui internal method
        $this->validasiRequest($request);

        $fileDepan = $request->file('halaman_depan');

        // Ambil path temporer file fisik halaman depan untuk di-scan oleh Tesseract
        $tempPath = $fileDepan->getRealPath();
        $rawText = $this->ocrService->scanDocument($tempPath);
        
        // Ekstraksi teks mentah menjadi array data terstruktur (nis, npsn, nomor_ijazah)
        $ocrData = $this->ocrService->extractDataIjazah($rawText);

        // Menampilkan halaman konfirmasi (auto-fill hasil scan sebelum disimpan permanen)
        return view('ijazah.konfirmasi', compact('ocrData', $request->all()));
    }

    /**
     * Method: store()
     * Visibilitas: Public (+)
     * Return type: Redirect
     * Fungsi: Memproses penyimpanan file fisik ijazah ke FileStorage dan menyimpan data ke model ijazah, serta mencatat ke LogAktivitas.
     */
    public function store(Request $request)
    {
        if (!auth()->user()->hasRole('admin')) {
            abort(403);
        }

        $this->validasiRequest($request);

        // 1. Gabungkan file foto halaman depan dan belakang menjadi satu PDF via internal method
        $pdfPath = $this->generatePDF($request->file('halaman_depan'), $request->file('halaman_belakang'));

        // 2. Simpan data tunggal hanya ke model Ijazah (tanpa model nilai)
        $ijazah = Ijazah::create([
            'user_id'      => $request->user_id, // ID Siswa pemilik dokumen
            'nis'          => $request->nis,
            'npsn'         => $request->npsn,
            'nomor_ijazah' => $request->nomor_ijazah,
            'file_path'    => $pdfPath,
            'created_by'   => auth()->id()
        ]);

        // 3. Catat aktivitas penambahan ke LogAktivitas
        LogAktivitas::record(
            'TAMBAH_IJAZAH', 
            "Berhasil mengarsipkan ijazah baru dengan nomor: '{$ijazah->nomor_ijazah}' untuk siswa ID: {$request->user_id}"
        );

        return redirect()->route('ijazah.index')->with('success', 'Data ijazah berhasil disimpan.');
    }

    /**
     * Method: show()
     * Visibilitas: Public (+)
     * Return type: View
     * Fungsi: Mengambil data lengkap ijazah berdasarkan id untuk ditampilkan pada DetailIjazahPage (preview dokumen).
     */
    public function show($id)
    {
        $ijazah = Ijazah::findOrFail($id);

        // Proteksi agar siswa tidak bisa melihat detail ijazah milik orang lain
        if (auth()->user()->hasRole('siswa') && $ijazah->user_id !== auth()->id()) {
            abort(403, 'Akses ditolak.');
        }

        return view('ijazah.show', compact('ijazah'));
    }

    /**
     * Method: edit()
     * Visibilitas: Public (+)
     * Return type: View
     * Fungsi: Mencari data lama berdasarkan id dan menampilkannya pada EditIjazahPage untuk diupdate oleh admin.
     */
    public function edit($id)
    {
        if (!auth()->user()->hasRole('admin')) {
            abort(403);
        }

        $ijazah = Ijazah::findOrFail($id);
        return view('ijazah.edit', compact('ijazah'));
    }

    /**
     * Method: update()
     * Visibilitas: Public (+)
     * Return type: Redirect
     * Fungsi: Memperbarui data ijazah, memperbarui kolom updated_by & updated_at, serta mencatat aktivitas ke LogAktivitas.
     */
    public function update($id, Request $request)
    {
        if (!auth()->user()->hasRole('admin')) {
            abort(403);
        }

        $ijazah = Ijazah::findOrFail($id);

        $request->validate([
            'nis'          => 'required|string',
            'npsn'         => 'required|string',
            'nomor_ijazah' => 'required|string',
        ]);

        // Jika admin memperbarui berkas gambar ijazah
        if ($request->hasFile('halaman_depan') && $request->hasFile('halaman_belakang')) {
            $this->validasiRequest($request);

            // Generate ulang file gabungan PDF baru
            $newPdfPath = $this->generatePDF($request->file('halaman_depan'), $request->file('halaman_belakang'));
            
            // Hapus file fisik lama di server via FileStorage Service
            $this->fileStorage->delete($ijazah->file_path);
            
            $ijazah->file_path = $newPdfPath;
        }

        // Jalankan pembaruan data data teks ijazah
        $ijazah->update([
            'nis'          => $request->nis,
            'npsn'         => $request->npsn,
            'nomor_ijazah' => $request->nomor_ijazah,
            'updated_by'   => auth()->id()
        ]);

        // Rekam aktivitas pembaruan ke LogAktivitas
        LogAktivitas::record(
            'UPDATE_IJAZAH', 
            "Memperbarui arsip ijazah dengan ID Dokumen: {$ijazah->id}"
        );

        return redirect()->route('ijazah.index')->with('success', 'Data ijazah berhasil diperbarui.');
    }

    /**
     * Method: download()
     * Visibilitas: Public (+)
     * Return type: BinaryFileResponse
     * Fungsi: Mengambil path file dari database dan memberikan respon unduhan berkas fisik.
     */
    public function download($id): BinaryFileResponse
    {
        $ijazah = Ijazah::findOrFail($id);
        
        if (auth()->user()->hasRole('siswa') && $ijazah->user_id !== auth()->id()) {
            abort(403, 'Anda tidak berhak mengunduh dokumen ijazah ini.');
        }

        $absolutePath = storage_path('app/' . $ijazah->file_path);

        if (!file_exists($absolutePath)) {
            abort(404, 'File ijazah fisik tidak ditemukan di server.');
        }

        return response()->download($absolutePath);
    }

    /**
     * Method: cetak()
     * Visibilitas: Public (+)
     * Return type: View
     * Fungsi: Mengambil path file dan menampilkan halaman pratinjau khusus cetak browser.
     */
    public function cetak($id)
    {
        $ijazah = Ijazah::findOrFail($id);

        if (auth()->user()->hasRole('siswa') && $ijazah->user_id !== auth()->id()) {
            abort(403);
        }

        return view('ijazah.cetak', compact('ijazah'));
    }

    /**
     * Method: validasiRequest()
     * Visibilitas: Private (-)
     * Return type: Void
     * Fungsi: Mengecek apakah file input sudah sesuai format (PDF, JPG, PNG) dan ukuran maksimal 2MB.
     */
    private function validasiRequest(Request $request): void
    {
        $request->validate([
            'halaman_depan'    => 'required|mimes:pdf,jpg,jpeg,png|max:2048',
            'halaman_belakang' => 'required|mimes:pdf,jpg,jpeg,png|max:2048',
        ], [
            'halaman_depan.required'    => 'Foto ijazah halaman depan wajib diunggah.',
            'halaman_belakang.required' => 'Foto ijazah halaman belakang wajib diunggah.',
            'halaman_depan.mimes'       => 'Format file harus berupa PDF, JPG, atau PNG.',
            'halaman_belakang.mimes'    => 'Format file harus berupa PDF, JPG, atau PNG.',
            'halaman_depan.max'         => 'Ukuran file tidak boleh melebihi 2MB.',
            'halaman_belakang.max'      => 'Ukuran file tidak boleh melebihi 2MB.',
        ]);
    }

    /**
     * Method: generatePDF()
     * Visibilitas: Private (-)
     * Return type: String (Mengembalikan path hasil penggabungan berkas)
     * Fungsi: Menggabungkan 2 foto upload ijazah (halaman depan dan belakang) ke dalam berkas PDF tunggal.
     */
    private function generatePDF($halaman_depan, $halaman_belakang): string
    {
        // Menyimpan gambar temporer memanfaatkan helper FileStorage
        $pathDepan = $this->fileStorage->upload($halaman_depan, 'temp');
        $pathBelakang = $this->fileStorage->upload($halaman_belakang, 'temp');

        $filename = 'ijazah_gabungan_' . time() . '.pdf';
        $finalPath = 'ijazah/' . $filename;

        // Simulasi logika penggabungan gambar fisik ke bentuk berkas PDF lokal
        // Contoh nyata: PDF::loadView('pdf.ijazah', compact('pathDepan', 'pathBelakang'))->save(storage_path('app/'.$finalPath));
        
        // Bersihkan berkas temporary gambar asal
        $this->fileStorage->delete($pathDepan);
        $this->fileStorage->delete($pathBelakang);

        return $finalPath;
    }
}