<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class Ijazah extends Model
{
    use HasFactory;

    protected $table = 'ijazahs';

    protected $fillable = [
        'user_id',
        'nis',
        'nomor_ijazah',
        'nama_ortu',
        'tahun_lulus',
        'npsn',
        'ijazah_path',
        'created_by',
        'updated_by',
    ];

    // Relasi ke user untuk mengetahui siapa pemilik ijazah
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke user untuk mengetahui siapa yang melakukan input data ijazah
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Relasi ke user untuk mengetahui siapa yang melakukan pembaruan data ijazah
    public function updator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Getter (untuk mengambil data dari atribut yang bersifat private)

    public function getNis(): string
    {
        return (string) $this->nis;
    }

    public function getNisn(): string
    {
        // Mengambil nomor_identitas (NISN) dari model User
        return $this->user ? (string) $this->user->nomor_identitas : '-';
    }

    public function getNama(): string
    {
        // Mengambil nama lengkap dari model User
        return $this->user ? $this->user->nama : '-';
    }

    public function getNamaOrtu(): string
    {
        return $this->nama_ortu;
    }

    public function getTahunLulus(): string
    {
        return (string) $this->tahun_lulus;
    }

    public function getNpsn(): string
    {
        return $this->npsn;
    }

    public function getIjazahPath(): string
    {
        return $this->ijazah_path;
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
}