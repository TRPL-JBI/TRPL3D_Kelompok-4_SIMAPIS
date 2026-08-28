<?php

namespace Tests\Feature\Api;

use App\Models\Prestasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class PrestasiTest extends TestCase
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

    public function test_admin_can_list_all_prestasi(): void
    {
        Prestasi::factory()->count(3)->create();

        $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/prestasi')
            ->assertOk()
            ->assertJsonPath('data.total', 3);
    }

    public function test_siswa_can_only_see_own_prestasi(): void
    {
        Prestasi::factory()->create(['user_id' => $this->siswa->id]);
        Prestasi::factory()->create(['user_id' => $this->admin->id]);

        $this->actingAs($this->siswa, 'sanctum')
            ->getJson('/api/v1/prestasi')
            ->assertOk()
            ->assertJsonPath('data.total', 1);
    }

    public function test_admin_can_store_prestasi(): void
    {
        $file = UploadedFile::fake()->image('prestasi.jpg');

        $response = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/prestasi', [
                'user_id' => $this->siswa->id,
                'nama_prestasi' => 'Juara Lomba',
                'tingkat' => 'Nasional',
                'kategori' => 'Akademik',
                'tanggal_diperoleh' => '2026-01-15',
                'tahun_ajaran' => '2025/2026',
                'file_prestasi' => $file,
            ]);

        $response->assertCreated()
            ->assertJsonPath('data.nama_prestasi', 'Juara Lomba')
            ->assertJsonPath('data.siswa.id', $this->siswa->id);
    }

    public function test_siswa_cannot_store_prestasi(): void
    {
        $this->actingAs($this->siswa, 'sanctum')
            ->postJson('/api/v1/prestasi', [
                'user_id' => $this->siswa->id,
                'nama_prestasi' => 'Test',
                'tingkat' => 'Nasional',
                'kategori' => 'Akademik',
                'tanggal_diperoleh' => '2026-01-15',
                'tahun_ajaran' => '2025/2026',
                'file_prestasi' => UploadedFile::fake()->image('test.jpg'),
            ])
            ->assertForbidden();
    }

    public function test_admin_can_show_single_prestasi(): void
    {
        $prestasi = Prestasi::factory()->create(['user_id' => $this->siswa->id]);

        $this->actingAs($this->admin, 'sanctum')
            ->getJson("/api/v1/prestasi/{$prestasi->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $prestasi->id);
    }

    public function test_siswa_cannot_access_other_student_prestasi(): void
    {
        $prestasi = Prestasi::factory()->create();

        $this->actingAs($this->siswa, 'sanctum')
            ->getJson("/api/v1/prestasi/{$prestasi->id}")
            ->assertForbidden();
    }

    public function test_siswa_can_access_own_prestasi(): void
    {
        $prestasi = Prestasi::factory()->create(['user_id' => $this->siswa->id]);

        $this->actingAs($this->siswa, 'sanctum')
            ->getJson("/api/v1/prestasi/{$prestasi->id}")
            ->assertOk();
    }

    public function test_admin_can_update_prestasi(): void
    {
        $prestasi = Prestasi::factory()->create(['user_id' => $this->siswa->id]);

        $this->actingAs($this->admin, 'sanctum')
            ->putJson("/api/v1/prestasi/{$prestasi->id}", [
                'nama_prestasi' => 'Juara Utama',
                'tingkat' => 'Provinsi',
                'kategori' => 'Non-Akademik',
                'tanggal_diperoleh' => '2026-06-01',
                'tahun_ajaran' => '2025/2026',
            ])
            ->assertOk()
            ->assertJsonPath('data.nama_prestasi', 'Juara Utama');
    }

    public function test_admin_can_delete_prestasi(): void
    {
        $prestasi = Prestasi::factory()->create(['user_id' => $this->siswa->id]);

        $this->actingAs($this->admin, 'sanctum')
            ->deleteJson("/api/v1/prestasi/{$prestasi->id}")
            ->assertOk();

        $this->assertDatabaseMissing('prestasis', ['id' => $prestasi->id]);
    }

    public function test_returns_404_for_nonexistent_prestasi(): void
    {
        $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/prestasi/9999')
            ->assertNotFound();
    }
}
