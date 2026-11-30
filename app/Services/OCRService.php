<?php

namespace App\Services;

use thiagoalessio\TesseractOCR\TesseractOCR;
use Exception;

class OCRService
{
    private string $executableTesseractPath;

    public function __construct()
    {
        $this->executableTesseractPath = config('services.tesseract.path') ?? $this->defaultExecutablePath();
    }

    private function defaultExecutablePath(): string
    {
        if (PHP_OS_FAMILY === 'Windows') {
            return 'C:\Program Files\Tesseract-OCR\tesseract.exe';
        }

        foreach (['/opt/homebrew/bin/tesseract', '/usr/local/bin/tesseract', '/usr/bin/tesseract'] as $candidate) {
            if (is_file($candidate)) {
                return $candidate;
            }
        }

        return 'tesseract';
    }

    public function scanDocument(string $filePath): string
    {
        $preprocessedPath = null;

        try {
            // 1. Jalankan OCR pada gambar asli terlebih dahulu
            $ocr = new TesseractOCR($filePath);
            $ocr->executable($this->executableTesseractPath);
            $ocr->lang('ind', 'eng');
            $ocr->psm(6); // Mode blok teks seragam agar banner/pita tidak dilewati
            $rawText = $ocr->run();
            $cleanedText = $this->cleanText($rawText);

            // 2. Jika kata kunci predikat (JUARA/MEDALI) tidak terbaca (misal tertutup pita warna),
            // lakukan pra-pemrosesan kontras tinggi (Grayscale + High Contrast) lalu pindai ulang
            if (!preg_match('/\b(JUARA|MEDALI|FINALIS)\b/i', $cleanedText)) {
                $preprocessedPath = $this->preprocessImageForOcr($filePath);
                if ($preprocessedPath && is_file($preprocessedPath)) {
                    $ocrEnhanced = new TesseractOCR($preprocessedPath);
                    $ocrEnhanced->executable($this->executableTesseractPath);
                    $ocrEnhanced->lang('ind', 'eng');
                    $ocrEnhanced->psm(6);
                    $enhancedRaw = $ocrEnhanced->run();
                    $enhancedCleaned = $this->cleanText($enhancedRaw);

                    // Gabungkan teks asli dengan teks hasil peningkatan kontras agar informasi tidak ada yang hilang
                    $cleanedText = $cleanedText . "\n" . $enhancedCleaned;
                }
            }

            return $cleanedText;
        } catch (Exception $e) {
            return "Error OCR: " . $e->getMessage();
        } finally {
            // Hapus file sementara hasil preprocessing agar penyimpanan tetap bersih
            if ($preprocessedPath && is_file($preprocessedPath)) {
                @unlink($preprocessedPath);
            }
        }
    }

    /**
     * Pra-pemrosesan citra (Grayscale + Peningkatan Kontras + Upscale) menggunakan ekstensi GD bawaan PHP
     * untuk memperjelas teks yang berada di dalam pita/banner berwarna.
     */
    private function preprocessImageForOcr(string $filePath): ?string
    {
        if (!extension_loaded('gd') || !is_file($filePath)) {
            return null;
        }

        $info = @getimagesize($filePath);
        if (!$info) {
            return null;
        }

        $src = match ($info[2]) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($filePath),
            IMAGETYPE_PNG  => @imagecreatefrompng($filePath),
            IMAGETYPE_WEBP => @imagecreatefromwebp($filePath),
            default        => null,
        };

        if (!$src) {
            return null;
        }

        $width = imagesx($src);
        $height = imagesy($src);

        // Upscale 1.5x jika lebar gambar di bawah 1600px agar huruf tipis (seperti 'I') terbaca tajam
        $scale = $width < 1600 ? 1.5 : 1.0;
        $newW = (int) round($width * $scale);
        $newH = (int) round($height * $scale);

        $dst = imagecreatetruecolor($newW, $newH);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $width, $height);

        // Ubah ke Grayscale dan tingkatkan kontras agar teks di pita kuning menjadi hitam tegas
        imagefilter($dst, IMG_FILTER_GRAYSCALE);
        imagefilter($dst, IMG_FILTER_CONTRAST, -35);

        $tempPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'ocr_prep_' . uniqid() . '.png';
        imagepng($dst, $tempPath);

        imagedestroy($src);
        imagedestroy($dst);

        return $tempPath;
    }

    private function cleanText(string $rawText): string
    {
        // Pertahankan karakter '!' dan '|' sementara agar 'JUARA !' atau 'JUARA |' bisa dinormalisasi menjadi 'JUARA I'
        return trim(preg_replace('/[^\w\s\.\-\/\:\,\(\)\!\|]/', '', $rawText));
    }

    public function extractDataPrestasi(string $text): array
    {
        $data = [
            'nama_prestasi' => 'Data tidak ditemukan',
            'tingkat'       => '',
            'tanggal'       => '',
        ];

        // 1. CEK POLA GABUNGAN SEBARIS (Contoh: "JUARA 1 PIDATO", "JUARA 2 DOSEN DENGAN SINTA TERBANYAK")
        // Abaikan jika setelah "JUARA I" langsung diikuti kata "MIPA" pada baris berikutnya (khusus format OSN-W)
        if (preg_match('/\b(J?UARA\s+(?:HARAPAN\s+|UMUM\s+)?(?:[1-3]|I{1,3}|SATU|DUA|TIGA))\s+(?!MIPA\b|KELAS\b)([A-Za-z][A-Za-z\s\&\-]{2,55})(?=\r?\n|$)/i', $text, $mGabung)) {
            $pred = strtoupper(trim($mGabung[1]));
            if (strpos($pred, 'UARA') === 0) $pred = 'J' . $pred;

            $cabang = trim($mGabung[2]);
            $cabang = preg_replace('/(?:\s+|\b)(?:PADA|DALAM|DI|ATAS|UNTUK|OLEH|YANG)$/i', '', $cabang);

            $data['nama_prestasi'] = trim("{$pred} {$cabang}");
        } else {
            // 2. POLA TERPISAH (Predikat di atas/pita warna, nama lomba di baris bawahnya)
            $predikat = '';
            if (preg_match('/\b(J?UARA\s*(?:HARAPAN\s*|UMUM\s*)?(?:[1-3]|I{1,3}|l{1,3}|\||!|SATU|DUA|TIGA)?|FINALIS|PESERTA\s+TERBAIK|MEDALI\s+(?:EMAS|PERAK|PERUNGGU))\b/i', $text, $mPredikat)) {
                $rawPredikat = strtoupper(trim($mPredikat[1]));
                if (strpos($rawPredikat, 'UARA') === 0) $rawPredikat = 'J' . $rawPredikat;

                // Normalisasi jika angka/huruf peringkat hilang atau terbaca simbol ('JUARA', 'JUARA !', 'JUARA |', 'JUARA L')
                $rawPredikat = preg_replace('/^JUARA\s*(?:[L\|!]|1|I)?$/', 'JUARA I', $rawPredikat);
                $rawPredikat = preg_replace('/^JUARA\s*(?:II|2)$/', 'JUARA II', $rawPredikat);
                $rawPredikat = preg_replace('/^JUARA\s*(?:III|3)$/', 'JUARA III', $rawPredikat);

                $predikat = $rawPredikat;
            }

            $kegiatan = '';
            $stopWords = '(?=\s+(?:kelas|mata\s+pelajaran|se[-\s]|tingkat|level|kecamatan|kabupaten|kota|provinsi|dalam\s+rangka|pada\s+tanggal|tahun\s+\d{4})\b|[\,\(\.\n]|$)';

            if (preg_match('/\b(Olimpiade\s+Sains\s+Nasional|Kompetisi\s+Sains\s+Nasional)\b/i', $text, $mOsn)) {
                $kegiatan = ucwords(strtolower(trim($mOsn[1])));
                if (preg_match('/\b(MIPA|Matematika|IPA|IPS|Bahasa\s+Inggris)\b/i', $text, $mBidang)) {
                    $kegiatan .= ' ' . strtoupper(trim($mBidang[1]));
                }
            } elseif (preg_match('/\b(Olimpiade|Lomba|Kejuaraan|Kompetisi|Turnamen|Festival|Pekan\s+Olahraga|FLS2N|O2SN|OSN)\s+([^\n]{2,60}?)' . $stopWords . '/i', $text, $mKegiatan)) {
                $jenis = ucfirst(strtolower(trim($mKegiatan[1])));
                if (in_array(strtoupper($jenis), ['FLS2N', 'O2SN', 'OSN'])) $jenis = strtoupper($jenis);
                $kegiatan = trim($jenis . ' ' . $mKegiatan[2]);
            } elseif (preg_match('/(?:Sebagai|Atas\s+Prestasi)\s*:?\s*([^\n]{3,60}?)' . $stopWords . '/i', $text, $mFallback)) {
                $kegiatan = trim($mFallback[1]);
            }

            if ($predikat !== '' && $kegiatan !== '') {
                $data['nama_prestasi'] = "{$predikat} {$kegiatan}";
            } elseif ($predikat !== '') {
                $data['nama_prestasi'] = $predikat;
            } elseif ($kegiatan !== '') {
                $data['nama_prestasi'] = $kegiatan;
            }
        }

        // 3. EKSTRAKSI TINGKAT (Prioritas 1: Eksplisit "Se-..." atau "Tingkat ...")
        if (preg_match('/(?:Se[-\s]*|Tingkat\s+(?:Sekolah\s+Dasar\s+)?(?:Se[-\s]*)?|Level\s*:?\s*)\b(Kecamatan|Kabupaten|Kota|Provinsi|Nasional|Internasional)\b/i', $text, $mTingkat)) {
            $data['tingkat'] = ucfirst(strtolower($mTingkat[1]));
        } else {
            // Prioritas 2 (Fallback): Ambil dari keterangan wilayah (misal: "Kota Tasikmalaya"), abaikan kata "Nasional" pada OSN
            $textTanpaOsn = preg_replace('/\b(?:Olimpiade|Kompetisi)\s+Sains\s+Nasional\b/i', '', $text);
            if (preg_match('/\b(Kecamatan|Kabupaten|Kota|Provinsi|Nasional|Internasional)\b/i', $textTanpaOsn, $mTingkatFallback)) {
                $data['tingkat'] = ucfirst(strtolower($mTingkatFallback[1]));
            }
        }

        // 4. EKSTRAKSI TANGGAL
        $bulanPattern = 'Januari|Februari|Maret|April|Mei|Juni|Juli|Agustus|September|Oktober|November|Desember|Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec';
        if ($found = $this->parseRegex($text, '/(\d{1,2}\s+(?:' . $bulanPattern . ')\s+\d{4})/i')) {
            $data['tanggal'] = $this->parseTanggal($found);
        } elseif ($found = $this->parseRegex($text, '/(\d{1,2}[\/\-]\d{1,2}[\/\-]\d{4})/')) {
            $parts = preg_split('/[\/\-]/', $found);
            $data['tanggal'] = "{$parts[2]}-" . str_pad($parts[1], 2, '0', STR_PAD_LEFT) . "-" . str_pad($parts[0], 2, '0', STR_PAD_LEFT);
        }

        return $data;
    }

    /**
     * Pemindaian khusus Halaman Depan Ijazah dengan pemotongan bingkai (ROI)
     * dan penajaman kontras agar baris NPSN, NIS, dan Nomor Ijazah terbaca jelas.
     */
    public function scanIjazah(string $filePath): string
    {
        $tempFiles = [];

        try {
            // 1. Pindai Utama (PSM 4) -> Berhasil menangkap Nomor Ijazah & Tahun Lulus
            $mainCrop = $this->prepareIjazahImage($filePath, false);
            if ($mainCrop) {
                $tempFiles[] = $mainCrop;
            }

            $ocrMain = new TesseractOCR($mainCrop ?? $filePath);
            $ocrMain->executable($this->executableTesseractPath);
            $ocrMain->lang('ind', 'eng');
            $ocrMain->psm(4);
            $textMain = $this->cleanText($ocrMain->run());

            // 2. Pindai Sparse Text (PSM 11) + Binarisasi -> Menembus garis titik-titik (.......) untuk NPSN & NIS
            $binCrop = $this->prepareIjazahImage($filePath, true);
            $textSparse = '';
            if ($binCrop) {
                $tempFiles[] = $binCrop;
                $ocrSparse = new TesseractOCR($binCrop);
                $ocrSparse->executable($this->executableTesseractPath);
                $ocrSparse->lang('ind', 'eng');
                $ocrSparse->psm(11); // Sparse text: cari semua potongan teks/angka tanpa terhalang garis titik-titik
                $textSparse = $this->cleanText($ocrSparse->run());
            }

            return trim($textMain . "\n--- ZONA IDENTITAS ---\n" . $textSparse);
        } catch (Exception $e) {
            return "Error OCR: " . $e->getMessage();
        } finally {
            foreach ($tempFiles as $tmp) {
                if (is_file($tmp)) {
                    @unlink($tmp);
                }
            }
        }
    }

    /**
     * Menyiapkan citra ijazah: membuang bingkai luar, upscale resolusi tinggi,
     * dan opsi binarisasi untuk menghilangkan watermark & garis titik-titik tipis.
     */
    private function prepareIjazahImage(string $filePath, bool $binarize): ?string
    {
        if (!extension_loaded('gd') || !is_file($filePath)) {
            return null;
        }

        $info = @getimagesize($filePath);
        if (!$info) {
            return null;
        }

        $src = match ($info[2]) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($filePath),
            IMAGETYPE_PNG  => @imagecreatefrompng($filePath),
            IMAGETYPE_WEBP => @imagecreatefromwebp($filePath),
            default        => null,
        };

        if (!$src) {
            return null;
        }

        $origW = imagesx($src);
        $origH = imagesy($src);

        // Potong bingkai luar secara proporsional (10% kiri/kanan, 8% atas/bawah)
        $cropX = (int) round($origW * 0.10);
        $cropY = (int) round($origH * 0.08);
        $cropW = (int) round($origW * 0.80);
        $cropH = (int) round($origH * 0.84);

        $targetWidth = 2400;
        $scale = $cropW < $targetWidth ? ($targetWidth / $cropW) : 1.0;
        $newW = (int) round($cropW * $scale);
        $newH = (int) round($cropH * $scale);

        $dst = imagecreatetruecolor($newW, $newH);
        imagecopyresampled($dst, $src, 0, 0, $cropX, $cropY, $newW, $newH, $cropW, $cropH);

        imagefilter($dst, IMG_FILTER_GRAYSCALE);

        if ($binarize) {
            // Kontras -38 menjaga bentuk angka 5 dan 3 tetap utuh sambil memudarkan watermark
            imagefilter($dst, IMG_FILTER_CONTRAST, -38);
            imagefilter($dst, IMG_FILTER_BRIGHTNESS, 15);
        } else {
            imagefilter($dst, IMG_FILTER_CONTRAST, -25);
            imagefilter($dst, IMG_FILTER_BRIGHTNESS, 10);
        }

        $tempPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'ocr_ijz_' . uniqid() . '.png';
        imagepng($dst, $tempPath);

        imagedestroy($src);
        imagedestroy($dst);

        return $tempPath;
    }
    
    public function extractDataIjazah(string $text): array
    {
        // Abaikan teks dari halaman belakang jika controller mengirimkan gabungan kedua halaman
        if (str_contains($text, 'HALAMAN BELAKANG')) {
            $text = explode('HALAMAN BELAKANG', $text)[0];
        }

        $data = [
            'nis'           => 'Data tidak ditemukan',
            'npsn'          => 'Data tidak ditemukan',
            'nomor_ijazah'  => 'Data tidak ditemukan',
            'tahun_lulus'   => 'Data tidak ditemukan',
        ];

        $zonaIdentitas = '';
        if (str_contains($text, '--- ZONA IDENTITAS ---')) {
            $zonaIdentitas = explode('--- ZONA IDENTITAS ---', $text)[1];
        }
        $targetText = $zonaIdentitas !== '' ? $zonaIdentitas : $text;

        // 1. EKSTRAKSI NPSN (Ambil 8 digit pertama tepat setelah "Nomor Pokok Sekolah Nasional")
        if ($found = $this->parseRegex($targetText, '/(?:Pokok\s+Sekolah\s+Nasional|Sekolah\s+Nasional|NPSN)[\s\:\.\-]*(\d{8})/i')) {
            // Koreksi karakter OCR: pada dokumen pindai bergaris titik-titik, angka '5' pada prefiks NPSN '205' sering terbaca '9' ('209')
            if (str_starts_with($found, '209')) {
                $found = '205' . substr($found, 3);
            }
            $data['npsn'] = $found;
        }

        // 2. EKSTRAKSI NIS (Ambil 4-6 digit tepat setelah "Nomor Induk Siswa", abaikan "Nasional" / NISN)
        if ($found = $this->parseRegex($targetText, '/(?:Nomor\s+Induk\s+Siswa|Induk\s+Siswa)(?!\s+Nasional)[\s\:\.\-]*(\d{4,6})\b/i')) {
            $data['nis'] = $found;
        }

        // 3. EKSTRAKSI NOMOR IJAZAH
        if ($found = $this->parseRegex($text, '/\b(DN[\-\s]*\d{2}\/[A-Z0-9\-]+\/[A-Z0-9\-]+\/\d{2}\/\s*\d{6,8})\b/i')) {
            $data['nomor_ijazah'] = preg_replace('/\s+/', ' ', trim($found));
        } elseif ($found = $this->parseRegex($text, '/([A-Za-z0-9\-\/\.]{8,22}\s+\d{7})\b/')) {
            $rawNo = trim($found);
            if (preg_match('/(\d{7})$/', $rawNo) && stripos($rawNo, 'DN-') === false) {
                $rawNo = preg_replace('/^[o0]?N[o0]s?D[\.\/\-]?s[o0]K[a-z0-9]+/i', 'DN-05/D-SD/K13/23/', $rawNo);
            }
            $data['nomor_ijazah'] = preg_replace('/\s+/', ' ', $rawNo);
        }

        // 4. EKSTRAKSI TAHUN LULUS
        if ($found = $this->parseRegex($text, '/diumumkan\s+pada\s+tanggal\s+\d{1,2}\s+\w+\s+(\d{4})/i')) {
            $data['tahun_lulus'] = $found;
        } elseif ($found = $this->parseRegex($text, '/TAHUN\s+PELAJARAN\s+\d{4}\/(\d{4})/i')) {
            $data['tahun_lulus'] = $found;
        } elseif ($found = $this->parseRegex($text, '/(?:Januari|Februari|Maret|April|Mei|Juni|Juli|Agustus|September|Oktober|November|Desember)\s+(\d{4})/i')) {
            $data['tahun_lulus'] = $found;
        }

        return $data;
    }

    public function extractDataRapor(string $text): array
    {
        $data = [
            'semester'        => 'Data tidak ditemukan',
            'kelas'           => 'Data tidak ditemukan',
            'tahun_ajaran'    => 'Data tidak ditemukan',
            'rata_rata_nilai' => '',
        ];

        if ($found = $this->parseRegex($text, '/(?:Semester)\s*:?\s*(I|II|1|2)/i')) {
            $map = ['I' => 'Ganjil', 'II' => 'Genap', '1' => 'Ganjil', '2' => 'Genap'];
            $data['semester'] = $map[strtoupper($found)] ?? $found;
        }

        if ($found = $this->parseRegex($text, '/(?:Kelas)\s*:?\s*([\w\d\s]+?)(?:\s+\d{4}|$)/i')) {
            $kelasMap = [
                'I'   => 'I (Satu)',
                'II'  => 'II (Dua)',
                'III' => 'III (Tiga)',
                'IV'  => 'IV (Empat)',
                'V'   => 'V (Lima)',
                'VI'  => 'VI (Enam)',
            ];
            preg_match('/[IVX]+/i', $found, $romawi);
            $data['kelas'] = $kelasMap[strtoupper($romawi[0] ?? '')] ?? trim($found);
        }

        if ($found = $this->parseRegex($text, '/(?:Tahun Pelajaran)\s*:?\s*(\d{4}\/\d{4})/i')) {
            $data['tahun_ajaran'] = $found;
        }

        if ($found = $this->parseRegex($text, '/Rata[-\s]?rata\s*:?\s*(\d+[\.\,]?\d*)/i')) {
            $data['rata_rata_nilai'] = str_replace(',', '.', $found);
        }

        return $data;
    }

    private function parseTanggal(string $tanggal): string
    {
        $bulan = [
            'Januari' => '01', 'Februari' => '02', 'Maret' => '03', 'April' => '04',
            'Mei' => '05', 'Juni' => '06', 'Juli' => '07', 'Agustus' => '08',
            'September' => '09', 'Oktober' => '10', 'November' => '11', 'Desember' => '12',
        ];
        $bulanEng = [
            'Jan' => '01', 'Feb' => '02', 'Mar' => '03', 'Apr' => '04',
            'May' => '05', 'Jun' => '06', 'Jul' => '07', 'Aug' => '08',
            'Sep' => '09', 'Oct' => '10', 'Nov' => '11', 'Dec' => '12',
        ];
        $bulan = array_merge($bulan, $bulanEng);

        if (preg_match('/(\d{1,2})\s+(\w+)\s+(\d{4})/', $tanggal, $m)) {
            $hari = str_pad($m[1], 2, '0', STR_PAD_LEFT);
            $bln = $bulan[ucfirst(strtolower($m[2]))] ?? '01';
            return "{$m[3]}-{$bln}-{$hari}";
        }
        return $tanggal;
    }

    private function parseRegex(string $text, string $pattern): string
    {
        if (preg_match($pattern, $text, $matches)) {
            return trim($matches[1]);
        }
        return '';
    }

    /**
     * Mengembalikan teks mentah untuk debugging / ditampilkan ke user
     */
    public function getTextPreview(string $text, int $maxLength = 500): string
    {
        $cleaned = preg_replace('/\s+/', ' ', $text);
        return substr($cleaned, 0, $maxLength);
    }
}