@extends('layouts.store')

@section('title', app()->getLocale() === 'en' ? 'Shop - MarketHub' : 'المتجر - MarketHub')

@section('content')
@php
    $t = fn (string $ar, string $en) => app()->getLocale() === 'en' ? $en : $ar;
@endphp

<div class="container-xl">
    <div class="section-head" style="margin-bottom: 1.25rem;">
        <div>
            <h2>{{ $currentCategory?->name ?? $t('كل المنتجات', 'All Products') }}</h2>
            <p>{{ $currentCategory?->description ?: $t('استعرض كل منتجات المتجر باستخدام الفلاتر والترتيب.', 'Explore our complete marketplace catalog with filtering and sorting controls.') }}</p>
        </div>
    </div>

    <div class="shop-page-grid">
        <aside class="filter-panel">
            <form action="{{ $currentCategory ? route('shop.category', $currentCategory) : route('shop.index') }}" method="GET">
                <div class="filter-group">
                    <label class="form-label" for="q">{{ $t('بحث', 'Search') }}</label>
                    <input id="q" type="search" class="form-input" name="q" value="{{ request('q') }}" placeholder="{{ $t('اسم المنتج أو SKU...', 'Product name, SKU...') }}">
                </div>

                @if(!$currentCategory)
                    <div class="filter-group">
                        <div class="form-label">{{ $t('القسم', 'Category') }}</div>
                        <div class="filter-category-list">
                            <a href="{{ route('shop.index', request()->except('category')) }}" class="{{ !request('category') ? 'active' : '' }}">
                                {{ $t('كل الأقسام', 'All categories') }}
                            </a>
                            @foreach($categories as $category)
                                <a href="{{ route('shop.index', array_merge(request()->except('page'), ['category' => $category->slug])) }}" class="{{ request('category') === $category->slug ? 'active' : '' }}">
                                    {{ $category->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="filter-price-range">
                    <div class="filter-group">
                        <label class="form-label" for="min_price">{{ $t('أقل سعر', 'Min price') }}</label>
                        <input id="min_price" type="number" min="0" step="0.01" class="form-input" name="min_price" value="{{ request('min_price') }}" placeholder="0">
                    </div>
                    <div class="filter-group">
                        <label class="form-label" for="max_price">{{ $t('أعلى سعر', 'Max price') }}</label>
                        <input id="max_price" type="number" min="0" step="0.01" class="form-input" name="max_price" value="{{ request('max_price') }}" placeholder="99999">
                    </div>
                </div>

                <div class="filter-group">
                    <label class="form-label" for="sort">{{ $t('الترتيب', 'Sort by') }}</label>
                    <select id="sort" class="form-input" name="sort">
                        <option value="featured" @selected($sort === 'featured')>{{ $t('مميزة', 'Featured') }}</option>
                        <option value="newest" @selected($sort === 'newest')>{{ $t('الأحدث', 'Newest') }}</option>
                        <option value="rating" @selected($sort === 'rating')>{{ $t('الأعلى تقييمًا', 'Top rated') }}</option>
                        <option value="price_asc" @selected($sort === 'price_asc')>{{ $t('السعر: من الأقل للأعلى', 'Price: Low to high') }}</option>
                        <option value="price_desc" @selected($sort === 'price_desc')>{{ $t('السعر: من الأعلى للأقل', 'Price: High to low') }}</option>
                    </select>
                </div>

                <div class="filter-actions">
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-funnel"></i>
                        {{ $t('تطبيق الفلاتر', 'Apply Filters') }}
                    </button>
                    <a href="{{ $currentCategory ? route('shop.category', $currentCategory) : route('shop.index') }}" class="btn btn-ghost">
                        <i class="bi bi-arrow-counterclockwise"></i>
                        {{ $t('إعادة ضبط', 'Reset') }}
                    </a>
                </div>
            </form>
        </aside>

        <section class="shop-products">
            <div class="section-head" style="margin-bottom: 1rem;">
                <p><strong>{{ $products->total() }}</strong> {{ $t('منتج', 'products found') }}</p>
            </div>

            @if($products->isEmpty())
                <div class="empty-state">
                    <div class="empty-state-icon"><i class="bi bi-search"></i></div>
                    <h3 class="empty-state-title">{{ $t('لا توجد منتجات مطابقة للفلاتر', 'No products match your filters') }}</h3>
                    <p class="empty-state-description">{{ $t('جرّب تعديل نطاق السعر أو القسم أو كلمات البحث.', 'Try adjusting price range, category, or search terms.') }}</p>
                    <a href="{{ $currentCategory ? route('shop.category', $currentCategory) : route('shop.index') }}" class="btn btn-primary empty-state-action">
                        <i class="bi bi-arrow-counterclockwise"></i> {{ $t('إعادة ضبط الفلاتر', 'Reset Filters') }}
                    </a>
                </div>
            @else
                <div class="product-grid">
                    @foreach($products as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>

                @if($products->hasPages())
                <nav class="pagination-nav" aria-label="Products pagination">
                    {{ $products->links() }}
                </nav>
                @endif
            @endif
        </section>
    </div>
</div>

<style>
.shop-page-grid {
    display: grid;
    grid-template-columns: 260px 1fr;
    gap: 1.5rem;
    align-items: start;
}

.filter-price-range {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0.75rem;
}

.filter-actions {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    margin-top: 1rem;
}

.shop-products {
    min-height: 400px;
}

.pagination-nav {
    display: flex;
    justify-content: center;
    margin-top: 2rem;
    padding-top: 1.5rem;
    border-top: 1px solid var(--brand-border);
}

.pagination-nav .pagination {
    display: flex;
    gap: 0.375rem;
}

.pagination-nav .page-item {
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 40px;
    height: 40px;
    padding: 0 0.75rem;
    font-size: 0.875rem;
    font-weight: 500;
    color: var(--text-secondary);
    background: var(--surface-layer-0);
    border: 1px solid var(--brand-border);
    border-radius: 8px;
    transition: all 0.15s ease;
}

.pagination-nav .page-item:hover {
    background: var(--interactive-hover);
    border-color: var(--brand-primary);
    color: var(--brand-primary);
}

.pagination-nav .page-item.active {
    background: var(--brand-primary);
    border-color: var(--brand-primary);
    color: #fff;
}

@media (max-width: 1024px) {
    .shop-page-grid {
        grid-template-columns: 1fr;
    }

    .filter-panel {
        position: static;
    }
}
</style>
@endsection