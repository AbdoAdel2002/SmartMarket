@extends('layouts.store')

@section('title', app()->getLocale() === 'en' ? 'MarketHub - Premium Marketplace' : 'ماركت هب - متجر إلكتروني احترافي')

@section('content')
@php
    $t = fn (string $ar, string $en) => app()->getLocale() === 'en' ? $en : $ar;
@endphp
<div class="container-xl">
    <section class="hero-grid">
        <article class="hero-main surface-card soft" style="border:none;">
            <span class="hero-pill">{{ $t('تجربة تسوق بمستوى المتاجر الكبرى', 'Marketplace-grade shopping') }}</span>
            <h1>{{ $t('اكتشف منتجات مميزة في كل الأقسام داخل متجر واحد موثوق.', 'Find premium products across every category in one trusted store.') }}</h1>
            <p>
                {{ $t('تصفح الأكثر مبيعًا، أحدث المنتجات، والعروض الأسبوعية مع تجربة شراء سلسة وأسعار واضحة وتوصيل موثوق.', 'Discover best sellers, fresh arrivals, and weekly offers with seamless checkout, transparent pricing, and reliable delivery.') }}
            </p>
            <div class="hero-pill-row">
                <span class="hero-pill"><i class="bi bi-patch-check-fill"></i> {{ $t('منتجات موثقة', 'Verified products') }}</span>
                <span class="hero-pill"><i class="bi bi-truck"></i> {{ $t('توصيل سريع', 'Fast fulfillment') }}</span>
                <span class="hero-pill"><i class="bi bi-shield-check"></i> {{ $t('دفع آمن', 'Secure payments') }}</span>
            </div>
            <div style="display:flex;gap:0.7rem;flex-wrap:wrap;margin-top:1.2rem;">
                <a href="{{ route('shop.index') }}" class="btn-accent-brand">{{ $t('ابدأ التسوق', 'Start Shopping') }}</a>
                <a href="{{ route('shop.index', ['sort' => 'newest']) }}" class="btn-outline-brand" style="color:#fff;border-color:rgba(255,255,255,0.4);">{{ $t('استعرض الجديد', 'Explore New Arrivals') }}</a>
            </div>
        </article>

        <aside class="hero-side">
            <article class="offer-card">
                <div class="meta-note" style="color:#785400;">{{ $t('عرض محدود', 'Limited offer') }}</div>
                <h3 style="margin:0.35rem 0 0.45rem;font-family:'Sora',sans-serif;">{{ $t('خصومات حتى 35% على الإلكترونيات', 'Up to 35% Off Electronics') }}</h3>
                <p style="margin:0;color:#6f5a2b;">{{ $t('تخفيضات قوية لنهاية الأسبوع على الأجهزة الذكية والإكسسوارات.', 'Weekend flash savings on top gadgets and smart devices.') }}</p>
                <a href="{{ route('shop.index', ['category' => 'electronics']) }}" style="display:inline-block;margin-top:0.8rem;font-weight:800;color:#7a5000;">{{ $t('تسوق الإلكترونيات', 'Shop electronics') }} <i class="bi bi-arrow-left"></i></a>
            </article>

            <article class="surface-card" style="padding:1rem;">
<h3 style="margin:0 0 0.5rem;font-size:1rem;">{{ $t('أقسام مميزة', 'Featured Categories') }}</h3>
                <div class="featured-category-list" style="display:flex;flex-direction:column;gap:0.35rem;">
                    @foreach($featuredCategories as $featuredCategory)
                        <a href="{{ route('shop.category', $featuredCategory->slug) }}" class="featured-category-item">
                            <span class="featured-category-name">{{ $featuredCategory->name }}</span>
                            @if($featuredCategory->image_url)
                                <i class="bi bi-image" style="font-size:0.9rem;color:#94a3b8;"></i>
                            @endif
                        </a>
                    @endforeach
                </div>
            </article>
        </aside>
    </section>

    <section class="page-section">
        <div class="section-head">
            <div>
                <h2>{{ $t('الأقسام الأكثر طلبًا', 'Top Categories') }}</h2>
                <p>{{ $t('تصفح الأقسام الشائعة بمنتجات مختارة بعناية.', 'Browse popular departments with curated products.') }}</p>
            </div>
        </div>

<div class="categories-grid">
            @foreach($featuredCategories as $featuredCategory)
                @php
                    $imagePath = $featuredCategory->image_url;
                    if ($imagePath && (str_starts_with($imagePath, 'http://') || str_starts_with($imagePath, 'https://'))) {
                        $imageUrl = $imagePath;
                    } elseif ($imagePath && str_starts_with($imagePath, '/storage/')) {
                        $imageUrl = asset(ltrim($imagePath, '/'));
                    } elseif ($imagePath) {
                        $imageUrl = asset('storage/' . ltrim($imagePath, '/'));
                    } else {
                        $imageUrl = null;
                    }
                @endphp

                <a href="{{ route('shop.category', $featuredCategory->slug) }}" class="category-card">
                    <div class="category-card-media">
                        @if($imageUrl)
                            <img src="{{ $imageUrl }}"
                                 alt="{{ $featuredCategory->name }}"
                                 class="category-card-image"
                                 loading="lazy">
                        @else
                            <div class="category-card-placeholder">
                                <i class="bi bi-grid-3x3-gap"></i>
                            </div>
                        @endif
                    </div>

                    <div class="category-card-body">
                        <h3 class="category-card-name">{{ $featuredCategory->name }}</h3>
                        @if($featuredCategory->description)
                            <p class="category-card-desc">{{ $featuredCategory->description }}</p>
                        @endif
                    </div>
                </a>
@endforeach
        </div>
    </section>

    <section class="page-section">
        <div class="section-head">
            <div>
                <h2>{{ $t('الأكثر مبيعًا', 'Best Sellers') }}</h2>
                <p>{{ $t('المنتجات الأعلى شراءً وتقييمًا الآن.', 'Most purchased and highest-rated products right now.') }}</p>
            </div>
            <a href="{{ route('shop.index', ['sort' => 'rating']) }}" class="btn-outline-brand">{{ $t('عرض الكل', 'View all') }}</a>
        </div>

        <div class="product-grid">
            @forelse($bestSellers as $product)
                @include('partials.product-card', ['product' => $product])
            @empty
                <article class="surface-card" style="padding:1rem;grid-column:1/-1;">
                    {{ $t('لا توجد منتجات بعد. أضف منتجات من لوحة التحكم لعرضها هنا.', 'No products found yet. Add products from admin dashboard.') }}
                </article>
            @endforelse
        </div>
    </section>

    <section class="page-section">
        <div class="section-head">
            <div>
                <h2>{{ $t('عروض خاصة', 'Special Offers') }}</h2>
                <p>{{ $t('خصومات حقيقية لفترة محدودة على منتجات مختارة.', 'Discounted products with strong value and limited-time pricing.') }}</p>
            </div>
            <a href="{{ route('shop.index') }}" class="btn-outline-brand">{{ $t('تصفح الكتالوج', 'Browse catalog') }}</a>
        </div>

        <div class="product-grid">
            @forelse($deals as $product)
                @include('partials.product-card', ['product' => $product])
            @empty
                <article class="surface-card" style="padding:1rem;grid-column:1/-1;">{{ $t('لا توجد عروض مفعلة حاليًا.', 'No live offers at this moment.') }}</article>
            @endforelse
        </div>
    </section>

    <section class="page-section">
        <div class="section-head">
            <div>
                <h2>{{ $t('وصل حديثًا', 'New Arrivals') }}</h2>
                <p>{{ $t('منتجات أضيفت مؤخرًا للمتجر.', 'Freshly listed products recently added to the marketplace.') }}</p>
            </div>
            <a href="{{ route('shop.index', ['sort' => 'newest']) }}" class="btn-outline-brand">{{ $t('عرض الأحدث', 'See latest') }}</a>
        </div>

        <div class="product-grid">
            @forelse($newArrivals as $product)
                @include('partials.product-card', ['product' => $product])
            @empty
                <article class="surface-card" style="padding:1rem;grid-column:1/-1;">{{ $t('لا توجد إضافات جديدة حتى الآن.', 'No new arrivals yet.') }}</article>
            @endforelse
        </div>
    </section>
</div>
@endsection

