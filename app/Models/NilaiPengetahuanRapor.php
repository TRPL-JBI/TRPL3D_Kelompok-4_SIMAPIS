<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NilaiPengetahuanRapor extends Model
{
    protected $fillable = [
        'user_id',
        'tahun_ajaran_id',
        'mapel_id',
        'nilai',
        'deskripsi',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    public function mapel()
    {
        return $this->belongsTo(MataPelajaran::class, 'mapel_id');
    }
}
