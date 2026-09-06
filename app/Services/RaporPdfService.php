<?php

namespace App\Services;

use App\Models\CatatanWaliKelas;
use App\Models\MataPelajaran;
use App\Models\NilaiEkstrakurikuler;
use App\Models\NilaiPengetahuanRapor;
use App\Models\TemplateRapor;
use App\Models\User;

class RaporPdfService
{
    private const KELAS_LIST = ['I (Satu)', 'II (Dua)', 'III (Tiga)', 'IV (Empat)', 'V (Lima)', 'VI (Enam)'];

    /**
     * Generate rapor PDF dari data nilai siswa.
     */
    public function generate(User $siswa, $tahunAjaran, string $semester): string
    {
        require_once base_path('vendor/setasign/fpdf/fpdf.php');

        $mapels = MataPelajaran::where('kelas', $siswa->kelas)->where('is_aktif', true)->orderBy('nama_mapel')->get();

        $nilaiPengetahuan = NilaiPengetahuanRapor::where('user_id', $siswa->id)
            ->where('tahun_ajaran_id', $tahunAjaran->id)
            ->get()
            ->keyBy('mapel_id');

        $ekstras = NilaiEkstrakurikuler::where('user_id', $siswa->id)
            ->where('tahun_ajaran_id', $tahunAjaran->id)
            ->with('ekstrakurikuler')
            ->get();

        $catatan = CatatanWaliKelas::where('user_id', $siswa->id)
            ->where('tahun_ajaran_id', $tahunAjaran->id)
            ->first();

        $template = TemplateRapor::where('kelas', $siswa->kelas)->first();

        $pdf = new \FPDF('P', 'mm', 'A4');
        $pdf->SetAutoPageBreak(false);
        $pdf->AddPage();

        $this->tulisKop($pdf, $template ?: null);

        $pdf->SetFont('Helvetica', 'B', 13);
        $pdf->Cell(0, 8, 'LAPORAN HASIL BELAJAR SISWA', 0, 1, 'C');
        $pdf->SetFont('Helvetica', '', 10);
        $pdf->Cell(0, 7, 'Semester ' . $semester . ' ' . $tahunAjaran->tahun_awal . '/' . $tahunAjaran->tahun_akhir, 0, 1, 'C');
        $pdf->Ln(4);

        $this->tulisIdentitas($pdf, $siswa, $semester);
        $pdf->Ln(3);

        // Nilai Pengetahuan
        $pdf->SetFont('Helvetica', 'B', 11);
        $pdf->Cell(0, 8, 'A.  NILAI PENGETAHUAN', 0, 1);
        $this->tulisTabelNilai($pdf, $mapels, $nilaiPengetahuan);

        $pdf->Ln(4);

        // Ekstrakurikuler
        $pdf->SetFont('Helvetica', 'B', 11);
        $pdf->Cell(0, 8, 'B.  EKSTRAKURIKULER', 0, 1);
        if ($ekstras->isEmpty()) {
            $pdf->SetFont('Helvetica', '', 10);
            $pdf->Cell(0, 7, '-', 0, 1);
        } else {
            $this->tulisTabelEkstra($pdf, $ekstras);
        }

        $pdf->Ln(4);

        // Catatan Wali Kelas
        $pdf->SetFont('Helvetica', 'B', 11);
        $pdf->Cell(0, 8, 'C.  CATATAN WALI KELAS', 0, 1);
        $pdf->SetFont('Helvetica', '', 10);
        $pdf->MultiCell(0, 6, $catatan && $catatan->catatan ? $catatan->catatan : '-', 0, 'L');
        $pdf->Ln(6);

        $this->tulisTandaTangan($pdf, $template ?: null);

        $filename = 'rapor_' . $siswa->nomor_identitas . '_' . time() . '.pdf';
        $destPath = storage_path('app/public/rapors-cetak/' . $filename);
        if (!is_dir(dirname($destPath))) {
            mkdir(dirname($destPath), 0775, true);
        }
        $pdf->Output('F', $destPath);

        return 'rapors-cetak/' . $filename;
    }

    private function tulisKop(\FPDF $pdf, ?TemplateRapor $template): void
    {
        $logoY = 12;
        if ($template && $template->logo_path) {
            $logoFull = storage_path('app/public/' . $template->logo_path);
            if (file_exists($logoFull)) {
                $pdf->Image($logoFull, 18, $logoY, 22, 22);
            }
        }

        $pdf->SetY(14);
        $pdf->SetX(45);
        $pdf->SetFont('Helvetica', 'B', 14);
        $pdf->Cell(0, 7, $template->nama_sekolah ?? 'SD Negeri 2 Bengkak', 0, 1);
        $pdf->SetX(45);
        $pdf->SetFont('Helvetica', '', 9);
        $pdf->MultiCell(0, 5, ($template->alamat ?? '') . ($template->npsn ? '  NPSN: ' . $template->npsn : ''), 0, 'L');
        $pdf->Ln(3);

        // Garis kop
        $pdf->SetDrawColor(0, 0, 0);
        $pdf->SetLineWidth(0.8);
        $pdf->Line(15, $pdf->GetY(), 195, $pdf->GetY());
        $pdf->SetLineWidth(0.3);
        $pdf->Line(15, $pdf->GetY() + 1, 195, $pdf->GetY() + 1);
        $pdf->Ln(4);
    }

    private function tulisIdentitas(\FPDF $pdf, User $siswa, string $semester): void
    {
        $pdf->SetFont('Helvetica', '', 10);
        $rows = [
            'Nama Siswa' => $siswa->nama,
            'NISN' => $siswa->nomor_identitas,
            'Tempat, Tanggal Lahir' => $siswa->tempat_lahir . ', ' . ($siswa->tanggal_lahir ? $siswa->tanggal_lahir->format('d-m-Y') : '-'),
            'Kelas' => $siswa->kelas,
            'Semester' => $semester,
        ];

        $pdf->SetFont('Helvetica', '', 10);
        foreach ($rows as $label => $value) {
            $pdf->Cell(48, 6, $label, 0, 0);
            $pdf->Cell(4, 6, ':', 0, 0);
            $pdf->Cell(0, 6, $value, 0, 1);
        }
    }

    private function tulisTabelNilai(\FPDF $pdf, $mapels, $nilaiPengetahuan): void
    {
        $pdf->SetFont('Helvetica', 'B', 9);
        $pdf->SetFillColor(240, 240, 240);
        $pdf->Cell(10, 8, 'No', 1, 0, 'C', true);
        $pdf->Cell(100, 8, 'Mata Pelajaran', 1, 0, 'L', true);
        $pdf->Cell(40, 8, 'Nilai UAS', 1, 0, 'C', true);
        $pdf->Cell(0, 8, 'Predikat', 1, 1, 'C', true);

        $pdf->SetFont('Helvetica', '', 9);
        foreach ($mapels as $i => $mapel) {
            $nilai = $nilaiPengetahuan->get($mapel->id);
            $nilaiAngka = $nilai ? number_format((float) $nilai->nilai, 2) : '-';
            $predikat = $nilai ? $this->predikat((float) $nilai->nilai) : '-';

            $pdf->Cell(10, 7, $i + 1, 1, 0, 'C');
            $pdf->Cell(100, 7, $mapel->nama_mapel, 1, 0, 'L');
            $pdf->Cell(40, 7, $nilaiAngka, 1, 0, 'C');
            $pdf->Cell(0, 7, $predikat, 1, 1, 'C');
        }

        // Rata-rata
        $values = collect($nilaiPengetahuan)->map(fn($n) => (float) $n->nilai);
        $rata = $values->isNotEmpty() ? number_format($values->avg(), 2) : '-';
        $pdf->SetFont('Helvetica', 'B', 9);
        $pdf->Cell(110, 7, 'Rata-rata', 1, 0, 'R');
        $pdf->Cell(40, 7, $rata, 1, 0, 'C');
        $pdf->Cell(0, 7, $this->predikat($values->avg() ?: 0), 1, 1, 'C');
    }

    private function tulisTabelEkstra(\FPDF $pdf, $ekstras): void
    {
        $pdf->SetFont('Helvetica', 'B', 9);
        $pdf->SetFillColor(240, 240, 240);
        $pdf->Cell(10, 8, 'No', 1, 0, 'C', true);
        $pdf->Cell(70, 8, 'Ekstrakurikuler', 1, 0, 'L', true);
        $pdf->Cell(30, 8, 'Predikat', 1, 0, 'C', true);
        $pdf->Cell(0, 8, 'Keterangan', 1, 1, 'L', true);

        $pdf->SetFont('Helvetica', '', 9);
        foreach ($ekstras as $i => $e) {
            $pdf->Cell(10, 7, $i + 1, 1, 0, 'C');
            $pdf->Cell(70, 7, $e->ekstrakurikuler->nama_ekstra ?? '-', 1, 0, 'L');
            $pdf->Cell(30, 7, $e->predikat, 1, 0, 'C');
            $pdf->Cell(0, 7, $e->keterangan ?? '', 1, 1, 'L');
        }
    }

    private function tulisTandaTangan(\FPDF $pdf, ?TemplateRapor $template): void
    {
        $y = min($pdf->GetY() + 20, 245);
        $pdf->SetY($y);
        $pdf->SetFont('Helvetica', '', 10);
        $pdf->Cell(0, 6, 'Mengetahui,', 0, 1, 'R');
        $pdf->Ln(2);
        $pdf->Cell(0, 6, ($template->kepala_sekolah ?? 'Kepala Sekolah'), 0, 1, 'R');
        $pdf->SetFont('Helvetica', 'B', 10);
        $pdf->Ln(14);
        $pdf->Cell(0, 6, $template->nip_kepala_sekolah ?? '-', 0, 1, 'R');
        $pdf->SetFont('Helvetica', '', 8);
        $pdf->SetTextColor(128, 128, 128);
        $pdf->Cell(0, 5, 'Dicetak oleh SIMAPIS pada ' . now()->format('d-m-Y H:i'), 0, 1, 'R');
    }

    private function predikat(float $nilai): string
    {
        return match (true) {
            $nilai >= 90 => 'Sangat Baik',
            $nilai >= 80 => 'Baik',
            $nilai >= 70 => 'Cukup',
            default => 'Perlu Bimbingan',
        };
    }
}