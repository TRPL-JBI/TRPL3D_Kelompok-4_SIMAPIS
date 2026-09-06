<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use App\Models\NilaiPengetahuanRapor;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Models\WaliKelas;
use Illuminate\Http\Request;

class NilaiPengetahuanController extends Controller
{
    private const KELAS_LIST = ['I (Satu)', 'II (Dua)', 'III (Tiga)', 'IV (Empat)', 'V (Lima)', 'VI (Enam)'];

    /**
     * Menampilkan halaman input nilai pengetahuan.
     * Guru memilih kelas, tahun ajaran, lalu mapel → form bulk input per siswa.
     */
    public function index(Request $request)
    {
        $guru = auth()->user();

        $tahunAjarans = TahunAjaran::orderBy('tahun_awal', 'desc')->orderByRaw("CASE WHEN semester = 'Ganjil' THEN 0 ELSE 1 END")->get();

        // Kelas yang diampu guru (dari tabel wali_kelas; jika admin, semua kelas)
        $kelasDiampu = collect(self::KELAS_LIST);
        if ($guru->hasRole('guru')) {
            $kelasDiampu = WaliKelas::where('guru_id', $guru->id)->pluck('kelas');
        }

        $tahunAjaranId = $request->query('tahun_ajaran_id');
        $kelas = $request->query('kelas');
        $mapelId = $request->query('mapel_id');

        $mapels = collect();
        $siswa = collect();
        $nilaiMap = collect();

        if ($tahunAjaranId && $kelas) {
            $mapels = MataPelajaran::where('kelas', $kelas)
                ->where('is_aktif', true)
                ->orderBy('nama_mapel')
                ->get();

            if ($mapelId) {
                $siswa = User::where('role', 'siswa')
                    ->where('kelas', $kelas)
                    ->orderBy('nama')
                    ->get();

                $nilaiMap = NilaiPengetahuanRapor::where('tahun_ajaran_id', $tahunAjaranId)
                    ->where('mapel_id', $mapelId)
                    ->whereIn('user_id', $siswa->pluck('id'))
                    ->get()
                    ->keyBy('user_id');
            }
        }

        return view('nilai_pengetahuan.index', compact(
            'tahunAjarans',
            'kelasDiampu',
            'tahunAjaranId',
            'kelas',
            'mapelId',
            'mapels',
            'siswa',
            'nilaiMap',
        ));
    }

    /**
     * Menyimpan nilai pengetahuan secara bulk untuk semua siswa pada 1 mapel.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tahun_ajaran_id' => 'required|exists:tahun_ajarans,id',
            'mapel_id' => 'required|exists:mata_pelajarans,id',
            'nilai' => 'required|array',
            'nilai.*' => 'nullable|numeric|min:0|max:100',
        ]);

        $tahunAjaranId = $request->tahun_ajaran_id;
        $mapelId = $request->mapel_id;
        $mapel = MataPelajaran::findOrFail($mapelId);

        // Validasi guru hanya boleh input untuk kelas yang diampu
        $this->authorizeKelas($mapel->kelas);

        $bulk = $request->input('nilai', []);

        foreach ($bulk as $userId => $nilai) {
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
                    'deskripsi' => $this->generateDeskripsi($nilai),
                ]
            );
        }

        return redirect()->back()->with('status', 'Nilai pengetahuan berhasil disimpan.');
    }

    private function authorizeKelas($kelas)
    {
        $guru = auth()->user();

        if ($guru->hasRole('guru')) {
            $diampu = WaliKelas::where('guru_id', $guru->id)->pluck('kelas');
            abort_unless($diampu->contains($kelas), 403);
        }
    }

    private function generateDeskripsi($nilai)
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
