<?php

namespace App\Http\Controllers\Api;

use App\Models\Prestasi;
use App\Models\Rapor;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GrafikController extends ApiController
{
    public function prestasi(Request $request): JsonResponse
    {
        if (! $request->user()->hasRole('kepala sekolah')) {
            return $this->forbidden('Anda tidak memiliki hak akses untuk melihat monitoring prestasi.');
        }

        $data = Prestasi::select('id', 'kategori', 'tanggal_diperoleh')->get();

        $tahunList = $data
            ->map(fn (Prestasi $item) => Carbon::parse($item->tanggal_diperoleh)->format('Y'))
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $akademik = [];
        $nonAkademik = [];

        foreach ($tahunList as $tahun) {
            $akademik[] = $data->filter(fn (Prestasi $item) => $item->kategori === 'Akademik' && Carbon::parse($item->tanggal_diperoleh)->format('Y') === $tahun
            )->count();

            $nonAkademik[] = $data->filter(fn (Prestasi $item) => $item->kategori === 'Non-Akademik' && Carbon::parse($item->tanggal_diperoleh)->format('Y') === $tahun
            )->count();
        }

        return $this->success([
            'labels' => $tahunList->values(),
            'datasets' => [
                ['label' => 'Akademik', 'data' => $akademik],
                ['label' => 'Non-Akademik', 'data' => $nonAkademik],
            ],
            'jumlah_keseluruhan' => $data->count(),
        ], 'Data grafik prestasi berhasil diambil.');
    }

    public function nilai(Request $request): JsonResponse
    {
        if (! $request->user()->hasRole('kepala sekolah')) {
            return $this->forbidden('Anda tidak memiliki hak akses untuk melihat monitoring nilai.');
        }

        $rapors = Rapor::select('id', 'tahun_ajaran', 'rata_rata_nilai')->get();

        $grouped = $rapors->groupBy('tahun_ajaran');

        $labels = $grouped->keys()->sort()->values();
        $nilaiData = $grouped
            ->map(fn ($items) => round($items->avg('rata_rata_nilai'), 2))
            ->sortBy(fn ($value, $key) => $key)
            ->values();

        return $this->success([
            'labels' => $labels,
            'datasets' => [
                ['label' => 'Rata-rata Nilai', 'data' => $nilaiData],
            ],
            'jumlah_keseluruhan' => $rapors->count(),
        ], 'Data grafik nilai berhasil diambil.');
    }
}
