<?php

namespace Tests\Feature;

use App\Models\LogAktivitas;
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

class KelolaArsipRaporTest extends TestCase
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

    public function test_tc_rap_001_guru_menambah_arsip_rapor_valid_3_foto(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        // Buat file dummy fisik temporer (3 foto halaman rapor) di folder 'temp'
        $hal1 = 'rapor_hal1_test.jpg';
        $hal2 = 'rapor_hal2_test.jpg';
        $hal3 = 'rapor_hal3_test.jpg';

        Storage::disk('local')->put('temp/' . $hal1, 'dummy image content');
        Storage::disk('local')->put('temp/' . $hal2, 'dummy image content');
        Storage::disk('local')->put('temp/' . $hal3, 'dummy image content');
        Storage::disk('public')->put('temp/' . $hal1, 'dummy image content');
        Storage::disk('public')->put('temp/' . $hal2, 'dummy image content');
        Storage::disk('public')->put('temp/' . $hal3, 'dummy image content');

        // Jalankan HTTP POST Request
        $response = $this->actingAs($this->guruUser)->post('/rapor', [
            'user_id'      => $this->siswaUser->id,
            'kelas'        => 'I (Satu)',
            'semester'     => 'Ganjil',
            'tahun_ajaran' => '2025/2026',
            'file_satu'    => 'temp/' . $hal1, // String path temporer
            'file_dua'     => 'temp/' . $hal2, // String path temporer
            'file_tiga'    => 'temp/' . $hal3, // String path temporer
        ]);

        $response->assertRedirect(route('rapor.index'));

        // Memastikan data tersimpan di database
        $this->assertDatabaseHas('rapors', [
            'user_id' => $this->siswaUser->id,
        ]);
    }

    public function test_tc_rap_002_guru_mengubah_arsip_rapor(): void
    {
        $rapor = Rapor::create([
            'user_id'         => $this->siswaUser->id,
            'kelas'           => 'I (Satu)',
            'semester'        => 'Ganjil',
            'tahun_ajaran'    => '2025/2026',
            'rata_rata_nilai' => 80.00,
            'rapor_path'      => 'rapor/rapor1.pdf',
        ]);

        $response = $this->actingAs($this->guruUser)->put("/rapor/{$rapor->id}", [
            'user_id'         => $this->siswaUser->id,
            'kelas'           => 'I (Satu)',
            'semester'        => 'Ganjil',
            'tahun_ajaran'    => '2025/2026',
            'rata_rata_nilai' => 90.00,
        ]);

        $response->assertRedirect('/rapor');
        $this->assertDatabaseHas('rapors', ['rata_rata_nilai' => 90.00]);
    }

    public function test_tc_rap_003_guru_hapus_arsip_rapor(): void
    {
        $rapor = Rapor::create([
            'user_id'         => $this->siswaUser->id,
            'kelas'           => 'I (Satu)',
            'semester'        => 'Ganjil',
            'tahun_ajaran'    => '2025/2026',
            'rata_rata_nilai' => 75.00,
            'rapor_path'      => 'rapor/hapus.pdf',
        ]);

        $response = $this->actingAs($this->guruUser)->delete("/rapor/{$rapor->id}");

        $response->assertRedirect('/rapor');
        $this->assertDatabaseMissing('rapors', ['id' => $rapor->id]);
    }
}