<?php

namespace Tests\Feature;

use App\Models\KenaikanKelas;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CetakRaporKeputusanTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private array $pdfAwal;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->pdfAwal = glob(storage_path('app/public/rapors-cetak/*.pdf'));
    }

    protected function tearDown(): void
    {
        foreach (array_diff(glob(storage_path('app/public/rapors-cetak/*.pdf')), $this->pdfAwal) as $file) {
            @unlink($file);
        }

        parent::tearDown();
    }

    private function cetak(int $siswaId, TahunAjaran $tahunAjaran, string $keputusan)
    {
        return $this->actingAs($this->admin)->post('/cetak-rapor/siswa', [
            'siswa_id' => $siswaId,
            'tahun_ajaran_id' => $tahunAjaran->id,
            'keputusan' => $keputusan,
        ]);
    }

    public function test_tinggal_kelas_tidak_mengubah_kelas_siswa(): void
    {
        $ta = TahunAjaran::factory()->create(['semester' => 'Genap']);
        $siswa = User::factory()->create(['role' => 'siswa', 'kelas' => 'I (Satu)']);

        $this->cetak($siswa->id, $ta, 'tidak')->assertOk();

        $this->assertSame('I (Satu)', $siswa->fresh()->kelas);
        $this->assertDatabaseCount('kenaikan_kelas', 0);
    }

    public function test_naik_kelas_raises_kelas_siswa_hanya_satu_kali(): void
    {
        $ta = TahunAjaran::factory()->create(['semester' => 'Genap']);
        $siswa = User::factory()->create(['role' => 'siswa', 'kelas' => 'I (Satu)']);

        $this->cetak($siswa->id, $ta, 'naik')->assertOk();
        $this->assertSame('II (Dua)', $siswa->fresh()->kelas);

        // cetak ulang tidak boleh menaikkan kelas lagi
        $this->cetak($siswa->id, $ta, 'naik')->assertOk();
        $this->assertSame('II (Dua)', $siswa->fresh()->kelas);
        $this->assertDatabaseCount('kenaikan_kelas', 1);
    }

    public function test_tinggal_kelas_membatalkan_naik_kelas_yang_telah_dicetak(): void
    {
        $ta = TahunAjaran::factory()->create(['semester' => 'Genap']);
        $siswa = User::factory()->create(['role' => 'siswa', 'kelas' => 'I (Satu)']);

        $this->cetak($siswa->id, $ta, 'naik')->assertOk();
        $this->assertSame('II (Dua)', $siswa->fresh()->kelas);

        $this->cetak($siswa->id, $ta, 'tidak')->assertOk();

        $this->assertSame('I (Satu)', $siswa->fresh()->kelas);
        $this->assertDatabaseCount('kenaikan_kelas', 0);
    }

    public function test_semester_ganjil_tidak_mengubah_kelas_siswa(): void
    {
        $ta = TahunAjaran::factory()->create(['semester' => 'Ganjil']);
        $siswa = User::factory()->create(['role' => 'siswa', 'kelas' => 'I (Satu)']);

        $this->cetak($siswa->id, $ta, 'naik')->assertOk();

        $this->assertSame('I (Satu)', $siswa->fresh()->kelas);
        $this->assertDatabaseCount('kenaikan_kelas', 0);
    }

    public function test_keputusan_tidak_valid_ditolak(): void
    {
        $ta = TahunAjaran::factory()->create(['semester' => 'Genap']);
        $siswa = User::factory()->create(['role' => 'siswa', 'kelas' => 'I (Satu)']);

        $this->cetak($siswa->id, $ta, 'ngawur')->assertSessionHasErrors('keputusan');

        $this->assertSame('I (Satu)', $siswa->fresh()->kelas);
    }

    public function test_catatan_kenaikan_kelas_menyimpan_kelas_asal_dan_tujuan(): void
    {
        $ta = TahunAjaran::factory()->create(['semester' => 'Genap']);
        $siswa = User::factory()->create(['role' => 'siswa', 'kelas' => 'V (Lima)']);

        $this->cetak($siswa->id, $ta, 'naik')->assertOk();

        $this->assertDatabaseHas('kenaikan_kelas', [
            'user_id' => $siswa->id,
            'tahun_ajaran_id' => $ta->id,
            'kelas_asal' => 'V (Lima)',
            'kelas_tujuan' => 'VI (Enam)',
        ]);
    }
}
