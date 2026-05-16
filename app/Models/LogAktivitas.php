<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogAktivitas extends Model
{
    use HasFactory;

    // Nama tabel sesuai migration
    protected $table = 'log_aktivitas';

    // Kolom yang dapat diisi (Mass Assignment)
    protected $fillable = [
        'user_id',
        'aktivitas',
        'deskripsi',
        'ip_address',
        'user_agent',
    ];

    /**
     * RELASI: Mengetahui SIAPA yang melakukan aktivitas.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * STATIC HELPER: Mencatat aktivitas (Tambah/Ubah).
     * Digunakan di Controller: LogAktivitas::record('TAMBAH_IJAZAH', 'Deskripsi detailnya');
     */
    public static function record(string $aktivitas, ?string $deskripsi = null): self
    {
        return self::create([
            'user_id'    => auth()->id(), // Otomatis mengambil ID User/Admin yang login
            'aktivitas'  => $aktivitas,
            'deskripsi'  => $deskripsi,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    /**
     * GETTER: Format waktu kejadian (KAPAN).
     * Menggunakan format Indonesia (WIB) yang sudah kita setting.
     */
    public function getWaktu(): string
    {
        return $this->created_at->format('d M Y, H:i:s');
    }

    /**
     * GETTER: Mempermudah pengambilan nama pelaku.
     */
    public function getNamaPelaku(): string
    {
        return $this->user ? $this->user->nama : 'Sistem';
    }

    /**
     * HELPER: Memberikan warna label berdasarkan jenis perubahan data (untuk View).
     */
    public function getLabelWarna(): string
    {
        return match (true) {
            str_contains($this->aktivitas, 'TAMBAH') => 'success', // Hijau untuk data baru
            str_contains($this->aktivitas, 'UPDATE') => 'warning', // Kuning untuk perubahan data
            str_contains($this->aktivitas, 'HAPUS')  => 'danger',  // Merah untuk penghapusan
            default => 'secondary',
        };
    }
}