<?php

namespace App\Services;

use App\Models\Kuesioner;
use App\Models\KuesionerBekerja;
use App\Models\KuesionerKuliah;
use App\Models\KuesionerMagang;
use App\Models\KuesionerWirausaha;
use App\Models\Profile;
use Illuminate\Support\Collection;

class LaporanService
{
    public function getFilteredData(?int $idAngkatan, ?int $idJurusan): array
    {
        $alumniQuery = Profile::query()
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
                'tb_kuesioner.tantangan_lulus',
                'tb_kuesioner.created_at as kuesioner_date'
            )
            ->join('tb_login', 'tb_login.id_login', '=', 'tb_profile.id_login')
            ->leftJoin('tb_jurusan', 'tb_jurusan.id_jurusan', '=', 'tb_profile.id_jurusan')
            ->leftJoin('tb_angkatan', 'tb_angkatan.id_angkatan', '=', 'tb_profile.id_angkatan')
            ->leftJoin('tb_kuesioner', 'tb_kuesioner.id_profile', '=', 'tb_profile.id_profile')
            ->where('tb_login.role', 'alumni');

        if ($idAngkatan) {
            $alumniQuery->where('tb_profile.id_angkatan', $idAngkatan);
        }
        if ($idJurusan) {
            $alumniQuery->where('tb_profile.id_jurusan', $idJurusan);
        }

        $alumniList = $alumniQuery
            ->orderByDesc('tb_angkatan.tahun_masuk')
            ->orderBy('tb_login.nama')
            ->get();

        $statuses = ['bekerja', 'kuliah', 'wirausaha', 'magang', 'belum'];
        $statusCount = [];
        foreach ($statuses as $status) {
            $q = Kuesioner::query()
                ->join('tb_profile', 'tb_profile.id_profile', '=', 'tb_kuesioner.id_profile')
                ->join('tb_login', 'tb_login.id_login', '=', 'tb_profile.id_login')
                ->where('tb_kuesioner.status', $status)
                ->where('tb_login.role', 'alumni');

            if ($idAngkatan) {
                $q->where('tb_profile.id_angkatan', $idAngkatan);
            }
            if ($idJurusan) {
                $q->where('tb_profile.id_jurusan', $idJurusan);
            }

            $statusCount[$status] = $q->distinct('tb_kuesioner.id_kuesioner')->count('tb_kuesioner.id_kuesioner');
        }

        $totalAlumni = Profile::query()
            ->join('tb_login', 'tb_login.id_login', '=', 'tb_profile.id_login')
            ->where('tb_login.role', 'alumni')
            ->when($idAngkatan, fn ($q) => $q->where('tb_profile.id_angkatan', $idAngkatan))
            ->when($idJurusan, fn ($q) => $q->where('tb_profile.id_jurusan', $idJurusan))
            ->count();

        return [
            'alumni_list' => $alumniList,
            'status_count' => $statusCount,
            'total_alumni' => $totalAlumni,
            'detail_bekerja' => $this->getDetailBekerja($idAngkatan, $idJurusan),
            'detail_kuliah' => $this->getDetailKuliah($idAngkatan, $idJurusan),
            'detail_wirausaha' => $this->getDetailWirausaha($idAngkatan, $idJurusan),
            'detail_magang' => $this->getDetailMagang($idAngkatan, $idJurusan),
        ];
    }

    private function getDetailBekerja(?int $idAngkatan, ?int $idJurusan): Collection
    {
        return KuesionerBekerja::query()
            ->select('tb_login.nama', 'tb_jurusan.nama_jurusan', 'tb_angkatan.nomor_angkatan', 'tb_perusahaan.nama_perusahaan', 'tb_kuesioner_bekerja.jabatan', 'tb_kuesioner_bekerja.status_pekerjaan', 'tb_kuesioner_bekerja.pendapatan')
            ->join('tb_kuesioner', 'tb_kuesioner.id_kuesioner', '=', 'tb_kuesioner_bekerja.id_kuesioner')
            ->join('tb_profile', 'tb_profile.id_profile', '=', 'tb_kuesioner.id_profile')
            ->join('tb_login', 'tb_login.id_login', '=', 'tb_profile.id_login')
            ->leftJoin('tb_jurusan', 'tb_jurusan.id_jurusan', '=', 'tb_profile.id_jurusan')
            ->leftJoin('tb_angkatan', 'tb_angkatan.id_angkatan', '=', 'tb_profile.id_angkatan')
            ->leftJoin('tb_perusahaan', 'tb_perusahaan.id_perusahaan', '=', 'tb_kuesioner_bekerja.id_perusahaan')
            ->where('tb_login.role', 'alumni')
            ->when($idAngkatan, fn ($q) => $q->where('tb_profile.id_angkatan', $idAngkatan))
            ->when($idJurusan, fn ($q) => $q->where('tb_profile.id_jurusan', $idJurusan))
            ->get();
    }

    private function getDetailKuliah(?int $idAngkatan, ?int $idJurusan): Collection
    {
        return KuesionerKuliah::query()
            ->select('tb_login.nama', 'tb_jurusan.nama_jurusan', 'tb_angkatan.nomor_angkatan', 'tb_kuesioner_kuliah.kampus', 'tb_kuesioner_kuliah.fakultas', 'tb_kuesioner_kuliah.prodi', 'tb_kuesioner_kuliah.ipk')
            ->join('tb_kuesioner', 'tb_kuesioner.id_kuesioner', '=', 'tb_kuesioner_kuliah.id_kuesioner')
            ->join('tb_profile', 'tb_profile.id_profile', '=', 'tb_kuesioner.id_profile')
            ->join('tb_login', 'tb_login.id_login', '=', 'tb_profile.id_login')
            ->leftJoin('tb_jurusan', 'tb_jurusan.id_jurusan', '=', 'tb_profile.id_jurusan')
            ->leftJoin('tb_angkatan', 'tb_angkatan.id_angkatan', '=', 'tb_profile.id_angkatan')
            ->where('tb_login.role', 'alumni')
            ->when($idAngkatan, fn ($q) => $q->where('tb_profile.id_angkatan', $idAngkatan))
            ->when($idJurusan, fn ($q) => $q->where('tb_profile.id_jurusan', $idJurusan))
            ->get();
    }

    private function getDetailWirausaha(?int $idAngkatan, ?int $idJurusan): Collection
    {
        return KuesionerWirausaha::query()
            ->select('tb_login.nama', 'tb_jurusan.nama_jurusan', 'tb_angkatan.nomor_angkatan', 'tb_kuesioner_wirausaha.jenis_usaha', 'tb_kuesioner_wirausaha.lokasi_usaha', 'tb_kuesioner_wirausaha.lama_usaha')
            ->join('tb_kuesioner', 'tb_kuesioner.id_kuesioner', '=', 'tb_kuesioner_wirausaha.id_kuesioner')
            ->join('tb_profile', 'tb_profile.id_profile', '=', 'tb_kuesioner.id_profile')
            ->join('tb_login', 'tb_login.id_login', '=', 'tb_profile.id_login')
            ->leftJoin('tb_jurusan', 'tb_jurusan.id_jurusan', '=', 'tb_profile.id_jurusan')
            ->leftJoin('tb_angkatan', 'tb_angkatan.id_angkatan', '=', 'tb_profile.id_angkatan')
            ->where('tb_login.role', 'alumni')
            ->when($idAngkatan, fn ($q) => $q->where('tb_profile.id_angkatan', $idAngkatan))
            ->when($idJurusan, fn ($q) => $q->where('tb_profile.id_jurusan', $idJurusan))
            ->get();
    }

    private function getDetailMagang(?int $idAngkatan, ?int $idJurusan): Collection
    {
        return KuesionerMagang::query()
            ->select('tb_login.nama', 'tb_jurusan.nama_jurusan', 'tb_angkatan.nomor_angkatan', 'tb_tempat_magang.nama_tempat', 'tb_kuesioner_magang.lokasi_magang', 'tb_kuesioner_magang.durasi_magang')
            ->join('tb_kuesioner', 'tb_kuesioner.id_kuesioner', '=', 'tb_kuesioner_magang.id_kuesioner')
            ->join('tb_profile', 'tb_profile.id_profile', '=', 'tb_kuesioner.id_profile')
            ->join('tb_login', 'tb_login.id_login', '=', 'tb_profile.id_login')
            ->leftJoin('tb_jurusan', 'tb_jurusan.id_jurusan', '=', 'tb_profile.id_jurusan')
            ->leftJoin('tb_angkatan', 'tb_angkatan.id_angkatan', '=', 'tb_profile.id_angkatan')
            ->leftJoin('tb_tempat_magang', 'tb_tempat_magang.id_tempat_magang', '=', 'tb_kuesioner_magang.id_tempat_magang')
            ->where('tb_login.role', 'alumni')
            ->when($idAngkatan, fn ($q) => $q->where('tb_profile.id_angkatan', $idAngkatan))
            ->when($idJurusan, fn ($q) => $q->where('tb_profile.id_jurusan', $idJurusan))
            ->get();
    }
}
