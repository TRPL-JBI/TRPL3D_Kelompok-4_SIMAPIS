<?php

namespace App\Enums;

/**
 * Daftar kelas SD yang sah.
 *
 * Nilai di sini persis sama dengan isi kolom enum "kelas" pada tabel
 * mata_pelajarans, wali_kelas, rapors, dan users. Jangan
 * diubah tanpa migrasi enum yang menyesuaikannya.
 *
 * Dipakai supaya daftar kelas tidak disalin ke banyak file, sekaligus
 * memberi urutan I sampai VI yang benar untuk ditampilkan.
 */
enum Kelas: string
{
    case I = 'I (Satu)';

    case II = 'II (Dua)';

    case III = 'III (Tiga)';

    case IV = 'IV (Empat)';

    case V = 'V (Lima)';

    case VI = 'VI (Enam)';

    /**
     * Semua kelas dalam urutan naik.
     *
     * @return list<string>
     */
    public static function values(): array
    {
        return array_map(fn (self $k) => $k->value, self::cases());
    }

    /**
     * Nomor urut kelas untuk pengurutan tampilan (I = 1, ..., VI = 6).
     */
    public function urutan(): int
    {
        return match ($this) {
            self::I => 1,
            self::II => 2,
            self::III => 3,
            self::IV => 4,
            self::V => 5,
            self::VI => 6,
        };
    }

    /**
     * Kelas berikutnya, atau null kalau sudah kelas VI (lulus).
     */
    public function berikutnya(): ?self
    {
        return match ($this) {
            self::I => self::II,
            self::II => self::III,
            self::III => self::IV,
            self::IV => self::V,
            self::V => self::VI,
            self::VI => null,
        };
    }

    public static function dariNilai(?string $nilai): ?self
    {
        return $nilai === null ? null : self::tryFrom($nilai);
    }

    /**
     * Ekspresi ORDER BY untuk mengurutkan kelas secara I sampai VI.
     * Urutan alfabetis akan salah: "II (Dua)" muncul sebelum "I (Satu)".
     */
    public static function orderBySql(string $kolom = 'kelas'): string
    {
        $cases = [];

        foreach (self::cases() as $kelas) {
            $cases[] = "WHEN '{$kelas->value}' THEN {$kelas->urutan()}";
        }

        return "CASE {$kolom} ".implode(' ', $cases).' ELSE 7 END';
    }

    /**
     * Daftar kelas untuk aturan validasi Rule::in.
     *
     * @return list<string>
     */
    public static function aturanIn(): string
    {
        return implode(',', self::values());
    }
}
