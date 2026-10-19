<?php

namespace Tests\Feature;

use App\Models\Ekstrakurikuler;
use App\Models\MataPelajaran;
use App\Models\NilaiEkstrakurikuler;
use App\Models\NilaiPengetahuanRapor;
use App\Models\Role;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Models\WaliKelas;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

/**
 * Menu "Akademik" yang menyatukan input nilai rapor, rapor kelas, dan cetak rapor.
 */
class AkademikTest extends TestCase
{
    use RefreshDatabase;

    private const KELAS = 'I (Satu)';

    private const KELAS_LAIN = 'II (Dua)';

    private User $guru;

    private User $siswa;

    private TahunAjaran $tahunAjaran;

    private MataPelajaran $mapel;

    protected function setUp(): void
    {
        parent::setUp();

        // Pada data produksi, peran user disimpan di pivot role_user.
        foreach (['admin' => 'Administrator', 'guru' => 'Guru', 'siswa' => 'Siswa'] as $kode => $label) {
            Role::firstOrCreate(['kode' => $kode], ['label' => $label]);
        }

        $this->guru = User::factory()->create(['role' => 'guru', 'kelas' => null]);
        $this->guru->assignRoles(['guru']);

        $this->tahunAjaran = TahunAjaran::factory()->aktif()->create(['semester' => 'Ganjil']);

        WaliKelas::create([
            'tahun_ajaran_id' => $this->tahunAjaran->id,
            'kelas' => self::KELAS,
            'guru_id' => $this->guru->id,
        ]);

        $this->siswa = User::factory()->create(['role' => 'siswa', 'kelas' => self::KELAS]);
        $this->siswa->assignRoles(['siswa']);

        $this->mapel = MataPelajaran::create([
            'nama_mapel' => 'Matematika',
            'kelas' => self::KELAS,
            'is_aktif' => true,
        ]);
    }

    private function buatSiswa(string $kelas): User
    {
        $siswa = User::factory()->create(['role' => 'siswa', 'kelas' => $kelas]);
        $siswa->assignRoles(['siswa']);

        return $siswa;
    }

    private function halaman(): string
    {
        return route('akademik.index', [
            'tahun_ajaran_id' => $this->tahunAjaran->id,
            'kelas' => self::KELAS,
        ]);
    }

    private function simpan(array $tambahan = []): TestResponse
    {
        return $this->actingAs($this->guru)
            ->from($this->halaman())
            ->post('/akademik/nilai/'.$this->siswa->id, array_merge([
                'tahun_ajaran_id' => $this->tahunAjaran->id,
            ], $tambahan));
    }

    /**
     * Menyimpan tanpa error validasi maupun error server.
     */
    private function simpanBerhasil(array $tambahan = []): void
    {
        $this->simpan($tambahan)
            ->assertRedirect($this->halaman())
            ->assertSessionHasNoErrors();
    }

    public function test_halaman_akademik_dapat_diakses_guru(): void
    {
        $this->actingAs($this->guru)
            ->get($this->halaman())
            ->assertOk()
            ->assertSee($this->siswa->nama)
            ->assertSee(self::KELAS);
    }

    public function test_menyimpan_dari_form_nilai_kembali_ke_daftar_siswa(): void
    {
        $formNilai = route('akademik.nilai', [
            'siswaId' => $this->siswa->id,
            'tahun_ajaran_id' => $this->tahunAjaran->id,
            'kelas' => self::KELAS,
        ]);

        $response = $this->actingAs($this->guru)
            ->from($formNilai)
            ->post('/akademik/nilai/'.$this->siswa->id, [
                'tahun_ajaran_id' => $this->tahunAjaran->id,
                'mapel' => [$this->mapel->id => 87],
            ]);

        // Tidak boleh kembali ke form input, melainkan ke daftar siswa.
        $response->assertRedirect($this->halaman());
        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('nilai_pengetahuan_rapors', [
            'user_id' => $this->siswa->id,
            'mapel_id' => $this->mapel->id,
            'nilai' => 87,
        ]);
    }

    public function test_validasi_gagal_mengembalikan_guru_ke_form_nilai(): void
    {
        $formNilai = route('akademik.nilai', [
            'siswaId' => $this->siswa->id,
            'tahun_ajaran_id' => $this->tahunAjaran->id,
            'kelas' => self::KELAS,
        ]);

        $this->actingAs($this->guru)
            ->from($formNilai)
            ->post('/akademik/nilai/'.$this->siswa->id, [
                'tahun_ajaran_id' => $this->tahunAjaran->id,
                'mapel' => [$this->mapel->id => 500],
            ])
            ->assertRedirect($formNilai)
            ->assertSessionHasErrors('mapel.'.$this->mapel->id);

        $this->assertDatabaseMissing('nilai_pengetahuan_rapors', [
            'user_id' => $this->siswa->id,
            'mapel_id' => $this->mapel->id,
        ]);
    }

    public function test_halaman_akademik_menampilkan_kolom_kelengkapan(): void
    {
        $this->actingAs($this->guru)
            ->get($this->halaman())
            ->assertOk()
            ->assertSee('Nilai 0/1');
    }

    public function test_guru_tidak_bisa_membuka_kelas_di_luar_kelas_diampu(): void
    {
        $this->actingAs($this->guru)
            ->get('/akademik?tahun_ajaran_id='.$this->tahunAjaran->id.'&kelas='.urlencode(self::KELAS_LAIN))
            ->assertForbidden();
    }

    public function test_role_lain_guru_ditolak(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'kelas' => null]);
        $admin->assignRoles(['admin']);

        $this->actingAs($admin)->get($this->halaman())->assertForbidden();
        $this->actingAs($admin)->get('/akademik/nilai/'.$this->siswa->id)->assertForbidden();
    }

    public function test_halaman_form_nilai_dapat_diakses(): void
    {
        $this->actingAs($this->guru)
            ->get('/akademik/nilai/'.$this->siswa->id.'?tahun_ajaran_id='.$this->tahunAjaran->id.'&kelas='.urlencode(self::KELAS))
            ->assertOk()
            ->assertSee($this->siswa->nama)
            ->assertSee('Matematika');
    }

    public function test_guru_tidak_bisa_membuka_form_siswa_kelas_lain(): void
    {
        $siswaLain = $this->buatSiswa(self::KELAS_LAIN);

        $this->actingAs($this->guru)
            ->get('/akademik/nilai/'.$siswaLain->id.'?tahun_ajaran_id='.$this->tahunAjaran->id)
            ->assertForbidden();
    }

    public function test_kelas_pada_tautan_harus_konus(): void
    {
        $this->actingAs($this->guru)
            ->get('/akademik/nilai/'.$this->siswa->id.'?tahun_ajaran_id='.$this->tahunAjaran->id.'&kelas='.urlencode(self::KELAS_LAIN))
            ->assertForbidden();
    }

    public function test_nilai_pengetahuan_tersimpan_beserta_deskripsi(): void
    {
        $this->simpanBerhasil(['mapel' => [$this->mapel->id => 85]]);

        $this->assertDatabaseHas('nilai_pengetahuan_rapors', [
            'user_id' => $this->siswa->id,
            'tahun_ajaran_id' => $this->tahunAjaran->id,
            'mapel_id' => $this->mapel->id,
            'nilai' => 85,
        ]);

        $this->assertSame(
            'Baik dalam menguasai materi pembelajaran.',
            NilaiPengetahuanRapor::first()->deskripsi
        );
    }

    public function test_nilai_di_luar_rentang_ditolak(): void
    {
        $this->simpan(['mapel' => [$this->mapel->id => 120]])
            ->assertSessionHasErrors('mapel.'.$this->mapel->id);

        $this->assertDatabaseCount('nilai_pengetahuan_rapors', 0);
    }

    public function test_mapel_dari_kelas_lain_tidak_bisa_diisi(): void
    {
        $mapelLain = MataPelajaran::create([
            'nama_mapel' => 'IPA',
            'kelas' => self::KELAS_LAIN,
            'is_aktif' => true,
        ]);

        $this->simpanBerhasil(['mapel' => [$mapelLain->id => 90]]);

        $this->assertDatabaseCount('nilai_pengetahuan_rapors', 0);
    }

    public function test_ketidakhadiran_dan_catatan_tersimpan(): void
    {
        $this->simpanBerhasil([
            'sakit' => 2,
            'izin' => 1,
            'tanpa_keterangan' => 0,
            'catatan' => 'Teruslah semester.',
        ]);

        $this->assertDatabaseHas('ketidakhadirans', [
            'user_id' => $this->siswa->id,
            'tahun_ajaran_id' => $this->tahunAjaran->id,
            'sakit' => 2,
            'izin' => 1,
            'tanpa_keterangan' => 0,
        ]);

        $this->assertDatabaseHas('catatan_wali_kelas', [
            'user_id' => $this->siswa->id,
            'tahun_ajaran_id' => $this->tahunAjaran->id,
            'guru_id' => $this->guru->id,
            'catatan' => 'Teruslah semester.',
        ]);
    }

    public function test_ekstrakurikuler_tersimpan_dengan_keterangan_otomatis(): void
    {
        $ekstra = Ekstrakurikuler::create(['nama_ekstra' => 'Pramuka']);

        $this->simpanBerhasil([
            'ekstrakurikuler' => [
                ['ekstrakurikuler_id' => $ekstra->id, 'predikat' => 'Baik', 'keterangan' => '', 'hapus' => '0'],
            ],
        ]);

        $nilai = NilaiEkstrakurikuler::first();

        $this->assertSame($ekstra->id, $nilai->ekstrakurikuler_id);
        $this->assertSame('Baik', $nilai->predikat);
        $this->assertNotEmpty($nilai->keterangan);
    }

    public function test_siswa_dapat_ikuti_lebih_dari_satu_ekstrakurikuler(): void
    {
        $pramuka = Ekstrakurikuler::create(['nama_ekstra' => 'Pramuka']);
        $futsal = Ekstrakurikuler::create(['nama_ekstra' => 'Futsal']);
        $roboik = Ekstrakurikuler::create(['nama_ekstra' => 'Roboik']);

        $this->simpanBerhasil([
            'ekstrakurikuler' => [
                ['ekstrakurikuler_id' => $pramuka->id, 'predikat' => 'Baik', 'keterangan' => '', 'hapus' => '0'],
                ['ekstrakurikuler_id' => $futsal->id, 'predikat' => 'Cukup', 'keterangan' => 'Perlu latihan rutin', 'hapus' => '0'],
                // baris kosong dari form tidak boleh tersimpan
                ['ekstrakurikuler_id' => '', 'predikat' => 'Baik', 'keterangan' => '', 'hapus' => '0'],
                ['ekstrakurikuler_id' => $roboik->id, 'predikat' => 'Kurang', 'keterangan' => '', 'hapus' => '0'],
            ],
        ]);

        $this->assertDatabaseCount('nilai_ekstrakurikulers', 3);

        $this->assertDatabaseHas('nilai_ekstrakurikulers', [
            'user_id' => $this->siswa->id,
            'ekstrakurikuler_id' => $pramuka->id,
            'predikat' => 'Baik',
        ]);
        $this->assertDatabaseHas('nilai_ekstrakurikulers', [
            'user_id' => $this->siswa->id,
            'ekstrakurikuler_id' => $futsal->id,
            'predikat' => 'Cukup',
            'keterangan' => 'Perlu latihan rutin',
        ]);
        $this->assertDatabaseHas('nilai_ekstrakurikulers', [
            'user_id' => $this->siswa->id,
            'ekstrakurikuler_id' => $roboik->id,
            'predikat' => 'Kurang',
        ]);
    }

    public function test_ekstrakurikuler_yang_sudah_ada_tidak_diduplikasi(): void
    {
        $ekstra = Ekstrakurikuler::create(['nama_ekstra' => 'Pramuka']);

        $baris = ['ekstrakurikuler_id' => $ekstra->id, 'predikat' => 'Baik', 'keterangan' => '', 'hapus' => '0'];

        $this->simpanBerhasil(['ekstrakurikuler' => [$baris]]);
        $this->simpanBerhasil(['ekstrakurikuler' => [$baris]]);

        $this->assertDatabaseCount('nilai_ekstrakurikulers', 1);
    }

    public function test_ekstrakurikuler_baru_ditambahkan_saat_menyimpan_lagi(): void
    {
        $pramuka = Ekstrakurikuler::create(['nama_ekstra' => 'Pramuka']);
        $futsal = Ekstrakurikuler::create(['nama_ekstra' => 'Futsal']);

        $this->simpanBerhasil([
            'ekstrakurikuler' => [
                ['ekstrakurikuler_id' => $pramuka->id, 'predikat' => 'Baik', 'keterangan' => '', 'hapus' => '0'],
            ],
        ]);

        // Baris yang sudah tersimpan dikirim ulang apa adanya, ditambah satu baris baru.
        $this->simpanBerhasil([
            'ekstrakurikuler' => [
                ['ekstrakurikuler_id' => $pramuka->id, 'predikat' => 'Baik', 'keterangan' => '', 'hapus' => '0'],
                ['ekstrakurikuler_id' => $futsal->id, 'predikat' => 'Baik', 'keterangan' => '', 'hapus' => '0'],
            ],
        ]);

        $this->assertDatabaseCount('nilai_ekstrakurikulers', 2);
    }

    public function test_ekstrakurikuler_bertanda_hapus_dihapus_saat_disimpan(): void
    {
        $pramuka = Ekstrakurikuler::create(['nama_ekstra' => 'Pramuka']);
        $futsal = Ekstrakurikuler::create(['nama_ekstra' => 'Futsal']);

        $this->simpanBerhasil([
            'ekstrakurikuler' => [
                ['ekstrakurikuler_id' => $pramuka->id, 'predikat' => 'Baik', 'keterangan' => '', 'hapus' => '0'],
                ['ekstrakurikuler_id' => $futsal->id, 'predikat' => 'Baik', 'keterangan' => '', 'hapus' => '0'],
            ],
        ]);

        $this->assertDatabaseCount('nilai_ekstrakurikulers', 2);

        // Baris Pramuka ditandai hapus, baris Futsal tetap.
        $this->simpanBerhasil([
            'ekstrakurikuler' => [
                ['ekstrakurikuler_id' => $pramuka->id, 'predikat' => 'Baik', 'keterangan' => '', 'hapus' => '1'],
                ['ekstrakurikuler_id' => $futsal->id, 'predikat' => 'Baik', 'keterangan' => '', 'hapus' => '0'],
            ],
        ]);

        $this->assertDatabaseCount('nilai_ekstrakurikulers', 1);
        $this->assertDatabaseHas('nilai_ekstrakurikulers', [
            'user_id' => $this->siswa->id,
            'ekstrakurikuler_id' => $futsal->id,
        ]);
        $this->assertDatabaseMissing('nilai_ekstrakurikulers', [
            'user_id' => $this->siswa->id,
            'ekstrakurikuler_id' => $pramuka->id,
        ]);
    }

    public function test_ekstrakurikuler_kosong_tidak_menghapus_data_lama(): void
    {
        $pramuka = Ekstrakurikuler::create(['nama_ekstra' => 'Pramuka']);

        $this->simpanBerhasil([
            'ekstrakurikuler' => [
                ['ekstrakurikuler_id' => $pramuka->id, 'predikat' => 'Baik', 'keterangan' => '', 'hapus' => '0'],
            ],
        ]);

        // Form dikirim tanpa baris ekstrakurikuler sama sekali.
        $this->simpanBerhasil(['mapel' => [$this->mapel->id => 77]]);

        $this->assertDatabaseHas('nilai_ekstrakurikulers', [
            'user_id' => $this->siswa->id,
            'ekstrakurikuler_id' => $pramuka->id,
        ]);
    }

    public function test_halaman_nilai_menampilkan_semua_ekstrakurikuler_siswa(): void
    {
        $pramuka = Ekstrakurikuler::create(['nama_ekstra' => 'Pramuka']);
        $futsal = Ekstrakurikuler::create(['nama_ekstra' => 'Futsal']);

        $this->simpanBerhasil([
            'ekstrakurikuler' => [
                ['ekstrakurikuler_id' => $pramuka->id, 'predikat' => 'Baik', 'keterangan' => '', 'hapus' => '0'],
                ['ekstrakurikuler_id' => $futsal->id, 'predikat' => 'Cukup', 'keterangan' => '', 'hapus' => '0'],
            ],
        ]);

        $this->actingAs($this->guru)
            ->get('/akademik/nilai/'.$this->siswa->id.'?tahun_ajaran_id='.$this->tahunAjaran->id.'&kelas='.urlencode(self::KELAS))
            ->assertOk()
            ->assertSee('Pramuka')
            ->assertSee('Futsal');
    }

    public function test_penyimpanan_kedua_tidak_menggandakan_baris(): void
    {
        $this->simpanBerhasil([
            'mapel' => [$this->mapel->id => 80],
            'sakit' => 1,
            'catatan' => 'Catatan pertama.',
        ]);

        $this->simpanBerhasil([
            'mapel' => [$this->mapel->id => 92],
            'sakit' => 3,
            'catatan' => 'Catatan kedua.',
        ]);

        $this->assertDatabaseCount('nilai_pengetahuan_rapors', 1);
        $this->assertDatabaseCount('ketidakhadirans', 1);
        $this->assertDatabaseCount('catatan_wali_kelas', 1);

        $this->assertDatabaseHas('nilai_pengetahuan_rapors', [
            'user_id' => $this->siswa->id,
            'nilai' => 92,
        ]);
        $this->assertDatabaseHas('ketidakhadirans', [
            'user_id' => $this->siswa->id,
            'sakit' => 3,
        ]);
        $this->assertDatabaseHas('catatan_wali_kelas', [
            'user_id' => $this->siswa->id,
            'catatan' => 'Catatan kedua.',
        ]);
    }

    public function test_halaman_akademik_menampilkan_kelengkapan_setelah_diisi(): void
    {
        $this->simpanBerhasil([
            'mapel' => [$this->mapel->id => 88],
            'sakit' => 0,
            'catatan' => 'Baik.',
        ]);

        $this->actingAs($this->guru)
            ->get($this->halaman())
            ->assertOk()
            ->assertSee('Nilai 1/1');
    }
}
