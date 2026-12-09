<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TempatMagang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TempatMagangController extends Controller
{
    public function index(): View
    {
        return view('admin.magang.index', [
            'tempat_magang' => TempatMagang::orderBy('nama_tempat')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.magang.form', ['tempat_magang' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_tempat' => ['required', 'string', 'max:150'],
            'lokasi' => ['required', 'string', 'max:200'],
        ]);

        TempatMagang::create($validated);

        return redirect()->route('admin.magang.index')->with('success', 'Data tempat magang berhasil ditambahkan');
    }

    public function edit(int $id): View
    {
        $tempat = TempatMagang::findOrFail($id);

        return view('admin.magang.form', ['tempat_magang' => $tempat]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $tempat = TempatMagang::findOrFail($id);
        $validated = $request->validate([
            'nama_tempat' => ['required', 'string', 'max:150'],
            'lokasi' => ['required', 'string', 'max:200'],
        ]);

        $tempat->update($validated);

        return redirect()->route('admin.magang.index')->with('success', 'Data tempat magang berhasil diperbarui');
    }

    public function destroy(int $id): RedirectResponse
    {
        TempatMagang::findOrFail($id)->delete();

        return redirect()->route('admin.magang.index')->with('success', 'Data tempat magang berhasil dihapus');
    }
}
