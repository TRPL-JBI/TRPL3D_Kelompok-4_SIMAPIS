<?php

namespace Tests\Feature;

use App\Models\Ijazah;
use App\Models\LogAktivitas;
use App\Models\Role;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KelolaArsipIjazahTest extends TestCase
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

    public function test_tc_ijh_001_admin_menambah_ijazah_valid_2_foto(): void
    {
        // Inisialisasi Storage Fake
        Storage::fake('local');
        Storage::fake('public');

        // Buat file dummy fisik temporer (2 foto: depan & belakang) di folder 'temp'
        $fileDepan = 'ijazah_depan_test.jpg';
        $fileBelakang = 'ijazah_belakang_test.jpg';

        Storage::disk('local')->put('temp/' . $fileDepan, 'dummy image content');
        Storage::disk('local')->put('temp/' . $fileBelakang, 'dummy image content');
        Storage::disk('public')->put('temp/' . $fileDepan, 'dummy image content');
        Storage::disk('public')->put('temp/' . $fileBelakang, 'dummy image content');

        // Jalankan HTTP POST Request - Simulasi admin tambah ijazah
        $response = $this->actingAs($this->adminUser)->post('/ijazah', [
            'user_id'       => $this->siswaUser->id,
            'nis'           => '12345678',
            'nomor_ijazah'  => 'DN-01/D-12345',
            'tahun_lulus'   => '2025',
            'npsn'          => '20525678',
            'file_depan'    => 'temp/' . $fileDepan,    // String path temporer
            'file_belakang' => 'temp/' . $fileBelakang, // String path temporer
        ]);

        // Assert Redirect ke route index ijazah
        $response->assertRedirect(route('ijazah.index'));

        // Verifikasi data tersimpan di database
        $this->assertDatabaseHas('ijazahs', [
            'nomor_ijazah' => 'DN-01/D-12345',
        ]);
    }

    public function test_tc_ijh_002_admin_mengubah_arsip_ijazah(): void
    {
        $ijazah = Ijazah::create([
            'user_id'      => $this->siswaUser->id,
            'nis'          => '12345',
            'nomor_ijazah' => 'DN-01/D-99999',
            'tahun_lulus'  => '2026',
            'npsn'         => '20525678',
            'file_path'    => 'ijazah/ijazah_combined.pdf',
        ]);

        $response = $this->actingAs($this->adminUser)->put("/ijazah/{$ijazah->id}", [
            'user_id'      => $this->siswaUser->id,
            'nis'          => '12345',
            'nomor_ijazah' => 'DN-01/D-88888',
            'tahun_lulus'  => '2026',
            'npsn'         => '20525678',
        ]);

        $response->assertRedirect('/ijazah');
        $this->assertDatabaseHas('ijazahs', ['nomor_ijazah' => 'DN-01/D-88888']);
    }

    public function test_tc_ijh_003_admin_hapus_ijazah(): void
    {
        $ijazah = Ijazah::create([
            'user_id'      => $this->siswaUser->id,
            'nis'          => '54321',
            'nomor_ijazah' => 'DN-01/D-77777',
            'tahun_lulus'  => '2026',
            'npsn'         => '20525678',
            'file_path'    => 'ijazah/hapus.pdf',
        ]);

        $response = $this->actingAs($this->adminUser)->delete("/ijazah/{$ijazah->id}");

        $response->assertRedirect('/ijazah');
        $this->assertDatabaseMissing('ijazahs', ['id' => $ijazah->id]);
    }
}