<?php

namespace App\Http\Controllers\Alumni;

use App\Http\Controllers\Controller;
use App\Models\Kuesioner;
use App\Models\KuesionerBekerja;
use App\Models\KuesionerKuliah;
use App\Models\Profile;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $profile = Profile::with(['jurusan', 'angkatan'])
            ->where('id_login', $user->id_login)
            ->first();

        $kuesioners = collect();
        if ($profile) {
            $kuesioners = Kuesioner::with(['bekerja.perusahaan', 'kuliah', 'wirausaha', 'magang.tempatMagang', 'belum'])
                ->where('id_profile', $profile->id_profile)
                ->orderByDesc('created_at')
                ->get();
        }

        $activeKuesioner = $kuesioners->firstWhere('status_display', 'Aktif') ?? $kuesioners->first();
        $hasKuesioner = $kuesioners->isNotEmpty();

        $needsPeriodicUpdate = false;
        if ($activeKuesioner && $activeKuesioner->created_at) {
            try {
                $needsPeriodicUpdate = Carbon::parse($activeKuesioner->created_at)->lt(now()->subMonths(6));
            } catch (\Throwable) {
                $needsPeriodicUpdate = false;
            }
        }

        return view('alumni.dashboard', [
            'profile' => $profile,
            'kuesioners' => $kuesioners,
            'activeKuesioner' => $activeKuesioner,
            'hasKuesioner' => $hasKuesioner,
            'totalPartisipan' => Kuesioner::distinct('id_profile')->count('id_profile'),
            'needsPeriodicUpdate' => $needsPeriodicUpdate,
            'profileCompletion' => $this->calculateProfileCompletion($profile),
            'cohortStats' => $this->getCohortStats($profile),
            'topPerusahaan' => $this->getTopPerusahaan(),
            'topKampus' => $this->getTopKampus(),
        ]);
    }

    private function calculateProfileCompletion(?Profile $profile): int
    {
        if (! $profile) {
            return 0;
        }

        $fields = [
            ! empty($profile->gender),
            ! empty($profile->id_jurusan),
            ! empty($profile->id_angkatan),
            ! empty($profile->nisn) && $profile->nisn !== '-',
            ! empty($profile->no_hp) && $profile->no_hp !== '-',
        ];

        $filled = count(array_filter($fields));

        return (int) round(($filled / count($fields)) * 100);
    }

    private function getCohortStats(?Profile $profile): array
    {
        $angkatanCounts = collect();
        if ($profile?->id_angkatan) {
            $angkatanCounts = Kuesioner::query()
                ->select('tb_kuesioner.status', DB::raw('COUNT(*) as total'))
                ->join('tb_profile', 'tb_profile.id_profile', '=', 'tb_kuesioner.id_profile')
                ->where('tb_profile.id_angkatan', $profile->id_angkatan)
                ->groupBy('tb_kuesioner.status')
                ->pluck('total', 'status');
        }

        $avgKesesuaian = null;
        if ($profile?->id_jurusan) {
            $avg = Kuesioner::query()
                ->join('tb_profile', 'tb_profile.id_profile', '=', 'tb_kuesioner.id_profile')
                ->where('tb_profile.id_jurusan', $profile->id_jurusan)
                ->avg('tb_kuesioner.kesesuaian_jurusan');
            $avgKesesuaian = $avg !== null ? round((float) $avg, 1) : null;
        }

        return [
            'angkatan_total' => (int) $angkatanCounts->sum(),
            'bekerja' => (int) ($angkatanCounts['bekerja'] ?? 0),
            'kuliah' => (int) ($angkatanCounts['kuliah'] ?? 0),
            'wirausaha' => (int) ($angkatanCounts['wirausaha'] ?? 0),
            'magang' => (int) ($angkatanCounts['magang'] ?? 0),
            'belum' => (int) ($angkatanCounts['belum'] ?? 0),
            'avg_kesesuaian' => $avgKesesuaian,
        ];
    }

    private function getTopPerusahaan()
    {
        return KuesionerBekerja::query()
            ->select('tb_perusahaan.nama_perusahaan', DB::raw('COUNT(*) as total'))
            ->join('tb_perusahaan', 'tb_perusahaan.id_perusahaan', '=', 'tb_kuesioner_bekerja.id_perusahaan')
            ->groupBy('tb_perusahaan.id_perusahaan', 'tb_perusahaan.nama_perusahaan')
            ->orderByDesc('total')
            ->limit(5)
            ->get();
    }

    private function getTopKampus()
    {
        return KuesionerKuliah::query()
            ->select('kampus', DB::raw('COUNT(*) as total'))
            ->whereNotNull('kampus')
            ->where('kampus', '!=', '')
            ->groupBy('kampus')
            ->orderByDesc('total')
            ->limit(5)
            ->get();
    }
}
