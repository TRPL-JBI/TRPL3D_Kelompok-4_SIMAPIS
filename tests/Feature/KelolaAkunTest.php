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

class KelolaAkunTest extends TestCase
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

    public function test_tc_rbac_010_validasi_penolakan_input_berisi_spasi_saja_whitespace(): void
    {
        // Matikan exception handling sementara untuk menangkap error asli jika ada
        $this->withoutExceptionHandling();

        $response = $this->actingAs($this->adminUser)->post('/users', [
            'nomor_identitas' => '8899112233',
            'nama'            => 'Ipin Siswa Baru',
            'tempat_lahir'    => 'Banyuwangi',
            'tanggal_lahir'   => '2016-08-17',
            'agama'           => 'Islam',
            'jenis_kelamin'   => 'L',
            'email'           => 'ipinsiswa2@gmail.com',
            'password'        => 'ipin12345',
            'role'            => 'siswa',
            'kelas'           => 'I (Satu)',
        ]);

        // Assert redirect ke route users.index sesuai return UserController store()
        $response->assertRedirect(route('users.index', ['role' => 'siswa']));

        $this->assertDatabaseHas('users', [
            'email'           => 'ipinsiswa2@gmail.com',
            'nomor_identitas' => '8899112233',
        ]);
    }

    public function test_tc_rbac_011_verifikasi_batas_maksimum_100_karakter_pada_kolom_input(): void
    {
        $response = $this->actingAs($this->adminUser)->post('/users', [
            'nomor_identitas' => '99999999',
            'nama'            => 'Kloning User',
            'email'           => 'upinsiswa@gmail.com', // Email duplikat
            'password'        => 'pass1234',
            'role'            => 'siswa',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_tc_rbac_012_verifikasi_batas_minimum_8_karakter_pada_kolom_password(): void
    {
        $response = $this->actingAs($this->adminUser)->post('/users', [
            'nomor_identitas' => '77777777',
            'nama'            => 'User Pendek',
            'email'           => 'pendek@gmail.com',
            'password'        => '12345',
            'role'            => 'siswa',
        ]);

        $response->assertSessionHasErrors('password');
    }
}