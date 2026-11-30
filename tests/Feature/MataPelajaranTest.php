<?php

namespace Tests\Feature;

use App\Models\LogAktivitas;
use App\Models\MataPelajaran;
use App\Models\NilaiPengetahuanRapor;
use App\Models\Role;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Models\WaliKelas;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MataPelajaranTest extends TestCase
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

    public function test_tc_mpl_001_admin_menambah_mata_pelajaran_valid_per_kelas(): void
    {
        $response = $this->actingAs($this->adminUser)->post('/mata-pelajaran', [
            'nama_mapel' => 'Matematika',
            'kode'       => 'MT01',
            'kelas'      => 'I (Satu)',
            'is_aktif'   => true,
        ]);

        $response->assertRedirect('/mata-pelajaran');
        $this->assertDatabaseHas('mata_pelajarans', ['kode' => 'MT01']);
    }

    public function test_tc_mpl_002_tambah_mapel_dengan_nama_dan_kelas_duplikat(): void
    {
        MataPelajaran::create([
            'nama_mapel' => 'Matematika',
            'kode'       => 'MT01',
            'kelas'      => 'I (Satu)',
            'is_aktif'   => true,
        ]);

        $response = $this->actingAs($this->adminUser)->post('/mata-pelajaran', [
            'nama_mapel' => 'Matematika',
            'kode'       => 'MT02',
            'kelas'      => 'I (Satu)',
        ]);

        $response->assertSessionHasErrors('nama_mapel');
    }

    public function test_tc_mpl_003_menonaktifkan_mapel(): void
    {
        $mapel = MataPelajaran::create([
            'nama_mapel' => 'Bahasa Daerah',
            'kode'       => 'BD01',
            'kelas'      => 'I (Satu)',
            'is_aktif'   => true,
        ]);

        $response = $this->actingAs($this->adminUser)->put("/mata-pelajaran/{$mapel->id}", [
            'nama_mapel' => 'Bahasa Daerah',
            'kode'       => 'BD01',
            'kelas'      => 'I (Satu)',
            'is_aktif'   => false,
        ]);

        $response->assertRedirect('/mata-pelajaran');
        $this->assertFalse((bool)$mapel->fresh()->is_aktif);
    }
    
    public function test_tc_nil_001_input_nilai_pengetahuan_valid(): void
    {
        $mapel = MataPelajaran::create(['nama_mapel' => 'IPA', 'kode' => 'IPA01', 'kelas' => 'I (Satu)', 'is_aktif' => true]);

        $response = $this->actingAs($this->guruUser)->post('/nilai-pengetahuan', [
            'tahun_ajaran_id' => $this->activeTahunAjaran->id,
            'mapel_id'        => $mapel->id,
            'nilai'           => [
                $this->siswaUser->id => 85.00,
            ],
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('nilai_pengetahuan_rapors', ['nilai' => 85.00]);
    }

    public function test_tc_nil_002_input_nilai_diluar_range_0_100_non_numerik(): void
    {
        $mapel = MataPelajaran::create(['nama_mapel' => 'IPS', 'kode' => 'IPS01', 'kelas' => 'I (Satu)', 'is_aktif' => true]);

        $response = $this->actingAs($this->guruUser)->post('/nilai-pengetahuan', [
            'tahun_ajaran_id' => $this->activeTahunAjaran->id,
            'mapel_id'        => $mapel->id,
            'nilai'           => [
                $this->siswaUser->id => 150.00, // Invalid
            ],
        ]);

        $response->assertSessionHasErrors();
    }

    public function test_tc_nil_003_simpan_nilai_untuk_kelas_yang_bukan_diampu(): void
    {
        $guruLain = User::create([
            'nomor_identitas' => '198501012010011999',
            'nama'            => 'Guru Kelas II',
            'email'           => 'guru22@gmail.com',
            'password'        => Hash::make('guru1234'),
            'role'            => 'guru',
            'kelas'           => 'II (Dua)',
        ]);

        $mapel = MataPelajaran::create(['nama_mapel' => 'IPA', 'kode' => 'IPA01', 'kelas' => 'I (Satu)', 'is_aktif' => true]);

        $response = $this->actingAs($guruLain)->post('/nilai-pengetahuan', [
            'tahun_ajaran_id' => $this->activeTahunAjaran->id,
            'mapel_id'        => $mapel->id,
            'nilai'           => [
                $this->siswaUser->id => 85.00,
            ],
        ]);

        $response->assertStatus(403);
    }
}