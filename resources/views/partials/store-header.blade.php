@php
    $t = fn (string $ar, string $en) => app()->getLocale() === 'en' ? $en : $ar;
    $isRtl = app()->getLocale() === 'ar';
    $headerCategories = $headerCategories ?? collect();
    $firstName = auth()->check()
        ? (explode(' ', trim(auth()->user()->name))[0] ?? auth()->user()->name)
        : null;
@endphp

<div class="store-header-shell" id="mainNavbar">
    <div class="store-top-strip">
        <div class="store-top-strip-inner">
            <div class="announcement-inner">
                <span class="announcement-icon">
                    <i class="bi bi-lightning-charge-fill"></i>
                </span>
                <span>{{ $t('توصيل سريع مجاني للطلبات فوق 250 جنيه | استرجاع خلال 14 يوم', 'Free fast delivery on orders above 250 EGP | Easy 14-day returns') }}</span>
                <span class="announcement-sep">•</span>
                <span><i class="bi bi-shield-check"></i> {{ $t('دفع آمن 100%', '100% Secure Payment') }}</span>
            </div>
        </div>
    </div>

    <header class="store-header">
        <div class="store-header-main">
            <a href="{{ route('home') }}" class="marketplace-logo" aria-label="Market Hub">
                <span class="logo-market">Market</span>
                <span class="logo-hub">Hub</span>
                <i class="bi bi-bag-fill" aria-hidden="true"></i>
            </a>

            <div class="search-block">
                <form action="{{ route('shop.index') }}" method="GET" class="store-search" role="search" autocomplete="off">
                    <input type="search" name="q" class="field" id="global-search"
                           placeholder="{{ $t('ابحث عن أي منتج...', 'Search for anything...') }}"
                           value="{{ request('q') }}" aria-label="{{ $t('البحث', 'Search') }}">
                    <button type="submit">
                        <i class="bi bi-search" aria-hidden="true"></i>
                        <span>{{ $t('بحث', 'Search') }}</span>
                    </button>
                </form>
            </div>

            <div class="store-header-actions">
                <div class="lang-toggle" aria-label="{{ $t('تغيير اللغة', 'Switch language') }}">
                    <a href="{{ route('locale.switch', 'ar') }}" class="lang-btn {{ app()->getLocale() === 'ar' ? 'active' : '' }}">AR</a>
                    <a href="{{ route('locale.switch', 'en') }}" class="lang-btn {{ app()->getLocale() === 'en' ? 'active' : '' }}">EN</a>
                </div>

                <div class="quick-actions">
                    <a href="{{ route('account.orders.index') }}" class="header-action-link orders-link {{ request()->routeIs('account.orders.*') ? 'active' : '' }}" title="{{ $t('طلباتي', 'My Orders') }}">
                        <i class="bi bi-box-seam" aria-hidden="true"></i>
                        <span>{{ $t('الطلبات', 'Orders') }}</span>
                        @auth
                            @if(($ordersCount ?? 0) > 0)
                                <span class="action-badge orders-badge">{{ $ordersCount }}</span>
                            @endif
                        @endauth
                    </a>

                    <a href="{{ route('account.wishlist.index') }}" class="header-action-link wishlist-link {{ request()->routeIs('account.wishlist.index') ? 'active' : '' }}" title="{{ $t('المفضلة', 'Wishlist') }}">
                        <i class="bi bi-heart" aria-hidden="true"></i>
                        <span>{{ $t('المفضلة', 'Wishlist') }}</span>
                        @auth
                            @if(($wishlistCount ?? 0) > 0)
                                <span class="action-badge wishlist-badge">{{ $wishlistCount }}</span>
                            @endif
                        @endauth
                    </a>

                    <a href="{{ route('cart.index') }}" class="header-action-link {{ request()->routeIs('cart.*') ? 'active' : '' }}" title="{{ $t('سلة التسوق', 'Cart') }}">
                        <i class="bi bi-cart3" aria-hidden="true"></i>
                        <span>{{ $t('السلة', 'Cart') }}</span>
                        <span class="action-badge cart-badge">{{ $cartItemCount ?? 0 }}</span>
                    </a>
                </div>

                <div class="account-section" id="accountSection">
                    @auth
                        <div class="hub-user-control" data-hub-menu>
                            <button class="hub-user-btn" data-hub-trigger aria-expanded="false" aria-haspopup="true" title="{{ $t('حسابي', 'My Account') }}">
                                <span class="hub-btn-avatar">
                                    <i class="bi bi-person-fill" aria-hidden="true"></i>
                                </span>
                                <span class="hub-btn-name">{{ $firstName }}</span>
                                <i class="bi bi-chevron-down hub-btn-caret" aria-hidden="true"></i>
                            </button>

                            <div class="hub-dropdown" data-hub-dropdown>
                                <div class="hub-drop-brand">
                                    <span class="hub-drop-brand-icon">
                                        <i class="bi bi-bag-heart-fill" aria-hidden="true"></i>
                                    </span>
                                    <span class="hub-drop-brand-wordmark">Hub Market</span>
                                </div>

                                <div class="hub-drop-profile">
                                    <div class="hub-drop-avatar">
                                        <i class="bi bi-person-fill" aria-hidden="true"></i>
                                    </div>
                                    <div class="hub-drop-user-info">
                                        <strong class="hub-drop-user-name">{{ auth()->user()->name }}</strong>
                                        <span class="hub-drop-user-email">{{ auth()->user()->email }}</span>
                                    </div>
                                </div>

                                <nav class="hub-drop-nav" aria-label="{{ $t('قائمة الحساب', 'Account Menu') }}">
                                    <a href="{{ route('account.index') }}" class="hub-drop-item {{ request()->routeIs('account.index') ? 'active' : '' }}">
                                        <i class="bi bi-gear"></i>
                                        <span>{{ $t('الإعدادات', 'Settings') }}</span>
                                    </a>

                                    <a href="{{ route('account.orders.index') }}" class="hub-drop-item {{ request()->routeIs('account.orders.*') ? 'active' : '' }}">
                                        <i class="bi bi-box-seam"></i>
                                        <span>{{ $t('طلباتي', 'My Orders') }}</span>
                                        @auth
                                            @if(($ordersCount ?? 0) > 0)
                                                <span class="hub-drop-badge">{{ $ordersCount }}</span>
                                            @endif
                                        @endauth
                                    </a>

                                    <a href="{{ route('account.wishlist.index') }}" class="hub-drop-item {{ request()->routeIs('account.wishlist.index') ? 'active' : '' }}">
                                        <i class="bi bi-heart"></i>
                                        <span>{{ $t('المفضلة', 'Wishlist') }}</span>
                                        @auth
                                            @if(($wishlistCount ?? 0) > 0)
                                                <span class="hub-drop-badge hub-drop-badge-wish">{{ $wishlistCount }}</span>
                                            @endif
                                        @endauth
                                    </a>

                                    @if(method_exists(auth()->user(), 'isAdmin') && auth()->user()->isAdmin())
                                        <a href="{{ route('filament.admin.pages.dashboard') }}" class="hub-drop-item hub-drop-item-admin">
                                            <i class="bi bi-palette"></i>
                                            <span>{{ $t('لوحة التحكم', 'Dashboard') }}</span>
                                        </a>
                                    @endif
                                </nav>

                                <form method="POST" action="{{ route('logout') }}" class="hub-drop-logout">
                                    @csrf
                                    <button type="submit" class="hub-logout-btn">
                                        <i class="bi bi-power" aria-hidden="true"></i>
                                        <span>{{ $t('تسجيل الخروج', 'Logout') }}</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="header-action-link login-link {{ request()->routeIs('login') ? 'active' : '' }}">
                            <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i>
                            <span>{{ $t('دخول', 'Login') }}</span>
                        </a>
                        <a href="{{ route('register') }}" class="header-action-link register-link {{ request()->routeIs('register') ? 'active' : '' }}">
                            <i class="bi bi-person-plus" aria-hidden="true"></i>
                            <span>{{ $t('حساب جديد', 'Register') }}</span>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <div class="category-pills-bar">
        <nav class="category-pills" aria-label="{{ $t('الأقسام', 'Categories') }}">
            <a href="{{ route('shop.index') }}" class="category-pill {{ request()->routeIs('shop.index') && !request('category') ? 'active' : '' }}">
                {{ $t('الكل', 'All') }}
            </a>
            @foreach($headerCategories as $cat)
                <a href="{{ route('shop.category', $cat->slug) }}" class="category-pill {{ request()->is('shop/category/' . $cat->slug) ? 'active' : '' }}">
                    {{ $cat->name }}
                </a>
            @endforeach
        </nav>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var navbarShell = document.getElementById('mainNavbar');
        var menus = document.querySelectorAll('[data-hub-menu]');

        function closeAllMenus() {
            for (var i = 0; i < menus.length; i++) {
                menus[i].classList.remove('is-open');
                var trigger = menus[i].querySelector('[data-hub-trigger]');
                if (trigger) trigger.setAttribute('aria-expanded', 'false');
            }
        }

        for (var i = 0; i < menus.length; i++) {
            var menu = menus[i];
            var trigger = menu.querySelector('[data-hub-trigger]');
            if (!trigger) continue;

            trigger.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                var parent = this.closest('[data-hub-menu]');
                var wasOpen = parent.classList.contains('is-open');
                closeAllMenus();
                if (!wasOpen) {
                    parent.classList.add('is-open');
                    this.setAttribute('aria-expanded', 'true');
                }
            });
        }

        document.addEventListener('click', function (e) {
            for (var i = 0; i < menus.length; i++) {
                if (!menus[i].contains(e.target)) {
                    menus[i].classList.remove('is-open');
                    var trigger = menus[i].querySelector('[data-hub-trigger]');
                    if (trigger) trigger.setAttribute('aria-expanded', 'false');
                }
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeAllMenus();
        });

        if (navbarShell) {
            window.addEventListener('scroll', function () {
                navbarShell.classList.toggle('scrolled', window.pageYOffset > 10);
            }, { passive: true });
        }
    });
</script>