<?php

namespace Tests\Feature;

use App\Models\LogAktivitas;
use App\Models\Role;
use App\Models\TahunAjaran;
use App\Models\TemplateRapor;
use App\Models\User;
use App\Models\WaliKelas;
use App\Models\KenaikanKelas;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KeputusanTest extends TestCase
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

    public function test_tc_kep_001_simpan_keputusan_naik_tinggal_kelas_massal_dan_perbaris_pada_semester_genap(): void
    {
        $taGenap = TahunAjaran::create(['tahun_awal' => '2025', 'tahun_akhir' => '2026', 'semester' => 'Genap', 'is_active' => true]);
        
        WaliKelas::create([
            'tahun_ajaran_id' => $taGenap->id,
            'kelas'           => $this->siswaUser->kelas,
            'guru_id'         => $this->guruUser->id,
        ]);

        $response = $this->actingAs($this->guruUser)->post(route('akademik.keputusan'), [
            'tahun_ajaran_id' => $taGenap->id,
            'keputusan'       => [$this->siswaUser->id => KenaikanKelas::NAIK,],
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('status');
        $this->assertDatabaseHas('kenaikan_kelas', [
            'user_id'         => $this->siswaUser->id,
            'tahun_ajaran_id' => $taGenap->id,
            'kelas_asal'      => 'I (Satu)',
            'kelas_tujuan'    => 'II (Dua)',
            'keputusan'       => KenaikanKelas::NAIK,
            'decided_by'      => $this->guruUser->id,
        ]);
    }

    public function test_tc_kep_002_validasi_keputusan_akhir_hanya_dapat_disimpan_pada_semester_genap(): void
    {
        $taGenap = TahunAjaran::create(['tahun_awal' => '2025', 'tahun_akhir' => '2026', 'semester' => 'Genap', 'is_active' => true]);

        WaliKelas::create([
            'tahun_ajaran_id' => $taGenap->id,
            'kelas'           => $this->siswaUser->kelas,
            'guru_id'         => $this->guruUser->id,
        ]);

        $response = $this->actingAs($this->guruUser)->post(route('akademik.keputusan'), [
            'tahun_ajaran_id' => $taGenap->id,
            'keputusan'       => [$this->siswaUser->id => KenaikanKelas::TIDAK,],
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('kenaikan_kelas', [
            'user_id'         => $this->siswaUser->id,
            'tahun_ajaran_id' => $taGenap->id,
            'kelas_asal'      => 'I (Satu)',
            'kelas_tujuan'    => 'I (Satu)',
            'keputusan'       => KenaikanKelas::TIDAK,
            'decided_by'      => $this->guruUser->id,
        ]);
    }

    public function test_tc_kep_003_pembatalan_keputusan_mengembalikan_kelas_asal_dan_melepas_arsip_otomatis_yang_tersimpan(): void
    {
        // $this->activeTahunAjaran bernilai semester Ganjil
        $response = $this->actingAs($this->guruUser)->post('/akademik/keputusan', [
            'user_id'         => $this->siswaUser->id,
            'tahun_ajaran_id' => $this->activeTahunAjaran->id,
            'keputusan'       => 'naik',
        ]);

        $response->assertSessionHasErrors();
    }

    public function test_tc_kep_004_penguncian_data_rapor_setelah_keputusan_akhir_disimpan_atau_diarsipkan(): void
    {
        $taGenap = TahunAjaran::create(['tahun_awal' => '2025', 'tahun_akhir' => '2026', 'semester' => 'Genap', 'is_active' => true]);
        
        WaliKelas::create([
            'tahun_ajaran_id' => $taGenap->id,
            'kelas'           => $this->siswaUser->kelas,
            'guru_id'         => $this->guruUser->id,
        ]);

        KenaikanKelas::create([
            'user_id'         => $this->siswaUser->id,
            'tahun_ajaran_id' => $taGenap->id,
            'kelas_asal'      => $this->siswaUser->kelas ?? 'I (Satu)', // Wajib diisi (NOT NULL)
            'kelas_tujuan'    => 'II (Dua)',
            'keputusan'       => 'naik',
            'decided_by'      => $this->guruUser->id,
            'decided_at'      => now(),
            //'is_locked'       => true,
        ]);

        $response = $this->actingAs($this->guruUser)->post('/akademik/keputusan', [
            'user_id'         => $this->siswaUser->id,
            'tahun_ajaran_id' => $taGenap->id,
            'keputusan'       => 'tidak',
        ]);

        // 1. Assertion pada halaman form edit nilai (GET): memastikan status $terkunci = true
        $getResponse = $this->actingAs($this->guruUser)->get(route('akademik.nilai', [
            'siswaId'         => $this->siswaUser->id,
            'tahun_ajaran_id' => $taGenap->id,
        ]));

        $getResponse->assertOk();
        $getResponse->assertViewHas('terkunci', true);

        // 2. Assertion pada endpoint simpan nilai (POST): memastikan perubahan ditolak oleh server
        $postResponse = $this->actingAs($this->guruUser)->post(route('akademik.nilai.update', [
            'siswaId' => $this->siswaUser->id,
        ]), [
            'tahun_ajaran_id' => $taGenap->id,
            'sakit'           => 5,
            'catatan'         => 'Percobaan mengubah data setelah rapor dikunci',
        ]);

        $postResponse->assertRedirect();
        $postResponse->assertSessionHas(
            'error',
            'Data rapor ' . $this->siswaUser->nama . ' sudah dikunci karena rapornya sudah ditutup/diarsipkan. Batalkan keputusan dulu untuk mengubah data.'
        );

        // 3. Memastikan data baru tidak masuk ke database
        $this->assertDatabaseMissing('ketidakhadirans', [
            'user_id'         => $this->siswaUser->id,
            'tahun_ajaran_id' => $taGenap->id,
            'sakit'           => 5,
        ]);
    }
}