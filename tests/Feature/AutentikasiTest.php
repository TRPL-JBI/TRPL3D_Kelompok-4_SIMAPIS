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

    public function test_tc_auth_001_login_berhasil_sebagai_admin(): void
    {
        $response = $this->post('/login', [
            'login'    => 'adminsimapis1@gmail.com',
            'password' => 'ciumdulu',
        ]);

        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($this->adminUser);
    }

    public function test_tc_auth_002_login_berhasil_sebagai_guru(): void
    {
        $response = $this->post('/login', [
            'login'    => 'gurusimapis@gmail.com',
            'password' => 'guru1234',
        ]);

        $response->assertRedirect('/guru/dashboard');
        $this->assertAuthenticatedAs($this->guruUser);
    }

    public function test_tc_auth_003_login_berhasil_sebagai_kepala_sekolah(): void
    {
        $response = $this->post('/login', [
            'login'    => 'kepseksimapis@gmail.com',
            'password' => 'kepsek1234',
        ]);

        $response->assertRedirect('/kepala-sekolah/dashboard');
        $this->assertAuthenticatedAs($this->kepsekUser);
    }

    public function test_tc_auth_004_login_berhasil_sebagai_siswa(): void
    {
        $response = $this->post('/login', [
            'login'    => 'upinsiswa@gmail.com',
            'password' => 'upin1234',
        ]);

        $response->assertRedirect('/siswa/dashboard');
        $this->assertAuthenticatedAs($this->siswaUser);
    }

    public function test_tc_auth_005_login_gagal_password_salah(): void
    {
        $response = $this->post('/login', [
            'login'    => 'upinsiswa@gmail.com',
            'password' => '123123123',
        ]);

        // Sesuaikan key session error dengan yang dilempar controller ('login' atau 'username')
        $response->assertSessionHasErrors(['login']);
        $this->assertGuest();
    }

    public function test_tc_auth_006_login_gagal_username_tidak_terdaftar(): void
    {
        $response = $this->post('/login', [
            'login'    => 'tidakada@gmail.com',
            'password' => 'upin1234',
        ]);

        $response->assertSessionHasErrors(['login']);
        $this->assertGuest();
    }

    public function test_tc_auth_007_login_gagal_field_username_kosong(): void
    {
        $response = $this->post('/login', [
            'login'    => '',
            'password' => 'upin1234',
        ]);

        $response->assertSessionHasErrors(['login']);
        $this->assertGuest();
    }

    public function test_tc_auth_008_login_gagal_field_password_kosong(): void
    {
        $response = $this->post('/login', [
            'login'    => 'upinsiswa@gmail.com',
            'password' => '',
        ]);

        $response->assertSessionHasErrors('password');
    }

    public function test_tc_auth_009_login_menggunakan_nip(): void
    {
        $response = $this->post('/login', [
            'login'    => '198501012010011001',
            'password' => 'guru1234',
        ]);

        $response->assertRedirect('/guru/dashboard');
        $this->assertAuthenticatedAs($this->guruUser);
    }

    public function test_tc_auth_010_login_menggunakan_nisn(): void
    {
        $response = $this->post('/login', [
            'login'    => '1234567890',
            'password' => 'upin1234',
        ]);

        $response->assertRedirect('/siswa/dashboard');
        $this->assertAuthenticatedAs($this->siswaUser);
    }

    public function test_tc_auth_011_rate_limiting_login_5x_gagal(): void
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

    public function test_tc_auth_012_lupa_password_kirim_link_reset_email_valid(): void
    {
        $response = $this->post('/forgot-password', [
            'email' => 'upinsiswa@gmail.com',
        ]);

        $response->assertSessionHasNoErrors();
    }

    public function test_tc_auth_013_lupa_password_email_tidak_terdaftar(): void
    {
        $response = $this->post('/forgot-password', [
            'email' => 'hantu@gmail.com',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_tc_auth_014_logout_berhasil(): void
    {
        $this->actingAs($this->siswaUser);
        $response = $this->post('/logout');

        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_tc_auth_015_akses_halaman_terproteksi_tanpa_login(): void
    {
        $response = $this->get('/admin/dashboard');
        $response->assertRedirect('/login');
    }
}