<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->role === 'alumni') {
            return redirect()->route('alumni.dashboard');
        }

        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $user = User::where('email', $request->validated('email'))->first();

        if (! $user || ! Hash::check($request->validated('password'), $user->password)) {
            return redirect()->route('login')->with('error', 'Email atau password salah!');
        }

        if (! $user->status) {
            return redirect()->route('login')->with('error', 'Akun Anda belum aktif atau dinonaktifkan.');
        }

        if ($user->role !== 'alumni') {
            return redirect()->route('login')->with('error', 'Anda tidak memiliki akses alumni. Gunakan halaman login admin untuk akun admin.');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('alumni.dashboard')->with('success', 'Login berhasil, selamat datang alumni');
    }

    public function showAdminLogin(): View|RedirectResponse
    {
        if (Auth::check() && in_array(Auth::user()->role, ['admin', 'kepsek'], true)) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.login-admin');
    }

    public function adminLogin(LoginRequest $request): RedirectResponse
    {
        $user = User::where('email', $request->validated('email'))->first();

        if (! $user || ! Hash::check($request->validated('password'), $user->password)) {
            return redirect()->route('admin.login')->with('error', 'Email atau password salah!');
        }

        if (! $user->status) {
            return redirect()->route('admin.login')->with('error', 'Akun Anda belum aktif atau dinonaktifkan.');
        }

        if (! in_array($user->role, ['admin', 'kepsek'], true)) {
            return redirect()->route('admin.login')->with('error', 'Anda tidak memiliki akses admin. Gunakan halaman login alumni untuk akun alumni.');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard')->with('success', 'Login berhasil, selamat datang admin');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated): void {
            $user = User::create([
                'nama' => $validated['nama'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => 'alumni',
                'status' => false,
            ]);

            Profile::create([
                'id_login' => $user->id_login,
                'nisn' => $validated['nisn'],
                'gender' => 'L',
            ]);
        });

        return redirect()->route('login')->with('r_success', 'Registrasi berhasil! Akun Anda menunggu persetujuan Admin sebelum dapat login.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
