<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Angkatan;
use App\Models\Jurusan;
use App\Models\Profile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AlumniController extends Controller
{
    public function index(): View
    {
        $alumni = Profile::query()
            ->select('tb_profile.*', 'tb_login.nama', 'tb_login.email', 'tb_jurusan.nama_jurusan', 'tb_angkatan.nomor_angkatan')
            ->join('tb_login', 'tb_login.id_login', '=', 'tb_profile.id_login')
            ->leftJoin('tb_jurusan', 'tb_jurusan.id_jurusan', '=', 'tb_profile.id_jurusan')
            ->leftJoin('tb_angkatan', 'tb_angkatan.id_angkatan', '=', 'tb_profile.id_angkatan')
            ->where('tb_login.role', 'alumni')
            ->orderBy('tb_login.nama')
            ->get();

        return view('admin.kelola_alumni.index', ['alumni' => $alumni]);
    }

    public function edit(int $id_profile): View
    {
        $profile = Profile::with(['login', 'jurusan', 'angkatan'])->findOrFail($id_profile);

        return view('admin.kelola_alumni.edit', [
            'profile' => $profile,
            'jurusan' => Jurusan::orderBy('nama_jurusan')->get(),
            'angkatan' => Angkatan::orderBy('nomor_angkatan')->get(),
        ]);
    }

    public function update(Request $request, int $id_profile): RedirectResponse
    {
        $profile = Profile::findOrFail($id_profile);
        $validated = $request->validate([
            'id_jurusan' => ['required', 'integer', 'exists:tb_jurusan,id_jurusan'],
            'id_angkatan' => ['required', 'integer', 'exists:tb_angkatan,id_angkatan'],
            'no_hp' => ['nullable', 'string', 'max:20'],
        ]);

        $profile->update($validated);

        return redirect()->route('admin.alumni.index')->with('success', 'Data alumni berhasil diperbarui');
    }

    public function destroy(int $id_profile): RedirectResponse
    {
        Profile::findOrFail($id_profile)->delete();

        return redirect()->route('admin.alumni.index')->with('success', 'Data alumni berhasil dihapus!');
    }
}
