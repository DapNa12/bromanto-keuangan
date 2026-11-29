<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityHeadersTest extends TestCase
{
    use RefreshDatabase;

    public function test_security_headers_are_present()
    {
        $response = $this->get('/login');

        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy', 'geolocation=(), microphone=(), camera=()');
    }

    public function test_login_page_uses_compiled_assets_not_cdn()
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertDontSee('cdn.tailwindcss.com', false);
        $response->assertSee('/build/assets/', false);
    }

    public function test_dashboard_uses_compiled_assets_not_cdn()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertDontSee('cdn.tailwindcss.com', false);
        $response->assertDontSee('cdn.jsdelivr.net', false);
        $response->assertSee('/build/assets/', false);
    }
}
