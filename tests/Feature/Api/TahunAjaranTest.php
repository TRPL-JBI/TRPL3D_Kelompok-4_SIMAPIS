<?php

namespace Tests\Feature\Api;

use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TahunAjaranTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $siswa;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->siswa = User::factory()->create(['role' => 'siswa']);
    }

    public function test_can_list_tahun_ajaran(): void
    {
        TahunAjaran::factory()->count(3)->create();

        $this->actingAs($this->siswa, 'sanctum')
            ->getJson('/api/v1/tahun-ajaran')
            ->assertOk()
            ->assertJsonPath('data.total', 3);
    }

    public function test_can_get_active_tahun_ajaran(): void
    {
        $ta = TahunAjaran::factory()->create(['is_active' => true]);

        $this->actingAs($this->siswa, 'sanctum')
            ->getJson('/api/v1/tahun-ajaran/active')
            ->assertOk()
            ->assertJsonPath('data.id', $ta->id)
            ->assertJsonPath('data.is_active', true);
    }

    public function test_returns_null_when_no_active_tahun_ajaran(): void
    {
        TahunAjaran::factory()->create(['is_active' => false]);

        $this->actingAs($this->siswa, 'sanctum')
            ->getJson('/api/v1/tahun-ajaran/active')
            ->assertOk()
            ->assertJsonPath('data', null);
    }

    public function test_admin_can_store_tahun_ajaran(): void
    {
        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/tahun-ajaran', [
                'tahun_awal' => '2025',
                'tahun_akhir' => '2026',
                'semester' => 'Ganjil',
                'is_active' => true,
            ])
            ->assertCreated()
            ->assertJsonPath('data.label', '2025/2026 Semester Ganjil');
    }

    public function test_non_admin_cannot_store_tahun_ajaran(): void
    {
        $this->actingAs($this->siswa, 'sanctum')
            ->postJson('/api/v1/tahun-ajaran', [
                'tahun_awal' => '2025',
                'tahun_akhir' => '2026',
                'semester' => 'Ganjil',
            ])
            ->assertForbidden();
    }

    public function test_admin_can_update_tahun_ajaran(): void
    {
        $ta = TahunAjaran::factory()->create(['semester' => 'Ganjil']);

        $this->actingAs($this->admin, 'sanctum')
            ->putJson("/api/v1/tahun-ajaran/{$ta->id}", [
                'tahun_awal' => '2026',
                'tahun_akhir' => '2027',
                'semester' => 'Genap',
            ])
            ->assertOk()
            ->assertJsonPath('data.semester', 'Genap');
    }

    public function test_admin_can_delete_tahun_ajaran(): void
    {
        $ta = TahunAjaran::factory()->create();

        $this->actingAs($this->admin, 'sanctum')
            ->deleteJson("/api/v1/tahun-ajaran/{$ta->id}")
            ->assertOk();

        $this->assertDatabaseMissing('tahun_ajarans', ['id' => $ta->id]);
    }

    public function test_admin_can_get_wali_kelas(): void
    {
        $ta = TahunAjaran::factory()->create();
        $guru = User::factory()->create(['role' => 'guru']);

        $this->actingAs($this->admin, 'sanctum')
            ->getJson("/api/v1/tahun-ajaran/{$ta->id}/wali-kelas")
            ->assertOk()
            ->assertJsonStructure([
                'data' => ['tahun_ajaran', 'kelas_list', 'daftar_guru'],
            ]);
    }

    public function test_admin_can_update_wali_kelas(): void
    {
        $ta = TahunAjaran::factory()->create();
        $guru = User::factory()->create(['role' => 'guru']);

        $this->actingAs($this->admin, 'sanctum')
            ->putJson("/api/v1/tahun-ajaran/{$ta->id}/wali-kelas", [
                'guru_i_satu' => $guru->id,
            ])
            ->assertOk();

        $this->assertDatabaseHas('wali_kelas', [
            'tahun_ajaran_id' => $ta->id,
            'kelas' => 'I (Satu)',
            'guru_id' => $guru->id,
        ]);
    }

    public function test_non_admin_cannot_update_wali_kelas(): void
    {
        $ta = TahunAjaran::factory()->create();

        $this->actingAs($this->siswa, 'sanctum')
            ->putJson("/api/v1/tahun-ajaran/{$ta->id}/wali-kelas", [
                'guru_i_satu' => 1,
            ])
            ->assertForbidden();
    }

    public function test_returns_404_for_nonexistent_tahun_ajaran(): void
    {
        $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/tahun-ajaran/9999/wali-kelas')
            ->assertNotFound();
    }
}
