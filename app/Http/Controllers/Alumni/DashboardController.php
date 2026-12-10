<?php

namespace App\Http\Controllers\Alumni;

use App\Http\Controllers\Controller;
use App\Models\Kuesioner;
use App\Models\Profile;
use Illuminate\Support\Facades\Auth;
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

        return view('alumni.dashboard', [
            'profile' => $profile,
            'kuesioners' => $kuesioners,
            'activeKuesioner' => $activeKuesioner,
            'hasKuesioner' => $kuesioners->isNotEmpty(),
            'totalPartisipan' => Kuesioner::distinct('id_profile')->count('id_profile'),
        ]);
    }
}
