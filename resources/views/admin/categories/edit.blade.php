@extends('layouts.admin')

@section('title', app()->getLocale() === 'en' ? 'Edit Category - MarketHub Admin' : 'تعديل قسم - MarketHub Admin')

@section('content')
@php
    $t = fn (string $ar, string $en) => app()->getLocale() === 'en' ? $en : $ar;
@endphp
<div class="section-head">
    <div>
        <h2>{{ $t('تعديل القسم', 'Edit Category') }}</h2>
        <p>{{ $t('تحديث الاسم والوصف والرابط والهيكل.', 'Update name, slug, description, and hierarchy.') }}</p>
    </div>
    <a href="{{ route('legacy-admin.categories.index') }}" class="btn-muted-brand">{{ $t('الرجوع للأقسام', 'Back to Categories') }}</a>
</div>

<section class="surface-card" style="padding:1rem;">
    <form action="{{ route('legacy-admin.categories.update', $category) }}" method="POST" style="display:grid;gap:1rem;">
        @csrf
        @method('PUT')
        @include('admin.categories._form')

        <div>
            <button class="btn-primary-brand">{{ $t('تحديث القسم', 'Update Category') }}</button>
        </div>
    </form>
</section>
@endsection

