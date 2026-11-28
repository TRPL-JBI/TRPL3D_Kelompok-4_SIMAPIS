<?php

namespace Tests\Integration;

use App\Models\Ekstrakurikuler;
use App\Models\Role;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Models\WaliKelas;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class NilaiRaporTest extends TestCase
{
    use RefreshDatabase;

    private User $guruWali;
    private User $guruLain;
    private User $siswaKelas1;
    private TahunAjaran $tahunAjaran;

    protected function setUp(): void
    {
        parent::setUp();

        $guruRole  = Role::firstOrCreate(['kode' => 'guru'], ['label' => 'Guru']);
        $siswaRole = Role::firstOrCreate(['kode' => 'siswa'], ['label' => 'Siswa']);

        $this->tahunAjaran = TahunAjaran::create([
            'tahun_awal' => '2025',
            'tahun_akhir' => '2026',
            'semester'     => 'Genap',
            'is_active'    => true,
        ]);

        $this->guruWali = User::create([
            'nomor_identitas' => '198001012005011001',
            'nama'            => 'Budi Wali Kelas I',
            'email'           => 'wali1@simapis.test',
            'password'        => Hash::make('password'),
            'role'            => 'guru',
        ]);
        $this->guruWali->roles()->attach($guruRole->id);

        $this->guruLain = User::create([
            'nomor_identitas' => '198202022006012002',
            'nama'            => 'Siti Wali Kelas II',
            'email'           => 'wali2@simapis.test',
            'password'        => Hash::make('password'),
            'role'            => 'guru',
        ]);
        $this->guruLain->roles()->attach($guruRole->id);

        $this->siswaKelas1 = User::create([
            'nomor_identitas' => '0011223344',
            'nama'            => 'Andi Siswa Kelas I',
            'email'           => 'andi1@simapis.test',
            'password'        => Hash::make('password'),
            'role'            => 'siswa',
            'kelas'           => 'I (Satu)',
        ]);
        $this->siswaKelas1->roles()->attach($siswaRole->id);

        // Kontrak relasi Wali Kelas
        WaliKelas::create([
            'guru_id'         => $this->guruWali->id,
            'tahun_ajaran_id' => $this->tahunAjaran->id,
            'kelas'           => 'I (Satu)',
        ]);
    }

    public function test_integrasi_otorisasi_dan_simpan_catatan_wali_kelas(): void
    {
        // 1. Guru yang bukan wali kelas I harus ditolak (403)
        $forbiddenResponse = $this->actingAs($this->guruLain)->post('/catatan-wali-kelas', [
            'tahun_ajaran_id' => $this->tahunAjaran->id,
            'kelas'           => 'I (Satu)',
            'catatan'         => [
                $this->siswaKelas1->id => 'Percobaan akses lintas kelas.',
            ],
        ]);
        $forbiddenResponse->assertStatus(403);

        // 2. Guru wali kelas I yang sah menyimpan catatan bulk
        $validResponse = $this->actingAs($this->guruWali)->post('/catatan-wali-kelas', [
            'tahun_ajaran_id' => $this->tahunAjaran->id,
            'kelas'           => 'I (Satu)',
            'catatan'         => [
                $this->siswaKelas1->id => 'Tingkatkan ketelitian dalam berhitung dan membaca.',
            ],
        ]);

        $validResponse->assertRedirect();
        $this->assertDatabaseHas('catatan_wali_kelas', [
            'user_id'         => $this->siswaKelas1->id,
            'tahun_ajaran_id' => $this->tahunAjaran->id,
            'catatan'         => 'Tingkatkan ketelitian dalam berhitung dan membaca.',
        ]);
    }
}