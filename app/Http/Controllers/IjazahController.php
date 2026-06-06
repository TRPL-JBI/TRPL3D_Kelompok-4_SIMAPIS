<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Ijazah;
use App\Models\LogAktivitas;
use App\Services\OCRService;
use App\Services\FileStorage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

require_once base_path('vendor/setasign/fpdf/fpdf.php');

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
            $ijazah = Ijazah::where('user_id', $user->id)->get();
        } elseif ($user->hasRole('admin')) {
            $ijazah = Ijazah::all();
        } else {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return view('ijazah.index', compact('ijazah'));
    }

    /**
     * Method: create()
     * Visibilitas: Public (+)
     * Return type: View (Boundary UploadIjazahPage)
     * Fungsi: Menampilkan daftar siswa untuk dipilih sebelum upload ijazah.
     */
    public function create()
    {
        if (!auth()->user()->hasRole('admin')) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengunggah dokumen ijazah.');
        }

        $siswa = \App\Models\User::where('role', 'siswa')->orderBy('nama')->get();
        return view('ijazah.create', compact('siswa'));
    }

    /**
     * Method: upload()
     * Visibilitas: Public (+)
     * Return type: View
     * Fungsi: Menampilkan form upload file ijazah untuk siswa terpilih.
     */
    public function upload($siswaId)
    {
        if (!auth()->user()->hasRole('admin')) {
            abort(403);
        }

        $siswa = \App\Models\User::findOrFail($siswaId);
        if ($siswa->role !== 'siswa') {
            abort(400, 'User terpilih bukan siswa.');
        }

        return view('ijazah.upload', compact('siswa'));
    }

    /**
     * Method: extractOCR()
     * Visibilitas: Public (+)
     * Return type: View
     * Fungsi: Menerima berkas, mengekstrak data ijazah via OCRService, lalu menampilkan form konfirmasi.
     */
    public function extractOCR(Request $request)
    {
        $this->validasiRequest($request);

        // OCR via Tesseract — SEBELUM file dipindah
        $fileDepan = $request->file('halaman_depan');
        $tempPathDepan = $fileDepan->getRealPath();
        $rawTextDepan = $this->ocrService->scanDocument($tempPathDepan);

        $fileBelakang = $request->file('halaman_belakang');
        $tempPathBelakang = $fileBelakang->getRealPath();
        $rawTextBelakang = $this->ocrService->scanDocument($tempPathBelakang);

        $rawText = $rawTextDepan . "\n--- HALAMAN BELAKANG ---\n" . $rawTextBelakang;
        $ocrData = $this->ocrService->extractDataIjazah($rawText);

        // Simpan sementara file upload (setelah OCR)
        $tempDepan = $this->fileStorage->upload($fileDepan, 'temp');
        $tempBelakang = $this->fileStorage->upload($request->file('halaman_belakang'), 'temp');

        // Ambil data siswa dari student_id
        $siswa = \App\Models\User::findOrFail($request->student_id);

        return view('ijazah.konfirmasi', [
            'ocrData'       => $ocrData,
            'siswa'         => $siswa,
            'file_depan'    => $tempDepan,
            'file_belakang' => $tempBelakang,
            'rawText'       => $rawText,
        ]);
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

        $request->validate([
            'user_id'       => 'required|exists:users,id',
            'nis'           => 'required|string',
            'nomor_ijazah'  => 'required|string',
            'npsn'          => 'required|string',
            'tahun_lulus'   => 'required|digits:4',
            'file_depan'    => 'required|string',
            'file_belakang' => 'required|string',
        ]);

        // Pindahkan file dari temp ke folder permanen ijazah
        $pathDepan = $request->file_depan;
        $pathBelakang = $request->file_belakang;

        $pdfPath = $this->generatePDFFromPath($pathDepan, $pathBelakang);

        // Simpan data ke model Ijazah
        $ijazah = Ijazah::create([
            'user_id'      => $request->user_id,
            'nis'          => $request->nis,
            'npsn'         => $request->npsn,
            'nomor_ijazah' => $request->nomor_ijazah,
            'tahun_lulus'  => $request->tahun_lulus,
            'file_path'  => $pdfPath,
            'created_by'   => auth()->id()
        ]);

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
        $user = auth()->user();

        if ($user->hasRole('siswa') && $ijazah->user_id !== $user->id) {
            abort(403, 'Akses ditolak.');
        }

        if (! $user->hasRole(['admin', 'siswa'])) {
            abort(403);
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
            'tahun_lulus'  => 'required|digits:4',
        ]);

        // Jika admin memperbarui berkas gambar ijazah
        if ($request->hasFile('halaman_depan') && $request->hasFile('halaman_belakang')) {
            $this->validasiRequest($request);

            $newPdfPath = $this->generatePDF($request->file('halaman_depan'), $request->file('halaman_belakang'));
            
            $this->fileStorage->delete($ijazah->file_path);
            
            $ijazah->file_path = $newPdfPath;
        }

        $ijazah->update([
            'nis'          => $request->nis,
            'npsn'         => $request->npsn,
            'nomor_ijazah' => $request->nomor_ijazah,
            'tahun_lulus'  => $request->tahun_lulus,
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
        $user = auth()->user();

        if ($user->hasRole('siswa') && $ijazah->user_id !== $user->id) {
            abort(403, 'Anda tidak berhak mengunduh dokumen ijazah ini.');
        }

        if (! $user->hasRole(['admin', 'siswa'])) {
            abort(403);
        }

        $absolutePath = Storage::disk('local')->path($ijazah->file_path);

        if (!file_exists($absolutePath)) {
            return redirect()->route('ijazah.index')
                ->with('error', 'File ijazah fisik tidak ditemukan. Unggah ulang file terlebih dahulu.');
        }

        return response()->download($absolutePath, $ijazah->getNama() . '_ijazah.pdf');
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
        $user = auth()->user();

        if ($user->hasRole('siswa') && $ijazah->user_id !== $user->id) {
            abort(403);
        }

        if (! $user->hasRole(['admin', 'siswa'])) {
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
        $pathDepan = $this->fileStorage->upload($halaman_depan, 'temp');
        $pathBelakang = $this->fileStorage->upload($halaman_belakang, 'temp');

        $result = $this->buatPDFdariGambar(
            Storage::disk('local')->path($pathDepan),
            Storage::disk('local')->path($pathBelakang)
        );

        $this->fileStorage->delete($pathDepan);
        $this->fileStorage->delete($pathBelakang);

        return $result;
    }

    private function generatePDFFromPath(string $pathDepan, string $pathBelakang): string
    {
        $pathDepan = $this->fileStorage->sanitizeTempPath($pathDepan);
        $pathBelakang = $this->fileStorage->sanitizeTempPath($pathBelakang);
        $fullDepan = $this->fileStorage->resolveSafeTempPath($pathDepan);
        $fullBelakang = $this->fileStorage->resolveSafeTempPath($pathBelakang);

        $result = $this->buatPDFdariGambar($fullDepan, $fullBelakang);

        $this->fileStorage->delete($pathDepan);
        $this->fileStorage->delete($pathBelakang);

        return $result;
    }

    private function buatPDFdariGambar(string $gambarDepan, string $gambarBelakang): string
    {
        $filename = 'ijazah_gabungan_' . time() . '.pdf';
        $finalPath = 'ijazah/' . $filename;
        $destPath = Storage::disk('local')->path($finalPath);

        $dir = dirname($destPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        if (!file_exists($gambarDepan)) {
            return $finalPath;
        }

        $pdf = new \FPDF('P', 'mm', 'A4');
        $pdf->SetAutoPageBreak(false);

        // Halaman depan
        $pdf->AddPage();
        $this->tempelGambarKePDF($pdf, $gambarDepan);

        // Halaman belakang
        if (file_exists($gambarBelakang)) {
            $pdf->AddPage();
            $this->tempelGambarKePDF($pdf, $gambarBelakang);
        }

        $pdf->Output('F', $destPath);

        return $finalPath;
    }

    private function tempelGambarKePDF(\FPDF $pdf, string $pathGambar): void
    {
        $info = @getimagesize($pathGambar);
        if (!$info) {
            return;
        }

        $w = $info[0];
        $h = $info[1];

        // A4 = 210 x 297 mm, dengan margin 10mm
        $maxW = 190;
        $maxH = 277;
        $ratio = min($maxW / $w, $maxH / $h);
        $imgW = $w * $ratio;
        $imgH = $h * $ratio;
        $x = (210 - $imgW) / 2;
        $y = (297 - $imgH) / 2;

        $ext = strtolower(pathinfo($pathGambar, PATHINFO_EXTENSION));
        if ($ext === 'png') {
            $pdf->Image($pathGambar, $x, $y, $imgW, $imgH, 'PNG');
        } else {
            $pdf->Image($pathGambar, $x, $y, $imgW, $imgH, 'JPEG');
        }
    }

    /**
     * Method: file()
     * Fungsi: Menampilkan file ijazah inline di browser (preview).
     */
    public function file($id)
    {
        $ijazah = Ijazah::findOrFail($id);
        $user = auth()->user();

        if ($user->hasRole('siswa') && $ijazah->user_id !== $user->id) {
            abort(403);
        }

        if (! $user->hasRole(['admin', 'siswa'])) {
            abort(403);
        }

        $absolutePath = Storage::disk('local')->path($ijazah->file_path);

        if (!file_exists($absolutePath)) {
            return response('<div style="display:flex;align-items:center;justify-content:center;height:400px;font-family:Poppins,sans-serif;flex-direction:column;gap:12px;color:#6B7280;"><svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg><p style="font-size:14px;font-weight:500;margin:0;">File ijazah belum tersedia</p><p style="font-size:12px;margin:0;">Unggah ulang file untuk melihat pratinjau.</p></div>', 200)
                ->header('Content-Type', 'text/html');
        }

        $mime = mime_content_type($absolutePath);
        $filename = $ijazah->getNama() . '_ijazah.' . pathinfo($ijazah->file_path, PATHINFO_EXTENSION);

        return response()->file($absolutePath, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Method: destroy()
     * Fungsi: Menghapus data ijazah dan file fisik.
     */
    public function destroy($id)
    {
        if (!auth()->user()->hasRole('admin')) {
            abort(403);
        }

        $ijazah = Ijazah::findOrFail($id);
        $this->fileStorage->delete($ijazah->file_path);
        $ijazah->delete();

        LogAktivitas::record('HAPUS_IJAZAH', "Menghapus arsip ijazah ID: {$ijazah->id}");

        return redirect()->route('ijazah.index')->with('success', 'Data ijazah berhasil dihapus.');
    }
}