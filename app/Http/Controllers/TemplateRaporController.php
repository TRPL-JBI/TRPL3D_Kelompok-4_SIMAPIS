<?php

namespace App\Http\Controllers;

use App\Models\TemplateRapor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TemplateRaporController extends Controller
{
    public function index()
    {
        $templates = TemplateRapor::orderByRaw("CASE kelas ".
                "WHEN 'I (Satu)' THEN 1 ".
                "WHEN 'II (Dua)' THEN 2 ".
                "WHEN 'III (Tiga)' THEN 3 ".
                "WHEN 'IV (Empat)' THEN 4 ".
                "WHEN 'V (Lima)' THEN 5 ".
                "WHEN 'VI (Enam)' THEN 6 ".
                "ELSE 7 END")
            ->get();

        return view('template_rapor.index', compact('templates'));
    }

    public function create()
    {
        return view('template_rapor.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);

        $data['logo_path'] = $this->storeLogo($request);
        $data['logo_tut_wuri_path'] = $this->storeLogo($request, 'logo_tut_wuri');

        TemplateRapor::create($data);

        return redirect()->route('template-rapor.index')
            ->with('status', 'Template rapor berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $template = TemplateRapor::findOrFail($id);

        return view('template_rapor.edit', compact('template'));
    }

    public function update($id, Request $request)
    {
        $template = TemplateRapor::findOrFail($id);

        $data = $this->validateData($request, $id);

        if ($request->hasFile('logo')) {
            if ($template->logo_path) {
                Storage::disk('public')->delete($template->logo_path);
            }
            $data['logo_path'] = $this->storeLogo($request);
        }

        if ($request->hasFile('logo_tut_wuri')) {
            if ($template->logo_tut_wuri_path) {
                Storage::disk('public')->delete($template->logo_tut_wuri_path);
            }
            $data['logo_tut_wuri_path'] = $this->storeLogo($request, 'logo_tut_wuri');
        }

        $template->update($data);

        return redirect()->route('template-rapor.index')
            ->with('status', 'Template rapor berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $template = TemplateRapor::findOrFail($id);

        if ($template->logo_path) {
            Storage::disk('public')->delete($template->logo_path);
        }

        if ($template->logo_tut_wuri_path) {
            Storage::disk('public')->delete($template->logo_tut_wuri_path);
        }

        $template->delete();

        return redirect()->route('template-rapor.index')
            ->with('status', 'Template rapor berhasil dihapus.');
    }

    private function validateData(Request $request, $ignoreId = null)
    {
        $rules = [
            'kelas' => ['required', 'in:I (Satu),II (Dua),III (Tiga),IV (Empat),V (Lima),VI (Enam)', 'unique:template_rapors,kelas,'.($ignoreId ?? 'NULL')],
            'nama_sekolah' => 'required|string|max:255',
            'instansi_pemerintah' => 'nullable|string|max:255',
            'dinas_pendidikan' => 'nullable|string|max:255',
            'alamat_sekolah' => 'nullable|string|max:500',
            'kepala_sekolah' => 'nullable|string|max:255',
            'nip_kepala_sekolah' => 'nullable|string|max:30',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'logo_tut_wuri' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ];

        return $request->validate($rules);
    }

    private function storeLogo(Request $request, string $input = 'logo')
    {
        if (! $request->hasFile($input)) {
            return null;
        }

        return $request->file($input)->store('template-rapors', 'public');
    }
}
