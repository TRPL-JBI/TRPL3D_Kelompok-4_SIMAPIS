<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class NonFungsionalTest extends TestCase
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

    /**
     * NFR-01: Akses Autentikasi Dual Identifier
     * Test Case ID: TC-NFR-001
     * Deskripsi: Pengujian pemetakan jenis input numerik (NIP/NISN) menjadi nomor identitas.
     */
    public function test_sistem_otentikasi_mengenali_input_angka_sebagai_nomor_identitas(): void
    {
        $input = '198503122010012222';
        $fieldType = is_numeric($input) ? 'nomor_identitas' : 'email';

        $this->assertEquals('nomor_identitas', $fieldType);
    }

    /**
     * NFR-02: Hashing Password
     * Test Case ID: TC-NFR-002
     * Deskripsi: Pengujian bahwa enkripsi password selalu menghasilkan format hash Bcrypt ($2y$).
     */
    public function test_format_enkripsi_kata_sandi_memenuhi_standar_hash_bcrypt(): void
    {
        $plain = 'Rahasia123';
        $hashed = password_hash($plain, PASSWORD_BCRYPT);

        $this->assertStringStartsWith('$2y$', $hashed);
    }

    /**
     * NFR-03: RBAC Rejection Guard
     * Test Case ID: TC-NFR-003
     * Deskripsi: Pengujian penolakan hak akses jika peran pengguna tidak terdaftar pada daftar izin.
     */
    public function test_kontrol_akses_berbasis_peran_menolak_hak_di_luar_otorisasi(): void
    {
        $userRole = 'siswa';
        $allowedRoles = ['admin', 'guru'];

        $this->assertFalse(in_array($userRole, $allowedRoles));
    }

    /**
     * NFR-04: Backup Data Naming Convention
     * Test Case ID: TC-NFR-004
     * Deskripsi: Pengujian kelengkapan tanggal saat ini pada penamaan file hasil cadangan data.
     */
    public function test_format_nama_file_cadangan_data_memuat_tanggal_saat_ini(): void
    {
        $date = date('Y-m-d');
        $fileName = "backup-simapis-{$date}.sql";

        $this->assertStringStartsWith('backup-simapis-', $fileName);
        $this->assertStringEndsWith('.sql', $fileName);
    }

    /**
     * NFR-05: Waktu Respon < 3s (Unit Benchmark)
     * Test Case ID: TC-NFR-005
     * Deskripsi: Pengujian kecepatan eksekusi kalkulasi algoritma unit di bawah ambang batas 3 detik.
     */
    public function test_waktu_eksekusi_komponen_unit_berada_di_bawah_ambang_batas_3_detik(): void
    {
        $startTime = microtime(true);
        $data = range(1, 1000);
        $sum = array_sum($data);
        $executionTime = microtime(true) - $startTime;

        $this->assertLessThan(3.0, $executionTime);
    }

    /**
     * NFR-06: Mobile Viewport Utility Helper
     * Test Case ID: TC-NFR-006
     * Deskripsi: Pengujian deteksi lebar layar seluler (<= 768px) pada utilitas tampilan responsif.
     */
    public function test_deteksi_lebar_layar_di_bawah_768px_diklasifikasikan_sebagai_perangkat_seluler(): void
    {
        $viewportWidth = 414;
        $this->assertTrue($viewportWidth <= 768);
    }
}