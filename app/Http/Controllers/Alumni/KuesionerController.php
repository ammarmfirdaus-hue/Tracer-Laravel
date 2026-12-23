<?php

namespace App\Http\Controllers\Alumni;

use App\Http\Controllers\Controller;
use App\Http\Requests\Alumni\StoreKuesionerRequest;
use App\Models\Angkatan;
use App\Models\Jurusan;
use App\Models\Kuesioner;
use App\Models\KuesionerBekerja;
use App\Models\KuesionerBelum;
use App\Models\KuesionerKuliah;
use App\Models\KuesionerMagang;
use App\Models\KuesionerWirausaha;
use App\Models\Perusahaan;
use App\Models\Profile;
use App\Models\TempatMagang;
use App\Services\DashboardStatsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KuesionerController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $profile = Profile::with(['login', 'jurusan', 'angkatan'])
            ->where('id_login', $user->id_login)
            ->first();

        $activeStatuses = [];
        if ($profile) {
            $activeStatuses = Kuesioner::where('id_profile', $profile->id_profile)
                ->where('status_display', 'Aktif')
                ->pluck('status')
                ->unique()
                ->values()
                ->all();
        }

        return view('alumni.kuesioner', [
            'profile' => $profile,
            'jurusan' => Jurusan::all(),
            'angkatan' => Angkatan::all(),
            'tempat_magang' => TempatMagang::all(),
            'perusahaan' => Perusahaan::all(),
            'active_statuses' => $activeStatuses,
            'has_active_kuesioner' => ! empty($activeStatuses),
        ]);
    }

    public function store(StoreKuesionerRequest $request): RedirectResponse
    {
        $user = Auth::user();
        $data = $request->validated();

        DB::transaction(function () use ($user, $data): void {
            $profile = Profile::updateOrCreate(
                ['id_login' => $user->id_login],
                [
                    'gender' => $data['gender'],
                    'id_jurusan' => $data['id_jurusan'],
                    'id_angkatan' => $data['id_angkatan'],
                    'nisn' => $data['nisn'],
                    'no_hp' => $data['no_hp'],
                ]
            );

            $updateMode = $data['update_mode'] ?? 'replace';
            if ($data['status'] === 'belum' || $updateMode === 'replace') {
                Kuesioner::where('id_profile', $profile->id_profile)
                    ->where('status_display', 'Aktif')
                    ->update(['status_display' => 'Nonaktif']);
            } else {
                // Mode paralel: nonaktifkan status yang sama & status 'belum',
                // pertahankan aktivitas aktif lain (mis. bekerja + kuliah, kuliah + wirausaha, magang + kuliah, dll).
                Kuesioner::where('id_profile', $profile->id_profile)
                    ->whereIn('status', [$data['status'], 'belum'])
                    ->where('status_display', 'Aktif')
                    ->update(['status_display' => 'Nonaktif']);
            }

            $kuesioner = Kuesioner::create([
                'id_profile' => $profile->id_profile,
                'status' => $data['status'],
                'tantangan_lulus' => $data['tantangan_lulus'] ?? null,
                'status_display' => $data['status_display'] ?? 'Aktif',
                'feedback' => $data['feedback'],
                'kesesuaian_jurusan' => (int) ($data['kesesuaian_jurusan'] ?? 3),
                'created_at' => now(),
            ]);

            $this->saveDetailByStatus($kuesioner->id_kuesioner, $data['status'], $data);
        });
        DashboardStatsService::clearCache();

        return redirect()->route('alumni.profile.detail')
            ->with('kuesioner_sukses', 'Data kuesioner telah disimpan');
    }

    public function edit(int $id_kuesioner): View|RedirectResponse
    {
        $profile = Profile::where('id_login', Auth::id())->first();
        $kuesioner = Kuesioner::find($id_kuesioner);

        if (! $profile || ! $kuesioner || (int) $kuesioner->id_profile !== (int) $profile->id_profile) {
            return redirect()->route('alumni.profile.detail');
        }

        $detail = match ($kuesioner->status) {
            'bekerja' => KuesionerBekerja::with('perusahaan')->where('id_kuesioner', $id_kuesioner)->first(),
            'kuliah' => KuesionerKuliah::where('id_kuesioner', $id_kuesioner)->first(),
            'wirausaha' => KuesionerWirausaha::where('id_kuesioner', $id_kuesioner)->first(),
            'magang' => KuesionerMagang::with('tempatMagang')->where('id_kuesioner', $id_kuesioner)->first(),
            'belum' => KuesionerBelum::where('id_kuesioner', $id_kuesioner)->first(),
            default => null,
        };

        return view('alumni.kuesioner-edit', [
            'kuesioner' => $kuesioner,
            'profile' => $profile->load(['login', 'jurusan', 'angkatan']),
            'perusahaan' => Perusahaan::all(),
            'tempat_magang' => TempatMagang::all(),
            'detail' => $detail,
        ]);
    }

    public function update(Request $request, int $id_kuesioner): RedirectResponse
    {
        $profile = Profile::where('id_login', Auth::id())->first();
        $kuesioner = Kuesioner::find($id_kuesioner);

        if (! $profile || ! $kuesioner || (int) $kuesioner->id_profile !== (int) $profile->id_profile) {
            return redirect()->route('alumni.profile.detail');
        }

        $validated = $request->validate([
            'tantangan_lulus' => ['nullable', 'string'],
            'status_display' => ['nullable', 'in:Aktif,Nonaktif'],
            'feedback' => ['nullable', 'string'],
            'kesesuaian_jurusan' => ['nullable', 'integer', 'min:1', 'max:5'],
        ]);

        DB::transaction(function () use ($kuesioner, $validated, $request): void {
            $kuesioner->update([
                'tantangan_lulus' => $validated['tantangan_lulus'] ?? null,
                'status_display' => $validated['status_display'] ?? 'Aktif',
                'feedback' => $validated['feedback'] ?? null,
                'kesesuaian_jurusan' => (int) ($validated['kesesuaian_jurusan'] ?? 3),
            ]);

            $this->updateDetailByStatus($kuesioner->id_kuesioner, $kuesioner->status, $request->all());
        });
        DashboardStatsService::clearCache();

        return redirect()->route('alumni.profile.detail')
            ->with('kuesioner_sukses', 'Data kuesioner berhasil diperbarui');
    }

    private function saveDetailByStatus(int $idKuesioner, string $status, array $data): void
    {
        match ($status) {
            'bekerja' => KuesionerBekerja::create([
                'id_kuesioner' => $idKuesioner,
                'id_perusahaan' => $data['id_perusahaan'] ?? null,
                'jabatan' => $data['jabatan'] ?? null,
                'alamat_perusahaan' => $data['alamat_perusahaan'] ?? null,
                'status_pekerjaan' => $data['status_pekerjaan'] ?? null,
                'pendapatan' => $this->normalizeCurrency($data['pendapatan'] ?? null),
                'tahun_mulai' => $this->normalizeYearOrDate($data['tahun_mulai'] ?? null),
                'tahun_selesai' => $this->normalizeYearOrDate($data['tahun_selesai'] ?? null),
            ]),
            'kuliah' => KuesionerKuliah::create([
                'id_kuesioner' => $idKuesioner,
                'kampus' => $data['kampus'] ?? null,
                'alamat_kampus' => $data['alamat_kampus'] ?? null,
                'fakultas' => $data['fakultas'] ?? null,
                'prodi' => $data['prodi'] ?? null,
                'ipk' => ! empty($data['ipk']) ? $data['ipk'] : 0,
                'tanggal_masuk' => $data['tanggal_masuk'] ?? null,
                'tanggal_lulus' => $data['tanggal_lulus'] ?? null,
            ]),
            'wirausaha' => KuesionerWirausaha::create([
                'id_kuesioner' => $idKuesioner,
                'jenis_usaha' => $data['jenis_usaha'] ?? null,
                'lokasi_usaha' => $data['lokasi_usaha'] ?? null,
                'lama_usaha' => $data['lama_usaha'] ?? null,
                'lapangan_kerja' => $data['lapangan_kerja'] ?? null,
                'motivasi' => $data['motivasi'] ?? null,
            ]),
            'magang' => $this->saveMagangDetail($idKuesioner, $data),
            'belum' => KuesionerBelum::create([
                'id_kuesioner' => $idKuesioner,
                'aktivitas_saat_ini' => $data['aktivitas_saat_ini'] ?? null,
                'rencana_ke_depan' => $data['rencana_ke_depan'] ?? null,
            ]),
            default => null,
        };
    }

    private function updateDetailByStatus(int $idKuesioner, string $status, array $data): void
    {
        match ($status) {
            'bekerja' => KuesionerBekerja::where('id_kuesioner', $idKuesioner)->update([
                'id_perusahaan' => $data['id_perusahaan'] ?? null,
                'jabatan' => $data['jabatan'] ?? null,
                'alamat_perusahaan' => $data['alamat_perusahaan'] ?? null,
                'status_pekerjaan' => $data['status_pekerjaan'] ?? null,
                'pendapatan' => $this->normalizeCurrency($data['pendapatan'] ?? null),
                'tahun_mulai' => $this->normalizeYearOrDate($data['tahun_mulai'] ?? null),
                'tahun_selesai' => $this->normalizeYearOrDate($data['tahun_selesai'] ?? null),
            ]),
            'kuliah' => KuesionerKuliah::where('id_kuesioner', $idKuesioner)->update([
                'kampus' => $data['kampus'] ?? null,
                'alamat_kampus' => $data['alamat_kampus'] ?? null,
                'fakultas' => $data['fakultas'] ?? null,
                'prodi' => $data['prodi'] ?? null,
                'ipk' => ! empty($data['ipk']) ? $data['ipk'] : 0,
                'tanggal_masuk' => $data['tanggal_masuk'] ?: null,
                'tanggal_lulus' => $data['tanggal_lulus'] ?: null,
            ]),
            'wirausaha' => KuesionerWirausaha::where('id_kuesioner', $idKuesioner)->update([
                'jenis_usaha' => $data['jenis_usaha'] ?? null,
                'lokasi_usaha' => $data['lokasi_usaha'] ?? null,
                'lama_usaha' => $data['lama_usaha'] ?? null,
                'lapangan_kerja' => $data['lapangan_kerja'] ?? null,
                'motivasi' => $data['motivasi'] ?? null,
            ]),
            'magang' => KuesionerMagang::where('id_kuesioner', $idKuesioner)->update([
                'id_tempat_magang' => $data['id_tempat_magang'] ?? null,
                'durasi_magang' => $data['durasi_magang'] ?? null,
                'lokasi_magang' => $data['lokasi_magang'] ?? null,
                'manfaat_magang' => $data['manfaat_magang'] ?? null,
                'pelajaran_magang' => $data['pelajaran_magang'] ?? null,
            ]),
            'belum' => KuesionerBelum::where('id_kuesioner', $idKuesioner)->update([
                'aktivitas_saat_ini' => $data['aktivitas_saat_ini'] ?? null,
                'rencana_ke_depan' => $data['rencana_ke_depan'] ?? null,
            ]),
            default => null,
        };
    }

    private function saveMagangDetail(int $idKuesioner, array $data): void
    {
        $idTempat = $data['id_tempat_magang'] ?? null;
        $lokasi = $data['lokasi_magang'] ?? null;

        if ($idTempat === 'lainnya') {
            $tempat = TempatMagang::create([
                'nama_tempat' => $data['tempat_magang_baru'] ?? '',
                'lokasi' => $data['lokasi_magang_baru'] ?? '',
            ]);
            $idTempat = $tempat->id_tempat_magang;
            $lokasi = $tempat->lokasi;
        } elseif ($idTempat) {
            $tempat = TempatMagang::find($idTempat);
            if ($tempat) {
                $lokasi = $tempat->lokasi;
            }
        }

        KuesionerMagang::create([
            'id_kuesioner' => $idKuesioner,
            'id_tempat_magang' => $idTempat,
            'durasi_magang' => $data['durasi_magang'] ?? null,
            'lokasi_magang' => $lokasi,
            'manfaat_magang' => $data['manfaat_magang'] ?? null,
            'pelajaran_magang' => $data['pelajaran_magang'] ?? null,
        ]);
    }

    private function normalizeCurrency(mixed $value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        $cleaned = preg_replace('/[^\d]/', '', (string) $value);

        return $cleaned !== '' ? (float) $cleaned : null;
    }

    private function normalizeYearOrDate(mixed $value): ?string
    {
        if (empty($value)) {
            return null;
        }

        $str = trim((string) $value);
        if (preg_match('/^\d{4}$/', $str)) {
            return $str.'-01-01';
        }

        return $str;
    }
}
