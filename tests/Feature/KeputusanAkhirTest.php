<?php

namespace Tests\Feature;

use App\Models\KenaikanKelas;
use App\Models\MataPelajaran;
use App\Models\NilaiPengetahuanRapor;
use App\Models\Role;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Models\WaliKelas;
use App\Services\KenaikanKelasService;
use App\Services\RaporPdfService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Keputusan akhir kelas (naik / tinggal kelas) pada menu Akademik.
 *
 * Kontrak utama yang diuji di sini:
 *  - kelas siswa berubah saat keputusan DISIMPAN, bukan saat rapor dicetak;
 *  - keputusan idempoten (naik dua kali tetap satu tingkat);
 *  - membalik keputusan mengembalikan ke kelas asal dan tetap tercatat;
 *  - rapor Genap selalu dicetak atas nama kelas asal;
 *  - hanya guru kelas yang bersangkutan yang boleh memutuskan.
 */
class KeputusanAkhirTest extends TestCase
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

    public function test_menyimpan_naik_kelas_langsung_mengubah_kelas_siswa(): void
    {
        $this->putuskan([$this->siswa->id => 'naik'])
            ->assertRedirect($this->halaman())
            ->assertSessionHasNoErrors();

        $this->assertSame(self::KELAS_LAIN, $this->siswa->fresh()->kelas);
        $this->assertDatabaseHas('kenaikan_kelas', [
            'user_id' => $this->siswa->id,
            'tahun_ajaran_id' => $this->genap->id,
            'keputusan' => 'naik',
            'kelas_asal' => self::KELAS,
            'kelas_tujuan' => self::KELAS_LAIN,
            'decided_by' => $this->guru->id,
        ]);
    }

    public function test_menyimpan_tinggal_kelas_tidak_mengubah_kelas(): void
    {
        $this->putuskan([$this->siswa->id => 'tidak'])->assertSessionHasNoErrors();

        $this->assertSame(self::KELAS, $this->siswa->fresh()->kelas);
        $this->assertDatabaseHas('kenaikan_kelas', [
            'user_id' => $this->siswa->id,
            'keputusan' => 'tidak',
            'kelas_asal' => self::KELAS,
            'kelas_tujuan' => self::KELAS,
        ]);
    }

    public function test_keputusan_naik_adalah_idempoten(): void
    {
        $this->putuskan([$this->siswa->id => 'naik'])->assertSessionHasNoErrors();
        $this->putuskan([$this->siswa->id => 'naik'])->assertSessionHasNoErrors();

        // Tetap satu tingkat, tidak menjadi III (Tiga).
        $this->assertSame(self::KELAS_LAIN, $this->siswa->fresh()->kelas);
        $this->assertDatabaseCount('kenaikan_kelas', 1);
    }

    public function test_membalik_naik_jadi_tinggal_mengembalikan_kelas_asal(): void
    {
        $this->putuskan([$this->siswa->id => 'naik'])->assertSessionHasNoErrors();
        $this->putuskan([$this->siswa->id => 'tidak'])->assertSessionHasNoErrors();

        $this->assertSame(self::KELAS, $this->siswa->fresh()->kelas);

        // Keputusan tetap tercatat (dibedakan dari "belum diputuskan").
        $this->assertDatabaseHas('kenaikan_kelas', [
            'user_id' => $this->siswa->id,
            'keputusan' => 'tidak',
            'kelas_asal' => self::KELAS,
            'kelas_tujuan' => self::KELAS,
        ]);
    }

    public function test_keputusan_naik_lalu_tidak_lalu_naik_tidak_geser_kelas_berkali_kali(): void
    {
        $this->putuskan([$this->siswa->id => 'naik'])->assertSessionHasNoErrors();
        $this->putuskan([$this->siswa->id => 'tidak'])->assertSessionHasNoErrors();
        $this->putuskan([$this->siswa->id => 'naik'])->assertSessionHasNoErrors();

        $this->assertSame(self::KELAS_LAIN, $this->siswa->fresh()->kelas);
        $this->assertDatabaseCount('kenaikan_kelas', 1);
    }

    public function test_kenaikan_massal_menaikkan_semua_siswa_di_kelas(): void
    {
        $a = $this->buatSiswa(self::KELAS);
        $b = $this->buatSiswa(self::KELAS);
        $c = $this->buatSiswa(self::KELAS);

        $this->putuskan([
            $this->siswa->id => 'naik',
            $a->id => 'naik',
            $b->id => 'naik',
            $c->id => 'naik',
        ])->assertSessionHasNoErrors();

        foreach ([$this->siswa, $a, $b, $c] as $s) {
            $this->assertSame(self::KELAS_LAIN, $s->fresh()->kelas);
        }

        $this->assertDatabaseCount('kenaikan_kelas', 4);
    }

    public function test_bisa_naikkan_satu_siswa_saja_sisanya_tinggal_kelas(): void
    {
        $a = $this->buatSiswa(self::KELAS);

        $this->putuskan([
            $this->siswa->id => 'naik',
            $a->id => 'tidak',
        ])->assertSessionHasNoErrors();

        $this->assertSame(self::KELAS_LAIN, $this->siswa->fresh()->kelas);
        $this->assertSame(self::KELAS, $a->fresh()->kelas);
    }

    public function test_nilai_kosong_diabaikan_tanpa_menggagalkan_yang_lain(): void
    {
        $a = $this->buatSiswa(self::KELAS);

        // Baris kosong berarti "lewati", bukan error.
        $this->putuskan([
            $this->siswa->id => 'naik',
            $a->id => '',
        ])->assertSessionHasNoErrors();

        $this->assertSame(self::KELAS_LAIN, $this->siswa->fresh()->kelas);
        $this->assertSame(self::KELAS, $a->fresh()->kelas);
        $this->assertDatabaseCount('kenaikan_kelas', 1);
    }

    public function test_seluruh_baris_kosong_ditolak(): void
    {
        $this->putuskan([$this->siswa->id => ''])->assertSessionHas('error');

        $this->assertSame(self::KELAS, $this->siswa->fresh()->kelas);
        $this->assertDatabaseCount('kenaikan_kelas', 0);
    }

    public function test_semester_ganjil_menolak_keputusan(): void
    {
        $ganjil = TahunAjaran::factory()->aktif()->create(['semester' => 'Ganjil']);
        $this->genap->update(['is_active' => false]);
        WaliKelas::create(['tahun_ajaran_id' => $ganjil->id, 'kelas' => self::KELAS, 'guru_id' => $this->guru->id]);

        $this->actingAs($this->guru)
            ->from('/akademik?tahun_ajaran_id='.$ganjil->id.'&kelas='.urlencode(self::KELAS))
            ->post('/akademik/keputusan', [
                'tahun_ajaran_id' => $ganjil->id,
                'keputusan' => [$this->siswa->id => 'naik'],
            ])
            ->assertSessionHas('error');

        $this->assertSame(self::KELAS, $this->siswa->fresh()->kelas);
        $this->assertDatabaseCount('kenaikan_kelas', 0);
    }

    public function test_guru_tidak_bisa_memutuskan_siswa_kelas_lain(): void
    {
        $asing = $this->buatSiswa('V (Lima)');

        $this->putuskan([$asing->id => 'naik'])->assertForbidden();

        $this->assertSame('V (Lima)', $asing->fresh()->kelas);
        $this->assertDatabaseCount('kenaikan_kelas', 0);
    }

    public function test_siswa_tidak_bisa_memutuskan_keputusan(): void
    {
        $this->putuskan([$this->siswa->id => 'naik'], $this->siswa)->assertForbidden();

        $this->assertSame(self::KELAS, $this->siswa->fresh()->kelas);
    }

    public function test_batalkan_keputusan_mengembalikan_kelas_dan_menghapus_catatan(): void
    {
        $this->putuskan([$this->siswa->id => 'naik'])->assertSessionHasNoErrors();

        $this->actingAs($this->guru)
            ->from($this->halaman())
            ->post('/akademik/keputusan/batal', [
                'tahun_ajaran_id' => $this->genap->id,
                'siswa_id' => $this->siswa->id,
            ])
            ->assertRedirect($this->halaman())
            ->assertSessionHasNoErrors();

        $this->assertSame(self::KELAS, $this->siswa->fresh()->kelas);
        $this->assertDatabaseCount('kenaikan_kelas', 0);
    }

    public function test_mencetak_rapor_tidak_lagi_mengubah_kelas_siswa(): void
    {
        $this->actingAs($this->guru)
            ->post('/cetak-rapor/siswa', [
                'siswa_id' => $this->siswa->id,
                'tahun_ajaran_id' => $this->genap->id,
                'keputusan' => 'naik',
            ])
            ->assertOk();

        // Mencetak tidak boleh menaikkan kelas; itu tugas endpoint keputusan.
        $this->assertSame(self::KELAS, $this->siswa->fresh()->kelas);
        $this->assertDatabaseCount('kenaikan_kelas', 0);
    }

    public function test_rapor_dicetak_tetap_memakai_kelas_asal_setelah_siswa_naik(): void
    {
        MataPelajaran::create(['nama_mapel' => 'Matematika', 'kelas' => self::KELAS, 'is_aktif' => true]);
        MataPelajaran::create(['nama_mapel' => 'IPA', 'kelas' => self::KELAS_LAIN, 'is_aktif' => true]);

        $this->putuskan([$this->siswa->id => 'naik'])->assertSessionHasNoErrors();
        $this->assertSame(self::KELAS_LAIN, $this->siswa->fresh()->kelas);

        // Kelas rapor harus kelas asal, bukan kelas tujuan. Kalau salah, PDF
        // akan memakai mapel kelas yang salah.
        $kenaikan = app(KenaikanKelasService::class);
        $this->assertSame(self::KELAS, $kenaikan->kelasRapor($this->siswa->fresh(), $this->genap));

        $this->actingAs($this->guru)
            ->post('/cetak-rapor/siswa', [
                'siswa_id' => $this->siswa->id,
                'tahun_ajaran_id' => $this->genap->id,
            ])
            ->assertOk();
    }

    public function test_keputusan_tersimpan_menang_atas_nilai_request_saat_mencetak(): void
    {
        $this->putuskan([$this->siswa->id => 'tidak'])->assertSessionHasNoErrors();

        $this->actingAs($this->guru)
            ->post('/cetak-rapor/siswa', [
                'siswa_id' => $this->siswa->id,
                'tahun_ajaran_id' => $this->genap->id,
                'keputusan' => 'naik',
            ])
            ->assertOk();

        // Keputusan tersimpan 'tidak' harus dipakai, bukan nilai request 'naik'.
        $keputusan = app(KenaikanKelasService::class)
            ->keputusanEfektif($this->siswa, $this->genap, 'naik');

        $this->assertSame(KenaikanKelas::TIDAK, $keputusan);
    }

    public function test_siswa_kelas_enam_tidak_naik_karena_sudah_lulus(): void
    {
        $lulus = $this->buatSiswa('VI (Enam)');
        WaliKelas::create(['tahun_ajaran_id' => $this->genap->id, 'kelas' => 'VI (Enam)', 'guru_id' => $this->guru->id]);

        $this->putuskan([$lulus->id => 'naik'])->assertSessionHasNoErrors();

        $this->assertSame('VI (Enam)', $lulus->fresh()->kelas);
        $this->assertNull(RaporPdfService::kelasBerikut('VI (Enam)'));
    }

    public function test_halaman_akademik_menampilkan_keputusan_yang_tersimpan(): void
    {
        // Siswa yang memutuskan "tinggal" tetap terlihat di kelas asalnya.
        $this->putuskan([$this->siswa->id => 'tidak'])->assertSessionHasNoErrors();
        $belum = $this->buatSiswa(self::KELAS);

        $this->actingAs($this->guru)
            ->get($this->halaman())
            ->assertOk()
            ->assertSee($this->siswa->nama)
            ->assertSee($belum->nama)
            ->assertSee('Tersimpan: Tinggal')
            ->assertSee('Belum diputuskan');
    }

    public function test_halaman_menyediakan_modal_konfirmasi_keputusan_di_tengah_layar(): void
    {
        $this->actingAs($this->guru)
            ->get($this->halaman())
            ->assertOk()
            // Modal konfirmasi tersedia dan berisi teks yang jelas.
            ->assertSee('id="modal-keputusan"', false)
            ->assertSee('Simpan Keputusan Akhir?')
            ->assertSee('modal-keputusan-box', false)
            // Data untuk menyusun pesan konfirmasi ikut dikirim ke select.
            ->assertSee('data-nama="'.$this->siswa->nama.'"', false)
            ->assertSee('data-kelas="'.self::KELAS.'"', false)
            ->assertSee('data-naik-ke="'.self::KELAS_LAIN.'"', false)
            // Konfirmasi bawaan browser sudah diganti modal, bukan dobel.
            ->assertDontSee("confirm('Simpan keputusan akhir kelas", false);
    }

    public function test_siswa_yang_sudah_naik_tetap_terlihat_di_kelas_asal(): void
    {
        // Siswa naik kelas: kolom users.kelas sudah jadi II (Dua), tapi rapornya
        // tetap milik kelas asal I (Satu) sehingga guru masih butuh melihatnya.
        $this->putuskan([$this->siswa->id => 'naik'])->assertSessionHasNoErrors();

        $this->assertSame(self::KELAS_LAIN, $this->siswa->fresh()->kelas);

        $this->actingAs($this->guru)
            ->get($this->halaman())
            ->assertOk()
            ->assertSee($this->siswa->nama)
            ->assertSee('Tersimpan: Naik')
            ->assertSee('Naik ke '.self::KELAS_LAIN);

        // Dia juga muncul di kelas tujuan, karena kelasnya sudah wirklich berubah.
        WaliKelas::create(['tahun_ajaran_id' => $this->genap->id, 'kelas' => self::KELAS_LAIN, 'guru_id' => $this->guru->id]);

        $this->actingAs($this->guru)
            ->get('/akademik?tahun_ajaran_id='.$this->genap->id.'&kelas='.urlencode(self::KELAS_LAIN))
            ->assertOk()
            ->assertSee($this->siswa->nama)
            ->assertSee('Tersimpan: Naik');
    }

    public function test_rapor_siswa_yang_naik_masih_bisa_dibuka_guru_kelas_asal(): void
    {
        $mapel = MataPelajaran::create([
            'nama_mapel' => 'Matematika',
            'kelas' => self::KELAS,
            'is_aktif' => true,
        ]);

        NilaiPengetahuanRapor::create([
            'user_id' => $this->siswa->id,
            'tahun_ajaran_id' => $this->genap->id,
            'mapel_id' => $mapel->id,
            'nilai' => 88,
        ]);

        $this->putuskan([$this->siswa->id => 'naik'])->assertSessionHasNoErrors();

        $response = $this->actingAs($this->guru)
            ->get('/akademik/nilai/'.$this->siswa->id.'?tahun_ajaran_id='.$this->genap->id.'&kelas='.urlencode(self::KELAS));

        $response->assertOk();
        $response->assertSee('Matematika');
        $response->assertSee('88', false);
        $response->assertSee('sudah dikunci');
    }

    public function test_mapel_yang_tampil_adalah_mapel_kelas_asal_bukan_kelas_tujuan(): void
    {
        MataPelajaran::create(['nama_mapel' => 'Matematika Asal', 'kelas' => self::KELAS, 'is_aktif' => true]);
        MataPelajaran::create(['nama_mapel' => 'Informatika Tujuan', 'kelas' => self::KELAS_LAIN, 'is_aktif' => true]);

        $this->putuskan([$this->siswa->id => 'naik'])->assertSessionHasNoErrors();

        $response = $this->actingAs($this->guru)
            ->get('/akademik/nilai/'.$this->siswa->id.'?tahun_ajaran_id='.$this->genap->id.'&kelas='.urlencode(self::KELAS));

        $response->assertOk();
        $response->assertSee('Matematika Asal');
        $response->assertDontSee('Informatika Tujuan');
    }

    public function test_form_rapor_yang_sudah_naik_tidak_lagi_bisa_disimpan(): void
    {
        $mapel = MataPelajaran::create([
            'nama_mapel' => 'Matematika',
            'kelas' => self::KELAS,
            'is_aktif' => true,
        ]);

        $this->putuskan([$this->siswa->id => 'naik'])->assertSessionHasNoErrors();

        // Tombol Simpan tidak ada lagi di form.
        $this->actingAs($this->guru)
            ->get('/akademik/nilai/'.$this->siswa->id.'?tahun_ajaran_id='.$this->genap->id.'&kelas='.urlencode(self::KELAS))
            ->assertOk()
            ->assertDontSee('Simpan Data Rapor');

        // Dan crafted request tetap ditolak di sisi server.
        $this->actingAs($this->guru)
            ->from('/akademik/nilai/'.$this->siswa->id.'?tahun_ajaran_id='.$this->genap->id.'&kelas='.urlencode(self::KELAS))
            ->post('/akademik/nilai/'.$this->siswa->id, [
                'tahun_ajaran_id' => $this->genap->id,
                'mapel' => [$mapel->id => 55],
            ])
            ->assertSessionHas('error');

        $this->assertDatabaseMissing('nilai_pengetahuan_rapors', [
            'user_id' => $this->siswa->id,
            'mapel_id' => $mapel->id,
        ]);
    }

    public function test_siswa_naik_hilang_dari_akademik_guru_setelah_admin_tertentu_tahun_ajaran_baru(): void
    {
        $this->putuskan([$this->siswa->id => 'naik'])->assertSessionHasNoErrors();

        // Selama tahun ajaran lama masih aktif, siswanya tetap ada.
        $this->actingAs($this->guru)
            ->get($this->halaman())
            ->assertOk()
            ->assertSee($this->siswa->nama);

        // Admin menetapkan tahun ajaran baru (setahun setelah Genap keputusan):
        // tahun lama tidak aktif lagi.
        $baru = TahunAjaran::factory()->create([
            'tahun_awal' => (string) ((int) $this->genap->tahun_awal + 1),
            'tahun_akhir' => (string) ((int) $this->genap->tahun_akhir + 1),
            'semester' => 'Ganjil',
            'is_active' => true,
        ]);
        TahunAjaran::where('id', '!=', $baru->id)->update(['is_active' => false]);

        // Guru belum ditugaskan di kelas mana pun pada tahun baru, jadi kelas
        // yang sama sudah tidak boleh dibuka untuk tahun baru.
        $this->actingAs($this->guru)
            ->get('/akademik?kelas='.urlencode(self::KELAS))
            ->assertForbidden();

        // Begitu guru ditugaskan lagi di kelas yang sama, siswa yang sudah naik
        // tidak ikut muncul, karena keputusannya milik tahun ajaran lama.
        WaliKelas::create(['tahun_ajaran_id' => $baru->id, 'kelas' => self::KELAS, 'guru_id' => $this->guru->id]);

        $this->actingAs($this->guru)
            ->get('/akademik?tahun_ajaran_id='.$baru->id.'&kelas='.urlencode(self::KELAS))
            ->assertOk()
            ->assertDontSee($this->siswa->nama);
    }

    /**
     * Kelas hasil kenaikan baru berlaku mulai tahun ajaran BERIKUTNYA. Maka
     * saat guru membuka tahun ajaran sebelum keputusan, siswa harus tetap
     * berada di kelas asalnya dan tidak muncul di kelas hasil naiknya.
     */
    public function test_tahun_ajaran_lama_tetap_menampilkan_siswa_di_kelas_asal(): void
    {
        $awal = $this->genap->tahun_awal;
        $akhir = $this->genap->tahun_akhir;

        // Ganjil satu tahun ajaran dengan Genap tempat keputusan dibuat.
        $ganjil = TahunAjaran::factory()->create([
            'tahun_awal' => $awal,
            'tahun_akhir' => $akhir,
            'semester' => 'Ganjil',
        ]);
        WaliKelas::create(['tahun_ajaran_id' => $ganjil->id, 'kelas' => self::KELAS, 'guru_id' => $this->guru->id]);
        WaliKelas::create(['tahun_ajaran_id' => $ganjil->id, 'kelas' => self::KELAS_LAIN, 'guru_id' => $this->guru->id]);

        $this->putuskan([$this->siswa->id => 'naik'])->assertSessionHasNoErrors();
        $this->assertSame(self::KELAS_LAIN, $this->siswa->fresh()->kelas);

        // Admin membuka kembali tahun ajaran Ganjil yang lebih lama: satu-satunya
        // tahun aktif, karena halaman Akademik hanya melayani tahun aktif.
        $ganjil->update(['is_active' => true]);
        $this->genap->update(['is_active' => false]);

        // Di Ganjil satu tahun ajaran yang sama (sebelum kenaikan berlaku),
        // siswa tetap tampil di kelas asal.
        $this->actingAs($this->guru)
            ->get('/akademik?tahun_ajaran_id='.$ganjil->id.'&kelas='.urlencode(self::KELAS))
            ->assertOk()
            ->assertSee($this->siswa->nama);

        // Dan TIDAK muncul di kelas hasil naik pada tahun itu.
        $this->actingAs($this->guru)
            ->get('/akademik?tahun_ajaran_id='.$ganjil->id.'&kelas='.urlencode(self::KELAS_LAIN))
            ->assertOk()
            ->assertDontSee($this->siswa->nama);
    }

    /**
     * Tahun ajaran sebelum keputusan (mis. Genap tahun sebelumnya) juga harus
     * menampilkan siswa di kelas asalnya, bukan di kelas hasil naiknya.
     */
    public function test_tahun_ajaran_sebelum_keputusan_tidak_menampilkan_kelas_hasil_naik(): void
    {
        $sebelum = TahunAjaran::factory()->create([
            'tahun_awal' => (string) ((int) $this->genap->tahun_awal - 1),
            'tahun_akhir' => (string) ((int) $this->genap->tahun_akhir - 1),
            'semester' => 'Genap',
        ]);
        WaliKelas::create(['tahun_ajaran_id' => $sebelum->id, 'kelas' => self::KELAS, 'guru_id' => $this->guru->id]);
        WaliKelas::create(['tahun_ajaran_id' => $sebelum->id, 'kelas' => self::KELAS_LAIN, 'guru_id' => $this->guru->id]);

        $this->putuskan([$this->siswa->id => 'naik'])->assertSessionHasNoErrors();

        $sebelum->update(['is_active' => true]);
        $this->genap->update(['is_active' => false]);

        $this->actingAs($this->guru)
            ->get('/akademik?tahun_ajaran_id='.$sebelum->id.'&kelas='.urlencode(self::KELAS))
            ->assertOk()
            ->assertSee($this->siswa->nama);

        $this->actingAs($this->guru)
            ->get('/akademik?tahun_ajaran_id='.$sebelum->id.'&kelas='.urlencode(self::KELAS_LAIN))
            ->assertOk()
            ->assertDontSee($this->siswa->nama);
    }

    public function test_siswa_role_tidak_boleh_mencetak_rapor(): void
    {
        $korban = $this->buatSiswa(self::KELAS);

        $this->actingAs($this->korban())
            ->post('/cetak-rapor/siswa', [
                'siswa_id' => $korban->id,
                'tahun_ajaran_id' => $this->genap->id,
            ])
            ->assertForbidden();
    }

    private function korban(): User
    {
        $user = User::factory()->create(['role' => 'siswa', 'kelas' => null]);
        $user->assignRoles(['siswa']);

        return $user;
    }
}
