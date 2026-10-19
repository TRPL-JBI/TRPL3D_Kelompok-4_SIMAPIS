<?php

namespace App\Services;

use App\Models\KenaikanKelas;
use App\Models\MataPelajaran;
use App\Models\NilaiPengetahuanRapor;
use App\Models\Rapor;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Arsip rapor otomatis.
 *
 * Begitu rapor ditutup, isinya dibekukan: satu record di tabel "rapors" plus
 * PDF-nya. PDF disimpan di disk "local" supaya tidak bisa diakses langsung lewat
 * URL dan hanya diambil lewat controller yang memeriksa kepemilikan.
 *
 * Yang memicu pembekuan adalah keputusan akhir kelas pada semester Genap.
 * Karena itu rapor semester Ganjil tahun ajaran yang sama ikut dibekukan
 * sekaligus — kalau tidak, rapor Ganjil tidak akan pernah masuk arsip karena
 * keputusan kenaikan kelas memang mustahil terjadi di Ganjil.
 *
 * PDF dibekukan sesuai kondisi saat rapor ditutup. Nilai yang diubah guru
 * setelahnya tidak mengubah arsip.
 */
class ArsipRaporService
{
    public const SUMBER_OTOMATIS = 'otomatis';

    public const SUMBER_MANUAL = 'manual';

    public const DIREKTORI = 'rapors-arsip';

    public function __construct(private readonly RaporPdfService $pdf) {}

    /**
     * Membuat atau memperbarui arsip rapor untuk satu siswa pada satu semester.
     *
     * Arsip sengaja tidak lagi terikat pada keputusan kenaikan kelas, melainkan
     * pada tahun ajaran + kelas rapor. Itu yang membuat rapor semester Ganjil
     * juga bisa dibekukan: keputusan akhir kelas hanya ada di Genap, sedangkan
     * rapor Ganjil ditutup bersamaan dengan berakhirnya tahun ajaran.
     *
     * $kenaikanKelasId hanya keterhubungan info. Blok keputusan di PDF sendiri
     * hanya dirender untuk semester Genap, jadi nilai $keputusan tidak
     * influences apa pun pada PDF Ganjil.
     */
    public function arsipkanSemester(
        User $siswa,
        TahunAjaran $tahunAjaran,
        string $kelasArsip,
        string $keputusan = KenaikanKelas::NAIK,
        ?int $kenaikanKelasId = null
    ): Rapor {
        $rapor = Rapor::updateOrCreate(
            [
                'user_id' => $siswa->id,
                'tahun_ajaran_id' => $tahunAjaran->id,
                'semester' => $tahunAjaran->semester,
            ],
            [
                'kenaikan_kelas_id' => $kenaikanKelasId,
                'keputusan' => $keputusan,
                'kelas' => $kelasArsip,
                'kelas_asal' => $kelasArsip,
                'tahun_ajaran' => $tahunAjaran->tahun_awal.'/'.$tahunAjaran->tahun_akhir,
                'rata_rata_nilai' => $this->rataRata($siswa, $tahunAjaran, $kelasArsip),
                'sumber' => self::SUMBER_OTOMATIS,
                'archived_at' => now(),
            ]
        );

        // PDF lama dibuang karena isinya bisa berubah (mis. naik -> tinggal).
        $this->hapusPdf($rapor);

        $rapor->forceFill([
            'rapor_path' => $this->pdf->generate(
                $siswa,
                $tahunAjaran,
                $tahunAjaran->semester,
                $keputusan,
                $kelasArsip,
                self::DIREKTORI,
                'local'
            ),
        ])->save();

        return $rapor;
    }

    /**
     * Membekukan rapor semester Genap milik keputusan kenaikan kelas.
     */
    public function arsipkan(User $siswa, KenaikanKelas $kenaikan): Rapor
    {
        return $this->arsipkanSemester(
            $siswa,
            $kenaikan->tahunAjaran,
            (string) $kenaikan->kelas_asal,
            $kenaikan->keputusan ?? KenaikanKelas::NAIK,
            $kenaikan->id
        );
    }

    /**
     * Apakah rapor siswa pada tahun ajaran ini sudah dibekukan sebagai arsip
     * otomatis. Ini yang dipakai form input untuk mengunci rapor.
     *
     * Arsip manual (PDF yang diunggah guru) sengaja tidak dihitung: mengunggah
     * arsip tidak membekukan nilai yang diinput, jadi form tetap boleh diedit.
     */
    public function sudahDiarsipkan(User $siswa, TahunAjaran $tahunAjaran): bool
    {
        return Rapor::where('user_id', $siswa->id)
            ->where('tahun_ajaran_id', $tahunAjaran->id)
            ->where('sumber', self::SUMBER_OTOMATIS)
            ->exists();
    }

    /**
     * Menghapus arsip otomatis. Arsip yang diunggah guru manual tidak disentuh.
     */
    public function lepaskan(User $siswa, TahunAjaran $tahunAjaran): bool
    {
        $rapor = Rapor::where('user_id', $siswa->id)
            ->where('tahun_ajaran_id', $tahunAjaran->id)
            ->where('sumber', self::SUMBER_OTOMATIS)
            ->first();

        if (! $rapor) {
            return false;
        }

        $this->hapusPdf($rapor);

        return (bool) $rapor->delete();
    }

    /**
     * Membuatkan PDF bila arsip tercatat tapi file-nya belum ada, misalnya
     * karena pembuatan file gagal saat keputusan disimpan.
     */
    public function pastikanPdf(Rapor $rapor): bool
    {
        if ($rapor->rapor_path && Storage::disk('local')->exists($rapor->rapor_path)) {
            return true;
        }

        if ($rapor->sumber !== self::SUMBER_OTOMATIS || ! $rapor->tahun_ajaran_id) {
            return false;
        }

        try {
            $path = $this->pdf->generate(
                $rapor->user,
                $rapor->tahunAjaran,
                $rapor->semester,
                $rapor->keputusan ?? KenaikanKelas::NAIK,
                $rapor->kelas_asal ?? $rapor->kelas,
                self::DIREKTORI,
                'local'
            );
        } catch (Throwable $e) {
            report($e);

            return false;
        }

        $rapor->forceFill(['rapor_path' => $path])->save();

        return true;
    }

    /**
     * Rata-rata nilai pengetahuan pada kelas arsip. Kalau belum ada nilai,
     * memakai 0 supaya kolom decimal yang not-null tetap terisi.
     */
    private function rataRata(User $siswa, TahunAjaran $tahunAjaran, string $kelas): float
    {
        $mapelIds = MataPelajaran::where('kelas', $kelas)
            ->where('is_aktif', true)
            ->pluck('id');

        if ($mapelIds->isEmpty()) {
            return 0;
        }

        $rata = NilaiPengetahuanRapor::where('user_id', $siswa->id)
            ->where('tahun_ajaran_id', $tahunAjaran->id)
            ->whereIn('mapel_id', $mapelIds)
            ->avg('nilai');

        return round((float) $rata, 2);
    }

    private function hapusPdf(Rapor $rapor): void
    {
        if ($rapor->rapor_path) {
            Storage::disk('local')->delete($rapor->rapor_path);
            $rapor->forceFill(['rapor_path' => null])->save();
        }
    }
}
