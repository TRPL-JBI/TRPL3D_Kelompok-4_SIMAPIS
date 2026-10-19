<?php

namespace Tests\Feature;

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

    public function test_mencetak_rapor_tidak_mengubah_kelas_siswa(): void
    {
        $ta = TahunAjaran::factory()->aktif()->create(['semester' => 'Genap']);
        $siswa = User::factory()->create(['role' => 'siswa', 'kelas' => 'I (Satu)']);

        $this->cetak($siswa->id, $ta, 'naik')->assertOk();

        // Kelas hanya berubah lewat endpoint keputusan akhir, bukan saat cetak.
        $this->assertSame('I (Satu)', $siswa->fresh()->kelas);
        $this->assertDatabaseCount('kenaikan_kelas', 0);
    }

    public function test_mencetak_ulang_tidak_pernah_menulis_catatan_keputusan(): void
    {
        $ta = TahunAjaran::factory()->aktif()->create(['semester' => 'Genap']);
        $siswa = User::factory()->create(['role' => 'siswa', 'kelas' => 'I (Satu)']);

        $this->cetak($siswa->id, $ta, 'naik')->assertOk();
        $this->cetak($siswa->id, $ta, 'naik')->assertOk();
        $this->cetak($siswa->id, $ta, 'tidak')->assertOk();

        $this->assertSame('I (Satu)', $siswa->fresh()->kelas);
        $this->assertDatabaseCount('kenaikan_kelas', 0);
    }

    public function test_semester_ganjil_tidak_mengubah_kelas_siswa(): void
    {
        $ta = TahunAjaran::factory()->aktif()->create(['semester' => 'Ganjil']);
        $siswa = User::factory()->create(['role' => 'siswa', 'kelas' => 'I (Satu)']);

        $this->cetak($siswa->id, $ta, 'naik')->assertOk();

        $this->assertSame('I (Satu)', $siswa->fresh()->kelas);
        $this->assertDatabaseCount('kenaikan_kelas', 0);
    }

    public function test_keputusan_tidak_valid_ditolak(): void
    {
        $ta = TahunAjaran::factory()->aktif()->create(['semester' => 'Genap']);
        $siswa = User::factory()->create(['role' => 'siswa', 'kelas' => 'I (Satu)']);

        $this->cetak($siswa->id, $ta, 'ngawur')->assertSessionHasErrors('keputusan');

        $this->assertSame('I (Satu)', $siswa->fresh()->kelas);
    }

    public function test_rapor_tidak_dicetak_untuk_akun_bukan_siswa(): void
    {
        $ta = TahunAjaran::factory()->aktif()->create(['semester' => 'Genap']);
        $guru = User::factory()->create(['role' => 'guru', 'kelas' => 'I (Satu)']);

        $this->cetak($guru->id, $ta, 'naik')->assertNotFound();

        $this->assertSame('I (Satu)', $guru->fresh()->kelas);
    }
}
