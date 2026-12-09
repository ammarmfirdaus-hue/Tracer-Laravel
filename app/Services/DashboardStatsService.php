<?php

namespace App\Services;

use App\Models\Angkatan;
use App\Models\Jurusan;
use App\Models\Kuesioner;
use App\Models\Profile;
use Illuminate\Support\Facades\DB;

/**
 * Menyediakan data ringkasan statistik tracer study untuk dashboard alumni dan admin.
 */
class DashboardStatsService
{
    public function getDashboardData(): array
    {
        $counts = Kuesioner::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $jurusanSummary = Jurusan::query()
            ->select('tb_jurusan.nama_jurusan', DB::raw('COUNT(tb_profile.id_profile) as jumlah'))
            ->leftJoin('tb_profile', 'tb_profile.id_jurusan', '=', 'tb_jurusan.id_jurusan')
            ->groupBy('tb_jurusan.id_jurusan', 'tb_jurusan.nama_jurusan')
            ->orderBy('tb_jurusan.nama_jurusan', 'asc')
            ->get();

        $angkatanChart = Angkatan::query()
            ->select('tb_angkatan.tahun_masuk', DB::raw('COUNT(tb_profile.id_profile) as jumlah'))
            ->leftJoin('tb_profile', 'tb_profile.id_angkatan', '=', 'tb_angkatan.id_angkatan')
            ->groupBy('tb_angkatan.tahun_masuk')
            ->orderBy('tb_angkatan.tahun_masuk', 'asc')
            ->get();

        $genderChart = Profile::query()
            ->select('tb_profile.gender', DB::raw('COUNT(*) as jumlah'))
            ->join('tb_login', 'tb_login.id_login', '=', 'tb_profile.id_login')
            ->where('tb_login.role', 'alumni')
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
            'jurusan_summary' => $jurusanSummary,
            'angkatan_chart' => $angkatanChart,
            'gender_labels' => $genderLabels,
            'gender_data' => $genderData,
        ];
    }
}
