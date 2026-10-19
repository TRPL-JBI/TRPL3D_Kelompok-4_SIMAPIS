<?php

namespace App\Http\Controllers\Concerns;

use App\Models\TahunAjaran;
use App\Models\WaliKelas;
use Illuminate\Support\Collection;

/**
 * Hak akses kelas wali kelas hanya berlaku untuk tahun ajaran yang sedang
 * aktif. Penugasan wali kelas pada tahun ajaran yang sudah lewat tidak lagi
 * memberi akses, kecuali guru tersebut ditugaskan ulang pada tahun ajaran
 * aktif yang berjalan.
 */
trait MengaturKelasDiampu
{
    protected function tahunAjaranAktif(): ?TahunAjaran
    {
        return TahunAjaran::tahunAktif();
    }

    /**
     * Tahun ajaran yang boleh dipilih guru, hanya yang aktif.
     */
    protected function tahunAjaransDipilih(): Collection
    {
        return TahunAjaran::aktif()
            ->orderBy('tahun_awal', 'desc')
            ->get();
    }

    /**
     * Kelas yang diampu guru pada tahun ajaran aktif saja.
     */
    protected function kelasDiampu(?TahunAjaran $tahunAjaran = null): Collection
    {
        return $this->kelasSebagaiWaliKelas($tahunAjaran);
    }

    protected function bolehAksesKelas($kelas, $tahunAjaranId = null): bool
    {
        return $this->bolehAksesSebagaiWaliKelas($kelas, $tahunAjaranId);
    }

    protected function authorizeKelas($kelas, $tahunAjaranId = null): void
    {
        abort_unless(
            $this->bolehAksesKelas($kelas, $tahunAjaranId),
            403,
            'Kelas ini bukan kelas yang Anda ampu pada tahun ajaran aktif.'
        );
    }

    protected function kelasSebagaiWaliKelas(?TahunAjaran $tahunAjaran = null): Collection
    {
        $tahunAjaran ??= $this->tahunAjaranAktif();

        if (! $tahunAjaran) {
            return collect();
        }

        return WaliKelas::where('guru_id', auth()->id())
            ->where('tahun_ajaran_id', $tahunAjaran->id)
            ->pluck('kelas')
            ->unique()
            ->values();
    }

    protected function bolehAksesSebagaiWaliKelas($kelas, $tahunAjaranId = null): bool
    {
        $tahunAjaran = $this->tahunAjaranTerpilih($tahunAjaranId);

        if (! $tahunAjaran || ! $kelas) {
            return false;
        }

        return WaliKelas::where('guru_id', auth()->id())
            ->where('tahun_ajaran_id', $tahunAjaran->id)
            ->where('kelas', $kelas)
            ->exists();
    }

    protected function tahunAjaranTerpilih($tahunAjaranId = null): ?TahunAjaran
    {
        $tahunAjaran = $tahunAjaranId
            ? TahunAjaran::find($tahunAjaranId)
            : $this->tahunAjaranAktif();

        return $tahunAjaran && $tahunAjaran->is_active ? $tahunAjaran : null;
    }
}
