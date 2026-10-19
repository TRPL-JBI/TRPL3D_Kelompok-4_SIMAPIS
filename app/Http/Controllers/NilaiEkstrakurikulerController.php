<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\MengaturKelasDiampu;
use App\Models\Ekstrakurikuler;
use App\Models\NilaiEkstrakurikuler;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class NilaiEkstrakurikulerController extends Controller
{
    use MengaturKelasDiampu;

    private const PREDIKAT_LIST = ['Baik', 'Cukup', 'Kurang'];

    public function index(Request $request)
    {
        $kelasDiampu = $this->kelasDiampu();
        $tahunAjarans = $this->tahunAjaransDipilih();
        $ekstras = Ekstrakurikuler::orderBy('nama_ekstra')->get();

        $kelas = $request->query('kelas');
        $tahunAjaranId = $request->query('tahun_ajaran_id') ?? $this->tahunAjaranAktif()?->id;
        $userId = $request->query('user_id');

        $siswa = collect();
        $nilaiBySiswa = collect();

        if ($kelas && $tahunAjaranId) {
            $siswa = User::whereHas('roles', fn ($q) => $q->where('kode', 'siswa'))->where('kelas', $kelas)->orderBy('nama')->get();

            $nilaiBySiswa = NilaiEkstrakurikuler::where('tahun_ajaran_id', $tahunAjaranId)
                ->whereIn('user_id', $siswa->pluck('id'))
                ->with('ekstrakurikuler')
                ->get()
                ->groupBy('user_id');
        }

        return view('nilai_ekstrakurikuler.index', compact(
            'kelasDiampu',
            'tahunAjarans',
            'ekstras',
            'kelas',
            'tahunAjaranId',
            'userId',
            'siswa',
            'nilaiBySiswa',
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tahun_ajaran_id' => 'required|exists:tahun_ajarans,id',
            'user_id' => 'required|exists:users,id',
            'ekstrakurikuler_id' => 'required|exists:ekstrakurikulers,id',
            'predikat' => ['required', Rule::in(self::PREDIKAT_LIST)],
            'keterangan' => 'nullable|string|max:255',
        ]);

        $siswa = User::findOrFail($request->user_id);

        // Validasi guru hanya boleh input siswa di kelas yang diampu
        abort_unless($this->bolehAksesKelas($siswa->kelas, $request->tahun_ajaran_id), 403);

        // Cegah duplikat: ekstra sama untuk siswa sama di tahun ajaran sama
        $exists = NilaiEkstrakurikuler::where('user_id', $request->user_id)
            ->where('tahun_ajaran_id', $request->tahun_ajaran_id)
            ->where('ekstrakurikuler_id', $request->ekstrakurikuler_id)
            ->exists();

        if ($exists) {
            return back()->withErrors(['ekstrakurikuler_id' => 'Siswa tersebut sudah memiliki ekstrakurikuler ini di tahun ajaran yang sama.']);
        }

        NilaiEkstrakurikuler::create([
            'user_id' => $request->user_id,
            'tahun_ajaran_id' => $request->tahun_ajaran_id,
            'ekstrakurikuler_id' => $request->ekstrakurikuler_id,
            'predikat' => $request->predikat,
            'keterangan' => $request->keterangan ?? $this->deskripsiOtomatis($request->predikat),
        ]);

        return redirect()->route('nilai-ekstrakurikuler.index', [
            'kelas' => $siswa->kelas,
            'tahun_ajaran_id' => $request->tahun_ajaran_id,
        ])->with('status', 'Nilai ekstrakurikuler berhasil disimpan.');
    }

    public function destroy($id)
    {
        $nilai = NilaiEkstrakurikuler::findOrFail($id);

        abort_unless($this->bolehAksesKelas($nilai->user->kelas, $nilai->tahun_ajaran_id), 403);

        $kelas = $nilai->user->kelas;
        $tahunAjaranId = $nilai->tahun_ajaran_id;

        $nilai->delete();

        return redirect()->route('nilai-ekstrakurikuler.index', [
            'kelas' => $kelas,
            'tahun_ajaran_id' => $tahunAjaranId,
        ])->with('status', 'Nilai ekstrakurikuler berhasil dihapus.');
    }

    private function deskripsiOtomatis($predikat)
    {
        return match ($predikat) {
            'Baik' => 'Siswa menunjukkan kemampuan baik dalam kegiatan ekstrakurikuler.',
            'Cukup' => 'Siswa menunjukkan kemampuan cukup dalam kegiatan ekstrakurikuler.',
            default => 'Siswa masih perlu bimbingan dalam kegiatan ekstrakurikuler.',
        };
    }
}
