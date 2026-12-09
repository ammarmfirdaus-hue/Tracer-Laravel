<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jurusan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JurusanController extends Controller
{
    public function index(): View
    {
        return view('admin.jurusan.index', [
            'jurusan' => Jurusan::orderBy('nama_jurusan')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.jurusan.form', ['jurusan' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'inisial' => ['required', 'string', 'max:50'],
            'nama_jurusan' => ['required', 'string', 'max:255'],
        ]);

        Jurusan::create($validated);

        return redirect()->route('admin.jurusan.index')->with('success', 'Data jurusan berhasil ditambahkan');
    }

    public function edit(int $id): View
    {
        $jurusan = Jurusan::findOrFail($id);

        return view('admin.jurusan.form', ['jurusan' => $jurusan]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $jurusan = Jurusan::findOrFail($id);
        $validated = $request->validate([
            'inisial' => ['required', 'string', 'max:50'],
            'nama_jurusan' => ['required', 'string', 'max:255'],
        ]);

        $jurusan->update($validated);

        return redirect()->route('admin.jurusan.index')->with('success', 'Data jurusan berhasil diperbarui');
    }

    public function destroy(int $id): RedirectResponse
    {
        Jurusan::findOrFail($id)->delete();

        return redirect()->route('admin.jurusan.index')->with('success', 'Data jurusan berhasil dihapus');
    }
}
