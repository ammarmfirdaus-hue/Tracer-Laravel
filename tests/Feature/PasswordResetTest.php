<?php

namespace Tests\Feature;

use App\Mail\ResetPasswordOtpMail;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\CreatesTracerSchema;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use CreatesTracerSchema;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpTracerSchema();
    }

    public function test_alumni_can_request_otp_and_reset_password(): void
    {
        Mail::fake();

        $user = User::create([
            'email' => 'lupa@test.com',
            'password' => Hash::make('oldpass123'),
            'nama' => 'Alumni Lupa',
            'role' => 'alumni',
            'status' => true,
        ]);

        $this->post('/auth/forgot-password', ['email' => 'lupa@test.com'])
            ->assertRedirect(route('password.reset', ['email' => 'lupa@test.com']));

        $sentOtp = null;
        Mail::assertSent(ResetPasswordOtpMail::class, function (ResetPasswordOtpMail $mail) use (&$sentOtp) {
            $sentOtp = $mail->otp;

            return $mail->hasTo('lupa@test.com');
        });

        $this->assertNotNull($sentOtp);

        // Wrong OTP fails
        $this->post('/auth/reset-password', [
            'email' => 'lupa@test.com',
            'otp' => '000000',
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ])->assertSessionHas('error');

        // Correct OTP succeeds
        $this->post('/auth/reset-password', [
            'email' => 'lupa@test.com',
            'otp' => $sentOtp,
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ])->assertRedirect(route('login'));

        $user->refresh();
        $this->assertTrue(Hash::check('newpass123', $user->password));
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => 'lupa@test.com']);
    }

    public function test_expired_otp_is_rejected(): void
    {
        $user = User::create([
            'email' => 'expired@test.com',
            'password' => Hash::make('oldpass123'),
            'nama' => 'Alumni Expired',
            'role' => 'alumni',
            'status' => true,
        ]);

        DB::table('password_reset_tokens')->insert([
            'email' => 'expired@test.com',
            'token' => Hash::make('123456'),
            'created_at' => now()->subMinutes(20),
        ]);

        $this->post('/auth/reset-password', [
            'email' => 'expired@test.com',
            'otp' => '123456',
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ])->assertSessionHas('error');

        $user->refresh();
        $this->assertTrue(Hash::check('oldpass123', $user->password));
    }

    public function test_alumni_can_change_password_and_admin_can_reset_password(): void
    {
        $admin = User::create([
            'email' => 'admin@test.com',
            'password' => Hash::make('admin123'),
            'nama' => 'Admin',
            'role' => 'admin',
            'status' => true,
        ]);

        $alumni = User::create([
            'email' => 'alumni@test.com',
            'password' => Hash::make('secret123'),
            'nama' => 'Alumni',
            'role' => 'alumni',
            'status' => true,
        ]);

        $profile = Profile::create(['id_login' => $alumni->id_login, 'gender' => 'L']);

        // Alumni changes own password
        $this->actingAs($alumni)->post('/profile/password', [
            'current_password' => 'secret123',
            'password' => 'alumniBaru123',
            'password_confirmation' => 'alumniBaru123',
        ])->assertRedirect(route('alumni.profile.detail'));

        $alumni->refresh();
        $this->assertTrue(Hash::check('alumniBaru123', $alumni->password));

        // Admin resets alumni password
        $this->actingAs($admin)->post('/admin_alumni/reset-password/'.$profile->id_profile)
            ->assertRedirect(route('admin.alumni.index'))
            ->assertSessionHas('success');

        $alumni->refresh();
        $this->assertFalse(Hash::check('alumniBaru123', $alumni->password));
    }
}
