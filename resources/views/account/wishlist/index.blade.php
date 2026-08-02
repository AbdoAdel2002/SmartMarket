@extends('layouts.store')

@section('title', app()->getLocale() === 'en' ? 'Wishlist - MarketHub' : 'المفضلة - MarketHub')

@section('content')
@php
    $t = fn (string $ar, string $en) => app()->getLocale() === 'en' ? $en : $ar;
@endphp
<div class="container-xl">
    <div class="section-head">
        <div>
            <h2>{{ $t('المفضلة', 'My Wishlist') }}</h2>
            <p>{{ $t('المنتجات التي حفظتها للشراء لاحقًا.', 'Products you saved for later.') }}</p>
        </div>
    </div>

    <div class="account-grid">
        <aside class="side-nav">
            <a href="{{ route('account.index') }}"><i class="bi bi-person"></i> {{ $t('الملف الشخصي', 'Profile') }}</a>
            <a href="{{ route('account.orders.index') }}"><i class="bi bi-bag"></i> {{ $t('الطلبات', 'Orders') }}</a>
            <a href="{{ route('account.wishlist.index') }}" class="active"><i class="bi bi-heart"></i> {{ $t('المفضلة', 'Wishlist') }}</a>
            <a href="{{ route('cart.index') }}"><i class="bi bi-cart"></i> {{ $t('السلة', 'Cart') }}</a>
        </aside>

        <section>
@if($wishlistItems->isEmpty())
                <div class="empty-state">
                    <div class="empty-state-icon"><i class="bi bi-heart"></i></div>
                    <h3 class="empty-state-title">{{ $t('المفضلة فارغة', 'Wishlist is empty') }}</h3>
                    <p class="empty-state-description">{{ $t('احفظ منتجات من صفحات العرض لتعود لها بسرعة.', 'Save products from listings to quickly revisit them.') }}</p>
                    <a href="{{ route('shop.index') }}" class="btn-primary-brand empty-state-action">
                        <i class="bi bi-bag"></i> {{ $t('تصفح المنتجات', 'Browse Products') }}
                    </a>
                </div>
            @else
                <div class="product-grid">
                    @foreach($wishlistItems as $wishlistItem)
                        @if($wishlistItem->product)
                            @include('partials.product-card', ['product' => $wishlistItem->product])
                        @endif
                    @endforeach
                </div>

                <div class="pager">{{ $wishlistItems->links() }}</div>
            @endif
        </section>
    </div>
</div>
@endsection

