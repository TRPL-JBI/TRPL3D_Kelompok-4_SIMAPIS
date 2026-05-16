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

        /**
         * Mengambil data rata-rata nilai UTS dan UAS per tahun ajaran.
         * Catatan: Query disesuaikan dengan asumsi field nilai_uts dan nilai_uas ada di dalam database Anda.
         */
        $rawNilai = Rapor::select(
            'tahun_ajaran',
            DB::raw('AVG(nilai_uts) as rata_uts'),
            DB::raw('AVG(nilai_uas) as rata_uas'),
            DB::raw('COUNT(*) as total_data')
        )
        ->groupBy('tahun_ajaran')
        ->orderBy('tahun_ajaran', 'asc')
        ->get();

        // Mengonversi data collection menggunakan method private formatToLineChart()
        $chartData = $this->formatToLineChart($rawNilai);

        return view('monitoring.nilai', compact('chartData'));
    }

    /**
     * Method: formatToLineChart()
     * Visibilitas: Private (-)
     * Return type: Array
     * Fungsi: Menghitung rata-rata nilai rapor per kategori (UTS dan UAS) per tahun untuk Bar Chart, serta jumlah data rapor.
     */
    private function formatToLineChart($collection): array
    {
        $labels = $collection->pluck('tahun_ajaran')->toArray(); // Sumbu X (Tahun Pelajaran, misal: 2024/2025)
        
        // Membulatkan nilai rata-rata menjadi 2 digit di belakang koma untuk akurasi grafik
        $utsData = $collection->map(function($item) {
            return round($item->rata_uts, 2);
        })->toArray();

        $uasData = $collection->map(function($item) {
            return round($item->rata_uas, 2);
        })->toArray();

        // Menghitung jumlah keseluruhan data lembar rapor yang terkumpul
        $jumlahKeseluruhan = $collection->sum('total_data');

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Rata-rata UTS',
                    'data'  => $utsData
                ],
                [
                    'label' => 'Rata-rata UAS',
                    'data'  => $uasData
                ]
            ],
            'jumlah_keseluruhan' => $jumlahKeseluruhan
        ];
    }
}