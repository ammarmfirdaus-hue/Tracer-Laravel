<?php

namespace App\Http\Controllers\Alumni;

use App\Http\Controllers\Controller;
use App\Http\Requests\Alumni\UpdateProfileRequest;
use App\Models\Angkatan;
use App\Models\Jurusan;
use App\Models\KuesionerBekerja;
use App\Models\KuesionerBelum;
use App\Models\KuesionerKuliah;
use App\Models\KuesionerMagang;
use App\Models\KuesionerWirausaha;
use App\Models\Profile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function detail(): View
    {
        $user = Auth::user();
        $profile = Profile::with(['login', 'jurusan', 'angkatan'])
            ->where('id_login', $user->id_login)
            ->first();

        if (! $profile) {
            return view('alumni.profile', [
                'profile' => null,
                'bekerja_terbaru' => null,
                'pengalaman_kerja' => [],
                'id_kuesioner_bekerja_terbaru' => null,
                'bekerja' => null,
                'kuliah' => null,
                'magang' => null,
                'wirausaha' => null,
                'id_kuesioner_bekerja' => null,
                'id_kuesioner_kuliah' => null,
                'id_kuesioner_magang' => null,
                'id_kuesioner_wirausaha' => null,
                'status_list' => [],
            ]);
        }

        $allBekerja = KuesionerBekerja::query()
            ->select('tb_kuesioner_bekerja.*', 'tb_perusahaan.nama_perusahaan', 'tb_perusahaan.alamat_perusahaan as alamat_perusahaan_db', 'tb_perusahaan.kategori_perusahaan', 'tb_kuesioner.status_display')
            ->join('tb_kuesioner', 'tb_kuesioner.id_kuesioner', '=', 'tb_kuesioner_bekerja.id_kuesioner')
            ->leftJoin('tb_perusahaan', 'tb_perusahaan.id_perusahaan', '=', 'tb_kuesioner_bekerja.id_perusahaan')
            ->where('tb_kuesioner.id_profile', $profile->id_profile)
            ->orderByDesc('tb_kuesioner_bekerja.created_at')
            ->get();

        $bekerjaAktif = $allBekerja->where('status_display', 'Aktif')->values();
        $bekerjaNonaktif = $allBekerja->where('status_display', '!=', 'Aktif')->values();

        $bekerjaTerbaru = $bekerjaAktif->first();

        $allKuliah = KuesionerKuliah::query()
            ->select('tb_kuesioner_kuliah.*', 'tb_kuesioner.status_display')
            ->join('tb_kuesioner', 'tb_kuesioner.id_kuesioner', '=', 'tb_kuesioner_kuliah.id_kuesioner')
            ->where('tb_kuesioner.id_profile', $profile->id_profile)
            ->orderByDesc('tb_kuesioner_kuliah.created_at')
            ->get();

        $allMagang = KuesionerMagang::query()
            ->select('tb_kuesioner_magang.*', 'tb_tempat_magang.nama_tempat', 'tb_kuesioner.status_display')
            ->join('tb_kuesioner', 'tb_kuesioner.id_kuesioner', '=', 'tb_kuesioner_magang.id_kuesioner')
            ->leftJoin('tb_tempat_magang', 'tb_tempat_magang.id_tempat_magang', '=', 'tb_kuesioner_magang.id_tempat_magang')
            ->where('tb_kuesioner.id_profile', $profile->id_profile)
            ->orderByDesc('tb_kuesioner_magang.created_at')
            ->get();

        $allWirausaha = KuesionerWirausaha::query()
            ->select('tb_kuesioner_wirausaha.*', 'tb_kuesioner.status_display')
            ->join('tb_kuesioner', 'tb_kuesioner.id_kuesioner', '=', 'tb_kuesioner_wirausaha.id_kuesioner')
            ->where('tb_kuesioner.id_profile', $profile->id_profile)
            ->orderByDesc('tb_kuesioner_wirausaha.created_at')
            ->get();

        $kuliahAktifList = $allKuliah->where('status_display', 'Aktif')->values();
        $magangAktifList = $allMagang->where('status_display', 'Aktif')->values();
        $wirausahaAktifList = $allWirausaha->where('status_display', 'Aktif')->values();

        $kuliah = $kuliahAktifList->first();
        $magang = $magangAktifList->first();
        $wirausaha = $wirausahaAktifList->first();

        $history = collect();
        foreach ($bekerjaNonaktif->merge($bekerjaAktif->slice(1)) as $item) {
            $item->status_type = 'Bekerja';
            $history->push($item);
        }
        foreach ($allKuliah->where('status_display', 'Nonaktif')->merge($kuliahAktifList->slice(1)) as $item) {
            $item->status_type = 'Kuliah';
            $history->push($item);
        }
        foreach ($allMagang->where('status_display', 'Nonaktif')->merge($magangAktifList->slice(1)) as $item) {
            $item->status_type = 'Magang';
            $history->push($item);
        }
        foreach ($allWirausaha->where('status_display', 'Nonaktif')->merge($wirausahaAktifList->slice(1)) as $item) {
            $item->status_type = 'Wirausaha';
            $history->push($item);
        }

        $statusList = [];
        if ($bekerjaTerbaru) {
            $statusList[] = 'Bekerja';
        }
        if ($kuliah) {
            $statusList[] = 'Kuliah';
        }
        if ($magang) {
            $statusList[] = 'Magang';
        }
        if ($wirausaha) {
            $statusList[] = 'Wirausaha';
        }
        if (empty($statusList)) {
            $belumAktif = KuesionerBelum::query()
                ->join('tb_kuesioner', 'tb_kuesioner.id_kuesioner', '=', 'tb_kuesioner_belum.id_kuesioner')
                ->where('tb_kuesioner.id_profile', $profile->id_profile)
                ->where('tb_kuesioner.status_display', 'Aktif')
                ->exists();
            if ($belumAktif) {
                $statusList[] = 'Belum Bekerja/Kuliah';
            }
        }

        return view('alumni.profile', [
            'profile' => $profile,
            'bekerja_terbaru' => $bekerjaTerbaru,
            'pengalaman_kerja' => $history->all(),
            'id_kuesioner_bekerja_terbaru' => $bekerjaTerbaru?->id_kuesioner,
            'bekerja' => null,
            'kuliah' => $kuliah,
            'magang' => $magang,
            'wirausaha' => $wirausaha,
            'id_kuesioner_bekerja' => $bekerjaTerbaru?->id_kuesioner,
            'id_kuesioner_kuliah' => $kuliah?->id_kuesioner,
            'id_kuesioner_magang' => $magang?->id_kuesioner,
            'id_kuesioner_wirausaha' => $wirausaha?->id_kuesioner,
            'status_list' => $statusList,
        ]);
    }

    public function edit(): View
    {
        $user = Auth::user();
        $profile = Profile::with(['login', 'jurusan', 'angkatan'])
            ->where('id_login', $user->id_login)
            ->first();

        return view('alumni.profile-edit', [
            'profile' => $profile,
            'jurusan' => Jurusan::orderBy('nama_jurusan')->get(),
            'angkatan' => Angkatan::orderBy('nomor_angkatan')->get(),
        ]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = Auth::user();
        $data = $request->validated();

        DB::transaction(function () use ($user, $data): void {
            $user->update(['nama' => $data['nama']]);

            Profile::updateOrCreate(
                ['id_login' => $user->id_login],
                [
                    'gender' => $data['gender'],
                    'id_jurusan' => $data['id_jurusan'],
                    'id_angkatan' => $data['id_angkatan'],
                    'nisn' => $data['nisn'],
                    'no_hp' => $data['no_hp'],
                ]
            );
        });

        return redirect()->route('alumni.profile.detail')->with('success', 'Profil berhasil diperbarui');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'password.min' => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        if (! Hash::check($validated['current_password'], $user->password)) {
            return back()->with('error', 'Password lama tidak sesuai.');
        }

        $user->update(['password' => $validated['password']]);

        return redirect()->route('alumni.profile.detail')->with('success', 'Password berhasil diperbarui.');
    }
}
