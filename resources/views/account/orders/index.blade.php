@extends('layouts.store')

@section('title', app()->getLocale() === 'en' ? 'My Orders - MarketHub' : 'طلباتي - MarketHub')

@section('content')
@php
    $t = fn (string $ar, string $en) => app()->getLocale() === 'en' ? $en : $ar;
@endphp
<div class="container-xl">
    <div class="section-head">
        <div>
            <h2>{{ $t('سجل الطلبات', 'Order History') }}</h2>
            <p>{{ $t('تابع كل طلباتك وراجع تفاصيل الشراء.', 'Track all your orders and review purchase details.') }}</p>
        </div>
    </div>

    <div class="account-grid">
        <aside class="side-nav">
            <a href="{{ route('account.index') }}"><i class="bi bi-person"></i> {{ $t('الملف الشخصي', 'Profile') }}</a>
            <a href="{{ route('account.orders.index') }}" class="active"><i class="bi bi-bag"></i> {{ $t('الطلبات', 'Orders') }}</a>
            <a href="{{ route('account.wishlist.index') }}"><i class="bi bi-heart"></i> {{ $t('المفضلة', 'Wishlist') }}</a>
            <a href="{{ route('cart.index') }}"><i class="bi bi-cart"></i> {{ $t('السلة', 'Cart') }}</a>
        </aside>

        <section class="surface-card" style="padding:1rem;">
            @if($orders->isEmpty())
                <div class="empty-state">
                    <div class="empty-state-icon"><i class="bi bi-bag"></i></div>
                    <h3 class="empty-state-title">{{ $t('لا توجد طلبات بعد', 'No orders yet') }}</h3>
                    <p class="empty-state-description">{{ $t('لم تكمل أي عملية شراء حتى الآن.', 'You have not completed a purchase yet.') }}</p>
                    <a href="{{ route('shop.index') }}" class="btn-primary-brand empty-state-action">
                        <i class="bi bi-shop"></i> {{ $t('تصفح المنتجات', 'Browse Products') }}
                    </a>
                </div>
            @else
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>{{ $t('الطلب', 'Order') }}</th>
                                <th>{{ $t('التاريخ', 'Date') }}</th>
                                <th>{{ $t('العناصر', 'Items') }}</th>
                                <th>{{ $t('الإجمالي', 'Total') }}</th>
                                <th>{{ $t('الدفع', 'Payment') }}</th>
                                <th>{{ $t('الحالة', 'Status') }}</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                <tr>
                                    <td>{{ $order->order_number ?? ('#'.$order->id) }}</td>
                                    <td>{{ $order->created_at->format('M d, Y') }}</td>
                                    <td>{{ $order->items_count }}</td>
                                    <td>{{ \App\Support\Money::egp((float) $order->total_amount) }}</td>
                                    <td><span class="status-pill {{ $order->payment_status }}">{{ \App\Models\Order::paymentStatusLabel($order->payment_status) }}</span></td>
                                    <td><span class="status-pill {{ $order->status }}">{{ \App\Models\Order::statusLabel($order->status) }}</span></td>
                                    <td><a href="{{ route('account.orders.show', $order) }}" style="color:var(--brand-primary);font-weight:700;">{{ $t('التفاصيل', 'Details') }}</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="pager">{{ $orders->links() }}</div>
            @endif
        </section>
    </div>
</div>
@endsection

