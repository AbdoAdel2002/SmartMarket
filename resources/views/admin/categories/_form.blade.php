@php
    $t = $t ?? fn (string $ar, string $en) => app()->getLocale() === 'en' ? $en : $ar;
@endphp
<div class="grid-2">
    <div>
        <label class="label" for="name">{{ $t('اسم القسم', 'Category name') }}</label>
        <input id="name" name="name" class="field" value="{{ old('name', $category->name ?? '') }}" required>
    </div>

    <div>
        <label class="label" for="slug">{{ $t('الرابط المختصر (اختياري)', 'Slug (optional)') }}</label>
        <input id="slug" name="slug" class="field" value="{{ old('slug', $category->slug ?? '') }}" placeholder="{{ $t('يتم إنشاؤه تلقائيًا إذا تركته فارغًا', 'auto-generated-if-empty') }}">
    </div>

    <div style="grid-column:1/-1;">
        <label class="label" for="description">{{ $t('الوصف', 'Description') }}</label>
        <textarea id="description" name="description" class="textarea" rows="4">{{ old('description', $category->description ?? '') }}</textarea>
    </div>

    <div>
        <label class="label" for="image">{{ $t('رابط الصورة', 'Image URL') }}</label>
        <input id="image" name="image" class="field" value="{{ old('image', $category->image ?? '') }}" placeholder="https://...">
    </div>

    <div>
        <label class="label" for="parent_id">{{ $t('القسم الأب', 'Parent category') }}</label>
        <select id="parent_id" name="parent_id" class="select">
            <option value="">{{ $t('بدون', 'None') }}</option>
            @foreach($parentCategories as $parentCategory)
                <option value="{{ $parentCategory->id }}" @selected((int) old('parent_id', $category->parent_id ?? 0) === $parentCategory->id)>{{ $parentCategory->name }}</option>
            @endforeach
        </select>
    </div>
</div>

