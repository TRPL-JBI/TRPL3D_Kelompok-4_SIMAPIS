<?php

namespace Tests\Feature\Api;

use App\Models\Ijazah;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class IjazahTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $siswa;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->siswa = User::factory()->create(['role' => 'siswa', 'kelas' => 'VI (Enam)']);
    }

    public function test_admin_can_list_all_ijazah(): void
    {
        Ijazah::factory()->count(2)->create();

        $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/ijazah')
            ->assertOk()
            ->assertJsonPath('data.total', 2);
    }

    public function test_siswa_can_only_see_own_ijazah(): void
    {
        Ijazah::factory()->create(['user_id' => $this->siswa->id]);
        Ijazah::factory()->create();

        $this->actingAs($this->siswa, 'sanctum')
            ->getJson('/api/v1/ijazah')
            ->assertOk()
            ->assertJsonPath('data.total', 1);
    }

    public function test_admin_can_store_ijazah(): void
    {
        $response = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/ijazah', [
                'user_id' => $this->siswa->id,
                'nis' => '12345',
                'nomor_ijazah' => 'DN-2026-001',
                'npsn' => '50123456',
                'tahun_lulus' => '2026',
                'halaman_depan' => UploadedFile::fake()->image('depan.jpg'),
                'halaman_belakang' => UploadedFile::fake()->image('belakang.jpg'),
            ]);

        $response->assertCreated()
            ->assertJsonPath('data.nomor_ijazah', 'DN-2026-001');
    }

    public function test_siswa_cannot_store_ijazah(): void
    {
        $this->actingAs($this->siswa, 'sanctum')
            ->postJson('/api/v1/ijazah', [
                'user_id' => $this->siswa->id,
                'nis' => '12345',
                'nomor_ijazah' => 'DN-2026-001',
                'npsn' => '50123456',
                'tahun_lulus' => '2026',
                'halaman_depan' => UploadedFile::fake()->image('dep.jpg'),
                'halaman_belakang' => UploadedFile::fake()->image('blkg.jpg'),
            ])
            ->assertForbidden();
    }

    public function test_admin_can_show_single_ijazah(): void
    {
        $ijazah = Ijazah::factory()->create(['user_id' => $this->siswa->id]);

        $this->actingAs($this->admin, 'sanctum')
            ->getJson("/api/v1/ijazah/{$ijazah->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $ijazah->id);
    }

    public function test_siswa_cannot_access_other_student_ijazah(): void
    {
        $ijazah = Ijazah::factory()->create();

        $this->actingAs($this->siswa, 'sanctum')
            ->getJson("/api/v1/ijazah/{$ijazah->id}")
            ->assertForbidden();
    }

    public function test_admin_can_update_ijazah(): void
    {
        $ijazah = Ijazah::factory()->create();

        $this->actingAs($this->admin, 'sanctum')
            ->putJson("/api/v1/ijazah/{$ijazah->id}", [
                'nis' => '99999',
                'nomor_ijazah' => 'DN-UPDATED',
                'npsn' => '50999999',
                'tahun_lulus' => '2025',
            ])
            ->assertOk()
            ->assertJsonPath('data.nomor_ijazah', 'DN-UPDATED');
    }

    public function test_admin_can_delete_ijazah(): void
    {
        $ijazah = Ijazah::factory()->create();

        $this->actingAs($this->admin, 'sanctum')
            ->deleteJson("/api/v1/ijazah/{$ijazah->id}")
            ->assertOk();

        $this->assertDatabaseMissing('ijazahs', ['id' => $ijazah->id]);
    }

    public function test_returns_404_for_nonexistent_ijazah(): void
    {
        $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/ijazah/9999')
            ->assertNotFound();
    }
}
