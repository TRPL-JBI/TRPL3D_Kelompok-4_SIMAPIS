<?php

namespace App\Http\Controllers;

use App\Models\CatatanWaliKelas;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Models\WaliKelas;
use Illuminate\Http\Request;

class CatatanWaliKelasController extends Controller
{
    public function index(Request $request)
    {
        $tahunAjarans = TahunAjaran::orderBy('tahun_awal', 'desc')
            ->orderByRaw("CASE WHEN semester = 'Ganjil' THEN 0 ELSE 1 END")
            ->get();

        // Wali kelas hanya bisa input untuk kelas yang diampu
        $kelasDiampu = $this->kelasDiampu();

        $kelas = $request->query('kelas');
        $tahunAjaranId = $request->query('tahun_ajaran_id');

        $siswa = collect();
        $catatanMap = collect();

        if ($kelas && $tahunAjaranId) {
            $siswa = User::where('role', 'siswa')->where('kelas', $kelas)->orderBy('nama')->get();

            $catatanMap = CatatanWaliKelas::where('tahun_ajaran_id', $tahunAjaranId)
                ->whereIn('user_id', $siswa->pluck('id'))
                ->get()
                ->keyBy('user_id');
        }

        return view('catatan_wali_kelas.index', compact(
            'tahunAjarans',
            'kelasDiampu',
            'kelas',
            'tahunAjaranId',
            'siswa',
            'catatanMap',
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tahun_ajaran_id' => 'required|exists:tahun_ajarans,id',
            'catatan' => 'required|array',
            'catatan.*' => 'nullable|string|max:500',
        ]);

        $tahunAjaranId = $request->tahun_ajaran_id;
        $allSiswa = array_keys($request->input('catatan', []));

        foreach ($request->input('catatan', []) as $userId => $isiCatatan) {
            if ($isiCatatan === null || $isiCatatan === '') {
                continue;
            }

            $siswa = User::findOrFail($userId);

            // Pastikan guru adalah wali kelas untuk kelas siswa tersebut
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

        return redirect()->back()->with('status', 'Catatan wali kelas berhasil disimpan.');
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
}