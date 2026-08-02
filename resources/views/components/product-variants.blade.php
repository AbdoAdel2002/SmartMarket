@props([
    'variants' => collect(),
    'currentProduct' => null,
])

@php
    $t = fn(string $ar, string $en) => app()->getLocale() === 'en' ? $en : $ar;
    $hasVariants = $variants->isNotEmpty();
    $directCategoryName = $currentProduct?->directProductCategory?->name;
    $variantLabel = $directCategoryName ?? $t('اللون', 'Color');

    $allVariants = collect();
    if ($currentProduct) {
        $allVariants->push($currentProduct);
    }
    $allVariants = $allVariants->merge($variants)->filter();
@endphp

@if($hasVariants)
<section class="amazon-variants" aria-label="{{ $t('اختر نوع المنتج', 'Select Product Variant') }}">
    <div class="amazon-variants-title">
        <strong>{{ $variantLabel }}:</strong>
        <span>{{ $currentProduct?->name ?? '' }}</span>
    </div>

    <div class="amazon-variants-grid">
        @foreach($allVariants as $item)
            @php
                $isActive = $item->id === $currentProduct?->id;
                $isOutOfStock = ! ($item->stock_quantity ?? 0);

                $image = $item->featured_image_url
                    ?? ($item->featured_image ? asset('storage/' . $item->featured_image) : null);

                $hasDiscount = $item->compare_at_price && $item->compare_at_price > $item->price;
                $discount = $hasDiscount
                    ? round((($item->compare_at_price - $item->price) / $item->compare_at_price) * 100)
                    : null;

                $variantDisplayName = $item->name;
            @endphp

            <a href="{{ route('shop.show', $item->slug) }}"
               class="amazon-variant-card {{ $isActive ? 'active' : '' }} {{ $isOutOfStock ? 'out-of-stock' : '' }}"
               aria-label="{{ $variantDisplayName }}">

                @if($isActive)
                    <span class="amazon-variant-check">✓</span>
                @endif

                @if($hasDiscount)
                    <span class="amazon-variant-discount">{{ $discount }}%-</span>
                @endif

                <div class="amazon-variant-image">
                    @if($image)
                        <img src="{{ $image }}" alt="{{ $variantDisplayName }}">
                    @else
                        <span style="font-size:2rem;">📦</span>
                    @endif
                </div>

                <div class="amazon-variant-name">{{ $variantDisplayName }}</div>

                <div class="amazon-variant-price">
                    E.P {{ number_format((float) $item->price, 2) }}
                </div>

                @if($hasDiscount)
                    <div class="amazon-variant-old-price">
                        E.P {{ number_format((float) $item->compare_at_price, 2) }}
                    </div>
                @endif
            </a>
        @endforeach
    </div>
</section>

<style>
.amazon-variants {
    margin: 1.25rem 0;
    background: transparent;
}

.amazon-variants-title {
    margin-bottom: .75rem;
    font-size: 1rem;
    color: #111827;
}

.amazon-variants-title strong {
    font-weight: 800;
}

.amazon-variants-title span {
    color: #334155;
    font-weight: 700;
}

.amazon-variants-grid {
    display: flex;
    gap: .75rem;
    overflow-x: auto;
    padding: .25rem .1rem .5rem;
    scrollbar-width: thin;
    scrollbar-color: #cbd5e1 transparent;
}

.amazon-variants-grid::-webkit-scrollbar {
    height: 6px;
}

.amazon-variants-grid::-webkit-scrollbar-track {
    background: transparent;
}

.amazon-variants-grid::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 3px;
}

.amazon-variant-card {
    position: relative;
    flex: 0 0 118px;
    min-height: 190px;
    padding: .55rem;
    border: 1px dashed #94a3b8;
    border-radius: 14px;
    background: #ffffff;
    color: #111827;
    text-decoration: none;
    transition: .2s ease;
}

.amazon-variant-card:hover {
    border-color: #2563eb;
    box-shadow: 0 8px 18px rgba(15,23,42,.12);
    transform: translateY(-2px);
}

.amazon-variant-card.active {
    border: 2px solid #2563eb;
    box-shadow: 0 0 0 3px rgba(37,99,235,.12);
}

.amazon-variant-card.out-of-stock {
    opacity: 0.5;
    pointer-events: none;
}

.amazon-variant-check {
    position: absolute;
    top: .45rem;
    inset-inline-end: .45rem;
    width: 26px;
    height: 26px;
    border-radius: 999px;
    background: #2563eb;
    color: #fff;
    display: grid;
    place-items: center;
    font-weight: 900;
    z-index: 3;
}

.amazon-variant-discount {
    position: absolute;
    top: .45rem;
    inset-inline-start: .45rem;
    background: #ef4444;
    color: #fff;
    font-size: .72rem;
    font-weight: 900;
    padding: .2rem .4rem;
    border-radius: 8px;
    z-index: 3;
}

.amazon-variant-image {
    height: 92px;
    background: #f8fafc;
    border-radius: 10px;
    display: grid;
    place-items: center;
    overflow: hidden;
    margin-bottom: .55rem;
}

.amazon-variant-image img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

.amazon-variant-name {
    font-size: .9rem;
    font-weight: 800;
    line-height: 1.35;
    margin-bottom: .35rem;
}

.amazon-variant-price {
    font-size: .9rem;
    font-weight: 900;
    color: #111827;
}

.amazon-variant-old-price {
    font-size: .78rem;
    color: #64748b;
    text-decoration: line-through;
    margin-top: .2rem;
}

@media (max-width: 640px) {
    .amazon-variant-card {
        flex: 0 0 100px;
        min-height: 170px;
        padding: .45rem;
    }

    .amazon-variant-image {
        height: 75px;
    }

    .amazon-variant-name {
        font-size: .78rem;
    }

    .amazon-variant-price {
        font-size: .8rem;
    }
}

[dir="rtl"] .amazon-variants-grid {
    flex-direction: row-reverse;
}

[dir="rtl"] .amazon-variant-discount {
    inset-inline-start: auto;
    inset-inline-end: .45rem;
}

[dir="rtl"] .amazon-variant-check {
    inset-inline-end: auto;
    inset-inline-start: .45rem;
}
</style>
@endif