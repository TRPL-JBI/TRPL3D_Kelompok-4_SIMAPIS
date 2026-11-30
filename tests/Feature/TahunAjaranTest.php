<?php

namespace Tests\Feature;

use App\Models\LogAktivitas;
use App\Models\Role;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TahunAjaranTest extends TestCase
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
    }

    public function test_tc_ta_001_admin_menambah_tahun_ajaran_baru_tanpa_mengaktifkan(): void
    {
        $response = $this->actingAs($this->adminUser)->post('/tahun-ajaran', [
            'tahun_awal'  => '2027',
            'tahun_akhir' => '2028',
            'semester'    => 'Ganjil',
            'is_active'   => false,
        ]);

        $response->assertRedirect('/tahun-ajaran');
        $this->assertDatabaseHas('tahun_ajarans', ['tahun_awal' => '2027', 'tahun_akhir' => '2028']);
    }

    public function test_tc_ta_002_tambah_tahun_ajaran_dengan_tahun_awal_tahun_akhir_duplikat(): void
    {
        $response = $this->actingAs($this->adminUser)->post('/tahun-ajaran', [
            'tahun_awal'  => '2025',
            'tahun_akhir' => '2026',
            'semester'    => 'Ganjil',
        ]);

        $response->assertSessionHasErrors('tahun_awal');
    }

    public function test_tc_ta_003_tambah_tahun_ajaran_dengan_format_tidak_valid(): void
    {
        $response = $this->actingAs($this->adminUser)->post('/tahun-ajaran', [
            'tahun_awal'  => '202',
            'tahun_akhir' => '20288',
            'semester'    => 'Ganjil',
        ]);

        $response->assertSessionHasErrors(['tahun_awal', 'tahun_akhir']);
    }

    public function test_tc_ta_004_mengaktifkan_tahun_ajaran_otomatis_menonaktifkan_tahun_ajaran_lain(): void
    {
        $taBaru = TahunAjaran::create([
            'tahun_awal'  => '2026',
            'tahun_akhir' => '2027',
            'semester'    => 'Ganjil',
            'is_active'   => false,
        ]);

        $response = $this->actingAs($this->adminUser)->put("/tahun-ajaran/{$taBaru->id}", [
            'tahun_awal'  => '2026',
            'tahun_akhir' => '2027',
            'semester'    => 'Ganjil',
            'is_active'   => true,
        ]);

        $response->assertRedirect('/tahun-ajaran');
        $this->assertFalse((bool)$this->activeTahunAjaran->fresh()->is_active);
        $this->assertTrue((bool)$taBaru->fresh()->is_active);
    }

    public function test_tc_ta_007_admin_menghapus_tahun_ajaran_cascade_wali_kelas(): void
    {
        $ta = TahunAjaran::create([
            'tahun_awal'  => '2029',
            'tahun_akhir' => '2030',
            'semester'    => 'Ganjil',
            'is_active'   => false,
        ]);

        $this->actingAs($this->adminUser)->delete("/tahun-ajaran/{$ta->id}")->assertRedirect('/tahun-ajaran');
        $this->assertDatabaseMissing('tahun_ajarans', ['id' => $ta->id]);
    }
}