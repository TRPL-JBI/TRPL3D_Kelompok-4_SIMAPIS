<?php

namespace App\Http\Controllers;

use App\Models\CatatanWaliKelas;
use App\Models\MataPelajaran;
use App\Models\NilaiEkstrakurikuler;
use App\Models\NilaiPengetahuanRapor;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Models\WaliKelas;
use Illuminate\Http\Request;

class RaporKelasController extends Controller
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
        $mapels = collect();
        $nilaiPengetahuan = collect();
        $ekstra = collect();
        $catatan = collect();

        if ($kelas && $tahunAjaranId) {
            $siswa = User::where('role', 'siswa')->where('kelas', $kelas)->orderBy('nama')->get();
            $mapels = MataPelajaran::where('kelas', $kelas)->where('is_aktif', true)->orderBy('nama_mapel')->get();

            $siswaIds = $siswa->pluck('id');
            $mapelIds = $mapels->pluck('id');

            $nilaiPengetahuan = NilaiPengetahuanRapor::where('tahun_ajaran_id', $tahunAjaranId)
                ->whereIn('user_id', $siswaIds)
                ->whereIn('mapel_id', $mapelIds)
                ->get()
                ->groupBy('user_id');

            $ekstra = NilaiEkstrakurikuler::where('tahun_ajaran_id', $tahunAjaranId)
                ->whereIn('user_id', $siswaIds)
                ->with('ekstrakurikuler')
                ->get()
                ->groupBy('user_id');

            $catatan = CatatanWaliKelas::where('tahun_ajaran_id', $tahunAjaranId)
                ->whereIn('user_id', $siswaIds)
                ->get()
                ->keyBy('user_id');
        }

        return view('rapor_kelas.index', compact(
            'tahunAjarans',
            'kelasDiampu',
            'kelas',
            'tahunAjaranId',
            'siswa',
            'mapels',
            'nilaiPengetahuan',
            'ekstra',
            'catatan',
        ));
    }

    public function updateNilai(Request $request)
    {
        $request->validate([
            'tahun_ajaran_id' => 'required|exists:tahun_ajarans,id',
            'nilai' => 'required|array',
            'nilai.*.*' => 'nullable|numeric|min:0|max:100',
        ]);

        $tahunAjaranId = $request->tahun_ajaran_id;
        $bulk = $request->input('nilai', []);

        foreach ($bulk as $userId => $mapelValues) {
            $siswa = User::findOrFail($userId);
            abort_unless($this->bolehAksesKelas($siswa->kelas), 403);

            foreach ($mapelValues as $mapelId => $nilai) {
                if ($nilai === null || $nilai === '') {
                    continue;
                }

                NilaiPengetahuanRapor::updateOrCreate(
                    [
                        'user_id' => $userId,
                        'tahun_ajaran_id' => $tahunAjaranId,
                        'mapel_id' => $mapelId,
                    ],
                    [
                        'nilai' => $nilai,
                        'deskripsi' => $this->deskripsiPengetahuan($nilai),
                    ]
                );
            }
        }

        return redirect()->back()->with('status', 'Nilai berhasil diperbarui.');
    }

    public function updateCatatan(Request $request)
    {
        $request->validate([
            'tahun_ajaran_id' => 'required|exists:tahun_ajarans,id',
            'catatan.*' => 'nullable|string|max:500',
        ]);

        $tahunAjaranId = $request->tahun_ajaran_id;

        foreach ($request->input('catatan', []) as $userId => $isiCatatan) {
            if ($isiCatatan === null || $isiCatatan === '') {
                continue;
            }

            $siswa = User::findOrFail($userId);
            abort_unless($this->bolehAksesKelas($siswa->kelas), 403);

            CatatanWaliKelas::updateOrCreate(
                [
                    'user_id' => $userId,
                    'tahun_ajaran_id' => $tahunAjaranId,
                ],
                [
                    'guru_id' => auth()->id(),
                    'catatan' => $isiCatatan,
                ]
            );
        }

        return redirect()->back()->with('status', 'Catatan wali kelas berhasil diperbarui.');
    }

    private function kelasDiampu()
    {
        $guru = auth()->user();

        if ($guru->hasRole('guru')) {
            return WaliKelas::where('guru_id', $guru->id)->pluck('kelas')->unique();
        }

        return collect(['I (Satu)', 'II (Dua)', 'III (Tiga)', 'IV (Empat)', 'V (Lima)', 'VI (Enam)']);
    }

    private function bolehAksesKelas($kelas)
    {
        $guru = auth()->user();

        if ($guru->hasRole('guru')) {
            return $this->kelasDiampu()->contains($kelas);
        }

        return true;
    }

    private function deskripsiPengetahuan($nilai)
    {
        $nilai = (float) $nilai;

        return match (true) {
            $nilai >= 90 => 'Sangat baik dalam menguasai materi pembelajaran.',
            $nilai >= 80 => 'Baik dalam menguasai materi pembelajaran.',
            $nilai >= 70 => 'Cukup baik dalam menguasai materi pembelajaran, perlu terus berlatih.',
            default => 'Perlu bimbingan untuk menguasai materi pembelajaran.',
        };
    }
}