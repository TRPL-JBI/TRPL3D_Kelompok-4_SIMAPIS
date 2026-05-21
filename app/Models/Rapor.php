<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rapor extends Model
{
    use HasFactory;

    protected $table = 'rapors';

    protected $fillable = [
        'user_id',
        'kelas',
        'semester',
        'tahun_ajaran',
        'rata_rata_nilai',
        'file_path',
        'rapor_path',
        'created_by',
        'updated_by',
    ];

    /**
     * Accessor: file_path dibaca dari kolom rapor_path
     */
    public function getFilePathAttribute($value): string
    {
        return $this->attributes['rapor_path'] ?? $value ?? '';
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

    public function getFilePath(): string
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