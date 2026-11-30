<?php

namespace Tests\Feature;

use App\Models\CatatanWaliKelas;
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

class CatatanTest extends TestCase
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

    public function test_tc_cat_001_input_catatan_rapor_kurang_dari_atau_sama_dengan_500_karakter(): void
    {
        // Kirim Request POST dengan format array [ user_id => catatan ]
        $response = $this->actingAs($this->guruUser)->post(route('catatan-wali-kelas.store'), [
            'tahun_ajaran_id' => $this->activeTahunAjaran->id,
            'catatan'         => [
                $this->siswaUser->id => 'Pertahankan prestasi belajar kamu!',
            ],
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('catatan_wali_kelas', [
            'user_id'         => $this->siswaUser->id,
            'tahun_ajaran_id' => $this->activeTahunAjaran->id,
            'guru_id'         => $this->guruUser->id,
            'catatan'         => 'Pertahankan prestasi belajar kamu!',
        ]);
    }

    public function test_tc_cat_002_input_catatan_lebih_dari_500_karakter(): void
    {
        $response = $this->actingAs($this->guruUser)->post(route('catatan-wali-kelas.store'), [
            'tahun_ajaran_id' => $this->activeTahunAjaran->id,
            'catatan'         => [
                $this->siswaUser->id => 'Ananda menunjukkan perkembangan belajar yang sangat positif sepanjang semester ini di berbagai mata pelajaran. Sikap sopan santun, kedisiplinan dalam mengumpulkan tugas tepat waktu, serta semangat kerja sama saat berdiskusi kelompok patut diapresiasi dengan sangat baik. Namun, ketelitian dalam mengerjakan soal cerita matematika dan konsentrasi saat membaca pemahaman teks panjang masih perlu terus dilatih secara rutin di rumah agar hasil evaluasi akademik pada semester berikutnya dapat meningkat jauh lebih optimal lagi.',
            ],
        ]);

        $response->assertSessionHasErrors("catatan.{$this->siswaUser->id}");
    }
}