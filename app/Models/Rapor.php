<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rapor extends Model
{
    use HasFactory;

    /** Arsip dibuat sistem saat keputusan akhir kelas disimpan. */
    public const SUMBER_OTOMATIS = 'otomatis';

    /** Arsip diunggah guru secara manual. */
    public const SUMBER_MANUAL = 'manual';

    protected $table = 'rapors';

    protected $fillable = [
        'user_id',
        'kelas',
        'semester',
        'tahun_ajaran',
        'tahun_ajaran_id',
        'kenaikan_kelas_id',
        'keputusan',
        'kelas_asal',
        'archived_at',
        'sumber',
        'rata_rata_nilai',
        'file_path',
        'rapor_path',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'archived_at' => 'datetime',
            'rata_rata_nilai' => 'decimal:2',
        ];
    }

    /**
     * Hanya arsip yang dibekukan otomatis oleh sistem.
     */
    public function scopeOtomatis(Builder $query): Builder
    {
        return $query->where('sumber', self::SUMBER_OTOMATIS);
    }

    /**
     * Arsip punya file PDF yang benar-benar tersimpan di disk lokal.
     */
    public function punyaPdf(): bool
    {
        return (bool) $this->rapor_path;
    }

    /**
     * True kalau arsip ini dibekukan otomatis oleh sistem, bukan diunggah guru.
     */
    public function isOtomatis(): bool
    {
        return $this->sumber === self::SUMBER_OTOMATIS;
    }

    /**
     * Accessor: file_path dibaca dari kolom rapor_path
     */
    public function getFilePathAttribute($value): ?string
    {
        return $this->attributes['rapor_path'] ?? $value ?? null;
    }

    /**
     * Mutator: file_path ditulis ke kolom rapor_path
     */
    public function setFilePathAttribute($value): void
    {
        $this->attributes['rapor_path'] = $value;
    }

    /**
     * Relasi ke user (Siswa pemilik rapor)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke pembuat data (Guru)
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relasi ke pengubah data terakhir
     */
    public function updator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Relasi ke tahun ajaran. Null untuk rapor yang diunggah sebelum kolom ini ada.
     */
    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }

    /**
     * Relasi ke keputusan akhir kelas yang membekukan rapor ini.
     */
    public function kenaikanKelas(): BelongsTo
    {
        return $this->belongsTo(KenaikanKelas::class, 'kenaikan_kelas_id');
    }

    // Getter

    public function getNisn(): string
    {
        return $this->user ? (string) $this->user->nomor_identitas : '-';
    }

    public function getNama(): string
    {
        return $this->user ? $this->user->nama : '-';
    }

    public function getKelas(): string
    {
        return $this->kelas;
    }

    public function getSemester(): string
    {
        return $this->semester;
    }

    public function getTahunAjaran(): string
    {
        return $this->tahun_ajaran;
    }

    /**
     * Mengambil data nilai rata-rata rapor
     * Return type: Float
     */
    public function getRataNilai(): float
    {
        return (float) $this->rata_rata_nilai;
    }

    public function getFilePath(): ?string
    {
        return $this->file_path;
    }

    public function getCreatedBy(): string
    {
        return $this->creator ? $this->creator->nama : '-';
    }

    public function getUpdatedBy(): string
    {
        return $this->updator ? $this->updator->nama : '-';
    }

    public function getCreatedAt(): string
    {
        return $this->created_at ? $this->created_at->format('d-m-Y H:i:s') : '-';
    }

    public function getUpdatedAt(): string
    {
        return $this->updated_at ? $this->updated_at->format('d-m-Y H:i:s') : '-';
    }

    // Setter

    public function setKelas(string $kelas): string
    {
        $this->attributes['kelas'] = $kelas;
        $this->save();

        return $this->kelas;
    }

    public function setSemester(string $semester): string
    {
        $this->attributes['semester'] = $semester;
        $this->save();

        return $this->semester;
    }

    // Private Method

    /**
     * Menghitung rata-rata dari kumpulan nilai hasil OCR
     * Return type: Float
     */
    private function hitungRataNilai(array $nilai): float
    {
        if (count($nilai) === 0) {
            return 0.0;
        }

        $total = array_sum($nilai);
        $rataRata = $total / count($nilai);

        return (float) round($rataRata, 2);
    }
}
