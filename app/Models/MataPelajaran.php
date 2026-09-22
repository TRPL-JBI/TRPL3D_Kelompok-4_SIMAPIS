<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MataPelajaran extends Model
{
    protected $fillable = [
        'nama_mapel',
        'kode',
        'kelas',
        'is_aktif',
        'capaian_kuat',
        'capaian_perlu',
    ];
}
