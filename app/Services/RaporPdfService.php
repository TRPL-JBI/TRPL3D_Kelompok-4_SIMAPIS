<?php

namespace App\Services;

use App\Models\CatatanWaliKelas;
use App\Models\Ketidakhadiran;
use App\Models\MataPelajaran;
use App\Models\NilaiEkstrakurikuler;
use App\Models\NilaiPengetahuanRapor;
use App\Models\TemplateRapor;
use App\Models\User;
use App\Models\WaliKelas;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

/**
 * Generate rapor PDF Kurikulum Merdeka (format mengikuti contoh rapor SD).
 *
 * Layout di-render dari Blade template resources/views/cetak_rapor/pdf.blade.php
 * menggunakan Dompdf, sehingga struktur tabel mengikuti contoh
 * docs/contoh-format-rapor.docx:
 *  1. Kop sekolah (logo Tut Wuri Handayani kiri, nama sekolah + alamat tengah, logo sekolah kanan) + garis ganda
 *  2. Judul RAPOR TENGAH SEMESTER I
 *  3. Identitas siswa (Nama, Kelas, NISN/NIS, Tahun Pelajaran)
 *  4. Tabel Nilai (No | Mata Pelajaran | Nilai | Capaian Kompetensi)
 *  5. Tabel Ekstrakurikuler (No | Kegiatan | Keterangan)
 *  6. Catatan Guru
 *  7. Ketidakhadiran (Sakit, Izin, Tanpa Keterangan)
 *  8. Tanda tangan (Orang Tua/Wali | Kepala Sekolah | Guru Kelas)
 */
class RaporPdfService
{
    /**
     * Generate rapor PDF dari data nilai siswa.
     *
     * @param  string  $keputusan  keputusan naik kelas untuk semester Genap: 'naik' | 'tidak'
     * @param  string|null  $kelasRapor  kelas yang dipakai untuk rapor. Kalau siswa sudah
     *                                   naik kelas, ini tetap kelas asal semester Genap.
     * @param  string  $direktori  folder tujuan relatif terhadap disk tujuan.
     * @param  string  $disk  disk penyimpanan: "public" untuk hasil cetak guru,
     *                        "local" untuk arsip rapor siswa.
     */
    public function generate(
        User $siswa,
        $tahunAjaran,
        string $semester,
        string $keputusan = 'naik',
        ?string $kelasRapor = null,
        string $direktori = 'rapors-cetak',
        string $disk = 'public'
    ): string {
        $kelasRapor ??= $siswa->kelas;

        $mapels = MataPelajaran::where('kelas', $kelasRapor)
            ->where('is_aktif', true)
            ->orderBy('nama_mapel')
            ->get();

        $nilaiPengetahuan = NilaiPengetahuanRapor::where('user_id', $siswa->id)
            ->where('tahun_ajaran_id', $tahunAjaran->id)
            ->get()
            ->keyBy('mapel_id');

        $ekstras = NilaiEkstrakurikuler::where('user_id', $siswa->id)
            ->where('tahun_ajaran_id', $tahunAjaran->id)
            ->with('ekstrakurikuler')
            ->get();

        $catatan = CatatanWaliKelas::where('user_id', $siswa->id)
            ->where('tahun_ajaran_id', $tahunAjaran->id)
            ->first();

        $ketidakhadiran = Ketidakhadiran::where('user_id', $siswa->id)
            ->where('tahun_ajaran_id', $tahunAjaran->id)
            ->first();

        // Template tidak lagi per kelas: yang dipakai adalah template berstatus aktif.
        $template = TemplateRapor::yangDipakai();

        $wali = WaliKelas::where('tahun_ajaran_id', $tahunAjaran->id)
            ->where('kelas', $kelasRapor)
            ->with('guru')
            ->first();

        $barisNilai = [];
        foreach ($mapels as $i => $mapel) {
            $nilai = $nilaiPengetahuan->get($mapel->id);
            $nilaiAngka = $nilai ? number_format((float) $nilai->nilai, 2) : '-';
            $deskripsi = $nilai && $nilai->deskripsi
                ? $nilai->deskripsi
                : $this->konversiPredikat((float) ($nilai->nilai ?? 0));

            if ($nilai && ($mapel->capaian_kuat || $mapel->capaian_perlu)) {
                $capaian = $this->capaianMapel($siswa->nama, $mapel, (float) $nilai->nilai);
            } else {
                $capaian = [$deskripsi];
            }

            $barisNilai[] = [
                'nama' => $mapel->nama_mapel,
                'nilai' => $nilaiAngka,
                'capaian' => $capaian,
            ];
        }

        $barisEkstra = $ekstras->map(function ($e) {
            return [
                'nama' => $e->ekstrakurikuler->nama_ekstra ?? '-',
                'ket' => $this->keteranganEkstra($e),
            ];
        })->all();

        $data = [
            'siswa' => $siswa,
            'tahunPelajaran' => $tahunAjaran->tahun_awal.'/'.$tahunAjaran->tahun_akhir,
            'barisNilai' => $barisNilai,
            'barisEkstra' => $barisEkstra,
            'catatanTeks' => $catatan && $catatan->catatan ? $catatan->catatan : '-',
            'namaSekolah' => $template->nama_sekolah ?? 'Nama Sekolah',
            'kopInstansi' => $template->instansi_pemerintah ?? 'PEMERINTAH KOTA BANYUWANGI',
            'kopDinas' => $template->dinas_pendidikan ?? 'DINAS PENDIDIKAN KOTA BANYUWANGI',
            'kopAlamat' => $template->alamat_sekolah ?? "JL. Raya Situbondo No. 120 Krajan\nKec. Wongsorejo, Kab. Banyuwangi, Jawa Timur",
            'logoDataUri' => $this->logoDataUri($template->logo_path ?? null),
            'logoTutWuriDataUri' => $this->logoTutWuriDataUri($template),
            'kepalaSekolah' => $template->kepala_sekolah ?? 'Kepala Sekolah',
            'nipKepala' => $template->nip_kepala_sekolah ?? '',
            'guruKelas' => $wali && $wali->guru ? $wali->guru->nama : '',
            'nipGuruKelas' => $wali && $wali->guru ? ($wali->guru->nomor_identitas ?? '') : '',
            'sakit' => $ketidakhadiran?->sakit ?? null,
            'izin' => $ketidakhadiran?->izin ?? null,
            'tanpaKeterangan' => $ketidakhadiran?->tanpa_keterangan ?? null,
            'tanggal' => now()->translatedFormat('d F Y'),
            'isGenap' => $semester === 'Genap',
            'isNaik' => $keputusan !== 'tidak',
            'kelasRapor' => $kelasRapor,
            'kelasTeks' => $this->kelasTeks($kelasRapor, $keputusan),
        ];

        $pdf = Pdf::loadView('cetak_rapor.pdf', $data);
        $pdf->setPaper('A4', 'portrait');
        $pdf->setOptions([
            'defaultFont' => 'DejaVu Serif',
            'isRemoteEnabled' => true,
        ]);

        $filename = 'rapor_'.$siswa->nomor_identitas.'_'.time().'.pdf';
        $relativePath = $direktori.'/'.$filename;

        Storage::disk($disk)->put($relativePath, $pdf->output());

        return $relativePath;
    }

    private function logoDataUri(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        return $this->fileToDataUri(storage_path('app/public/'.$path));
    }

    private function logoTutWuriDataUri(?TemplateRapor $template): ?string
    {
        if ($template && $template->logo_tut_wuri_path) {
            return $this->fileToDataUri(storage_path('app/public/'.$template->logo_tut_wuri_path));
        }

        return $this->fileToDataUri(public_path('images/tut-wuri-handayani.png'));
    }

    private function fileToDataUri(string $fullPath): ?string
    {
        if (! file_exists($fullPath)) {
            return null;
        }

        $mime = match (strtolower(pathinfo($fullPath, PATHINFO_EXTENSION))) {
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            default => 'image/jpeg',
        };

        return 'data:'.$mime.';base64,'.base64_encode(file_get_contents($fullPath));
    }

    /**
     * Kelas tujuan pada kalimat keputusan, mengikuti format contoh
     * Laporan_Hasil_Belajar_Aliya_Nurul_Fadilah.docx ("Naik ke kelas: 6 (Enam)").
     * Tampil hanya pada rapor semester Genap.
     */
    private function kelasTeks(string $kelas, string $keputusan): string
    {
        if ($keputusan === 'tidak') {
            return self::kelasAngka($kelas);
        }

        $tujuan = self::kelasBerikut($kelas);

        return $tujuan ? self::kelasAngka($tujuan) : 'Lulus dan melanjutkan ke jenjang SMP';
    }

    /**
     * Kelas ditampilkan dengan angka Arab, mengikuti contoh laporan nilai
     * ("Naik ke kelas: 6 (Enam)"), bukan bilangan Romawi.
     */
    private static function kelasAngka(?string $kelas): string
    {
        return match ($kelas) {
            'I (Satu)' => '1 (Satu)',
            'II (Dua)' => '2 (Dua)',
            'III (Tiga)' => '3 (Tiga)',
            'IV (Empat)' => '4 (Empat)',
            'V (Lima)' => '5 (Lima)',
            'VI (Enam)' => '6 (Enam)',
            default => (string) $kelas,
        };
    }

    /**
     * Kelas berikutnya; null bila sudah kelas VI (lulus).
     */
    public static function kelasBerikut(?string $kelas): ?string
    {
        return match ($kelas) {
            'I (Satu)' => 'II (Dua)',
            'II (Dua)' => 'III (Tiga)',
            'III (Tiga)' => 'IV (Empat)',
            'IV (Empat)' => 'V (Lima)',
            'V (Lima)' => 'VI (Enam)',
            default => null,
        };
    }

    private function keteranganEkstra($e): string
    {
        $bagian = [];
        if ($e->predikat) {
            $bagian[] = $e->predikat;
        }
        if ($e->keterangan) {
            $bagian[] = $e->keterangan;
        }

        return $bagian ? implode(' - ', $bagian) : '-';
    }

    private function capaianMapel(string $nama, $mapel, float $nilai): array
    {
        $kuat = trim((string) $mapel->capaian_kuat);
        $perlu = trim((string) $mapel->capaian_perlu);

        $kalimat = [];

        if ($kuat !== '') {
            $kalimat[] = $this->kalimatKuat($nama, $kuat, $nilai);
        }

        if ($perlu !== '') {
            $kalimat[] = $this->kalimatPerlu($nama, $perlu, $nilai);
        }

        return $kalimat;
    }

    private function kalimatKuat(string $nama, string $kemampuan, float $nilai): string
    {
        return match (true) {
            $nilai >= 90 => "{$nama} menunjukkan pemahaman yang sangat baik dalam {$kemampuan}.",
            $nilai >= 80 => "{$nama} menunjukkan pemahaman yang baik dalam {$kemampuan}.",
            $nilai >= 70 => "{$nama} menunjukkan pemahaman yang cukup baik dalam {$kemampuan}, namun perlu terus berlatih.",
            default => "{$nama} masih membutuhkan bimbingan dalam {$kemampuan}.",
        };
    }

    private function kalimatPerlu(string $nama, string $kemampuan, float $nilai): string
    {
        return match (true) {
            $nilai >= 90 => "{$nama} perlu terus mempertahankan dan meningkatkan {$kemampuan}.",
            $nilai >= 80 => "{$nama} perlu peningkatan dalam {$kemampuan}.",
            $nilai >= 70 => "{$nama} perlu peningkatan dan latihan lebih lanjut dalam {$kemampuan}.",
            default => "{$nama} membutuhkan bimbingan yang intensif dalam {$kemampuan}.",
        };
    }

    private function konversiPredikat(float $nilai): string
    {
        return match (true) {
            $nilai >= 90 => 'Sangat Baik',
            $nilai >= 80 => 'Baik',
            $nilai >= 70 => 'Cukup',
            default => 'Perlu Bimbingan',
        };
    }
}
