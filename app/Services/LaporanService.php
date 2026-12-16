<?php

namespace App\Services;

use App\Models\Kuesioner;
use App\Models\KuesionerBekerja;
use App\Models\KuesionerBelum;
use App\Models\KuesionerKuliah;
use App\Models\KuesionerMagang;
use App\Models\KuesionerWirausaha;
use App\Models\Profile;
use Illuminate\Support\Collection;

class LaporanService
{
    public function getFilteredData(
        ?int $idAngkatan,
        ?int $idJurusan,
        ?string $statusFilter = null,
        ?string $statusDisplay = null
    ): array {
        $effectiveMode = $statusDisplay ?: 'Aktif';
        $isActiveAccountMode = $effectiveMode === 'Aktif';

        $activeProfiles = Profile::query()
            ->select(
                'tb_profile.id_profile',
                'tb_login.nama',
                'tb_profile.gender',
                'tb_profile.nisn',
                'tb_profile.no_hp',
                'tb_jurusan.nama_jurusan',
                'tb_jurusan.inisial',
                'tb_angkatan.nomor_angkatan',
                'tb_angkatan.tahun_masuk',
                'tb_angkatan.tahun_lulus'
            )
            ->join('tb_login', 'tb_login.id_login', '=', 'tb_profile.id_login')
            ->leftJoin('tb_jurusan', 'tb_jurusan.id_jurusan', '=', 'tb_profile.id_jurusan')
            ->leftJoin('tb_angkatan', 'tb_angkatan.id_angkatan', '=', 'tb_profile.id_angkatan')
            ->where('tb_login.role', 'alumni')
            ->where('tb_login.status', true)
            ->when($idAngkatan, fn ($q) => $q->where('tb_profile.id_angkatan', $idAngkatan))
            ->when($idJurusan, fn ($q) => $q->where('tb_profile.id_jurusan', $idJurusan))
            ->orderByDesc('tb_angkatan.tahun_masuk')
            ->orderBy('tb_login.nama')
            ->get();

        $totalAlumni = $activeProfiles->count();
        $effectiveRows = Kuesioner::getEffectiveActiveRows($idAngkatan, $idJurusan);
        $totalSudahMengisi = $effectiveRows->pluck('id_profile')->unique()->count();
        $totalBelumMengisi = max(0, $totalAlumni - $totalSudahMengisi);
        $totalAktivitasGanda = $effectiveRows->groupBy('id_profile')->filter(fn ($g) => $g->count() > 1)->count();

        $detailBelumMengisi = $activeProfiles
            ->whereNotIn('id_profile', $effectiveRows->pluck('id_profile')->unique()->all())
            ->values();

        if ($isActiveAccountMode) {
            $activeIds = $effectiveRows->pluck('id_kuesioner')->all();
            $rowsByProfile = $effectiveRows->groupBy('id_profile');

            $alumniList = $activeProfiles->map(function ($profile) use ($rowsByProfile) {
                $profileRows = $rowsByProfile->get($profile->id_profile, collect());
                $codes = $profileRows->pluck('status')->unique()->values()->all();
                $labels = array_map(fn ($code) => Kuesioner::statusLabel($code), $codes);

                $row = clone $profile;
                $row->status_codes = $codes;
                $row->status = ! empty($codes) ? implode(', ', $codes) : null;
                $row->status_label = ! empty($labels) ? implode(', ', $labels) : 'Belum Mengisi';

                return $row;
            });

            if ($statusFilter === 'belum_mengisi') {
                $alumniList = $alumniList->filter(fn ($r) => empty($r->status_codes))->values();
            } elseif ($statusFilter) {
                $alumniList = $alumniList->filter(fn ($r) => in_array($statusFilter, $r->status_codes, true))->values();
            }

            $statuses = ['bekerja', 'kuliah', 'wirausaha', 'magang', 'belum'];
            $groupedCounts = $effectiveRows->countBy('status');
            $statusCount = [];
            foreach ($statuses as $status) {
                $statusCount[$status] = ($statusFilter && $statusFilter !== $status)
                    ? 0
                    : (int) ($groupedCounts[$status] ?? 0);
            }

            $filterIds = $activeIds;
            $rawDisplay = null;
        } else {
            $displayClause = $effectiveMode === 'semua' ? null : $effectiveMode;

            $alumniList = Profile::query()
                ->select(
                    'tb_profile.id_profile',
                    'tb_login.nama',
                    'tb_profile.gender',
                    'tb_profile.nisn',
                    'tb_profile.no_hp',
                    'tb_jurusan.nama_jurusan',
                    'tb_jurusan.inisial',
                    'tb_angkatan.nomor_angkatan',
                    'tb_angkatan.tahun_masuk',
                    'tb_angkatan.tahun_lulus',
                    'tb_kuesioner.status',
                    'tb_kuesioner.status_display',
                    'tb_kuesioner.tantangan_lulus',
                    'tb_kuesioner.created_at as kuesioner_date'
                )
                ->join('tb_login', 'tb_login.id_login', '=', 'tb_profile.id_login')
                ->leftJoin('tb_jurusan', 'tb_jurusan.id_jurusan', '=', 'tb_profile.id_jurusan')
                ->leftJoin('tb_angkatan', 'tb_angkatan.id_angkatan', '=', 'tb_profile.id_angkatan')
                ->leftJoin('tb_kuesioner', 'tb_kuesioner.id_profile', '=', 'tb_profile.id_profile')
                ->where('tb_login.role', 'alumni')
                ->where('tb_login.status', true)
                ->when($idAngkatan, fn ($q) => $q->where('tb_profile.id_angkatan', $idAngkatan))
                ->when($idJurusan, fn ($q) => $q->where('tb_profile.id_jurusan', $idJurusan))
                ->when($statusFilter === 'belum_mengisi', fn ($q) => $q->whereNull('tb_kuesioner.id_kuesioner'))
                ->when($statusFilter && $statusFilter !== 'belum_mengisi', fn ($q) => $q->where('tb_kuesioner.status', $statusFilter))
                ->when($displayClause, fn ($q) => $q->where('tb_kuesioner.status_display', $displayClause))
                ->orderByDesc('tb_angkatan.tahun_masuk')
                ->orderBy('tb_login.nama')
                ->get()
                ->map(function ($row) {
                    $row->status_label = $row->status ? Kuesioner::statusLabel($row->status) : 'Belum Mengisi';

                    return $row;
                });

            $statuses = ['bekerja', 'kuliah', 'wirausaha', 'magang', 'belum'];
            $statusCount = [];
            foreach ($statuses as $status) {
                if ($statusFilter && $statusFilter !== $status) {
                    $statusCount[$status] = 0;
                    continue;
                }

                $statusCount[$status] = Kuesioner::query()
                    ->join('tb_profile', 'tb_profile.id_profile', '=', 'tb_kuesioner.id_profile')
                    ->join('tb_login', 'tb_login.id_login', '=', 'tb_profile.id_login')
                    ->where('tb_kuesioner.status', $status)
                    ->where('tb_login.role', 'alumni')
                    ->where('tb_login.status', true)
                    ->when($idAngkatan, fn ($q) => $q->where('tb_profile.id_angkatan', $idAngkatan))
                    ->when($idJurusan, fn ($q) => $q->where('tb_profile.id_jurusan', $idJurusan))
                    ->when($displayClause, fn ($q) => $q->where('tb_kuesioner.status_display', $displayClause))
                    ->distinct('tb_kuesioner.id_kuesioner')
                    ->count('tb_kuesioner.id_kuesioner');
            }

            $filterIds = null;
            $rawDisplay = $displayClause;
        }

        $kesesuaianCharts = [
            'bekerja' => $this->getKesesuaianByStatus('bekerja', $idAngkatan, $idJurusan, $rawDisplay, $filterIds),
            'kuliah' => $this->getKesesuaianByStatus('kuliah', $idAngkatan, $idJurusan, $rawDisplay, $filterIds),
            'wirausaha' => $this->getKesesuaianByStatus('wirausaha', $idAngkatan, $idJurusan, $rawDisplay, $filterIds),
            'magang' => $this->getKesesuaianByStatus('magang', $idAngkatan, $idJurusan, $rawDisplay, $filterIds),
        ];

        return [
            'alumni_list' => $alumniList,
            'status_count' => $statusCount,
            'total_alumni' => $totalAlumni,
            'total_sudah_mengisi' => $totalSudahMengisi,
            'total_belum_mengisi' => $totalBelumMengisi,
            'total_aktivitas_ganda' => $totalAktivitasGanda,
            'kesesuaian_charts' => $kesesuaianCharts,
            'detail_bekerja' => $this->getDetailBekerja($idAngkatan, $idJurusan, $rawDisplay, $filterIds),
            'detail_kuliah' => $this->getDetailKuliah($idAngkatan, $idJurusan, $rawDisplay, $filterIds),
            'detail_wirausaha' => $this->getDetailWirausaha($idAngkatan, $idJurusan, $rawDisplay, $filterIds),
            'detail_magang' => $this->getDetailMagang($idAngkatan, $idJurusan, $rawDisplay, $filterIds),
            'detail_belum' => $this->getDetailBelum($idAngkatan, $idJurusan, $rawDisplay, $filterIds),
            'detail_belum_mengisi' => $detailBelumMengisi,
        ];
    }

    private function getKesesuaianByStatus(string $status, ?int $idAngkatan, ?int $idJurusan, ?string $statusDisplay, ?array $onlyIds): array
    {
        if (is_array($onlyIds) && empty($onlyIds)) {
            return [0, 0, 0, 0, 0];
        }

        $rows = Kuesioner::query()
            ->selectRaw('tb_kuesioner.kesesuaian_jurusan, COUNT(*) as total')
            ->join('tb_profile', 'tb_profile.id_profile', '=', 'tb_kuesioner.id_profile')
            ->join('tb_login', 'tb_login.id_login', '=', 'tb_profile.id_login')
            ->where('tb_login.role', 'alumni')
            ->where('tb_login.status', true)
            ->where('tb_kuesioner.status', $status)
            ->when($idAngkatan, fn ($q) => $q->where('tb_profile.id_angkatan', $idAngkatan))
            ->when($idJurusan, fn ($q) => $q->where('tb_profile.id_jurusan', $idJurusan))
            ->when($statusDisplay, fn ($q) => $q->where('tb_kuesioner.status_display', $statusDisplay))
            ->when(is_array($onlyIds), fn ($q) => $q->whereIn('tb_kuesioner.id_kuesioner', $onlyIds))
            ->groupBy('tb_kuesioner.kesesuaian_jurusan')
            ->pluck('total', 'kesesuaian_jurusan');

        return [
            (int) ($rows[1] ?? 0),
            (int) ($rows[2] ?? 0),
            (int) ($rows[3] ?? 0),
            (int) ($rows[4] ?? 0),
            (int) ($rows[5] ?? 0),
        ];
    }

    private function getDetailBekerja(?int $idAngkatan, ?int $idJurusan, ?string $statusDisplay, ?array $onlyIds): Collection
    {
        if (is_array($onlyIds) && empty($onlyIds)) {
            return collect();
        }

        return KuesionerBekerja::query()
            ->select('tb_login.nama', 'tb_jurusan.nama_jurusan', 'tb_angkatan.nomor_angkatan', 'tb_angkatan.tahun_lulus', 'tb_perusahaan.nama_perusahaan', 'tb_perusahaan.kategori_perusahaan', 'tb_kuesioner_bekerja.jabatan', 'tb_kuesioner_bekerja.status_pekerjaan', 'tb_kuesioner_bekerja.pendapatan')
            ->join('tb_kuesioner', 'tb_kuesioner.id_kuesioner', '=', 'tb_kuesioner_bekerja.id_kuesioner')
            ->join('tb_profile', 'tb_profile.id_profile', '=', 'tb_kuesioner.id_profile')
            ->join('tb_login', 'tb_login.id_login', '=', 'tb_profile.id_login')
            ->leftJoin('tb_jurusan', 'tb_jurusan.id_jurusan', '=', 'tb_profile.id_jurusan')
            ->leftJoin('tb_angkatan', 'tb_angkatan.id_angkatan', '=', 'tb_profile.id_angkatan')
            ->leftJoin('tb_perusahaan', 'tb_perusahaan.id_perusahaan', '=', 'tb_kuesioner_bekerja.id_perusahaan')
            ->where('tb_login.role', 'alumni')
            ->where('tb_login.status', true)
            ->when($idAngkatan, fn ($q) => $q->where('tb_profile.id_angkatan', $idAngkatan))
            ->when($idJurusan, fn ($q) => $q->where('tb_profile.id_jurusan', $idJurusan))
            ->when($statusDisplay, fn ($q) => $q->where('tb_kuesioner.status_display', $statusDisplay))
            ->when(is_array($onlyIds), fn ($q) => $q->whereIn('tb_kuesioner.id_kuesioner', $onlyIds))
            ->orderBy('tb_login.nama')
            ->get();
    }

    private function getDetailKuliah(?int $idAngkatan, ?int $idJurusan, ?string $statusDisplay, ?array $onlyIds): Collection
    {
        if (is_array($onlyIds) && empty($onlyIds)) {
            return collect();
        }

        return KuesionerKuliah::query()
            ->select('tb_login.nama', 'tb_jurusan.nama_jurusan', 'tb_angkatan.nomor_angkatan', 'tb_angkatan.tahun_lulus', 'tb_kuesioner_kuliah.kampus', 'tb_kuesioner_kuliah.alamat_kampus', 'tb_kuesioner_kuliah.fakultas', 'tb_kuesioner_kuliah.prodi', 'tb_kuesioner_kuliah.ipk')
            ->join('tb_kuesioner', 'tb_kuesioner.id_kuesioner', '=', 'tb_kuesioner_kuliah.id_kuesioner')
            ->join('tb_profile', 'tb_profile.id_profile', '=', 'tb_kuesioner.id_profile')
            ->join('tb_login', 'tb_login.id_login', '=', 'tb_profile.id_login')
            ->leftJoin('tb_jurusan', 'tb_jurusan.id_jurusan', '=', 'tb_profile.id_jurusan')
            ->leftJoin('tb_angkatan', 'tb_angkatan.id_angkatan', '=', 'tb_profile.id_angkatan')
            ->where('tb_login.role', 'alumni')
            ->where('tb_login.status', true)
            ->when($idAngkatan, fn ($q) => $q->where('tb_profile.id_angkatan', $idAngkatan))
            ->when($idJurusan, fn ($q) => $q->where('tb_profile.id_jurusan', $idJurusan))
            ->when($statusDisplay, fn ($q) => $q->where('tb_kuesioner.status_display', $statusDisplay))
            ->when(is_array($onlyIds), fn ($q) => $q->whereIn('tb_kuesioner.id_kuesioner', $onlyIds))
            ->orderBy('tb_login.nama')
            ->get();
    }

    private function getDetailWirausaha(?int $idAngkatan, ?int $idJurusan, ?string $statusDisplay, ?array $onlyIds): Collection
    {
        if (is_array($onlyIds) && empty($onlyIds)) {
            return collect();
        }

        return KuesionerWirausaha::query()
            ->select('tb_login.nama', 'tb_jurusan.nama_jurusan', 'tb_angkatan.nomor_angkatan', 'tb_angkatan.tahun_lulus', 'tb_kuesioner_wirausaha.jenis_usaha', 'tb_kuesioner_wirausaha.lokasi_usaha', 'tb_kuesioner_wirausaha.lama_usaha')
            ->join('tb_kuesioner', 'tb_kuesioner.id_kuesioner', '=', 'tb_kuesioner_wirausaha.id_kuesioner')
            ->join('tb_profile', 'tb_profile.id_profile', '=', 'tb_kuesioner.id_profile')
            ->join('tb_login', 'tb_login.id_login', '=', 'tb_profile.id_login')
            ->leftJoin('tb_jurusan', 'tb_jurusan.id_jurusan', '=', 'tb_profile.id_jurusan')
            ->leftJoin('tb_angkatan', 'tb_angkatan.id_angkatan', '=', 'tb_profile.id_angkatan')
            ->where('tb_login.role', 'alumni')
            ->where('tb_login.status', true)
            ->when($idAngkatan, fn ($q) => $q->where('tb_profile.id_angkatan', $idAngkatan))
            ->when($idJurusan, fn ($q) => $q->where('tb_profile.id_jurusan', $idJurusan))
            ->when($statusDisplay, fn ($q) => $q->where('tb_kuesioner.status_display', $statusDisplay))
            ->when(is_array($onlyIds), fn ($q) => $q->whereIn('tb_kuesioner.id_kuesioner', $onlyIds))
            ->orderBy('tb_login.nama')
            ->get();
    }

    private function getDetailMagang(?int $idAngkatan, ?int $idJurusan, ?string $statusDisplay, ?array $onlyIds): Collection
    {
        if (is_array($onlyIds) && empty($onlyIds)) {
            return collect();
        }

        return KuesionerMagang::query()
            ->select('tb_login.nama', 'tb_jurusan.nama_jurusan', 'tb_angkatan.nomor_angkatan', 'tb_angkatan.tahun_lulus', 'tb_tempat_magang.nama_tempat', 'tb_kuesioner_magang.lokasi_magang', 'tb_kuesioner_magang.durasi_magang')
            ->join('tb_kuesioner', 'tb_kuesioner.id_kuesioner', '=', 'tb_kuesioner_magang.id_kuesioner')
            ->join('tb_profile', 'tb_profile.id_profile', '=', 'tb_kuesioner.id_profile')
            ->join('tb_login', 'tb_login.id_login', '=', 'tb_profile.id_login')
            ->leftJoin('tb_jurusan', 'tb_jurusan.id_jurusan', '=', 'tb_profile.id_jurusan')
            ->leftJoin('tb_angkatan', 'tb_angkatan.id_angkatan', '=', 'tb_profile.id_angkatan')
            ->leftJoin('tb_tempat_magang', 'tb_tempat_magang.id_tempat_magang', '=', 'tb_kuesioner_magang.id_tempat_magang')
            ->where('tb_login.role', 'alumni')
            ->where('tb_login.status', true)
            ->when($idAngkatan, fn ($q) => $q->where('tb_profile.id_angkatan', $idAngkatan))
            ->when($idJurusan, fn ($q) => $q->where('tb_profile.id_jurusan', $idJurusan))
            ->when($statusDisplay, fn ($q) => $q->where('tb_kuesioner.status_display', $statusDisplay))
            ->when(is_array($onlyIds), fn ($q) => $q->whereIn('tb_kuesioner.id_kuesioner', $onlyIds))
            ->orderBy('tb_login.nama')
            ->get();
    }

    private function getDetailBelum(?int $idAngkatan, ?int $idJurusan, ?string $statusDisplay, ?array $onlyIds): Collection
    {
        if (is_array($onlyIds) && empty($onlyIds)) {
            return collect();
        }

        return KuesionerBelum::query()
            ->select('tb_login.nama', 'tb_jurusan.nama_jurusan', 'tb_angkatan.nomor_angkatan', 'tb_angkatan.tahun_lulus', 'tb_kuesioner_belum.aktivitas_saat_ini', 'tb_kuesioner_belum.rencana_ke_depan', 'tb_profile.no_hp')
            ->join('tb_kuesioner', 'tb_kuesioner.id_kuesioner', '=', 'tb_kuesioner_belum.id_kuesioner')
            ->join('tb_profile', 'tb_profile.id_profile', '=', 'tb_kuesioner.id_profile')
            ->join('tb_login', 'tb_login.id_login', '=', 'tb_profile.id_login')
            ->leftJoin('tb_jurusan', 'tb_jurusan.id_jurusan', '=', 'tb_profile.id_jurusan')
            ->leftJoin('tb_angkatan', 'tb_angkatan.id_angkatan', '=', 'tb_profile.id_angkatan')
            ->where('tb_login.role', 'alumni')
            ->where('tb_login.status', true)
            ->when($idAngkatan, fn ($q) => $q->where('tb_profile.id_angkatan', $idAngkatan))
            ->when($idJurusan, fn ($q) => $q->where('tb_profile.id_jurusan', $idJurusan))
            ->when($statusDisplay, fn ($q) => $q->where('tb_kuesioner.status_display', $statusDisplay))
            ->when(is_array($onlyIds), fn ($q) => $q->whereIn('tb_kuesioner.id_kuesioner', $onlyIds))
            ->orderBy('tb_login.nama')
            ->get();
    }
}
