@php
    $galleryText = old('gallery_images');
    if ($galleryText === null && isset($product) && is_array($product->gallery_images)) {
        $galleryText = implode(PHP_EOL, $product->gallery_images);
    }
    $t = $t ?? fn (string $ar, string $en) => app()->getLocale() === 'en' ? $en : $ar;
@endphp

<div class="grid-2">
    <div>
        <label class="label" for="name">{{ $t('اسم المنتج', 'Product name') }}</label>
        <input id="name" name="name" class="field" value="{{ old('name', $product->name ?? '') }}" required>
    </div>

    <div>
        <label class="label" for="slug">{{ $t('الرابط المختصر (اختياري)', 'Slug (optional)') }}</label>
        <input id="slug" name="slug" class="field" value="{{ old('slug', $product->slug ?? '') }}" placeholder="{{ $t('يتم إنشاؤه تلقائيًا إذا تركته فارغًا', 'auto-generated-if-empty') }}">
    </div>

    <div style="grid-column:1/-1;">
        <label class="label" for="description">{{ $t('الوصف', 'Description') }}</label>
        <textarea id="description" name="description" class="textarea" rows="5" required>{{ old('description', $product->description ?? '') }}</textarea>
    </div>

    <div>
        <label class="label" for="category_id">{{ $t('القسم', 'Category') }}</label>
        <select id="category_id" name="category_id" class="select">
            <option value="">{{ $t('بدون', 'None') }}</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected((int) old('category_id', $product->category_id ?? 0) === $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="label" for="sku">SKU</label>
        <input id="sku" name="sku" class="field" value="{{ old('sku', $product->sku ?? '') }}">
    </div>

    <div>
        <label class="label" for="price">{{ $t('السعر', 'Price') }}</label>
        <input id="price" type="number" step="0.01" min="0" name="price" class="field" value="{{ old('price', $product->price ?? 0) }}" required>
    </div>

    <div>
        <label class="label" for="compare_at_price">{{ $t('سعر قبل الخصم', 'Compare at price') }}</label>
        <input id="compare_at_price" type="number" step="0.01" min="0" name="compare_at_price" class="field" value="{{ old('compare_at_price', $product->compare_at_price ?? '') }}">
    </div>

    <div>
        <label class="label" for="stock_quantity">{{ $t('كمية المخزون', 'Stock quantity') }}</label>
        <input id="stock_quantity" type="number" min="0" name="stock_quantity" class="field" value="{{ old('stock_quantity', $product->stock_quantity ?? 0) }}" required>
    </div>

    <div>
        <label class="label" for="status">{{ $t('حالة المخزون', 'Inventory status') }}</label>
        <select id="status" name="status" class="select" required>
            <option value="available" @selected(old('status', $product->status ?? 'available') === 'available')>{{ $t('متاح', 'Available') }}</option>
            <option value="out_of_stock" @selected(old('status', $product->status ?? 'available') === 'out_of_stock')>{{ $t('غير متوفر', 'Out of stock') }}</option>
        </select>
    </div>

    <div>
        <label class="label" for="featured_image">{{ $t('رابط الصورة الرئيسية', 'Featured image URL') }}</label>
        <input id="featured_image" name="featured_image" class="field" value="{{ old('featured_image', $product->featured_image ?? '') }}" placeholder="https://...">
    </div>

    <div>
        <label class="label" for="rating">{{ $t('التقييم المبدئي', 'Initial rating') }}</label>
        <input id="rating" type="number" step="0.1" min="0" max="5" name="rating" class="field" value="{{ old('rating', $product->rating ?? 0) }}">
    </div>

    <div style="grid-column:1/-1;">
        <label class="label" for="gallery_images">{{ $t('صور المعرض (روابط مفصولة بفاصلة أو سطر جديد)', 'Gallery images (comma or new line separated URLs)') }}</label>
        <textarea id="gallery_images" name="gallery_images" class="textarea" rows="4">{{ $galleryText }}</textarea>
    </div>

    <div style="grid-column:1/-1;display:flex;align-items:center;gap:0.45rem;">
        <input id="is_active" type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }}>
        <label for="is_active">{{ $t('نشط ومرئي في واجهة المتجر', 'Active and visible on storefront') }}</label>
    </div>
</div>

