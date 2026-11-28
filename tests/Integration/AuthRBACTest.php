<?php

namespace Tests\Integration;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthRBACTest extends TestCase
{
    use RefreshDatabase;

    private User $adminUser;
    private User $guruUser;
    private User $kepsekUser;
    private User $siswaUser;

    protected function setUp(): void
    {
        parent::setUp();

        $adminRole  = Role::firstOrCreate(['kode' => 'admin'], ['label' => 'Admin']);
        $guruRole   = Role::firstOrCreate(['kode' => 'guru'], ['label' => 'Guru']);
        $kepsekRole = Role::firstOrCreate(['kode' => 'kepala sekolah'], ['label' => 'Kepala Sekolah']);
        $siswaRole  = Role::firstOrCreate(['kode' => 'siswa'], ['label' => 'Siswa']);

        $this->adminUser = User::create([
            'nomor_identitas' => 'ADM001',
            'nama'            => 'Admin SIMAPIS',
            'email'           => 'admin.int@simapis.test',
            'password'        => Hash::make('password123'),
            'role'            => 'admin',
        ]);
        $this->adminUser->roles()->attach($adminRole->id);

        $this->guruUser = User::create([
            'nomor_identitas' => '198501012010011001',
            'nama'            => 'Guru SIMAPIS',
            'email'           => 'guru.int@simapis.test',
            'password'        => Hash::make('password123'),
            'role'            => 'guru',
        ]);
        $this->guruUser->roles()->attach($guruRole->id);

        $this->kepsekUser = User::create([
            'nomor_identitas' => '197505052000011002',
            'nama'            => 'Kepsek SIMAPIS',
            'email'           => 'kepsek.int@simapis.test',
            'password'        => Hash::make('password123'),
            'role'            => 'kepala sekolah',
        ]);
        $this->kepsekUser->roles()->attach($kepsekRole->id);

        $this->siswaUser = User::create([
            'nomor_identitas' => '0061234561',
            'nama'            => 'Siswa SIMAPIS',
            'email'           => 'siswa.int@simapis.test',
            'password'        => Hash::make('password123'),
            'role'            => 'siswa',
            'kelas'           => 'I (Satu)',
        ]);
        $this->siswaUser->roles()->attach($siswaRole->id);
    }

    public function test_integrasi_login_dual_identifier_dan_redirect_dashboard_sesuai_role(): void
    {
        // 1. Login menggunakan NISN (nomor_identitas) untuk Siswa
        $resSiswa = $this->post('/login', [
            'login'    => '0061234561',
            'password' => 'password123',
        ]);
        $resSiswa->assertRedirect('/siswa/dashboard');
        $this->assertAuthenticatedAs($this->siswaUser);

        // Logout & verifikasi sesi terhapus
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();

        // 2. Login menggunakan NIP (nomor_identitas) untuk Guru
        $resGuru = $this->post('/login', [
            'login'    => '198501012010011001',
            'password' => 'password123',
        ]);
        $resGuru->assertRedirect('/guru/dashboard');
        $this->assertAuthenticatedAs($this->guruUser);
    }

    public function test_integrasi_rate_limiter_mengunci_setelah_lima_kali_gagal_login(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            $this->post('/login', [
                'login'    => 'admin.int@simapis.test',
                'password' => 'password_salah',
            ])->assertSessionHasErrors('login');
        }

        // Percobaan ke-6 harus ditolak oleh RateLimiter meskipun password benar
        $lockedResponse = $this->post('/login', [
            'login'    => 'admin.int@simapis.test',
            'password' => 'password123',
        ]);

        $lockedResponse->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_integrasi_isolasi_rbac_middleware_lintas_role(): void
    {
        // Siswa mencoba mengakses halaman manajemen Tahun Ajaran (khusus Admin) -> 403
        $this->actingAs($this->siswaUser)
            ->get('/tahun-ajaran')
            ->assertStatus(403);

        // Guru mencoba mengakses halaman Grafik Monitoring (khusus Kepala Sekolah) -> 403
        $this->actingAs($this->guruUser)
            ->get('/monitoring/nilai')
            ->assertStatus(403);
    }
}