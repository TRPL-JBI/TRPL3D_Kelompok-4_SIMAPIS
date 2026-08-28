<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TahunAjaran extends Model
{
    use HasFactory;
    protected $fillable = ['tahun_awal', 'tahun_akhir', 'semester', 'is_active'];

    public function waliKelas()
    {
        return $this->hasMany(WaliKelas::class);
    }

    public function getLabelAttribute()
    {
        return $this->tahun_awal . '/' . $this->tahun_akhir . ' Semester ' . $this->semester;
    }
}