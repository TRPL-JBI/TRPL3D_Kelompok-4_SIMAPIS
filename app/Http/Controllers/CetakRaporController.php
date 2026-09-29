<?php

namespace App\Http\Controllers;

use App\Models\KenaikanKelas;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Models\WaliKelas;
use App\Services\RaporPdfService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class CetakRaporController extends Controller
{
    public function index(Request $request)
    {
        $tahunAjarans = TahunAjaran::orderBy('tahun_awal', 'desc')
            ->orderByRaw("CASE WHEN semester = 'Ganjil' THEN 0 ELSE 1 END")
            ->get();

        $kelasDiampu = $this->kelasDiampu();

        $kelas = $request->query('kelas');
        $tahunAjaranId = $request->query('tahun_ajaran_id');

        $siswa = collect();

        if ($kelas && $tahunAjaranId) {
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

    public function generate(Request $request, RaporPdfService $service)
    {
        $request->validate([
            'siswa_id' => 'required|exists:users,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajarans,id',
            'keputusan' => 'nullable|in:naik,tidak',
        ]);

        $siswa = User::findOrFail($request->siswa_id);
        abort_unless($this->bolehAksesKelas($siswa->kelas), 403);

        $tahunAjaran = TahunAjaran::findOrFail($request->tahun_ajaran_id);

        $path = $service->generate($siswa, $tahunAjaran, $tahunAjaran->semester, $request->input('keputusan', 'naik'));

        $this->terapkanKenaikanKelas($siswa, $tahunAjaran, $request->input('keputusan', 'naik'));

        $filename = 'rapor_' . $siswa->nomor_identitas . '_' . $tahunAjaran->tahun_awal . '_' . $tahunAjaran->tahun_akhir . '.pdf';

        return Storage::disk('public')->download($path, $filename);
    }

    public function generateMassal(Request $request, RaporPdfService $service)
    {
        $request->validate([
            'kelas' => 'required|string',
            'tahun_ajaran_id' => 'required|exists:tahun_ajarans,id',
            'keputusan' => 'nullable|in:naik,tidak',
        ]);

        abort_unless($this->bolehAksesKelas($request->kelas), 403);

        $tahunAjaran = TahunAjaran::findOrFail($request->tahun_ajaran_id);
        $siswa = User::whereHas('roles', fn ($q) => $q->where('kode', 'siswa'))->where('kelas', $request->kelas)->orderBy('nama')->get();

        $paths = [];
        foreach ($siswa as $s) {
            $paths[$s->nomor_identitas] = storage_path('app/public/' . $service->generate($s, $tahunAjaran, $tahunAjaran->semester, $request->input('keputusan', 'naik')));
            $this->terapkanKenaikanKelas($s, $tahunAjaran, $request->input('keputusan', 'naik'));
        }

        $zipPath = storage_path('app/public/rapors-cetak/rapor_kelas_' . time() . '.zip');
        $zip = new ZipArchive();
        $zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        foreach ($paths as $nisn => $file) {
            $zip->addFile($file, 'rapor_' . $nisn . '_' . $tahunAjaran->tahun_awal . '_' . $tahunAjaran->tahun_akhir . '.pdf');
        }
        $zip->close();

        // Bersihkan file PDF individual
        foreach ($paths as $file) {
            if (file_exists($file)) {
                unlink($file);
            }
        }

        return Storage::disk('public')->download(
            'rapors-cetak/' . basename($zipPath),
            'rapor_' . $request->kelas . '_' . $tahunAjaran->tahun_awal . '_' . $tahunAjaran->tahun_akhir . '.zip'
        );
    }

    /**
     * Sesuaikan kelas siswa otomatis dengan keputusan pada rapor semester Genap:
     * - "Naik Kelas"        -> kelas dinaikkan satu tingkat (maksimal sekali per tahun ajaran)
     * - "Tinggal Kelas"     -> kelas dikembalikan ke kelas asal bila sebelumnya naik otomatis
     *
     * Penyesuaian dicatat di tabel kenaikan_kelas, sehingga rapor yang dicetak
     * ulang tidak menyebabkan kelas naik/berubah berkali-kali, dan keputusan
     * terbaru (mis. dibatalkan setelah sempat naik) tetap berlaku.
     */
    private function terapkanKenaikanKelas(User $siswa, TahunAjaran $tahunAjaran, string $keputusan): void
    {
        if ($tahunAjaran->semester !== 'Genap') {
            return;
        }

        $riwayat = KenaikanKelas::where('user_id', $siswa->id)
            ->where('tahun_ajaran_id', $tahunAjaran->id)
            ->first();

        if ($keputusan === 'tidak') {
            if ($riwayat && $siswa->kelas === $riwayat->kelas_tujuan) {
                $siswa->update(['kelas' => $riwayat->kelas_asal]);
                $riwayat->delete();
            }

            return;
        }

        if ($riwayat) {
            return;
        }

        $kelasBaru = RaporPdfService::kelasBerikut($siswa->kelas);

        if ($kelasBaru === null) {
            return;
        }

        $kelasAsal = $siswa->kelas;
        $siswa->update(['kelas' => $kelasBaru]);

        KenaikanKelas::create([
            'user_id' => $siswa->id,
            'tahun_ajaran_id' => $tahunAjaran->id,
            'kelas_asal' => $kelasAsal,
            'kelas_tujuan' => $kelasBaru,
        ]);
    }

    private function kelasDiampu()
    {
        $guru = auth()->user();

        if ($guru->hasRole('guru') && ! $guru->hasRole('admin')) {
            return WaliKelas::where('guru_id', $guru->id)->pluck('kelas')->unique();
        }

        return collect(['I (Satu)', 'II (Dua)', 'III (Tiga)', 'IV (Empat)', 'V (Lima)', 'VI (Enam)']);
    }

    private function bolehAksesKelas($kelas)
    {
        $guru = auth()->user();

        if ($guru->hasRole('guru') && ! $guru->hasRole('admin')) {
            return $this->kelasDiampu()->contains($kelas);
        }

        return true;
    }
}