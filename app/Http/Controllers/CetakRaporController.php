<?php

namespace App\Http\Controllers;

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

        return view('cetak_rapor.index', compact(
            'tahunAjarans',
            'kelasDiampu',
            'kelas',
            'tahunAjaranId',
            'siswa',
        ));
    }

    public function generate(Request $request, RaporPdfService $service)
    {
        $request->validate([
            'siswa_id' => 'required|exists:users,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajarans,id',
        ]);

        $siswa = User::findOrFail($request->siswa_id);
        abort_unless($this->bolehAksesKelas($siswa->kelas), 403);

        $tahunAjaran = TahunAjaran::findOrFail($request->tahun_ajaran_id);

        $path = $service->generate($siswa, $tahunAjaran, $tahunAjaran->semester);

        $filename = 'rapor_' . $siswa->nomor_identitas . '_' . $tahunAjaran->tahun_awal . '_' . $tahunAjaran->tahun_akhir . '.pdf';

        return Storage::disk('public')->download($path, $filename);
    }

    public function generateMassal(Request $request, RaporPdfService $service)
    {
        $request->validate([
            'kelas' => 'required|string',
            'tahun_ajaran_id' => 'required|exists:tahun_ajarans,id',
        ]);

        abort_unless($this->bolehAksesKelas($request->kelas), 403);

        $tahunAjaran = TahunAjaran::findOrFail($request->tahun_ajaran_id);
        $siswa = User::whereHas('roles', fn ($q) => $q->where('kode', 'siswa'))->where('kelas', $request->kelas)->orderBy('nama')->get();

        $paths = [];
        foreach ($siswa as $s) {
            $paths[$s->nomor_identitas] = storage_path('app/public/' . $service->generate($s, $tahunAjaran, $tahunAjaran->semester));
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