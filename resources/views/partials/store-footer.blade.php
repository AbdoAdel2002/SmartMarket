@php
    $t = fn (string $ar, string $en) => app()->getLocale() === 'en' ? $en : $ar;
@endphp

<footer class="market-footer">
    <div class="container-xl market-footer-main">
        <div>
            <a href="{{ route('home') }}" class="brand-logo" style="color:#fff;">
                <span><i class="bi bi-bag-heart-fill"></i></span>
                Market<strong>Hub</strong>
            </a>
            <p style="margin-top:0.8rem;max-width:40ch;color:#b7c5e8;">
                {{ $t('تجربة تسوق احترافية بمنتجات منتقاة، دفع آمن، ودعم يركز على العميل أولًا.', 'Premium marketplace experience with curated products, secure checkout, and customer-first support.') }}
            </p>
        </div>

        <div>
            <h4>{{ $t('التسوق', 'Shop') }}</h4>
            <ul>
                <li><a href="{{ route('shop.index') }}">{{ $t('كل المنتجات', 'All products') }}</a></li>
                <li><a href="{{ route('shop.index', ['sort' => 'newest']) }}">{{ $t('وصل حديثًا', 'New arrivals') }}</a></li>
                <li><a href="{{ route('shop.index', ['sort' => 'rating']) }}">{{ $t('الأعلى تقييمًا', 'Top rated') }}</a></li>
                <li><a href="{{ route('shop.index', ['sort' => 'price_asc']) }}">{{ $t('أفضل الأسعار', 'Best prices') }}</a></li>
            </ul>
        </div>

        <div>
            <h4>{{ $t('الحساب', 'Account') }}</h4>
            <ul>
                <li><a href="{{ route('account.index') }}">{{ $t('الملف الشخصي', 'Profile') }}</a></li>
                <li><a href="{{ route('account.orders.index') }}">{{ $t('طلباتي', 'Orders') }}</a></li>
                <li><a href="{{ route('account.wishlist.index') }}">{{ $t('المفضلة', 'Wishlist') }}</a></li>
                <li><a href="{{ route('cart.index') }}">{{ $t('السلة', 'Cart') }}</a></li>
            </ul>
        </div>

        <div>
            <h4>{{ $t('الدعم', 'Support') }}</h4>
            <ul>
                <li><a href="#">{{ $t('مركز المساعدة', 'Help center') }}</a></li>
                <li><a href="#">{{ $t('سياسة الشحن', 'Shipping policy') }}</a></li>
                <li><a href="#">{{ $t('سياسة الاسترجاع', 'Returns policy') }}</a></li>
                <li><a href="#">{{ $t('سياسة الخصوصية', 'Privacy policy') }}</a></li>
            </ul>
        </div>
    </div>

    <div class="container-xl market-footer-base">
        <div style="display:flex;justify-content:space-between;gap:1rem;flex-wrap:wrap;">
            <span>&copy; {{ date('Y') }} MarketHub. {{ $t('جميع الحقوق محفوظة.', 'All rights reserved.') }}</span>
            <span>{{ $t('تم بناء المتجر باستخدام Laravel لتجربة تجارة إلكترونية حديثة.', 'Built with Laravel for modern marketplace commerce.') }}</span>
        </div>
    </div>
</footer>

