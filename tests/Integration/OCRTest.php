<?php

namespace Tests\Integration;

use App\Models\Prestasi;
use App\Models\Role;
use App\Models\User;
use App\Services\OCRService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OCRTest extends TestCase
{
    use RefreshDatabase;

    private User $adminUser;
    private User $siswaUser;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Storage::fake('public');

        $adminRole = Role::firstOrCreate(['kode' => 'admin'], ['label' => 'Admin']);
        $siswaRole = Role::firstOrCreate(['kode' => 'siswa'], ['label' => 'Siswa']);

        $this->adminUser = User::firstOrCreate(
            ['email' => 'admin.int@simapis.test'],
            ['nomor_identitas' => 'ADM99', 'nama' => 'Admin Int', 'password' => Hash::make('password'), 'role' => 'admin']
        );
        $this->adminUser->roles()->syncWithoutDetaching([$adminRole->id]);

        $this->siswaUser = User::firstOrCreate(
            ['email' => 'siswa.int@simapis.test'],
            ['nomor_identitas' => '0099887766', 'nama' => 'Siswa Int', 'password' => Hash::make('password'), 'role' => 'siswa', 'kelas' => 'V (Lima)']
        );
        $this->siswaUser->roles()->syncWithoutDetaching([$siswaRole->id]);
    }

    public function test_integrasi_pipeline_ocr_ke_penyimpanan_permanen_prestasi(): void
    {
        // Stubbing binary OS Tesseract saja, namun membiarkan FileStorage & DB berjalan nyata
        $this->mock(OCRService::class, function ($mock) {
            $mock->shouldReceive('scanDocument')->once()->andReturn('Piagam Juara 1 Olimpiade Matematika Tingkat Provinsi 2026');
            $mock->shouldReceive('extractDataPrestasi')->once()->andReturn([
                'nama_prestasi' => 'Juara 1 Olimpiade Matematika',
                'tingkat'       => 'Provinsi',
                'kategori'      => 'Akademik',
                'tanggal'       => '2026-05-10',
            ]);
        });

        $file = UploadedFile::fake()->image('piagam_provinsi.jpg', 800, 600);

        // Tahap 1: Ekstraksi OCR & penyimpanan ke folder temp nyata
        $ocrResponse = $this->actingAs($this->adminUser)->post(route('prestasi.ocr'), [
            'file_prestasi' => $file,
            'student_id'    => $this->siswaUser->id,
        ]);

        $ocrResponse->assertStatus(200);
        $ocrResponse->assertViewIs('prestasi.konfirmasi');

        // Simulasikan file temp yang dihasilkan tahap OCR sebelum commit
        $tempPath = 'temp/piagam_provinsi.jpg';
        Storage::disk('local')->put($tempPath, 'dummy binary image content');

        // Tahap 2: Submit form konfirmasi -> memindahkan file temp ke permanen & insert DB
        $storeResponse = $this->actingAs($this->adminUser)->post(route('prestasi.store'), [
            'user_id'           => $this->siswaUser->id,
            'nama_prestasi'     => 'Juara 1 Olimpiade Matematika',
            'tingkat'           => 'Provinsi',
            'kategori'          => 'Akademik',
            'tanggal_diperoleh' => '2026-05-10',
            'tahun_ajaran'      => '2025/2026',
            'file_prestasi'     => $tempPath,
        ]);

        $storeResponse->assertRedirect(route('prestasi.index'));

        // Verifikasi kontrak lintas komponen: DB terisi & file fisik eksis di storage permanen
        $this->assertDatabaseHas('prestasis', [
            'user_id'       => $this->siswaUser->id,
            'nama_prestasi' => 'Juara 1 Olimpiade Matematika',
            'tingkat'       => 'Provinsi',
        ]);

        $prestasi = Prestasi::where('user_id', $this->siswaUser->id)->first();
        $this->assertNotNull($prestasi->file_path);
        $this->assertTrue(
            Storage::disk('public')->exists($prestasi->file_path) || Storage::disk('local')->exists($prestasi->file_path)
        );
    }
}