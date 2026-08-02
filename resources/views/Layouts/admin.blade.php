<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    @php
        $t = fn (string $ar, string $en) => app()->getLocale() === 'en' ? $en : $ar;
    @endphp
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $t('لوحة التحكم - MarketHub', 'Admin Dashboard - MarketHub'))</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Sora:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- storefront CSS removed to avoid conflicts with Filament admin styling -->
</head>
<body>
    <header class="store-header" style="position: static;">
        <div class="container-xl store-header-main" style="grid-template-columns: 1fr auto;">
            <a href="{{ route('legacy-admin.dashboard') }}" class="brand-logo">
                <span><i class="bi bi-grid-1x2-fill"></i></span>
                Market<strong>Hub</strong> {{ $t('الإدارة', 'Admin') }}
            </a>

            <div class="store-header-actions">
                <a href="{{ route('locale.switch', 'ar') }}" class="header-action-link" style="{{ app()->getLocale() === 'ar' ? 'background:rgba(255,255,255,0.18);font-weight:800;' : '' }}">AR</a>
                <a href="{{ route('locale.switch', 'en') }}" class="header-action-link" style="{{ app()->getLocale() === 'en' ? 'background:rgba(255,255,255,0.18);font-weight:800;' : '' }}">EN</a>
                <a href="{{ route('home') }}" class="header-action-link"><i class="bi bi-shop-window"></i> {{ $t('واجهة المتجر', 'Storefront') }}</a>
                <a href="{{ route('account.index') }}" class="header-action-link"><i class="bi bi-person-circle"></i> {{ $t('الحساب', 'Account') }}</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="header-action-link" style="background: transparent;">
                        <i class="bi bi-box-arrow-right"></i> {{ $t('تسجيل الخروج', 'Logout') }}
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="page-section">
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

            <div class="admin-grid" style="margin-top: 1rem;">
                <aside class="side-nav">
                    <a href="{{ route('legacy-admin.dashboard') }}" class="{{ request()->routeIs('legacy-admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i> {{ $t('لوحة المعلومات', 'Dashboard') }}
                    </a>
                    <a href="{{ route('legacy-admin.products.index') }}" class="{{ request()->routeIs('legacy-admin.products.*') ? 'active' : '' }}">
                        <i class="bi bi-box-seam"></i> {{ $t('المنتجات', 'Products') }}
                    </a>
                    <a href="{{ route('legacy-admin.categories.index') }}" class="{{ request()->routeIs('legacy-admin.categories.*') ? 'active' : '' }}">
                        <i class="bi bi-diagram-3"></i> {{ $t('الأقسام', 'Categories') }}
                    </a>
                    <a href="{{ route('legacy-admin.orders.index') }}" class="{{ request()->routeIs('legacy-admin.orders.*') ? 'active' : '' }}">
                        <i class="bi bi-bag-check"></i> {{ $t('الطلبات', 'Orders') }}
                    </a>
                </aside>

                <section>
                    @yield('content')
                </section>
            </div>
        </div>
    </main>
</body>
</html>

