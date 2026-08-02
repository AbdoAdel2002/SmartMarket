@extends('layouts.store')

@section('title', app()->getLocale() === 'en' ? 'Order Confirmed - MarketHub' : 'تم تأكيد الطلب - MarketHub')

@section('content')
@php
    $t = fn (string $ar, string $en) => app()->getLocale() === 'en' ? $en : $ar;
@endphp
<div class="container-xl">
    <article class="surface-card" style="padding:1.3rem;">
        <div style="display:flex;align-items:center;gap:0.7rem;">
            <span style="font-size:1.5rem;color:var(--success);"><i class="bi bi-patch-check-fill"></i></span>
            <div>
                <h2 style="margin:0;">{{ $t('تم تأكيد الطلب', 'Order Confirmed') }}</h2>
                <p class="meta-note" style="margin:0.2rem 0 0;">{{ $t('شكرًا لك، تم تنفيذ طلبك بنجاح.', 'Thank you! Your order has been placed successfully.') }}</p>
            </div>
        </div>

        {{-- Payment Error --}}
        @if(session('payment_error'))
        <div style="margin-top:1rem;padding:1rem 1.2rem;background:#fee2e2;border:1.5px solid #fca5a5;border-radius:10px;color:#991b1b;font-weight:600;font-size:0.95rem;">
            ⚠️ {{ session('payment_error') }}
        </div>
        @endif

        <div class="grid-2" style="margin-top:1rem;">
            <section class="surface-card" style="padding:1rem;">
                <h3 style="margin-top:0;font-size:1rem;">{{ $t('تفاصيل الطلب', 'Order Details') }}</h3>
                <div class="meta-note">{{ $t('رقم الطلب', 'Order Number') }}</div>
                <strong>{{ $order->order_number ?? ('#'.$order->id) }}</strong>
                <div class="meta-note" style="margin-top:0.6rem;">{{ $t('الحالة', 'Status') }}</div>
                <span class="status-pill {{ $order->status }}">{{ \App\Models\Order::statusLabel($order->status) }}</span>
                <div class="meta-note" style="margin-top:0.6rem;">{{ $t('تاريخ الإنشاء', 'Placed On') }}</div>
                <strong>{{ $order->created_at->format('M d, Y h:i A') }}</strong>
            </section>

            <section class="surface-card" style="padding:1rem;">
                <h3 style="margin-top:0;font-size:1rem;">{{ $t('ملخص الفاتورة', 'Billing Summary') }}</h3>
                <div style="display:grid;gap:0.45rem;">
                    <div style="display:flex;justify-content:space-between;"><span class="meta-note">{{ $t('الإجمالي الفرعي', 'Subtotal') }}</span><strong>{{ \App\Support\Money::egp((float) $order->subtotal) }}</strong></div>
                    <div style="display:flex;justify-content:space-between;"><span class="meta-note">{{ $t('الشحن', 'Shipping') }}</span><strong>{{ \App\Support\Money::egp((float) $order->shipping_amount) }}</strong></div>
                    <div style="display:flex;justify-content:space-between;"><span class="meta-note">{{ $t('الضريبة', 'Tax') }}</span><strong>{{ \App\Support\Money::egp((float) $order->tax_amount) }}</strong></div>
                    <div style="display:flex;justify-content:space-between;font-size:1.02rem;"><span>{{ $t('الإجمالي', 'Total') }}</span><strong>{{ \App\Support\Money::egp((float) $order->total_amount) }}</strong></div>
                </div>
            </section>
        </div>

        <section class="surface-card" style="padding:1rem;margin-top:1rem;">
            <h3 style="margin-top:0;font-size:1rem;">{{ $t('المنتجات المشتراة', 'Purchased Items') }}</h3>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>{{ $t('المنتج', 'Product') }}</th>
                            <th>{{ $t('الكمية', 'Quantity') }}</th>
                            <th>{{ $t('السعر', 'Price') }}</th>
                            <th>{{ $t('الإجمالي', 'Total') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td>{{ $item->product_name ?: $item->product?->display_name }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ \App\Support\Money::egp((float) $item->price) }}</td>
                                <td>{{ \App\Support\Money::egp((float) ($item->price * $item->quantity)) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Pay Now button for card payments --}}
        @if(in_array($order->payment_method, ['card', 'credit_card', 'online_card']) && $order->payment_status === 'pending')
        <div style="margin-top:1rem;padding:1.2rem;background:linear-gradient(135deg,#1b4acb15,#1b4acb08);border:2px solid #1b4acb40;border-radius:12px;text-align:center;">
            <p style="margin:0 0 0.8rem;font-weight:600;color:#1b4acb;font-size:1rem;">
                {{ $t('أكمل عملية الدفع بالبطاقة', 'Complete your card payment') }}
            </p>
            <a href="{{ route('payment.pay', $order) }}"
               style="display:inline-block;background:linear-gradient(135deg,#1b4acb,#163da5);color:#fff;padding:0.9rem 2.5rem;border-radius:10px;font-weight:700;font-size:1rem;text-decoration:none;box-shadow:0 4px 15px rgba(27,74,203,0.4);transition:all 0.2s;">
                💳 {{ $t('ادفع دلوقتي', 'Pay Now') }} — {{ \App\Support\Money::egp((float) $order->total_amount) }}
            </a>
            <p style="margin:0.6rem 0 0;font-size:0.8rem;color:#718096;">
                {{ $t('ستُحوَّل إلى بوابة الدفع الآمنة', 'You will be redirected to the secure payment gateway') }}
            </p>
        </div>
        @endif

        <div style="display:flex;gap:0.6rem;flex-wrap:wrap;margin-top:1rem;">
            <a href="{{ route('account.orders.show', $order) }}" class="btn-primary-brand">{{ $t('عرض الطلب كاملًا', 'View Full Order') }}</a>
            <a href="{{ route('shop.index') }}" class="btn-outline-brand">{{ $t('متابعة التسوق', 'Continue Shopping') }}</a>
        </div>
    </article>
</div>
@endsection

