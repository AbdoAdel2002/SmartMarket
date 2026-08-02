<?php

namespace App\Http\Controllers;

use App\Mail\OrderInvoiceMail;
use App\Models\Order;
use App\Services\PaymobService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(private readonly PaymobService $paymob) {}

    // ── Redirect user to Paymob iframe ────────────────────────────────────
    public function pay(Request $request, Order $order): RedirectResponse
    {
        abort_if($order->user_id !== $request->user()->id, 403);
        abort_if($order->payment_status === 'paid', 409, 'Order already paid.');

        try {
            $order->loadMissing(['items.product', 'user', 'shippingAddress']);
            $iframeUrl = $this->paymob->initiatePayment($order);

            return redirect()->away($iframeUrl);

        } catch (\Throwable $e) {
            Log::error('Paymob initiate failed', [
                'order'   => $order->order_number,
                'message' => $e->getMessage(),
            ]);

            return redirect()
                ->route('checkout.success', $order)
                ->with('payment_error', 'Failed to connect to payment gateway. Please try again.');
        }
    }

    // ── Paymob callback after payment (GET redirect) ──────────────────────
    public function callback(Request $request): View|RedirectResponse
    {
        $success     = $request->query('success') === 'true';
        $rawOrderId  = $request->query('merchant_order_id', '');

        // Strip timestamp suffix we append for uniqueness (e.g. "ORD-XXX-1747043074" → "ORD-XXX")
        $orderNumber = preg_replace('/-\d{10}$/', '', $rawOrderId);

        $order = Order::where('order_number', $orderNumber)
            ->with(['items.product', 'user', 'branch', 'shippingAddress'])
            ->first();

        if (! $order) {
            return redirect()->route('home')->with('error', 'Order not found.');
        }

        if ($success && $order->payment_status !== 'paid') {
            $order->update([
                'payment_status' => 'paid',
                'status'         => Order::STATUS_PROCESSING,
            ]);

            // Send invoice email
            $this->sendInvoiceEmail($order);
        }

        return view('checkout.payment-result', [
            'order'   => $order,
            'success' => $success,
        ]);
    }

    // ── Send invoice via email ─────────────────────────────────────────────
    public static function sendInvoiceEmail(Order $order): void
    {
        try {
            $order->loadMissing(['items.product', 'user', 'branch']);

            if ($order->user?->email) {
                Mail::to($order->user->email)
                    ->queue(new OrderInvoiceMail($order));

                Log::info("Invoice email queued for order {$order->order_number}");
            }
        } catch (\Throwable $e) {
            Log::error("Failed to send invoice email for order {$order->order_number}: " . $e->getMessage());
        }
    }
}
