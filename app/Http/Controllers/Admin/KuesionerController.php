<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kuesioner;
use App\Models\Profile;
use App\Services\DashboardStatsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KuesionerController extends Controller
{
    public function index(): View
    {
        $alumni = Profile::query()
            ->select(
                'tb_profile.*',
                'tb_login.nama',
                'tb_login.status as account_status',
                'tb_jurusan.inisial',
                'tb_jurusan.nama_jurusan',
                'tb_angkatan.nomor_angkatan',
                \Illuminate\Support\Facades\DB::raw('(SELECT k.status FROM tb_kuesioner k WHERE k.id_profile = tb_profile.id_profile ORDER BY k.id_kuesioner DESC LIMIT 1) as aktivitas')
            )
            ->join('tb_login', 'tb_login.id_login', '=', 'tb_profile.id_login')
            ->leftJoin('tb_jurusan', 'tb_jurusan.id_jurusan', '=', 'tb_profile.id_jurusan')
            ->leftJoin('tb_angkatan', 'tb_angkatan.id_angkatan', '=', 'tb_profile.id_angkatan')
            ->where('tb_login.role', 'alumni')
            ->orderBy('tb_login.nama')
            ->get();

        $activeByProfile = Kuesioner::getEffectiveActiveRows()
            ->groupBy('id_profile')
            ->map(fn ($rows) => $rows->pluck('status')->unique()->values()->all());

        $alumni->each(function ($row) use ($activeByProfile): void {
            $row->active_statuses = $activeByProfile->get($row->id_profile, []);
        });

        return view('admin.kuesioner.index', ['alumni' => $alumni]);
    }

    public function detail(int $id_profile): View
    {
        $profile = Profile::with(['login', 'jurusan', 'angkatan'])->findOrFail($id_profile);
        $kuesionerList = Kuesioner::with(['bekerja.perusahaan', 'kuliah', 'wirausaha', 'magang.tempatMagang', 'belum'])
            ->where('id_profile', $id_profile)
            ->orderByDesc('created_at')
            ->get();

        return view('admin.kuesioner.detail', [
            'profile' => $profile,
            'kuesioner_list' => $kuesionerList,
        ]);
    }

    public function edit(int $id_kuesioner): View
    {
        $kuesioner = Kuesioner::findOrFail($id_kuesioner);

        return view('admin.kuesioner.edit', ['kuesioner' => $kuesioner]);
    }

    public function update(Request $request, int $id_kuesioner): RedirectResponse
    {
        $kuesioner = Kuesioner::findOrFail($id_kuesioner);
        $validated = $request->validate([
            'status' => ['required', 'in:bekerja,kuliah,wirausaha,magang,bekerja_kuliah,belum'],
            'status_display' => ['required', 'in:Aktif,Nonaktif'],
            'tantangan_lulus' => ['nullable', 'string'],
            'feedback' => ['nullable', 'string'],
            'kesesuaian_jurusan' => ['nullable', 'integer', 'min:1', 'max:5'],
        ]);

        $kuesioner->update($validated);
        DashboardStatsService::clearCache();

        return redirect()->route('admin.kuesioner.detail', $kuesioner->id_profile)
            ->with('success', 'Data kuesioner berhasil diperbarui');
    }

    public function destroy(int $id_kuesioner, int $id_profile): RedirectResponse
    {
        Kuesioner::findOrFail($id_kuesioner)->delete();
        DashboardStatsService::clearCache();

        return redirect()->route('admin.kuesioner.detail', $id_profile)
            ->with('success', 'Data kuesioner berhasil dihapus');
    }
}
