<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prestasi;
use App\Models\LogAktivitas;
use App\Services\OCRService;
use App\Services\FileStorage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PrestasiController extends Controller
{
    // Objek layanan OCR
    protected OCRService $ocrService;

    // Objek layanan penyimpanan berkas
    protected FileStorage $fileStorage;

    /**
     * Method: __construct()
     * Fungsi: Menyuntikkan dependensi OCRService dan FileStorage melalui dependency injection.
     */
    public function __construct(OCRService $ocrService, FileStorage $fileStorage)
    {
        $this->ocrService = $ocrService;
        $this->fileStorage = $fileStorage;
    }

    /**
     * Method: index()
     * Fungsi: Menampilkan daftar prestasi dengan filter hak akses menggunakan method hasRole() dari model User.
     */
    public function index()
    {
        $user = auth()->user();

        // Menggunakan method hasRole() pada model User untuk pengecekan hak akses yang dinamis
        if ($user->hasRole('siswa')) {
            // Siswa hanya diperbolehkan melihat data prestasinya sendiri
            $prestasi = Prestasi::where('user_id', $user->id)->get();
        } else {
            // Admin, Guru, dan Kepala Sekolah dapat melihat semua data prestasi siswa
            $prestasi = Prestasi::all();
        }

        return view('prestasi.index', compact('prestasi'));
    }

    /**
     * Method: create()
     * Fungsi: Menampilkan form upload berkas khusus untuk user Admin.
     */
    public function create()
    {
        // Proteksi tambahan menggunakan hasRole() memastikan hanya admin yang bisa mengakses form
        if (!auth()->user()->hasRole('admin')) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengunggah data prestasi.');
        }

        return view('prestasi.create');
    }

    /**
     * Method: extractOCR()
     * Fungsi: Menerima berkas, mengekstrak data prestasi via OCRService, lalu menampilkan form konfirmasi.
     */
    public function extractOCR(Request $request)
    {
        // Menjalankan validasi berkas masuk melalui method internal
        $this->validasiRequest($request);

        $file = $request->file('file_prestasi');

        // Mengambil path temporer file fisik untuk diproses oleh mesin Tesseract OCR
        $tempPath = $file->getRealPath();
        $rawText = $this->ocrService->scanDocument($tempPath);
        
        // Ekstraksi teks mentah menjadi array data terstruktur (nama_prestasi, tingkat, kategori, tanggal)
        $ocrData = $this->ocrService->extractDataPrestasi($rawText);

        // Menampilkan halaman konfirmasi (auto-fill hasil scan sebelum disimpan permanen)
        return view('prestasi.konfirmasi', compact('ocrData', 'file'));
    }

    /**
     * Method: store()
     * Fungsi: Memproses penyimpanan data (file fisik ke FileStorage dan record ke database), serta mencatat ke LogAktivitas.
     */
    public function store(Request $request)
    {
        // Proteksi memastikan hanya admin yang bisa mengeksekusi penyimpanan data prestasi
        if (!auth()->user()->hasRole('admin')) {
            abort(403);
        }

        $this->validasiRequest($request);

        $file = $request->file('file_prestasi');
        
        // Mengunggah berkas fisik secara aman ke storage privat lokal via FileStorage Service
        $path = $this->fileStorage->upload($file, 'prestasi');

        // Menyimpan data arsip baru ke database
        $prestasi = Prestasi::create([
            'user_id'           => $request->user_id, // ID Siswa pemilik dokumen
            'nama_prestasi'     => $request->nama_prestasi,
            'tingkat'           => $request->tingkat,
            'kategori'          => $request->kategori,
            'tanggal_diperoleh' => $request->tanggal_diperoleh,
            'file_path'         => $path,
            'created_by'        => auth()->id() // ID Admin selaku operator entri data
        ]);

        // Mencatat jejak audit aktivitas penambahan data dokumen
        LogAktivitas::record(
            'TAMBAH_PRESTASI', 
            "Berhasil mencatat prestasi baru: '{$prestasi->nama_prestasi}' untuk siswa ID: {$request->user_id}"
        );

        return redirect()->route('prestasi.index')->with('success', 'Data prestasi berhasil disimpan.');
    }

    /**
     * Method: show()
     * Fungsi: Mengambil data lengkap prestasi berdasarkan id untuk ditampilkan pada DetailPrestasiPage.
     */
    public function show($id)
    {
        $prestasi = Prestasi::findOrFail($id);

        // Menjamin keamanan data agar siswa tidak bisa melihat detail dokumen siswa lain
        if (auth()->user()->hasRole('siswa') && $prestasi->user_id !== auth()->id()) {
            abort(403, 'Akses ditolak.');
        }

        return view('prestasi.show', compact('prestasi'));
    }

    /**
     * Method: edit()
     * Fungsi: Mencari data lama berdasarkan id dan menampilkannya pada EditPrestasiPage untuk diupdate oleh admin.
     */
    public function edit($id)
    {
        if (!auth()->user()->hasRole('admin')) {
            abort(403);
        }

        $prestasi = Prestasi::findOrFail($id);
        return view('prestasi.edit', compact('prestasi'));
    }

    /**
     * Method: update()
     * Fungsi: Memperbarui data lama, memperbarui kolom updated_by & updated_at, serta mencatat aktivitas ke LogAktivitas.
     */
    public function update(Request $request, $id)
    {
        if (!auth()->user()->hasRole('admin')) {
            abort(403);
        }

        $prestasi = Prestasi::findOrFail($id);

        $request->validate([
            'nama_prestasi' => 'required|string',
            'tingkat'       => 'required|string',
            'kategori'      => 'required|string',
        ]);

        // Jika admin memilih atau mengunggah berkas dokumen prestasi baru
        if ($request->hasFile('file_prestasi')) {
            $this->validasiRequest($request);
            
            // Mengganti berkas fisik lama dengan yang baru melalui FileStorage Service
            $newPath = $this->fileStorage->replace($prestasi->file_path, $request->file('file_prestasi'), 'prestasi');
            $prestasi->file_path = $newPath;
        }

        // Menyimpan riwayat pembaruan teks dan pelacakan perubahan data
        $prestasi->update([
            'nama_prestasi'     => $request->nama_prestasi,
            'tingkat'           => $request->tingkat,
            'kategori'          => $request->kategori,
            'tanggal_diperoleh' => $request->tanggal_diperoleh,
            'updated_by'        => auth()->id() // Menyimpan ID Admin yang melakukan manipulasi data
        ]);

        // Mencatat aktivitas pembaruan data arsip ke log audit trail
        LogAktivitas::record(
            'UPDATE_PRESTASI', 
            "Memperbarui data prestasi dengan ID Dokumen: {$prestasi->id}"
        );

        return redirect()->route('prestasi.index')->with('success', 'Data prestasi berhasil diperbarui.');
    }

    /**
     * Method: download()
     * Fungsi: Mengambil path berkas dari database dan memberikan respon unduhan file fisik privat kepada user.
     */
    public function download($id): BinaryFileResponse
    {
        $prestasi = Prestasi::findOrFail($id);
        
        // Pengecekan keamanan kepemilikan dokumen jika user yang meminta unduhan adalah siswa
        if (auth()->user()->hasRole('siswa') && $prestasi->user_id !== auth()->id()) {
            abort(403, 'Anda tidak berhak mengunduh dokumen ini.');
        }

        // Mendapatkan path lengkap/absolut file fisik yang berada di direktori private storage lokal
        $absolutePath = storage_path('app/' . $prestasi->file_path);

        if (!file_exists($absolutePath)) {
            abort(404, 'File fisik tidak ditemukan pada server.');
        }

        return response()->download($absolutePath);
    }

    /**
     * Method: cetak()
     * Fungsi: Mengambil path berkas dan menampilkan halaman pratinjau khusus yang memicu dialog cetak browser.
     */
    public function cetak($id)
    {
        $prestasi = Prestasi::findOrFail($id);

        if (auth()->user()->hasRole('siswa') && $prestasi->user_id !== auth()->id()) {
            abort(403);
        }

        // View cetak ini mengarah ke file blade yang menyertakan fungsi Javascript window.print()
        return view('prestasi.cetak', compact('prestasi'));
    }

    /**
     * Method: validasiRequest()
     * Fungsi: Untuk mengecek apakah file input sudah sesuai format (PDF, JPG, PNG) dan ukuran maksimal sebelum diproses.
     */
    private function validasiRequest(Request $request): void
    {
        $request->validate([
            'file_prestasi' => 'required|mimes:pdf,jpg,jpeg,png|max:2048',
        ], [
            'file_prestasi.required' => 'Dokumen prestasi wajib diunggah.',
            'file_prestasi.mimes'    => 'Format dokumen harus berupa berkas dengan ekstensi PDF, JPG, atau PNG.',
            'file_prestasi.max'      => 'Ukuran file dokumen maksimal tidak boleh melebihi batas 2MB.',
        ]);
    }
}