@extends('layouts.admin')

@section('title', app()->getLocale() === 'en' ? 'Manage Products - MarketHub Admin' : 'إدارة المنتجات - MarketHub Admin')

@section('content')
@php
    $t = fn (string $ar, string $en) => app()->getLocale() === 'en' ? $en : $ar;
@endphp
<div class="section-head">
    <div>
        <h2>{{ $t('المنتجات', 'Products') }}</h2>
        <p>{{ $t('إدارة الكتالوج والأسعار وتوفر المخزون.', 'Manage catalog entries, pricing, and stock availability.') }}</p>
    </div>
    <a href="{{ route('legacy-admin.products.create') }}" class="btn-primary-brand"><i class="bi bi-plus-lg"></i> {{ $t('إضافة منتج', 'Add Product') }}</a>
</div>

<section class="surface-card" style="padding:1rem;margin-bottom:1rem;">
    <form method="GET" action="{{ route('legacy-admin.products.index') }}" class="grid-4">
        <div>
            <label class="label" for="q">{{ $t('بحث', 'Search') }}</label>
            <input id="q" type="search" name="q" class="field" value="{{ request('q') }}" placeholder="{{ $t('الاسم أو SKU', 'Name or SKU') }}">
        </div>
        <div>
            <label class="label" for="category_id">{{ $t('القسم', 'Category') }}</label>
            <select id="category_id" name="category_id" class="select">
                <option value="">{{ $t('كل الأقسام', 'All categories') }}</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected((int) request('category_id') === $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="label" for="status">{{ $t('الحالة', 'Status') }}</label>
            <select id="status" name="status" class="select">
                <option value="">{{ $t('الكل', 'All') }}</option>
                <option value="active" @selected(request('status') === 'active')>{{ $t('نشط', 'Active') }}</option>
                <option value="inactive" @selected(request('status') === 'inactive')>{{ $t('غير نشط', 'Inactive') }}</option>
            </select>
        </div>
        <div style="display:flex;align-items:flex-end;gap:0.45rem;">
            <button class="btn-primary-brand" style="flex:1;">{{ $t('تصفية', 'Filter') }}</button>
            <a href="{{ route('legacy-admin.products.index') }}" class="btn-muted-brand">{{ $t('إعادة ضبط', 'Reset') }}</a>
        </div>
    </form>
</section>

<section class="surface-card" style="padding:1rem;">
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>{{ $t('المنتج', 'Product') }}</th>
                    <th>{{ $t('القسم', 'Category') }}</th>
                    <th>{{ $t('السعر', 'Price') }}</th>
                    <th>{{ $t('المخزون', 'Stock') }}</th>
                    <th>{{ $t('الحالة', 'State') }}</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>#{{ $product->id }}</td>
                        <td>
                            <strong>{{ $product->name }}</strong>
                            <div class="meta-note">{{ $product->sku }}</div>
                        </td>
                        <td>{{ $product->category->name ?? '-' }}</td>
                        <td>{{ \App\Support\Money::egp((float) $product->price) }}</td>
                        <td>{{ $product->stock_quantity }}</td>
                        <td>
                            @if($product->is_active)
                                <span class="status-pill completed">{{ $t('نشط', 'Active') }}</span>
                            @else
                                <span class="status-pill cancelled">{{ $t('غير نشط', 'Inactive') }}</span>
                            @endif
                        </td>
                        <td>
                            <div style="display:flex;gap:0.4rem;">
                                <a href="{{ route('legacy-admin.products.edit', $product) }}" class="btn-muted-brand" style="padding:0.4rem 0.6rem;">{{ $t('تعديل', 'Edit') }}</a>
                                <form action="{{ route('legacy-admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('{{ $t('هل تريد حذف هذا المنتج؟', 'Delete this product?') }}');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn-outline-brand" style="padding:0.4rem 0.6rem;color:var(--danger);border-color:var(--danger);">{{ $t('حذف', 'Delete') }}</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">{{ $t('لا توجد منتجات.', 'No products found.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pager">{{ $products->links() }}</div>
</section>
@endsection

