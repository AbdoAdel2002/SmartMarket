@extends('master')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">

            @if($success)
            {{-- ── SUCCESS ── --}}
            <div class="card border-0 shadow-lg rounded-4 text-center p-5">
                <div class="mb-4">
                    <div style="width:80px;height:80px;background:linear-gradient(135deg,#10b981,#059669);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto;font-size:2.2rem;box-shadow:0 8px 24px rgba(16,185,129,0.35);">
                        ✅
                    </div>
                </div>
                <h2 class="fw-800 mb-2" style="color:#065f46;font-size:1.75rem;">Payment Successful!</h2>
                <p class="text-muted mb-1">Thank you, <strong>{{ $order->user->name ?? 'Customer' }}</strong>!</p>
                <p class="text-muted mb-4">Your order <strong>{{ $order->order_number }}</strong> has been confirmed and your invoice has been sent to your email.</p>

                <div class="card bg-light border-0 rounded-3 p-4 mb-4 text-start">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Order Number</span>
                        <strong>{{ $order->order_number }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Total Paid</span>
                        <strong class="text-success">{{ number_format($order->total_amount, 2) }} EGP</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Status</span>
                        <span class="badge bg-success rounded-pill px-3">Paid ✓</span>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <a href="{{ route('account.orders.show', $order) }}" class="btn btn-primary btn-lg rounded-3 fw-bold">
                        📦 View Order Details
                    </a>
                    <a href="{{ url('/orders/' . $order->id . '/invoice') }}" class="btn btn-outline-secondary rounded-3">
                        📄 Download Invoice PDF
                    </a>
                    <a href="{{ route('shop.index') }}" class="btn btn-link text-muted">Continue Shopping →</a>
                </div>
            </div>

            @else
            {{-- ── FAILED ── --}}
            <div class="card border-0 shadow-lg rounded-4 text-center p-5">
                <div class="mb-4">
                    <div style="width:80px;height:80px;background:linear-gradient(135deg,#ef4444,#dc2626);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto;font-size:2.2rem;box-shadow:0 8px 24px rgba(239,68,68,0.35);">
                        ❌
                    </div>
                </div>
                <h2 class="fw-800 mb-2" style="color:#991b1b;font-size:1.75rem;">Payment Failed</h2>
                <p class="text-muted mb-4">
                    Unfortunately, your payment for order <strong>{{ $order->order_number }}</strong> was not completed.<br>
                    No charges were made. Please try again.
                </p>

                <div class="d-grid gap-2">
                    <a href="{{ route('payment.pay', $order) }}" class="btn btn-danger btn-lg rounded-3 fw-bold">
                        🔄 Try Again
                    </a>
                    <a href="{{ route('account.orders.show', $order) }}" class="btn btn-outline-secondary rounded-3">
                        View Order
                    </a>
                    <a href="{{ route('home') }}" class="btn btn-link text-muted">Go to Home</a>
                </div>
            </div>
            @endif

        </div>
    </div>
</div>
@endsection
