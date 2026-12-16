<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\CreatesTracerSchema;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use CreatesTracerSchema;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpTracerSchema();
    }

    public function test_alumni_can_login_and_access_alumni_dashboard(): void
    {
        User::create([
            'email' => 'alumni@example.com',
            'password' => Hash::make('password123'),
            'nama' => 'Alumni Aktif',
            'role' => 'alumni',
            'status' => true,
        ]);

        $response = $this->post('/auth/login', [
            'email' => 'alumni@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('alumni.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_inactive_user_cannot_login(): void
    {
        User::create([
            'email' => 'inactive@example.com',
            'password' => Hash::make('password123'),
            'nama' => 'Alumni Nonaktif',
            'role' => 'alumni',
            'status' => false,
        ]);

        $response = $this->post('/auth/login', [
            'email' => 'inactive@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('error');
        $this->assertGuest();
    }

    public function test_admin_can_login_via_admin_route_and_alumni_cannot_access_admin(): void
    {
        $admin = User::create([
            'email' => 'admin@example.com',
            'password' => Hash::make('admin123'),
            'nama' => 'Administrator',
            'role' => 'admin',
            'status' => true,
        ]);

        $alumni = User::create([
            'email' => 'alumni2@example.com',
            'password' => Hash::make('password123'),
            'nama' => 'Alumni 2',
            'role' => 'alumni',
            'status' => true,
        ]);

        $this->post('/auth/admin', [
            'email' => 'admin@example.com',
            'password' => 'admin123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->post('/auth/logout')->assertRedirect(route('login'));
        $this->assertGuest();

        $this->actingAs($alumni)->get('/admin')->assertStatus(403);
        $this->actingAs($admin)->get('/admin')->assertStatus(200);
    }

    public function test_register_creates_tb_login_and_tb_profile(): void
    {
        $response = $this->post('/auth/register', [
            'nama' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'nisn' => '0071234567',
            'password' => 'rahasia123',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseHas('tb_login', [
            'email' => 'budi@example.com',
            'role' => 'alumni',
            'status' => 0,
        ]);
        $this->assertDatabaseHas('tb_profile', [
            'nisn' => '0071234567',
        ]);
    }

    public function test_register_rejects_duplicate_or_invalid_nisn(): void
    {
        $this->post('/auth/register', [
            'nama' => 'Budi Satu',
            'email' => 'budi1@example.com',
            'nisn' => '0071234567',
            'password' => 'rahasia123',
        ])->assertRedirect(route('login'));

        // Same NISN with different email (even with whitespace) must fail
        $this->post('/auth/register', [
            'nama' => 'Budi Dua',
            'email' => 'budi2@example.com',
            'nisn' => ' 0071234567 ',
            'password' => 'rahasia123',
        ])->assertSessionHasErrors('nisn');

        $this->assertDatabaseMissing('tb_login', [
            'email' => 'budi2@example.com',
        ]);

        // Non-10-digit NISN must fail
        $this->post('/auth/register', [
            'nama' => 'Budi Pendek',
            'email' => 'budi3@example.com',
            'nisn' => '12345',
            'password' => 'rahasia123',
        ])->assertSessionHasErrors('nisn');
    }

    public function test_login_endpoint_is_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/auth/login', [
                'email' => 'ratelimit@example.com',
                'password' => 'wrong',
            ])->assertRedirect(route('login'));
        }

        $this->post('/auth/login', [
            'email' => 'ratelimit@example.com',
            'password' => 'wrong',
        ])->assertStatus(429);
    }
}
