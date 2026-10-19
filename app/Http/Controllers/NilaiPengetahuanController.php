<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\MengaturKelasDiampu;
use App\Models\MataPelajaran;
use App\Models\NilaiPengetahuanRapor;
use App\Models\User;
use Illuminate\Http\Request;

class NilaiPengetahuanController extends Controller
{
    use MengaturKelasDiampu;

    /**
     * Menampilkan halaman input nilai pengetahuan.
     * Guru memilih kelas, tahun ajaran, lalu mapel → form bulk input per siswa.
     */
    public function index(Request $request)
    {
        $tahunAjarans = $this->tahunAjaransDipilih();

        // Sesuai SKPL FR-15, hanya wali kelas yang mengampu kelas tersebut
        // pada tahun ajaran aktif yang dapat menginput nilai (admin tidak
        // memiliki hak akses ini).
        $kelasDiampu = $this->kelasDiampu();

        $tahunAjaranId = $request->query('tahun_ajaran_id') ?? $this->tahunAjaranAktif()?->id;
        $kelas = $request->query('kelas');
        $mapelId = $request->query('mapel_id');

        $mapels = collect();
        $siswa = collect();
        $nilaiMap = collect();

        if ($tahunAjaranId && $kelas) {
            $this->authorizeKelas($kelas, $tahunAjaranId);

            $mapels = MataPelajaran::where('kelas', $kelas)
                ->where('is_aktif', true)
                ->orderBy('nama_mapel')
                ->get();

            if ($mapelId) {
                $mapel = $mapels->firstWhere('id', (int) $mapelId);
                abort_unless($mapel, 404, 'Mata pelajaran tidak ditemukan pada kelas ini.');

                $siswa = User::whereHas('roles', fn ($q) => $q->where('kode', 'siswa'))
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

        // Validasi guru hanya boleh input untuk kelas yang diampu pada tahun ajaran aktif
        $this->authorizeKelas($mapel->kelas, $tahunAjaranId);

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
