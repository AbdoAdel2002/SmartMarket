<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Order;
use App\Models\User;
use App\Models\WebhookLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebhookSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.stripe.webhook_secret' => 'test_stripe_secret']);
        config(['services.paymob.secret' => 'test_paymob_secret']);
        Branch::factory()->create();
    }

    public function test_stripe_webhook_rejects_missing_secret(): void
    {
        config(['services.stripe.webhook_secret' => null]);
        $payload = json_encode([
            'id' => 'evt_test_789',
            'type' => 'payment_intent.succeeded',
        ]);

        $response = $this->call('POST', '/webhooks/stripe', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], $payload);

        $response->assertStatus(503);
    }

    public function test_paymob_webhook_rejects_invalid_hmac(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->for($user, 'user')->create(['order_number' => 'ORD-PAY-001']);
        $payload = json_encode([
            'id' => 'paymob_test_1',
            'order_id' => 'ORD-PAY-001',
            'amount' => 100,
        ]);

        $server = ['CONTENT_TYPE' => 'application/json', 'HTTP_Paymob-Signature' => 'invalid_hmac'];
        $response = $this->call('POST', '/webhooks/paymob', [], [], [], $server, $payload);

        $response->assertStatus(403);
    }

    public function test_paymob_webhook_rejects_missing_hmac(): void
    {
        $payload = json_encode([
            'id' => 'paymob_test_2',
            'order_id' => 'ORD-PAY-002',
        ]);

        $response = $this->call('POST', '/webhooks/paymob', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], $payload);

        $response->assertStatus(403);
    }

    public function test_paymob_webhook_rejects_empty_secret(): void
    {
        config(['services.paymob.secret' => null]);
        $payload = json_encode([
            'id' => 'paymob_test_3',
            'order_id' => 'ORD-PAY-003',
        ]);

        $response = $this->call('POST', '/webhooks/paymob', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], $payload);

        $response->assertStatus(403);
    }

    public function test_paymob_webhook_accepts_valid_hmac(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->for($user, 'user')->create(['order_number' => 'ORD-PAY-004']);
        $data = [
            'id' => 'paymob_valid_1',
            'order_id' => 'ORD-PAY-004',
            'amount' => 250,
        ];
        $payload = json_encode($data);
        $secret = 'test_paymob_secret';
        ksort($data);
        $sortedString = collect($data)->map(fn ($v, $k) => "{$k}={$v}")->implode('&');
        $hmac = hash_hmac('sha256', $sortedString, $secret);

        $server = ['CONTENT_TYPE' => 'application/json', 'HTTP_Paymob-Signature' => $hmac];
        $response = $this->call('POST', '/webhooks/paymob', [], [], [], $server, $payload);

        $response->assertStatus(200);
        $this->assertDatabaseHas('orders', [
            'order_number' => 'ORD-PAY-004',
            'payment_status' => 'paid',
        ]);
    }

    public function test_paymob_webhook_rejects_missing_order_id(): void
    {
        $data = ['id' => 'paymob_no_order'];
        $payload = json_encode($data);
        $secret = 'test_paymob_secret';
        $hmac = hash_hmac('sha256', '{"id":"paymob_no_order"}', $secret);

        $server = ['CONTENT_TYPE' => 'application/json', 'HTTP_Paymob-Signature' => $hmac];
        $response = $this->call('POST', '/webhooks/paymob', [], [], [], $server, $payload);

        $response->assertStatus(400);
    }

    public function test_paymob_webhook_idempotency_prevents_duplicate(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->for($user, 'user')->create(['order_number' => 'ORD-PAY-005']);
        WebhookLog::create([
            'provider' => 'paymob',
            'event_id' => 'paymob_dup',
            'payload' => '{}',
            'status' => 'processed',
        ]);
        $data = [
            'id' => 'paymob_dup',
            'order_id' => 'ORD-PAY-005',
        ];
        $payload = json_encode($data);
        $secret = 'test_paymob_secret';
        $hmac = hash_hmac('sha256', '{"id":"paymob_dup","order_id":"ORD-PAY-005"}', $secret);

        $server = ['CONTENT_TYPE' => 'application/json', 'HTTP_Paymob-Signature' => $hmac];
        $response = $this->call('POST', '/webhooks/paymob', [], [], [], $server, $payload);

        $response->assertStatus(200);
    }
}