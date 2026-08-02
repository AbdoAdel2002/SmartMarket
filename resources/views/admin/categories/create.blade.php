@extends('layouts.admin')

@section('title', app()->getLocale() === 'en' ? 'Create Category - MarketHub Admin' : 'إضافة قسم - MarketHub Admin')

@section('content')
@php
    $t = fn (string $ar, string $en) => app()->getLocale() === 'en' ? $en : $ar;
@endphp
<div class="section-head">
    <div>
        <h2>{{ $t('إضافة قسم', 'Add Category') }}</h2>
        <p>{{ $t('أنشئ قسمًا جديدًا لتنظيم منتجات المتجر.', 'Create a new department for storefront organization.') }}</p>
    </div>
    <a href="{{ route('legacy-admin.categories.index') }}" class="btn-muted-brand">{{ $t('الرجوع للأقسام', 'Back to Categories') }}</a>
</div>

<section class="surface-card" style="padding:1rem;">
    <form action="{{ route('legacy-admin.categories.store') }}" method="POST" style="display:grid;gap:1rem;">
        @csrf
        @include('admin.categories._form')

        <div>
            <button class="btn-primary-brand">{{ $t('إنشاء القسم', 'Create Category') }}</button>
        </div>
    </form>
</section>
@endsection

