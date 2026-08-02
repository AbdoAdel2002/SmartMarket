@extends('layouts.store')

@section('title', $displayName . ' - MarketHub')

@section('content')
@php
    $t = fn (string $ar, string $en) => app()->getLocale() === 'en' ? $en : $ar;
@endphp

<div class="product-page-shell" dir="rtl">
    <nav class="breadcrumb-nav" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">{{ $t('الرئيسية', 'Home') }}</a>
        <span class="breadcrumb-separator">/</span>

        @if($product->category)
            <a href="{{ route('shop.category', $product->category) }}">{{ $product->category->name }}</a>
            <span class="breadcrumb-separator">/</span>
        @endif

        <span>{{ \Illuminate\Support\Str::limit($displayName, 40) }}</span>
    </nav>

    <div class="product-show-grid">
        <section class="product-gallery-panel">
            <div class="product-gallery-fixed" dir="ltr">
                <div class="gallery-thumbs-fixed">
                    @foreach($images as $index => $image)
                        <button
                            type="button"
                            class="gallery-thumb-fixed {{ $index === 0 ? 'active' : '' }}"
                            data-full="{{ $image }}"
                            aria-label="Product image {{ $index + 1 }}"
                        >
                            <img src="{{ $image }}" alt="{{ $displayName }}">
                        </button>
                    @endforeach
                </div>

                <div class="gallery-main-fixed">
                    <img
                        id="mainProductImage"
                        src="{{ $images[0] }}"
                        alt="{{ $displayName }}"
                    >
                </div>
            </div>
        </section>

        <section class="product-info-panel">
            <h1 class="product-title">{{ $displayName }}</h1>

            @if($product->category)
                <a href="{{ route('shop.category', $product->category) }}" class="product-category-link">
                    {{ $product->category->name }}
                </a>
            @endif

            <div class="product-rating">
                <div class="stars">
                    @for($i = 1; $i <= 5; $i++)
                        <i class="bi {{ $i <= ($product->rating ?? 0) ? 'bi-star-fill' : 'bi-star' }}"></i>
                    @endfor
                </div>

                <span class="rating-value">{{ number_format((float) ($product->rating ?? 0), 1) }}</span>
                <span class="rating-count">({{ $product->reviews->count() }} {{ $t('تقييم', 'reviews') }})</span>
            </div>

            <div class="product-price-block">
                <span class="current-price">{{ \App\Support\Money::egp((float) $product->price) }}</span>

                @if($hasDiscount)
                    <span class="original-price">{{ \App\Support\Money::egp((float) $product->compare_at_price) }}</span>
                    <span class="badge badge-sale">-{{ $discount }}%</span>
                @endif
            </div>

            @if($stockQty > 0)
                <div class="stock-status in-stock">
                    <i class="bi bi-check-circle-fill"></i>

                    @if($stockQty < 10)
                        <span>{{ $t('متوفر', 'In Stock') }} - {{ $stockQty }} {{ $t('قطع متبقية', 'left') }}</span>
                    @else
                        <span>{{ $t('متوفر', 'In Stock') }}</span>
                    @endif
                </div>
            @else
                <div class="stock-status out-of-stock">
                    <i class="bi bi-x-circle-fill"></i>
                    <span>{{ $t('غير متوفر', 'Out of Stock') }}</span>
                </div>
            @endif

            <div class="delivery-info">
                <i class="bi bi-truck"></i>
                <span>{{ $t('توصيل خلال 2-5 أيام عمل', 'Delivery in 2-5 working days') }}</span>
            </div>

            @if(isset($productVariants) && $productVariants->isNotEmpty())
                <x-product-variants :variants="$productVariants" :current-product="$product" />
            @endif

            @if($product->description)
                <div class="product-description">
                    {{ $product->description }}
                </div>
            @endif

            <form action="{{ route('cart.add') }}" method="POST" class="add-to-cart-form">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">

                <div class="quantity-row">
                    <label>{{ $t('الكمية', 'Quantity') }}:</label>

                    <div class="quantity-input-group">
                        <button
                            type="button"
                            class="qty-btn"
                            onclick="this.nextElementSibling.value = Math.max(1, parseInt(this.nextElementSibling.value || 1) - 1)"
                        >
                            −
                        </button>

                        <input
                            type="number"
                            name="quantity"
                            value="1"
                            min="1"
                            max="{{ max(1, $stockQty) }}"
                        >

                        <button
                            type="button"
                            class="qty-btn"
                            onclick="this.previousElementSibling.value = Math.min({{ max(1, $stockQty) }}, parseInt(this.previousElementSibling.value || 1) + 1)"
                        >
                            +
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-add-to-cart" {{ $stockQty < 1 ? 'disabled' : '' }}>
                    <i class="bi bi-cart-plus"></i>
                    {{ $stockQty < 1 ? $t('غير متوفر', 'Out of Stock') : $t('أضف للسلة', 'Add to Cart') }}
                </button>
            </form>

            @auth
                <form action="{{ route('account.wishlist.toggle') }}" method="POST" class="wishlist-form">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <button
                        type="submit"
                        class="wishlist-button {{ $isWishlisted ? 'active' : '' }}"
                    >
                        <i class="bi {{ $isWishlisted ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                        <span>{{ $isWishlisted ? $t('في المفضلة', 'In Wishlist') : $t('إضافة للمفضلة', 'Add to Wishlist') }}</span>
                    </button>
                </form>

                @if($isWishlisted)
                    <small class="wishlist-note">
                        {{ $t('المنتج موجود في المفضلة', 'Already in your wishlist') }}
                    </small>
                @endif
            @endauth
        </section>
    </div>

    @include('partials.product-reviews', ['product' => $product])

    @if($relatedProducts->isNotEmpty())
        <section class="amazon-related-section">
            <div class="amazon-related-header">
                <h2>منتجات متعلقة بهذا المنتج</h2>

                <div class="amazon-related-arrows">
                    <button type="button" onclick="scrollRelatedProducts(-1)">‹</button>
                    <button type="button" onclick="scrollRelatedProducts(1)">›</button>
                </div>
            </div>

            <div class="amazon-related-slider" id="relatedProductsSlider">
                @foreach($relatedProducts as $related)
                    @php
                        $relatedImage = $related->featured_image_url
                            ?? ($related->featured_image ? asset('storage/' . $related->featured_image) : null)
                            ?? $related->main_image_url
                            ?? asset('images/placeholder.png');

                        $relatedHasDiscount = $related->compare_at_price && $related->compare_at_price > $related->price;

                        $relatedDiscount = $relatedHasDiscount
                            ? round((($related->compare_at_price - $related->price) / $related->compare_at_price) * 100)
                            : null;

                        $relatedName = $related->display_name ?? $related->name;
                    @endphp

                    <article class="amazon-related-card">
                        <a href="{{ route('shop.show', $related->slug) }}" class="amazon-related-image">
                            @if($relatedHasDiscount)
                                <span class="amazon-related-discount">{{ $relatedDiscount }}%-</span>
                            @endif

                            @if($relatedImage)
                                <img src="{{ $relatedImage }}" alt="{{ $relatedName }}">
                            @else
                                <span class="related-placeholder">📦</span>
                            @endif
                        </a>

                        <div class="amazon-related-body">
                            <a href="{{ route('shop.show', $related->slug) }}" class="amazon-related-title">
                                {{ $relatedName }}
                            </a>

                            <div class="amazon-related-rating">
                                <span>★</span>
                                <strong>{{ number_format((float) $related->rating, 1) }}</strong>
                                <small>({{ $related->reviews_count ?? 0 }})</small>
                            </div>

                            <div class="amazon-related-price">
                                E.P {{ number_format((float) $related->price, 2) }}
                            </div>

                            @if($relatedHasDiscount)
                                <div class="amazon-related-old-price">
                                    E.P {{ number_format((float) $related->compare_at_price, 2) }}
                                </div>
                            @endif

                            <form method="POST" action="{{ route('cart.add') }}">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $related->id }}">
                                <button type="submit" class="amazon-related-cart">
                                    أضف للسلة
                                </button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif
</div>

<div id="galleryModal" class="gallery-modal">
    <button type="button" class="gallery-close-btn" onclick="closeGalleryModal(event)" aria-label="Close">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="18" y1="6" x2="6" y2="18"></line>
            <line x1="6" y1="6" x2="18" y2="18"></line>
        </svg>
    </button>

    <div class="gallery-modal-content">
        <div class="gallery-modal-image-section">
            <button type="button" class="gallery-zoom-btn gallery-zoom-in" onclick="zoomGallery(0.25)" aria-label="Zoom in">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
            </button>

            <button type="button" class="gallery-zoom-btn gallery-zoom-out" onclick="zoomGallery(-0.25)" aria-label="Zoom out">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
            </button>

            <img id="galleryModalImage" src="" alt="{{ $displayName }}" class="gallery-modal-main-image">
        </div>

        <div class="gallery-modal-details">
            <h2 class="gallery-modal-title">{{ $displayName }}</h2>

            @if($product->description)
                <div class="gallery-modal-description">{{ $product->description }}</div>
            @endif

            <div class="gallery-modal-thumbs-label">{{ count($images) }} {{ $t('صور', 'images') }}</div>

            <div class="gallery-modal-thumbs-list">
                @foreach($images as $index => $image)
                    <button
                        type="button"
                        class="gallery-modal-thumb {{ $index === 0 ? 'active' : '' }}"
                        data-index="{{ $index }}"
                        onclick="selectModalImage({{ $index }})"
                        aria-label="Image {{ $index + 1 }}"
                    >
                        <img src="{{ $image }}" alt="{{ $displayName }} {{ $index + 1 }}">
                    </button>
                @endforeach
            </div>
        </div>
    </div>
</div>

<script>
let selectedIndex = 0;
let zoomLevel = 1;
const galleryImages = @json($images);

function selectMainImage(index) {
    selectedIndex = index;

    const mainImage = document.getElementById('mainProductImage');
    const thumbs = document.querySelectorAll('.gallery-thumb-fixed');

    if (mainImage && galleryImages[index]) {
        mainImage.src = galleryImages[index];
    }

    thumbs.forEach(function (thumb, i) {
        thumb.classList.toggle('active', i === index);
    });
}

function openGalleryModal(index) {
    selectedIndex = index ?? selectedIndex;
    zoomLevel = 1;

    const modal = document.getElementById('galleryModal');
    const image = document.getElementById('galleryModalImage');

    if (!modal || !image) return;

    image.src = galleryImages[selectedIndex] || galleryImages[0];
    image.style.transform = 'scale(1)';

    modal.classList.add('active');
    document.body.style.overflow = 'hidden';

    updateModalThumbs();
}

function closeGalleryModal(event) {
    if (event) {
        event.preventDefault();
        event.stopPropagation();
    }

    const modal = document.getElementById('galleryModal');

    if (modal) {
        modal.classList.remove('active');
    }

    document.body.style.overflow = '';
}

function selectModalImage(index) {
    selectedIndex = index;
    zoomLevel = 1;

    const image = document.getElementById('galleryModalImage');

    if (image && galleryImages[index]) {
        image.src = galleryImages[index];
        image.style.transform = 'scale(1)';
        image.style.transformOrigin = 'center center';
    }

    updateModalThumbs();
}

function updateModalThumbs() {
    document.querySelectorAll('.gallery-modal-thumb').forEach(function (thumb, i) {
        thumb.classList.toggle('active', i === selectedIndex);
    });
}

function zoomGallery(delta) {
    const image = document.getElementById('galleryModalImage');

    if (!image) return;

    zoomLevel = Math.max(1, Math.min(3, zoomLevel + delta));
    image.style.transition = 'transform 0.2s ease';
    image.style.transform = 'scale(' + zoomLevel + ')';
}

function scrollRelatedProducts(direction) {
    const slider = document.getElementById('relatedProductsSlider');

    if (!slider) return;

    slider.scrollBy({
        left: direction * 320,
        behavior: 'smooth'
    });
}

document.addEventListener('DOMContentLoaded', function () {
    const mainContainer = document.querySelector('.gallery-main-fixed');

    if (mainContainer) {
        mainContainer.addEventListener('click', function (e) {
            e.preventDefault();
            openGalleryModal(selectedIndex);
        });
    }

    document.querySelectorAll('.gallery-thumb-fixed').forEach(function (thumb, index) {
        thumb.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            selectMainImage(index);
        });
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeGalleryModal(e);
        }
    });

    const modalEl = document.getElementById('galleryModal');

    if (modalEl) {
        modalEl.addEventListener('click', function (e) {
            if (e.target === this) {
                closeGalleryModal(e);
            }
        });
    }

    const modalImagePanel = document.querySelector('.gallery-modal-image-section');
    const modalImage = document.getElementById('galleryModalImage');
    let isModalZoomed = false;

    if (modalImagePanel && modalImage) {
        modalImagePanel.style.cursor = 'zoom-in';
        modalImage.style.transition = 'transform 0.18s ease';

        modalImagePanel.addEventListener('click', function (e) {
            e.preventDefault();

            isModalZoomed = !isModalZoomed;

            if (isModalZoomed) {
                modalImage.style.transform = 'scale(2)';
                modalImagePanel.classList.add('is-zoomed');
            } else {
                modalImage.style.transform = 'scale(1)';
                modalImage.style.transformOrigin = 'center center';
                modalImagePanel.classList.remove('is-zoomed');
            }
        });

        modalImagePanel.addEventListener('mousemove', function (e) {
            if (!isModalZoomed) return;

            const rect = modalImagePanel.getBoundingClientRect();
            const x = (e.clientX - rect.left) / rect.width;
            const y = (e.clientY - rect.top) / rect.height;

            modalImage.style.transformOrigin = (x * 100) + '% ' + (y * 100) + '%';
        });
    }
});
</script>

<style>
.product-page-shell {
    max-width: 1280px;
    margin: 0 auto;
    padding: 32px 24px;
}

.breadcrumb-nav {
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    gap: .5rem;
    flex-wrap: wrap;
    font-size: .9rem;
    color: #475569;
}

.breadcrumb-nav a {
    color: #334155;
    text-decoration: none;
}

.breadcrumb-separator {
    color: #94a3b8;
}

.product-show-grid {
    display: grid;
    grid-template-columns: minmax(360px, 0.9fr) minmax(520px, 1.1fr);
    gap: 36px;
    align-items: start;
    direction: rtl;
}

.product-info-panel {
    min-width: 0;
    order: 2;
}

.product-gallery-panel {
    min-width: 0;
    order: 1;
}

.product-title {
    font-size: 1.75rem;
    font-weight: 600;
    margin: 0 0 12px;
    line-height: 1.4;
    color: #111827;
}

.product-category-link {
    color: #007185;
    text-decoration: none;
    font-size: 0.9rem;
    display: block;
    margin-bottom: 8px;
}

.product-rating {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 16px;
}

.product-rating .stars i {
    color: #f59e0b;
}

.product-price-block {
    margin-bottom: 20px;
    padding: 16px;
    background: #f8f8f8;
    border-radius: 8px;
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.current-price {
    font-size: 1.75rem;
    font-weight: 700;
    color: #1f1f1f;
}

.original-price {
    font-size: 1rem;
    color: #767676;
    text-decoration: line-through;
}

.stock-status {
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 6px;
    font-weight: 700;
}

.stock-status.in-stock {
    color: #067a1e;
}

.stock-status.out-of-stock {
    color: #c00;
}

.delivery-info {
    padding: 12px 0;
    border-top: 1px solid #e5e5e5;
    border-bottom: 1px solid #e5e5e5;
    margin: 16px 0;
    display: flex;
    align-items: center;
    gap: 8px;
}

.product-description {
    margin: 20px 0;
    line-height: 1.7;
    color: #333;
}

.add-to-cart-form {
    margin-top: 24px;
}

.quantity-row {
    display: flex;
    gap: 12px;
    align-items: center;
    margin-bottom: 16px;
}

.quantity-row label {
    font-weight: 600;
}

.quantity-input-group {
    display: flex;
    border: 1px solid #d5d9d9;
    border-radius: 8px;
    overflow: hidden;
}

.qty-btn {
    width: 40px;
    height: 40px;
    border: none;
    background: #f0f0f0;
    cursor: pointer;
    font-size: 1.2rem;
}

.quantity-input-group input {
    width: 60px;
    height: 40px;
    border: none;
    text-align: center;
    font-size: 1rem;
}

.btn-add-to-cart {
    width: 100%;
    padding: 14px 24px;
    background: #ffa41c;
    border: none;
    border-radius: 24px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    color: #111;
}

.btn-add-to-cart:disabled {
    opacity: .65;
    cursor: not-allowed;
}

.wishlist-form {
    margin-top: 12px;
}

.wishlist-button {
    width: 100%;
    min-height: 54px;
    border-radius: 18px;
    border: 1px solid rgba(15,23,42,0.12);
    background: #ffffff;
    color: #334155;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
    font-size: 1rem;
    font-weight: 700;
    transition: all 0.25s ease;
    cursor: pointer;
}

.wishlist-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

.wishlist-button.active {
    background: rgba(239, 68, 68, 0.08);
    border-color: rgba(239, 68, 68, 0.3);
    color: #ef4444;
}

.wishlist-button.active i {
    color: #ef4444;
}

.wishlist-note {
    display: block;
    text-align: center;
    color: #ef4444;
    font-size: 0.8rem;
    margin-top: 6px;
}

.product-gallery-fixed {
    display: flex;
    gap: 16px;
    align-items: flex-start;
    width: 100%;
}

.gallery-thumbs-fixed {
    width: 82px;
    flex: 0 0 82px;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.gallery-thumb-fixed {
    width: 78px;
    height: 78px;
    border: 1px solid #d5d9d9;
    border-radius: 8px;
    background: #fff;
    padding: 4px;
    cursor: pointer;
}

.gallery-thumb-fixed.active {
    border: 2px solid #007185;
    box-shadow: 0 0 0 2px #c8f3ff;
}

.gallery-thumb-fixed img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: block;
}

.gallery-main-fixed {
    flex: 1;
    height: 620px;
    border: 1px solid #d9e2ef;
    border-radius: 14px;
    background: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    cursor: pointer;
}

#mainProductImage {
    width: 100%;
    height: 100%;
    object-fit: contain;
    object-position: center;
    display: block;
    cursor: pointer;
}

/* Related products */
.amazon-related-section {
    margin: 3rem auto;
    padding: 1.5rem;
    background: #fff;
    border: 1px solid #dbe3ef;
    border-radius: 18px;
}

.amazon-related-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 1rem;
    gap: 1rem;
}

.amazon-related-header h2 {
    margin: 0;
    font-size: 1.35rem;
    font-weight: 900;
    color: #0f172a;
}

.amazon-related-arrows {
    display: flex;
    gap: .5rem;
}

.amazon-related-arrows button {
    width: 34px;
    height: 34px;
    border-radius: 999px;
    border: 1px solid #cbd5e1;
    background: #fff;
    cursor: pointer;
    font-size: 1.4rem;
    line-height: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.amazon-related-slider {
    display: flex;
    gap: 1rem;
    overflow-x: auto;
    scroll-behavior: smooth;
    padding-bottom: .5rem;
}

.amazon-related-slider::-webkit-scrollbar {
    height: 8px;
}

.amazon-related-slider::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 999px;
}

.amazon-related-card {
    flex: 0 0 180px;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    background: #fff;
    overflow: hidden;
    transition: .2s ease;
}

.amazon-related-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 26px rgba(15, 23, 42, .12);
}

.amazon-related-image {
    position: relative;
    height: 170px;
    background: #f8fafc;
    display: grid;
    place-items: center;
    text-decoration: none;
    overflow: hidden;
}

.amazon-related-image img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: block;
}

.amazon-related-discount {
    position: absolute;
    top: .5rem;
    inset-inline-start: .5rem;
    background: #ef4444;
    color: #fff;
    padding: .2rem .45rem;
    border-radius: 8px;
    font-size: .75rem;
    font-weight: 900;
    z-index: 2;
}

.related-placeholder {
    font-size: 2rem;
    line-height: 1;
}

.amazon-related-body {
    padding: .75rem;
}

.amazon-related-title {
    display: block;
    color: #0f172a;
    font-size: .9rem;
    font-weight: 800;
    line-height: 1.45;
    text-decoration: none;
    min-height: 42px;
}

.amazon-related-rating {
    margin-top: .4rem;
    color: #f59e0b;
    font-size: .85rem;
}

.amazon-related-rating small {
    color: #64748b;
}

.amazon-related-price {
    margin-top: .35rem;
    color: #0f172a;
    font-size: 1rem;
    font-weight: 900;
}

.amazon-related-old-price {
    color: #64748b;
    font-size: .8rem;
    text-decoration: line-through;
}

.amazon-related-cart {
    width: 100%;
    margin-top: .6rem;
    border: 0;
    border-radius: 999px;
    background: #f59e0b;
    color: #111827;
    padding: .55rem;
    font-weight: 900;
    cursor: pointer;
}

/* Gallery modal */
.gallery-modal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 9999;
    background: rgba(15, 15, 15, 0.92);
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
}

.gallery-modal.active {
    display: flex;
}

.gallery-modal-content {
    display: flex;
    max-width: 95vw;
    max-height: 95vh;
    background: #fff;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
}

.gallery-modal-image-section {
    position: relative;
    width: min(65vw, 800px);
    height: 90vh;
    max-height: 90vh;
    background: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    cursor: zoom-in;
}

.gallery-modal-image-section.is-zoomed {
    cursor: zoom-out;
}

.gallery-modal-main-image {
    max-width: 100%;
    max-height: 90vh;
    width: auto;
    height: auto;
    object-fit: contain;
    object-position: center;
    transition: transform 0.18s ease, opacity 0.2s ease;
    transform-origin: center center;
}

.gallery-zoom-btn {
    position: absolute;
    left: 20px;
    width: 44px;
    height: 44px;
    border-radius: 50%;
    border: 1px solid #d5d9d9;
    background: #fff;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #333;
    transition: background 0.15s, box-shadow 0.15s;
    z-index: 10;
}

.gallery-zoom-btn:hover {
    background: #f0f0f0;
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
}

.gallery-zoom-out {
    top: 60px;
}

.gallery-zoom-in {
    top: 115px;
}

.gallery-modal-details {
    width: 320px;
    min-width: 280px;
    max-width: 360px;
    height: 90vh;
    max-height: 90vh;
    padding: 24px;
    overflow-y: auto;
    background: #fff;
    border-right: 1px solid #e7e7e7;
}

.gallery-modal-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: #111;
    margin-bottom: 16px;
    line-height: 1.4;
}

.gallery-modal-description {
    font-size: 0.875rem;
    color: #555;
    line-height: 1.6;
    margin-bottom: 20px;
    max-height: 200px;
    overflow-y: auto;
}

.gallery-modal-thumbs-label {
    font-size: 0.75rem;
    color: #888;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 12px;
}

.gallery-modal-thumbs-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.gallery-modal-thumb {
    width: 100%;
    height: 70px;
    border: 1px solid #d5d9d9;
    border-radius: 6px;
    background: #fff;
    padding: 4px;
    cursor: pointer;
    transition: border-color 0.15s, box-shadow 0.15s;
    overflow: hidden;
}

.gallery-modal-thumb:hover {
    border-color: #888;
}

.gallery-modal-thumb.active {
    border: 2px solid #007185;
    box-shadow: 0 0 0 2px #c8f3ff;
}

.gallery-modal-thumb img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: block;
}

.gallery-close-btn {
    position: fixed;
    top: 16px;
    left: 16px;
    z-index: 10001;
    width: 44px;
    height: 44px;
    border: none;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    transition: background 0.15s;
}

.gallery-close-btn:hover {
    background: rgba(255, 255, 255, 0.25);
}

/* Responsive */
@media (max-width: 900px) {
    .gallery-modal-content {
        flex-direction: column;
        max-width: 100vw;
        max-height: 100vh;
    }

    .gallery-modal-image-section {
        width: 100%;
        height: 60vh;
        max-height: 60vh;
    }

    .gallery-modal-details {
        width: 100%;
        min-width: unset;
        max-width: unset;
        height: 40vh;
        max-height: 40vh;
        border-right: none;
        border-top: 1px solid #e7e7e7;
    }

    .gallery-modal-thumbs-list {
        flex-direction: row;
        overflow-x: auto;
        padding-bottom: 8px;
    }

    .gallery-modal-thumb {
        width: 60px;
        height: 60px;
        flex-shrink: 0;
    }

    .gallery-zoom-btn {
        display: none;
    }
}

@media (max-width: 768px) {
    .product-show-grid {
        grid-template-columns: 1fr;
    }

    .product-info-panel {
        order: 2;
    }

    .product-gallery-panel {
        order: 1;
    }

    .product-gallery-fixed {
        flex-direction: column-reverse;
    }

    .gallery-thumbs-fixed {
        width: 100%;
        flex-direction: row;
        overflow-x: auto;
    }

    .gallery-main-fixed {
        width: 100%;
        height: 420px;
    }
}

@media (max-width: 640px) {
    .amazon-related-card {
        flex: 0 0 160px;
    }

    .amazon-related-image {
        height: 140px;
    }

    .amazon-related-title {
        font-size: .82rem;
    }
}
</style>
@endsection