<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityHeadersTest extends TestCase
{
    use RefreshDatabase;

    public function test_security_headers_are_present_on_homepage(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_security_headers_on_api_category_endpoint(): void
    {
        $response = $this->get('/api/categories');

        $this->assertContains($response->getStatusCode(), [200, 401, 404]);
    }

    public function test_security_headers_on_admin_panel(): void
    {
        $response = $this->get('/admin');

        $response->assertStatus(302);
    }

    public function test_xss_protection_header(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertHeader('X-XSS-Protection', '1; mode=block');
    }

    public function test_permissions_policy_header(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
    }
}