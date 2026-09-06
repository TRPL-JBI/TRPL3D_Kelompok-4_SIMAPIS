<?php

namespace App\Http\Controllers;

use App\Models\Ekstrakurikuler;
use Illuminate\Http\Request;

class EkstrakurikulerController extends Controller
{
    public function index()
    {
        $ekstras = Ekstrakurikuler::orderBy('nama_ekstra')->get();
        return view('ekstrakurikuler.index', compact('ekstras'));
    }

    public function create()
    {
        return view('ekstrakurikuler.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);

        Ekstrakurikuler::create($data);

        return redirect()->route('ekstrakurikuler.index')
            ->with('status', 'Ekstrakurikuler berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $ekstra = Ekstrakurikuler::findOrFail($id);
        return view('ekstrakurikuler.edit', compact('ekstra'));
    }

    public function update($id, Request $request)
    {
        $ekstra = Ekstrakurikuler::findOrFail($id);

        $data = $this->validateData($request, $id);

        $ekstra->update($data);

        return redirect()->route('ekstrakurikuler.index')
            ->with('status', 'Ekstrakurikuler berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $ekstra = Ekstrakurikuler::findOrFail($id);
        $ekstra->delete();

        return redirect()->route('ekstrakurikuler.index')
            ->with('status', 'Ekstrakurikuler berhasil dihapus.');
    }

    private function validateData(Request $request, $ignoreId = null)
    {
        return $request->validate([
            'nama_ekstra' => 'required|string|max:255|unique:ekstrakurikulers,nama_ekstra,' . ($ignoreId ?? 'NULL'),
            'keterangan' => 'nullable|string|max:255',
        ]);
    }
}