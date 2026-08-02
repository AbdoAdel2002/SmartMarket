<?php

namespace App\Http\Controllers\Api;

use App\Models\Order;
use App\Models\WebhookLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentWebhookController extends ApiController
{
    private const STRIPE_TOLERANCE_SECONDS = 300;

    protected function verifyStripeSignature(string $payload, ?string $sigHeader, string $secret): bool
    {
        if (empty($sigHeader) || empty($secret)) {
            return false;
        }

        $elements = explode(',', $sigHeader);
        $timestamp = null;
        $signatures = [];

        foreach ($elements as $element) {
            $parts = explode('=', $element, 2);
            if (count($parts) !== 2) {
                continue;
            }
            if ($parts[0] === 't') {
                $timestamp = (int) $parts[1];
            } elseif ($parts[0] === 'v1') {
                $signatures[] = $parts[1];
            }
        }

        if ($timestamp === null || empty($signatures)) {
            return false;
        }

        if (abs(time() - $timestamp) > self::STRIPE_TOLERANCE_SECONDS) {
            Log::warning('Stripe webhook rejected: timestamp too old', [
                'timestamp' => $timestamp,
                'age_seconds' => abs(time() - $timestamp),
            ]);
            return false;
        }

        $signedPayload = "{$timestamp}.{$payload}";
        $expected = hash_hmac('sha256', $signedPayload, $secret);

        foreach ($signatures as $signature) {
            if (hash_equals($expected, $signature)) {
                return true;
            }
        }

        return false;
    }

    protected function verifyPaymobSignature(Request $request, array $data): bool
    {
        $secret = config('services.paymob.secret');
        if (empty($secret)) {
            Log::warning('Paymob webhook received but no secret configured');
            return false;
        }

        $providedHmac = $request->header('Paymob-Signature') ?: ($data['hmac'] ?? null);
        if (empty($providedHmac)) {
            return false;
        }

        $sortedData = $this->sortPaymobData($data);
        $computed = hash_hmac('sha256', $sortedData, $secret);

        return hash_equals($computed, $providedHmac);
    }

    protected function sortPaymobData(array $data): string
    {
        unset($data['hmac'], $data['signature']);
        ksort($data);

        return collect($data)->map(fn ($v, $k) => "{$k}={$v}")->implode('&');
    }

    public function handleStripe(Request $request): JsonResponse
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $secret = config('services.stripe.webhook_secret');

        if (empty($secret) || $secret === 'test_secret') {
            WebhookLog::create([
                'provider' => 'stripe',
                'event_id' => null,
                'payload' => $payload,
                'status' => 'failed',
            ]);

            return response()->json(['message' => 'Stripe webhook not configured'], 503);
        }

        if (! $this->verifyStripeSignature($payload, $sigHeader, $secret)) {
            Log::warning('Stripe webhook signature verification failed', [
                'ip' => $request->ip(),
            ]);

            WebhookLog::create([
                'provider' => 'stripe',
                'event_id' => null,
                'payload' => $payload,
                'status' => 'failed',
            ]);

            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $data = json_decode($payload, true);
        $eventId = $data['id'] ?? null;

        if ($eventId && WebhookLog::where('event_id', $eventId)->where('provider', 'stripe')->exists()) {
            return response()->json(['status' => 'already_processed'], 200);
        }

        $orderNumber = data_get($data, 'data.object.metadata.order_number');
        $order = Order::where('order_number', $orderNumber)->first();
        if ($order && $order->payment_status !== 'paid') {
            $order->update(['payment_status' => 'paid']);
            try {
                $order->deductStock();
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error('Stock deduction failed for order ' . $order->order_number . ': ' . $e->getMessage());
            }
            // Send invoice email
            \App\Http\Controllers\PaymentController::sendInvoiceEmail($order);
        }

        WebhookLog::create([
            'provider' => 'stripe',
            'event_id' => $eventId,
            'payload' => $payload,
            'status' => 'processed',
        ]);

        return response()->json(['status' => 'ok']);
    }

    public function handlePaymob(Request $request): JsonResponse
    {
        $payload = $request->getContent();
        $data = json_decode($payload, true) ?: [];

        if (empty($data['obj']['order']['merchant_order_id'])) {
            return response()->json(['message' => 'Missing merchant_order_id'], 400);
        }

        $eventId = $data['obj']['id'] ?? null;

        if ($eventId && WebhookLog::where('event_id', $eventId)->where('provider', 'paymob')->exists()) {
            return response()->json(['status' => 'already_processed'], 200);
        }

        if (! $this->verifyPaymobSignature($request, $data)) {
            Log::warning('Paymob webhook signature verification failed', [
                'ip' => $request->ip(),
            ]);

            WebhookLog::create([
                'provider' => 'paymob',
                'event_id' => $eventId,
                'payload' => $payload,
                'status' => 'failed',
            ]);

            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $rawOrderId = $data['obj']['order']['merchant_order_id'];
        $orderNumber = preg_replace('/-\d{10}$/', '', $rawOrderId);
        
        $order = Order::where('order_number', $orderNumber)->first();
        if ($order && $order->payment_status !== 'paid') {
            $order->update(['payment_status' => 'paid']);
            try {
                $order->deductStock();
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error('Stock deduction failed for order ' . $order->order_number . ': ' . $e->getMessage());
            }
            // Send invoice email
            \App\Http\Controllers\PaymentController::sendInvoiceEmail($order);
        }

        WebhookLog::create([
            'provider' => 'paymob',
            'event_id' => $eventId,
            'payload' => $payload,
            'status' => 'processed',
        ]);

        return response()->json(['status' => 'ok']);
    }
}
