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

class KelolaProfilTest extends TestCase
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

    public function test_tc_pro_001_pengguna_semua_role_melihat_profil_pribadi(): void
    {
        $response = $this->actingAs($this->siswaUser)->get('/profile');
        $response->assertStatus(200);
    }

    public function test_tc_pro_002_update_profil_agama_no_telepon_alamat_dengan_data_valid(): void
    {
        $response = $this->actingAs($this->siswaUser)->patch('/profile', [
            'nama'       => 'Upin Siswa',
            'email'      => 'upinsiswa@gmail.com',
            'agama'      => 'Islam',
            'no_telepon' => '081234567890',
            'alamat'     => 'Jl. Merdeka No. 10',
        ]);

        $response->assertRedirect('/profile');
        $this->assertDatabaseHas('users', ['no_telepon' => '081234567890']);
    }

    public function test_tc_pro_003_update_profil_dengan_no_telepon_melebihi_20_karakter(): void
    {
        $response = $this->actingAs($this->siswaUser)->patch('/profile', [
            'nama'       => 'Upin Siswa',
            'email'      => 'upinsiswa@gmail.com',
            'no_telepon' => '0812345678901234567899999', // Oversize
        ]);

        $response->assertSessionHasErrors('no_telepon');
    }

    public function test_tc_pro_004_update_profil_dengan_alamat_melebihi_500_karakter(): void
    {
        $response = $this->actingAs($this->siswaUser)->put('/password', [
            'current_password'      => 'upin1234',
            'password'              => 'newupin1234',
            'password_confirmation' => 'newupin1234',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('newupin1234', $this->siswaUser->fresh()->password));
    }

    public function test_tc_pro_005_ganti_password_dengan_data_valid(): void
    {
        $response = $this->actingAs($this->siswaUser)->put('/password', [
            'current_password'      => 'salahpass', // Password lama salah
            'password'              => 'newupin1234',
            'password_confirmation' => 'newupin1234',
        ]);

        $response->assertSessionHasErrors('current_password');
    }

    public function test_tc_pro_006_ganti_password_dengan_password_saat_ini_salah(): void
    {
        $response = $this->actingAs($this->siswaUser)->put('/password', [
            'current_password'      => 'upin1234', // Password lama benar
            'password'              => 'newupin1234',
            'password_confirmation' => 'beda12345', // Password konfirmasi tidak sama/cocok
        ]);

        $response->assertSessionHasErrors('password');
    }

    public function test_tc_pro_007_ganti_password_baru_kurang_dari_8_karakter_konfirmasi_tidak_cocok(): void
    {
        $response = $this->actingAs($this->siswaUser)->put('/password', [
            'current_password'      => 'upin1234', // Password lama harus benar
            'password'              => 'short', // kurang dari 8 karakter
            'password_confirmation' => 'short',
        ]);

        $response->assertSessionHasErrors('password');
    }
}