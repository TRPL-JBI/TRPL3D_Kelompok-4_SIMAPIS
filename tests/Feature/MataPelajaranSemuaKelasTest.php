<?php

namespace Tests\Feature;

use App\Enums\Kelas;
use App\Models\MataPelajaran;
use App\Models\NilaiPengetahuanRapor;
use App\Models\Role;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tambah mata pelajaran untuk semua kelas sekaligus.
 *
 * Alur yang didukung:
 *  - admin menambah satu mapel untuk I sampai VI dalam sekali submit;
 *  - mapel yang sudah ada di kelas tertentu dilewati, bukan digagalkan;
 *  - kelas yang kurikulumnya berbeda bisa dihapus mapelnya sendiri lewat
 *    filter kelas, tanpa/mapel kelas lain ikut terhapus.
 */
class MataPelajaranSemuaKelasTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private TahunAjaran $tahunAjaran;

    protected function setUp(): void
    {
        parent::setUp();

        foreach (['admin' => 'Administrator', 'guru' => 'Guru', 'siswa' => 'Siswa'] as $kode => $label) {
            Role::firstOrCreate(['kode' => $kode], ['label' => $label]);
        }

        $this->admin = User::factory()->create(['role' => 'admin', 'kelas' => null]);
        $this->admin->assignRoles(['admin']);

        $this->tahunAjaran = TahunAjaran::factory()->aktif()->create(['semester' => 'Ganjil']);
    }

    private function tambah(array $data)
    {
        return $this->actingAs($this->admin)
            ->post('/mata-pelajaran', $data + ['semua_kelas' => 1]);
    }

    // -----------------------------------------------------------------
    // Tambah ke semua kelas
    // -----------------------------------------------------------------

    public function test_satu_mapel_ditambahkan_ke_enam_kelas(): void
    {
        $this->tambah(['nama_mapel' => 'Matematika', 'kode' => 'MTK'])
            ->assertRedirect(route('mata-pelajaran.index'))
            ->assertSessionHasNoErrors();

        $this->assertSame(6, MataPelajaran::where('nama_mapel', 'Matematika')->count());

        foreach (Kelas::values() as $kelas) {
            $this->assertDatabaseHas('mata_pelajarans', [
                'nama_mapel' => 'Matematika',
                'kelas' => $kelas,
            ]);
        }
    }

    public function test_kode_dan_capaian_ikut_tercatat_di_semua_kelas(): void
    {
        $this->tambah([
            'nama_mapel' => 'Bahasa Indonesia',
            'kode' => 'BIN',
            'capaian_kuat' => 'Terbaca lancar',
            'capaian_perlu' => 'Perlu latihan membaca',
        ])->assertSessionHasNoErrors();

        foreach (MataPelajaran::where('nama_mapel', 'Bahasa Indonesia')->get() as $mapel) {
            $this->assertSame('BIN', $mapel->kode);
            $this->assertSame('Terbaca lancar', $mapel->capaian_kuat);
            $this->assertSame('Perlu latihan membaca', $mapel->capaian_perlu);
        }
    }

    public function test_mapel_baru_default_aktif(): void
    {
        $this->tambah(['nama_mapel' => 'IPA'])->assertSessionHasNoErrors();

        foreach (MataPelajaran::where('nama_mapel', 'IPA')->get() as $mapel) {
            $this->assertTrue((bool) $mapel->is_aktif);
        }
    }

    public function test_nama_mapel_wajib_diisi(): void
    {
        $this->tambah(['nama_mapel' => ''])
            ->assertSessionHasErrors('nama_mapel');

        $this->assertDatabaseCount('mata_pelajarans', 0);
    }

    public function test_mode_kelas_tunggal_tetap_berfungsi(): void
    {
        $this->actingAs($this->admin)
            ->post('/mata-pelajaran', [
                'nama_mapel' => 'PJOK',
                'kelas' => Kelas::I->value,
            ])->assertSessionHasNoErrors();

        $this->assertDatabaseCount('mata_pelajarans', 1);
        $this->assertDatabaseHas('mata_pelajarans', ['kelas' => Kelas::I->value]);
    }

    public function test_kelas_tunggal_wajib_diisi_jika_semua_kelas_tidak_dipilih(): void
    {
        $this->actingAs($this->admin)
            ->post('/mata-pelajaran', ['nama_mapel' => 'PJOK'])
            ->assertSessionHasErrors('kelas');
    }

    public function test_kelas_tunggal_menolak_kelas_di_luar_daftar(): void
    {
        $this->actingAs($this->admin)
            ->post('/mata-pelajaran', [
                'nama_mapel' => 'PJOK',
                'kelas' => 'VII (Tujuh)',
            ])->assertSessionHasErrors('kelas');
    }

    // -----------------------------------------------------------------
    // Idempoten
    // -----------------------------------------------------------------

    public function test_menambah_mapel_yang_sudah_ada_melewati_kelas_yang_sudah_ada(): void
    {
        $this->tambah(['nama_mapel' => 'Matematika'])->assertSessionHasNoErrors();

        // Kelas II dihapus, jadi hanya itu yang bolong.
        MataPelajaran::where('nama_mapel', 'Matematika')
            ->where('kelas', Kelas::II->value)
            ->delete();

        $this->actingAs($this->admin)
            ->from(route('mata-pelajaran.index'))
            ->post('/mata-pelajaran', ['nama_mapel' => 'Matematika', 'semua_kelas' => 1])
            ->assertRedirect(route('mata-pelajaran.index'))
            ->assertSessionHas('status');

        $this->assertSame(6, MataPelajaran::where('nama_mapel', 'Matematika')->count());
        $this->assertDatabaseHas('mata_pelajarans', ['kelas' => Kelas::II->value]);
    }

    public function test_menekan_tambah_semua_kelas_dua_kali_tidak_menggandakan_data(): void
    {
        $this->tambah(['nama_mapel' => 'Matematika'])->assertSessionHasNoErrors();
        $this->tambah(['nama_mapel' => 'Matematika'])->assertSessionHasNoErrors();

        $this->assertDatabaseCount('mata_pelajarans', 6);
    }

    public function test_pesan_menyebut_kelas_yang_dilewati(): void
    {
        $this->tambah(['nama_mapel' => 'Matematika'])->assertSessionHasNoErrors();

        $this->actingAs($this->admin)
            ->post('/mata-pelajaran', ['nama_mapel' => 'Matematika', 'semua_kelas' => 1]);

        $pesan = session('status');
        $this->assertStringContainsString('tidak ada yang ditambahkan', $pesan);
    }

    // -----------------------------------------------------------------
    // Penyesuaian per kelas lewat filter kelas
    // -----------------------------------------------------------------

    public function test_mapel_boleh_dihapus_hanya_pada_satu_kelas_lewat_filter(): void
    {
        $this->tambah(['nama_mapel' => 'Matematika'])->assertSessionHasNoErrors();

        $response = $this->actingAs($this->admin)->get('/mata-pelajaran?kelas='.urlencode(Kelas::II->value));
        $response->assertOk();
        $response->assertSee('Matematika');

        $target = MataPelajaran::where('nama_mapel', 'Matematika')
            ->where('kelas', Kelas::II->value)
            ->sole();

        $this->actingAs($this->admin)
            ->delete('/mata-pelajaran/'.$target->id)
            ->assertRedirect(route('mata-pelajaran.index'));

        // Hanya kelas II yang kehilangan mapelnya.
        $this->assertDatabaseMissing('mata_pelajarans', [
            'nama_mapel' => 'Matematika',
            'kelas' => Kelas::II->value,
        ]);
        $this->assertSame(5, MataPelajaran::where('nama_mapel', 'Matematika')->count());
    }

    public function test_menghapus_mapel_satu_kelas_tidak_menyentuh_nilai_kelas_lain(): void
    {
        $this->tambah(['nama_mapel' => 'Matematika'])->assertSessionHasNoErrors();

        $siswa = User::factory()->create(['role' => 'siswa', 'kelas' => Kelas::II->value]);

        $mapelI = MataPelajaran::where('nama_mapel', 'Matematika')->where('kelas', Kelas::I->value)->sole();
        $mapelII = MataPelajaran::where('nama_mapel', 'Matematika')->where('kelas', Kelas::II->value)->sole();

        NilaiPengetahuanRapor::create([
            'user_id' => $siswa->id,
            'tahun_ajaran_id' => $this->tahunAjaran->id,
            'mapel_id' => $mapelI->id,
            'nilai' => 80,
            'deskripsi' => 'Baik',
        ]);
        NilaiPengetahuanRapor::create([
            'user_id' => $siswa->id,
            'tahun_ajaran_id' => $this->tahunAjaran->id,
            'mapel_id' => $mapelII->id,
            'nilai' => 85,
            'deskripsi' => 'Baik',
        ]);

        $this->actingAs($this->admin)->delete('/mata-pelajaran/'.$mapelII->id);

        $this->assertDatabaseMissing('nilai_pengetahuan_rapors', ['mapel_id' => $mapelII->id]);
        $this->assertDatabaseHas('nilai_pengetahuan_rapors', ['mapel_id' => $mapelI->id]);
    }

    public function test_pesan_hapus_menyebut_jumlah_nilai_yang_ikut_terhapus(): void
    {
        $this->tambah(['nama_mapel' => 'Matematika'])->assertSessionHasNoErrors();

        $siswa = User::factory()->create(['role' => 'siswa', 'kelas' => Kelas::III->value]);
        $mapelIII = MataPelajaran::where('nama_mapel', 'Matematika')->where('kelas', Kelas::III->value)->sole();

        NilaiPengetahuanRapor::create([
            'user_id' => $siswa->id,
            'tahun_ajaran_id' => $this->tahunAjaran->id,
            'mapel_id' => $mapelIII->id,
            'nilai' => 70,
            'deskripsi' => 'Cukup',
        ]);

        $this->actingAs($this->admin)->delete('/mata-pelajaran/'.$mapelIII->id);

        $this->assertStringContainsString('1 data nilai siswa ikut terhapus', session('status'));
    }

    public function test_filter_kelas_menampilkan_hanya_mapel_kelas_itu(): void
    {
        // Matematika ada di semua kelas, Informatika hanya di kelas VI.
        $this->tambah(['nama_mapel' => 'Matematika'])->assertSessionHasNoErrors();
        $this->actingAs($this->admin)->post('/mata-pelajaran', [
            'nama_mapel' => 'Informatika',
            'kelas' => Kelas::VI->value,
        ])->assertSessionHasNoErrors();

        $response = $this->actingAs($this->admin)->get('/mata-pelajaran?kelas='.urlencode(Kelas::VI->value));
        $response->assertOk();
        $response->assertSee('Informatika');
        $response->assertSee('Matematika');
        $this->assertCount(2, $response->viewData('mapels'));

        // Kelas III tidak punya Informatika.
        $response = $this->actingAs($this->admin)->get('/mata-pelajaran?kelas='.urlencode(Kelas::III->value));
        $response->assertOk();
        $response->assertSee('Matematika');
        $response->assertDontSee('Informatika');
        $this->assertCount(1, $response->viewData('mapels'));
    }

    public function test_tanpa_filter_menampilkan_seluruh_kelas(): void
    {
        $this->tambah(['nama_mapel' => 'Matematika'])->assertSessionHasNoErrors();
        $this->actingAs($this->admin)->post('/mata-pelajaran', [
            'nama_mapel' => 'Informatika',
            'kelas' => Kelas::VI->value,
        ])->assertSessionHasNoErrors();

        $response = $this->actingAs($this->admin)->get('/mata-pelajaran');

        $response->assertOk();
        $this->assertCount(7, $response->viewData('mapels'));
        $response->assertDontSee('Menampilkan');
    }

    public function test_halaman_terfilter_tetapa_menampilkan_hasil_kelas_itu(): void
    {
        $this->tambah(['nama_mapel' => 'Matematika'])->assertSessionHasNoErrors();

        $response = $this->actingAs($this->admin)
            ->get('/mata-pelajaran?kelas='.urlencode(Kelas::IV->value));

        $response->assertOk();
        $this->assertCount(1, $response->viewData('mapels'));
    }

    public function test_catatan_kelas_hanya_muncul_saat_menampilkan_semua_kelas(): void
    {
        $this->tambah(['nama_mapel' => 'Matematika'])->assertSessionHasNoErrors();
        $catatan = 'Mapel yang dipakai bersama semua kelas bisa disesuaikan per kelas';

        $semuaKelas = $this->actingAs($this->admin)->get('/mata-pelajaran');
        $semuaKelas->assertOk();
        $semuaKelas->assertSee($catatan);

        $satuKelas = $this->actingAs($this->admin)
            ->get('/mata-pelajaran?kelas='.urlencode(Kelas::II->value));
        $satuKelas->assertOk();
        $satuKelas->assertDontSee($catatan);
    }

    public function test_dropdown_kelas_langsung_menjalankan_filter(): void
    {
        $this->tambah(['nama_mapel' => 'Matematika'])->assertSessionHasNoErrors();

        $response = $this->actingAs($this->admin)->get('/mata-pelajaran');

        $response->assertOk();
        // Memilih kelas harus langsung memfilter tanpa perlu klik tombol lagi.
        $response->assertSee('onchange="this.form.submit()"', false);
    }

    public function test_memilih_semua_kelas_membatalkan_filter(): void
    {
        $this->tambah(['nama_mapel' => 'Matematika'])->assertSessionHasNoErrors();

        // Pilih "-- Semua Kelas --" di dropdown, hasilnya kembali seluruh kelas.
        $response = $this->actingAs($this->admin)
            ->from('/mata-pelajaran?kelas='.urlencode(Kelas::IV->value))
            ->get('/mata-pelajaran');

        $response->assertOk();
        $this->assertCount(6, $response->viewData('mapels'));
    }

    public function test_halaman_daftar_mengurutkan_kelas_dari_satu_ke_enam(): void
    {
        // Dimasukkan acak dan terbalik supaya urutan tampilan benar-benar diuji.
        foreach (['VI (Enam)', 'I (Satu)', 'IV (Empat)', 'II (Duap)', 'III (Tiga)'] as $kelas) {
            MataPelajaran::create([
                'nama_mapel' => $kelas === 'I (Satu)' ? 'Pangling' : 'Zzz',
                'kelas' => $kelas === 'II (Duap)' ? Kelas::II->value : $kelas,
                'is_aktif' => true,
            ]);
        }

        $response = $this->actingAs($this->admin)->get('/mata-pelajaran');

        $response->assertOk();

        $mapels = $response->viewData('mapels');

        $this->assertSame(
            [Kelas::I, Kelas::II, Kelas::III, Kelas::IV, Kelas::VI],
            $mapels->pluck('kelas')->map(fn ($k) => Kelas::from($k))->unique()->values()->all(),
            'Kelas harus urut I sampai VI, bukan alfabetis.'
        );
    }

    // -----------------------------------------------------------------
    // Akses
    // -----------------------------------------------------------------

    public function test_hanya_admin_yang_bisa_menambah_mapel(): void
    {
        $guru = User::factory()->create(['role' => 'guru', 'kelas' => null]);
        $guru->assignRoles(['guru']);

        $this->actingAs($guru)
            ->post('/mata-pelajaran', ['nama_mapel' => 'Matematika', 'semua_kelas' => 1])
            ->assertForbidden();

        $this->actingAs($guru)->get('/mata-pelajaran')->assertForbidden();

        $this->assertDatabaseCount('mata_pelajarans', 0);
    }
}
