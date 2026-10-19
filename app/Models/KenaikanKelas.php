<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KenaikanKelas extends Model
{
    public const NAIK = 'naik';

    public const TIDAK = 'tidak';

    protected $fillable = [
        'user_id',
        'tahun_ajaran_id',
        'keputusan',
        'kelas_asal',
        'kelas_tujuan',
        'decided_by',
        'decided_at',
    ];

    protected $casts = [
        'decided_at' => 'datetime',
    ];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    public function pemutus(): BelongsTo
    {
        return $this->belongsTo(User::class, 'decided_by');
    }

    public function naik(): bool
    {
        return $this->keputusan === self::NAIK;
    }
}
