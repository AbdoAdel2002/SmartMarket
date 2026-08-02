<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    /**
     * Export paid orders as CSV for admin users.
     */
    public function ordersCsv(Request $request)
    {
        $user = auth()->user();
        if (! $user || ! method_exists($user, 'isAdmin') || ! $user->isAdmin()) {
            abort(403);
        }

        $filename = 'orders.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        return response()->stream(function () {
            $handle = fopen('php://output', 'w');
            // CSV header
            fputcsv($handle, ['id', 'order_number', 'user_id', 'branch_id', 'total', 'payment_status', 'created_at']);
            // Stream rows in chunks to avoid memory issues
            Order::where('payment_status', 'paid')->orderBy('id')->chunk(1000, function ($orders) use ($handle) {
                foreach ($orders as $order) {
                    fputcsv($handle, [
                        $order->id,
                        $order->order_number,
                        $order->user_id,
                        $order->branch_id ?? '',
                        $order->total,
                        $order->payment_status,
                        $order->created_at,
                    ]);
                }
            });
            fclose($handle);
        }, 200, $headers);
    }
}
