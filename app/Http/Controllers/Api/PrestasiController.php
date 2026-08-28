<?php

namespace App\Http\Controllers\Api;

use App\Models\LogAktivitas;
use App\Models\Prestasi;
use App\Services\FileStorage;
use App\Services\OCRService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PrestasiController extends ApiController
{
    public function __construct(
        protected OCRService $ocrService,
        protected FileStorage $fileStorage,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $search = $request->query('search');
        $kategori = $request->query('kategori');
        $tahun = $request->query('tahun');

        $query = Prestasi::with('user');

        if ($user->hasRole('siswa')) {
            $query->where('user_id', $user->id);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_prestasi', 'like', "%{$search}%")
                    ->orWhere('tahun_ajaran', 'like', "%{$search}%")
                    ->orWhere('tingkat', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('nama', 'like', "%{$search}%")
                            ->orWhere('nomor_identitas', 'like', "%{$search}%");
                    });
            });
        }

        if ($kategori) {
            $query->where('kategori', $kategori);
        }

        if ($tahun) {
            $query->where('tahun_ajaran', 'like', "%{$tahun}%");
        }

        $prestasi = $query->latest()->get();

        return $this->success([
            'items' => $prestasi->map(fn (Prestasi $item) => $this->mapPrestasi($item))->values(),
            'total' => $prestasi->count(),
        ], 'Daftar prestasi berhasil diambil.');
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $prestasi = Prestasi::with('user')->find($id);

        if (! $prestasi) {
            return $this->notFound('Data prestasi tidak ditemukan.');
        }

        $user = $request->user();
        if ($user->hasRole('siswa') && $prestasi->user_id !== $user->id) {
            return $this->forbidden('Anda tidak berhak mengakses data prestasi ini.');
        }

        return $this->success($this->mapPrestasi($prestasi), 'Detail prestasi berhasil diambil.');
    }

    public function extractOCR(Request $request): JsonResponse
    {
        if (! $request->user()->hasRole('admin')) {
            return $this->forbidden('Hanya admin yang dapat melakukan ekstraksi data OCR prestasi.');
        }

        $validated = $request->validate([
            'student_id' => ['required', 'exists:users,id'],
            'file_prestasi' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ]);

        $file = $request->file('file_prestasi');
        $rawText = $this->ocrService->scanDocument($file->getRealPath());
        $ocrData = $this->ocrService->extractDataPrestasi($rawText);

        $tempPath = $this->fileStorage->upload($file, 'temp');

        return $this->success([
            'ocr' => $ocrData,
            'raw_text' => $this->ocrService->getTextPreview($rawText),
            'student_id' => (int) $validated['student_id'],
            'temp_file' => $tempPath,
        ], 'Hasil OCR berhasil diproses.');
    }

    public function store(Request $request): JsonResponse
    {
        if (! $request->user()->hasRole('admin')) {
            return $this->forbidden('Hanya admin yang dapat menambahkan data prestasi.');
        }

        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'nama_prestasi' => ['required', 'string'],
            'tingkat' => ['required', 'in:Kecamatan,Kabupaten,Provinsi,Nasional,Internasional'],
            'kategori' => ['required', 'in:Akademik,Non-Akademik'],
            'tanggal_diperoleh' => ['required', 'date'],
            'tahun_ajaran' => ['required', 'string'],
            'file_prestasi' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ]);

        $path = $this->fileStorage->upload($request->file('file_prestasi'), 'prestasi');

        $prestasi = Prestasi::create([
            'user_id' => $validated['user_id'],
            'nama_prestasi' => $validated['nama_prestasi'],
            'tingkat' => $validated['tingkat'],
            'kategori' => $validated['kategori'],
            'tanggal_diperoleh' => $validated['tanggal_diperoleh'],
            'tahun_ajaran' => $validated['tahun_ajaran'],
            'file_path' => $path,
            'created_by' => $request->user()->id,
        ]);

        LogAktivitas::record(
            'TAMBAH_PRESTASI',
            "Berhasil mencatat prestasi baru: '{$prestasi->nama_prestasi}' untuk siswa ID: {$validated['user_id']}"
        );

        return $this->success($this->mapPrestasi($prestasi->load('user')), 'Data prestasi berhasil disimpan.', 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        if (! $request->user()->hasRole('admin')) {
            return $this->forbidden('Hanya admin yang dapat memperbarui data prestasi.');
        }

        $prestasi = Prestasi::find($id);

        if (! $prestasi) {
            return $this->notFound('Data prestasi tidak ditemukan.');
        }

        $validated = $request->validate([
            'nama_prestasi' => ['required', 'string'],
            'tingkat' => ['required', 'in:Kecamatan,Kabupaten,Provinsi,Nasional,Internasional'],
            'kategori' => ['required', 'in:Akademik,Non-Akademik'],
            'tanggal_diperoleh' => ['required', 'date'],
            'tahun_ajaran' => ['required', 'string'],
            'file_prestasi' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ]);

        $data = [
            'nama_prestasi' => $validated['nama_prestasi'],
            'tingkat' => $validated['tingkat'],
            'kategori' => $validated['kategori'],
            'tanggal_diperoleh' => $validated['tanggal_diperoleh'],
            'tahun_ajaran' => $validated['tahun_ajaran'],
            'updated_by' => $request->user()->id,
        ];

        if ($request->hasFile('file_prestasi')) {
            $newPath = $this->fileStorage->replace($prestasi->file_path, $request->file('file_prestasi'), 'prestasi');
            $data['file_path'] = $newPath;
        }

        $prestasi->update($data);

        LogAktivitas::record('UPDATE_PRESTASI', "Memperbarui data prestasi dengan ID Dokumen: {$prestasi->id}");

        return $this->success($this->mapPrestasi($prestasi->fresh('user')), 'Data prestasi berhasil diperbarui.');
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        if (! $request->user()->hasRole('admin')) {
            return $this->forbidden('Hanya admin yang dapat menghapus data prestasi.');
        }

        $prestasi = Prestasi::find($id);

        if (! $prestasi) {
            return $this->notFound('Data prestasi tidak ditemukan.');
        }

        $this->fileStorage->delete($prestasi->file_path);
        $prestasi->delete();

        LogAktivitas::record('HAPUS_PRESTASI', "Menghapus data prestasi ID: {$prestasi->id}");

        return $this->success(null, 'Data prestasi berhasil dihapus.');
    }

    public function download(Request $request, int $id)
    {
        $prestasi = Prestasi::find($id);

        if (! $prestasi) {
            return $this->notFound('Data prestasi tidak ditemukan.');
        }

        $user = $request->user();
        if (($user->hasRole('siswa') && $prestasi->user_id !== $user->id) || ! $user->hasRole(['admin', 'siswa'])) {
            return $this->forbidden('Anda tidak berhak mengunduh dokumen ini.');
        }

        $absolutePath = Storage::disk('local')->path($prestasi->file_path);

        if (! file_exists($absolutePath)) {
            return $this->notFound('File prestasi fisik tidak ditemukan.');
        }

        $filename = $prestasi->getNama().'_prestasi.'.pathinfo($absolutePath, PATHINFO_EXTENSION);

        return Storage::disk('local')->download($prestasi->file_path, $filename);
    }

    private function mapPrestasi(Prestasi $prestasi): array
    {
        return [
            'id' => $prestasi->id,
            'nama_prestasi' => $prestasi->nama_prestasi,
            'tingkat' => $prestasi->tingkat,
            'kategori' => $prestasi->kategori,
            'tanggal_diperoleh' => $prestasi->tanggal_diperoleh,
            'tahun_ajaran' => $prestasi->tahun_ajaran,
            'file_path' => $prestasi->file_path,
            'siswa' => $prestasi->user ? [
                'id' => $prestasi->user->id,
                'nama' => $prestasi->user->nama,
                'nomor_identitas' => $prestasi->user->nomor_identitas,
                'kelas' => $prestasi->user->kelas,
            ] : null,
            'created_by' => $prestasi->getCreatedBy(),
            'created_at' => $prestasi->getCreatedAt(),
            'updated_by' => $prestasi->getUpdatedBy(),
            'updated_at' => $prestasi->getUpdatedAt(),
        ];
    }
}
