<?php

namespace App\Services;

use App\Models\KenaikanKelas;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * Sumber kebenaran tunggal untuk keputusan akhir kelas siswa.
 *
 * Aturan:
 *  - Keputusan hanya berlaku pada semester Genap. Semester Ganjil tidak
 *    pernah mengubah kelas dan tidak menghasilkan catatan.
 *  - Satu siswa satu keputusan per tahun ajaran (dijamin unique constraint).
 *  - "Naik kelas"   -> kelas menjadi satu tingkat di atas kelas_asal.
 *  - "Tinggal kelas" -> kelas kembali ke (tetap di) kelas_asal.
 *  - Kelas yang sudah naik lalu dibalik menjadi "tinggal", kelasnya dikembalikan
 *    ke kelas_asal, bukan dinaikkan lagi dari kelas yang sudah naik.
 *  - kelas VI tidak punya kelas berikutnya, jadi tetap di VI.
 *
 * Keputusan bersifat idempoten: menyimpan "naik" berkali-kali tidak akan
 * menggeser kelas lebih dari satu tingkat.
 *
 * Penting: rapor tetap dicetak untuk kelas_asal. Setelah siswa naik, kolom
 * kelas pada users sudah berubah, sedangkan mapel, template, dan wali kelas
 * untuk rapor Genap milik kelas_asal. Gunakan kelasRapor() saat mencetak.
 *
 * Keputusan yang berhasil disimpan langsung memicu pengarsipan rapor lewat
 * ArsipRaporService, untuk rapor Genap sekaligus rapor Ganjil satu tahun
 * ajaran yang sama. Pengarsipan sengaja dilakukan DI LUAR transaksi supaya
 * pembuatan PDF yang lambat tidak menahan lock database, dan supaya kegagalan
 * membuat PDF tidak membatalkan keputusan kenaikan kelas.
 */
class KenaikanKelasService
{
    public function __construct(private readonly ArsipRaporService $arsip) {}

    public function putuskan(User $siswa, TahunAjaran $tahunAjaran, string $keputusan, ?int $actorId = null): ?KenaikanKelas
    {
        if (! in_array($keputusan, [KenaikanKelas::NAIK, KenaikanKelas::TIDAK], true)) {
            throw new \InvalidArgumentException("Keputusan tidak dikenal: {$keputusan}");
        }

        if ($tahunAjaran->semester !== 'Genap') {
            return null;
        }

        $catatan = DB::transaction(function () use ($siswa, $tahunAjaran, $keputusan, $actorId) {
            $catatan = KenaikanKelas::where('user_id', $siswa->id)
                ->where('tahun_ajaran_id', $tahunAjaran->id)
                ->first();

            // Kelas asal dikunci pada keputusan pertama supaya pembatalan
            // tidak memakai kelas yang sudah naik sebagai titik awal lagi.
            $kelasAsal = $catatan?->kelas_asal ?? $siswa->kelas;

            if ($kelasAsal === null) {
                return null;
            }

            $kelasTujuan = $keputusan === KenaikanKelas::NAIK
                ? (RaporPdfService::kelasBerikut($kelasAsal) ?? $kelasAsal)
                : $kelasAsal;

            $catatan = KenaikanKelas::updateOrCreate(
                [
                    'user_id' => $siswa->id,
                    'tahun_ajaran_id' => $tahunAjaran->id,
                ],
                [
                    'keputusan' => $keputusan,
                    'kelas_asal' => $kelasAsal,
                    'kelas_tujuan' => $kelasTujuan,
                    'decided_by' => $actorId,
                    'decided_at' => now(),
                ]
            );

            if ($siswa->kelas !== $kelasTujuan) {
                $siswa->forceFill(['kelas' => $kelasTujuan])->save();
            }

            return $catatan;
        });

        if ($catatan !== null) {
            $this->arsipkanRapor($siswa, $catatan);
        }

        return $catatan;
    }

    /**
     * Membekukan rapor siswa sebagai arsip. Kegagalan tidak boleh menggagalkan
     * keputusan kenaikan kelas, jadi exception ditelan dan dilaporkan.
     *
     * Rapor Genap dan Ganjil dibekukan sebagai satu paket: keduanya menutup
     * tahun ajaran yang sama, dan kelasnya sama karena kenaikan baru terjadi
     * setelah semester Genap selesai. Kalau hanya Genap yang diarsipkan, rapor
     * Ganjil tidak akan pernah tersimpan karena keputusan memang hanya bisa
     * dibuat di Genap.
     */
    private function arsipkanRapor(User $siswa, KenaikanKelas $catatan): void
    {
        $siswa = $siswa->fresh() ?? $siswa;

        // Pisahkan try/catch per semester supaya rapor Ganjil yang gagal
        // dibuat tidak ikut menggagalkan arsip Genap yang sudah berhasil.
        try {
            $this->arsip->arsipkan($siswa, $catatan);
        } catch (Throwable $e) {
            report($e);
        }

        try {
            $ganjil = $this->tahunAjaranGanjilWTO($catatan->tahunAjaran);

            if ($ganjil !== null) {
                $this->arsip->arsipkanSemester(
                    $siswa,
                    $ganjil,
                    (string) $catatan->kelas_asal,
                    $catatan->keputusan ?? KenaikanKelas::NAIK,
                    $catatan->id
                );
            }
        } catch (Throwable $e) {
            report($e);
        }
    }

    /**
     * Tahun ajaran semester Ganjil yang masih satu tahun ajaran dengan yang
     * diberikan, mis. Ganjil 2026/2027 untuk Genap 2026/2027. Null bila
     * semester Ganjil-nya belum dibuat, sehingga rapor Ganjil dilewati.
     */
    private function tahunAjaranGanjilWTO(TahunAjaran $tahunAjaran): ?TahunAjaran
    {
        if ($tahunAjaran->semester === 'Ganjil') {
            return null;
        }

        return TahunAjaran::where('semester', 'Ganjil')
            ->where('tahun_awal', $tahunAjaran->tahun_awal)
            ->where('tahun_akhir', $tahunAjaran->tahun_akhir)
            ->orderByDesc('id')
            ->first();
    }

    /**
     * Terapkan satu keputusan untuk banyak siswa sekaligus (kenaikan massal
     * satu kelas), memakai satu transaksi agar gagal di tengah tidak
     * meninggalkan kelas setengah berubah.
     */
    public function putuskanBanyak(iterable $siswa, TahunAjaran $tahunAjaran, string $keputusan, ?int $actorId = null): int
    {
        $jumlah = 0;

        foreach ($siswa as $s) {
            if ($this->putuskan($s, $tahunAjaran, $keputusan, $actorId) !== null) {
                $jumlah++;
            }
        }

        return $jumlah;
    }

    /**
     * Keputusan yang sudah tersimpan, atau null bila belum diputuskan.
     */
    public function keputusanTersimpan(User $siswa, TahunAjaran $tahunAjaran): ?KenaikanKelas
    {
        return KenaikanKelas::where('user_id', $siswa->id)
            ->where('tahun_ajaran_id', $tahunAjaran->id)
            ->first();
    }

    /**
     * Keputusan efektif untuk pencetakan: yang tersimpan di database lebih
     * diprioritaskan daripada nilai kiriman request, supaya PDF selalu
     * mencerminkan keputusan akhir yang benar-benar disimpan.
     */
    public function keputusanEfektif(User $siswa, TahunAjaran $tahunAjaran, ?string $dariRequest = null): string
    {
        return $this->keputusanTersimpan($siswa, $tahunAjaran)?->keputusan
            ?? $dariRequest
            ?? KenaikanKelas::NAIK;
    }

    /**
     * Kelas yang menjadi subjek rapor pada tahun ajaran ini.
     *
     * Memakai aturan kelas-per-tahun yang sama dengan petaKelasTahun: kelas
     * siswa pada tahun Y adalah kelas_asal dari keputusan paling awal yang
     * urutannya >= Y. Ini otomatis menangani dua kasus penting sekaligus:
     *  - keputusan pada tahun yang sama (Genap) => rapor Ganjil satu tahun itu
     *    tetap memakai kelas asal, bukan kelas hasil kenaikan;
     *  - keputusan baru pada tahun berikutnya => rapor tahun sebelumnya tetap
     *    di kelas asal, karena kelas hasil naik belum berlaku saat itu.
     * Bila tidak ada keputusan sama sekali, dipakai kelas siswa saat ini.
     */
    public function kelasRapor(User $siswa, TahunAjaran $tahunAjaran): string
    {
        return $this->petaKelasTahun([$siswa], $tahunAjaran)->get($siswa->id)
            ?? (string) $siswa->kelas;
    }

    /**
     * Batalkan keputusan (kembalikan siswa ke kelas sebelum keputusan dibuat)
     * dan hapus catatannya, sehingga siswa bisa diputuskan ulang dari awal.
     *
     * Arsip rapor otomatis ikut dilepas, karena keputusan dicabut sehingga
     * rapor yang dibekukan itu tidak lagi sah sebagai nilai akhir.
     */
    public function batalkan(User $siswa, TahunAjaran $tahunAjaran): bool
    {
        $catatan = $this->keputusanTersimpan($siswa, $tahunAjaran);

        if (! $catatan) {
            return false;
        }

        $terhapus = DB::transaction(function () use ($siswa, $catatan) {
            if ($siswa->kelas === $catatan->kelas_tujuan && $catatan->kelas_asal !== null) {
                $siswa->forceFill(['kelas' => $catatan->kelas_asal])->save();
            }

            return (bool) $catatan->delete();
        });

        if ($terhapus) {
            $this->lepaskanArsip($siswa, $tahunAjaran);
        }

        return $terhapus;
    }

    /**
     * Melepas arsip otomatis pada tahun ajaran ini beserta rapor Ganjil satu
     * tahun ajaran yang ikut dibekukan bersamanya.
     */
    private function lepaskanArsip(User $siswa, TahunAjaran $tahunAjaran): void
    {
        $tahunAjaranList = collect([$tahunAjaran]);

        $ganjil = $this->tahunAjaranGanjilWTO($tahunAjaran);

        if ($ganjil !== null) {
            $tahunAjaranList->push($ganjil);
        }

        foreach ($tahunAjaranList as $ta) {
            try {
                $this->arsip->lepaskan($siswa, $ta);
            } catch (Throwable $e) {
                report($e);
            }
        }
    }

    /**
     * Ringkasan keputusan untuk sekumpulan siswa, keyedBy user_id.
     */
    public function petaKeputusan(Collection|array $siswa, TahunAjaran $tahunAjaran): Collection
    {
        $ids = collect($siswa)->pluck('id');

        if ($ids->isEmpty()) {
            return collect();
        }

        return KenaikanKelas::where('tahun_ajaran_id', $tahunAjaran->id)
            ->whereIn('user_id', $ids)
            ->get()
            ->keyBy('user_id');
    }

    /**
     * Urutan kronologis sebuah tahun ajaran: makin besar makin baru.
     * Ganjil selalu mendahului Genap pada tahun ajaran yang sama, jadi
     * Ganjil 2027/2028 < Genap 2027/2028 < Ganjil 2028/2029.
     */
    public static function urutanTahun(TahunAjaran $tahunAjaran): int
    {
        return ((int) $tahunAjaran->tahun_awal) * 10 + ($tahunAjaran->semester === 'Genap' ? 1 : 0);
    }

    /**
     * Kelas setiap siswa pada tahun ajaran tertentu, keyedBy user_id.
     *
     * Kelas hasil kenaikan baru berlaku mulai tahun ajaran berikutnya. Maka
     * kelas siswa pada tahun Y = kelas_asal dari keputusan paling awal yang
     * urutannya >= Y; bila tidak ada (siswa belum pernah diputuskan setelah
     * Y), dipakai kelas terkini di users.kelas.
     *
     * Sekumpulan keputusan dihitung sekali untuk seluruh siswa agar tidak
     * menimbulkan N+1 query.
     */
    public function petaKelasTahun(Collection|array $siswa, TahunAjaran $tahunAjaran): \Illuminate\Support\Collection
    {
        $ids = collect($siswa)->pluck('id');

        if ($ids->isEmpty()) {
            return collect();
        }

        $batas = self::urutanTahun($tahunAjaran);

        $keputusan = KenaikanKelas::whereIn('user_id', $ids)
            ->with('tahunAjaran')
            ->get()
            ->filter(fn ($k) => $k->tahunAjaran !== null
                && self::urutanTahun($k->tahunAjaran) >= $batas)
            ->groupBy('user_id')
            ->map(fn ($rows) => $rows
                ->sortBy(fn ($k) => self::urutanTahun($k->tahunAjaran))
                ->first());

        return collect($siswa)->keyBy('id')->map(
            fn ($s) => $keputusan->get($s->id)?->kelas_asal ?? (string) $s->kelas
        );
    }

    /**
     * Keputusan yang tercatat tepat pada tahun ajaran ini saja (bukan tahun
     * lain), keyedBy user_id. Berbeda dengan petaKeputusan yang dipakai untuk
     * menampilkan select, helper ini tidak melakukan query tambahan.
     */
    public function keputusanPadaTahun(Collection|array $siswa, TahunAjaran $tahunAjaran): Collection
    {
        return $this->petaKeputusan($siswa, $tahunAjaran);
    }
}
