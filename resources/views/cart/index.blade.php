@extends('layouts.store')

@section('title', app()->getLocale() === 'en' ? 'Your Cart - MarketHub' : 'سلة التسوق - MarketHub')

@section('content')
@php
    $t = fn (string $ar, string $en) => app()->getLocale() === 'en' ? $en : $ar;

    $productImage = function ($product) {
        if (! $product) {
            return null;
        }

        if (! empty($product->featured_image_url)) {
            return $product->featured_image_url;
        }

        if (! empty($product->primary_image)) {
            return str_starts_with($product->primary_image, ['http://', 'https://'])
                ? $product->primary_image
                : asset('storage/' . $product->primary_image);
        }

        if (! empty($product->featured_image)) {
            return str_starts_with($product->featured_image, ['http://', 'https://'])
                ? $product->featured_image
                : asset('storage/' . $product->featured_image);
        }

        if (! empty($product->gallery_urls) && is_array($product->gallery_urls)) {
            return collect($product->gallery_urls)->filter()->first();
        }

        if (! empty($product->gallery_images) && is_array($product->gallery_images)) {
            $firstImage = collect($product->gallery_images)->filter()->first();

            if ($firstImage) {
                return str_starts_with($firstImage, ['http://', 'https://'])
                    ? $firstImage
                    : asset('storage/' . $firstImage);
            }
        }

        return null;
    };
@endphp

<div class="container-xl">
    <div class="section-head">
        <div>
            <h2>{{ $t('سلة التسوق', 'Shopping Cart') }}</h2>
            <p>{{ $t('راجع المنتجات المختارة قبل إتمام الطلب.', 'Review your selected products before checkout.') }}</p>
        </div>
    </div>

    @if($items->isEmpty())
        <div class="empty-state">
            <div class="empty-state-icon"><i class="bi bi-cart-x"></i></div>
            <h3 class="empty-state-title">{{ $t('سلة التسوق فارغة', 'Your cart is empty') }}</h3>
            <p class="empty-state-description">{{ $t('ابدأ بتصفح المنتجات وأضف ما تريد إلى السلة.', 'Start browsing products and add items to your cart.') }}</p>
            <a href="{{ route('shop.index') }}" class="btn btn-primary empty-state-action">
                <i class="bi bi-bag"></i> {{ $t('متابعة التسوق', 'Continue Shopping') }}
            </a>
        </div>
    @else
        <div class="cart-grid">
            <section class="cart-items">
                @foreach($items as $item)
                    @php
                        $product = $item->product;
                        $image = $productImage($product);
                        $name = $product?->display_name ?? $product?->name ?? $t('منتج غير متاح', 'Unavailable Product');
                    @endphp

                    <article class="cart-item">
                        <a href="{{ $product ? route('shop.show', $product) : '#' }}" class="cart-item-image">
                            @if($image)
                                <img src="{{ $image }}" alt="{{ $name }}" loading="lazy">
                            @else
                                <span class="cart-image-placeholder">
                                    <i class="bi bi-image"></i>
                                </span>
                            @endif
                        </a>

                        <div class="cart-item-details">
                            <h3>
                                <a href="{{ $product ? route('shop.show', $product) : '#' }}">
                                    {{ $name }}
                                </a>
                            </h3>

                            @if($product?->category)
                                <div class="product-count">{{ $product->category->name }}</div>
                            @endif

                            <div class="price">{{ \App\Support\Money::egp((float) $item->price) }}</div>

                            @if($product)
                                <form action="{{ route('cart.update', $item) }}" method="POST" data-auto-submit>
                                    @csrf
                                    @method('PATCH')
                                    <div class="quantity-stepper">
                                        <button type="button" class="step-down" aria-label="Decrease quantity">−</button>
                                        <input
                                            type="number"
                                            min="1"
                                            max="{{ max(1, (int) $product->stock_quantity) }}"
                                            name="quantity"
                                            value="{{ $item->quantity }}"
                                            aria-label="Quantity"
                                        >
                                        <button type="button" class="step-up" aria-label="Increase quantity">+</button>
                                    </div>
                                </form>
                            @endif
                        </div>

                        <div class="cart-item-actions">
                            <div class="item-total">
                                {{ \App\Support\Money::egp((float) ($item->price * $item->quantity)) }}
                            </div>

                            <form action="{{ route('cart.remove', $item) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-ghost btn-sm" style="color: var(--danger);">
                                    <i class="bi bi-trash3"></i> {{ $t('حذف', 'Remove') }}
                                </button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </section>

            <aside class="cart-summary">
                <h3>{{ $t('ملخص الطلب', 'Order Summary') }}</h3>

                <div class="cart-summary-rows">
                    <div class="cart-summary-row">
                        <span class="label">{{ $t('الإجمالي الفرعي', 'Subtotal') }}</span>
                        <span class="value">{{ \App\Support\Money::egp($summary['subtotal']) }}</span>
                    </div>
                    <div class="cart-summary-row">
                        <span class="label">{{ $t('الشحن', 'Shipping') }} <small style="font-size:0.75rem; color:var(--text-muted);">{{ $t('(مجاني فوق 250)', '(Free over 250)') }}</small></span>
                        <span class="value">{{ $summary['shipping'] == 0 ? $t('مجاني', 'Free') : \App\Support\Money::egp($summary['shipping']) }}</span>
                    </div>
                    <div class="cart-summary-row">
                        <span class="label">{{ $t('الضريبة', 'Tax') }} <small style="font-size:0.75rem; color:var(--text-muted);">(14% VAT)</small></span>
                        <span class="value">{{ \App\Support\Money::egp($summary['tax']) }}</span>
                    </div>
                </div>

                <div class="cart-summary-divider"></div>

                <div class="cart-summary-total">
                    <span>{{ $t('الإجمالي', 'Total') }}</span>
                    <span class="value">{{ \App\Support\Money::egp($summary['total']) }}</span>
                </div>

                @auth
                    <a href="{{ route('checkout.index') }}" class="cart-checkout-btn">
                        <i class="bi bi-lock"></i>
                        {{ $t('إتمام الشراء', 'Proceed to Checkout') }}
                    </a>
                @else
                    <a href="{{ route('login') }}" class="cart-checkout-btn">
                        <i class="bi bi-box-arrow-in-right"></i>
                        {{ $t('سجّل الدخول لإتمام الطلب', 'Login to Checkout') }}
                    </a>
                    <p class="cart-login-prompt">{{ $t('أنشئ حسابًا لإكمال الطلب ومتابعة الشحنة.', 'Create an account to complete your order and track delivery.') }}</p>
                @endauth
            </aside>
        </div>
    @endif
</div>
@endsection