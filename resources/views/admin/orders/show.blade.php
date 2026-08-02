@extends('layouts.admin')

@section('title', app()->getLocale() === 'en' ? 'Order Details - MarketHub Admin' : 'تفاصيل الطلب - MarketHub Admin')

@section('content')
@php
    $t = fn (string $ar, string $en) => app()->getLocale() === 'en' ? $en : $ar;
@endphp
<div class="section-head">
    <div>
        <h2>{{ $t('الطلب', 'Order') }} {{ $order->order_number ?? ('#'.$order->id) }}</h2>
        <p>{{ $t('العميل:', 'Customer:') }} {{ $order->user->name ?? $t('مستخدم محذوف', 'Deleted user') }} ({{ $order->user->email ?? '-' }})</p>
    </div>
    <a href="{{ route('legacy-admin.orders.index') }}" class="btn-muted-brand">{{ $t('الرجوع للطلبات', 'Back to Orders') }}</a>
</div>

<section class="grid-2">
    <article class="surface-card" style="padding:1rem;">
        <h3 style="margin-top:0;font-size:1rem;">{{ $t('إدارة الحالة', 'Status Management') }}</h3>
        <form action="{{ route('legacy-admin.orders.updateStatus', $order) }}" method="POST" class="grid-2">
            @csrf
            @method('PATCH')
            <div>
                <label class="label" for="status">{{ $t('حالة الطلب', 'Order status') }}</label>
                <select id="status" name="status" class="select">
                    @foreach(\App\Models\Order::statusOptions() as $status)
                        <option value="{{ $status }}" @selected($order->status === $status)>{{ \App\Models\Order::statusLabel($status) }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="label" for="payment_status">{{ $t('حالة الدفع', 'Payment status') }}</label>
                <select id="payment_status" name="payment_status" class="select">
                    @foreach(['pending', 'paid', 'failed'] as $paymentStatus)
                        <option value="{{ $paymentStatus }}" @selected($order->payment_status === $paymentStatus)>{{ \App\Models\Order::paymentStatusLabel($paymentStatus) }}</option>
                    @endforeach
                </select>
            </div>

            <div style="grid-column:1/-1;">
                <button class="btn-primary-brand">{{ $t('حفظ الحالة', 'Save Status') }}</button>
            </div>
        </form>
    </article>

    <article class="surface-card" style="padding:1rem;">
        <h3 style="margin-top:0;font-size:1rem;">{{ $t('الملخص المالي', 'Financial Breakdown') }}</h3>
        <div style="display:grid;gap:0.45rem;">
            <div style="display:flex;justify-content:space-between;"><span class="meta-note">{{ $t('الإجمالي الفرعي', 'Subtotal') }}</span><strong>{{ \App\Support\Money::egp((float) $order->subtotal) }}</strong></div>
            <div style="display:flex;justify-content:space-between;"><span class="meta-note">{{ $t('الشحن', 'Shipping') }}</span><strong>{{ \App\Support\Money::egp((float) $order->shipping_amount) }}</strong></div>
            <div style="display:flex;justify-content:space-between;"><span class="meta-note">{{ $t('الضريبة', 'Tax') }}</span><strong>{{ \App\Support\Money::egp((float) $order->tax_amount) }}</strong></div>
            <div style="display:flex;justify-content:space-between;"><span class="meta-note">{{ $t('الخصم', 'Discount') }}</span><strong>{{ \App\Support\Money::egp((float) $order->discount_amount) }}</strong></div>
            <div style="display:flex;justify-content:space-between;font-size:1.05rem;"><span>{{ $t('الإجمالي', 'Total') }}</span><strong>{{ \App\Support\Money::egp((float) $order->total_amount) }}</strong></div>
        </div>

        <hr style="border:none;border-top:1px solid var(--brand-border);margin:0.8rem 0;">
        <div class="meta-note">{{ $t('طريقة الدفع', 'Payment method') }}</div>
        <strong>{{ \App\Models\Order::paymentMethodLabel($order->payment_method) }}</strong>
    </article>
</section>

<section class="grid-2" style="margin-top:1rem;">
    <article class="surface-card" style="padding:1rem;">
        <h3 style="margin-top:0;font-size:1rem;">{{ $t('عنوان الشحن', 'Shipping Address') }}</h3>
        @if($order->shippingAddress)
            <strong>{{ $order->shippingAddress->full_name }}</strong>
            <p style="margin:0.35rem 0;">{{ $order->shippingAddress->address_line_1 }} {{ $order->shippingAddress->address_line_2 }}</p>
            <p class="meta-note" style="margin:0;">{{ $order->shippingAddress->city }}, {{ $order->shippingAddress->state }} {{ $order->shippingAddress->postal_code }}</p>
            <p class="meta-note" style="margin:0;">{{ $order->shippingAddress->country }} | {{ $order->shippingAddress->phone }}</p>
        @else
            <p class="meta-note">{{ $t('لا يوجد عنوان شحن محفوظ.', 'No shipping address on record.') }}</p>
        @endif
    </article>

    <article class="surface-card" style="padding:1rem;">
        <h3 style="margin-top:0;font-size:1rem;">{{ $t('عنوان الفاتورة', 'Billing Address') }}</h3>
        @if($order->billingAddress)
            <strong>{{ $order->billingAddress->full_name }}</strong>
            <p style="margin:0.35rem 0;">{{ $order->billingAddress->address_line_1 }} {{ $order->billingAddress->address_line_2 }}</p>
            <p class="meta-note" style="margin:0;">{{ $order->billingAddress->city }}, {{ $order->billingAddress->state }} {{ $order->billingAddress->postal_code }}</p>
            <p class="meta-note" style="margin:0;">{{ $order->billingAddress->country }} | {{ $order->billingAddress->phone }}</p>
        @else
            <p class="meta-note">{{ $t('لا يوجد عنوان فاتورة محفوظ.', 'No billing address on record.') }}</p>
        @endif
    </article>
</section>

<section class="surface-card" style="padding:1rem;margin-top:1rem;">
    <h3 style="margin-top:0;font-size:1rem;">{{ $t('عناصر الطلب', 'Order Items') }}</h3>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>{{ $t('المنتج', 'Product') }}</th>
                    <th>SKU</th>
                    <th>{{ $t('الكمية', 'Quantity') }}</th>
                    <th>{{ $t('سعر الوحدة', 'Unit Price') }}</th>
                    <th>{{ $t('الإجمالي', 'Total') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->product_name ?: $item->product?->display_name }}</td>
                        <td>{{ $item->product_sku ?: $item->product?->sku ?: '-' }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ \App\Support\Money::egp((float) $item->price) }}</td>
                        <td>{{ \App\Support\Money::egp((float) ($item->price * $item->quantity)) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection

