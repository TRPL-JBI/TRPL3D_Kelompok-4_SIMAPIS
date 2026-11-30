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
        // Deteksi driver database yang sedang digunakan (mysql atau sqlite)
        $driver = DB::connection()->getDriverName();
        
        // Pilihan ekspresi SQL berdasarkan database driver
        $yearExpression = $driver === 'sqlite' 
            ? "strftime('%Y', tanggal_diperoleh) as tahun" 
            : "YEAR(tanggal_diperoleh) as tahun";

        // Query grafik monitoring prestasi
        $rawPrestasi = Prestasi::select(
                'kategori',
                DB::raw($yearExpression),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('kategori', 'tahun')
            ->orderBy('tahun', 'asc')
            ->get();

        // Mengonversi data collection
        $chartData = $this->formatToLineChart($rawPrestasi);

        // Data detail prestasi untuk tabel
        $detailPrestasi = Prestasi::with('user')
            ->orderBy('tanggal_diperoleh', 'desc')
            ->get()
            ->map(function ($p) {
                return [
                    'nisn'              => $p->user?->nomor_identitas ?? '-',
                    'nama'              => $p->user?->nama ?? '-',
                    'kelas'             => $p->user?->kelas ?? '-',
                    'prestasi'          => $p->nama_prestasi,
                    'tanggal'           => $p->tanggal_diperoleh,
                    'nama_prestasi'     => $p->nama_prestasi,
                    'kategori'          => $p->kategori,
                    'tingkat'           => $p->tingkat,
                    'tanggal_diperoleh' => $p->tanggal_diperoleh,
                    'tahun_ajaran'      => $p->tahun_ajaran ?? '-',
                ];
            });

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