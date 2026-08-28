<?php

namespace App\Http\Controllers\Api;

use App\Models\Ijazah;
use App\Models\LogAktivitas;
use App\Services\FileStorage;
use App\Services\OCRService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

require_once base_path('vendor/setasign/fpdf/fpdf.php');

class IjazahController extends ApiController
{
    public function __construct(
        protected OCRService $ocrService,
        protected FileStorage $fileStorage,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user->hasRole('siswa')) {
            $query = Ijazah::where('user_id', $user->id);
        } elseif ($user->hasRole('admin')) {
            $query = Ijazah::query();
        } else {
            return $this->forbidden('Anda tidak memiliki akses ke data ijazah.');
        }

        $ijazah = $query->with('user')->latest()->get();

        return $this->success([
            'items' => $ijazah->map(fn (Ijazah $item) => $this->mapIjazah($item))->values(),
            'total' => $ijazah->count(),
        ], 'Daftar ijazah berhasil diambil.');
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $ijazah = Ijazah::with('user')->find($id);

        if (! $ijazah) {
            return $this->notFound('Data ijazah tidak ditemukan.');
        }

        $user = $request->user();
        if (($user->hasRole('siswa') && $ijazah->user_id !== $user->id) || ! $user->hasRole(['admin', 'siswa'])) {
            return $this->forbidden('Anda tidak berhak mengakses data ijazah ini.');
        }

        return $this->success($this->mapIjazah($ijazah), 'Detail ijazah berhasil diambil.');
    }

    public function extractOCR(Request $request): JsonResponse
    {
        if (! $request->user()->hasRole('admin')) {
            return $this->forbidden('Hanya admin yang dapat melakukan ekstraksi data OCR ijazah.');
        }

        $validated = $request->validate([
            'student_id' => ['required', 'exists:users,id'],
            'halaman_depan' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'halaman_belakang' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ]);

        $rawDepan = $this->ocrService->scanDocument($request->file('halaman_depan')->getRealPath());
        $rawBelakang = $this->ocrService->scanDocument($request->file('halaman_belakang')->getRealPath());
        $rawText = $rawDepan."\n--- HALAMAN BELAKANG ---\n".$rawBelakang;

        $tempDepan = $this->fileStorage->upload($request->file('halaman_depan'), 'temp');
        $tempBelakang = $this->fileStorage->upload($request->file('halaman_belakang'), 'temp');

        return $this->success([
            'ocr' => $this->ocrService->extractDataIjazah($rawText),
            'raw_text' => $this->ocrService->getTextPreview($rawText),
            'student_id' => (int) $validated['student_id'],
            'temp_file_depan' => $tempDepan,
            'temp_file_belakang' => $tempBelakang,
        ], 'Hasil OCR ijazah berhasil diproses.');
    }

    public function store(Request $request): JsonResponse
    {
        if (! $request->user()->hasRole('admin')) {
            return $this->forbidden('Hanya admin yang dapat menambahkan data ijazah.');
        }

        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'nis' => ['required', 'string'],
            'nomor_ijazah' => ['required', 'string'],
            'npsn' => ['required', 'string'],
            'tahun_lulus' => ['required', 'digits:4'],
            'halaman_depan' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'halaman_belakang' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ]);

        $pathDepan = $this->fileStorage->upload($request->file('halaman_depan'), 'temp');
        $pathBelakang = $this->fileStorage->upload($request->file('halaman_belakang'), 'temp');

        $pdfPath = $this->buatPDFdariGambar([
            Storage::disk('local')->path($pathDepan),
            Storage::disk('local')->path($pathBelakang),
        ]);

        $this->fileStorage->delete($pathDepan);
        $this->fileStorage->delete($pathBelakang);

        $ijazah = Ijazah::create([
            'user_id' => $validated['user_id'],
            'nis' => $validated['nis'],
            'npsn' => $validated['npsn'],
            'nomor_ijazah' => $validated['nomor_ijazah'],
            'tahun_lulus' => $validated['tahun_lulus'],
            'file_path' => $pdfPath,
            'created_by' => $request->user()->id,
        ]);

        LogAktivitas::record(
            'TAMBAH_IJAZAH',
            "Berhasil mengarsipkan ijazah baru dengan nomor: '{$ijazah->nomor_ijazah}' untuk siswa ID: {$validated['user_id']}"
        );

        return $this->success($this->mapIjazah($ijazah->load('user')), 'Data ijazah berhasil disimpan.', 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        if (! $request->user()->hasRole('admin')) {
            return $this->forbidden('Hanya admin yang dapat memperbarui data ijazah.');
        }

        $ijazah = Ijazah::find($id);

        if (! $ijazah) {
            return $this->notFound('Data ijazah tidak ditemukan.');
        }

        $validated = $request->validate([
            'nis' => ['required', 'string'],
            'npsn' => ['required', 'string'],
            'nomor_ijazah' => ['required', 'string'],
            'tahun_lulus' => ['required', 'digits:4'],
            'halaman_depan' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'halaman_belakang' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ]);

        $data = [
            'nis' => $validated['nis'],
            'npsn' => $validated['npsn'],
            'nomor_ijazah' => $validated['nomor_ijazah'],
            'tahun_lulus' => $validated['tahun_lulus'],
            'updated_by' => $request->user()->id,
        ];

        if ($request->hasFile('halaman_depan') && $request->hasFile('halaman_belakang')) {
            $pathDepan = $this->fileStorage->upload($request->file('halaman_depan'), 'temp');
            $pathBelakang = $this->fileStorage->upload($request->file('halaman_belakang'), 'temp');

            $newPdfPath = $this->buatPDFdariGambar([
                Storage::disk('local')->path($pathDepan),
                Storage::disk('local')->path($pathBelakang),
            ]);

            $this->fileStorage->delete($pathDepan);
            $this->fileStorage->delete($pathBelakang);
            $this->fileStorage->delete($ijazah->file_path);

            $data['file_path'] = $newPdfPath;
        }

        $ijazah->update($data);

        LogAktivitas::record('UPDATE_IJAZAH', "Memperbarui arsip ijazah dengan ID Dokumen: {$ijazah->id}");

        return $this->success($this->mapIjazah($ijazah->fresh('user')), 'Data ijazah berhasil diperbarui.');
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        if (! $request->user()->hasRole('admin')) {
            return $this->forbidden('Hanya admin yang dapat menghapus data ijazah.');
        }

        $ijazah = Ijazah::find($id);

        if (! $ijazah) {
            return $this->notFound('Data ijazah tidak ditemukan.');
        }

        $this->fileStorage->delete($ijazah->file_path);
        $ijazah->delete();

        LogAktivitas::record('HAPUS_IJAZAH', "Menghapus arsip ijazah ID: {$ijazah->id}");

        return $this->success(null, 'Data ijazah berhasil dihapus.');
    }

    public function download(Request $request, int $id)
    {
        $ijazah = Ijazah::find($id);

        if (! $ijazah) {
            return $this->notFound('Data ijazah tidak ditemukan.');
        }

        $user = $request->user();
        if (($user->hasRole('siswa') && $ijazah->user_id !== $user->id) || ! $user->hasRole(['admin', 'siswa'])) {
            return $this->forbidden('Anda tidak berhak mengunduh dokumen ini.');
        }

        $absolutePath = Storage::disk('local')->path($ijazah->file_path);

        if (! file_exists($absolutePath)) {
            return $this->notFound('File ijazah fisik tidak ditemukan.');
        }

        return Storage::disk('local')->download($ijazah->file_path, $ijazah->getNama().'_ijazah.pdf');
    }

    private function buatPDFdariGambar(array $gambarPaths): string
    {
        $filename = 'ijazah_gabungan_'.time().'.pdf';
        $finalPath = 'ijazah/'.$filename;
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

    private function mapIjazah(Ijazah $ijazah): array
    {
        return [
            'id' => $ijazah->id,
            'nis' => $ijazah->nis,
            'nomor_ijazah' => $ijazah->nomor_ijazah,
            'npsn' => $ijazah->npsn,
            'tahun_lulus' => $ijazah->tahun_lulus,
            'file_path' => $ijazah->file_path,
            'siswa' => $ijazah->user ? [
                'id' => $ijazah->user->id,
                'nama' => $ijazah->user->nama,
                'nomor_identitas' => $ijazah->user->nomor_identitas,
                'kelas' => $ijazah->user->kelas,
            ] : null,
            'created_by' => $ijazah->getCreatedBy(),
            'created_at' => $ijazah->getCreatedAt(),
            'updated_by' => $ijazah->getUpdatedBy(),
            'updated_at' => $ijazah->getUpdatedAt(),
        ];
    }
}
