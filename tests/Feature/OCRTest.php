<?php

namespace Tests\Feature;

use App\Models\Ijazah;
use App\Models\LogAktivitas;
use App\Models\Prestasi;
use App\Models\Rapor;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OCRTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;
    protected User $siswaUser;
    protected Role $adminRole;
    protected Role $siswaRole;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        // Menggunakan firstOrCreate agar tidak memicu unique constraint violation jika data sudah ada
        $this->adminRole  = Role::firstOrCreate(['kode' => 'admin'], ['label' => 'Admin']);
        $this->siswaRole  = Role::firstOrCreate(['kode' => 'siswa'], ['label' => 'Siswa']);

        // Instansiasi user (menggunakan firstOrCreate)
        $this->adminUser = User::firstOrCreate(
            ['email' => 'adminsimapis1@gmail.com'],
            [
                'nomor_identitas' => 'ADM001',
                'nama'            => 'Admin SIMAPIS',
                'password'        => Hash::make('ciumdulu'),
                'role'            => 'admin',
            ]
        );
        if (!$this->adminUser->roles()->where('role_id', $this->adminRole->id)->exists()) {
            $this->adminUser->roles()->attach($this->adminRole->id);
        }

        $this->siswaUser = User::firstOrCreate(
            ['email' => 'upinsiswa@gmail.com'],
            [
                'nomor_identitas' => '1234567890',
                'nama'            => 'Upin Siswa',
                'password'        => Hash::make('upin1234'),
                'role'            => 'siswa',
                'kelas'           => 'I (Satu)',
            ]
        );
        if (!$this->siswaUser->roles()->where('role_id', $this->siswaRole->id)->exists()) {
            $this->siswaUser->roles()->attach($this->siswaRole->id);
        }
    }

    public function test_tc_ocr_001_ekstraksi_teks_arsip_dengan_tesseract_ocr_berhasil_valid(): void
    {
        Storage::fake('public');
        $file = UploadedFile::fake()->image('sertifikat_prestasi.jpg', 600, 400);

        // Mocking OCRService 
        $this->mock(OCRService::class, function ($mock) {
            $mock->shouldReceive('scanDocument')->andReturn('Piagam Penghargaan Juara 1 Lomba Sains Kabupaten 15 Agustus 2025');

            $mock->shouldReceive('extractDataPrestasi')
                 ->andReturn([
                     'nama_prestasi' => 'Juara 1 Lomba Sains',
                     'tingkat'       => 'Kabupaten',
                     'kategori'      => 'Akademik',
                     'tanggal'       => '2025-08-15'
                 ]);
        });

        // Mocking FileStorage
        $this->mock(\App\Services\FileStorage::class, function ($mock) {
            $mock->shouldReceive('upload')->andReturn('temp/prestasi_dummy.jpg');
        });

        // Menngirim request
        $response = $this->actingAs($this->adminUser)->from(route('prestasi.index'))
            ->post(route('prestasi.ocr'), [
                'file_prestasi' => $file,
                'student_id'    => $this->siswaUser->id,
            ]);

        $response->assertStatus(200);
        $response->assertViewIs('prestasi.konfirmasi');
        $response->assertViewHas('ocrData');
    }

    public function test_tc_ocr_002_penanganan_dokumen_buram_tanpa_teks_dengan_fallback_input_manual(): void
    {
        Storage::fake('public');
        $file = UploadedFile::fake()->image('gambar_buram.jpg', 100, 100);

        // Mocking OCRService untuk menangani gambar buram/tanpa teks
        $this->mock(OCRService::class, function ($mock) {
            $mock->shouldReceive('scanDocument')->andReturn('');

            $mock->shouldReceive('extractDataPrestasi')
                 ->andReturn([
                     'nama_prestasi' => 'Data tidak ditemukan',
                     'tingkat'       => 'Data tidak ditemukan',
                     'kategori'      => 'Data tidak ditemukan',
                     'tanggal'       => 'Data tidak ditemukan'
                 ]);
        });

        $this->mock(\App\Services\FileStorage::class, function ($mock) {
            $mock->shouldReceive('upload')->andReturn('temp/prestasi_buram_dummy.jpg');
        });

        $response = $this->actingAs($this->adminUser)->from(route('prestasi.index'))
            ->post(route('prestasi.ocr'), [
                'file_prestasi' => $file,
                'student_id'    => $this->siswaUser->id,
            ]);

        $response->assertStatus(200);
        $response->assertViewIs('prestasi.konfirmasi');
        $response->assertViewHas('ocrData');
    }
}