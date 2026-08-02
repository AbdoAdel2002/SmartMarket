<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    @php
        $t = fn (string $ar, string $en) => app()->getLocale() === 'en' ? $en : $ar;
    @endphp
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $t('ماركت هب - متجر إلكتروني متكامل', 'MarketHub - Modern Marketplace'))</title>
    <meta name="description" content="{{ $t('تجربة تسوق احترافية على نمط المتاجر الكبرى باستخدام Laravel.', 'A premium marketplace-style e-commerce experience built with Laravel.') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&family=Sora:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/marketplace.css') }}">
    <script src="{{ asset('js/marketplace.js') }}" defer></script>
</head>
<body>
    @include('partials.store-header')

    <div class="container-xl">
        <div class="flash-stack">
            @if(session('success'))
                <div class="flash-message flash-success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="flash-message flash-error">{{ session('error') }}</div>
            @endif

            @if($errors->any())
                <div class="flash-message flash-error">
                    <ul class="error-list">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>

    <main class="page-section">
        @yield('content')
    </main>

    @include('partials.store-footer')

    <!-- Mobile Navigation -->
    <nav class="mobile-nav" aria-label="Mobile navigation">
        <ul class="mobile-nav-list">
            <li class="mobile-nav-item">
                <a href="{{ route('home') }}" class="mobile-nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                    <i class="bi bi-house"></i>
                    <span>{{ $t('الرئيسية', 'Home') }}</span>
                </a>
            </li>
            <li class="mobile-nav-item">
                <a href="{{ route('shop.index') }}" class="mobile-nav-link {{ request()->routeIs('shop.*') ? 'active' : '' }}">
                    <i class="bi bi-grid-3x3-gap"></i>
                    <span>{{ $t('المتجر', 'Shop') }}</span>
                </a>
            </li>
            <li class="mobile-nav-item">
                <a href="{{ route('cart.index') }}" class="mobile-nav-link {{ request()->routeIs('cart.*') ? 'active' : '' }}">
                    <i class="bi bi-cart3"></i>
                    <span>{{ $t('السلة', 'Cart') }}</span>
                </a>
            </li>
            @auth
                <li class="mobile-nav-item">
                    <a href="{{ route('account.index') }}" class="mobile-nav-link {{ request()->routeIs('account.*') ? 'active' : '' }}">
                        <i class="bi bi-person"></i>
                        <span>{{ $t('حسابي', 'Account') }}</span>
                    </a>
                </li>
            @else
                <li class="mobile-nav-item">
                    <a href="{{ route('login') }}" class="mobile-nav-link {{ request()->routeIs('login') || request()->routeIs('register') ? 'active' : '' }}">
                        <i class="bi bi-person"></i>
                        <span>{{ $t('دخول', 'Login') }}</span>
                    </a>
                </li>
            @endauth
        </ul>
    </nav>
</body>
</html>