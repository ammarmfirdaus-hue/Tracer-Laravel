<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Angkatan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AngkatanController extends Controller
{
    public function index(): View
    {
        return view('admin.angkatan.index', [
            'angkatan' => Angkatan::orderBy('nomor_angkatan')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.angkatan.form', ['angkatan' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nomor_angkatan' => ['required', 'integer', 'min:1'],
            'tahun_masuk' => ['required', 'integer', 'min:1990', 'max:2099'],
            'tahun_lulus' => ['required', 'integer', 'min:1990', 'max:2099'],
        ]);

        Angkatan::create($validated);

        return redirect()->route('admin.angkatan.index')->with('success', 'Data angkatan berhasil ditambahkan');
    }

    public function edit(int $id): View
    {
        $angkatan = Angkatan::findOrFail($id);

        return view('admin.angkatan.form', ['angkatan' => $angkatan]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $angkatan = Angkatan::findOrFail($id);
        $validated = $request->validate([
            'nomor_angkatan' => ['required', 'integer', 'min:1'],
            'tahun_masuk' => ['required', 'integer', 'min:1990', 'max:2099'],
            'tahun_lulus' => ['required', 'integer', 'min:1990', 'max:2099'],
        ]);

        $angkatan->update($validated);

        return redirect()->route('admin.angkatan.index')->with('success', 'Data angkatan berhasil diperbarui');
    }

    public function destroy(int $id): RedirectResponse
    {
        Angkatan::findOrFail($id)->delete();

        return redirect()->route('admin.angkatan.index')->with('success', 'Data angkatan berhasil dihapus');
    }
}
