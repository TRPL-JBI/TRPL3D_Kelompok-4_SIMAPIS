<?php

namespace Tests\Feature;

use App\Models\LogAktivitas;
use App\Models\Prestasi;
use App\Models\Role;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KelolaArsipPrestasiTest extends TestCase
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

    public function test_tc_pst_001_admin_menambah_prestasi_valid_beserta_file(): void
    {
        // Inisialisasi storage fake untuk 'local' dan 'public'
        Storage::fake('local');
        Storage::fake('public');

        // Buat file dummy fisik di folder 'temp' agar tidak memicu 404 pada pindahkanFileTemp()
        $tempFilename = 'sertifikat_test.pdf';
        Storage::disk('local')->put('temp/' . $tempFilename, 'dummy content');
        Storage::disk('public')->put('temp/' . $tempFilename, 'dummy content');

        // Jalankan request POST - simulasi admin melakukan tambah arsip
        $response = $this->actingAs($this->adminUser)->post('/prestasi', [
            'user_id'           => $this->siswaUser->id,
            'nama_prestasi'     => 'Juara 1 Lomba Mewarnai',
            'tingkat'           => 'Kabupaten',
            'kategori'          => 'Non-Akademik',
            'tanggal_diperoleh' => '2026-01-15',
            'tahun_ajaran'      => '2025/2026',
            'file_prestasi'     => 'temp/' . $tempFilename,
        ]);

        // Memastikan respon sistem meredirect ke route index prestasi
        $response->assertRedirect(route('prestasi.index'));

        // Memastikan data berhasil masuk ke database
        $this->assertDatabaseHas('prestasis', [
            'user_id'       => $this->siswaUser->id,
            'nama_prestasi' => 'Juara 1 Lomba Mewarnai',
        ]);
    }

    public function test_tc_pst_002_admin_mengubah_data_prestasi(): void
    {
        $prestasi = Prestasi::create([
            'user_id'          => $this->siswaUser->id,
            'nama_prestasi'    => 'Juara 3 Catur',
            'tingkat'          => 'Kecamatan',
            'kategori'         => 'Non-Akademik',
            'tanggal_diperoleh'=> '2026-01-10',
            'tahun_ajaran'     => '2025/2026',
            'file_path'        => 'prestasi/catur.pdf',
        ]);

        $response = $this->actingAs($this->adminUser)->put("/prestasi/{$prestasi->id}", [
            'user_id'          => $this->siswaUser->id,
            'nama_prestasi'    => 'Juara 1 Catur',
            'tingkat'          => 'Kabupaten',
            'kategori'         => 'Non-Akademik',
            'tanggal_diperoleh'=> '2026-01-10',
            'tahun_ajaran'     => '2025/2026',
        ]);

        $response->assertRedirect('/prestasi');
        $this->assertDatabaseHas('prestasis', ['nama_prestasi' => 'Juara 1 Catur']);
    }

    public function test_tc_pst_003_upload_file_prestasi_melebihi_ukuran_tipe_tidak_sesuai(): void
    {
        $file = UploadedFile::fake()->create('besar.pdf', 3000, 'application/pdf');

        $response = $this->actingAs($this->adminUser)->post('/prestasi', [
            'user_id'          => $this->siswaUser->id,
            'nama_prestasi'    => 'Prestasi Oversize',
            'tingkat'          => 'Kabupaten',
            'kategori'         => 'Akademik',
            'tanggal_diperoleh'=> '2026-05-10',
            'tahun_ajaran'     => '2025/2026',
            'file_prestasi'    => $file,
        ]);

        $response->assertSessionHasErrors('file_prestasi');
    }

    public function test_tc_pst_004_admin_hapus_prestasi(): void
    {
        $prestasi = Prestasi::create([
            'user_id'          => $this->siswaUser->id,
            'nama_prestasi'    => 'Prestasi Hapus',
            'tingkat'          => 'Kecamatan',
            'kategori'         => 'Akademik',
            'tanggal_diperoleh'=> '2026-01-10',
            'tahun_ajaran'     => '2025/2026',
            'file_path'        => 'prestasi/hapus.pdf',
        ]);

        $response = $this->actingAs($this->adminUser)->delete("/prestasi/{$prestasi->id}");

        $response->assertRedirect('/prestasi');
        $this->assertDatabaseMissing('prestasis', ['id' => $prestasi->id]);
    }
}