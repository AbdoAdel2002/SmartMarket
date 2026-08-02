<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessOrder;
use App\Models\Order;
use App\Support\QueryHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::query()->with(['user', 'items'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('q')) {
            $search = trim($request->string('q')->value());
            $term = QueryHelper::likeContains($search);

            $query->where(function ($builder) use ($term): void {
                $builder->where('order_number', 'like', $term)
                    ->orWhereHas('user', fn ($userQuery) => $userQuery
                        ->where('name', 'like', $term)
                        ->orWhere('email', 'like', $term));
            });
        }

        $orders = $query->paginate(15)->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'statuses' => Order::statusOptions(),
        ]);
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'items.product', 'shippingAddress', 'billingAddress']);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(Order::statusOptions())],
            'payment_status' => ['required', Rule::in(['pending', 'paid', 'failed'])],
        ]);

        $oldStatus = $order->status;
        $oldPaymentStatus = $order->payment_status;

        $order->update($validated);

        ProcessOrder::dispatch($order, $oldStatus, $validated['status']);

        if ($oldPaymentStatus !== $validated['payment_status'] && $validated['payment_status'] === 'paid') {
            ProcessOrder::dispatch($order, $oldPaymentStatus, $validated['payment_status']);
        }

        return back()->with('success', app()->getLocale() === 'en'
            ? 'Order status updated.'
            : 'تم تحديث حالة الطلب.');
    }
}
