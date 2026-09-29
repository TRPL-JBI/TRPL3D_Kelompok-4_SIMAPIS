<?php

namespace App\Http\Controllers\Api;

use App\Models\TahunAjaran;
use App\Models\User;
use App\Models\WaliKelas;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TahunAjaranController extends ApiController
{
    private const KELAS_LIST = ['I (Satu)', 'II (Dua)', 'III (Tiga)', 'IV (Empat)', 'V (Lima)', 'VI (Enam)'];

    public function index(Request $request): JsonResponse
    {
        $tahunAjarans = TahunAjaran::orderBy('tahun_awal', 'desc')
            ->orderByRaw("CASE WHEN semester = 'Ganjil' THEN 0 ELSE 1 END")
            ->get();

        return $this->success([
            'items' => $tahunAjarans->map(fn (TahunAjaran $ta) => $this->mapTahunAjaran($ta))->values(),
            'total' => $tahunAjarans->count(),
        ], 'Daftar tahun ajaran berhasil diambil.');
    }

    public function active(): JsonResponse
    {
        $ta = TahunAjaran::where('is_active', true)->first();

        if (! $ta) {
            return $this->success(null, 'Tidak ada tahun ajaran aktif saat ini.');
        }

        return $this->success($this->mapTahunAjaran($ta), 'Tahun ajaran aktif berhasil diambil.');
    }

    public function store(Request $request): JsonResponse
    {
        if (! $request->user()->hasRole('admin')) {
            return $this->forbidden('Hanya admin yang dapat menambahkan tahun ajaran.');
        }

        $validated = $request->validate([
            'tahun_awal' => [
                'required', 'string', 'size:4',
                Rule::unique('tahun_ajarans', 'tahun_awal')->where('semester', $request->semester),
            ],
            'tahun_akhir' => ['required', 'string', 'size:4'],
            'semester' => ['required', 'in:Ganjil,Genap'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $isActive = $request->boolean('is_active');

        if ($isActive) {
            TahunAjaran::where('is_active', true)->update(['is_active' => false]);
        }

        $ta = TahunAjaran::create([
            'tahun_awal' => $validated['tahun_awal'],
            'tahun_akhir' => $validated['tahun_akhir'],
            'semester' => $validated['semester'],
            'is_active' => $isActive,
        ]);

        return $this->success($this->mapTahunAjaran($ta), 'Tahun ajaran berhasil ditambahkan.', 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        if (! $request->user()->hasRole('admin')) {
            return $this->forbidden('Hanya admin yang dapat memperbarui tahun ajaran.');
        }

        $ta = TahunAjaran::find($id);

        if (! $ta) {
            return $this->notFound('Tahun ajaran tidak ditemukan.');
        }

        $validated = $request->validate([
            'tahun_awal' => [
                'required', 'string', 'size:4',
                Rule::unique('tahun_ajarans', 'tahun_awal')->ignore($id)->where('semester', $request->semester),
            ],
            'tahun_akhir' => ['required', 'string', 'size:4'],
            'semester' => ['required', 'in:Ganjil,Genap'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $isActive = $request->boolean('is_active');

        if ($isActive) {
            TahunAjaran::where('is_active', true)->where('id', '!=', $id)->update(['is_active' => false]);
        }

        $ta->update([
            'tahun_awal' => $validated['tahun_awal'],
            'tahun_akhir' => $validated['tahun_akhir'],
            'semester' => $validated['semester'],
            'is_active' => $isActive,
        ]);

        return $this->success($this->mapTahunAjaran($ta->fresh()), 'Tahun ajaran berhasil diperbarui.');
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        if (! $request->user()->hasRole('admin')) {
            return $this->forbidden('Hanya admin yang dapat menghapus tahun ajaran.');
        }

        $ta = TahunAjaran::find($id);

        if (! $ta) {
            return $this->notFound('Tahun ajaran tidak ditemukan.');
        }

        $ta->delete();

        return $this->success(null, 'Tahun ajaran berhasil dihapus.');
    }

    public function waliKelas(Request $request, int $id): JsonResponse
    {
        if (! $request->user()->hasRole('admin')) {
            return $this->forbidden('Hanya admin yang dapat mengakses data wali kelas.');
        }

        $ta = TahunAjaran::find($id);

        if (! $ta) {
            return $this->notFound('Tahun ajaran tidak ditemukan.');
        }

        $gurus = User::whereHas('roles', fn ($q) => $q->where('kode', 'guru'))->orderBy('nama')->get();

        $items = [];
        foreach (self::KELAS_LIST as $kelas) {
            $wk = WaliKelas::with('guru')->where('tahun_ajaran_id', $ta->id)->where('kelas', $kelas)->first();
            $items[] = [
                'kelas' => $kelas,
                'wali_kelas' => $wk ? [
                    'id' => $wk->id,
                    'guru_id' => $wk->guru_id,
                    'nama' => $wk->guru?->nama,
                ] : null,
            ];
        }

        return $this->success([
            'tahun_ajaran' => $this->mapTahunAjaran($ta),
            'kelas_list' => $items,
            'daftar_guru' => $gurus->map(fn (User $guru) => [
                'id' => $guru->id,
                'nama' => $guru->nama,
            ])->values(),
        ], 'Data wali kelas berhasil diambil.');
    }

    public function updateWaliKelas(Request $request, int $id): JsonResponse
    {
        if (! $request->user()->hasRole('admin')) {
            return $this->forbidden('Hanya admin yang dapat memperbarui wali kelas.');
        }

        $ta = TahunAjaran::find($id);

        if (! $ta) {
            return $this->notFound('Tahun ajaran tidak ditemukan.');
        }

        $rules = [];
        foreach (self::KELAS_LIST as $kelas) {
            $rules['guru_'.Str::slug($kelas, '_')] = ['nullable', 'exists:users,id'];
        }

        $request->validate($rules);

        foreach (self::KELAS_LIST as $kelas) {
            $guruId = $request->input('guru_'.Str::slug($kelas, '_'));

            WaliKelas::where('tahun_ajaran_id', $ta->id)->where('kelas', $kelas)->delete();

            if ($guruId) {
                WaliKelas::create([
                    'tahun_ajaran_id' => $ta->id,
                    'kelas' => $kelas,
                    'guru_id' => $guruId,
                ]);
            }
        }

        return $this->success(null, 'Wali kelas berhasil diperbarui.');
    }

    private function mapTahunAjaran(TahunAjaran $ta): array
    {
        return [
            'id' => $ta->id,
            'tahun_awal' => $ta->tahun_awal,
            'tahun_akhir' => $ta->tahun_akhir,
            'semester' => $ta->semester,
            'label' => $ta->label,
            'is_active' => (bool) $ta->is_active,
        ];
    }
}
