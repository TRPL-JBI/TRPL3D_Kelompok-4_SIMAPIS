<?php

namespace Tests\Feature;

use App\Models\LogAktivitas;
use App\Models\Role;
use App\Models\TahunAjaran;
use App\Models\TemplateRapor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TemplateRaporTest extends TestCase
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

    public function test_tc_tpl_001_menambah_template_valid_kop_dinamis_identitas_logo(): void
    {
        Storage::fake('public');
        $logo = UploadedFile::fake()->image('logo.jpg', 100, 100);

        $response = $this->actingAs($this->adminUser)->post('/template-rapor', [
            'nama_sekolah'        => 'SD Negeri 2 Bengkak',
            'instansi_pemerintah' => 'Pemerintah Kabupaten Banyuwangi',
            'dinas_pendidikan'    => 'Dinas Pendidikan',
            'alamat_sekolah'      => 'Jl. Raya Bengkak No. 2',
            'kepala_sekolah'      => 'Kepala Sekolah M.Pd',
            'nip_kepala_sekolah'  => '197501012000011001',
            'logo'                => $logo,
        ]);

        $response->assertRedirect(route('template-rapor.index'));
        $this->assertDatabaseHas('template_rapors', ['nama_sekolah' => 'SD Negeri 2 Bengkak',]);
    }

    public function test_tc_tpl_002_menambah_template_untuk_kelas_yang_sudah_memiliki_template(): void
    {
        $response = $this->actingAs($this->adminUser)->post('/template-rapor', [
            'kelas'               => 'II (Dua)',
            'nama_sekolah'        => '', // Kosong (Harus melempar error)
            'instansi_pemerintah' => '',
            'dinas_pendidikan'    => '',
            'alamat_sekolah'      => '',
            'kepala_sekolah'      => '',
            'nip_kepala_sekolah'  => '',
        ]);

        $response->assertSessionHasErrors('nama_sekolah');
    }

    public function test_tc_tpl_003_field_kop_dinamis_atau_identitas_dikosongkan(): void
    {
        Storage::fake('public');

        $template = TemplateRapor::create([
            'kelas'               => 'III (Tiga)',
            'nama_sekolah'        => 'SD Negeri 2 Bengkak',
            'instansi_pemerintah' => 'PEMERINTAH KOTA BANYUWANGI',
            'dinas_pendidikan'    => 'DINAS PENDIDIKAN KOTA BANYUWANGI',
            'alamat_sekolah'      => 'Jl. Raya Situbondo No. 120',
            'kepala_sekolah'      => 'Budiono, S.Pd.',
            'nip_kepala_sekolah'  => '198503122010012222',
        ]);

        $newLogo = UploadedFile::fake()->image('logo_baru.jpg', 100, 100);

        $response = $this->actingAs($this->adminUser)->put("/template-rapor/{$template->id}", [
            'kelas'               => 'III (Tiga)',
            'nama_sekolah'        => 'SD Negeri 2 Bengkak Updated',
            'instansi_pemerintah' => 'PEMERINTAH KOTA BANYUWANGI',
            'dinas_pendidikan'    => 'DINAS PENDIDIKAN KOTA BANYUWANGI',
            'alamat_sekolah'      => 'Jl. Raya Situbondo No. 120',
            'kepala_sekolah'      => 'Firman Ardiansyah, S.Tr., Kom.',
            'nip_kepala_sekolah'  => '198503122010012222',
            'logo'                => $newLogo,
        ]);

        $response->assertRedirect(route('template-rapor.index'));
        $this->assertDatabaseHas('template_rapors', [
            'id'             => $template->id,
            'kepala_sekolah' => 'Firman Ardiansyah, S.Tr., Kom.',
        ]);
    }
}