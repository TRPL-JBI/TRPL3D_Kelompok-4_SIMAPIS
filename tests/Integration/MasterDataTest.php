<?php

namespace Tests\Integration;

use App\Models\MataPelajaran;
use App\Models\Role;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MasterDataTest extends TestCase
{
    use RefreshDatabase;

    private User $adminUser;
    private User $guruUser;

    protected function setUp(): void
    {
        parent::setUp();

        $adminRole = Role::firstOrCreate(['kode' => 'admin'], ['label' => 'Admin']);
        $guruRole  = Role::firstOrCreate(['kode' => 'guru'], ['label' => 'Guru']);

        $this->adminUser = User::create([
            'nomor_identitas' => 'ADM002',
            'nama'            => 'Admin Master',
            'email'           => 'admin.master@simapis.test',
            'password'        => Hash::make('password'),
            'role'            => 'admin',
        ]);
        $this->adminUser->roles()->attach($adminRole->id);

        $this->guruUser = User::create([
            'nomor_identitas' => '198601012011011001',
            'nama'            => 'Guru Calon Wali',
            'email'           => 'guru.wali@simapis.test',
            'password'        => Hash::make('password'),
            'role'            => 'guru',
        ]);
        $this->guruUser->roles()->attach($guruRole->id);
    }

    public function test_integrasi_aktivasi_tahun_ajaran_menonaktifkan_tahun_ajaran_lain(): void
    {
        $taLama = TahunAjaran::create([
            'tahun_awal' => '2024',
            'tahun_akhir' => '2025',
            'semester'     => 'Genap',
            'is_active'    => true,
        ]);

        $taBaru = TahunAjaran::create([
            'tahun_awal' => '2025',
            'tahun_akhir' => '2026',
            'semester'     => 'Ganjil',
            'is_active'    => false,
        ]);

        // Admin mengaktifkan tahun ajaran baru
        $response = $this->actingAs($this->adminUser)
            ->put(route('tahun-ajaran.update', $taBaru->id), [
                'tahun_awal'  => '2025',
                'tahun_akhir' => '2026',
                'semester'    => 'Ganjil',
                'is_active'   => true,
            ]);

        $response->assertRedirect();

        // Verifikasi kontrak database: taBaru aktif (1), taLama otomatis nonaktif (0)
        $this->assertDatabaseHas('tahun_ajarans', [
            'id'        => $taBaru->id,
            'is_active' => true,
        ]);
        $this->assertDatabaseHas('tahun_ajarans', [
            'id'        => $taLama->id,
            'is_active' => false,
        ]);
    }

    public function test_integrasi_keunikan_mata_pelajaran_per_kelas(): void
    {
        MataPelajaran::create([
            'nama_mapel' => 'Matematika',
            'kode_mapel' => 'MTK01',
            'kelas'      => 'I (Satu)',
            'is_active'  => true,
        ]);

        // Input nama mapel sama pada kelas yang sama harus ditolak validasi
        $duplicateRes = $this->actingAs($this->adminUser)->post(route('mata-pelajaran.store'), [
            'nama_mapel' => 'Matematika',
            'kode_mapel' => 'MTK02',
            'kelas'      => 'I (Satu)',
        ]);
        $duplicateRes->assertSessionHasErrors();

        // Input nama mapel sama pada kelas berbeda ('II (Dua)') harus berhasil tersimpan
        $validRes = $this->actingAs($this->adminUser)->post(route('mata-pelajaran.store'), [
            'nama_mapel' => 'Matematika',
            'kode_mapel' => 'MTK02',
            'kelas'      => 'II (Dua)',
        ]);
        $validRes->assertRedirect();

        $this->assertDatabaseHas('mata_pelajarans', [
            'nama_mapel' => 'Matematika',
            'kelas'      => 'II (Dua)',
        ]);
    }
}