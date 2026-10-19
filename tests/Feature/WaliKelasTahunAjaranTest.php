<?php

namespace Tests\Feature;

use App\Models\MataPelajaran;
use App\Models\Role;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Models\WaliKelas;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Penugasan wali kelas hanya berlaku pada tahun ajaran yang sedang aktif.
 * Kalau tahun ajaran berganti, guru harus ditugaskan ulang agar kelasnya
 * bisa diakses lagi.
 */
class WaliKelasTahunAjaranTest extends TestCase
{
    use RefreshDatabase;

    private const KELAS_LAMA = 'I (Satu)';

    private const KELAS_BARU = 'II (Dua)';

    private User $guru;

    private TahunAjaran $tahunLalu;

    private TahunAjaran $tahunSekarang;

    protected function setUp(): void
    {
        parent::setUp();

        foreach (['admin' => 'Administrator', 'guru' => 'Guru', 'siswa' => 'Siswa'] as $kode => $label) {
            Role::firstOrCreate(['kode' => $kode], ['label' => $label]);
        }

        $this->guru = User::factory()->create(['role' => 'guru', 'kelas' => null]);
        $this->guru->assignRoles(['guru']);

        // Tahun lalu sudah tidak aktif.
        $this->tahunLalu = TahunAjaran::factory()->create(['semester' => 'Genap']);
        WaliKelas::create([
            'tahun_ajaran_id' => $this->tahunLalu->id,
            'kelas' => self::KELAS_LAMA,
            'guru_id' => $this->guru->id,
        ]);

        // Tahun sekarang aktif, guru belum ditugaskan di sini.
        $this->tahunSekarang = TahunAjaran::factory()->aktif()->create(['semester' => 'Ganjil']);

        $this->buatSiswa(self::KELAS_LAMA);
    }

    private function buatSiswa(string $kelas): User
    {
        $siswa = User::factory()->create(['role' => 'siswa', 'kelas' => $kelas]);
        $siswa->assignRoles(['siswa']);

        return $siswa;
    }

    private function tautan(string $kelas, TahunAjaran $tahun): string
    {
        return '/akademik?tahun_ajaran_id='.$tahun->id.'&kelas='.urlencode($kelas);
    }

    public function test_kelas_dari_tahun_ajaran_lampau_tidak_lagi_muncul(): void
    {
        $response = $this->actingAs($this->guru)->get('/akademik');

        $response->assertOk();
        $response->assertDontSee(self::KELAS_LAMA);
        $response->assertDontSee($this->tahunLalu->tahun_awal.'/'.$this->tahunLalu->tahun_akhir);
    }

    public function test_halaman_tidak_bisa_dibuka_untuk_tahun_ajaran_tidak_aktif(): void
    {
        $this->actingAs($this->guru)
            ->get($this->tautan(self::KELAS_LAMA, $this->tahunLalu))
            ->assertForbidden();
    }

    public function test_halaman_tidak_bisa_dibuka_untuk_kelas_lama_walau_tahun_aktif(): void
    {
        $this->actingAs($this->guru)
            ->get($this->tautan(self::KELAS_LAMA, $this->tahunSekarang))
            ->assertForbidden();
    }

    public function test_kelas_muncul_lagi_setelah_guru_ditugaskan_ulang(): void
    {
        WaliKelas::create([
            'tahun_ajaran_id' => $this->tahunSekarang->id,
            'kelas' => self::KELAS_LAMA,
            'guru_id' => $this->guru->id,
        ]);

        $response = $this->actingAs($this->guru)->get('/akademik');

        $response->assertOk();
        $response->assertSee(self::KELAS_LAMA);
    }

    public function test_tahun_ajaran_aktif_terpilih_secara_otomatis(): void
    {
        $response = $this->actingAs($this->guru)->get('/akademik');

        $response->assertOk();
        $response->assertSee('value="'.$this->tahunSekarang->id.'" selected', false);
    }

    public function test_input_nilai_ditolak_untuk_tahun_ajaran_tidak_aktif(): void
    {
        $siswa = $this->buatSiswa(self::KELAS_LAMA);
        $mapel = MataPelajaran::create([
            'nama_mapel' => 'Matematika',
            'kelas' => self::KELAS_LAMA,
            'is_aktif' => true,
        ]);

        $this->actingAs($this->guru)
            ->post('/nilai-pengetahuan', [
                'tahun_ajaran_id' => $this->tahunLalu->id,
                'mapel_id' => $mapel->id,
                'nilai' => [$siswa->id => 90],
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('nilai_pengetahuan_rapors', ['user_id' => $siswa->id]);
    }

    public function test_input_nilai_ditolak_untuk_kelas_lama_pada_tahun_aktif(): void
    {
        WaliKelas::create([
            'tahun_ajaran_id' => $this->tahunSekarang->id,
            'kelas' => self::KELAS_BARU,
            'guru_id' => $this->guru->id,
        ]);

        $siswa = $this->buatSiswa(self::KELAS_LAMA);
        $mapel = MataPelajaran::create([
            'nama_mapel' => 'Matematika',
            'kelas' => self::KELAS_LAMA,
            'is_aktif' => true,
        ]);

        $this->actingAs($this->guru)
            ->post('/nilai-pengetahuan', [
                'tahun_ajaran_id' => $this->tahunSekarang->id,
                'mapel_id' => $mapel->id,
                'nilai' => [$siswa->id => 90],
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('nilai_pengetahuan_rapors', ['user_id' => $siswa->id]);
    }

    public function test_tidak_ada_tahun_ajaran_aktif_menampilkan_peringatan(): void
    {
        $this->tahunSekarang->update(['is_active' => false]);

        $response = $this->actingAs($this->guru)->get('/akademik');

        $response->assertOk();
        $response->assertSee('Belum ada tahun ajaran aktif');
    }

    public function test_admin_tetap_bisa_mencetak_semua_kelas_tahun_aktif(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $admin->assignRoles(['admin']);

        $this->actingAs($admin)
            ->get('/cetak-rapor?tahun_ajaran_id='.$this->tahunSekarang->id.'&kelas='.urlencode(self::KELAS_LAMA))
            ->assertOk();
    }

    public function test_admin_tidak_bisa_mencetak_tahun_ajaran_tidak_aktif(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $admin->assignRoles(['admin']);

        $this->actingAs($admin)
            ->get('/cetak-rapor?tahun_ajaran_id='.$this->tahunLalu->id.'&kelas='.urlencode(self::KELAS_LAMA))
            ->assertForbidden();
    }
}
