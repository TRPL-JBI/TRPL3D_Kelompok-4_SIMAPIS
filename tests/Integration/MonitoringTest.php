<?php

namespace Tests\Integration;

use App\Models\Prestasi;
use App\Models\Role;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MonitoringTest extends TestCase
{
    use RefreshDatabase;

    private User $kepsekUser;
    private User $siswaUser;

    protected function setUp(): void
    {
        parent::setUp();

        $kepsekRole = Role::firstOrCreate(['kode' => 'kepala sekolah'], ['label' => 'Kepala Sekolah']);
        $siswaRole  = Role::firstOrCreate(['kode' => 'siswa'], ['label' => 'Siswa']);

        $this->kepsekUser = User::create([
            'nomor_identitas' => '197001011995011001',
            'nama'            => 'Kepala Sekolah SDN 2 Bengkak',
            'email'           => 'kepsek.mon@simapis.test',
            'password'        => Hash::make('password'),
            'role'            => 'kepala sekolah',
        ]);
        $this->kepsekUser->roles()->attach($kepsekRole->id);

        $this->siswaUser = User::create([
            'nomor_identitas' => '0077889900',
            'nama'            => 'Siswa Berprestasi',
            'email'           => 'siswa.mon@simapis.test',
            'password'        => Hash::make('password'),
            'role'            => 'siswa',
            'kelas'           => 'IV (Empat)',
        ]);
        $this->siswaUser->roles()->attach($siswaRole->id);
    }

    public function test_integrasi_agregasi_grafik_prestasi_kepala_sekolah_lintas_driver_db(): void
    {
        TahunAjaran::create([
            'tahun_awal' => '2025',
            'tahun_akhir' => '2026',
            'semester'     => 'Genap',
            'is_active'    => true,
        ]);

        Prestasi::create([
            'user_id'           => $this->siswaUser->id,
            'nama_prestasi'     => 'Juara 1 Lomba Catur',
            'tingkat'           => 'Kabupaten',
            'kategori'          => 'Non-Akademik',
            'tanggal_diperoleh' => '2026-03-15',
            'tahun_ajaran'      => '2025/2026',
            'file_path'         => 'prestasi/catur.pdf',
            'created_by'        => $this->kepsekUser->id,
        ]);

        // Verifikasi query agregasi grafik berjalan tanpa error SQL driver (SQLite/MySQL)
        $response = $this->actingAs($this->kepsekUser)
            ->get('/monitoring/prestasi');

        $response->assertStatus(200);
        $response->assertSee('Non-Akademik');
    }

    public function test_integrasi_pencatatan_audit_trail_log_aktivitas_saat_hapus_data(): void
    {
        $prestasi = Prestasi::create([
            'user_id'           => $this->siswaUser->id,
            'nama_prestasi'     => 'Juara 2 Pidato',
            'tingkat'           => 'Kecamatan',
            'kategori'          => 'Akademik',
            'tanggal_diperoleh' => '2026-04-10',
            'tahun_ajaran'      => '2025/2026',
            'file_path'         => 'prestasi/pidato.pdf',
            'created_by'        => $this->kepsekUser->id,
        ]);

        $adminRole = Role::firstOrCreate(['kode' => 'admin'], ['label' => 'Admin']);
        $admin = User::create([
            'nomor_identitas' => 'ADM009',
            'nama'            => 'Admin Audit',
            'email'           => 'admin.audit@simapis.test',
            'password'        => Hash::make('password'),
            'role'            => 'admin',
        ]);
        $admin->roles()->attach($adminRole->id);

        // Admin menghapus data prestasi -> wajib memicu pencatatan ke log_aktivitas
        $this->actingAs($admin)
            ->delete(route('prestasi.destroy', $prestasi->id))
            ->assertRedirect();

        $this->assertDatabaseMissing('prestasis', ['id' => $prestasi->id]);
        $this->assertDatabaseHas('log_aktivitas', [
            'user_id' => $admin->id,
        ]);
    }
}