<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\CreatesTracerSchema;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use CreatesTracerSchema;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpTracerSchema();
    }

    public function test_landing_page_renders_for_guests(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('TRACER STUDY');
        $response->assertSee('SMK MITRA INDUSTRI MM2100');
        $response->assertSee('Login Admin');
        $response->assertSee('Login Alumni');
    }

    public function test_landing_page_shows_dashboard_link_for_authenticated_alumni(): void
    {
        $user = User::create([
            'email' => 'alumni@example.com',
            'password' => Hash::make('secret123'),
            'nama' => 'Alumni Test',
            'role' => 'alumni',
            'status' => true,
        ]);

        $response = $this->actingAs($user)->get('/');

        $response->assertStatus(200);
        $response->assertSee('Ke Halaman alumni');
        $response->assertSee('Logout');
    }
}
