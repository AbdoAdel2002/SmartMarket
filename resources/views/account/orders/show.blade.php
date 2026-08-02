@extends('layouts.store')

@section('title', app()->getLocale() === 'en' ? 'Order Details - MarketHub' : 'تفاصيل الطلب - MarketHub')

@section('content')
@php
    $t = fn (string $ar, string $en) => app()->getLocale() === 'en' ? $en : $ar;
@endphp
<div class="container-xl">
    <div class="section-head">
        <div>
            <h2>{{ $t('الطلب', 'Order') }} {{ $order->order_number ?? ('#'.$order->id) }}</h2>
            <p>{{ $t('تم الإنشاء في', 'Placed on') }} {{ $order->created_at->format('M d, Y h:i A') }}</p>
        </div>
        <div style="display: flex; gap: 10px; align-items: center;">
            @if(!in_array($order->status, ['cancelled', 'refunded']))
                @php
                    $hasPenalty = in_array($order->status, ['shipped', 'delivered']);
                    $confirmEn = $hasPenalty 
                        ? 'Are you sure you want to cancel? A cancellation penalty will be applied since the order is already ' . $order->status . '.' 
                        : 'Are you sure you want to cancel this order?';
                    $confirmAr = $hasPenalty 
                        ? 'هل أنت متأكد من إلغاء الطلب؟ سيتم تطبيق غرامة إلغاء نظراً لأن الطلب في حالة ' . \App\Models\Order::statusLabel($order->status) . '.'
                        : 'هل أنت متأكد من إلغاء الطلب؟';
                @endphp
                <form action="{{ route('account.orders.cancel', $order) }}" method="POST" onsubmit="return confirm('{{ app()->getLocale() === 'en' ? $confirmEn : $confirmAr }}');">
                    @csrf
                    <button type="submit" class="btn-danger" style="background: #ef4444; color: white; border: none; padding: 0.5rem 1rem; border-radius: 6px; cursor: pointer; font-weight: 600;">{{ $t('إلغاء الطلب', 'Cancel Order') }}</button>
                </form>
            @endif
            <a href="{{ route('account.orders.index') }}" class="btn-muted-brand">{{ $t('الرجوع للطلبات', 'Back to Orders') }}</a>
        </div>
    </div>

    <article class="surface-card" style="padding:1rem;margin-bottom:1rem;">
        <h3 style="margin-top:0;font-size:1rem;margin-bottom:0.75rem;">{{ $t('حالة الطلب', 'Order Status') }}</h3>
        <div class="order-timeline">
            @php
                $statuses = ['pending' => ['label' => $t('قيد الانتظار', 'Pending'), 'date' => $order->created_at],
                        'processing' => ['label' => $t('قيد التجهيز', 'Processing'), 'date' => null],
                        'shipped' => ['label' => $t('تم الشحن', 'Shipped'), 'date' => null],
                        'delivered' => ['label' => $t('تم التسليم', 'Delivered'), 'date' => null]];
                $currentStatus = $order->status;
                $statusOrder = ['pending' => 0, 'processing' => 1, 'shipped' => 2, 'delivered' => 3];
                $currentIndex = $statusOrder[$currentStatus] ?? 0;
            @endphp

            @foreach($statuses as $status => $info)
                @php
                    $stepClass = 'pending';
                    if ($currentStatus === 'cancelled' || $currentStatus === 'failed') {
                        $stepClass = 'cancelled';
                    } elseif ($status === $currentStatus) {
                        $stepClass = 'active';
                    } elseif (($statusOrder[$status] ?? -1) < $currentIndex) {
                        $stepClass = 'completed';
                    }
                @endphp
                <div class="timeline-step {{ $stepClass }}">
                    <div class="timeline-dot">
                        @if($stepClass === 'completed')<i class="bi bi-check"></i>@endif
                    </div>
                    <div class="timeline-content">
                        <div class="timeline-title">{{ $info['label'] }}</div>
                        @if($info['date'])<div class="timeline-date">{{ $info['date']->format('M d, h:i A') }}</div>@endif
                    </div>
                </div>
            @endforeach
        </div>
    </article>

    <div class="grid-2">
        <article class="surface-card" style="padding:1rem;">
            <h3 style="margin-top:0;font-size:1rem;">{{ $t('ملخص الطلب', 'Order Summary') }}</h3>
            <div style="display:grid;gap:0.45rem;">
                <div style="display:flex;justify-content:space-between;"><span class="meta-note">{{ $t('الحالة', 'Status') }}</span><span class="status-pill {{ $order->status }}">{{ \App\Models\Order::statusLabel($order->status) }}</span></div>
                <div style="display:flex;justify-content:space-between;"><span class="meta-note">{{ $t('الدفع', 'Payment') }}</span><span class="status-pill {{ $order->payment_status }}">{{ \App\Models\Order::paymentStatusLabel($order->payment_status) }}</span></div>
                <div style="display:flex;justify-content:space-between;"><span class="meta-note">{{ $t('الطريقة', 'Method') }}</span><strong>{{ \App\Models\Order::paymentMethodLabel($order->payment_method) }}</strong></div>
                <div style="display:flex;justify-content:space-between;"><span class="meta-note">{{ $t('الإجمالي الفرعي', 'Subtotal') }}</span><strong>{{ \App\Support\Money::egp((float) $order->subtotal) }}</strong></div>
                <div style="display:flex;justify-content:space-between;"><span class="meta-note">{{ $t('الشحن', 'Shipping') }}</span><strong>{{ \App\Support\Money::egp((float) $order->shipping_amount) }}</strong></div>
                <div style="display:flex;justify-content:space-between;"><span class="meta-note">{{ $t('الضريبة', 'Tax') }}</span><strong>{{ \App\Support\Money::egp((float) $order->tax_amount) }}</strong></div>
                <div style="display:flex;justify-content:space-between;font-size:1.03rem;"><span>{{ $t('الإجمالي', 'Total') }}</span><strong>{{ \App\Support\Money::egp((float) $order->total_amount) }}</strong></div>
            </div>

            @if($order->notes)
                <hr style="border:none;border-top:1px solid var(--brand-border);margin:0.8rem 0;">
                <div class="meta-note">{{ $t('ملاحظات الطلب', 'Order notes') }}</div>
                <p style="margin-bottom:0;">{{ $order->notes }}</p>
            @endif
        </article>

        <article class="surface-card" style="padding:1rem;">
            <h3 style="margin-top:0;font-size:1rem;">{{ $t('عنوان الشحن', 'Shipping Address') }}</h3>
            @if($order->shippingAddress)
                <strong>{{ $order->shippingAddress->full_name }}</strong>
                <p style="margin:0.3rem 0;">{{ $order->shippingAddress->address_line_1 }} {{ $order->shippingAddress->address_line_2 }}</p>
                <p class="meta-note" style="margin:0;">{{ $order->shippingAddress->city }}, {{ $order->shippingAddress->state }} {{ $order->shippingAddress->postal_code }}</p>
                <p class="meta-note" style="margin:0;">{{ $order->shippingAddress->country }} | {{ $order->shippingAddress->phone }}</p>
            @else
                <p class="meta-note">{{ $t('لا يوجد عنوان شحن مسجل.', 'No shipping address available.') }}</p>
            @endif

            <h3 style="margin:1rem 0 0.4rem;font-size:1rem;">{{ $t('عنوان الفاتورة', 'Billing Address') }}</h3>
            @if($order->billingAddress)
                <strong>{{ $order->billingAddress->full_name }}</strong>
                <p style="margin:0.3rem 0;">{{ $order->billingAddress->address_line_1 }} {{ $order->billingAddress->address_line_2 }}</p>
                <p class="meta-note" style="margin:0;">{{ $order->billingAddress->city }}, {{ $order->billingAddress->state }} {{ $order->billingAddress->postal_code }}</p>
                <p class="meta-note" style="margin:0;">{{ $order->billingAddress->country }} | {{ $order->billingAddress->phone }}</p>
            @else
                <p class="meta-note">{{ $t('لا يوجد عنوان فاتورة مسجل.', 'No billing address available.') }}</p>
            @endif
        </article>
    </div>

    <section class="surface-card" style="padding:1rem;margin-top:1rem;">
        <h3 style="margin-top:0;font-size:1rem;">{{ $t('المنتجات المطلوبة', 'Items Ordered') }}</h3>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>{{ $t('المنتج', 'Product') }}</th>
                        <th>{{ $t('الكمية', 'Quantity') }}</th>
                        <th>{{ $t('سعر الوحدة', 'Unit Price') }}</th>
                        <th>{{ $t('الإجمالي', 'Total') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                        <tr>
                            <td>
                                @if($item->product)
                                    <a href="{{ route('shop.show', $item->product) }}" style="color:var(--brand-primary);font-weight:700;">{{ $item->product_name ?: $item->product->display_name }}</a>
                                @else
                                    {{ $item->product_name }}
                                @endif
                            </td>
                            <td>{{ $item->quantity }}</td>
                            <td>{{ \App\Support\Money::egp((float) $item->price) }}</td>
                            <td>{{ \App\Support\Money::egp((float) ($item->price * $item->quantity)) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

