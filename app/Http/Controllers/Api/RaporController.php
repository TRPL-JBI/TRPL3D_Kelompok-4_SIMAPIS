<?php

namespace App\Http\Controllers\Api;

use App\Models\LogAktivitas;
use App\Models\Rapor;
use App\Services\FileStorage;
use App\Services\OCRService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

require_once base_path('vendor/setasign/fpdf/fpdf.php');

class RaporController extends ApiController
{
    public function __construct(
        protected OCRService $ocrService,
        protected FileStorage $fileStorage,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $search = $request->query('search');

        $query = Rapor::with('user');

        if ($user->hasRole('siswa')) {
            $query->where('user_id', $user->id);
        }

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

        $rapor = $query->latest()->get();

        return $this->success([
            'items' => $rapor->map(fn (Rapor $item) => $this->mapRapor($item))->values(),
            'total' => $rapor->count(),
        ], 'Daftar rapor berhasil diambil.');
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $rapor = Rapor::with('user')->find($id);

        if (! $rapor) {
            return $this->notFound('Data rapor tidak ditemukan.');
        }

        $user = $request->user();
        if ($user->hasRole('siswa') && $rapor->user_id !== $user->id) {
            return $this->forbidden('Anda tidak berhak mengakses data rapor ini.');
        }

        return $this->success($this->mapRapor($rapor), 'Detail rapor berhasil diambil.');
    }

    public function extractOCR(Request $request): JsonResponse
    {
        if (! $request->user()->hasRole('guru')) {
            return $this->forbidden('Hanya guru yang dapat melakukan ekstraksi data OCR rapor.');
        }

        $validated = $request->validate([
            'student_id' => ['required', 'exists:users,id'],
            'halaman_satu' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'halaman_dua' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'halaman_tiga' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ]);

        $rawText = $this->ocrService->scanDocument($request->file('halaman_satu')->getRealPath());

        $tempSatu = $this->fileStorage->upload($request->file('halaman_satu'), 'temp');
        $tempDua = $this->fileStorage->upload($request->file('halaman_dua'), 'temp');
        $tempTiga = $this->fileStorage->upload($request->file('halaman_tiga'), 'temp');

        return $this->success([
            'ocr' => $this->ocrService->extractDataRapor($rawText),
            'raw_text' => $this->ocrService->getTextPreview($rawText),
            'student_id' => (int) $validated['student_id'],
            'temp_file_satu' => $tempSatu,
            'temp_file_dua' => $tempDua,
            'temp_file_tiga' => $tempTiga,
        ], 'Hasil OCR rapor berhasil diproses.');
    }

    public function store(Request $request): JsonResponse
    {
        if (! $request->user()->hasRole('guru')) {
            return $this->forbidden('Hanya guru yang dapat menambahkan data rapor.');
        }

        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'semester' => ['required', 'in:Ganjil,Genap'],
            'kelas' => ['required', 'in:I (Satu),II (Dua),III (Tiga),IV (Empat),V (Lima),VI (Enam)'],
            'tahun_ajaran' => ['required', 'string'],
            'rata_rata_nilai' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'halaman_satu' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'halaman_dua' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'halaman_tiga' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ]);

        $path1 = $this->fileStorage->upload($request->file('halaman_satu'), 'temp');
        $path2 = $this->fileStorage->upload($request->file('halaman_dua'), 'temp');
        $path3 = $this->fileStorage->upload($request->file('halaman_tiga'), 'temp');

        $pdfPath = $this->buatPDFdariGambar([
            Storage::disk('local')->path($path1),
            Storage::disk('local')->path($path2),
            Storage::disk('local')->path($path3),
        ]);

        $this->fileStorage->delete($path1);
        $this->fileStorage->delete($path2);
        $this->fileStorage->delete($path3);

        $rapor = Rapor::create([
            'user_id' => $validated['user_id'],
            'semester' => $validated['semester'],
            'kelas' => $validated['kelas'],
            'tahun_ajaran' => $validated['tahun_ajaran'],
            'rata_rata_nilai' => $validated['rata_rata_nilai'] ?? 0,
            'file_path' => $pdfPath,
            'created_by' => $request->user()->id,
        ]);

        LogAktivitas::record(
            'TAMBAH_RAPOR',
            "Berhasil mengarsipkan rapor Kelas: {$rapor->kelas} Semester: {$rapor->semester} untuk siswa ID: {$validated['user_id']}"
        );

        return $this->success($this->mapRapor($rapor->load('user')), 'Data rapor berhasil disimpan.', 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        if (! $request->user()->hasRole('guru')) {
            return $this->forbidden('Hanya guru yang dapat memperbarui data rapor.');
        }

        $rapor = Rapor::find($id);

        if (! $rapor) {
            return $this->notFound('Data rapor tidak ditemukan.');
        }

        $validated = $request->validate([
            'semester' => ['required', 'in:Ganjil,Genap'],
            'kelas' => ['required', 'in:I (Satu),II (Dua),III (Tiga),IV (Empat),V (Lima),VI (Enam)'],
            'tahun_ajaran' => ['required', 'string'],
            'rata_rata_nilai' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'halaman_satu' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'halaman_dua' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'halaman_tiga' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ]);

        $data = [
            'semester' => $validated['semester'],
            'kelas' => $validated['kelas'],
            'tahun_ajaran' => $validated['tahun_ajaran'],
            'rata_rata_nilai' => $validated['rata_rata_nilai'] ?? 0,
            'updated_by' => $request->user()->id,
        ];

        if ($request->hasFile('halaman_satu') && $request->hasFile('halaman_dua') && $request->hasFile('halaman_tiga')) {
            $path1 = $this->fileStorage->upload($request->file('halaman_satu'), 'temp');
            $path2 = $this->fileStorage->upload($request->file('halaman_dua'), 'temp');
            $path3 = $this->fileStorage->upload($request->file('halaman_tiga'), 'temp');

            $newPdfPath = $this->buatPDFdariGambar([
                Storage::disk('local')->path($path1),
                Storage::disk('local')->path($path2),
                Storage::disk('local')->path($path3),
            ]);

            $this->fileStorage->delete($path1);
            $this->fileStorage->delete($path2);
            $this->fileStorage->delete($path3);
            $this->fileStorage->delete($rapor->file_path);

            $data['file_path'] = $newPdfPath;
        }

        $rapor->update($data);

        LogAktivitas::record('UPDATE_RAPOR', "Memperbarui data dokumen rapor dengan ID: {$rapor->id}");

        return $this->success($this->mapRapor($rapor->fresh('user')), 'Data rapor berhasil diperbarui.');
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        if (! $request->user()->hasRole('guru')) {
            return $this->forbidden('Hanya guru yang dapat menghapus data rapor.');
        }

        $rapor = Rapor::find($id);

        if (! $rapor) {
            return $this->notFound('Data rapor tidak ditemukan.');
        }

        $this->fileStorage->delete($rapor->file_path);
        $rapor->delete();

        LogAktivitas::record('HAPUS_RAPOR', "Menghapus data rapor ID: {$rapor->id}");

        return $this->success(null, 'Data rapor berhasil dihapus.');
    }

    public function download(Request $request, int $id)
    {
        $rapor = Rapor::find($id);

        if (! $rapor) {
            return $this->notFound('Data rapor tidak ditemukan.');
        }

        $user = $request->user();
        if (($user->hasRole('siswa') && $rapor->user_id !== $user->id) || ! $user->hasRole(['guru', 'siswa'])) {
            return $this->forbidden('Anda tidak berhak mengunduh dokumen ini.');
        }

        $absolutePath = Storage::disk('local')->path($rapor->file_path);

        if (! file_exists($absolutePath)) {
            return $this->notFound('File rapor fisik tidak ditemukan.');
        }

        return Storage::disk('local')->download($rapor->file_path, $rapor->getNama().'_rapor.pdf');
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

        $ext = strtolower(pathinfo($pathGambar, PATHINFO_EXTENSION));
        if ($ext === 'png') {
            $pdf->Image($pathGambar, $x, $y, $imgW, $imgH, 'PNG');
        } else {
            $pdf->Image($pathGambar, $x, $y, $imgW, $imgH, 'JPEG');
        }
    }

    private function mapRapor(Rapor $rapor): array
    {
        return [
            'id' => $rapor->id,
            'semester' => $rapor->semester,
            'kelas' => $rapor->kelas,
            'tahun_ajaran' => $rapor->tahun_ajaran,
            'rata_rata_nilai' => $rapor->rata_rata_nilai,
            'file_path' => $rapor->file_path,
            'siswa' => $rapor->user ? [
                'id' => $rapor->user->id,
                'nama' => $rapor->user->nama,
                'nomor_identitas' => $rapor->user->nomor_identitas,
                'kelas' => $rapor->user->kelas,
            ] : null,
            'created_by' => $rapor->getCreatedBy(),
            'created_at' => $rapor->getCreatedAt(),
            'updated_by' => $rapor->getUpdatedBy(),
            'updated_at' => $rapor->getUpdatedAt(),
        ];
    }
}
