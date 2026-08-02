@php
    $currentPrice = (float) $product->price;
    $oldPrice = $product->compare_at_price ? (float) $product->compare_at_price : null;
    $stockQty = $product->stock_quantity ?? 0;
    $mainImage = $product->main_image_url ?? $product->image_url;
    $t = fn (string $ar, string $en) => app()->getLocale() === 'en' ? $en : $ar;
@endphp

<article class="product-card">
    <a href="{{ route('shop.show', $product) }}" class="product-image-wrap" aria-label="عرض {{ $product->display_name }}">
        @if($stockQty > 0 && $stockQty <= 5)
            <span class="urgency-badge" style="position:absolute;top:0.5rem;right:0.5rem;z-index:5;">
                <i class="bi bi-fire"></i>
            </span>
        @endif
        @if($mainImage)
            <img src="{{ $mainImage }}" alt="{{ $product->display_name }}" loading="lazy">
        @else
            <div style="height:100%;"></div>
        @endif
    </a>

    <div class="product-content">
        <div class="product-category">{{ $product->category?->name }}</div>
        <h3 class="product-name"><a href="{{ route('shop.show', $product) }}">{{ $product->display_name }}</a></h3>

        <div class="product-pricing">
            <span class="price-now">{{ \App\Support\Money::egp($currentPrice) }}</span>
            @if($oldPrice && $oldPrice > $currentPrice)
                <span class="price-old">{{ \App\Support\Money::egp($oldPrice) }}</span>
            @endif
        </div>

        @if($stockQty > 0 && $stockQty <= 10)
            <div class="stock-indicator {{ $stockQty <= 5 ? 'low-stock' : '' }}" style="margin-top:0.35rem;">
                {{ $stockQty <= 5 ? $stockQty . ' left!' : $stockQty . ' left' }}
            </div>
        @endif

        <div class="rating-row">
            <i class="bi bi-star-fill"></i>
            {{ number_format((float) ($product->rating ?? 0), 1) }}
            <span class="meta-note">({{ $product->reviews_count ?? $product->reviews()->count() }} تقييم)</span>
        </div>

        <div style="display:grid;grid-template-columns:1fr auto;gap:0.5rem;margin-top:0.7rem;">
            <form action="{{ route('cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="quantity" value="1">
                <button class="btn-primary-brand" style="width:100%;" {{ $product->stock_quantity < 1 ? 'disabled' : '' }}>
                    {{ $product->stock_quantity < 1 ? 'نفدت الكمية' : 'أضف للسلة' }}
                </button>
            </form>

            @auth
                @php
                    $inWishlist = false;
                    if (auth()->check()) {
                        static $userWishlistIds = null;
                        if ($userWishlistIds === null) {
                            $userWishlistIds = \App\Models\Wishlist::where('user_id', auth()->id())->pluck('product_id')->toArray();
                        }
                        $inWishlist = in_array($product->id, $userWishlistIds);
                    }
                @endphp
                <form action="{{ route('account.wishlist.toggle') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <button type="submit" class="btn-outline-brand {{ $inWishlist ? 'active' : '' }}" title="{{ $t('إضافة أو إزالة من المفضلة', 'Toggle wishlist') }}" style="{{ $inWishlist ? 'background: var(--brand-primary); color: white;' : '' }}">
                        <i class="bi {{ $inWishlist ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                    </button>
                </form>
            @endauth
        </div>
    </div>
</article>

