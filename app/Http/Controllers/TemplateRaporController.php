<?php

namespace App\Http\Controllers;

use App\Models\TemplateRapor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TemplateRaporController extends Controller
{
    public function index()
    {
        $templates = TemplateRapor::orderByDesc('is_aktif')->orderBy('id')->get();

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

        // Template pertama otomatis aktif supaya rapor tetap punya format.
        $data['is_aktif'] = ! TemplateRapor::aktif()->exists();

        TemplateRapor::create($data);

        return redirect()->route('template-rapor.index')
            ->with('status', $data['is_aktif']
                ? 'Template rapor berhasil ditambahkan dan langsung dijadikan aktif.'
                : 'Template rapor berhasil ditambahkan sebagai template cadangan.');
    }

    /**
     * Jadikan satu template sebagai template aktif. Template lain otomatis
     * dinonaktifkan supaya hanya satu template yang dipakai saat cetak.
     */
    public function aktifkan($id)
    {
        $template = TemplateRapor::findOrFail($id);

        // Pakai whereKey()->update() supaya UPDATE selalu terkirim, walau atribut
        // is_aktif di memori objek sudah true dan tidak ditandai dirty.
        TemplateRapor::aktif()->update(['is_aktif' => false]);
        TemplateRapor::whereKey($template->id)->update(['is_aktif' => true]);

        return redirect()->route('template-rapor.index')
            ->with('status', 'Template "'.$template->nama_sekolah.'" sekarang dipakai untuk semua kelas.');
    }

    public function edit($id)
    {
        $template = TemplateRapor::findOrFail($id);

        return view('template_rapor.edit', compact('template'));
    }

    public function update($id, Request $request)
    {
        $template = TemplateRapor::findOrFail($id);

        $data = $this->validateData($request);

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

        // Kalau template yang dihapus sedang aktif, alihkan ke template lain
        // supaya rapor tetap punya format.
        if (! TemplateRapor::aktif()->exists() && TemplateRapor::exists()) {
            TemplateRapor::whereKey(TemplateRapor::orderBy('id')->first()->id)
                ->update(['is_aktif' => true]);
        }

        return redirect()->route('template-rapor.index')
            ->with('status', 'Template rapor berhasil dihapus.');
    }

    private function validateData(Request $request)
    {
        $rules = [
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
