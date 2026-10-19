<?php

namespace Tests\Feature;

use App\Models\KenaikanKelas;
use App\Models\MataPelajaran;
use App\Models\NilaiPengetahuanRapor;
use App\Models\Rapor;
use App\Models\Role;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Models\WaliKelas;
use App\Services\ArsipRaporService;
use App\Services\KenaikanKelasService;
use App\Services\RaporPdfService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Arsip rapor otomatis.
 *
 * Begitu keputusan akhir kelas disimpan, rapor yang sudah diinput dibekukan
 * menjadi arsip: satu record di tabel rapors plus PDF-nya di disk lokal.
 * Siswa lalu bisa membuka dan mengunduh rapornya sendiri lewat halaman
 * "Arsip Rapor".
 *
 * Kontrak yang diuji di sini:
 *  - keputusan akhir otomatis menghasilkan arsip dengan PDF;
 *  - arsip memakai kelas ASAL, bukan kelas hasil kenaikan;
 *  - mengulang keputusan tidak menggandakan arsip;
 *  - membatalkan keputusan ikut menghapus arsip;
 *  - membalik keputusan memperbarui arsip, bukan membuat arsip kedua;
 *  - rapor yang diunggah guru manual tidak ikut terhapus;
 *  - PDF arsip benar-benar membekukan nilai (nilai yang diubah tak mengubahnya);
 *  - siswa hanya boleh melihat dan mengunduh rapornya sendiri;
 *  - semester Ganjil tidak menghasilkan arsip.
 */
class ArsipRaporOtomatisTest extends TestCase
{
    use RefreshDatabase;

    private const KELAS = 'I (Satu)';

    private const KELAS_LAIN = 'II (Dua)';

    private User $guru;

    private User $siswa;

    private TahunAjaran $genap;

    protected function setUp(): void
    {
        parent::setUp();

        foreach (['admin' => 'Administrator', 'guru' => 'Guru', 'siswa' => 'Siswa'] as $kode => $label) {
            Role::firstOrCreate(['kode' => $kode], ['label' => $label]);
        }

        Storage::fake('local');

        $this->guru = User::factory()->create(['role' => 'guru', 'kelas' => null]);
        $this->guru->assignRoles(['guru']);

        $this->genap = TahunAjaran::factory()->aktif()->create(['semester' => 'Genap']);

        WaliKelas::create([
            'tahun_ajaran_id' => $this->genap->id,
            'kelas' => self::KELAS,
            'guru_id' => $this->guru->id,
        ]);

        $this->siswa = $this->buatSiswa(self::KELAS);
    }

    private function buatSiswa(string $kelas): User
    {
        $siswa = User::factory()->create(['role' => 'siswa', 'kelas' => $kelas]);
        $siswa->assignRoles(['siswa']);

        return $siswa;
    }

    /**
     * Dua mapel aktif di kelas I supaya rata-rata punya lebih dari satu angka.
     */
    private function isiNilai(User $siswa, float $nilai): void
    {
        foreach (['Bahasa Indonesia', 'Matematika'] as $nama) {
            $mapel = MataPelajaran::firstOrCreate(
                ['kode' => 'MAP-'.$nama],
                ['nama_mapel' => $nama, 'kelas' => self::KELAS, 'is_aktif' => true]
            );

            NilaiPengetahuanRapor::updateOrCreate(
                ['user_id' => $siswa->id, 'tahun_ajaran_id' => $this->genap->id, 'mapel_id' => $mapel->id],
                ['nilai' => $nilai, 'deskripsi' => 'Baik']
            );
        }
    }

    private function halaman(): string
    {
        return '/akademik?tahun_ajaran_id='.$this->genap->id.'&kelas='.urlencode(self::KELAS);
    }

    private function putuskan(array $pilot, ?User $sebagai = null)
    {
        return $this->actingAs($sebagai ?? $this->guru)
            ->from($this->halaman())
            ->post('/akademik/keputusan', [
                'tahun_ajaran_id' => $this->genap->id,
                'keputusan' => $pilot,
            ]);
    }

    // -----------------------------------------------------------------
    // Arsip terbentuk otomatis
    // -----------------------------------------------------------------

    public function test_keputusan_naik_langsung_membuat_arsip_dengan_pdf(): void
    {
        $this->isiNilai($this->siswa, 80);

        $this->putuskan([$this->siswa->id => 'naik'])->assertSessionHasNoErrors();

        $rapor = Rapor::where('user_id', $this->siswa->id)->sole();

        $this->assertSame(Rapor::SUMBER_OTOMATIS, $rapor->sumber);
        $this->assertSame('naik', $rapor->keputusan);
        $this->assertSame('Genap', $rapor->semester);
        $this->assertNotNull($rapor->tahun_ajaran_id);
        $this->assertNotNull($rapor->kenaikan_kelas_id);
        $this->assertNotNull($rapor->archived_at);

        $this->assertNotNull($rapor->rapor_path, 'Arsip harus punya file PDF.');
        Storage::disk('local')->assertExists($rapor->rapor_path);
    }

    public function test_keputusan_tinggal_kelas_juga_membuat_arsip(): void
    {
        $this->putuskan([$this->siswa->id => 'tidak'])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('rapors', [
            'user_id' => $this->siswa->id,
            'keputusan' => 'tidak',
            'sumber' => Rapor::SUMBER_OTOMATIS,
        ]);
    }

    public function test_arsip_menyimpan_rata_rata_nilai(): void
    {
        $this->isiNilai($this->siswa, 80);

        $this->putuskan([$this->siswa->id => 'naik']);

        $this->assertSame(80.0, (float) Rapor::where('user_id', $this->siswa->id)->sole()->rata_rata_nilai);
    }

    /**
     * Yang paling penting: rapor_genap adalah milik kelas ASAL. Setelah naik,
     * kolom kelas pada users sudah berubah ke II, tapi arsip harus tetap I.
     */
    public function test_arsip_memakai_kelas_asal_bukan_kelas_hasil_kenaikan(): void
    {
        $this->putuskan([$this->siswa->id => 'naik']);

        $this->assertSame(self::KELAS_LAIN, $this->siswa->fresh()->kelas, 'Kelas siswa harus naik.');

        $rapor = Rapor::where('user_id', $this->siswa->id)->sole();
        $this->assertSame(self::KELAS, $rapor->kelas);
        $this->assertSame(self::KELAS, $rapor->kelas_asal);
    }

    public function test_semester_ganjil_tidak_membuat_arsip(): void
    {
        $ganjil = TahunAjaran::factory()->aktif()->create(['semester' => 'Ganjil']);

        WaliKelas::create([
            'tahun_ajaran_id' => $ganjil->id,
            'kelas' => self::KELAS,
            'guru_id' => $this->guru->id,
        ]);

        $this->actingAs($this->guru)
            ->post('/akademik/keputusan', [
                'tahun_ajaran_id' => $ganjil->id,
                'keputusan' => [$this->siswa->id => 'naik'],
            ])->assertSessionHasNoErrors();

        $this->assertDatabaseCount('rapors', 0);
    }

    // -----------------------------------------------------------------
    // Idempoten & perubahan keputusan
    // -----------------------------------------------------------------

    public function test_mengulang_keputusan_tidak_menggandakan_arsip(): void
    {
        $this->putuskan([$this->siswa->id => 'naik']);

        $this->putuskan([$this->siswa->id => 'naik']);
        $this->putuskan([$this->siswa->id => 'naik']);

        $this->assertDatabaseCount('rapors', 1);

        // PDF lama dibuang dan dibuat ulang, file yatim tidak boleh menumpuk.
        $rapor = Rapor::where('user_id', $this->siswa->id)->sole();
        Storage::disk('local')->assertExists($rapor->rapor_path);

        $this->assertCount(
            1,
            array_filter(
                Storage::disk('local')->files(ArsipRaporService::DIREKTORI),
                fn ($f) => str_contains($f, $this->siswa->nomor_identitas)
            ),
            'Harus ada tepat satu PDF untuk siswa ini.'
        );
    }

    public function test_membalik_keputusan_memperbarui_arsip_bukan_membuat_arsip_baru(): void
    {
        $this->putuskan([$this->siswa->id => 'naik']);
        $idAwal = Rapor::where('user_id', $this->siswa->id)->sole()->id;

        $this->putuskan([$this->siswa->id => 'tidak']);

        $this->assertDatabaseCount('rapors', 1);

        $rapor = Rapor::where('user_id', $this->siswa->id)->sole();
        $this->assertSame($idAwal, $rapor->id, 'Arsip yang sama harus diperbarui.');
        $this->assertSame('tidak', $rapor->keputusan);
        $this->assertSame(self::KELAS, $rapor->kelas_asal);
        Storage::disk('local')->assertExists($rapor->rapor_path);
    }

    // -----------------------------------------------------------------
    // Pembatalan keputusan
    // -----------------------------------------------------------------

    public function test_membatalkan_keputusan_ikut_menghapus_arsip(): void
    {
        $this->putuskan([$this->siswa->id => 'naik']);
        $path = Rapor::where('user_id', $this->siswa->id)->sole()->rapor_path;

        $this->actingAs($this->guru)
            ->from($this->halaman())
            ->post('/akademik/keputusan/batal', [
                'tahun_ajaran_id' => $this->genap->id,
                'siswa_id' => $this->siswa->id,
            ])->assertSessionHasNoErrors();

        $this->assertDatabaseCount('rapors', 0);
        $this->assertDatabaseMissing('kenaikan_kelas', ['user_id' => $this->siswa->id]);
        Storage::disk('local')->assertMissing($path);
    }

    public function test_membatalkan_keputusan_tidak_menghapus_arsip_yang_diunggah_guru(): void
    {
        Storage::disk('local')->put('rapor-manual/rapor-siswa.pdf', 'isi pdf manual');

        Rapor::create([
            'user_id' => $this->siswa->id,
            'kelas' => self::KELAS,
            'semester' => 'Genap',
            'tahun_ajaran' => $this->genap->tahun_awal.'/'.$this->genap->tahun_akhir,
            'rata_rata_nilai' => 75,
            'rapor_path' => 'rapor-manual/rapor-siswa.pdf',
            'created_by' => $this->guru->id,
            'sumber' => Rapor::SUMBER_MANUAL,
        ]);

        $this->putuskan([$this->siswa->id => 'naik']);
        $this->actingAs($this->guru)->from($this->halaman())->post('/akademik/keputusan/batal', [
            'tahun_ajaran_id' => $this->genap->id,
            'siswa_id' => $this->siswa->id,
        ])->assertSessionHasNoErrors();

        // Arsip otomatis hilang, rapor manual guru tetap utuh.
        $this->assertDatabaseMissing('rapors', [
            'user_id' => $this->siswa->id,
            'sumber' => Rapor::SUMBER_OTOMATIS,
        ]);
        $this->assertDatabaseHas('rapors', [
            'user_id' => $this->siswa->id,
            'sumber' => Rapor::SUMBER_MANUAL,
        ]);
        Storage::disk('local')->assertExists('rapor-manual/rapor-siswa.pdf');
    }

    public function test_membatalkan_keputusan_yang_belum_ada_tidak_menyentuh_arsip(): void
    {
        $service = app(KenaikanKelasService::class);

        $this->assertFalse($service->batalkan($this->siswa, $this->genap));
        $this->assertDatabaseCount('rapors', 0);
    }

    // -----------------------------------------------------------------
    // Nilai dibekukan (arsip bukan data live)
    // -----------------------------------------------------------------

    public function test_nilai_yang_diubah_setelah_keputusan_tidak_mengubah_arsip(): void
    {
        $this->isiNilai($this->siswa, 80);
        $this->putuskan([$this->siswa->id => 'naik']);

        $rataAwal = Rapor::where('user_id', $this->siswa->id)->sole()->rata_rata_nilai;

        // Guru memperbaiki nilai setelah keputusan tersimpan.
        NilaiPengetahuanRapor::where('user_id', $this->siswa->id)
            ->update(['nilai' => 95]);

        $this->assertSame(
            $rataAwal,
            Rapor::where('user_id', $this->siswa->id)->sole()->rata_rata_nilai,
            'Rata-rata arsip harus tetap hasil saat keputusan dibuat.'
        );
    }

    // -----------------------------------------------------------------
    // Akses siswa
    // -----------------------------------------------------------------

    public function test_siswa_hanya_melihat_arsipnya_sendiri(): void
    {
        $orangLain = $this->buatSiswa(self::KELAS);
        $this->putuskan([$this->siswa->id => 'naik', $orangLain->id => 'naik']);

        $response = $this->actingAs($this->siswa)->get('/rapor');

        $response->assertOk();
        $response->assertSee($this->siswa->nama);
        $response->assertDontSee($orangLain->nama);

        $this->assertSame(1, Rapor::where('user_id', $this->siswa->id)->count());
        $this->assertSame(1, Rapor::where('user_id', $orangLain->id)->count());
    }

    public function test_siswa_tidak_bisa_mengunduh_arsip_siswa_lain(): void
    {
        $orangLain = $this->buatSiswa(self::KELAS);
        $this->putuskan([$orangLain->id => 'naik']);

        $raporOrangLain = Rapor::where('user_id', $orangLain->id)->sole();

        $this->actingAs($this->siswa)
            ->get('/rapor/'.$raporOrangLain->id.'/download')
            ->assertForbidden();

        $this->actingAs($this->siswa)
            ->get('/rapor/'.$raporOrangLain->id.'/file')
            ->assertForbidden();
    }

    public function test_siswa_bisa_mengunduh_arsipnya_sendiri(): void
    {
        $this->putuskan([$this->siswa->id => 'naik']);
        $rapor = Rapor::where('user_id', $this->siswa->id)->sole();

        $this->actingAs($this->siswa)
            ->get('/rapor/'.$rapor->id.'/download')
            ->assertOk();

        Storage::disk('local')->assertExists($rapor->rapor_path);
    }

    public function test_siswa_tidak_bisa_membuka_halaman_arsip_siswa_lain(): void
    {
        $orangLain = $this->buatSiswa(self::KELAS);
        $this->putuskan([$orangLain->id => 'naik']);

        $raporOrangLain = Rapor::where('user_id', $orangLain->id)->sole();

        $this->actingAs($this->siswa)
            ->get('/rapor/'.$raporOrangLain->id)
            ->assertForbidden();
    }

    public function test_halaman_arsip_menampilkan_keputusan_siswa(): void
    {
        $this->putuskan([$this->siswa->id => 'naik']);

        $this->actingAs($this->siswa)
            ->get('/rapor')
            ->assertOk()
            ->assertSee('Arsip Otomatis')
            ->assertSee('Naik');
    }

    // -----------------------------------------------------------------
    // Ketahanan
    // -----------------------------------------------------------------

    public function test_keputusan_tetap_berhasil_saat_pembuatan_pdf_gagal(): void
    {
        $this->mock(RaporPdfService::class, function ($mock) {
            $mock->shouldReceive('generate')->andThrow(new \RuntimeException('Dompdf gagal'));
        });

        $this->putuskan([$this->siswa->id => 'naik'])->assertSessionHasNoErrors();

        // Keputusan naik kelas tidak boleh batal hanya karena PDF gagal.
        $this->assertSame(self::KELAS_LAIN, $this->siswa->fresh()->kelas);
        $this->assertDatabaseHas('kenaikan_kelas', [
            'user_id' => $this->siswa->id,
            'keputusan' => 'naik',
        ]);

        $rapor = Rapor::where('user_id', $this->siswa->id)->sole();
        $this->assertNull($rapor->rapor_path, 'Kolom PDF boleh kosong, arsip tetap tercatat.');
    }

    public function test_pdf_arsip_yang_hilang_dibuat_ulang_saat_diunduh(): void
    {
        $this->putuskan([$this->siswa->id => 'naik']);
        $rapor = Rapor::where('user_id', $this->siswa->id)->sole();

        Storage::disk('local')->delete($rapor->rapor_path);

        $this->actingAs($this->siswa)
            ->get('/rapor/'.$rapor->id.'/download')
            ->assertOk();

        $rapor->refresh();
        $this->assertNotNull($rapor->rapor_path);
        Storage::disk('local')->assertExists($rapor->rapor_path);
    }

    public function test_keputusan_banyak_mengarsipkan_seluruh_siswa(): void
    {
        $kedua = $this->buatSiswa(self::KELAS);

        $this->putuskan([$this->siswa->id => 'naik', $kedua->id => 'tidak']);

        $this->assertDatabaseCount('rapors', 2);
        $this->assertSame(1, Rapor::where('user_id', $this->siswa->id)->count());
        $this->assertSame(1, Rapor::where('user_id', $kedua->id)->count());
        $this->assertSame('naik', Rapor::where('user_id', $this->siswa->id)->sole()->keputusan);
        $this->assertSame('tidak', Rapor::where('user_id', $kedua->id)->sole()->keputusan);

        $this->assertSame(self::KELAS_LAIN, $this->siswa->fresh()->kelas);
        $this->assertSame(self::KELAS, $kedua->fresh()->kelas);
    }

    public function test_relasi_arsip_terhubung_ke_keputusan(): void
    {
        $this->putuskan([$this->siswa->id => 'naik']);

        $rapor = Rapor::where('user_id', $this->siswa->id)->sole();

        $this->assertInstanceOf(KenaikanKelas::class, $rapor->kenaikanKelas);
        $this->assertSame($this->genap->id, $rapor->tahunAjaran->id);
        $this->assertSame($this->siswa->id, $rapor->user->id);
        $this->assertTrue($rapor->isOtomatis());
    }
}
