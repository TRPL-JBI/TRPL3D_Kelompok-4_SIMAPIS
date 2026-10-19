<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use App\Models\Rapor;
use App\Models\User;
use App\Services\ArsipRaporService;
use App\Services\FileStorage;
use App\Services\OCRService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

require_once base_path('vendor/setasign/fpdf/fpdf.php');

class RaporController extends Controller
{
    protected OCRService $ocrService;

    protected FileStorage $fileStorage;

    public function __construct(OCRService $ocrService, FileStorage $fileStorage)
    {
        $this->ocrService = $ocrService;
        $this->fileStorage = $fileStorage;
    }

    public function index()
    {
        $user = auth()->user();
        $search = request('search');

        $query = Rapor::with('user');

        if ($user->hasRole('siswa')) {
            $query->where('user_id', $user->id);

            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('semester', 'like', "%{$search}%")
                        ->orWhere('tahun_ajaran', 'like', "%{$search}%");
                });
            }
        } else {
            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('tahun_ajaran', 'like', "%{$search}%")
                        ->orWhere('semester', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($uq) use ($search) {
                            $uq->where('nama', 'like', "%{$search}%")
                                ->orWhere('nomor_identitas', 'like', "%{$search}%");
                        });
                });
            }
        }

        $rapor = $query->latest()->get();

        return view('rapor.index', compact('rapor'));
    }

    public function create()
    {
        if (! auth()->user()->hasRole('guru')) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengunggah dokumen rapor.');
        }

        $siswa = User::whereHas('roles', fn ($q) => $q->where('kode', 'siswa'))->orderBy('nama')->get();

        return view('rapor.create', compact('siswa'));
    }

    public function upload($siswaId)
    {
        if (! auth()->user()->hasRole('guru')) {
            abort(403);
        }

        $siswa = User::findOrFail($siswaId);
        if (! $siswa->hasRole('siswa')) {
            abort(400, 'User terpilih bukan siswa.');
        }

        return view('rapor.upload', compact('siswa'));
    }

    public function extractOCR(Request $request)
    {
        if (! auth()->user()->hasRole('guru')) {
            abort(403);
        }

        $this->validasiRequest($request);

        // OCR via Tesseract — SEBELUM file dipindah
        $filePath = $request->file('halaman_satu')->getRealPath();
        $rawText = $this->ocrService->scanDocument($filePath);
        $ocrData = $this->ocrService->extractDataRapor($rawText);

        $tempSatu = $this->fileStorage->upload($request->file('halaman_satu'), 'temp');
        $tempDua = $this->fileStorage->upload($request->file('halaman_dua'), 'temp');
        $tempTiga = $this->fileStorage->upload($request->file('halaman_tiga'), 'temp');

        $siswa = User::findOrFail($request->student_id);

        return view('rapor.konfirmasi', [
            'ocrData' => $ocrData,
            'rawText' => $rawText,
            'siswa' => $siswa,
            'file_satu' => $tempSatu,
            'file_dua' => $tempDua,
            'file_tiga' => $tempTiga,
        ]);
    }

    public function store(Request $request)
    {
        if (! auth()->user()->hasRole('guru')) {
            abort(403);
        }

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'semester' => 'required|in:Ganjil,Genap',
            'kelas' => 'required|string',
            'tahun_ajaran' => 'required|string',
            'rata_rata_nilai' => 'nullable|numeric|min:0|max:100',
            'file_satu' => 'required|string',
            'file_dua' => 'required|string',
            'file_tiga' => 'required|string',
        ]);

        $pdfPath = $this->generatePDFFromPath(
            $request->file_satu,
            $request->file_dua,
            $request->file_tiga
        );

        $rapor = Rapor::create([
            'user_id' => $request->user_id,
            'semester' => $request->semester,
            'kelas' => $request->kelas,
            'tahun_ajaran' => $request->tahun_ajaran,
            'rata_rata_nilai' => $request->rata_rata_nilai ?? 0,
            'file_path' => $pdfPath,
            'created_by' => auth()->id(),
        ]);

        LogAktivitas::record(
            'TAMBAH_RAPOR',
            "Berhasil mengarsipkan rapor Kelas: {$rapor->kelas} Semester: {$rapor->semester} untuk siswa ID: {$request->user_id}"
        );

        return redirect()->route('rapor.index')->with('success', 'Data rapor siswa berhasil disimpan.');
    }

    public function show($id)
    {
        $rapor = Rapor::findOrFail($id);
        $user = auth()->user();

        if ($user->hasRole('siswa') && $rapor->user_id !== $user->id) {
            abort(403, 'Akses ditolak.');
        }

        return view('rapor.show', compact('rapor'));
    }

    public function edit($id)
    {
        if (! auth()->user()->hasRole('guru')) {
            abort(403);
        }

        $rapor = Rapor::findOrFail($id);

        return view('rapor.edit', compact('rapor'));
    }

    public function update(Request $request, $id)
    {
        if (! auth()->user()->hasRole('guru')) {
            abort(403);
        }

        $rapor = Rapor::findOrFail($id);

        $request->validate([
            'semester' => 'required|in:Ganjil,Genap',
            'kelas' => 'required|string',
            'tahun_ajaran' => 'required|string',
            'rata_rata_nilai' => 'nullable|numeric|min:0|max:100',
        ]);

        if ($request->hasFile('halaman_satu') || $request->hasFile('halaman_dua') || $request->hasFile('halaman_tiga')) {
            $this->validasiRequest($request);

            $newPdfPath = $this->generatePDF(
                $request->file('halaman_satu'),
                $request->file('halaman_dua'),
                $request->file('halaman_tiga')
            );

            $this->fileStorage->delete($rapor->file_path);
            $rapor->file_path = $newPdfPath;
        }

        $rapor->update([
            'semester' => $request->semester,
            'kelas' => $request->kelas,
            'tahun_ajaran' => $request->tahun_ajaran,
            'rata_rata_nilai' => $request->rata_rata_nilai ?? 0,
            'updated_by' => auth()->id(),
        ]);

        LogAktivitas::record(
            'UPDATE_RAPOR',
            "Memperbarui data dokumen rapor dengan ID: {$rapor->id}"
        );

        return redirect()->route('rapor.index')->with('success', 'Data rapor berhasil diperbarui.');
    }

    /**
     * Unduh file rapor. Arsip otomatis yang file-nya hilang (mis. gagal dibuat
     * saat keputusan disimpan) dicoba dibuat ulang dari arsip yang tersimpan.
     */
    public function download($id): BinaryFileResponse|RedirectResponse
    {
        $rapor = Rapor::findOrFail($id);
        $user = auth()->user();

        if ($user->hasRole('siswa') && $rapor->user_id !== $user->id) {
            abort(403, 'Anda tidak berhak mengunduh dokumen ini.');
        }

        if (! $user->hasRole(['guru', 'siswa'])) {
            abort(403);
        }

        $this->pulihkanPdfArsip($rapor);
        $absolutePath = $this->absolutePath($rapor);

        if ($absolutePath === null) {
            return redirect()->route('rapor.index')
                ->with('error', $this->pesanFileHilang($rapor));
        }

        return response()->download($absolutePath, $rapor->getNama().'_rapor.pdf');
    }

    /**
     * Coba buat ulang PDF arsip otomatis yang somehow hilang dari storage.
     */
    private function pulihkanPdfArsip(Rapor $rapor): void
    {
        if ($rapor->sumber !== Rapor::SUMBER_OTOMATIS) {
            return;
        }

        if ($rapor->rapor_path && Storage::disk('local')->exists($rapor->rapor_path)) {
            return;
        }

        app(ArsipRaporService::class)->pastikanPdf($rapor);
        $rapor->refresh();
    }

    /**
     * Path absolut file, atau null kalau kolom kosong atau file tidak ada.
     * Raport_path boleh null karena pembuatan PDF bisa gagal.
     */
    private function absolutePath(Rapor $rapor): ?string
    {
        if (! $rapor->file_path) {
            return null;
        }

        $absolutePath = Storage::disk('local')->path($rapor->file_path);

        return file_exists($absolutePath) ? $absolutePath : null;
    }

    /**
     * Pesan error yang sesuai untuk jenis rapornya: arsip otomatis di-generate
     * dari sistem, rapor manual harus diunggah ulang guru.
     */
    private function pesanFileHilang(Rapor $rapor): string
    {
        if ($rapor->sumber === Rapor::SUMBER_OTOMATIS) {
            return 'File rapor belum tersedia. Silakan hubungi wali kelas.';
        }

        return 'File rapor fisik tidak ditemukan. Unggah ulang file terlebih dahulu.';
    }

    public function cetak($id)
    {
        $rapor = Rapor::findOrFail($id);
        $user = auth()->user();

        if ($user->hasRole('siswa') && $rapor->user_id !== $user->id) {
            abort(403);
        }

        if (! $user->hasRole(['guru', 'siswa'])) {
            abort(403);
        }

        return view('rapor.cetak', compact('rapor'));
    }

    public function file($id)
    {
        $rapor = Rapor::findOrFail($id);
        $user = auth()->user();

        if ($user->hasRole('siswa') && $rapor->user_id !== $user->id) {
            abort(403);
        }

        $this->pulihkanPdfArsip($rapor);
        $absolutePath = $this->absolutePath($rapor);

        if ($absolutePath === null) {
            return response('<div style="display:flex;align-items:center;justify-content:center;height:400px;font-family:Poppins,sans-serif;flex-direction:column;gap:12px;color:#6B7280;"><svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg><p style="font-size:14px;font-weight:500;margin:0;">File rapor belum tersedia</p><p style="font-size:12px;margin:0;">'.$this->pesanFileHilang($rapor).'</p></div>', 200)
                ->header('Content-Type', 'text/html');
        }

        return response()->stream(function () use ($absolutePath) {
            $handle = fopen($absolutePath, 'rb');
            if ($handle) {
                fpassthru($handle);
                fclose($handle);
            }
        }, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function destroy($id)
    {
        if (! auth()->user()->hasRole('guru')) {
            abort(403);
        }

        $rapor = Rapor::findOrFail($id);
        $this->fileStorage->delete($rapor->file_path);
        $rapor->delete();

        LogAktivitas::record('HAPUS_RAPOR', "Menghapus data rapor ID: {$rapor->id}");

        return redirect()->route('rapor.index')->with('success', 'Data rapor berhasil dihapus.');
    }

    private function generatePDF($halaman_satu, $halaman_dua, $halaman_tiga): string
    {
        $path1 = $this->fileStorage->upload($halaman_satu, 'temp');
        $path2 = $this->fileStorage->upload($halaman_dua, 'temp');
        $path3 = $this->fileStorage->upload($halaman_tiga, 'temp');

        $result = $this->buatPDFdariGambar([
            Storage::disk('local')->path($path1),
            Storage::disk('local')->path($path2),
            Storage::disk('local')->path($path3),
        ]);

        $this->fileStorage->delete($path1);
        $this->fileStorage->delete($path2);
        $this->fileStorage->delete($path3);

        return $result;
    }

    private function generatePDFFromPath(string $path1, string $path2, string $path3): string
    {
        $path1 = $this->fileStorage->sanitizeTempPath($path1);
        $path2 = $this->fileStorage->sanitizeTempPath($path2);
        $path3 = $this->fileStorage->sanitizeTempPath($path3);
        $full1 = $this->fileStorage->resolveSafeTempPath($path1);
        $full2 = $this->fileStorage->resolveSafeTempPath($path2);
        $full3 = $this->fileStorage->resolveSafeTempPath($path3);

        $result = $this->buatPDFdariGambar([$full1, $full2, $full3]);

        $this->fileStorage->delete($path1);
        $this->fileStorage->delete($path2);
        $this->fileStorage->delete($path3);

        return $result;
    }

    private function buatPDFdariGambar(array $gambarPaths): string
    {
        $filename = 'rapor_gabungan_'.time().'.pdf';
        $finalPath = 'rapor/'.$filename;
        $destPath = Storage::disk('local')->path($finalPath);

        $dir = dirname($destPath);
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $gambarPaths = array_values(array_filter($gambarPaths, 'file_exists'));

        if (empty($gambarPaths)) {
            return $finalPath;
        }

        $pdf = new \FPDF('P', 'mm', 'A4');
        $pdf->SetAutoPageBreak(false);

        foreach ($gambarPaths as $path) {
            $pdf->AddPage();
            $this->tempelGambarKePDF($pdf, $path);
        }

        $pdf->Output('F', $destPath);

        return $finalPath;
    }

    private function tempelGambarKePDF(\FPDF $pdf, string $pathGambar): void
    {
        $info = @getimagesize($pathGambar);
        if (! $info) {
            return;
        }

        $w = $info[0];
        $h = $info[1];

        $maxW = 190;
        $maxH = 277;
        $ratio = min($maxW / $w, $maxH / $h);
        $imgW = $w * $ratio;
        $imgH = $h * $ratio;
        $x = (210 - $imgW) / 2;
        $y = (297 - $imgH) / 2;

        $pdf->Image($pathGambar, $x, $y, $imgW, $imgH);
    }

    private function validasiRequest(Request $request): void
    {
        $request->validate([
            'halaman_satu' => 'required|mimes:pdf,jpg,jpeg,png|max:2048',
            'halaman_dua' => 'required|mimes:pdf,jpg,jpeg,png|max:2048',
            'halaman_tiga' => 'required|mimes:pdf,jpg,jpeg,png|max:2048',
        ], [
            'halaman_satu.required' => 'Foto lembar rapor halaman 1 wajib disertakan.',
            'halaman_dua.required' => 'Foto lembar rapor halaman 2 wajib disertakan.',
            'halaman_tiga.required' => 'Foto lembar rapor halaman 3 wajib disertakan.',
            'halaman_satu.mimes' => 'Format file halaman 1 harus berupa PDF, JPG, atau PNG.',
            'halaman_dua.mimes' => 'Format file halaman 2 harus berupa PDF, JPG, atau PNG.',
            'halaman_tiga.mimes' => 'Format file halaman 3 harus berupa PDF, JPG, atau PNG.',
            'halaman_satu.max' => 'Ukuran file halaman 1 tidak boleh melebihi batas 2MB.',
            'halaman_dua.max' => 'Ukuran file halaman 2 tidak boleh melebihi batas 2MB.',
            'halaman_tiga.max' => 'Ukuran file halaman 3 tidak boleh melebihi batas 2MB.',
        ]);
    }
}
