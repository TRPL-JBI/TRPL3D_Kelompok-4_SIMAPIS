<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Prestasi extends Model
{
    use HasFactory;

    protected $table = 'prestasis';

    protected $fillable = [
        'user_id',
        'nama_prestasi',
        'tingkat',
        'kategori',
        'tanggal_diperoleh',
        'tahun_ajaran',
        'prestasi_path',
        'created_by',
        'updated_by',
    ];

    // Relasi ke user untuk mengetahui siapa pemilik prestasi
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke user untuk mengetahui siapa yang melakukan input data
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Relasi ke user untuk mengetahui siapa yang melakukan pembaruan data
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Getter (untuk mengambil data dari atribut yang bersifat private)

    public function getNisn(): string
    {
        // Mengambil nomor_identitas dari relasi user
        return $this->user ? (string) $this->user->nomor_identitas : '-';
    }

    public function getNama(): string
    {
        // Mengambil nama dari relasi user
        return $this->user ? $this->user->nama : '-';
    }

    public function getNamaPrestasi(): string
    {
        return $this->nama_prestasi;
    }

    public function getTingkat(): string
    {
        return $this->tingkat;
    }

    public function getKategori(): string
    {
        return $this->kategori;
    }

    public function getTanggal(): string
    {
        return $this->tanggal_diperoleh;
    }

    public function getTahunAjaran(): string
    {
        return $this->tahun_ajaran;
    }

    public function getPrestasiPath(): string
    {
        return $this->prestasi_path;
    }

    public function getCreatedBy(): string
    {
        // Mengambil nama admin penginput melalui relasi creator
        return $this->creator ? $this->creator->nama : '-';
    }

    public function getUpdatedBy(): string
    {
        // Mengambil nama admin pembaru melalui relasi updater
        return $this->updater ? $this->updater->nama : '-';
    }

    public function getCreatedAt(): string
    {
        return $this->created_at ? $this->created_at->format('d-m-Y H:i:s') : '-';
    }

    public function getUpdatedAt(): string
    {
        return $this->updated_at ? $this->updated_at->format('d-m-Y H:i:s') : '-';
    }

    // Setter (untuk memperbarui data atribut yang bersifat private)

    public function setNamaPrestasi(string $nama_prestasi): void
    {
        $this->attributes['nama_prestasi'] = $nama_prestasi;
        $this->save();
    }

    public function setKategori(string $kategori): void
    {
        $this->attributes['kategori'] = $kategori;
        $this->save();
    }
}