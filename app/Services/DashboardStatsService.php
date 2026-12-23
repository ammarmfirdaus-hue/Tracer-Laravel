<?php

namespace App\Services;

use App\Models\Angkatan;
use App\Models\Jurusan;
use App\Models\Kuesioner;
use App\Models\Profile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Menyediakan data ringkasan statistik tracer study untuk dashboard alumni dan admin.
 */
class DashboardStatsService
{
    private const CACHE_KEY = 'admin_dashboard_stats_v1';

    private const CACHE_TTL_SECONDS = 60;

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    public function getDashboardData(): array
    {
        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL_SECONDS, function (): array {
            return $this->computeDashboardData();
        });
    }

    private function computeDashboardData(): array
    {
        $effectiveRows = Kuesioner::getEffectiveActiveRows();
        $counts = $effectiveRows->countBy('status');

        $totalAlumniAktif = Profile::query()
            ->join('tb_login', 'tb_login.id_login', '=', 'tb_profile.id_login')
            ->where('tb_login.role', 'alumni')
            ->where('tb_login.status', true)
            ->count();

        $totalSudahMengisi = $effectiveRows->pluck('id_profile')->unique()->count();
        $totalBelumMengisi = max(0, $totalAlumniAktif - $totalSudahMengisi);
        $totalAktivitasGanda = $effectiveRows->groupBy('id_profile')->filter(fn ($group) => $group->count() > 1)->count();

        $jurusanSummary = Jurusan::query()
            ->select(
                'tb_jurusan.nama_jurusan',
                DB::raw("SUM(CASE WHEN tb_login.role = 'alumni' AND tb_login.status = 1 THEN 1 ELSE 0 END) as jumlah")
            )
            ->leftJoin('tb_profile', 'tb_profile.id_jurusan', '=', 'tb_jurusan.id_jurusan')
            ->leftJoin('tb_login', 'tb_login.id_login', '=', 'tb_profile.id_login')
            ->groupBy('tb_jurusan.id_jurusan', 'tb_jurusan.nama_jurusan')
            ->orderBy('tb_jurusan.nama_jurusan', 'asc')
            ->get();

        $angkatanChart = Angkatan::query()
            ->select(
                'tb_angkatan.tahun_masuk',
                DB::raw("SUM(CASE WHEN tb_login.role = 'alumni' AND tb_login.status = 1 THEN 1 ELSE 0 END) as jumlah")
            )
            ->leftJoin('tb_profile', 'tb_profile.id_angkatan', '=', 'tb_angkatan.id_angkatan')
            ->leftJoin('tb_login', 'tb_login.id_login', '=', 'tb_profile.id_login')
            ->groupBy('tb_angkatan.tahun_masuk')
            ->orderBy('tb_angkatan.tahun_masuk', 'asc')
            ->get();

        $genderChart = Profile::query()
            ->select('tb_profile.gender', DB::raw('COUNT(*) as jumlah'))
            ->join('tb_login', 'tb_login.id_login', '=', 'tb_profile.id_login')
            ->where('tb_login.role', 'alumni')
            ->where('tb_login.status', true)
            ->groupBy('tb_profile.gender')
            ->get();

        $genderLabels = [];
        $genderData = [];
        foreach ($genderChart as $row) {
            $genderLabels[] = $row->gender === 'L' ? 'Laki-laki' : 'Perempuan';
            $genderData[] = (int) $row->jumlah;
        }

        return [
            'jumlah_bekerja' => (int) ($counts['bekerja'] ?? 0),
            'jumlah_kuliah' => (int) ($counts['kuliah'] ?? 0),
            'jumlah_wirausaha' => (int) ($counts['wirausaha'] ?? 0),
            'jumlah_magang' => (int) ($counts['magang'] ?? 0),
            'jumlah_belum' => (int) ($counts['belum'] ?? 0),
            'total_alumni_aktif' => $totalAlumniAktif,
            'total_sudah_mengisi' => $totalSudahMengisi,
            'total_belum_mengisi' => $totalBelumMengisi,
            'total_aktivitas_ganda' => $totalAktivitasGanda,
            'jurusan_summary' => $jurusanSummary,
            'angkatan_chart' => $angkatanChart,
            'gender_labels' => $genderLabels,
            'gender_data' => $genderData,
        ];
    }
}
