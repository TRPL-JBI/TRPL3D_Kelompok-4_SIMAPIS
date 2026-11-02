<?php

namespace App\Http\Controllers;

use App\Models\TahunAjaran;
use App\Models\WaliKelas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TahunAjaranController extends Controller
{
    public function index()
    {
        $tahunAjarans = TahunAjaran::orderBy('tahun_awal', 'desc')
            ->orderByRaw("CASE WHEN semester = 'Ganjil' THEN 0 ELSE 1 END")
            ->get();
        return view('tahun_ajaran.index', compact('tahunAjarans'));
    }

    public function create()
    {
        return view('tahun_ajaran.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tahun_awal' => [
                'required', 'string', 'size:4',
                Rule::unique('tahun_ajarans', 'tahun_awal')->where('semester', $request->semester),
            ],
            'tahun_akhir' => 'required|string|size:4',
            'semester' => 'required|in:Ganjil,Genap',
        ]);

        // Nonaktifkan semua jika ini aktif
        $isActive = $request->has('is_active');
        if ($isActive) {
            TahunAjaran::where('is_active', true)->update(['is_active' => false]);
        }

        TahunAjaran::create([
            'tahun_awal' => $request->tahun_awal,
            'tahun_akhir' => $request->tahun_akhir,
            'semester' => $request->semester,
            'is_active' => $isActive,
        ]);

        return redirect()->route('tahun-ajaran.index')->with('status', 'Tahun ajaran berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $ta = TahunAjaran::findOrFail($id);
        return view('tahun_ajaran.edit', compact('ta'));
    }

    public function update($id, Request $request)
    {
        $ta = TahunAjaran::findOrFail($id);

        $request->validate([
            'tahun_awal' => [
                'required', 'string', 'size:4',
                Rule::unique('tahun_ajarans', 'tahun_awal')->ignore($id)->where('semester', $request->semester),
            ],
            'tahun_akhir' => 'required|string|size:4',
            'semester' => 'required|in:Ganjil,Genap',
        ]);

        $isActive = $request->has('is_active');
        if ($isActive) {
            TahunAjaran::where('is_active', true)->where('id', '!=', $id)->update(['is_active' => false]);
        }

        $ta->update([
            'tahun_awal' => $request->tahun_awal,
            'tahun_akhir' => $request->tahun_akhir,
            'semester' => $request->semester,
            'is_active' => $isActive,
        ]);

        return redirect()->route('tahun-ajaran.index')->with('status', 'Tahun ajaran berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $ta = TahunAjaran::findOrFail($id);
        $ta->delete();
        return redirect()->route('tahun-ajaran.index')->with('status', 'Tahun ajaran berhasil dihapus.');
    }

    public function waliKelas($id)
    {
        $ta = TahunAjaran::findOrFail($id);
        $kelasList = ['I (Satu)', 'II (Dua)', 'III (Tiga)', 'IV (Empat)', 'V (Lima)', 'VI (Enam)'];
        $gurus = User::whereHas('roles', fn ($q) => $q->where('kode', 'guru'))->orderBy('nama')->get();
        $waliPerKelas = [];
        foreach ($kelasList as $k) {
            $wk = WaliKelas::where('tahun_ajaran_id', $ta->id)->where('kelas', $k)->first();
            $waliPerKelas[$k] = $wk ? $wk->guru : null;
        }
        return view('tahun_ajaran.wali_kelas', compact('ta', 'kelasList', 'gurus', 'waliPerKelas'));
    }

    public function updateWaliKelas($id, Request $request)
    {
        $ta = TahunAjaran::findOrFail($id);
        $kelasList = ['I (Satu)', 'II (Dua)', 'III (Tiga)', 'IV (Empat)', 'V (Lima)', 'VI (Enam)'];

        foreach ($kelasList as $kelas) {
            $fieldName = 'guru_' . Str::slug($kelas, '_');
        
            // Ambil guru_id dari form slug (guru_i_satu) ATAU dari input array wali[kelas]
            $guruId = $request->input($fieldName) ?? $request->input("wali.{$kelas}");

            // Hapus assignment lama untuk kelas ini di tahun ajaran ini
            WaliKelas::where('tahun_ajaran_id', $ta->id)->where('kelas', $kelas)->delete();

            // Buat assignment baru jika guruId diisi
            if ($guruId) {
                WaliKelas::create([
                    'tahun_ajaran_id' => $ta->id,
                    'kelas'           => $kelas,
                    'guru_id'         => $guruId,
                ]);
            }
        }

        return redirect()->route('tahun-ajaran.index')
            ->with('status', 'Wali kelas berhasil diperbarui.');
    }
}