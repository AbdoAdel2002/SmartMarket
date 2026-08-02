@extends('layouts.admin')

@section('title', app()->getLocale() === 'en' ? 'Manage Orders - MarketHub Admin' : 'إدارة الطلبات - MarketHub Admin')

@section('content')
@php
    $t = fn (string $ar, string $en) => app()->getLocale() === 'en' ? $en : $ar;
@endphp
<div class="section-head">
    <div>
        <h2>{{ $t('الطلبات', 'Orders') }}</h2>
        <p>{{ $t('تابع دورة تنفيذ الطلب وحالة الدفع ونشاط العملاء.', 'Track fulfillment lifecycle, payment status, and customer activity.') }}</p>
    </div>
</div>

<section class="surface-card" style="padding:1rem;margin-bottom:1rem;">
    <form action="{{ route('legacy-admin.orders.index') }}" method="GET" class="grid-3">
        <div>
            <label class="label" for="q">{{ $t('بحث', 'Search') }}</label>
            <input id="q" type="search" name="q" class="field" value="{{ request('q') }}" placeholder="{{ $t('رقم الطلب أو اسم العميل أو البريد', 'Order #, customer name, email') }}">
        </div>
        <div>
            <label class="label" for="status">{{ $t('الحالة', 'Status') }}</label>
            <select id="status" name="status" class="select">
                <option value="">{{ $t('كل الحالات', 'All statuses') }}</option>
                @foreach($statuses as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ \App\Models\Order::statusLabel($status) }}</option>
                @endforeach
            </select>
        </div>
        <div style="display:flex;align-items:flex-end;gap:0.45rem;">
            <button class="btn-primary-brand" style="flex:1;">{{ $t('تصفية', 'Filter') }}</button>
            <a href="{{ route('legacy-admin.orders.index') }}" class="btn-muted-brand">{{ $t('إعادة ضبط', 'Reset') }}</a>
        </div>
    </form>
</section>

<section class="surface-card" style="padding:1rem;">
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>{{ $t('الطلب', 'Order') }}</th>
                    <th>{{ $t('العميل', 'Customer') }}</th>
                    <th>{{ $t('التاريخ', 'Date') }}</th>
                    <th>{{ $t('العناصر', 'Items') }}</th>
                    <th>{{ $t('الإجمالي', 'Total') }}</th>
                    <th>{{ $t('الدفع', 'Payment') }}</th>
                    <th>{{ $t('الحالة', 'Status') }}</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>{{ $order->order_number ?? ('#'.$order->id) }}</td>
                        <td>
                            {{ $order->user->name ?? $t('مستخدم محذوف', 'Deleted user') }}
                            <div class="meta-note">{{ $order->user->email ?? '-' }}</div>
                        </td>
                        <td>{{ $order->created_at->format('M d, Y') }}</td>
                        <td>{{ $order->items->count() }}</td>
                        <td>{{ \App\Support\Money::egp((float) $order->total_amount) }}</td>
                        <td><span class="status-pill {{ $order->payment_status }}">{{ \App\Models\Order::paymentStatusLabel($order->payment_status) }}</span></td>
                        <td><span class="status-pill {{ $order->status }}">{{ \App\Models\Order::statusLabel($order->status) }}</span></td>
                        <td><a href="{{ route('legacy-admin.orders.show', $order) }}" style="color:var(--brand-primary);font-weight:700;">{{ $t('التفاصيل', 'Details') }}</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8">{{ $t('لا توجد طلبات.', 'No orders found.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pager">{{ $orders->links() }}</div>
</section>
@endsection

