<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prestasi;
use Illuminate\Support\Facades\DB;

class GrafikPrestasiController extends Controller
{
    /**
     * Method: IndexNilai()
     * Visibilitas: Public (+)
     * Return type: View
     * Fungsi: Menerima request dari kepala sekolah untuk menampilkan halaman monitoring prestasi.
     */
    public function IndexNilai()
    {
        // Memastikan hanya Kepala Sekolah, Admin, atau Guru yang dapat melihat visualisasi monitoring
        if (!auth()->user()->hasRole('kepala sekolah')) {
            abort(403, 'Anda tidak memiliki hak akses untuk melihat halaman monitoring prestasi.');
        }

        // Mengambil data mentah prestasi (kategori dan tahun dari tanggal diperoleh)
        $rawPrestasi = Prestasi::select(
            'kategori',
            DB::raw("strftime('%Y', tanggal_diperoleh) as tahun"),
            DB::raw('COUNT(*) as total')
        )
        ->groupBy('kategori', 'tahun')
        ->orderBy('tahun', 'asc')
        ->get();

        // Mengonversi data collection menggunakan method private formatToLineChart()
        $chartData = $this->formatToLineChart($rawPrestasi);

         // Data detail prestasi untuk ditampilkan dalam tabel
        $detailPrestasi = Prestasi::with('user')
            ->orderBy('tanggal_diperoleh', 'desc')
            ->get()
            ->map(function ($p) {
                return [
                    'nama'       => $p->user?->nama ?? '-',
                    'nisn'       => $p->user?->nomor_identitas ?? '-',
                    'prestasi'   => $p->prestasi,
                    'kategori'   => $p->kategori,
                    'tingkat'    => $p->tingkat,
                    'tanggal'    => $p->tanggal_diperoleh ? \Carbon\Carbon::parse($p->tanggal_diperoleh)->format('d-m-Y') : '-',
                ];
            });

        // Mengirimkan data grafik ke halaman view monitoring prestasi
        return view('monitoring.prestasi', compact('chartData', 'detailPrestasi'));
    }

    /**
     * Method: formatToLineChart()
     * Visibilitas: Private (-)
     * Return type: Array (Akan dikonversi ke JSON di Blade memakai @json)
     * Fungsi: Menghitung total prestasi per kategori (Akademik & Non-Akademik) per tahun untuk Bar Chart, serta jumlah keseluruhan.
     */
    private function formatToLineChart($collection): array
    {
        $years = [];
        $akademikData = [];
        $nonAkademikData = [];
        $jumlahKeseluruhan = 0;

        // Ekstraksi daftar tahun unik dari collection data
        $years = $collection->pluck('tahun')->unique()->sort()->values()->toArray();

        // Mapping data per tahun untuk memastikan sinkronisasi indeks grafik
        foreach ($years as $tahun) {
            // Filter total akademik pada tahun berjalan
            $akademik = $collection->where('kategori', 'Akademik')->where('tahun', $tahun)->first();
            $akademikData[] = $akademik ? $akademik->total : 0;

            // Filter total non-akademik pada tahun berjalan
            $nonAkademik = $collection->where('kategori', 'Non-Akademik')->where('tahun', $tahun)->first();
            $nonAkademikData[] = $nonAkademik ? $nonAkademik->total : 0;
        }

        // Menghitung jumlah keseluruhan total data prestasi yang ada
        $jumlahKeseluruhan = $collection->sum('total');

        return [
            'labels' => $years, // Sumbu X (Tahun-tahun)
            'datasets' => [
                [
                    'label' => 'Akademik',
                    'data'  => $akademikData
                ],
                [
                    'label' => 'Non-Akademik',
                    'data'  => $nonAkademikData
                ]
            ],
            'jumlah_keseluruhan' => $jumlahKeseluruhan
        ];
    }
}