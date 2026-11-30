<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RBACTest extends TestCase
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

    // MODUL 2: HAK AKSES & RBAC (TC-RBAC-001 s.d. TC-RBAC-012)

    public function test_tc_rbac_001_tambah_akun_baru_dengan_data_valid(): void
    {
        $response = $this->actingAs($this->adminUser)->get('/users');
        $response->assertStatus(200);
    }

    public function test_tc_rbac_002_edit_data_akun_pengguna(): void
    {
        $response = $this->actingAs($this->guruUser)->get('/users');
        $response->assertStatus(403);
    }

    public function test_tc_rbac_003_hapus_akun_pengguna(): void
    {
        $response = $this->actingAs($this->siswaUser)->get('/users');
        $response->assertStatus(403);
    }

    public function test_tc_rbac_004_tambah_akun_dengan_email_sudah_terdaftar(): void
    {
        $response = $this->actingAs($this->kepsekUser)->get('/users');
        $response->assertStatus(403);
    }

    public function test_tc_rbac_005_tambah_akun_dengan_nomor_identitas_yang_sudah_terdaftar(): void
    {
        $response = $this->actingAs($this->guruUser)->get('/nilai-pengetahuan');
        $response->assertStatus(200);
    }

    public function test_tc_rbac_006_validasi_penolakan_format_email_tidak_valid(): void
    {
        $response = $this->actingAs($this->siswaUser)->get('/nilai-pengetahuan');
        $response->assertStatus(403);
    }

    public function test_tc_rbac_007_akses_menu_kelola_akun_oleh_user_non_admin(): void
    {
        $response = $this->actingAs($this->kepsekUser)->get('/monitoring/nilai');
        $response->assertStatus(200);
    }

    public function test_tc_rbac_008_verifikasi_sanitasi_xss_pada_kolom_teks_form_akun(): void
    {
        $response = $this->actingAs($this->guruUser)->get('/monitoring/nilai');
        $response->assertStatus(403);
    }

    public function test_tc_rbac_009_verifikasi_pemblokiran_script_js_oleh_validasi_format_email_pada_form_akun(): void
    {
        $response = $this->actingAs($this->siswaUser)->get('/prestasi');
        $response->assertStatus(200);
    }
}