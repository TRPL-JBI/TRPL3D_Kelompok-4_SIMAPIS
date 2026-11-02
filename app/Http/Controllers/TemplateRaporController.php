<?php

namespace App\Http\Controllers;

use App\Models\TemplateRapor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;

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

    public function store(Request $request): RedirectResponse
    {
        // Ambil data yang divalidasi dari request
        $validated = $this->validateData($request);

        // Jika field 'kelas' tidak dikirim dari form, set otomatis dari request/default
        if (!$request->has('kelas') || empty($validated['kelas'])) {
            $validated['kelas'] = $request->input('kelas', 'I (Satu)');
        }

        // Upload file logo jika ada
        $validated['logo_path'] = $this->storeLogo($request, 'logo');
        $validated['logo_tut_wuri_path'] = $this->storeLogo($request, 'logo_tut_wuri');

        // Set status aktif otomatis
        $validated['is_aktif'] = ! TemplateRapor::where('is_aktif', true)->exists();

        // Simpan ke database
        TemplateRapor::create($validated);

        return redirect()->route('template-rapor.index')
            ->with('status', 'Template rapor berhasil ditambahkan.');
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

    public function update(Request $request, $id): RedirectResponse
    {
        $template = TemplateRapor::findOrFail($id);

        $validated = $this->validateData($request, $template->id);

        if ($request->hasFile('logo')) {
            if ($template->logo_path) {
                Storage::disk('public')->delete($template->logo_path);
            }
            $validated['logo_path'] = $this->storeLogo($request, 'logo');
        }

        if ($request->hasFile('logo_tut_wuri')) {
            if ($template->logo_tut_wuri_path) {
                Storage::disk('public')->delete($template->logo_tut_wuri_path);
            }
            $validated['logo_tut_wuri_path'] = $this->storeLogo($request, 'logo_tut_wuri');
        }

        $template->update($validated);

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

    private function validateData(Request $request, $ignoreId = null): array
    {
        return $request->validate([
            'nama_sekolah'        => ['required', 'string', 'max:255'],
            'instansi_pemerintah' => ['required', 'string', 'max:255'],
            'dinas_pendidikan'    => ['required', 'string', 'max:255'],
            'alamat_sekolah'      => ['required', 'string', 'max:500'],
            'kepala_sekolah'      => ['required', 'string', 'max:255'],
            'nip_kepala_sekolah'  => ['required', 'string', 'max:255'],
            'logo'                => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
            'logo_tut_wuri'       => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
        ]);
    }

    private function storeLogo(Request $request, string $fieldName): ?string
    {
        if ($request->hasFile($fieldName)) {
            return $request->file($fieldName)->store('template_logos', 'public');
        }
        return null;
    }
}
