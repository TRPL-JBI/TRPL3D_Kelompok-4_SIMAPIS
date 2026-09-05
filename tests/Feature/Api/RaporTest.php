<?php

namespace Tests\Feature\Api;

use App\Models\Rapor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class RaporTest extends TestCase
{
    use RefreshDatabase;

    private User $guru;

    private User $siswa;

    protected function setUp(): void
    {
        parent::setUp();

        $this->guru = User::factory()->create(['role' => 'guru']);
        $this->siswa = User::factory()->create(['role' => 'siswa', 'kelas' => 'VI (Enam)']);
    }

    public function test_guru_can_list_rapor(): void
    {
        Rapor::factory()->count(3)->create();

        $this->actingAs($this->guru, 'sanctum')
            ->getJson('/api/v1/rapor')
            ->assertOk()
            ->assertJsonPath('data.total', 3);
    }

    public function test_siswa_can_only_see_own_rapor(): void
    {
        Rapor::factory()->create(['user_id' => $this->siswa->id]);
        Rapor::factory()->create();

        $this->actingAs($this->siswa, 'sanctum')
            ->getJson('/api/v1/rapor')
            ->assertOk()
            ->assertJsonPath('data.total', 1);
    }

    public function test_guru_can_store_rapor(): void
    {
        $response = $this->actingAs($this->guru, 'sanctum')
            ->postJson('/api/v1/rapor', [
                'user_id' => $this->siswa->id,
                'semester' => 'Ganjil',
                'kelas' => 'VI (Enam)',
                'tahun_ajaran' => '2025/2026',
                'rata_rata_nilai' => 88.5,
                'halaman_satu' => UploadedFile::fake()->image('h1.jpg'),
                'halaman_dua' => UploadedFile::fake()->image('h2.jpg'),
                'halaman_tiga' => UploadedFile::fake()->image('h3.jpg'),
            ]);

        $response->assertCreated()
            ->assertJsonPath('data.semester', 'Ganjil')
            ->assertJsonPath('data.kelas', 'VI (Enam)');
    }

    public function test_siswa_cannot_store_rapor(): void
    {
        $this->actingAs($this->siswa, 'sanctum')
            ->postJson('/api/v1/rapor', [
                'user_id' => $this->siswa->id,
                'semester' => 'Ganjil',
                'kelas' => 'VI (Enam)',
                'tahun_ajaran' => '2025/2026',
                'halaman_satu' => UploadedFile::fake()->image('h1.jpg'),
                'halaman_dua' => UploadedFile::fake()->image('h2.jpg'),
                'halaman_tiga' => UploadedFile::fake()->image('h3.jpg'),
            ])
            ->assertForbidden();
    }

    public function test_guru_can_show_single_rapor(): void
    {
        $rapor = Rapor::factory()->create(['user_id' => $this->siswa->id]);

        $this->actingAs($this->guru, 'sanctum')
            ->getJson("/api/v1/rapor/{$rapor->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $rapor->id);
    }

    public function test_guru_can_update_rapor(): void
    {
        $rapor = Rapor::factory()->create();

        $this->actingAs($this->guru, 'sanctum')
            ->putJson("/api/v1/rapor/{$rapor->id}", [
                'semester' => 'Genap',
                'kelas' => 'V (Lima)',
                'tahun_ajaran' => '2024/2025',
                'rata_rata_nilai' => 90.0,
            ])
            ->assertOk()
            ->assertJsonPath('data.semester', 'Genap');
    }

    public function test_guru_can_delete_rapor(): void
    {
        $rapor = Rapor::factory()->create();

        $this->actingAs($this->guru, 'sanctum')
            ->deleteJson("/api/v1/rapor/{$rapor->id}")
            ->assertOk();

        $this->assertDatabaseMissing('rapors', ['id' => $rapor->id]);
    }

    public function test_returns_404_for_nonexistent_rapor(): void
    {
        $this->actingAs($this->guru, 'sanctum')
            ->getJson('/api/v1/rapor/9999')
            ->assertNotFound();
    }
}
