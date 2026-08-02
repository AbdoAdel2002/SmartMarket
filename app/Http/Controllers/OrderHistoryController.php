<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderHistoryController extends Controller
{
    public function index(Request $request): View
    {
        $orders = $request->user()->orders()
            ->withCount('items')
            ->latest()
            ->paginate(12);

        return view('account.orders.index', compact('orders'));
    }

    public function show(Request $request, Order $order): View
    {
        abort_if($order->user_id !== $request->user()->id, 403);

        $order->load(['items.product', 'shippingAddress', 'billingAddress']);

        return view('account.orders.show', compact('order'));
    }

    public function cancel(Request $request, Order $order)
    {
        abort_if($order->user_id !== $request->user()->id, 403);

        if (in_array($order->status, ['cancelled', 'refunded'])) {
            return back()->with('error', app()->getLocale() === 'en' ? 'Order is already cancelled.' : 'الطلب ملغى بالفعل.');
        }

        $penalty = 0;
        // Apply penalty only if shipped or delivered
        if (in_array($order->status, ['shipped', 'delivered'])) {
            $penalty = max((float) $order->shipping_fee, (float) $order->total_amount * 0.05);
            $penalty = round($penalty, 2);
        }

        $refundAmount = max(0, $order->total_amount - $penalty);

        $notes = $order->notes ? $order->notes . "\n" : "";
        $notes .= "Cancelled by user on " . now()->format('Y-m-d H:i') . ".";
        
        if ($penalty > 0) {
            $notes .= " Penalty applied: {$penalty} EGP.";
        }

        if ($order->payment_status === 'paid') {
            $notes .= " Refund amount: {$refundAmount} EGP.";
        }

        $order->update([
            'status' => 'cancelled',
            'notes' => $notes,
        ]);

        $successMsg = app()->getLocale() === 'en' ? "Order cancelled successfully." : "تم إلغاء الطلب بنجاح.";
        if ($penalty > 0) {
            $successMsg .= app()->getLocale() === 'en' 
                ? " A cancellation penalty of {$penalty} EGP was applied."
                : " تم تطبيق غرامة إلغاء بقيمة {$penalty} جنيه.";
        }

        return back()->with('success', $successMsg);
    }
}
