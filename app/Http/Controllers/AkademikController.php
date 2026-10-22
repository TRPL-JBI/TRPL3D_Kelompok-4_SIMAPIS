<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\MengaturKelasDiampu;
use App\Models\CatatanWaliKelas;
use App\Models\Ekstrakurikuler;
use App\Models\KenaikanKelas;
use App\Models\Ketidakhadiran;
use App\Models\MataPelajaran;
use App\Models\NilaiEkstrakurikuler;
use App\Models\NilaiPengetahuanRapor;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Services\ArsipRaporService;
use App\Services\KenaikanKelasService;
use App\Services\RaporPdfService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Menu "Akademik" — gabungan dari tiga menu sebelumnya:
 *   1. Nilai Rapor  (NilaiRaporController) -> input nilai pengetahuan per mapel
 *   2. Rapor Kelas  (RaporKelasController) -> ubah nilai & catatan per siswa
 *   3. Cetak Rapor  (CetakRaporController) -> cetak PDF per siswa / massal (ZIP)
 *
 * Alur layar: pilih tahun ajaran -> pilih kelas -> tabel siswa di kelas itu.
 * Kolom "Aksi" setiap siswa menyediakan:
 *   - Input/Edit Nilai : form lengkap 4 bagian (nilai, ekstrakurikuler,
 *                        ketidakhadiran, catatan wali kelas)
 *   - Cetak            : menghasilkan rapor PDF
 *
 * Cetak PDF tetap memakai route CetakRaporController (cetak-rapor.generate /
 * cetak-rapor.massal) sehingga penyusunan PDF dan logika kenaikan kelas
 * semester Genap tidak berubah sama sekali.
 */
class AkademikController extends Controller
{
    use MengaturKelasDiampu;

    private const PREDIKAT_LIST = ['Baik', 'Cukup', 'Kurang'];

    /**
     * Daftar siswa pada kelas & tahun ajaran terpilih, lengkap dengan
     * ringkasan kelengkapan data rapornya untuk ditampilkan di tabel.
     */
    public function index(Request $request, KenaikanKelasService $service)
    {
        $tahunAjarans = $this->tahunAjaransDipilih();

        $kelasDiampu = $this->kelasDiampu();

        $taAktif = $this->tahunAjaranAktif();

        $kelas = $request->query('kelas');
        $tahunAjaranId = $request->query('tahun_ajaran_id') ?? $taAktif?->id;

        // Kelas tujuan bila siswa dinaikkan. Dipakai teks konfirmasi supaya
        // guru melihat dengan jelas ke kelas mana siswanya akan pindah.
        $kelasBerikut = RaporPdfService::kelasBerikut($kelas) ?? $kelas;

        $siswa = collect();
        $mapelAktif = collect();
        $nilaiRingkas = collect();
        $ekstraRingkas = collect();
        $absensiMap = collect();
        $catatanMap = collect();
        $keputusanMap = collect();
        $promosiMap = collect();
        $kelasHasilMap = collect();

        if ($kelas && $tahunAjaranId) {
            $this->authorizeKelas($kelas, $tahunAjaranId);

            $taTerpilih = $tahunAjarans->firstWhere('id', $tahunAjaranId);

            // Keputusan pada tahun ajaran ini (bila Genap) dipakai untuk menandai
            // siswa yang naik, sedangkan kelas historis tiap siswa dihitung
            // dengan aturan kelas-per-tahun supaya tahun ajaran lama tetap
            // menampilkan siswa di kelas asalnya.
            $keputusanTahunIni = $taTerpilih
                ? KenaikanKelas::where('tahun_ajaran_id', $taTerpilih->id)->get()
                : collect();

            $promosiMap = $taTerpilih
                ? $keputusanTahunIni
                    ->where('keputusan', KenaikanKelas::NAIK)
                    ->where('kelas_asal', $kelas)
                    ->keyBy('user_id')
                : collect();

            // Kandidat: siswa yang kini tercatat di kelas itu, siswa dengan
            // keputusan pada kelas asal, dan siswa yang keputusannya menyasar
            // kelas ini (kelas_tujuan) pada tahun keputusan itu sendiri.
            $idsKandidat = $taTerpilih
                ? KenaikanKelas::where('kelas_asal', $kelas)->pluck('user_id')
                    ->merge(
                        KenaikanKelas::where('tahun_ajaran_id', $taTerpilih->id)
                            ->where('kelas_tujuan', $kelas)
                            ->pluck('user_id')
                    )
                    ->unique()
                : collect();

            $kandidat = User::whereHas('roles', fn ($q) => $q->where('kode', 'siswa'))
                ->where(function ($q) use ($kelas, $idsKandidat) {
                    $q->where('kelas', $kelas)
                        ->orWhereIn('id', $idsKandidat);
                })
                ->orderBy('nama')
                ->get();

            if ($taTerpilih) {
                $kelasHasilMap = $service->petaKelasTahun($kandidat, $taTerpilih);

                // Siswa tampil bila kelasnya PADA TAHUN ITU sama dengan kelas
                // yang sedang dibuka. Pada tahun keputusan itu sendiri siswa
                // tetap tampil di kelas asal DAN kelas tujuannya (perilaku
                // lama dipertahankan agar rapor Genap masih bisa dibuka dari
                // kedua sisi).
                $siswa = $kandidat->filter(function ($s) use ($kelas, $kelasHasilMap, $keputusanTahunIni) {
                    if (($kelasHasilMap->get($s->id) ?? $s->kelas) === $kelas) {
                        return true;
                    }

                    $keputusan = $keputusanTahunIni->firstWhere('user_id', $s->id);

                    return $keputusan !== null
                        && $keputusan->kelas_tujuan === $kelas
                        && $s->kelas === $kelas;
                })->values();
            }

            $mapelAktif = MataPelajaran::where('kelas', $kelas)
                ->where('is_aktif', true)
                ->orderBy('nama_mapel')
                ->get();

            $siswaIds = $siswa->pluck('id');

            // Nilai pengetahuan -> jumlah mapel terisi + rata-rata (untuk badge ringkas)
            $nilaiRingkas = NilaiPengetahuanRapor::where('tahun_ajaran_id', $tahunAjaranId)
                ->whereIn('user_id', $siswaIds)
                ->whereIn('mapel_id', $mapelAktif->pluck('id'))
                ->get()
                ->groupBy('user_id')
                ->map(fn ($rows) => [
                    'terisi' => $rows->pluck('mapel_id')->unique()->count(),
                    'rata' => $rows->isNotEmpty() ? round($rows->avg('nilai'), 2) : null,
                ]);

            $ekstraRingkas = NilaiEkstrakurikuler::where('tahun_ajaran_id', $tahunAjaranId)
                ->whereIn('user_id', $siswaIds)
                ->get()
                ->groupBy('user_id')
                ->map->count();

            $absensiMap = Ketidakhadiran::where('tahun_ajaran_id', $tahunAjaranId)
                ->whereIn('user_id', $siswaIds)
                ->get()
                ->keyBy('user_id');

            $catatanMap = CatatanWaliKelas::where('tahun_ajaran_id', $tahunAjaranId)
                ->whereIn('user_id', $siswaIds)
                ->get()
                ->keyBy('user_id');
        }

        if (! isset($taTerpilih)) {
            $taTerpilih = $tahunAjaranId
                ? $tahunAjarans->firstWhere('id', $tahunAjaranId)
                : null;
        }

        // Keputusan akhir kelas yang sudah tersimpan, untuk ditampilkan sebagai
        // status dan dipakai sebagai nilai awal select di tabel.
        if ($siswa->isNotEmpty() && $taTerpilih) {
            $keputusanMap = $service->petaKeputusan($siswa, $taTerpilih);
        }

        return view('akademik.index', compact(
            'tahunAjarans',
            'kelasDiampu',
            'kelas',
            'tahunAjaranId',
            'taTerpilih',
            'siswa',
            'mapelAktif',
            'nilaiRingkas',
            'ekstraRingkas',
            'absensiMap',
            'catatanMap',
            'keputusanMap',
            'promosiMap',
            'kelasHasilMap',
            'kelasBerikut',
        ));
    }

    /**
     * Form input & edit rapor untuk satu siswa: nilai pengetahuan per mapel,
     * ekstrakurikuler, ketidakhadiran, dan catatan wali kelas.
     */
    public function nilai(Request $request, $siswaId, KenaikanKelasService $service, ArsipRaporService $arsip)
    {
        $tahunAjaran = TahunAjaran::findOrFail($request->query('tahun_ajaran_id'));

        $siswa = User::findOrFail($siswaId);
        abort_unless($siswa->hasRole('siswa'), 404);

        // Rapor seorang siswa tetap milik kelas asalnya walau ia sudah naik
        // kelas, jadi hak akses diperiksa terhadap kelas rapor, bukan kelas
        // terkini. Inilah yang membuat rapornya masih bisa dibuka guru yang
        // teaching-nya sudah selesai.
        $kelasRapor = $service->kelasRapor($siswa, $tahunAjaran);

        $this->authorizeKelas($kelasRapor, $tahunAjaran->id);

        $kelas = $request->query('kelas');
        abort_unless(
            $kelas === null || $kelas === $kelasRapor,
            403,
            'Kelas pada tautan tidak cocok dengan kelas rapor siswa.'
        );

        // Rapornya sudah ditutup kalau sudah diputuskan naik/tinggal kelas,
        // atau kalau sudah dibekukan jadi arsip otomatis. Syarat kedua ini
        // yang mengunci rapor semester Ganjil: Ganjil tidak punya keputusan
        // naik kelas, tapi tetap dibekukan bersama rapor Genapnya.
        $keputusan = $service->keputusanTersimpan($siswa, $tahunAjaran);
        $terkunci = $keputusan !== null || $arsip->sudahDiarsipkan($siswa, $tahunAjaran);

        // Mapel rapor mengikuti kelas rapor, bukan kelas terkini siswa: setelah naik
        // kelas, mapel yang tampil harus tetap yang milik kelas asalnya supaya
        // nilai yang tersimpan tetap cocok dengan barisnya.
        $mapels = MataPelajaran::where('kelas', $kelasRapor)
            ->where('is_aktif', true)
            ->orderBy('nama_mapel')
            ->get();

        $nilaiMap = NilaiPengetahuanRapor::where('user_id', $siswa->id)
            ->where('tahun_ajaran_id', $tahunAjaran->id)
            ->whereIn('mapel_id', $mapels->pluck('id'))
            ->get()
            ->keyBy('mapel_id');

        $ekstrakurikuler = NilaiEkstrakurikuler::where('user_id', $siswa->id)
            ->where('tahun_ajaran_id', $tahunAjaran->id)
            ->with('ekstrakurikuler')
            ->orderBy('id')
            ->get();

        $daftarEkstra = Ekstrakurikuler::orderBy('nama_ekstra')->get();

        $absensi = Ketidakhadiran::where('user_id', $siswa->id)
            ->where('tahun_ajaran_id', $tahunAjaran->id)
            ->first();

        $catatan = CatatanWaliKelas::where('user_id', $siswa->id)
            ->where('tahun_ajaran_id', $tahunAjaran->id)
            ->first();

        return view('akademik.nilai', compact(
            'tahunAjaran',
            'siswa',
            'mapels',
            'nilaiMap',
            'ekstrakurikuler',
            'daftarEkstra',
            'absensi',
            'catatan',
            'kelasRapor',
            'keputusan',
            'terkunci',
        ));
    }

    /**
     * Menyimpan seluruh bagian rapor satu siswa sekaligus (input maupun edit,
     * memakai updateOrCreate sehingga aman dipanggil berulang).
     *
     * Setelah berhasil disimpan, form input ditinggalkan dan guru dikembalikan
     * ke daftar siswa di menu Akademik. Kalau validasi gagal, Laravel tetap
     * mengirim balik ke form agar pesan error dan input yang sudah diketik
     * tidak hilang.
     */
    public function update(Request $request, $siswaId, KenaikanKelasService $service, ArsipRaporService $arsip)
    {
        $validated = $request->validate([
            'tahun_ajaran_id' => 'required|exists:tahun_ajarans,id',
            'mapel' => 'nullable|array',
            'mapel.*' => 'nullable|numeric|min:0|max:100',
            'ekstrakurikuler' => 'nullable|array',
            'ekstrakurikuler.*.ekstrakurikuler_id' => 'nullable|exists:ekstrakurikulers,id',
            'ekstrakurikuler.*.predikat' => ['nullable', Rule::in(self::PREDIKAT_LIST)],
            'ekstrakurikuler.*.keterangan' => 'nullable|string|max:255',
            'ekstrakurikuler.*.hapus' => 'nullable|in:0,1',
            'sakit' => 'nullable|integer|min:0|max:366',
            'izin' => 'nullable|integer|min:0|max:366',
            'tanpa_keterangan' => 'nullable|integer|min:0|max:366',
            'catatan' => 'nullable|string|max:500',
        ]);

        $tahunAjaranId = (int) $validated['tahun_ajaran_id'];

        $tahunAjaran = TahunAjaran::findOrFail($tahunAjaranId);

        $siswa = User::findOrFail($siswaId);
        abort_unless($siswa->hasRole('siswa'), 404);

        $this->authorizeKelas($service->kelasRapor($siswa, $tahunAjaran), $tahunAjaranId);

        // Rapor yang sudah ditutup tidak boleh diubah lagi lewat crafted request,
        // meski form-nya sudah terkunci. Ditutup berarti sudah diputuskan naik/
        // tinggal kelas ATAU sudah dibekukan jadi arsip otomatis (yang juga
        // berlaku untuk rapor semester Ganjil).
        if ($service->keputusanTersimpan($siswa, $tahunAjaran) || $arsip->sudahDiarsipkan($siswa, $tahunAjaran)) {
            return back()->with(
                'error',
                'Data rapor '.$siswa->nama.' sudah dikunci karena rapornya sudah ditutup/diarsipkan. Batalkan keputusan dulu untuk mengubah data.'
            );
        }

        // 1. Nilai pengetahuan — hanya mapel aktif milik kelas rapor siswa yang boleh diisi.
        $mapelIds = MataPelajaran::where('kelas', $service->kelasRapor($siswa, $tahunAjaran))
            ->where('is_aktif', true)
            ->pluck('id');

        foreach ($validated['mapel'] ?? [] as $mapelId => $nilai) {
            if ($nilai === null || $nilai === '' || ! $mapelIds->contains((int) $mapelId)) {
                continue;
            }

            NilaiPengetahuanRapor::updateOrCreate(
                [
                    'user_id' => $siswa->id,
                    'tahun_ajaran_id' => $tahunAjaranId,
                    'mapel_id' => (int) $mapelId,
                ],
                [
                    'nilai' => $nilai,
                    'deskripsi' => $this->deskripsiNilai($nilai),
                ]
            );
        }

        // 2. Ekstrakurikuler — siswa boleh mengikuti lebih dari satu kegiatan.
        //    Baris kosong diabaikan, baris bertanda hapus dihapus, sisanya disimpan
        //    bila kegiatan tersebut belum tercatat.
        $tersimpan = NilaiEkstrakurikuler::where('user_id', $siswa->id)
            ->where('tahun_ajaran_id', $tahunAjaranId)
            ->pluck('ekstrakurikuler_id')
            ->map(fn ($id) => (int) $id);

        foreach ($validated['ekstrakurikuler'] ?? [] as $baris) {
            $ekstraId = (int) ($baris['ekstrakurikuler_id'] ?? 0);

            if (($baris['hapus'] ?? '0') === '1') {
                if ($ekstraId > 0) {
                    NilaiEkstrakurikuler::where('user_id', $siswa->id)
                        ->where('tahun_ajaran_id', $tahunAjaranId)
                        ->where('ekstrakurikuler_id', $ekstraId)
                        ->delete();
                }

                continue;
            }

            if ($ekstraId === 0 || $tersimpan->contains($ekstraId)) {
                continue;
            }

            $predikat = $baris['predikat'] ?? 'Baik';
            $keterangan = $baris['keterangan'] ?? '';

            NilaiEkstrakurikuler::create([
                'user_id' => $siswa->id,
                'tahun_ajaran_id' => $tahunAjaranId,
                'ekstrakurikuler_id' => $ekstraId,
                'predikat' => $predikat,
                'keterangan' => $keterangan ?: $this->deskripsiPredikat($predikat),
            ]);

            $tersimpan->push($ekstraId);
        }

        // 3. Ketidakhadiran — bagian C rapor PDF.
        Ketidakhadiran::updateOrCreate(
            ['user_id' => $siswa->id, 'tahun_ajaran_id' => $tahunAjaranId],
            [
                'sakit' => $validated['sakit'] ?? 0,
                'izin' => $validated['izin'] ?? 0,
                'tanpa_keterangan' => $validated['tanpa_keterangan'] ?? 0,
            ]
        );

        // 4. Catatan wali kelas — bagian D rapor PDF.
        $isiCatatan = trim((string) ($validated['catatan'] ?? ''));

        if ($isiCatatan !== '') {
            CatatanWaliKelas::updateOrCreate(
                ['user_id' => $siswa->id, 'tahun_ajaran_id' => $tahunAjaranId],
                ['guru_id' => auth()->id(), 'catatan' => $isiCatatan]
            );
        }

        // Setelah simpan, guru langsung kembali ke daftar siswa (menu Akademik),
        // bukan menumpuk di form input. Filter kelas & tahun ajaran ikut
        // dibawa supaya tabel yang tampil sama dengan sebelum masuk form.
        return redirect()->route('akademik.index', [
            'tahun_ajaran_id' => $tahunAjaranId,
            'kelas' => $service->kelasRapor($siswa, $tahunAjaran),
        ])->with('status', 'Data rapor '.$siswa->nama.' berhasil disimpan.');
    }

    /**
     * Simpan keputusan akhir kelas (naik / tinggal kelas) untuk satu atau
     * banyak siswa sekaligus.
     *
     * Format kiriman: `keputusan[<id_siswa>] = naik|tidak`. Nilai kosong
     * berarti baris itu dilewati, sehingga tombol "Simpan Semua" dan tombol
     * "Simpan" per baris bisa memakai endpoint yang sama.
     *
     * Ini adalah titik pengubahan kelas yang sesungguhnya: begitu disimpan,
     * kolom users.kelas langsung menyesuaikan. Mencetak rapor TIDAK lagi
     * mengubah kelas, hanya membaca keputusan yang tersimpan di sini.
     */
    public function simpanKeputusan(Request $request, KenaikanKelasService $service)
    {
        $validated = $request->validate([
            'tahun_ajaran_id' => 'required|exists:tahun_ajarans,id',
            'keputusan' => 'required|array',
        ]);

        $tahunAjaran = TahunAjaran::findOrFail($validated['tahun_ajaran_id']);

        if ($tahunAjaran->semester !== 'Genap') {
            return back()->with('error', 'Keputusan akhir kelas hanya berlaku pada semester Genap.');
        }

        // Kunci map adalah id siswa. Buang nilai kosong ("-- Belum --").
        $pilot = collect($validated['keputusan'])
            ->map(fn ($v) => is_string($v) ? trim($v) : $v)
            ->filter(fn ($v) => in_array($v, [KenaikanKelas::NAIK, KenaikanKelas::TIDAK], true))
            ->map(fn ($v) => (string) $v)
            ->mapWithKeys(fn ($v, $id) => [(int) $id => $v]);

        if ($pilot->isEmpty()) {
            return back()->with('error', 'Belum ada keputusan yang dipilih.');
        }

        $siswa = User::whereHas('roles', fn ($q) => $q->where('kode', 'siswa'))
            ->whereIn('id', $pilot->keys())
            ->get();

        if ($siswa->count() !== $pilot->count()) {
            return back()->with('error', 'Ada siswa yang tidak valid atau bukan siswa.');
        }

        foreach ($siswa as $s) {
            // Otorisasi memakai kelas rapor (kelas_asal bila sudah naik), bukan
            // kelas siswa saat ini — kalau tidak, guru kehilangan akses ke
            // siswanya sendiri tepat setelah menaikkan kelas.
            $this->authorizeKelas($service->kelasRapor($s, $tahunAjaran), $tahunAjaran->id);
        }

        $jumlahNaik = 0;
        $jumlahTinggal = 0;

        foreach ($siswa as $s) {
            $keputusan = $pilot->get($s->id);

            if ($service->putuskan($s, $tahunAjaran, $keputusan, auth()->id()) === null) {
                continue;
            }

            $keputusan === KenaikanKelas::NAIK ? $jumlahNaik++ : $jumlahTinggal++;
        }

        $bagian = [];

        if ($jumlahNaik > 0) {
            $bagian[] = "{$jumlahNaik} siswa naik kelas";
        }

        if ($jumlahTinggal > 0) {
            $bagian[] = "{$jumlahTinggal} siswa tinggal kelas";
        }

        return back()->with(
            'status',
            'Keputusan akhir tersimpan — '.implode(', ', $bagian).'. Kelas siswa sudah diperbarui.'
        );
    }

    /**
     * Batalkan keputusan akhir satu siswa: hapus catatannya dan kembalikan
     * kelas ke kondisi sebelum keputusan dibuat, agar bisa diputuskan ulang.
     */
    public function batalkanKeputusan(Request $request, KenaikanKelasService $service)
    {
        $validated = $request->validate([
            'tahun_ajaran_id' => 'required|exists:tahun_ajarans,id',
            'siswa_id' => 'required|exists:users,id',
        ]);

        $siswa = User::findOrFail($validated['siswa_id']);
        abort_unless($siswa->hasRole('siswa'), 404);

        $tahunAjaran = TahunAjaran::findOrFail($validated['tahun_ajaran_id']);

        $this->authorizeKelas($service->kelasRapor($siswa, $tahunAjaran), $tahunAjaran->id);

        if ($service->batalkan($siswa, $tahunAjaran)) {
            return back()->with('status', 'Keputusan '.$siswa->nama.' dibatalkan dan kelas dikembalikan.');
        }

        return back()->with('error', 'Keputusan '.$siswa->nama.' belum ada untuk dibatalkan.');
    }

    private function deskripsiNilai($nilai): string
    {
        $nilai = (float) $nilai;

        return match (true) {
            $nilai >= 90 => 'Sangat baik dalam menguasai materi pembelajaran.',
            $nilai >= 80 => 'Baik dalam menguasai materi pembelajaran.',
            $nilai >= 70 => 'Cukup baik dalam menguasai materi pembelajaran, perlu terus berlatih.',
            default => 'Perlu bimbingan untuk menguasai materi pembelajaran.',
        };
    }

    private function deskripsiPredikat(string $predikat): string
    {
        return match ($predikat) {
            'Baik' => 'Siswa menunjukkan kemampuan baik dalam kegiatan ekstrakurikuler.',
            'Cukup' => 'Siswa menunjukkan kemampuan cukup dalam kegiatan ekstrakurikuler.',
            default => 'Siswa masih perlu bimbingan dalam kegiatan ekstrakurikuler.',
        };
    }
}
