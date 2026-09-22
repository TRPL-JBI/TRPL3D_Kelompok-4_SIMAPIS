<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MataPelajaranController extends Controller
{
    private const KELAS_LIST = ['I (Satu)', 'II (Dua)', 'III (Tiga)', 'IV (Empat)', 'V (Lima)', 'VI (Enam)'];

    public function index(Request $request)
    {
        $query = MataPelajaran::query();

        if ($request->filled('kelas')) {
            $query->where('kelas', $request->kelas);
        }

        $mapels = $query->orderBy('kelas')
            ->orderBy('nama_mapel')
            ->get();

        $kelasList = self::KELAS_LIST;

        return view('mata_pelajaran.index', compact('mapels', 'kelasList'));
    }

    public function create()
    {
        $kelasList = self::KELAS_LIST;

        return view('mata_pelajaran.create', compact('kelasList'));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);

        MataPelajaran::create($data);

        return redirect()->route('mata-pelajaran.index')
            ->with('status', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $mapel = MataPelajaran::findOrFail($id);
        $kelasList = self::KELAS_LIST;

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

    public function destroy($id)
    {
        $mapel = MataPelajaran::findOrFail($id);
        $mapel->delete();

        return redirect()->route('mata-pelajaran.index')
            ->with('status', 'Mata pelajaran berhasil dihapus.');
    }

    private function validateData(Request $request, $ignoreId = null)
    {
        return $request->validate([
            'nama_mapel' => [
                'required',
                'string',
                'max:255',
                Rule::unique('mata_pelajarans', 'nama_mapel')
                    ->where('kelas', $request->kelas)
                    ->ignore($ignoreId),
            ],
            'kode' => 'nullable|string|max:20',
            'kelas' => ['required', Rule::in(self::KELAS_LIST)],
            'is_aktif' => 'nullable|boolean',
            'capaian_kuat' => 'nullable|string',
            'capaian_perlu' => 'nullable|string',
        ]);
    }
}
