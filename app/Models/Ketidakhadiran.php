<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ketidakhadiran extends Model
{
    protected $table = 'ketidakhadirans';

    protected $fillable = [
        'user_id',
        'tahun_ajaran_id',
        'sakit',
        'izin',
        'tanpa_keterangan',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class);
    }
}