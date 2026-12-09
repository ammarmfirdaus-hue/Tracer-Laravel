<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class SecurityBaselineTest extends TestCase
{
    public function test_security_headers_are_present_on_responses(): void
    {
        $response = $this->get('/up');

        $response->assertStatus(200);
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy', 'geolocation=(), microphone=(), camera=()');
    }

    public function test_rate_limiters_are_registered(): void
    {
        foreach (['auth-strict', 'public-web', 'alumni-actions', 'admin-crud', 'admin-heavy'] as $limiter) {
            $this->assertNotNull(RateLimiter::limiter($limiter), "RateLimiter [{$limiter}] harus terdaftar.");
        }
    }
}
