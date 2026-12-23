<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Angkatan;
use App\Models\Jurusan;
use App\Models\Profile;
use App\Models\User;
use App\Services\DashboardStatsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AlumniController extends Controller
{
    public function index(): View
    {
        $baseQuery = Profile::query()
            ->select(
                'tb_profile.*',
                'tb_login.nama',
                'tb_login.email',
                'tb_login.status as account_status',
                'tb_jurusan.inisial',
                'tb_jurusan.nama_jurusan',
                'tb_angkatan.nomor_angkatan'
            )
            ->join('tb_login', 'tb_login.id_login', '=', 'tb_profile.id_login')
            ->leftJoin('tb_jurusan', 'tb_jurusan.id_jurusan', '=', 'tb_profile.id_jurusan')
            ->leftJoin('tb_angkatan', 'tb_angkatan.id_angkatan', '=', 'tb_profile.id_angkatan')
            ->where('tb_login.role', 'alumni')
            ->orderBy('tb_login.nama')
            ->get();

        $duplicateNisns = $baseQuery
            ->map(fn ($row) => Profile::normalizeNisn($row->nisn))
            ->filter(fn (string $nisn) => $nisn !== '' && $nisn !== '-')
            ->countBy()
            ->filter(fn (int $count) => $count > 1);

        return view('admin.kelola_alumni.index', [
            'alumni_pending' => $baseQuery->filter(fn ($row) => ! (bool) $row->account_status)->values(),
            'alumni_active' => $baseQuery->filter(fn ($row) => (bool) $row->account_status)->values(),
            'duplicate_nisns' => $duplicateNisns,
        ]);
    }

    public function approve(int $id_profile): RedirectResponse
    {
        $profile = Profile::findOrFail($id_profile);
        $nisn = Profile::normalizeNisn($profile->nisn);
        $activeOwner = $nisn !== '' ? Profile::findActiveOwnerByNisn($nisn, $profile->id_profile) : null;

        if ($activeOwner) {
            $ownerName = $activeOwner->login?->nama ?? 'alumni lain';

            return redirect()->route('admin.alumni.index')
                ->with('error', "Akun tidak dapat diaktifkan karena NISN {$nisn} sudah digunakan oleh akun aktif atas nama {$ownerName}. Silakan edit NISN atau hapus akun duplikat ini.");
        }

        User::where('id_login', $profile->id_login)->update(['status' => true]);
        DashboardStatsService::clearCache();

        return redirect()->route('admin.alumni.index')->with('success', 'Akun alumni berhasil disetujui dan diaktifkan!');
    }

    public function deactivate(int $id_profile): RedirectResponse
    {
        $profile = Profile::findOrFail($id_profile);
        User::where('id_login', $profile->id_login)->update(['status' => false]);
        DashboardStatsService::clearCache();

        return redirect()->route('admin.alumni.index')->with('success', 'Akun alumni berhasil dinonaktifkan.');
    }

    public function resetPassword(int $id_profile): RedirectResponse
    {
        $profile = Profile::with('login')->findOrFail($id_profile);
        $tempPassword = Str::random(8);

        User::where('id_login', $profile->id_login)->update([
            'password' => Hash::make($tempPassword),
        ]);

        $nama = $profile->login?->nama ?? 'Alumni';

        return redirect()->route('admin.alumni.index')
            ->with('success', "Password {$nama} berhasil direset menjadi: {$tempPassword}");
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
        $request->merge([
            'nisn' => Profile::normalizeNisn($request->input('nisn')),
        ]);

        $validated = $request->validate([
            'id_jurusan' => ['required', 'integer', 'exists:tb_jurusan,id_jurusan'],
            'id_angkatan' => ['required', 'integer', 'exists:tb_angkatan,id_angkatan'],
            'nisn' => Profile::nisnRules($profile->id_profile),
            'no_hp' => ['nullable', 'string', 'max:20'],
        ], Profile::nisnMessages());

        $profile->update($validated);
        DashboardStatsService::clearCache();

        return redirect()->route('admin.alumni.index')->with('success', 'Data alumni berhasil diperbarui');
    }

    public function destroy(int $id_profile): RedirectResponse
    {
        Profile::findOrFail($id_profile)->delete();
        DashboardStatsService::clearCache();

        return redirect()->route('admin.alumni.index')->with('success', 'Data alumni berhasil dihapus!');
    }
}
