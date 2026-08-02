@extends('layouts.admin')

@section('title', app()->getLocale() === 'en' ? 'Manage Categories - MarketHub Admin' : 'إدارة الأقسام - MarketHub Admin')

@section('content')
@php
    $t = fn (string $ar, string $en) => app()->getLocale() === 'en' ? $en : $ar;
@endphp
<div class="section-head">
    <div>
        <h2>{{ $t('الأقسام', 'Categories') }}</h2>
        <p>{{ $t('نظّم المنتجات عبر هيكل أقسام واضح.', 'Organize products with clear hierarchical category structure.') }}</p>
    </div>
    <a href="{{ route('legacy-admin.categories.create') }}" class="btn-primary-brand"><i class="bi bi-plus-lg"></i> {{ $t('إضافة قسم', 'Add Category') }}</a>
</div>

<section class="surface-card" style="padding:1rem;">
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>{{ $t('الاسم', 'Name') }}</th>
                    <th>{{ $t('الرابط المختصر', 'Slug') }}</th>
                    <th>{{ $t('القسم الأب', 'Parent') }}</th>
                    <th>{{ $t('المنتجات', 'Products') }}</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td>#{{ $category->id }}</td>
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->slug }}</td>
                        <td>{{ $category->parent->name ?? '-' }}</td>
                        <td>{{ $category->products_count }}</td>
                        <td>
                            <div style="display:flex;gap:0.4rem;">
                                <a href="{{ route('legacy-admin.categories.edit', $category) }}" class="btn-muted-brand" style="padding:0.4rem 0.6rem;">{{ $t('تعديل', 'Edit') }}</a>
                                <form action="{{ route('legacy-admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('{{ $t('هل تريد حذف هذا القسم؟', 'Delete this category?') }}');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn-outline-brand" style="padding:0.4rem 0.6rem;color:var(--danger);border-color:var(--danger);">{{ $t('حذف', 'Delete') }}</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">{{ $t('لا توجد أقسام.', 'No categories found.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pager">{{ $categories->links() }}</div>
</section>
@endsection

