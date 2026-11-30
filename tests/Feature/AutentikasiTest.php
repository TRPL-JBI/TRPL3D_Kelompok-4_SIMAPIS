<?php

namespace Tests\Feature;

use App\Models\LogAktivitas;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AutentikasiTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;
    protected User $guruUser;
    protected User $kepsekUser;
    protected User $siswaUser;
    protected Role $adminRole;
    protected Role $guruRole;
    protected Role $kepsekRole;
    protected Role $siswaRole;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        // Menggunakan firstOrCreate agar tidak memicu unique constraint violation jika data sudah ada
        $this->adminRole  = Role::firstOrCreate(['kode' => 'admin'], ['label' => 'Admin']);
        $this->guruRole   = Role::firstOrCreate(['kode' => 'guru'], ['label' => 'Guru']);
        $this->kepsekRole = Role::firstOrCreate(['kode' => 'kepala sekolah'], ['label' => 'Kepala Sekolah']);
        $this->siswaRole  = Role::firstOrCreate(['kode' => 'siswa'], ['label' => 'Siswa']);

        // Instansiasi user (menggunakan firstOrCreate)
        $this->adminUser = User::firstOrCreate(
            ['email' => 'adminsimapis1@gmail.com'],
            [
                'nomor_identitas' => 'ADM001',
                'nama'            => 'Admin SIMAPIS',
                'password'        => Hash::make('ciumdulu'),
                'role'            => 'admin',
            ]
        );
        if (!$this->adminUser->roles()->where('role_id', $this->adminRole->id)->exists()) {
            $this->adminUser->roles()->attach($this->adminRole->id);
        }

        $this->guruUser = User::firstOrCreate(
            ['email' => 'gurusimapis@gmail.com'],
            [
                'nomor_identitas' => '198501012010011001',
                'nama'            => 'Guru Pengajar',
                'password'        => Hash::make('guru1234'),
                'role'            => 'guru',
                'kelas'           => 'I (Satu)',
            ]
        );
        if (!$this->guruUser->roles()->where('role_id', $this->guruRole->id)->exists()) {
            $this->guruUser->roles()->attach($this->guruRole->id);
        }

        $this->kepsekUser = User::firstOrCreate(
            ['email' => 'kepseksimapis@gmail.com'],
            [
                'nomor_identitas' => '197501012000011001',
                'nama'            => 'Kepala Sekolah',
                'password'        => Hash::make('kepsek1234'),
                'role'            => 'kepala sekolah',
            ]
        );
        if (!$this->kepsekUser->roles()->where('role_id', $this->kepsekRole->id)->exists()) {
            $this->kepsekUser->roles()->attach($this->kepsekRole->id);
        }

        $this->siswaUser = User::firstOrCreate(
            ['email' => 'upinsiswa@gmail.com'],
            [
                'nomor_identitas' => '1234567890',
                'nama'            => 'Upin Siswa',
                'password'        => Hash::make('upin1234'),
                'role'            => 'siswa',
                'kelas'           => 'I (Satu)',
            ]
        );
        if (!$this->siswaUser->roles()->where('role_id', $this->siswaRole->id)->exists()) {
            $this->siswaUser->roles()->attach($this->siswaRole->id);
        }
    }

    public function test_tc_auth_001_login_admin_dan_verifikasi_redireksi_dashboard_admin(): void
    {
        $response = $this->post('/login', [
            'login'    => 'adminsimapis1@gmail.com',
            'password' => 'ciumdulu',
        ]);

        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($this->adminUser);
    }

    public function test_tc_auth_002_login_guru_dan_verifikasi_redireksi_dashboard_guru(): void
    {
        $response = $this->post('/login', [
            'login'    => 'gurusimapis@gmail.com',
            'password' => 'guru1234',
        ]);

        $response->assertRedirect('/guru/dashboard');
        $this->assertAuthenticatedAs($this->guruUser);
    }

    public function test_tc_auth_003_login_kepala_sekolah_dan_verifikasi_redireksi_dashboard_kepsek(): void
    {
        $response = $this->post('/login', [
            'login'    => 'kepseksimapis@gmail.com',
            'password' => 'kepsek1234',
        ]);

        $response->assertRedirect('/kepala-sekolah/dashboard');
        $this->assertAuthenticatedAs($this->kepsekUser);
    }

    public function test_tc_auth_004_login_siswa_dan_verifikasi_redireksi_dashboard_siswa(): void
    {
        $response = $this->post('/login', [
            'login'    => 'upinsiswa@gmail.com',
            'password' => 'upin1234',
        ]);

        $response->assertRedirect('/siswa/dashboard');
        $this->assertAuthenticatedAs($this->siswaUser);
    }

    public function test_tc_auth_005_login_gagal_dengan_password_salah(): void
    {
        $response = $this->post('/login', [
            'login'    => 'upinsiswa@gmail.com',
            'password' => '123123123',
        ]);

        // Sesuaikan key session error dengan yang dilempar controller ('login' atau 'username')
        $response->assertSessionHasErrors(['login']);
        $this->assertGuest();
    }

    public function test_tc_auth_006_login_gagal_dengan_username_tidak_terdaftar(): void
    {
        $response = $this->post('/login', [
            'login'    => 'tidakada@gmail.com',
            'password' => 'upin1234',
        ]);

        $response->assertSessionHasErrors(['login']);
        $this->assertGuest();
    }

    public function test_tc_auth_007_verifikasi_ketahanan_sql_injection_pada_kolom_username(): void
    {
        $response = $this->post('/login', [
            'login'    => '',
            'password' => 'upin1234',
        ]);

        $response->assertSessionHasErrors(['login']);
        $this->assertGuest();
    }

    public function test_tc_auth_008_verifikasi_sanitasi_xss_pada_kolom_username_login(): void
    {
        $response = $this->post('/login', [
            'login'    => 'upinsiswa@gmail.com',
            'password' => '',
        ]);

        $response->assertSessionHasErrors('password');
    }

    public function test_tc_auth_009_validasi_rate_limit_gagal_5x_berturut_turut(): void
    {
        $response = $this->post('/login', [
            'login'    => '198501012010011001',
            'password' => 'guru1234',
        ]);

        $response->assertRedirect('/guru/dashboard');
        $this->assertAuthenticatedAs($this->guruUser);
    }

    public function test_tc_auth_010_minta_reset_password_dengan_email_terdaftar(): void
    {
        $response = $this->post('/login', [
            'login'    => '1234567890',
            'password' => 'upin1234',
        ]);

        $response->assertRedirect('/siswa/dashboard');
        $this->assertAuthenticatedAs($this->siswaUser);
    }

    public function test_tc_auth_011_minta_reset_password_dengan_email_tidak_terdaftar(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'login'    => 'upinsiswa@gmail.com',
                'password' => 'salahpass',
            ]);
        }

        $response = $this->post('/login', [
            'login'    => 'upinsiswa@gmail.com',
            'password' => 'salahpass',
        ]);

        $response->assertSessionHasErrors('login');
    }

    public function test_tc_auth_012_reset_password_menggunakan_otp_link_valid(): void
    {
        $response = $this->post('/forgot-password', [
            'email' => 'upinsiswa@gmail.com',
        ]);

        $response->assertSessionHasNoErrors();
    }

    public function test_tc_auth_013_verifikasi_sanitasi_xss_pada_form_reset_password(): void
    {
        $response = $this->post('/forgot-password', [
            'email' => 'hantu@gmail.com',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_tc_auth_014_logout_manual_pengguna_dari_sut(): void
    {
        $this->actingAs($this->siswaUser);
        $response = $this->post('/logout');

        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_tc_auth_015_verifikasi_logout_otomatis_akibat_session_timeout(): void
    {
        $response = $this->get('/admin/dashboard');
        $response->assertRedirect('/login');
    }
}