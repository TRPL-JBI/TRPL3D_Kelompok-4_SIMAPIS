<?php

namespace Tests\Feature;

use App\Models\LogAktivitas;
use App\Models\Ekstrakurikuler;
use App\Models\NilaiEkstrakurikuler;
use App\Models\Role;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Models\WaliKelas;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EkstrakurikulerTest extends TestCase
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

    public function test_tc_eks_001_admin_menambah_ekstrakurikuler_valid(): void
    {
        $response = $this->actingAs($this->adminUser)->post('/ekstrakurikuler', [
            'nama_ekstra' => 'Pramuka',
            'keterangan'  => 'Kegiatan Pramuka Penggalang',
        ]);

        $response->assertRedirect('/ekstrakurikuler');
        $this->assertDatabaseHas('ekstrakurikulers', ['nama_ekstra' => 'Pramuka']);
    }

    public function test_tc_eks_002_tambah_ekstrakurikuler_dengan_nama_duplikat(): void
    {
        Ekstrakurikuler::create([
            'nama_ekstra' => 'Pramuka',
            'keterangan'  => 'Ekskul Pramuka',
        ]);

        $response = $this->actingAs($this->adminUser)->post('/ekstrakurikuler', [
            'nama_ekstra' => 'Pramuka',
            'keterangan'  => 'Duplikat',
        ]);

        $response->assertSessionHasErrors('nama_ekstra');
    }

    public function test_tc_eks_003_menghapus_ekstrakurikuler(): void
    {
        $ekstra = Ekstrakurikuler::create([
            'nama_ekstra' => 'PMR',
            'keterangan'  => 'Palang Merah',
        ]);

        $this->actingAs($this->adminUser)->delete("/ekstrakurikuler/{$ekstra->id}")->assertRedirect('/ekstrakurikuler');
        $this->assertDatabaseMissing('ekstrakurikulers', ['id' => $ekstra->id]);
    }
    
    public function test_tc_nek_001_input_nilai_ekstrakurikuler_valid(): void
    {
        // 1. Buat Tahun Ajaran Aktif & Master Ekstrakurikuler
        $ta = TahunAjaran::factory()->create([
            'is_active' => true,
        ]);

        $ekstra = Ekstrakurikuler::create([
            'nama_ekstra' => 'Pramuka',
        ]);

        // 2. Set kelas siswa secara eksplisit (agar tidak NULL)
        $kelasSiswa = 'I (Satu)';
        $this->siswaUser->update(['kelas' => $kelasSiswa]);

        // 3. Wajib buat penugasan Wali Kelas agar bolehAksesKelas() bernilai TRUE
        WaliKelas::create([
            'tahun_ajaran_id' => $ta->id,
            'kelas'           => $kelasSiswa,
            'guru_id'         => $this->guruUser->id,
        ]);

        // 4. Kirim Request POST
        $response = $this->actingAs($this->guruUser)->post(route('nilai-ekstrakurikuler.store'), [
            'tahun_ajaran_id'    => $ta->id,
            'user_id'            => $this->siswaUser->id,
            'ekstrakurikuler_id' => $ekstra->id,
            'predikat'           => 'Baik',
            'keterangan'         => 'Aktif memimpin regu',
        ]);

        // 5. Verifikasi Redirect & Data Tersimpan di DB
        $response->assertRedirect();

        $this->assertDatabaseHas('nilai_ekstrakurikulers', [
            'user_id'            => $this->siswaUser->id,
            'tahun_ajaran_id'    => $ta->id,
            'ekstrakurikuler_id' => $ekstra->id,
            'predikat'           => 'Baik',
        ]);
    }

    public function test_tc_nek_002_input_ekstrakurikuler_yang_sama_di_tahun_ajaran_yang_sama(): void
    {
        $ekstra = Ekstrakurikuler::create(['nama_ekstra' => 'Pramuka']);

        NilaiEkstrakurikuler::create([
            'user_id'            => $this->siswaUser->id,
            'tahun_ajaran_id'   => $this->activeTahunAjaran->id,
            'ekstrakurikuler_id' => $ekstra->id,
            'predikat'           => 'Baik',
        ]);

        $response = $this->actingAs($this->guruUser)->post('/nilai-ekstrakurikuler', [
            'user_id'            => $this->siswaUser->id,
            'tahun_ajaran_id'   => $this->activeTahunAjaran->id,
            'ekstrakurikuler_id' => $ekstra->id,
            'predikat'           => 'Sangat Baik',
        ]);

        $response->assertSessionHasErrors();
    }

    public function test_tc_nek_003_menghapus_nilai_ekstrakurikuler_siswa(): void
    {
        $ekstra = Ekstrakurikuler::create(['nama_ekstra' => 'Pramuka']);
        $ne = NilaiEkstrakurikuler::create([
            'user_id'            => $this->siswaUser->id,
            'tahun_ajaran_id'   => $this->activeTahunAjaran->id,
            'ekstrakurikuler_id' => $ekstra->id,
            'predikat'           => 'Baik',
        ]);

        $this->actingAs($this->guruUser)->delete("/nilai-ekstrakurikuler/{$ne->id}")->assertRedirect();
        $this->assertDatabaseMissing('nilai_ekstrakurikulers', ['id' => $ne->id]);
    }
}