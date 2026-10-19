<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\MengaturKelasDiampu;
use App\Models\CatatanWaliKelas;
use App\Models\User;
use Illuminate\Http\Request;

class CatatanWaliKelasController extends Controller
{
    use MengaturKelasDiampu;

    public function index(Request $request)
    {
        $tahunAjarans = $this->tahunAjaransDipilih();

        // Wali kelas hanya bisa input untuk kelas yang diampu
        $kelasDiampu = $this->kelasDiampu();

        $kelas = $request->query('kelas');
        $tahunAjaranId = $request->query('tahun_ajaran_id') ?? $this->tahunAjaranAktif()?->id;

        $siswa = collect();
        $catatanMap = collect();

        if ($kelas && $tahunAjaranId) {
            $siswa = User::whereHas('roles', fn ($q) => $q->where('kode', 'siswa'))->where('kelas', $kelas)->orderBy('nama')->get();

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
            abort_unless($this->bolehAksesKelas($siswa->kelas, $tahunAjaranId), 403);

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
}
