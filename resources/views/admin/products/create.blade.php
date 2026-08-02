@extends('layouts.admin')

@section('title', app()->getLocale() === 'en' ? 'Create Product - MarketHub Admin' : 'إضافة منتج - MarketHub Admin')

@section('content')
@php
    $t = fn (string $ar, string $en) => app()->getLocale() === 'en' ? $en : $ar;
@endphp
<div class="section-head">
    <div>
        <h2>{{ $t('إضافة منتج', 'Add Product') }}</h2>
        <p>{{ $t('أنشئ منتجًا جديدًا بالأسعار وبيانات المخزون.', 'Create a new catalog item with pricing and inventory data.') }}</p>
    </div>
    <a href="{{ route('legacy-admin.products.index') }}" class="btn-muted-brand">{{ $t('الرجوع للمنتجات', 'Back to Products') }}</a>
</div>

<section class="surface-card" style="padding:1rem;">
    <form action="{{ route('legacy-admin.products.store') }}" method="POST" style="display:grid;gap:1rem;">
        @csrf
        @include('admin.products._form')

        <div>
            <button class="btn-primary-brand">{{ $t('إنشاء المنتج', 'Create Product') }}</button>
        </div>
    </form>
</section>
@endsection

