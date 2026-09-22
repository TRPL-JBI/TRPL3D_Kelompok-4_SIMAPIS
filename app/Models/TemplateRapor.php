<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TemplateRapor extends Model
{
    protected $fillable = [
        'kelas',
        'nama_sekolah',
        'instansi_pemerintah',
        'dinas_pendidikan',
        'alamat_sekolah',
        'kepala_sekolah',
        'nip_kepala_sekolah',
        'logo_path',
        'logo_tut_wuri_path',
    ];

    public function getLogoUrlAttribute()
    {
        return $this->logo_path ? asset('storage/'.$this->logo_path) : null;
    }

    public function getLogoTutWuriUrlAttribute()
    {
        return $this->logo_tut_wuri_path ? asset('storage/'.$this->logo_tut_wuri_path) : null;
    }
}
