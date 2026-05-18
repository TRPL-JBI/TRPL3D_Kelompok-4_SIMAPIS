<?php

namespace App\Services;

use thiagoalessio\TesseractOCR\TesseractOCR;
use Exception;

class OCRService
{
    /**
     * Jalur lokasi file tesseract.exe di windows.
     */
    private string $executableTesseractPath;

    /**
     * Method: __construct()
     * Fungsi: Melakukan inisialisasi awal path executable tesseract.
     */
    public function __construct()
    {
        $this->executableTesseractPath = 'C:\Program Files\Tesseract-OCR\tesseract.exe';
    }

    /**
     * Method: scanDocument()
     * Fungsi: Mengirim file ke mesin OCR dan menerima teks mentah (raw text).
     */
    public function scanDocument(string $filePath): string
    {
        try {
            $ocr = new TesseractOCR($filePath);
            $ocr->executable($this->executableTesseractPath);
            $ocr->lang('ind', 'eng'); // Menggunakan bahasa Indonesia dan Inggris

            $rawText = $ocr->run();
            return $this->cleanText($rawText);
        } catch (Exception $e) {
            return "Error OCR: " . $e->getMessage();
        }
    }

    /**
     * Method: cleanText()
     * Fungsi: Membersihkan simbol-simbol aneh hasil pembacaan OCR.
     */
    private function cleanText(string $rawText): string
    {
        // Menghapus karakter aneh namun tetap mempertahankan struktur dasar teks
        return trim(preg_replace('/[^\w\s\.\-\/]/', '', $rawText));
    }

    /**
     * Method: extractDataPrestasi()
     * Fungsi: Mencari pola teks spesifik dari sertifikat prestasi.
     */
    public function extractDataPrestasi(string $text): array
    {
        return [
            'nama_prestasi' => $this->parseRegex($text, '/Lomba\s+(.*)/i'),
            'tingkat'       => $this->parseRegex($text, '/Tingkat\s+(Nasional|Provinsi|Kabupaten)/i'),
            'kategori'      => $this->parseRegex($text, '/Kategori\s+(Akademik|Non-Akademik)/i'),
            'tanggal'       => $this->parseRegex($text, '/Tanggal\s+(\d{2}-\d{2}-\d{4})/i'),
        ];
    }

    /**
     * Method: extractDataIjazah()
     * Fungsi: Mencari pola teks spesifik dari ijazah.
     */
    public function extractDataIjazah(string $text): array
    {
        return [
            'nis'           => $this->parseRegex($text, '/NIS\s+:\s+(\d+)/i'),
            'npsn'          => $this->parseRegex($text, '/NPSN\s+:\s+(\d+)/i'),
            'nomor_ijazah'  => $this->parseRegex($text, '/No\.\s+Ijazah\s+:\s+([\w\d\/]+)/i'),
        ];
    }

    /**
     * Method: extractDataRapor()
     * Fungsi: Mencari pola teks spesifik dari rapor.
     */
    public function extractDataRapor(string $text): array
    {
        return [
            'semester'     => $this->parseRegex($text, '/Semester\s+:\s+(Ganjil|Genap)/i'),
            'kelas'        => $this->parseRegex($text, '/Kelas\s+:\s+([\w\d]+)/i'),
            'tahun_ajaran' => $this->parseRegex($text, '/Tahun\s+Ajaran\s+:\s+(\d{4}\/\d{4})/i'),
        ];
    }

    /**
     * Method: parseRegex()
     * Fungsi: Mencocokkan pola teks tertentu dan menangani error jika tidak ditemukan.
     */
    private function parseRegex(string $text, string $pattern): string
    {
        if (preg_match($pattern, $text, $matches)) {
            return trim($matches[1]);
        }
        return 'Data tidak ditemukan';
    }
}