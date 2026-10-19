<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\MengaturKelasDiampu;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Services\KenaikanKelasService;
use App\Services\RaporPdfService;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class CetakRaporController extends Controller
{
    use MengaturKelasDiampu;

    private const SEMUA_KELAS = ['I (Satu)', 'II (Dua)', 'III (Tiga)', 'IV (Empat)', 'V (Lima)', 'VI (Enam)'];

    /**
     * Admin bukan wali kelas, tetapi tetap boleh mencetak semua kelas pada
     * tahun ajaran aktif.
     */
    private function bolehAksesSemuaKelas(): bool
    {
        $user = auth()->user();

        return $user->hasRole('admin') || ! $user->hasRole('guru');
    }

    protected function kelasDiampu(?TahunAjaran $tahunAjaran = null): Collection
    {
        if (! $this->bolehAksesSemuaKelas()) {
            return $this->kelasSebagaiWaliKelas($tahunAjaran);
        }

        return collect(self::SEMUA_KELAS);
    }

    protected function bolehAksesKelas($kelas, $tahunAjaranId = null): bool
    {
        if (! $this->bolehAksesSemuaKelas()) {
            return $this->bolehAksesSebagaiWaliKelas($kelas, $tahunAjaranId);
        }

        return $this->tahunAjaranTerpilih($tahunAjaranId) !== null;
    }

    public function index(Request $request)
    {
        $tahunAjarans = $this->tahunAjaransDipilih();

        $kelasDiampu = $this->kelasDiampu();

        $kelas = $request->query('kelas');
        $tahunAjaranId = $request->query('tahun_ajaran_id') ?? $this->tahunAjaranAktif()?->id;

        $siswa = collect();

        if ($kelas && $tahunAjaranId) {
            $this->authorizeKelas($kelas, $tahunAjaranId);

            $siswa = User::whereHas('roles', fn ($q) => $q->where('kode', 'siswa'))->where('kelas', $kelas)->orderBy('nama')->get();
        }

        $taTerpilih = $tahunAjaranId ? $tahunAjarans->firstWhere('id', $tahunAjaranId) : null;

        return view('cetak_rapor.index', compact(
            'tahunAjarans',
            'kelasDiampu',
            'kelas',
            'tahunAjaranId',
            'siswa',
            'taTerpilih',
        ));
    }

    public function generate(Request $request, RaporPdfService $service, KenaikanKelasService $kenaikan)
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:users,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajarans,id',
            'keputusan' => 'nullable|in:naik,tidak',
        ]);

        $siswa = User::findOrFail($validated['siswa_id']);
        abort_unless($siswa->hasRole('siswa'), 404);

        $tahunAjaran = TahunAjaran::findOrFail($validated['tahun_ajaran_id']);

        // Keputusan yang sudah tersimpan di menu Akademik menang atas nilai
        // kiriman request, supaya PDF selalu mencerminkan keputusan akhir.
        $keputusan = $kenaikan->keputusanEfektif($siswa, $tahunAjaran, $validated['keputusan'] ?? null);
        $kelasRapor = $kenaikan->kelasRapor($siswa, $tahunAjaran);

        // Otorisasi memakai kelas rapor (kelas asal), bukan kelas siswa
        // terbaru — supaya rapor tetap bisa dicetak oleh wali kelas asalnya
        // setelah siswa naik.
        abort_unless($this->bolehAksesKelas($kelasRapor, $tahunAjaran->id), 403);

        $path = $service->generate($siswa, $tahunAjaran, $tahunAjaran->semester, $keputusan, $kelasRapor);

        $filename = 'rapor_'.$siswa->nomor_identitas.'_'.$tahunAjaran->tahun_awal.'_'.$tahunAjaran->tahun_akhir.'.pdf';

        return Storage::disk('public')->download($path, $filename);
    }

    public function generateMassal(Request $request, RaporPdfService $service, KenaikanKelasService $kenaikan)
    {
        $validated = $request->validate([
            'kelas' => 'required|string',
            'tahun_ajaran_id' => 'required|exists:tahun_ajarans,id',
            'keputusan' => 'nullable|in:naik,tidak',
        ]);

        $tahunAjaran = TahunAjaran::findOrFail($validated['tahun_ajaran_id']);

        abort_unless($this->bolehAksesKelas($validated['kelas'], $tahunAjaran->id), 403);

        $siswa = User::whereHas('roles', fn ($q) => $q->where('kode', 'siswa'))->where('kelas', $validated['kelas'])->orderBy('nama')->get();

        $paths = [];
        foreach ($siswa as $s) {
            $keputusan = $kenaikan->keputusanEfektif($s, $tahunAjaran, $validated['keputusan'] ?? null);
            $kelasRapor = $kenaikan->kelasRapor($s, $tahunAjaran);

            $paths[$s->nomor_identitas] = storage_path('app/public/'.$service->generate($s, $tahunAjaran, $tahunAjaran->semester, $keputusan, $kelasRapor));
        }

        $zipPath = storage_path('app/public/rapors-cetak/rapor_kelas_'.time().'.zip');
        $zip = new ZipArchive;
        $zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        foreach ($paths as $nisn => $file) {
            $zip->addFile($file, 'rapor_'.$nisn.'_'.$tahunAjaran->tahun_awal.'_'.$tahunAjaran->tahun_akhir.'.pdf');
        }
        $zip->close();

        // Bersihkan file PDF individual
        foreach ($paths as $file) {
            if (file_exists($file)) {
                unlink($file);
            }
        }

        return Storage::disk('public')->download(
            'rapors-cetak/'.basename($zipPath),
            'rapor_'.$validated['kelas'].'_'.$tahunAjaran->tahun_awal.'_'.$tahunAjaran->tahun_akhir.'.zip'
        );
    }
}
