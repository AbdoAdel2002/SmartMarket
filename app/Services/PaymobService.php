<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaymobService
{
    private string $baseUrl = 'https://accept.paymob.com/api';
    private string $apiKey;
    private string $integrationId;
    private string $iframeId;

    public function __construct()
    {
        $this->apiKey        = config('services.paymob.api_key', '');
        $this->integrationId = config('services.paymob.integration_id', '');
        $this->iframeId      = config('services.paymob.iframe_id', '');
    }

    /**
     * Full flow: Authenticate → Create Order → Get Payment Key → Return iframe URL
     */
    public function initiatePayment(Order $order): string
    {
        $token       = $this->authenticate();
        $paymobOrder = $this->createOrder($token, $order);
        $paymentKey  = $this->getPaymentKey($token, $paymobOrder['id'], $order);

        return "https://accept.paymob.com/api/acceptance/iframes/{$this->iframeId}?payment_token={$paymentKey}";
    }

    // ── Step 1: Authenticate ──────────────────────────────────────────────
    private function authenticate(): string
    {
        $response = Http::post("{$this->baseUrl}/auth/tokens", [
            'api_key' => $this->apiKey,
        ]);

        if (! $response->successful()) {
            Log::error('Paymob auth failed', ['status' => $response->status(), 'body' => $response->body()]);
            throw new \RuntimeException('PayMob authentication failed: ' . $response->body());
        }

        return $response->json('token');
    }

    // ── Step 2: Create Paymob Order ───────────────────────────────────────
    private function createOrder(string $token, Order $order): array
    {
        $amountCents = (int) round($order->total_amount * 100);
        // Append timestamp to make merchant_order_id unique per attempt
        $uniqueOrderId = $order->order_number . '-' . time();

        $response = Http::post("{$this->baseUrl}/ecommerce/orders", [
                'auth_token'        => $token,
                'delivery_needed'   => false,
                'amount_cents'      => $amountCents,
                'currency'          => 'EGP',
                'merchant_order_id' => $uniqueOrderId,
                'items'             => $order->items->map(fn ($item) => [
                    'name'         => $item->product_name,
                    'amount_cents' => (int) round($item->price * 100),
                    'description'  => $item->product_sku ?? 'N/A',
                    'quantity'     => $item->quantity,
                ])->toArray(),
            ]);

        if (! $response->successful()) {
            Log::error('Paymob createOrder failed', ['status' => $response->status(), 'body' => $response->body()]);
            throw new \RuntimeException('PayMob createOrder failed: ' . $response->body());
        }

        return $response->json();
    }

    // ── Step 3: Get Payment Key ───────────────────────────────────────────
    private function getPaymentKey(string $token, int $paymobOrderId, Order $order): string
    {
        $user    = $order->user;
        $address = $order->shippingAddress;

        $response = Http::post("{$this->baseUrl}/acceptance/payment_keys", [
                'auth_token'      => $token,
                'amount_cents'    => (int) round($order->total_amount * 100),
                'expiration'      => 3600,
                'order_id'        => $paymobOrderId,
                'billing_data'    => [
                    'apartment'       => 'NA',
                    'email'           => $user->email,
                    'floor'           => 'NA',
                    'first_name'      => explode(' ', $user->name)[0] ?? $user->name,
                    'last_name'       => explode(' ', $user->name, 2)[1] ?? 'NA',
                    'street'          => $address?->address_line_1 ?? 'NA',
                    'building'        => 'NA',
                    'phone_number'    => $user->phone ?? '+201000000000',
                    'shipping_method' => 'PKG',
                    'postal_code'     => $address?->postal_code ?? '00000',
                    'city'            => $address?->city ?? 'Cairo',
                    'country'         => $address?->country ?? 'EG',
                    'state'           => $address?->state ?? 'Cairo',
                ],
                'currency'        => 'EGP',
                'integration_id'  => (int) $this->integrationId,
            ])->throw();

        return $response->json('token');
    }
}
