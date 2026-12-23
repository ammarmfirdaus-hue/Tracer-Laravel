<?php

namespace App\Http\Controllers;

use App\Models\Angkatan;
use App\Models\Kuesioner;
use App\Models\Profile;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        $activeProfiles = Profile::query()
            ->join('tb_login', 'tb_login.id_login', '=', 'tb_profile.id_login')
            ->where('tb_login.role', 'alumni')
            ->where('tb_login.status', true)
            ->select('tb_profile.id_profile', 'tb_profile.id_angkatan')
            ->get();

        $profileAngkatanMap = $activeProfiles->pluck('id_angkatan', 'id_profile');
        $totalPerAngkatan = $activeProfiles->whereNotNull('id_angkatan')->countBy('id_angkatan');

        $effectiveRows = Kuesioner::getEffectiveActiveRows();
        $rowsByAngkatan = $effectiveRows
            ->map(function ($row) use ($profileAngkatanMap) {
                $row->id_angkatan = $profileAngkatanMap->get($row->id_profile);

                return $row;
            })
            ->whereNotNull('id_angkatan')
            ->groupBy('id_angkatan');

        $angkatanRecap = Angkatan::orderBy('nomor_angkatan')
            ->get()
            ->map(function (Angkatan $angkatan) use ($rowsByAngkatan, $totalPerAngkatan) {
                $rows = $rowsByAngkatan->get($angkatan->id_angkatan, collect());
                $totalMengisi = $rows->pluck('id_profile')->unique()->count();

                if ($totalMengisi === 0) {
                    return null;
                }

                $totalAlumni = (int) ($totalPerAngkatan[$angkatan->id_angkatan] ?? $totalMengisi);
                $statusCounts = $rows->countBy('status');
                $totalParalel = $rows->groupBy('id_profile')->filter(fn ($g) => $g->count() > 1)->count();

                $counts = [
                    'bekerja' => (int) ($statusCounts['bekerja'] ?? 0),
                    'kuliah' => (int) ($statusCounts['kuliah'] ?? 0),
                    'wirausaha' => (int) ($statusCounts['wirausaha'] ?? 0),
                    'magang' => (int) ($statusCounts['magang'] ?? 0),
                    'belum' => (int) ($statusCounts['belum'] ?? 0),
                ];

                $percentages = [];
                foreach ($counts as $key => $val) {
                    $percentages[$key] = $totalMengisi > 0 ? (int) round(($val / $totalMengisi) * 100) : 0;
                }

                return [
                    'id_angkatan' => $angkatan->id_angkatan,
                    'nomor_angkatan' => $angkatan->nomor_angkatan,
                    'tahun_masuk' => $angkatan->tahun_masuk,
                    'tahun_lulus' => $angkatan->tahun_lulus,
                    'total_alumni' => $totalAlumni,
                    'total_mengisi' => $totalMengisi,
                    'total_paralel' => $totalParalel,
                    'persen_partisipasi' => $totalAlumni > 0 ? min(100, (int) round(($totalMengisi / $totalAlumni) * 100)) : 0,
                    'counts' => $counts,
                    'percentages' => $percentages,
                ];
            })
            ->filter()
            ->values();

        return view('landing', [
            'angkatan_recap' => $angkatanRecap,
        ]);
    }
}
