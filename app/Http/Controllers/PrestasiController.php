<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Prestasi;
use App\Models\LogAktivitas;
use App\Services\OCRService;
use App\Services\FileStorage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PrestasiController extends Controller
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
        $kategori = request('kategori');
        $tahun = request('tahun');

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
        $tahunList = Prestasi::select('tahun_ajaran')->distinct()->orderBy('tahun_ajaran', 'desc')->pluck('tahun_ajaran');

        return view('prestasi.index', compact('prestasi', 'tahunList'));
    }

    public function create()
    {
        if (!auth()->user()->hasRole('admin')) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengunggah data prestasi.');
        }

        $siswa = \App\Models\User::whereHas('roles', fn ($q) => $q->where('kode', 'siswa'))->orderBy('nama')->get();
        return view('prestasi.create', compact('siswa'));
    }

    public function upload($siswaId)
    {
        if (!auth()->user()->hasRole('admin')) {
            abort(403);
        }

        $siswa = \App\Models\User::findOrFail($siswaId);
        if (! $siswa->hasRole('siswa')) {
            abort(400, 'User terpilih bukan siswa.');
        }

        return view('prestasi.upload', compact('siswa'));
    }

    public function extractOCR(Request $request)
    {
        if (!auth()->user()->hasRole('admin')) {
            abort(403);
        }

        $this->validasiRequest($request);

        // OCR via Tesseract — SEBELUM file dipindah
        $file = $request->file('file_prestasi');
        $filePath = $file->getRealPath();
        $rawText = $this->ocrService->scanDocument($filePath);
        $ocrData = $this->ocrService->extractDataPrestasi($rawText);

        $tempPath = $this->fileStorage->upload($file, 'temp');

        $siswa = \App\Models\User::findOrFail($request->student_id);

        return view('prestasi.konfirmasi', [
            'ocrData'  => $ocrData,
            'rawText'  => $rawText,
            'siswa'    => $siswa,
            'file_prestasi' => $tempPath,
        ]);
    }

    public function store(Request $request)
    {
        if (!auth()->user()->hasRole('admin')) {
            abort(403);
        }

        $request->validate([
            'user_id'           => 'required|exists:users,id',
            'nama_prestasi'     => 'required|string',
            'tingkat'           => 'required|in:Kecamatan,Kabupaten,Provinsi,Nasional,Internasional',
            'kategori'          => 'required|in:Akademik,Non-Akademik',
            'tanggal_diperoleh' => 'required|date',
            'tahun_ajaran'      => 'required|string',
            'file_prestasi'     => 'required|string',
        ]);

        $path = $this->pindahkanFileTemp($request->file_prestasi);

        $prestasi = Prestasi::create([
            'user_id'           => $request->user_id,
            'nama_prestasi'     => $request->nama_prestasi,
            'tingkat'           => $request->tingkat,
            'kategori'          => $request->kategori,
            'tanggal_diperoleh' => $request->tanggal_diperoleh,
            'tahun_ajaran'      => $request->tahun_ajaran,
            'file_path'         => $path,
            'created_by'        => auth()->id()
        ]);

        LogAktivitas::record(
            'TAMBAH_PRESTASI', 
            "Berhasil mencatat prestasi baru: '{$prestasi->nama_prestasi}' untuk siswa ID: {$request->user_id}"
        );

        return redirect()->route('prestasi.index')->with('success', 'Data prestasi berhasil disimpan.');
    }

    public function show($id)
    {
        $prestasi = Prestasi::findOrFail($id);
        $user = auth()->user();

        if ($user->hasRole('siswa') && $prestasi->user_id !== $user->id) {
            abort(403, 'Akses ditolak.');
        }

        return view('prestasi.show', compact('prestasi'));
    }

    public function edit($id)
    {
        if (!auth()->user()->hasRole('admin')) {
            abort(403);
        }

        $prestasi = Prestasi::findOrFail($id);
        return view('prestasi.edit', compact('prestasi'));
    }

    public function update(Request $request, $id)
    {
        if (!auth()->user()->hasRole('admin')) {
            abort(403);
        }

        $prestasi = Prestasi::findOrFail($id);

        $request->validate([
            'nama_prestasi'     => 'required|string',
            'tingkat'           => 'required|in:Kecamatan,Kabupaten,Provinsi,Nasional,Internasional',
            'kategori'          => 'required|in:Akademik,Non-Akademik',
            'tanggal_diperoleh' => 'required|date',
            'tahun_ajaran'      => 'required|string',
        ]);

        if ($request->hasFile('file_prestasi')) {
            $this->validasiRequest($request);
            $newPath = $this->fileStorage->replace($prestasi->file_path, $request->file('file_prestasi'), 'prestasi');
            $prestasi->file_path = $newPath;
        }

        $prestasi->update([
            'nama_prestasi'     => $request->nama_prestasi,
            'tingkat'           => $request->tingkat,
            'kategori'          => $request->kategori,
            'tanggal_diperoleh' => $request->tanggal_diperoleh,
            'tahun_ajaran'      => $request->tahun_ajaran,
            'updated_by'        => auth()->id()
        ]);

        LogAktivitas::record(
            'UPDATE_PRESTASI', 
            "Memperbarui data prestasi dengan ID Dokumen: {$prestasi->id}"
        );

        return redirect()->route('prestasi.index')->with('success', 'Data prestasi berhasil diperbarui.');
    }

    public function download($id): BinaryFileResponse
    {
        $prestasi = Prestasi::findOrFail($id);
        $user = auth()->user();

        if ($user->hasRole('siswa') && $prestasi->user_id !== $user->id) {
            abort(403, 'Anda tidak berhak mengunduh dokumen ini.');
        }

        if (! $user->hasRole(['admin', 'siswa', 'kepala sekolah'])) {
            abort(403, 'Anda tidak berhak mengunduh dokumen ini.');
        }

        $disk = Storage::disk('public')->exists($prestasi->file_path) ? 'public' : 'local';
        $absolutePath = Storage::disk('local')->path($prestasi->file_path);

        if (!file_exists($absolutePath)) {
            return redirect()->route('prestasi.index')
                ->with('error', 'File prestasi fisik tidak ditemukan. Unggah ulang file terlebih dahulu.');
        }

        return response()->download($absolutePath, $prestasi->getNama() . '_prestasi.' . pathinfo($absolutePath, PATHINFO_EXTENSION));
    }

    public function cetak($id)
    {
        $prestasi = Prestasi::findOrFail($id);
        $user = auth()->user();

        if ($user->hasRole('siswa') && $prestasi->user_id !== $user->id) {
            abort(403);
        }

        if (! $user->hasRole(['admin', 'siswa', 'kepala sekolah'])) {
            abort(403);
        }

        return view('prestasi.cetak', compact('prestasi'));
    }

    public function file($id)
    {
        $prestasi = Prestasi::findOrFail($id);
        $user = auth()->user();

        if ($user->hasRole('siswa') && $prestasi->user_id !== $user->id) {
            abort(403);
        }

        $absolutePath = Storage::disk('local')->path($prestasi->file_path);

        if (!file_exists($absolutePath)) {
            return response('<div style="display:flex;align-items:center;justify-content:center;height:400px;font-family:Poppins,sans-serif;flex-direction:column;gap:12px;color:#6B7280;"><svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg><p style="font-size:14px;font-weight:500;margin:0;">File prestasi belum tersedia</p><p style="font-size:12px;margin:0;">Unggah ulang file untuk melihat pratinjau.</p></div>', 200)
                ->header('Content-Type', 'text/html');
        }

        return response(file_get_contents($absolutePath), 200, [
            'Content-Type' => mime_content_type($absolutePath),
            'Content-Disposition' => 'inline',
            'Content-Length' => filesize($absolutePath),
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function destroy($id)
    {
        if (!auth()->user()->hasRole('admin')) {
            abort(403);
        }

        $prestasi = Prestasi::findOrFail($id);
        $this->fileStorage->delete($prestasi->file_path);
        $prestasi->delete();

        LogAktivitas::record('HAPUS_PRESTASI', "Menghapus data prestasi ID: {$prestasi->id}");

        return redirect()->route('prestasi.index')->with('success', 'Data prestasi berhasil dihapus.');
    }

    private function pindahkanFileTemp(string $tempPath): string
    {
        $tempPath = $this->fileStorage->sanitizeTempPath($tempPath);
        $fullTemp = $this->fileStorage->resolveSafeTempPath($tempPath);

        $ext = pathinfo($tempPath, PATHINFO_EXTENSION) ?: 'jpg';
        $filename = 'prestasi_' . time() . '_' . \Illuminate\Support\Str::random(8) . '.' . $ext;
        $finalPath = 'prestasi/' . $filename;
        $fullDest = Storage::disk('local')->path($finalPath);

        $dir = dirname($fullDest);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        copy($fullTemp, $fullDest);
        $this->fileStorage->delete($tempPath);

        return $finalPath;
    }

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
