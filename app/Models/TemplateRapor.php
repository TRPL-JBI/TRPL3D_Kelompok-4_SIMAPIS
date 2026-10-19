<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Template kop rapor. Tidak punya kelas: formatnya seragam untuk semua kelas,
 * sehingga admin boleh menyimpan banyak template tapi hanya satu yang berstatus
 * aktif dan template itulah yang dipakai saat rapor dicetak.
 */
class TemplateRapor extends Model
{
    protected $fillable = [
        'nama_sekolah',
        'instansi_pemerintah',
        'dinas_pendidikan',
        'alamat_sekolah',
        'kepala_sekolah',
        'nip_kepala_sekolah',
        'logo_path',
        'logo_tut_wuri_path',
        'is_aktif',
    ];

    protected $casts = [
        'is_aktif' => 'boolean',
    ];

    public function scopeAktif($query)
    {
        return $query->where('is_aktif', true);
    }

    /**
     * Template yang dipakai untuk mencetak rapor.
     */
    public static function yangDipakai(): ?self
    {
        return static::aktif()->orderBy('id')->first();
    }

    public function getLogoUrlAttribute()
    {
        return $this->logo_path ? asset('storage/'.$this->logo_path) : null;
    }

    public function getLogoTutWuriUrlAttribute()
    {
        return $this->logo_tut_wuri_path ? asset('storage/'.$this->logo_tut_wuri_path) : null;
    }
}
