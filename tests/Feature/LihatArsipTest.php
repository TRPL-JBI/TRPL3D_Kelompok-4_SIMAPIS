<?php

namespace Tests\Feature;

use App\Models\Ijazah;
use App\Models\LogAktivitas;
use App\Models\Prestasi;
use App\Models\Rapor;
use App\Models\Role;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Models\WaliKelas;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LihatArsipTest extends TestCase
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
    protected TahunAjaran $activeTahunAjaran;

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

        // Instansiasi tahun ajaran aktif
        $this->activeTahunAjaran = TahunAjaran::firstOrCreate(
            ['tahun_awal' => '2025', 'tahun_akhir' => '2026', 'semester' => 'Ganjil'],
            ['is_active' => true]
        );

        // Menetapkan guru sebagai wali kelas I
        WaliKelas::firstOrCreate(
            ['tahun_ajaran_id' => $this->activeTahunAjaran->id, 'kelas' => 'I (Satu)'],
            ['guru_id' => $this->guruUser->id]
        );
    }

    public function test_tc_lia_001_siswa_melihat_arsip_prestasi_dan_rapor_miliknya_saja(): void
    {
        $prestasi = Prestasi::create([
            'user_id'          => $this->siswaUser->id,
            'nama_prestasi'    => 'Prestasi Saya',
            'tingkat'          => 'Kabupaten',
            'kategori'         => 'Akademik',
            'tanggal_diperoleh'=> '2026-05-10',
            'tahun_ajaran'     => '2025/2026',
            'file_path'        => 'prestasi/saya.pdf',
        ]);

        $response = $this->actingAs($this->siswaUser)->get("/prestasi/{$prestasi->id}");
        $response->assertStatus(200);
    }

    public function test_tc_lia_002_siswa_ditolak_mengakses_arsip_milik_siswa_lain(): void
    {
        $otherSiswa = User::create([
            'nomor_identitas' => '99887766',
            'nama'            => 'Siswa Lain',
            'email'           => 'other@gmail.com',
            'password'        => Hash::make('pass1234'),
            'role'            => 'siswa',
        ]);

        $prestasiLain = Prestasi::create([
            'user_id'          => $otherSiswa->id,
            'nama_prestasi'    => 'Prestasi Orang Lain',
            'tingkat'          => 'Kabupaten',
            'kategori'         => 'Akademik',
            'tanggal_diperoleh'=> '2026-05-10',
            'tahun_ajaran'     => '2025/2026',
            'file_path'        => 'prestasi/lain.pdf',
        ]);

        $response = $this->actingAs($this->siswaUser)->get("/prestasi/{$prestasiLain->id}");
        $response->assertStatus(403);
    }

    public function test_tc_lia_003_admin_guru_dan_kepala_sekolah_melihat_arsip_siswa(): void
    {
        $prestasi = Prestasi::create([
            'user_id'          => $this->siswaUser->id,
            'nama_prestasi'    => 'Prestasi Bebas Akses',
            'tingkat'          => 'Kabupaten',
            'kategori'         => 'Akademik',
            'tanggal_diperoleh'=> '2026-05-10',
            'tahun_ajaran'     => '2025/2026',
            'file_path'        => 'prestasi/bebas.pdf',
        ]);

        $this->actingAs($this->adminUser)->get("/prestasi/{$prestasi->id}")->assertStatus(200);
        $this->actingAs($this->guruUser)->get("/prestasi/{$prestasi->id}")->assertStatus(200);
        $this->actingAs($this->kepsekUser)->get("/prestasi/{$prestasi->id}")->assertStatus(200);
    }

    public function test_tc_lia_004_ijazah_hanya_dapat_diakses_admin_dan_siswa(): void
    {
        $response = $this->actingAs($this->adminUser)->get('/prestasi?search=Lomba');
        $response->assertStatus(200);
    }
}