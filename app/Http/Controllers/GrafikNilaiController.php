<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rapor; 
use Illuminate\Support\Facades\DB;

class GrafikNilaiController extends Controller
{
    /**
     * Method: IndexNilai()
     * Visibilitas: Public (+)
     * Return type: View
     * Fungsi: Menerima request dari kepala sekolah untuk menampilkan halaman monitoring nilai.
     */
    public function IndexNilai()
    {
        if (!auth()->user()->hasRole('kepala sekolah')) {
            abort(403, 'Anda tidak memiliki hak akses untuk melihat halaman monitoring nilai.');
        }

        $rawNilai = Rapor::select(
            'tahun_ajaran',
            DB::raw('AVG(rata_rata_nilai) as rata_nilai'),
            DB::raw('COUNT(*) as total_data')
        )
        ->groupBy('tahun_ajaran')
        ->orderBy('tahun_ajaran', 'asc')
        ->get();

        $chartData = $this->formatToLineChart($rawNilai);

        // Data detail rapor untuk ditampilkan dalam tabel
        $detailNilai = Rapor::with('user')
            ->orderBy('tahun_ajaran', 'desc')
            ->orderBy('semester', 'desc')
            ->get()
            ->map(function ($r) {
                return [
                    'nama'         => $r->user?->nama ?? '-',
                    'nisn'         => $r->user?->nomor_identitas ?? '-',
                    'kelas'        => $r->kelas,
                    'semester'     => $r->semester,
                    'tahun_ajaran' => $r->tahun_ajaran,
                    'rata_nilai'   => $r->rata_rata_nilai,
                ];
            });

        return view('monitoring.nilai', compact('chartData', 'detailNilai'));
    }

    /**
     * Method: formatToLineChart()
     * Visibilitas: Private (-)
     * Return type: Array
     * Fungsi: Menghitung rata-rata nilai rapor per kategori (UTS dan UAS) per tahun untuk Bar Chart, serta jumlah data rapor.
     */
    private function formatToLineChart($collection): array
    {
        $labels = $collection->pluck('tahun_ajaran')->toArray();

        $nilaiData = $collection->map(function($item) {
            return round($item->rata_nilai, 2);
        })->toArray();

        $jumlahKeseluruhan = $collection->sum('total_data');

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Rata-rata Nilai',
                    'data'  => $nilaiData
                ]
            ],
            'jumlah_keseluruhan' => $jumlahKeseluruhan
        ];
    }
}