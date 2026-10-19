<?php

namespace App\Http\Controllers;

use App\Enums\Kelas;
use App\Models\MataPelajaran;
use App\Models\NilaiPengetahuanRapor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MataPelajaranController extends Controller
{
    public function index(Request $request)
    {
        $query = MataPelajaran::query();

        if ($request->filled('kelas')) {
            $query->where('kelas', $request->kelas);
        }

        // Diurutkan I sampai VI, bukan alfabetis ("II (Dua)" akan mendahului "I (Satu)").
        $mapels = $query
            ->orderByRaw(Kelas::orderBySql())
            ->orderBy('nama_mapel')
            ->get();

        $kelasList = Kelas::values();

        return view('mata_pelajaran.index', compact('mapels', 'kelasList'));
    }

    public function create()
    {
        $kelasList = Kelas::values();

        return view('mata_pelajaran.create', compact('kelasList'));
    }

    public function store(Request $request)
    {
        // Mode semua kelas: satu mata pelajaran didaftarkan untuk I sampai VI
        // sekaligus, supaya kurikulum yang sama tidak perlu diinput enam kali.
        if ($request->boolean('semua_kelas')) {
            return $this->simpanUntukSemuaKelas($request);
        }

        $data = $this->validateData($request);

        MataPelajaran::create($data);

        return redirect()->route('mata-pelajaran.index')
            ->with('status', 'Mata pelajaran berhasil ditambahkan.');
    }

    /**
     * Mendaftarkan satu mata pelajaran untuk semua kelas sekaligus.
     *
     * Idempoten per kelas: kelas yang sudah punya mapel dengan nama sama
     * dilewati, bukan digagalkan. Jadi admin boleh menekan ulang tombol ini
     * tanpa efek samping.
     */
    private function simpanUntukSemuaKelas(Request $request)
    {
        $data = $this->validateData($request, semuaKelas: true);

        $dibuat = [];
        $dilewati = [];

        DB::transaction(function () use ($data, &$dibuat, &$dilewati) {
            foreach (Kelas::cases() as $kelas) {
                $sudahAda = MataPelajaran::where('nama_mapel', $data['nama_mapel'])
                    ->where('kelas', $kelas->value)
                    ->exists();

                if ($sudahAda) {
                    $dilewati[] = $kelas->value;

                    continue;
                }

                // array_merge, bukan +, supaya kelas yang dikirim tetap tertimpa.
                MataPelajaran::create(array_merge($data, ['kelas' => $kelas->value]));
                $dibuat[] = $kelas->value;
            }
        });

        $pesan = [];

        if ($dibuat !== []) {
            $pesan[] = 'Mata pelajaran ditambahkan ke '.count($dibuat).' kelas ('.implode(', ', $dibuat).').';
        }

        if ($dilewati !== []) {
            $pesan[] = 'Dilewati karena sudah ada: '.implode(', ', $dilewati).'.';
        }

        if ($dibuat === []) {
            $pesan = ['Mata pelajaran sudah ada di semua kelas, tidak ada yang ditambahkan.'];
        }

        return redirect()->route('mata-pelajaran.index')
            ->with('status', implode(' ', $pesan));
    }

    public function edit($id)
    {
        $mapel = MataPelajaran::findOrFail($id);
        $kelasList = Kelas::values();

        return view('mata_pelajaran.edit', compact('mapel', 'kelasList'));
    }

    public function update($id, Request $request)
    {
        $mapel = MataPelajaran::findOrFail($id);

        $data = $this->validateData($request, $id);

        $mapel->update($data);

        return redirect()->route('mata-pelajaran.index')
            ->with('status', 'Mata pelajaran berhasil diperbarui.');
    }

    public function toggle($id)
    {
        $mapel = MataPelajaran::findOrFail($id);
        $mapel->update(['is_aktif' => ! $mapel->is_aktif]);

        return redirect()->route('mata-pelajaran.index')
            ->with('status', ($mapel->is_aktif ? 'Mata pelajaran diaktifkan.' : 'Mata pelajaran dinonaktifkan.'));
    }

    /**
     * Menghapus mapel untuk SATU kelas saja.
     *
     * Perhatikan: nilai_pengetahuan_rapors memakai foreign key cascade, jadi
     * semua nilai siswa untuk mapel kelas ini ikut terhapus. Karena itu kelas
     * dari mapel ikut dikunci di sini supaya tidak bisa salah hapus kelas lain.
     */
    public function destroy($id)
    {
        $mapel = MataPelajaran::findOrFail($id);

        $jumlahNilai = NilaiPengetahuanRapor::where('mapel_id', $mapel->id)->count();

        $mapel->delete();

        $pesan = "Mata pelajaran {$mapel->nama_mapel} kelas {$mapel->kelas} berhasil dihapus.";

        if ($jumlahNilai > 0) {
            $pesan .= " {$jumlahNilai} data nilai siswa ikut terhapus.";
        }

        return redirect()->route('mata-pelajaran.index')->with('status', $pesan);
    }

    /**
     * @param  bool  $semuaKelas  true saat mode tambah ke semua kelas. Kolom
     *                            kelas jadi opsional dan pengecekan unik
     *                            dilakukan manual di simpanUntukSemuaKelas().
     */
    private function validateData(Request $request, $ignoreId = null, bool $semuaKelas = false)
    {
        $rules = [
            'nama_mapel' => ['required', 'string', 'max:255'],
            'kode' => 'nullable|string|max:20',
            'is_aktif' => 'nullable|boolean',
            'capaian_kuat' => 'nullable|string',
            'capaian_perlu' => 'nullable|string',
        ];

        if ($semuaKelas) {
            // Unik per kelas ditangani manual di simpanUntukSemuaKelas().
            $rules['kelas'] = 'nullable';
        } else {
            $rules['nama_mapel'][] = Rule::unique('mata_pelajarans', 'nama_mapel')
                ->where('kelas', $request->kelas)
                ->ignore($ignoreId);

            $rules['kelas'] = ['required', Rule::in(Kelas::values())];
        }

        return $request->validate($rules);
    }
}
