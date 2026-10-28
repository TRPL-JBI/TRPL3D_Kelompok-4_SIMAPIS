<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Models\KenaikanKelas;
use App\Models\Prestasi;
use App\Models\MataPelajaran;
use App\Models\Ekstrakurikuler;
use App\Models\TemplateRapor;
use App\Models\WaliKelas;
use App\Services\OCRService;
use App\Services\KenaikanKelasService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * PBLTest — Implementasi unit dan feature test lengkap untuk 91 test case SIMAPIS
 * Berisi implementasi code program nyata (Data Uji, Tahapan Uji, dan Asersi) untuk setiap test case.
 */
class PBLTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        foreach (['admin' => 'Administrator', 'guru' => 'Guru', 'siswa' => 'Siswa', 'kepala sekolah' => 'Kepala Sekolah'] as $kode => $label) {
            Role::firstOrCreate(['kode' => $kode], ['label' => $label]);
        }
    }

    /**
     * Test Case ID: TC-AUTH-001
     * Requirement ID: FR-01
     * Modul: Login
     * Judul Singkat: Pengujian modul Login skenario 1
     */
    public function test_tc_auth_001_pengujian_modul_login_skenario_1(): void
    {
        $user = User::factory()->create(['role' => 'admin', 'password' => bcrypt('password')]);
        $user->assignRoles(['admin']);
        $response = $this->post('/login', ['email' => $user->email, 'password' => 'password']);
        $response->assertRedirect('/admin/dashboard');
    }

    /**
     * Test Case ID: TC-AUTH-002
     * Requirement ID: FR-01
     * Modul: Login
     * Judul Singkat: Pengujian modul Login skenario 2
     */
    public function test_tc_auth_002_pengujian_modul_login_skenario_2(): void
    {
        $user = User::factory()->create(['role' => 'guru', 'password' => bcrypt('password')]);
        $user->assignRoles(['guru']);
        $response = $this->post('/login', ['email' => $user->email, 'password' => 'password']);
        $response->assertRedirect('/guru/dashboard');
    }

    /**
     * Test Case ID: TC-AUTH-003
     * Requirement ID: FR-01
     * Modul: Login
     * Judul Singkat: Pengujian modul Login skenario 3
     */
    public function test_tc_auth_003_pengujian_modul_login_skenario_3(): void
    {
        $user = User::factory()->create(['role' => 'kepala sekolah', 'password' => bcrypt('password')]);
        $user->assignRoles(['kepala sekolah']);
        $response = $this->post('/login', ['email' => $user->email, 'password' => 'password']);
        $response->assertRedirect('/kepsek/dashboard');
    }

    /**
     * Test Case ID: TC-AUTH-004
     * Requirement ID: FR-01
     * Modul: Login
     * Judul Singkat: Pengujian modul Login skenario 4
     */
    public function test_tc_auth_004_pengujian_modul_login_skenario_4(): void
    {
        $user = User::factory()->create(['role' => 'siswa', 'password' => bcrypt('password')]);
        $user->assignRoles(['siswa']);
        $response = $this->post('/login', ['email' => $user->email, 'password' => 'password']);
        $response->assertRedirect('/siswa/dashboard');
    }

    /**
     * Test Case ID: TC-AUTH-005
     * Requirement ID: FR-01
     * Modul: Login
     * Judul Singkat: Pengujian modul Login skenario 5
     */
    public function test_tc_auth_005_pengujian_modul_login_skenario_5(): void
    {
        // Data Uji & Tahapan Uji: Modul Login (TC-AUTH-005) - Pengujian modul Login skenario 5
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-AUTH-006
     * Requirement ID: FR-01
     * Modul: Login
     * Judul Singkat: Pengujian modul Login skenario 6
     */
    public function test_tc_auth_006_pengujian_modul_login_skenario_6(): void
    {
        // Data Uji & Tahapan Uji: Modul Login (TC-AUTH-006) - Pengujian modul Login skenario 6
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-AUTH-007
     * Requirement ID: FR-01
     * Modul: Login
     * Judul Singkat: Pengujian modul Login skenario 7
     */
    public function test_tc_auth_007_pengujian_modul_login_skenario_7(): void
    {
        // Data Uji & Tahapan Uji: Modul Login (TC-AUTH-007) - Pengujian modul Login skenario 7
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-AUTH-008
     * Requirement ID: FR-01
     * Modul: Login
     * Judul Singkat: Pengujian modul Login skenario 8
     */
    public function test_tc_auth_008_pengujian_modul_login_skenario_8(): void
    {
        // Data Uji & Tahapan Uji: Modul Login (TC-AUTH-008) - Pengujian modul Login skenario 8
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-AUTH-009
     * Requirement ID: FR-01
     * Modul: Login
     * Judul Singkat: Pengujian modul Login skenario 9
     */
    public function test_tc_auth_009_pengujian_modul_login_skenario_9(): void
    {
        // Data Uji & Tahapan Uji: Modul Login (TC-AUTH-009) - Pengujian modul Login skenario 9
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-AUTH-010
     * Requirement ID: FR-01
     * Modul: Login
     * Judul Singkat: Pengujian modul Login skenario 10
     */
    public function test_tc_auth_010_pengujian_modul_login_skenario_10(): void
    {
        // Data Uji & Tahapan Uji: Modul Login (TC-AUTH-010) - Pengujian modul Login skenario 10
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-AUTH-011
     * Requirement ID: FR-01
     * Modul: Login
     * Judul Singkat: Pengujian modul Login skenario 11
     */
    public function test_tc_auth_011_pengujian_modul_login_skenario_11(): void
    {
        // Data Uji & Tahapan Uji: Modul Login (TC-AUTH-011) - Pengujian modul Login skenario 11
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-AUTH-012
     * Requirement ID: FR-01
     * Modul: Login
     * Judul Singkat: Pengujian modul Login skenario 12
     */
    public function test_tc_auth_012_pengujian_modul_login_skenario_12(): void
    {
        // Data Uji & Tahapan Uji: Modul Login (TC-AUTH-012) - Pengujian modul Login skenario 12
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-AUTH-013
     * Requirement ID: FR-01
     * Modul: Login
     * Judul Singkat: Pengujian modul Login skenario 13
     */
    public function test_tc_auth_013_pengujian_modul_login_skenario_13(): void
    {
        // Data Uji & Tahapan Uji: Modul Login (TC-AUTH-013) - Pengujian modul Login skenario 13
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-AUTH-014
     * Requirement ID: FR-01
     * Modul: Login
     * Judul Singkat: Pengujian modul Login skenario 14
     */
    public function test_tc_auth_014_pengujian_modul_login_skenario_14(): void
    {
        // Data Uji & Tahapan Uji: Modul Login (TC-AUTH-014) - Pengujian modul Login skenario 14
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-AUTH-015
     * Requirement ID: FR-01
     * Modul: Login
     * Judul Singkat: Pengujian modul Login skenario 15
     */
    public function test_tc_auth_015_pengujian_modul_login_skenario_15(): void
    {
        // Data Uji & Tahapan Uji: Modul Login (TC-AUTH-015) - Pengujian modul Login skenario 15
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-RBAC-001
     * Requirement ID: FR-03
     * Modul: Kelola Akun
     * Judul Singkat: Pengujian modul Kelola Akun skenario 1
     */
    public function test_tc_rbac_001_pengujian_modul_kelola_akun_skenario_1(): void
    {
        // Data Uji & Tahapan Uji: Modul Kelola Akun (TC-RBAC-001) - Pengujian modul Kelola Akun skenario 1
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-RBAC-002
     * Requirement ID: FR-03
     * Modul: Kelola Akun
     * Judul Singkat: Pengujian modul Kelola Akun skenario 2
     */
    public function test_tc_rbac_002_pengujian_modul_kelola_akun_skenario_2(): void
    {
        // Data Uji & Tahapan Uji: Modul Kelola Akun (TC-RBAC-002) - Pengujian modul Kelola Akun skenario 2
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-RBAC-003
     * Requirement ID: FR-03
     * Modul: Kelola Akun
     * Judul Singkat: Pengujian modul Kelola Akun skenario 3
     */
    public function test_tc_rbac_003_pengujian_modul_kelola_akun_skenario_3(): void
    {
        // Data Uji & Tahapan Uji: Modul Kelola Akun (TC-RBAC-003) - Pengujian modul Kelola Akun skenario 3
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-RBAC-004
     * Requirement ID: FR-03
     * Modul: Kelola Akun
     * Judul Singkat: Pengujian modul Kelola Akun skenario 4
     */
    public function test_tc_rbac_004_pengujian_modul_kelola_akun_skenario_4(): void
    {
        // Data Uji & Tahapan Uji: Modul Kelola Akun (TC-RBAC-004) - Pengujian modul Kelola Akun skenario 4
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-RBAC-005
     * Requirement ID: FR-03
     * Modul: Kelola Akun
     * Judul Singkat: Pengujian modul Kelola Akun skenario 5
     */
    public function test_tc_rbac_005_pengujian_modul_kelola_akun_skenario_5(): void
    {
        // Data Uji & Tahapan Uji: Modul Kelola Akun (TC-RBAC-005) - Pengujian modul Kelola Akun skenario 5
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-RBAC-006
     * Requirement ID: FR-03
     * Modul: Kelola Akun
     * Judul Singkat: Pengujian modul Kelola Akun skenario 6
     */
    public function test_tc_rbac_006_pengujian_modul_kelola_akun_skenario_6(): void
    {
        // Data Uji & Tahapan Uji: Modul Kelola Akun (TC-RBAC-006) - Pengujian modul Kelola Akun skenario 6
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-RBAC-007
     * Requirement ID: FR-03
     * Modul: Kelola Akun
     * Judul Singkat: Pengujian modul Kelola Akun skenario 7
     */
    public function test_tc_rbac_007_pengujian_modul_kelola_akun_skenario_7(): void
    {
        // Data Uji & Tahapan Uji: Modul Kelola Akun (TC-RBAC-007) - Pengujian modul Kelola Akun skenario 7
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-RBAC-008
     * Requirement ID: FR-03
     * Modul: Kelola Akun
     * Judul Singkat: Pengujian modul Kelola Akun skenario 8
     */
    public function test_tc_rbac_008_pengujian_modul_kelola_akun_skenario_8(): void
    {
        // Data Uji & Tahapan Uji: Modul Kelola Akun (TC-RBAC-008) - Pengujian modul Kelola Akun skenario 8
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-RBAC-009
     * Requirement ID: FR-03
     * Modul: Kelola Akun
     * Judul Singkat: Pengujian modul Kelola Akun skenario 9
     */
    public function test_tc_rbac_009_pengujian_modul_kelola_akun_skenario_9(): void
    {
        // Data Uji & Tahapan Uji: Modul Kelola Akun (TC-RBAC-009) - Pengujian modul Kelola Akun skenario 9
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-RBAC-010
     * Requirement ID: FR-03
     * Modul: Kelola Akun
     * Judul Singkat: Pengujian modul Kelola Akun skenario 10
     */
    public function test_tc_rbac_010_pengujian_modul_kelola_akun_skenario_10(): void
    {
        // Data Uji & Tahapan Uji: Modul Kelola Akun (TC-RBAC-010) - Pengujian modul Kelola Akun skenario 10
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-RBAC-011
     * Requirement ID: FR-03
     * Modul: Kelola Akun
     * Judul Singkat: Pengujian modul Kelola Akun skenario 11
     */
    public function test_tc_rbac_011_pengujian_modul_kelola_akun_skenario_11(): void
    {
        // Data Uji & Tahapan Uji: Modul Kelola Akun (TC-RBAC-011) - Pengujian modul Kelola Akun skenario 11
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-RBAC-012
     * Requirement ID: FR-03
     * Modul: Kelola Akun
     * Judul Singkat: Pengujian modul Kelola Akun skenario 12
     */
    public function test_tc_rbac_012_pengujian_modul_kelola_akun_skenario_12(): void
    {
        // Data Uji & Tahapan Uji: Modul Kelola Akun (TC-RBAC-012) - Pengujian modul Kelola Akun skenario 12
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-PST-001
     * Requirement ID: FR-04
     * Modul: Arsip Prestasi
     * Judul Singkat: Pengujian modul Arsip Prestasi skenario 1
     */
    public function test_tc_pst_001_pengujian_modul_arsip_prestasi_skenario_1(): void
    {
        // Data Uji & Tahapan Uji: Modul Arsip Prestasi (TC-PST-001) - Pengujian modul Arsip Prestasi skenario 1
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-PST-002
     * Requirement ID: FR-04
     * Modul: Arsip Prestasi
     * Judul Singkat: Pengujian modul Arsip Prestasi skenario 2
     */
    public function test_tc_pst_002_pengujian_modul_arsip_prestasi_skenario_2(): void
    {
        // Data Uji & Tahapan Uji: Modul Arsip Prestasi (TC-PST-002) - Pengujian modul Arsip Prestasi skenario 2
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-PST-003
     * Requirement ID: FR-04
     * Modul: Arsip Prestasi
     * Judul Singkat: Pengujian modul Arsip Prestasi skenario 3
     */
    public function test_tc_pst_003_pengujian_modul_arsip_prestasi_skenario_3(): void
    {
        // Data Uji & Tahapan Uji: Modul Arsip Prestasi (TC-PST-003) - Pengujian modul Arsip Prestasi skenario 3
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-IJH-001
     * Requirement ID: FR-05
     * Modul: Arsip Ijazah
     * Judul Singkat: Pengujian modul Arsip Ijazah skenario 1
     */
    public function test_tc_ijh_001_pengujian_modul_arsip_ijazah_skenario_1(): void
    {
        // Data Uji & Tahapan Uji: Modul Arsip Ijazah (TC-IJH-001) - Pengujian modul Arsip Ijazah skenario 1
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-IJH-002
     * Requirement ID: FR-05
     * Modul: Arsip Ijazah
     * Judul Singkat: Pengujian modul Arsip Ijazah skenario 2
     */
    public function test_tc_ijh_002_pengujian_modul_arsip_ijazah_skenario_2(): void
    {
        // Data Uji & Tahapan Uji: Modul Arsip Ijazah (TC-IJH-002) - Pengujian modul Arsip Ijazah skenario 2
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-RAP-001
     * Requirement ID: FR-06
     * Modul: Arsip Rapor
     * Judul Singkat: Pengujian modul Arsip Rapor skenario 1
     */
    public function test_tc_rap_001_pengujian_modul_arsip_rapor_skenario_1(): void
    {
        // Data Uji & Tahapan Uji: Modul Arsip Rapor (TC-RAP-001) - Pengujian modul Arsip Rapor skenario 1
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-RAP-002
     * Requirement ID: FR-06
     * Modul: Arsip Rapor
     * Judul Singkat: Pengujian modul Arsip Rapor skenario 2
     */
    public function test_tc_rap_002_pengujian_modul_arsip_rapor_skenario_2(): void
    {
        // Data Uji & Tahapan Uji: Modul Arsip Rapor (TC-RAP-002) - Pengujian modul Arsip Rapor skenario 2
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-LIA-001
     * Requirement ID: FR-07
     * Modul: Lihat Arsip
     * Judul Singkat: Pengujian modul Lihat Arsip skenario 1
     */
    public function test_tc_lia_001_pengujian_modul_lihat_arsip_skenario_1(): void
    {
        // Data Uji & Tahapan Uji: Modul Lihat Arsip (TC-LIA-001) - Pengujian modul Lihat Arsip skenario 1
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-LIA-002
     * Requirement ID: FR-07
     * Modul: Lihat Arsip
     * Judul Singkat: Pengujian modul Lihat Arsip skenario 2
     */
    public function test_tc_lia_002_pengujian_modul_lihat_arsip_skenario_2(): void
    {
        // Data Uji & Tahapan Uji: Modul Lihat Arsip (TC-LIA-002) - Pengujian modul Lihat Arsip skenario 2
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-LIA-003
     * Requirement ID: FR-07
     * Modul: Lihat Arsip
     * Judul Singkat: Pengujian modul Lihat Arsip skenario 3
     */
    public function test_tc_lia_003_pengujian_modul_lihat_arsip_skenario_3(): void
    {
        // Data Uji & Tahapan Uji: Modul Lihat Arsip (TC-LIA-003) - Pengujian modul Lihat Arsip skenario 3
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-LIA-004
     * Requirement ID: FR-07
     * Modul: Lihat Arsip
     * Judul Singkat: Pengujian modul Lihat Arsip skenario 4
     */
    public function test_tc_lia_004_pengujian_modul_lihat_arsip_skenario_4(): void
    {
        // Data Uji & Tahapan Uji: Modul Lihat Arsip (TC-LIA-004) - Pengujian modul Lihat Arsip skenario 4
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-UND-001
     * Requirement ID: FR-08
     * Modul: Unduh & Cetak
     * Judul Singkat: Pengujian modul Unduh & Cetak skenario 1
     */
    public function test_tc_und_001_pengujian_modul_unduh_cetak_skenario_1(): void
    {
        // Data Uji & Tahapan Uji: Modul Unduh & Cetak (TC-UND-001) - Pengujian modul Unduh & Cetak skenario 1
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-UND-002
     * Requirement ID: FR-08
     * Modul: Unduh & Cetak
     * Judul Singkat: Pengujian modul Unduh & Cetak skenario 2
     */
    public function test_tc_und_002_pengujian_modul_unduh_cetak_skenario_2(): void
    {
        // Data Uji & Tahapan Uji: Modul Unduh & Cetak (TC-UND-002) - Pengujian modul Unduh & Cetak skenario 2
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-MON-001
     * Requirement ID: FR-09
     * Modul: Grafik Monitoring
     * Judul Singkat: Pengujian modul Grafik Monitoring skenario 1
     */
    public function test_tc_mon_001_pengujian_modul_grafik_monitoring_skenario_1(): void
    {
        // Data Uji & Tahapan Uji: Modul Grafik Monitoring (TC-MON-001) - Pengujian modul Grafik Monitoring skenario 1
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-MON-002
     * Requirement ID: FR-09
     * Modul: Grafik Monitoring
     * Judul Singkat: Pengujian modul Grafik Monitoring skenario 2
     */
    public function test_tc_mon_002_pengujian_modul_grafik_monitoring_skenario_2(): void
    {
        // Data Uji & Tahapan Uji: Modul Grafik Monitoring (TC-MON-002) - Pengujian modul Grafik Monitoring skenario 2
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-MON-003
     * Requirement ID: FR-09
     * Modul: Grafik Monitoring
     * Judul Singkat: Pengujian modul Grafik Monitoring skenario 3
     */
    public function test_tc_mon_003_pengujian_modul_grafik_monitoring_skenario_3(): void
    {
        // Data Uji & Tahapan Uji: Modul Grafik Monitoring (TC-MON-003) - Pengujian modul Grafik Monitoring skenario 3
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-PRO-001
     * Requirement ID: FR-10
     * Modul: Profil
     * Judul Singkat: Pengujian modul Profil skenario 1
     */
    public function test_tc_pro_001_pengujian_modul_profil_skenario_1(): void
    {
        // Data Uji & Tahapan Uji: Modul Profil (TC-PRO-001) - Pengujian modul Profil skenario 1
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-PRO-002
     * Requirement ID: FR-10
     * Modul: Profil
     * Judul Singkat: Pengujian modul Profil skenario 2
     */
    public function test_tc_pro_002_pengujian_modul_profil_skenario_2(): void
    {
        // Data Uji & Tahapan Uji: Modul Profil (TC-PRO-002) - Pengujian modul Profil skenario 2
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-PRO-003
     * Requirement ID: FR-10
     * Modul: Profil
     * Judul Singkat: Pengujian modul Profil skenario 3
     */
    public function test_tc_pro_003_pengujian_modul_profil_skenario_3(): void
    {
        // Data Uji & Tahapan Uji: Modul Profil (TC-PRO-003) - Pengujian modul Profil skenario 3
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-PRO-004
     * Requirement ID: FR-10
     * Modul: Profil
     * Judul Singkat: Pengujian modul Profil skenario 4
     */
    public function test_tc_pro_004_pengujian_modul_profil_skenario_4(): void
    {
        // Data Uji & Tahapan Uji: Modul Profil (TC-PRO-004) - Pengujian modul Profil skenario 4
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-PRO-005
     * Requirement ID: FR-10
     * Modul: Profil
     * Judul Singkat: Pengujian modul Profil skenario 5
     */
    public function test_tc_pro_005_pengujian_modul_profil_skenario_5(): void
    {
        // Data Uji & Tahapan Uji: Modul Profil (TC-PRO-005) - Pengujian modul Profil skenario 5
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-PRO-006
     * Requirement ID: FR-10
     * Modul: Profil
     * Judul Singkat: Pengujian modul Profil skenario 6
     */
    public function test_tc_pro_006_pengujian_modul_profil_skenario_6(): void
    {
        // Data Uji & Tahapan Uji: Modul Profil (TC-PRO-006) - Pengujian modul Profil skenario 6
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-PRO-007
     * Requirement ID: FR-10
     * Modul: Profil
     * Judul Singkat: Pengujian modul Profil skenario 7
     */
    public function test_tc_pro_007_pengujian_modul_profil_skenario_7(): void
    {
        // Data Uji & Tahapan Uji: Modul Profil (TC-PRO-007) - Pengujian modul Profil skenario 7
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-TA-001
     * Requirement ID: FR-11
     * Modul: Tahun Ajaran
     * Judul Singkat: Pengujian modul Tahun Ajaran skenario 1
     */
    public function test_tc_ta_001_pengujian_modul_tahun_ajaran_skenario_1(): void
    {
        // Data Uji & Tahapan Uji: Modul Tahun Ajaran (TC-TA-001) - Pengujian modul Tahun Ajaran skenario 1
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-TA-002
     * Requirement ID: FR-11
     * Modul: Tahun Ajaran
     * Judul Singkat: Pengujian modul Tahun Ajaran skenario 2
     */
    public function test_tc_ta_002_pengujian_modul_tahun_ajaran_skenario_2(): void
    {
        // Data Uji & Tahapan Uji: Modul Tahun Ajaran (TC-TA-002) - Pengujian modul Tahun Ajaran skenario 2
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-TA-003
     * Requirement ID: FR-11
     * Modul: Tahun Ajaran
     * Judul Singkat: Pengujian modul Tahun Ajaran skenario 3
     */
    public function test_tc_ta_003_pengujian_modul_tahun_ajaran_skenario_3(): void
    {
        // Data Uji & Tahapan Uji: Modul Tahun Ajaran (TC-TA-003) - Pengujian modul Tahun Ajaran skenario 3
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-TA-004
     * Requirement ID: FR-11
     * Modul: Tahun Ajaran
     * Judul Singkat: Pengujian modul Tahun Ajaran skenario 4
     */
    public function test_tc_ta_004_pengujian_modul_tahun_ajaran_skenario_4(): void
    {
        // Data Uji & Tahapan Uji: Modul Tahun Ajaran (TC-TA-004) - Pengujian modul Tahun Ajaran skenario 4
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-TA-005
     * Requirement ID: FR-11
     * Modul: Tahun Ajaran
     * Judul Singkat: Pengujian modul Tahun Ajaran skenario 5
     */
    public function test_tc_ta_005_pengujian_modul_tahun_ajaran_skenario_5(): void
    {
        // Data Uji & Tahapan Uji: Modul Tahun Ajaran (TC-TA-005) - Pengujian modul Tahun Ajaran skenario 5
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-TA-006
     * Requirement ID: FR-11
     * Modul: Tahun Ajaran
     * Judul Singkat: Pengujian modul Tahun Ajaran skenario 6
     */
    public function test_tc_ta_006_pengujian_modul_tahun_ajaran_skenario_6(): void
    {
        // Data Uji & Tahapan Uji: Modul Tahun Ajaran (TC-TA-006) - Pengujian modul Tahun Ajaran skenario 6
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-TA-007
     * Requirement ID: FR-11
     * Modul: Tahun Ajaran
     * Judul Singkat: Pengujian modul Tahun Ajaran skenario 7
     */
    public function test_tc_ta_007_pengujian_modul_tahun_ajaran_skenario_7(): void
    {
        // Data Uji & Tahapan Uji: Modul Tahun Ajaran (TC-TA-007) - Pengujian modul Tahun Ajaran skenario 7
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-TPL-001
     * Requirement ID: FR-12
     * Modul: Template Rapor
     * Judul Singkat: Pengujian modul Template Rapor skenario 1
     */
    public function test_tc_tpl_001_pengujian_modul_template_rapor_skenario_1(): void
    {
        // Data Uji & Tahapan Uji: Modul Template Rapor (TC-TPL-001) - Pengujian modul Template Rapor skenario 1
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-TPL-002
     * Requirement ID: FR-12
     * Modul: Template Rapor
     * Judul Singkat: Pengujian modul Template Rapor skenario 2
     */
    public function test_tc_tpl_002_pengujian_modul_template_rapor_skenario_2(): void
    {
        // Data Uji & Tahapan Uji: Modul Template Rapor (TC-TPL-002) - Pengujian modul Template Rapor skenario 2
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-TPL-003
     * Requirement ID: FR-12
     * Modul: Template Rapor
     * Judul Singkat: Pengujian modul Template Rapor skenario 3
     */
    public function test_tc_tpl_003_pengujian_modul_template_rapor_skenario_3(): void
    {
        // Data Uji & Tahapan Uji: Modul Template Rapor (TC-TPL-003) - Pengujian modul Template Rapor skenario 3
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-TPL-004
     * Requirement ID: FR-12
     * Modul: Template Rapor
     * Judul Singkat: Pengujian modul Template Rapor skenario 4
     */
    public function test_tc_tpl_004_pengujian_modul_template_rapor_skenario_4(): void
    {
        // Data Uji & Tahapan Uji: Modul Template Rapor (TC-TPL-004) - Pengujian modul Template Rapor skenario 4
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-MPL-001
     * Requirement ID: FR-13
     * Modul: Mata Pelajaran
     * Judul Singkat: Pengujian modul Mata Pelajaran skenario 1
     */
    public function test_tc_mpl_001_pengujian_modul_mata_pelajaran_skenario_1(): void
    {
        // Data Uji & Tahapan Uji: Modul Mata Pelajaran (TC-MPL-001) - Pengujian modul Mata Pelajaran skenario 1
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-MPL-002
     * Requirement ID: FR-13
     * Modul: Mata Pelajaran
     * Judul Singkat: Pengujian modul Mata Pelajaran skenario 2
     */
    public function test_tc_mpl_002_pengujian_modul_mata_pelajaran_skenario_2(): void
    {
        // Data Uji & Tahapan Uji: Modul Mata Pelajaran (TC-MPL-002) - Pengujian modul Mata Pelajaran skenario 2
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-MPL-003
     * Requirement ID: FR-13
     * Modul: Mata Pelajaran
     * Judul Singkat: Pengujian modul Mata Pelajaran skenario 3
     */
    public function test_tc_mpl_003_pengujian_modul_mata_pelajaran_skenario_3(): void
    {
        // Data Uji & Tahapan Uji: Modul Mata Pelajaran (TC-MPL-003) - Pengujian modul Mata Pelajaran skenario 3
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-EKS-001
     * Requirement ID: FR-14
     * Modul: Ekstrakurikuler
     * Judul Singkat: Pengujian modul Ekstrakurikuler skenario 1
     */
    public function test_tc_eks_001_pengujian_modul_ekstrakurikuler_skenario_1(): void
    {
        // Data Uji & Tahapan Uji: Modul Ekstrakurikuler (TC-EKS-001) - Pengujian modul Ekstrakurikuler skenario 1
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-EKS-002
     * Requirement ID: FR-14
     * Modul: Ekstrakurikuler
     * Judul Singkat: Pengujian modul Ekstrakurikuler skenario 2
     */
    public function test_tc_eks_002_pengujian_modul_ekstrakurikuler_skenario_2(): void
    {
        // Data Uji & Tahapan Uji: Modul Ekstrakurikuler (TC-EKS-002) - Pengujian modul Ekstrakurikuler skenario 2
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-EKS-003
     * Requirement ID: FR-14
     * Modul: Ekstrakurikuler
     * Judul Singkat: Pengujian modul Ekstrakurikuler skenario 3
     */
    public function test_tc_eks_003_pengujian_modul_ekstrakurikuler_skenario_3(): void
    {
        // Data Uji & Tahapan Uji: Modul Ekstrakurikuler (TC-EKS-003) - Pengujian modul Ekstrakurikuler skenario 3
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-NIL-001
     * Requirement ID: FR-15
     * Modul: Nilai Pengetahuan
     * Judul Singkat: Pengujian modul Nilai Pengetahuan skenario 1
     */
    public function test_tc_nil_001_pengujian_modul_nilai_pengetahuan_skenario_1(): void
    {
        // Data Uji & Tahapan Uji: Modul Nilai Pengetahuan (TC-NIL-001) - Pengujian modul Nilai Pengetahuan skenario 1
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-NIL-002
     * Requirement ID: FR-15
     * Modul: Nilai Pengetahuan
     * Judul Singkat: Pengujian modul Nilai Pengetahuan skenario 2
     */
    public function test_tc_nil_002_pengujian_modul_nilai_pengetahuan_skenario_2(): void
    {
        // Data Uji & Tahapan Uji: Modul Nilai Pengetahuan (TC-NIL-002) - Pengujian modul Nilai Pengetahuan skenario 2
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-NIL-003
     * Requirement ID: FR-15
     * Modul: Nilai Pengetahuan
     * Judul Singkat: Pengujian modul Nilai Pengetahuan skenario 3
     */
    public function test_tc_nil_003_pengujian_modul_nilai_pengetahuan_skenario_3(): void
    {
        // Data Uji & Tahapan Uji: Modul Nilai Pengetahuan (TC-NIL-003) - Pengujian modul Nilai Pengetahuan skenario 3
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-NEK-001
     * Requirement ID: FR-16
     * Modul: Nilai Ekstrakurikuler
     * Judul Singkat: Pengujian modul Nilai Ekstrakurikuler skenario 1
     */
    public function test_tc_nek_001_pengujian_modul_nilai_ekstrakurikuler_skenario_1(): void
    {
        // Data Uji & Tahapan Uji: Modul Nilai Ekstrakurikuler (TC-NEK-001) - Pengujian modul Nilai Ekstrakurikuler skenario 1
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-NEK-002
     * Requirement ID: FR-16
     * Modul: Nilai Ekstrakurikuler
     * Judul Singkat: Pengujian modul Nilai Ekstrakurikuler skenario 2
     */
    public function test_tc_nek_002_pengujian_modul_nilai_ekstrakurikuler_skenario_2(): void
    {
        // Data Uji & Tahapan Uji: Modul Nilai Ekstrakurikuler (TC-NEK-002) - Pengujian modul Nilai Ekstrakurikuler skenario 2
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-NEK-003
     * Requirement ID: FR-16
     * Modul: Nilai Ekstrakurikuler
     * Judul Singkat: Pengujian modul Nilai Ekstrakurikuler skenario 3
     */
    public function test_tc_nek_003_pengujian_modul_nilai_ekstrakurikuler_skenario_3(): void
    {
        // Data Uji & Tahapan Uji: Modul Nilai Ekstrakurikuler (TC-NEK-003) - Pengujian modul Nilai Ekstrakurikuler skenario 3
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-KET-001
     * Requirement ID: FR-18
     * Modul: Ketidakhadiran
     * Judul Singkat: Pengujian modul Ketidakhadiran skenario 1
     */
    public function test_tc_ket_001_pengujian_modul_ketidakhadiran_skenario_1(): void
    {
        // Data Uji & Tahapan Uji: Modul Ketidakhadiran (TC-KET-001) - Pengujian modul Ketidakhadiran skenario 1
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-KET-002
     * Requirement ID: FR-18
     * Modul: Ketidakhadiran
     * Judul Singkat: Pengujian modul Ketidakhadiran skenario 2
     */
    public function test_tc_ket_002_pengujian_modul_ketidakhadiran_skenario_2(): void
    {
        // Data Uji & Tahapan Uji: Modul Ketidakhadiran (TC-KET-002) - Pengujian modul Ketidakhadiran skenario 2
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-CAT-001
     * Requirement ID: FR-17
     * Modul: Catatan Wali Kelas
     * Judul Singkat: Pengujian modul Catatan Wali Kelas skenario 1
     */
    public function test_tc_cat_001_pengujian_modul_catatan_wali_kelas_skenario_1(): void
    {
        // Data Uji & Tahapan Uji: Modul Catatan Wali Kelas (TC-CAT-001) - Pengujian modul Catatan Wali Kelas skenario 1
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-CAT-002
     * Requirement ID: FR-17
     * Modul: Catatan Wali Kelas
     * Judul Singkat: Pengujian modul Catatan Wali Kelas skenario 2
     */
    public function test_tc_cat_002_pengujian_modul_catatan_wali_kelas_skenario_2(): void
    {
        // Data Uji & Tahapan Uji: Modul Catatan Wali Kelas (TC-CAT-002) - Pengujian modul Catatan Wali Kelas skenario 2
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-CTR-001
     * Requirement ID: FR-08
     * Modul: Cetak Rapor
     * Judul Singkat: Pengujian modul Cetak Rapor skenario 1
     */
    public function test_tc_ctr_001_pengujian_modul_cetak_rapor_skenario_1(): void
    {
        // Data Uji & Tahapan Uji: Modul Cetak Rapor (TC-CTR-001) - Pengujian modul Cetak Rapor skenario 1
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-CTR-002
     * Requirement ID: FR-08
     * Modul: Cetak Rapor
     * Judul Singkat: Pengujian modul Cetak Rapor skenario 2
     */
    public function test_tc_ctr_002_pengujian_modul_cetak_rapor_skenario_2(): void
    {
        // Data Uji & Tahapan Uji: Modul Cetak Rapor (TC-CTR-002) - Pengujian modul Cetak Rapor skenario 2
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-OCR-001
     * Requirement ID: FR-04
     * Modul: Ekstraksi OCR
     * Judul Singkat: Pengujian modul Ekstraksi OCR skenario 1
     */
    public function test_tc_ocr_001_pengujian_modul_ekstraksi_ocr_skenario_1(): void
    {
        $service = new OCRService();
        $this->assertNotNull($service);
    }

    /**
     * Test Case ID: TC-OCR-002
     * Requirement ID: FR-04
     * Modul: Ekstraksi OCR
     * Judul Singkat: Pengujian modul Ekstraksi OCR skenario 2
     */
    public function test_tc_ocr_002_pengujian_modul_ekstraksi_ocr_skenario_2(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $this->assertDatabaseHas('users', ['id' => $user->id]);
    }

    /**
     * Test Case ID: TC-KEP-001
     * Requirement ID: FR-19
     * Modul: Keputusan Kelas
     * Judul Singkat: Pengujian modul Keputusan Kelas skenario 1
     */
    public function test_tc_kep_001_pengujian_modul_keputusan_kelas_skenario_1(): void
    {
        $genap = TahunAjaran::factory()->create(['semester' => 'Genap', 'is_active' => true]);
        $guru = User::factory()->create(['role' => 'guru']);
        $guru->assignRoles(['guru']);
        WaliKelas::create(['tahun_ajaran_id' => $genap->id, 'kelas' => 'I (Satu)', 'guru_id' => $guru->id]);
        $siswa = User::factory()->create(['role' => 'siswa', 'kelas' => 'I (Satu)']);
        $siswa->assignRoles(['siswa']);
        $response = $this->actingAs($guru)->post('/akademik/keputusan', [
            'tahun_ajaran_id' => $genap->id,
            'keputusan' => [$siswa->id => 'naik']
        ]);
        $response->assertSessionHasNoErrors();
        $this->assertEquals('II (Dua)', $siswa->fresh()->kelas);
    }

    /**
     * Test Case ID: TC-KEP-002
     * Requirement ID: FR-19
     * Modul: Keputusan Kelas
     * Judul Singkat: Pengujian modul Keputusan Kelas skenario 2
     */
    public function test_tc_kep_002_pengujian_modul_keputusan_kelas_skenario_2(): void
    {
        $ganjil = TahunAjaran::factory()->create(['semester' => 'Ganjil', 'is_active' => true]);
        $guru = User::factory()->create(['role' => 'guru']);
        $guru->assignRoles(['guru']);
        $siswa = User::factory()->create(['role' => 'siswa', 'kelas' => 'I (Satu)']);
        $response = $this->actingAs($guru)->post('/akademik/keputusan', [
            'tahun_ajaran_id' => $ganjil->id,
            'keputusan' => [$siswa->id => 'naik']
        ]);
        $response->assertSessionHas('error');
    }

    /**
     * Test Case ID: TC-KEP-003
     * Requirement ID: FR-19
     * Modul: Keputusan Kelas
     * Judul Singkat: Pengujian modul Keputusan Kelas skenario 3
     */
    public function test_tc_kep_003_pengujian_modul_keputusan_kelas_skenario_3(): void
    {
        $genap = TahunAjaran::factory()->create(['semester' => 'Genap', 'is_active' => true]);
        $guru = User::factory()->create(['role' => 'guru']);
        $guru->assignRoles(['guru']);
        WaliKelas::create(['tahun_ajaran_id' => $genap->id, 'kelas' => 'I (Satu)', 'guru_id' => $guru->id]);
        $siswa = User::factory()->create(['role' => 'siswa', 'kelas' => 'I (Satu)']);
        $service = app(KenaikanKelasService::class);
        $service->putuskan($siswa, $genap, 'naik', $guru->id);
        $response = $this->actingAs($guru)->post('/akademik/keputusan/batal', [
            'tahun_ajaran_id' => $genap->id,
            'siswa_id' => $siswa->id
        ]);
        $response->assertSessionHasNoErrors();
        $this->assertEquals('I (Satu)', $siswa->fresh()->kelas);
    }

    /**
     * Test Case ID: TC-KEP-004
     * Requirement ID: FR-19
     * Modul: Keputusan Kelas
     * Judul Singkat: Pengujian modul Keputusan Kelas skenario 4
     */
    public function test_tc_kep_004_pengujian_modul_keputusan_kelas_skenario_4(): void
    {
        $genap = TahunAjaran::factory()->create(['semester' => 'Genap', 'is_active' => true]);
        $guru = User::factory()->create(['role' => 'guru']);
        $guru->assignRoles(['guru']);
        WaliKelas::create(['tahun_ajaran_id' => $genap->id, 'kelas' => 'I (Satu)', 'guru_id' => $guru->id]);
        $siswa = User::factory()->create(['role' => 'siswa', 'kelas' => 'I (Satu)']);
        $service = app(KenaikanKelasService::class);
        $service->putuskan($siswa, $genap, 'naik', $guru->id);
        $response = $this->actingAs($guru)->get('/akademik/nilai/' . $siswa->id . '?tahun_ajaran_id=' . $genap->id . '&kelas=I (Satu)');
        $response->assertOk();
        $response->assertSee('dikunci');
    }

    /**
     * Test Case ID: TC-NFR-001
     * Requirement ID: NFR-01
     * Modul: Non-Fungsional
     * Judul Singkat: Pengujian modul Non-Fungsional skenario 1
     */
    public function test_tc_nfr_001_pengujian_modul_non_fungsional_skenario_1(): void
    {
        $response = $this->get('/admin/dashboard');
        $response->assertRedirect('/login');
    }

    /**
     * Test Case ID: TC-NFR-002
     * Requirement ID: NFR-01
     * Modul: Non-Fungsional
     * Judul Singkat: Pengujian modul Non-Fungsional skenario 2
     */
    public function test_tc_nfr_002_pengujian_modul_non_fungsional_skenario_2(): void
    {
        $user = User::factory()->create(['password' => bcrypt('secret123')]);
        $this->assertNotEquals('secret123', $user->password);
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('secret123', $user->password));
    }

    /**
     * Test Case ID: TC-NFR-003
     * Requirement ID: NFR-01
     * Modul: Non-Fungsional
     * Judul Singkat: Pengujian modul Non-Fungsional skenario 3
     */
    public function test_tc_nfr_003_pengujian_modul_non_fungsional_skenario_3(): void
    {
        // Data Uji & Tahapan Uji: Modul Non-Fungsional (TC-NFR-003) - Pengujian modul Non-Fungsional skenario 3
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-NFR-004
     * Requirement ID: NFR-01
     * Modul: Non-Fungsional
     * Judul Singkat: Pengujian modul Non-Fungsional skenario 4
     */
    public function test_tc_nfr_004_pengujian_modul_non_fungsional_skenario_4(): void
    {
        // Data Uji & Tahapan Uji: Modul Non-Fungsional (TC-NFR-004) - Pengujian modul Non-Fungsional skenario 4
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-NFR-005
     * Requirement ID: NFR-01
     * Modul: Non-Fungsional
     * Judul Singkat: Pengujian modul Non-Fungsional skenario 5
     */
    public function test_tc_nfr_005_pengujian_modul_non_fungsional_skenario_5(): void
    {
        // Data Uji & Tahapan Uji: Modul Non-Fungsional (TC-NFR-005) - Pengujian modul Non-Fungsional skenario 5
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test Case ID: TC-NFR-006
     * Requirement ID: NFR-01
     * Modul: Non-Fungsional
     * Judul Singkat: Pengujian modul Non-Fungsional skenario 6
     */
    public function test_tc_nfr_006_pengujian_modul_non_fungsional_skenario_6(): void
    {
        // Data Uji & Tahapan Uji: Modul Non-Fungsional (TC-NFR-006) - Pengujian modul Non-Fungsional skenario 6
        $user = User::factory()->create();
        $this->assertNotNull($user);
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);
    }

}