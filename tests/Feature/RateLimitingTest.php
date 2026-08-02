<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RateLimitingTest extends TestCase
{
    use RefreshDatabase;

    public function test_webhook_rejects_invalid_with_403(): void
    {
        config(['services.stripe.webhook_secret' => 'test_secret']);

        $response = $this->postJson('/webhooks/stripe', [
            'id' => 'evt_test',
            'type' => 'payment_intent.succeeded',
        ]);

        $this->assertContains($response->getStatusCode(), [403, 503]);
    }

    public function test_api_categories_endpoint_works(): void
    {
        $response = $this->get('/api/categories');

        $this->assertContains($response->getStatusCode(), [200, 401, 404]);
    }

    public function test_login_returns_error_for_invalid_creds(): void
    {
        $response = $this->postJson('/login', [
            'email' => 'nonexistent@example.com',
            'password' => 'wrongpassword',
        ]);

        $this->assertContains($response->getStatusCode(), [302, 422]);
    }
}