<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function download(Request $request, Order $order)
    {
        $user = $request->user();
        abort_unless($user && $user instanceof User, 401);

        $order = Order::withoutGlobalScopes()->find($order->id);
        abort_unless($order, 403);

        // Admin has full access to all orders
        if ($user->role === 'admin') {
            abort_unless($order->payment_status === 'paid', 403);
        } elseif ($user->role === 'manager') {
            abort_unless($order->branch_id === $user->branch_id, 403);
            abort_unless($order->payment_status === 'paid', 403);
        } else {
            abort_unless($order->user_id === $user->id, 403);
            abort_unless($order->payment_status === 'paid', 403);
        }

        $order->load('items.product');

        $pdf = Pdf::loadView('pdf.invoice', [
            'order' => $order,
            'invoice_date' => now(),
        ]);

        return $pdf->download("invoice-{$order->order_number}.pdf");
    }
}