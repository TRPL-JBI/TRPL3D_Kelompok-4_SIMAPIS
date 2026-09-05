<?php

namespace Tests\Feature\Api;

use App\Models\Prestasi;
use App\Models\Rapor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GrafikTest extends TestCase
{
    use RefreshDatabase;

    public function test_kepala_sekolah_can_access_prestasi_chart(): void
    {
        $kepsek = User::factory()->create(['role' => 'kepala sekolah']);

        Prestasi::factory()->count(2)->create(['kategori' => 'Akademik']);
        Prestasi::factory()->create(['kategori' => 'Non-Akademik']);

        $this->actingAs($kepsek, 'sanctum')
            ->getJson('/api/v1/grafik/prestasi')
            ->assertOk()
            ->assertJsonPath('data.jumlah_keseluruhan', 3)
            ->assertJsonStructure([
                'data' => ['labels', 'datasets', 'jumlah_keseluruhan'],
            ]);
    }

    public function test_kepala_sekolah_can_access_nilai_chart(): void
    {
        $kepsek = User::factory()->create(['role' => 'kepala sekolah']);

        Rapor::factory()->count(3)->create(['rata_rata_nilai' => 85]);

        $this->actingAs($kepsek, 'sanctum')
            ->getJson('/api/v1/grafik/nilai')
            ->assertOk()
            ->assertJsonPath('data.jumlah_keseluruhan', 3);
    }

    public function test_admin_cannot_access_prestasi_chart(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/grafik/prestasi')
            ->assertForbidden();
    }

    public function test_siswa_cannot_access_nilai_chart(): void
    {
        $siswa = User::factory()->create(['role' => 'siswa']);

        $this->actingAs($siswa, 'sanctum')
            ->getJson('/api/v1/grafik/nilai')
            ->assertForbidden();
    }

    public function test_unauthenticated_cannot_access_grafik(): void
    {
        $this->getJson('/api/v1/grafik/prestasi')
            ->assertUnauthorized();
    }

    public function test_prestasi_chart_groups_by_year_and_category(): void
    {
        $kepsek = User::factory()->create(['role' => 'kepala sekolah']);

        Prestasi::factory()->count(2)->create(['kategori' => 'Akademik', 'tanggal_diperoleh' => '2025-03-01']);
        Prestasi::factory()->create(['kategori' => 'Non-Akademik', 'tanggal_diperoleh' => '2025-06-01']);
        Prestasi::factory()->create(['kategori' => 'Akademik', 'tanggal_diperoleh' => '2026-01-01']);

        $response = $this->actingAs($kepsek, 'sanctum')
            ->getJson('/api/v1/grafik/prestasi')
            ->assertOk();

        $data = $response->json('data');
        $this->assertCount(2, $data['labels']);
        $this->assertEquals(['2025', '2026'], $data['labels']);
        $this->assertEquals([2, 1], $data['datasets'][0]['data']);
        $this->assertEquals([1, 0], $data['datasets'][1]['data']);
    }
}
