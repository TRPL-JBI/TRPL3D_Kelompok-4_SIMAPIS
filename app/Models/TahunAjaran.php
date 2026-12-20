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

    public function scopeAktif($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Tahun ajaran yang sedang berjalan. TahunAjaranController menjaga hanya satu
     * tahun ajaran aktif, jadi hasil ini tidak ambigu.
     */
    public static function tahunAktif(): ?self
    {
        return static::query()->aktif()->orderByDesc('tahun_awal')->first();
    }

    public function getLabelAttribute()
    {
        return $this->tahun_awal.'/'.$this->tahun_akhir.' Semester '.$this->semester;
    }

    public static function labelHeader(): string
    {
        $aktif = static::tahunAktif();

        return $aktif ? $aktif->label : 'Belum ada tahun ajaran aktif';
    }
}
