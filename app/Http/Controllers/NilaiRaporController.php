<?php

namespace App\Http\Controllers;

use App\Models\CatatanWaliKelas;
use App\Models\Ekstrakurikuler;
use App\Models\Ketidakhadiran;
use App\Models\MataPelajaran;
use App\Models\NilaiEkstrakurikuler;
use App\Models\NilaiPengetahuanRapor;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Models\WaliKelas;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;

/**
 * Menu "Nilai Rapor": wizard bertahap 1 halaman untuk mengisi
 * (1) Nilai Pengetahuan, (2) Ekstrakurikuler, (3) Ketidakhadiran,
 * (4) Catatan Wali Kelas. Hanya dapat diakses wali kelas (FR-15).
 */
class NilaiRaporController extends Controller
{
    private const PREDIKAT_LIST = ['Baik', 'Cukup', 'Kurang'];

    private const TOTAL_STEPS = 4;

    public function index(Request $request)
    {
        $kelasDiampu = $this->kelasDiampu();
        $tahunAjarans = TahunAjaran::orderBy('tahun_awal', 'desc')
            ->orderByRaw("CASE WHEN semester = 'Ganjil' THEN 0 ELSE 1 END")
            ->get();

        $kelas = $request->query('kelas');
        $tahunAjaranId = $request->query('tahun_ajaran_id');
        $mapelId = $request->query('mapel_id');
        $step = (int) $request->query('step', 1);
        if ($step < 1 || $step > self::TOTAL_STEPS) {
            $step = 1;
        }

        $siswa = collect();
        $mapels = collect();
        $selectedMapel = null;
        $nilaiMap = collect();
        $ekstras = collect();
        $nilaiBySiswa = collect();
        $ketidakhadiranMap = collect();
        $catatanMap = collect();
        $progress = [1 => false, 2 => false, 3 => false, 4 => false];

        if ($kelas && $tahunAjaranId) {
            abort_unless($kelasDiampu->contains($kelas), 403, 'Kelas bukan bagian dari kelas yang Anda ampu.');

            $siswa = User::whereHas('roles', fn ($q) => $q->where('kode', 'siswa'))
                ->where('kelas', $kelas)
                ->orderBy('nama')
                ->get();

            $mapels = MataPelajaran::where('kelas', $kelas)
                ->where('is_aktif', true)
                ->orderBy('nama_mapel')
                ->get();

            if ($mapels->isNotEmpty()) {
                $selectedMapel = $mapels->firstWhere('id', $mapelId) ?: $mapels->first();
                $nilaiMap = NilaiPengetahuanRapor::where('tahun_ajaran_id', $tahunAjaranId)
                    ->where('mapel_id', $selectedMapel->id)
                    ->whereIn('user_id', $siswa->pluck('id'))
                    ->get()
                    ->keyBy('user_id');
            }

            $ekstras = Ekstrakurikuler::orderBy('nama_ekstra')->get();

            $nilaiBySiswa = NilaiEkstrakurikuler::where('tahun_ajaran_id', $tahunAjaranId)
                ->whereIn('user_id', $siswa->pluck('id'))
                ->with('ekstrakurikuler')
                ->get()
                ->groupBy('user_id');

            $ketidakhadiranMap = Ketidakhadiran::where('tahun_ajaran_id', $tahunAjaranId)
                ->whereIn('user_id', $siswa->pluck('id'))
                ->get()
                ->keyBy('user_id');

            $catatanMap = CatatanWaliKelas::where('tahun_ajaran_id', $tahunAjaranId)
                ->whereIn('user_id', $siswa->pluck('id'))
                ->get()
                ->keyBy('user_id');

            $siswaIds = $siswa->pluck('id');
            $totalSiswa = $siswaIds->count();
            $totalMapelAktif = $mapels->count();

            // Step 1 dianggap selesai jika SEMUA siswa sudah punya nilai
            // untuk SEMUA mapel aktif di kelas ini (bukan cuma 1 siswa/1 mapel).
            $totalNilaiTerisi = $totalMapelAktif > 0
                ? NilaiPengetahuanRapor::where('tahun_ajaran_id', $tahunAjaranId)
                    ->whereIn('user_id', $siswaIds)
                    ->whereIn('mapel_id', $mapels->pluck('id'))
                    ->count()
                : 0;
 
            $progress[1] = $totalSiswa > 0
                && $totalMapelAktif > 0
                && $totalNilaiTerisi >= ($totalSiswa * $totalMapelAktif);
 
            // Step 2-4 dianggap selesai jika SEMUA siswa di kelas ini
            // sudah punya minimal 1 baris data masing-masing.
            $progress[2] = $totalSiswa > 0 && $nilaiBySiswa->count() >= $totalSiswa;
            $progress[3] = $totalSiswa > 0 && $ketidakhadiranMap->count() >= $totalSiswa;
            $progress[4] = $totalSiswa > 0 && $catatanMap->count() >= $totalSiswa;
        }

        return view('nilai_rapor.index', compact(
            'kelasDiampu',
            'tahunAjarans',
            'kelas',
            'tahunAjaranId',
            'mapelId',
            'step',
            'siswa',
            'mapels',
            'selectedMapel',
            'nilaiMap',
            'ekstras',
            'nilaiBySiswa',
            'ketidakhadiranMap',
            'catatanMap',
            'progress',
        ));
    }

    public function storeNilai(Request $request)
    {
        $request->validate([
            'tahun_ajaran_id' => 'required|exists:tahun_ajarans,id',
            'mapel_id' => 'required|exists:mata_pelajarans,id',
            'nilai' => 'required|array',
            'nilai.*' => 'nullable|numeric|min:0|max:100',
        ]);

        $tahunAjaranId = $request->tahun_ajaran_id;
        $mapel = MataPelajaran::findOrFail($request->mapel_id);
        $this->authorizeKelas($mapel->kelas);

        foreach ($request->input('nilai', []) as $userId => $nilai) {
            if ($nilai === null || $nilai === '') {
                continue;
            }

            NilaiPengetahuanRapor::updateOrCreate(
                [
                    'user_id' => $userId,
                    'tahun_ajaran_id' => $tahunAjaranId,
                    'mapel_id' => $mapel->id,
                ],
                [
                    'nilai' => $nilai,
                    'deskripsi' => $this->generateDeskripsi($nilai),
                ]
            );
        }

        return $this->wizardRedirect($mapel->kelas, $tahunAjaranId, 1, 'Nilai pengetahuan berhasil disimpan.');
    }

    public function storeEkstra(Request $request)
    {
        $request->validate([
            'tahun_ajaran_id' => 'required|exists:tahun_ajarans,id',
            'user_id' => 'required|exists:users,id',
            'ekstrakurikuler_id' => 'required|exists:ekstrakurikulers,id',
            'predikat' => ['required', Rule::in(self::PREDIKAT_LIST)],
            'keterangan' => 'nullable|string|max:255',
            'kelas' => ['required', 'in:I (Satu),II (Dua),III (Tiga),IV (Empat),V (Lima),VI (Enam)'],
        ]);

        $siswa = User::findOrFail($request->user_id);
        $this->authorizeKelas($siswa->kelas);

        $exists = NilaiEkstrakurikuler::where('user_id', $request->user_id)
            ->where('tahun_ajaran_id', $request->tahun_ajaran_id)
            ->where('ekstrakurikuler_id', $request->ekstrakurikuler_id)
            ->exists();

        if ($exists) {
            return back()->withErrors(['ekstrakurikuler_id' => 'Siswa tersebut sudah memiliki ekstrakurikuler ini di tahun ajaran yang sama.']);
        }

        NilaiEkstrakurikuler::create([
            'user_id' => $request->user_id,
            'tahun_ajaran_id' => $request->tahun_ajaran_id,
            'ekstrakurikuler_id' => $request->ekstrakurikuler_id,
            'predikat' => $request->predikat,
            'keterangan' => $request->keterangan ?? $this->deskripsiOtomatis($request->predikat),
        ]);

        return $this->wizardRedirect($request->kelas, $request->tahun_ajaran_id, 2, 'Nilai ekstrakurikuler berhasil disimpan.');
    }

    public function destroyEkstra($id)
    {
        $nilai = NilaiEkstrakurikuler::findOrFail($id);
        $this->authorizeKelas($nilai->user->kelas);

        $kelas = $nilai->user->kelas;
        $tahunAjaranId = $nilai->tahun_ajaran_id;

        $nilai->delete();

        return $this->wizardRedirect($kelas, $tahunAjaranId, 2, 'Nilai ekstrakurikuler berhasil dihapus.');
    }

    public function storeKetidakhadiran(Request $request)
    {
        $request->validate([
            'tahun_ajaran_id' => 'required|exists:tahun_ajarans,id',
            'kelas' => ['required', 'in:I (Satu),II (Dua),III (Tiga),IV (Empat),V (Lima),VI (Enam)'],
            'ketidakhadiran' => 'required|array',
            'ketidakhadiran.*.sakit' => 'nullable|integer|min:0|max:366',
            'ketidakhadiran.*.izin' => 'nullable|integer|min:0|max:366',
            'ketidakhadiran.*.tanpa_keterangan' => 'nullable|integer|min:0|max:366',
        ]);

        $tahunAjaranId = $request->tahun_ajaran_id;

        foreach ($request->input('ketidakhadiran', []) as $userId => $data) {
            $sakit = $data['sakit'] ?? null;
            $izin = $data['izin'] ?? null;
            $tanpaKeterangan = $data['tanpa_keterangan'] ?? null;

            $semuaKosong = ($sakit === null || $sakit === '')
                && ($izin === null || $izin === '')
                && ($tanpaKeterangan === null || $tanpaKeterangan === '');

            if ($semuaKosong) {
                continue;
            }

            $siswa = User::findOrFail($userId);
            $this->authorizeKelas($siswa->kelas);

            Ketidakhadiran::updateOrCreate(
                ['user_id' => $userId, 'tahun_ajaran_id' => $tahunAjaranId],
                [
                    'sakit' => $sakit !== null && $sakit !== '' ? $sakit : 0,
                    'izin' => $izin !== null && $izin !== ''? $izin : 0,
                    'tanpa_keterangan' => $tanpaKeterangan !== null && $tanpaKeterangan !== '' ? $tanpaKeterangan : 0,
                ]
            );
        }

        return $this->wizardRedirect($request->kelas, $tahunAjaranId, 3, 'Ketidakhadiran berhasil disimpan.');
    }

    public function storeCatatan(Request $request)
    {
        $request->validate([
            'tahun_ajaran_id' => 'required|exists:tahun_ajarans,id',
            'kelas' => ['required', 'in:I (Satu),II (Dua),III (Tiga),IV (Empat),V (Lima),VI (Enam)'],
            'catatan' => 'required|array',
            'catatan.*' => 'nullable|string|max:500',
        ]);

        $tahunAjaranId = $request->tahun_ajaran_id;

        foreach ($request->input('catatan', []) as $userId => $isiCatatan) {
            if ($isiCatatan === null || $isiCatatan === '') {
                continue;
            }

            $siswa = User::findOrFail($userId);
            $this->authorizeKelas($siswa->kelas);

            CatatanWaliKelas::updateOrCreate(
                ['user_id' => $userId, 'tahun_ajaran_id' => $tahunAjaranId],
                ['guru_id' => auth()->id(), 'catatan' => $isiCatatan]
            );
        }

        return $this->wizardRedirect($request->kelas, $tahunAjaranId, 4, 'Catatan wali kelas berhasil disimpan.');
    }

    private function wizardRedirect($kelas, $tahunAjaranId, $step, $status)
    {
        return redirect()->route('nilai-rapor.index', [
            'kelas' => $kelas,
            'tahun_ajaran_id' => $tahunAjaranId,
            'step' => $step,
        ])->with('status', $status);
    }

    private function kelasDiampu(): Collection
    {
        return WaliKelas::where('guru_id', auth()->id())->pluck('kelas')->unique();
    }

    private function authorizeKelas($kelas): void
    {
        abort_unless($this->kelasDiampu()->contains($kelas), 403, 'Kelas bukan bagian dari kelas yang Anda ampu.');
    }

    private function generateDeskripsi($nilai): string
    {
        $nilai = (float) $nilai;

        return match (true) {
            $nilai >= 90 => 'Sangat baik dalam menguasai materi pembelajaran.',
            $nilai >= 80 => 'Baik dalam menguasai materi pembelajaran.',
            $nilai >= 70 => 'Cukup baik dalam menguasai materi pembelajaran, perlu terus berlatih.',
            default => 'Perlu bimbingan untuk menguasai materi pembelajaran.',
        };
    }

    private function deskripsiOtomatis($predikat): string
    {
        return match ($predikat) {
            'Baik' => 'Siswa menunjukkan kemampuan baik dalam kegiatan ekstrakurikuler.',
            'Cukup' => 'Siswa menunjukkan kemampuan cukup dalam kegiatan ekstrakurikuler.',
            default => 'Siswa masih perlu bimbingan dalam kegiatan ekstrakurikuler.',
        };
    }
}