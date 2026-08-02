@extends('layouts.admin')

@section('title', app()->getLocale() === 'en' ? 'Edit Product - MarketHub Admin' : 'تعديل منتج - MarketHub Admin')

@section('content')
@php
    $t = fn (string $ar, string $en) => app()->getLocale() === 'en' ? $en : $ar;
@endphp
<div class="section-head">
    <div>
        <h2>{{ $t('تعديل المنتج', 'Edit Product') }}</h2>
        <p>{{ $t('تحديث تفاصيل المنتج والسعر والمخزون.', 'Update catalog details, pricing, and stock.') }}</p>
    </div>
    <a href="{{ route('legacy-admin.products.index') }}" class="btn-muted-brand">{{ $t('الرجوع للمنتجات', 'Back to Products') }}</a>
</div>

<section class="surface-card" style="padding:1rem;">
    <form action="{{ route('legacy-admin.products.update', $product) }}" method="POST" style="display:grid;gap:1rem;">
        @csrf
        @method('PUT')
        @include('legacy-admin.products._form')

        <div>
            <button class="btn-primary-brand">{{ $t('تحديث المنتج', 'Update Product') }}</button>
        </div>
    </form>
</section>
@endsection

