<?php

namespace App\Http\Controllers;

use App\Mail\ResetPasswordOtpMail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    public function showForgotForm(): View
    {
        return view('auth.forgot-password');
    }

    public function sendOtp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $email = strtolower(trim($validated['email']));
        $user = User::where('email', $email)->first();

        if ($user && $user->status && $user->role === 'alumni') {
            $otp = (string) random_int(100000, 999999);

            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $email],
                ['token' => Hash::make($otp), 'created_at' => now()]
            );

            Mail::to($user->email)->send(new ResetPasswordOtpMail($otp, $user->nama));
        }

        return redirect()->route('password.reset', ['email' => $email])
            ->with('r_success', 'Jika email terdaftar dan aktif, kode OTP 6 digit telah dikirim ke email Anda.');
    }

    public function showResetForm(Request $request): View
    {
        return view('auth.reset-password', [
            'email' => old('email', $request->query('email', '')),
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'otp' => ['required', 'digits:6'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'otp.digits' => 'Kode OTP harus terdiri dari 6 angka.',
            'password.min' => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $email = strtolower(trim($validated['email']));
        $record = DB::table('password_reset_tokens')->where('email', $email)->first();

        if (! $record || ! Hash::check($validated['otp'], $record->token)) {
            return back()->withInput(['email' => $email])->with('error', 'Kode OTP tidak valid atau sudah digunakan.');
        }

        if (Carbon::parse($record->created_at)->lt(now()->subMinutes(15))) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();

            return back()->withInput(['email' => $email])->with('error', 'Kode OTP sudah kedaluwarsa. Silakan minta kode baru.');
        }

        $user = User::where('email', $email)->first();
        if (! $user) {
            return back()->withInput(['email' => $email])->with('error', 'Akun tidak ditemukan.');
        }

        $user->update(['password' => $validated['password']]);
        DB::table('password_reset_tokens')->where('email', $email)->delete();

        return redirect()->route('login')
            ->with('r_success', 'Password berhasil diperbarui. Silakan login dengan password baru Anda.');
    }
}
