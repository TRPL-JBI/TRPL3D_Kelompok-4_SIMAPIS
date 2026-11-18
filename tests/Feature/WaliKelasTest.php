<?php

namespace Tests\Feature;

use App\Models\LogAktivitas;
use App\Models\Role;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Models\WaliKelas;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WaliKelasTest extends TestCase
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

    public function test_tc_ta_005_admin_menetapkan_wali_kelas(): void
    {
        $ta = TahunAjaran::factory()->create([
            'tahun_awal'  => '2027',
            'tahun_akhir' => '2028',
            'semester'    => 'Ganjil',
            'is_active'   => true,
        ]);

        // Mengirimkan payload dengan nama field 'guru_ii_dua'
        $response = $this->actingAs($this->adminUser)->post(route('tahun-ajaran.wali-kelas.update', $ta->id), [
            'guru_ii_dua' => $this->guruUser->id,
        ]);

        $response->assertRedirect(route('tahun-ajaran.index'));

        $this->assertDatabaseHas('wali_kelas', [
            'tahun_ajaran_id' => $ta->id,
            'kelas'           => 'II (Dua)',
            'guru_id'         => $this->guruUser->id,
        ]);
    }

    public function test_tc_ta_006_satu_kelas_hanya_punya_satu_wali_kelas_per_tahun_ajaran(): void
    {
        $ta = TahunAjaran::factory()->create([
            'tahun_awal'  => '2028',
            'tahun_akhir' => '2029',
            'semester'    => 'Ganjil',
            'is_active'   => false,
        ]);

        $guruLain = User::create([
            'nomor_identitas' => '198501012010011009',
            'nama'            => 'Guru Kedua',
            'email'           => 'guru2@gmail.com',
            'password'        => Hash::make('guru1234'),
            'role'            => 'guru',
        ]);

        // Set awal: Kelas I diampu oleh $this->guruUser
        WaliKelas::create([
            'tahun_ajaran_id' => $ta->id,
            'kelas'           => 'I (Satu)',
            'guru_id'         => $this->guruUser->id,
        ]);

        // Admin mengganti wali kelas untuk Kelas I dengan guruLain
        $response = $this->actingAs($this->adminUser)->post(route('tahun-ajaran.wali-kelas.update', $ta->id), [
            'guru_i_satu' => $guruLain->id,
        ]);

        $response->assertRedirect(route('tahun-ajaran.index'));

        // Verifikasi wali kelas lama ditimpa oleh guruLain tanpa duplikasi
        $this->assertDatabaseHas('wali_kelas', [
            'tahun_ajaran_id' => $ta->id,
            'kelas'           => 'I (Satu)',
            'guru_id'         => $guruLain->id,
        ]);

        $this->assertDatabaseMissing('wali_kelas', [
            'tahun_ajaran_id' => $ta->id,
            'kelas'           => 'I (Satu)',
            'guru_id'         => $this->guruUser->id,
        ]);
    }
}