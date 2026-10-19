<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\TemplateRapor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * Template rapor tidak lagi memilih kelas.
 *
 * Format kop rapor seragam untuk semua kelas, jadi admin bebas menyimpan banyak
 * template, tetapi hanya satu template berstatus aktif yang dipakai saat rapor
 * dicetak. Mata pelajaran yang tampil tetap mengikuti kelas masing-masing siswa.
 */
class TemplateRaporTanpaKelasTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['kode' => 'admin'], ['label' => 'Administrator']);
        $this->admin = User::factory()->create(['role' => 'admin', 'kelas' => null]);
        $this->admin->assignRoles(['admin']);
    }

    private function simpan(string $namaSekolah)
    {
        return $this->actingAs($this->admin)->post('/template-rapor', [
            'nama_sekolah' => $namaSekolah,
        ]);
    }

    // -----------------------------------------------------------------
    // Tidak ada kelas lagi
    // -----------------------------------------------------------------

    public function test_tabel_template_rapor_tidak_punya_kolom_kelas(): void
    {
        $this->assertFalse(
            Schema::hasColumn('template_rapors', 'kelas'),
            'Kolom kelas harus dihapus dari template_rapors.'
        );
        $this->assertTrue(Schema::hasColumn('template_rapors', 'is_aktif'));
    }

    public function test_template_tetap_bisa_dibuat_tanpa_memilih_kelas(): void
    {
        $this->simpan('SD Negeri 1 Tianjin')
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('template-rapor.index'));

        $this->assertDatabaseHas('template_rapors', ['nama_sekolah' => 'SD Negeri 1 Tianjin']);
    }

    public function test_form_tambah_tidak_lagi_menampilkan_dropdown_kelas(): void
    {
        $response = $this->actingAs($this->admin)->get('/template-rapor/create');

        $response->assertOk();
        $response->assertDontSee('name="kelas"', false);
    }

    public function test_form_edit_tidak_lagi_menampilkan_dropdown_kelas(): void
    {
        $template = TemplateRapor::create([
            'nama_sekolah' => 'SD Negeri 1 Tianjin',
            'is_aktif' => true,
        ]);

        $response = $this->actingAs($this->admin)->get('/template-rapor/'.$template->id.'/edit');

        $response->assertOk();
        $response->assertDontSee('name="kelas"', false);
    }

    public function test_nama_sekolah_masih_wajib_diisi(): void
    {
        $this->actingAs($this->admin)
            ->post('/template-rapor', ['nama_sekolah' => ''])
            ->assertSessionHasErrors('nama_sekolah');
    }

    public function test_hanya_admin_yang_bisa_mengelola_template(): void
    {
        $guru = User::factory()->create(['role' => 'guru', 'kelas' => null]);
        $guru->assignRoles(['guru']);

        $this->actingAs($guru)->get('/template-rapor')->assertForbidden();
        $this->actingAs($guru)->post('/template-rapor', ['nama_sekolah' => 'SD'])->assertForbidden();
    }

    // -----------------------------------------------------------------
    // Hanya satu template aktif
    // -----------------------------------------------------------------

    public function test_template_pertama_langsung_aktif(): void
    {
        $this->simpan('SD Negeri 1 Tianjin');

        $this->assertTrue(TemplateRapor::first()->is_aktif);
    }

    public function test_template_berikutnya_disimpan_sebagai_cadangan(): void
    {
        $this->simpan('SD Negeri 1 Tianjin');
        $this->simpan('SD Negeri 2 Bengkak');

        $this->assertSame(2, TemplateRapor::count());
        $this->assertSame(1, TemplateRapor::aktif()->count());
        $this->assertTrue(TemplateRapor::where('nama_sekolah', 'SD Negeri 1 Tianjin')->first()->is_aktif);
    }

    public function test_mengaktifkan_template_menonaktifkan_template_lain(): void
    {
        $this->simpan('SD Negeri 1 Tianjin');
        $this->simpan('SD Negeri 2 Bengkak');

        $cadangan = TemplateRapor::where('nama_sekolah', 'SD Negeri 2 Bengkak')->first();

        $this->actingAs($this->admin)
            ->post('/template-rapor/'.$cadangan->id.'/aktifkan')
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('template-rapor.index'));

        $this->assertSame(1, TemplateRapor::aktif()->count(), 'Harus ada tepat satu template aktif.');
        $this->assertTrue($cadangan->refresh()->is_aktif);
        $this->assertFalse(TemplateRapor::where('nama_sekolah', 'SD Negeri 1 Tianjin')->first()->is_aktif);
    }

    public function test_mengaktifkan_template_yang_sudah_aktif_tidak_mengganggu_yang_lain(): void
    {
        $this->simpan('SD Negeri 1 Tianjin');
        $this->simpan('SD Negeri 2 Bengkak');

        $aktif = TemplateRapor::aktif()->first();
        $cadangan = TemplateRapor::where('is_aktif', false)->first();

        $this->actingAs($this->admin)->post('/template-rapor/'.$aktif->id.'/aktifkan');

        $this->assertSame(1, TemplateRapor::aktif()->count());
        $this->assertTrue($aktif->refresh()->is_aktif);
        $this->assertFalse($cadangan->refresh()->is_aktif);
    }

    public function test_template_yang_dipakai_adalah_yang_berstatus_aktif(): void
    {
        $this->simpan('SD Negeri 1 Tianjin');
        $this->simpan('SD Negeri 2 Bengkak');

        $cadangan = TemplateRapor::where('nama_sekolah', 'SD Negeri 2 Bengkak')->first();

        $this->assertSame('SD Negeri 1 Tianjin', TemplateRapor::yangDipakai()->nama_sekolah);

        $this->actingAs($this->admin)->post('/template-rapor/'.$cadangan->id.'/aktifkan');

        $this->assertSame(
            'SD Negeri 2 Bengkak',
            TemplateRapor::yangDipakai()->nama_sekolah,
            'Setelah diaktifkan, template itulah yang dipakai.'
        );
    }

    public function test_tidak_ada_template_aktif_menghasilkan_null(): void
    {
        $this->assertNull(TemplateRapor::yangDipakai());
    }

    public function test_menghapus_template_aktif_mengalihkan_ke_template_lain(): void
    {
        $this->simpan('SD Negeri 1 Tianjin');
        $this->simpan('SD Negeri 2 Bengkak');

        $aktif = TemplateRapor::aktif()->first();

        $this->actingAs($this->admin)
            ->delete('/template-rapor/'.$aktif->id)
            ->assertSessionHasNoErrors();

        $this->assertSame(1, TemplateRapor::count());
        $this->assertSame(
            'SD Negeri 2 Bengkak',
            TemplateRapor::yangDipakai()->nama_sekolah,
            'Rapor harus tetap punya template aktif setelah template aktif dihapus.'
        );
    }

    public function test_menghapus_template_terakhir_tidak_meninggalkan_template_aktif_hantu(): void
    {
        $this->simpan('SD Negeri 1 Tianjin');

        $this->actingAs($this->admin)->delete('/template-rapor/'.TemplateRapor::first()->id);

        $this->assertSame(0, TemplateRapor::count());
        $this->assertNull(TemplateRapor::yangDipakai());
    }

    public function test_memperbarui_template_tidak_mengubah_status_aktif(): void
    {
        $this->simpan('SD Negeri 1 Tianjin');
        $this->simpan('SD Negeri 2 Bengkak');

        $aktif = TemplateRapor::aktif()->first();

        $this->actingAs($this->admin)
            ->put('/template-rapor/'.$aktif->id, [
                'nama_sekolah' => 'SD Negeri 1 Tianjin Baru',
                'is_aktif' => false,
            ])
            ->assertSessionHasNoErrors();

        $this->assertTrue($aktif->refresh()->is_aktif, 'Status aktif harus tetap.');
        $this->assertSame('SD Negeri 1 Tianjin Baru', $aktif->nama_sekolah);
    }

    public function test_memperbarui_template_cadangan_tidak_mengaktifkannya(): void
    {
        $this->simpan('SD Negeri 1 Tianjin');
        $this->simpan('SD Negeri 2 Bengkak');

        $cadangan = TemplateRapor::where('is_aktif', false)->first();

        $this->actingAs($this->admin)
            ->put('/template-rapor/'.$cadangan->id, ['nama_sekolah' => 'SD Negeri 3 Karangsari'])
            ->assertSessionHasNoErrors();

        $this->assertFalse($cadangan->refresh()->is_aktif, 'Edit tidak boleh aktifkan template.');
        $this->assertSame('SD Negeri 3 Karangsari', $cadangan->nama_sekolah);
    }

    // -----------------------------------------------------------------
    // Daftar template
    // -----------------------------------------------------------------

    public function test_daftar_template_menampilkan_status_dan_tombol_aktifkan(): void
    {
        $this->simpan('SD Negeri 1 Tianjin');
        $this->simpan('SD Negeri 2 Bengkak');

        $response = $this->actingAs($this->admin)->get('/template-rapor');

        $response->assertOk();
        $response->assertSee('Dipakai');
        $response->assertSee('Cadangan');
        // Hanya template cadangan yang punya tombol Aktifkan.
        $this->assertSame(1, substr_count($response->getContent(), 'Jadikan Aktif'));
    }

    public function test_daftar_template_tidak_menampilkan_kolom_kelas(): void
    {
        $this->simpan('SD Negeri 1 Tianjin');

        $response = $this->actingAs($this->admin)->get('/template-rapor');

        $response->assertOk();
        $response->assertDontSee('<th>Kelas</th>', false);
    }

    public function test_template_aktif_didahulukan_di_daftar(): void
    {
        $this->simpan('SD Negeri 1 Tianjin');
        $this->simpan('SD Negeri 2 Bengkak');
        $this->simpan('SD Negeri 3 Karangsari');

        $kedua = TemplateRapor::orderBy('id')->skip(1)->first();

        $this->actingAs($this->admin)->post('/template-rapor/'.$kedua->id.'/aktifkan');

        $response = $this->actingAs($this->admin)->get('/template-rapor');

        $this->assertSame(
            $kedua->id,
            $response->viewData('templates')->first()->id,
            'Template aktif harus tampil paling atas.'
        );
    }

    public function test_daftar_kosong_menyuruh_admin_menambah_template(): void
    {
        $response = $this->actingAs($this->admin)->get('/template-rapor');

        $response->assertOk();
        $response->assertSee('Belum ada template rapor');
    }
}
