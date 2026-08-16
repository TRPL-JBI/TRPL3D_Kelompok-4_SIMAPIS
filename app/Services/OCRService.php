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
        try {
            $ocr = new TesseractOCR($filePath);
            $ocr->executable($this->executableTesseractPath);
            $ocr->lang('ind', 'eng');

            $rawText = $ocr->run();
            return $this->cleanText($rawText);
        } catch (Exception $e) {
            return "Error OCR: " . $e->getMessage();
        }
    }

    private function cleanText(string $rawText): string
    {
        return trim(preg_replace('/[^\w\s\.\-\/\:\,\(\)]/', '', $rawText));
    }

    public function extractDataPrestasi(string $text): array
    {
        $data = [
            'nama_prestasi' => 'Data tidak ditemukan',
            'tingkat'       => 'Data tidak ditemukan',
            'kategori'      => 'Data tidak ditemukan',
            'tanggal'       => 'Data tidak ditemukan',
        ];

        if ($found = $this->parseRegex($text, '/(?:Lomba|Juara|Prestasi|Kejuaraan)\s+([^\n]{3,80})/i')) {
            $data['nama_prestasi'] = $found;
        }

        if ($found = $this->parseRegex($text, '/(?:Tingkat|Level)\s+(Nasional|Provinsi|Kabupaten|Kecamatan|Internasional)/i')) {
            $data['tingkat'] = $found;
        }

        if ($found = $this->parseRegex($text, '/(?:Kategori)\s+(Akademik|Non.?Akademik)/i')) {
            $data['kategori'] = $found;
        }

        if ($found = $this->parseRegex($text, '/(\d{1,2}\s+\w+\s+\d{4})/i')) {
            $data['tanggal'] = $found;
        }

        return $data;
    }

    public function extractDataIjazah(string $text): array
    {
        $data = [
            'nis'           => 'Data tidak ditemukan',
            'npsn'          => 'Data tidak ditemukan',
            'nomor_ijazah'  => 'Data tidak ditemukan',
            'tahun_lulus'   => 'Data tidak ditemukan',
        ];

        if ($found = $this->parseRegex($text, '/(?:Nomor Induk Siswa)\s*:?\s*(\d{4,})/i')) {
            $data['nis'] = $found;
        }

        if ($found = $this->parseRegex($text, '/(?:Nomor Pokok Sekolah Nasional)\s*:?\s*(\d+)/i')) {
            $data['npsn'] = $found;
        }

        if ($found = $this->parseRegex($text, '/(DN[\-\d]+\/[A-Z\-]+\/\w+\/\d+)/i')) {
            $data['nomor_ijazah'] = $found;
        }

        if ($found = $this->parseRegex($text, '/(?:TAHUN PELAJARAN)\s+(\d{4}\/\d{4})/i')) {
            $data['tahun_lulus'] = $found;
        }

        return $data;
    }

    public function extractDataRapor(string $text): array
    {
        $data = [
            'semester'       => 'Data tidak ditemukan',
            'kelas'          => 'Data tidak ditemukan',
            'tahun_ajaran'   => 'Data tidak ditemukan',
            'rata_rata_nilai' => '',
        ];

        if ($found = $this->parseRegex($text, '/(?:Semester)\s*:?\s*(I|II|1|2)/i')) {
            $map = ['I'=>'Ganjil', 'II'=>'Genap', '1'=>'Ganjil', '2'=>'Genap'];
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