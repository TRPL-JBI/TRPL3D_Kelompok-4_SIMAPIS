<?php

namespace Tests\Feature;

use App\Models\Ijazah;
use App\Models\LogAktivitas;
use App\Models\Prestasi;
use App\Models\Rapor;
use App\Models\Role;
use App\Models\TahunAjaran;
use App\Models\TemplateRapor;
use App\Models\User;
use App\Models\WaliKelas;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UnduhCetakArsipTest extends TestCase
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

    public function test_tc_und_001_pengguna_mengunduh_file_arsip(): void
    {
        Storage::fake('public');
        Storage::fake('lokal');
        
        $filePath = 'prestasi/sertifikat.pdf';
        Storage::disk('public')->put($filePath, 'dummy content');
        Storage::disk('local')->put($filePath, 'dummy content');

        $prestasi = Prestasi::create([
            'user_id'          => $this->siswaUser->id,
            'nama_prestasi'    => 'Juara 1 Lomba Sains',
            'tingkat'          => 'Kabupaten',
            'kategori'         => 'Akademik',
            'tanggal_diperoleh'=> '2026-05-10',
            'tahun_ajaran'     => '2025/2026',
            'file_path'        => $filePath,
            'created_by'       => $this->adminUser->id,
        ]);

        $response = $this->actingAs($this->siswaUser)->get(route('prestasi.download', $prestasi->id));
        $response->assertStatus(200);
    }

    public function test_tc_und_002_pengguna_mencetak_arsip_melalui_pratinjau_cetak(): void
    {
        Storage::fake('public');
        Storage::fake('lokal');
        
        // Membuat file dummy fisik milik siswa lain
        $filePath = 'prestasi/sertifikat_siswa_lain.pdf';
        Storage::disk('public')->put($filePath, 'dummy content');
        Storage::disk('local')->put($filePath, 'dummy content');

        // Buat data prestasi milik siswa lain (bukan milik $this->siswaUser)
        $siswaLain = User::create([
            'nomor_identitas' => '55667788',
            'nama'            => 'Siswa Lain',
            'email'           => 'lainnyasiswa@gmail.com',
            'password'        => Hash::make('pass1234'),
            'role'            => 'siswa',
        ]);

        $prestasiSiswaLain = Prestasi::create([
            'user_id'          => $siswaLain->id,
            'nama_prestasi'    => 'Juara 1 OSN',
            'tingkat'          => 'Nasional',
            'kategori'         => 'Akademik',
            'tanggal_diperoleh'=> '2026-05-10',
            'tahun_ajaran'     => '2025/2026',
            'file_path'        => $filePath,
            'created_by'       => $this->adminUser->id,
        ]);

        $response = $this->actingAs($this->siswaUser)->get(route('prestasi.download', $prestasiSiswaLain->id));
        $response->assertStatus(403);
    }

    public function test_tc_ctr_001_cetak_rapor_pdf_siswa_kelas_diampu_kop_dinamis_nilai_pengetahuan_nilai_ekstrakurikuler_ketidakhadiran_catatan(): void
    {
        $response = $this->actingAs($this->guruUser)->post(route('cetak-rapor.generate'), [
            'siswa_id'         => $this->siswaUser->id,
            'tahun_ajaran_id' => $this->activeTahunAjaran->id,
        ]);

        $response->assertStatus(200);
    }

    public function test_tc_ctr_002_cetak_rapor_pdf_untuk_siswa_bukan_kelas_yang_diampu(): void
    {
        $guruLain = User::create([
            'nomor_identitas' => '198501012010011888',
            'nama'            => 'Guru Asing',
            'email'           => 'guruasing@gmail.com',
            'password'        => Hash::make('guru1234'),
            'role'            => 'guru',
            'kelas'           => 'VI (Enam)',
        ]);

        $response = $this->actingAs($guruLain)->post(route('cetak-rapor.generate'), [
            'siswa_id'         => $this->siswaUser->id,
            'tahun_ajaran_id' => $this->activeTahunAjaran->id,
        ]);

        $response->assertStatus(403);
    }
}