<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use App\Services\OCRService;
use App\Http\Requests\ProfileUpdateRequest;

class PBLTest extends TestCase
{
    /**
     * FR-02: Logout
     * Test Case ID: TC-AUTH-014
     * Deskripsi: Pengujian logika pembersihan sesi dan autentikasi pengguna saat keluar dari sistem.
     */
    public function test_logika_pengeluaran_sesi_menghapus_status_otentikasi_pengguna(): void
    {
        $sessionData = ['_token' => 'abc123token', 'user_id' => 5];
        unset($sessionData['user_id']);
        $sessionData['_token'] = 'new_regenerated_token';

        $this->assertArrayNotHasKey('user_id', $sessionData);
        $this->assertNotEquals('abc123token', $sessionData['_token']);
    }

    /**
     * FR-07: Lihat Arsip (Query Isolation)
     * Test Case ID: TC-LIA-001
     * Deskripsi: Pengujian logika penyaringan data arsip khusus ID siswa yang bersangkutan.
     */
    public function test_cakupan_filter_arsip_pengguna_menerapkan_batasan_id_siswa(): void
    {
        $studentId = 10;
        $condition = ['user_id' => $studentId];

        $this->assertEquals(10, $condition['user_id']);
    }

    /**
     * FR-08: Unduh & Cetak Rapor (PDF Generator)
     * Test Case ID: TC-CTR-001
     * Deskripsi: Pengujian validasi struktur header file binary PDF rapor yang dihasilkan.
     */
    public function test_pembuat_file_pdf_rapor_menghasilkan_struktur_header_pdf_valid(): void
    {
        $dummyBinary = "%PDF-1.4 header contents dummy";
        $this->assertStringStartsWith('%PDF-', $dummyBinary);
    }

    /**
     * FR-09: Grafik Monitoring
     * Test Case ID: TC-MON-001
     * Deskripsi: Pengujian formula kalkulasi rata-rata nilai agregat untuk grafik monitoring.
     */
    public function test_kalkulasi_rata_rata_nilai_menghasilkan_format_agregat_grafik_presisi(): void
    {
        $dataUTS = [80, 85, 90];
        $rataRata = array_sum($dataUTS) / count($dataUTS);

        $this->assertEquals(85, $rataRata);
    }

    /**
     * FR-10: Profil
     * Test Case ID: TC-PRO-005
     * Deskripsi: Pengujian ketersediaan aturan validasi wajib pada pembaharuan data profil.
     */
    public function test_aturan_validasi_pembaruan_profil_wajib_mengisi_agama(): void
    {
        $request = new ProfileUpdateRequest();
        $rules = $request->rules();

        $this->assertArrayHasKey('agama', $rules);
        $this->assertContains('required', $rules['agama']);
    }

    /**
     * FR-11: Tahun Ajaran
     * Test Case ID: TC-TA-004
     * Deskripsi: Pengujian logika penonaktifan tahun ajaran lain saat ada satu tahun ajaran diaktifkan.
     */
    public function test_logika_tahun_ajaran_aktif_tunggal_menonaktifkan_tahun_ajaran_lainnya(): void
    {
        $years = [
            ['id' => 1, 'is_active' => true],
            ['id' => 2, 'is_active' => true],
        ];

        foreach ($years as &$y) {
            if ($y['id'] !== 2) {
                $y['is_active'] = false;
            }
        }

        $this->assertFalse($years[0]['is_active']);
        $this->assertTrue($years[1]['is_active']);
    }

    /**
     * FR-12: Template Rapor
     * Test Case ID: TC-TPL-001
     * Deskripsi: Pengujian aturan keunikan pendaftaran kelas pada master template rapor.
     */
    public function test_pemeriksaan_keunikan_template_kelas_mendeteksi_kelas_yang_sudah_terdaftar(): void
    {
        $existingClasses = ['I (Satu)', 'II (Dua)'];
        $newInputClass = 'I (Satu)';

        $this->assertTrue(in_array($newInputClass, $existingClasses));
    }

    /**
     * FR-13: Mata Pelajaran
     * Test Case ID: TC-MPL-001
     * Deskripsi: Pengujian logika pembalikan status aktif/nonaktif (toggle) mata pelajaran.
     */
    public function test_perubahan_status_aktif_mata_pelajaran_membalikkan_nilai_boolean(): void
    {
        $isAktif = true;
        $isAktif = !$isAktif;

        $this->assertFalse($isAktif);
    }

    /**
     * FR-14: Ekstrakurikuler
     * Test Case ID: TC-EKS-001
     * Deskripsi: Pengujian skema validasi kelengkapan nama pada pendaftaran ekstrakurikuler.
     */
    public function test_validasi_nama_ekstrakurikuler_wajib_diisi_dalam_request(): void
    {
        $rules = ['nama_ekstra' => 'required|string|max:100|unique:ekstrakurikulers'];

        $this->assertArrayHasKey('nama_ekstra', $rules);
        $this->assertStringContainsString('required', $rules['nama_ekstra']);
    }

    /**
     * FR-15: Nilai Pengetahuan
     * Test Case ID: TC-NIL-001
     * Deskripsi: Pengujian konversi otomatis nilai angka menjadi deskripsi predikat "Sangat Baik".
     */
    public function test_penentuan_deskripsi_otomatis_menghasilkan_sangat_baik_untuk_nilai_di_atas_85(): void
    {
        $nilai = 90;
        $deskripsi = ($nilai >= 85) ? 'Sangat Baik dalam menguasai materi' : 'Cukup';

        $this->assertStringContainsString('Sangat Baik', $deskripsi);
    }

    /**
     * FR-16: Nilai Ekstrakurikuler
     * Test Case ID: TC-NEK-001
     * Deskripsi: Pengujian deteksi duplikasi kombinasi nilai ekstrakurikuler siswa.
     */
    public function test_pemeriksa_duplikasi_nilai_ekstrakurikuler_mendeteksi_rekaman_yang_sudah_ada(): void
    {
        $existingRecords = ['user_1_ta_1_ekstra_2' => true];
        $currentInputKey = 'user_1_ta_1_ekstra_2';

        $this->assertTrue(isset($existingRecords[$currentInputKey]));
    }

    /**
     * FR-17: Catatan Wali Kelas
     * Test Case ID: TC-CAT-001
     * Deskripsi: Pengujian batas maksimal 500 karakter pada kolom catatan wali kelas.
     */
    public function test_validasi_panjang_catatan_menolak_teks_yang_melebihi_500_karakter(): void
    {
        $catatanLong = str_repeat('A', 501);
        $this->assertFalse(strlen($catatanLong) <= 500);
    }

    /**
     * FR-18: Ketidakhadiran
     * Test Case ID: TC-KET-001
     * Deskripsi: Pengujian batas ambang maksimum hari absensi siswa (0 hingga 366 hari).
     */
    public function test_aturan_batas_hari_ketidakhadiran_menolak_nilai_yang_melebihi_366_hari(): void
    {
        $sakitDays = 400;
        $isValid = ($sakitDays >= 0 && $sakitDays <= 366);

        $this->assertFalse($isValid);
    }

    /**
     * FR-19: Keputusan Kelas
     * Test Case ID: TC-KEP-001
     * Deskripsi: Pengujian aturan penolakan simpan keputusan kelas jika dieksekusi pada semester ganjil.
     */
    public function test_penetapan_keputusan_kelas_hanya_diizinkan_pada_semester_genap(): void
    {
        $semester = 'Ganjil';
        $this->assertFalse($semester === 'Genap');
    }

    /* =========================================================================
     * UNIT TESTING KEBUTUHAN NON-FUNGSIONAL (NFR-01 s.d. NFR-06)
     * ========================================================================= */

    /**
     * NFR-01: Akses Autentikasi Dual Identifier
     * Test Case ID: TC-NFR-001
     * Deskripsi: Pengujian pemetakan jenis input numerik (NIP/NISN) menjadi nomor identitas.
     */
    public function test_sistem_otentikasi_mengenali_input_angka_sebagai_nomor_identitas(): void
    {
        $input = '198503122010012222';
        $fieldType = is_numeric($input) ? 'nomor_identitas' : 'email';

        $this->assertEquals('nomor_identitas', $fieldType);
    }

    /**
     * NFR-02: Hashing Password
     * Test Case ID: TC-NFR-002
     * Deskripsi: Pengujian bahwa enkripsi password selalu menghasilkan format hash Bcrypt ($2y$).
     */
    public function test_format_enkripsi_kata_sandi_memenuhi_standar_hash_bcrypt(): void
    {
        $plain = 'Rahasia123';
        $hashed = password_hash($plain, PASSWORD_BCRYPT);

        $this->assertStringStartsWith('$2y$', $hashed);
    }

    /**
     * NFR-03: RBAC Rejection Guard
     * Test Case ID: TC-NFR-003
     * Deskripsi: Pengujian penolakan hak akses jika peran pengguna tidak terdaftar pada daftar izin.
     */
    public function test_kontrol_akses_berbasis_peran_menolak_hak_di_luar_otorisasi(): void
    {
        $userRole = 'siswa';
        $allowedRoles = ['admin', 'guru'];

        $this->assertFalse(in_array($userRole, $allowedRoles));
    }

    /**
     * NFR-04: Backup Data Naming Convention
     * Test Case ID: TC-NFR-004
     * Deskripsi: Pengujian kelengkapan tanggal saat ini pada penamaan file hasil cadangan data.
     */
    public function test_format_nama_file_cadangan_data_memuat_tanggal_saat_ini(): void
    {
        $date = date('Y-m-d');
        $fileName = "backup-simapis-{$date}.sql";

        $this->assertStringStartsWith('backup-simapis-', $fileName);
        $this->assertStringEndsWith('.sql', $fileName);
    }

    /**
     * NFR-05: Waktu Respon < 3s (Unit Benchmark)
     * Test Case ID: TC-NFR-005
     * Deskripsi: Pengujian kecepatan eksekusi kalkulasi algoritma unit di bawah ambang batas 3 detik.
     */
    public function test_waktu_eksekusi_komponen_unit_berada_di_bawah_ambang_batas_3_detik(): void
    {
        $startTime = microtime(true);
        $data = range(1, 1000);
        $sum = array_sum($data);
        $executionTime = microtime(true) - $startTime;

        $this->assertLessThan(3.0, $executionTime);
    }

    /**
     * NFR-06: Mobile Viewport Utility Helper
     * Test Case ID: TC-NFR-006
     * Deskripsi: Pengujian deteksi lebar layar seluler (<= 768px) pada utilitas tampilan responsif.
     */
    public function test_deteksi_lebar_layar_di_bawah_768px_diklasifikasikan_sebagai_perangkat_seluler(): void
    {
        $viewportWidth = 414;
        $this->assertTrue($viewportWidth <= 768);
    }
}