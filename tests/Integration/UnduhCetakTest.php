<?php

namespace Tests\Integration;

use App\Models\Prestasi;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UnduhCetakTest extends TestCase
{
    use RefreshDatabase;

    private User $siswaA;
    private User $siswaB;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        Storage::fake('local');

        $siswaRole = Role::firstOrCreate(['kode' => 'siswa'], ['label' => 'Siswa']);

        $this->siswaA = User::create([
            'nomor_identitas' => '0011111111',
            'nama'            => 'Siswa A',
            'email'           => 'siswaa@simapis.test',
            'password'        => Hash::make('password'),
            'role'            => 'siswa',
            'kelas'           => 'VI (Enam)',
        ]);
        $this->siswaA->roles()->attach($siswaRole->id);

        $this->siswaB = User::create([
            'nomor_identitas' => '0022222222',
            'nama'            => 'Siswa B',
            'email'           => 'siswab@simapis.test',
            'password'        => Hash::make('password'),
            'role'            => 'siswa',
            'kelas'           => 'VI (Enam)',
        ]);
        $this->siswaB->roles()->attach($siswaRole->id);
    }

    public function test_integrasi_isolasi_unduh_dokumen_arsip_antar_siswa(): void
    {
        $pathFileA = 'prestasi/piagam_siswa_a.pdf';
        Storage::disk('public')->put($pathFileA, '%PDF-1.4 dummy content');
        Storage::disk('local')->put($pathFileA, '%PDF-1.4 dummy content');

        $prestasiA = Prestasi::create([
            'user_id'           => $this->siswaA->id,
            'nama_prestasi'     => 'Juara 1 Catur Nasional',
            'tingkat'           => 'Nasional',
            'kategori'          => 'Non-Akademik',
            'tanggal_diperoleh' => '2026-02-20',
            'tahun_ajaran'      => '2025/2026',
            'file_path'         => $pathFileA,
            'created_by'        => $this->siswaA->id,
        ]);

        // 1. Siswa B mencoba mengunduh arsip milik Siswa A -> wajib ditolak 403
        $this->actingAs($this->siswaB)
            ->get(route('prestasi.download', $prestasiA->id))
            ->assertStatus(403);

        // 2. Siswa A mengunduh arsip miliknya sendiri -> wajib 200 OK & stream binary
        $this->actingAs($this->siswaA)
            ->get(route('prestasi.download', $prestasiA->id))
            ->assertStatus(200);
    }
}