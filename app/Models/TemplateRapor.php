<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TemplateRapor extends Model
{
    protected $fillable = [
        'kelas',
        'nama_sekolah',
        'npsn',
        'alamat',
        'kepala_sekolah',
        'nip_kepala_sekolah',
        'logo_path',
    ];

    public function getLogoUrlAttribute()
    {
        return $this->logo_path ? asset('storage/'.$this->logo_path) : null;
    }
}
