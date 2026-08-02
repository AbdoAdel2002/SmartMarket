<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use App\Models\ProductImage;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data = $this->cleanBasicProductData($data);

        if (Schema::hasColumn('products', 'user_id')) {
            $data['user_id'] = auth()->id();
        }

        if (Schema::hasColumn('products', 'branch_id') && empty($data['branch_id'])) {
            $data['branch_id'] = session('current_branch_id');
        }

        if (Schema::hasColumn('products', 'slug')) {
            $data['slug'] = $this->generateSlug($data);
        }

        if (Schema::hasColumn('products', 'sku')) {
            if (empty($data['sku'])) {
                $data['sku'] = \App\Models\Product::generateUniqueSku($data['name'] ?? '');
            } else {
                $normalized = strtoupper(trim($data['sku']));
                $normalized = preg_replace('/\s+/', '-', $normalized);
                $data['sku'] = \App\Models\Product::generateUniqueSku($normalized);
            }
        }

        if (Schema::hasColumn('products', 'is_active') && ! isset($data['is_active'])) {
            $data['is_active'] = true;
        }

        if (Schema::hasColumn('products', 'status') && empty($data['status'])) {
            $data['status'] = 'available';
        }

        if (Schema::hasColumn('products', 'stock_quantity') && ! isset($data['stock_quantity'])) {
            $data['stock_quantity'] = (int) ($data['quantity'] ?? 0);
        }

        if (Schema::hasColumn('products', 'quantity') && ! isset($data['quantity'])) {
            $data['quantity'] = (int) ($data['stock_quantity'] ?? 0);
        }

        if (Schema::hasColumn('products', 'sale_price') && empty($data['sale_price'])) {
            $data['sale_price'] = null;
        }

        if (Schema::hasColumn('products', 'compare_price') && empty($data['compare_price'])) {
            $data['compare_price'] = null;
        }

        if (Schema::hasColumn('products', 'featured_image_url') && is_string($data['featured_image_url'] ?? null)) {
            $data['featured_image_url'] = trim($data['featured_image_url']) ?: null;
        }

        if (isset($data['gallery_urls']) && is_array($data['gallery_urls'])) {
            $data['gallery_urls'] = array_values(array_filter(
                array_map(fn ($item) => $item['url'] ?? ($item['url'] ?? null), $data['gallery_urls']),
                fn ($url) => is_string($url) && strlen($url) > 0
            ));
        }

        return $data;
    }

    protected function afterCreate(): void
    {
        $record = $this->getRecord();
        $data = $this->form->getState();

        $this->saveGalleryImages($record->id, $data);

        $record->syncInventory();
    }

    private function cleanBasicProductData(array $data): array
    {
        foreach (['name', 'description', 'sku', 'slug', 'image_url'] as $field) {
            if (isset($data[$field]) && is_string($data[$field])) {
                $data[$field] = trim($data[$field]);
            }
        }

        foreach (['price', 'sale_price', 'compare_price'] as $field) {
            if (isset($data[$field]) && $data[$field] !== '') {
                $data[$field] = max(0, (float) $data[$field]);
            }
        }

        foreach (['quantity', 'stock_quantity'] as $field) {
            if (isset($data[$field]) && $data[$field] !== '') {
                $data[$field] = max(0, (int) $data[$field]);
            }
        }

        return $data;
    }

    private function generateSlug(array $data): string
    {
        $base = $data['slug'] ?? $data['name'] ?? 'product';

        $slug = Str::slug($base);

        if ($slug === '') {
            $slug = 'product-' . time();
        }

        $original = $slug;
        $counter = 1;

        while (\App\Models\Product::where('slug', $slug)->exists()) {
            $slug = $original . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    private function saveGalleryImages(int $productId, array $data): void
    {
        if (! empty($data['gallery_images'])) {
            foreach ((array) $data['gallery_images'] as $index => $imagePath) {
                if (! empty($imagePath)) {
                    ProductImage::create([
                        'product_id' => $productId,
                        'image_path' => $imagePath,
                        'image_url' => null,
                        'sort_order' => $index,
                    ]);
                }
            }
        }

        if (! empty($data['gallery_urls'])) {
            foreach ($data['gallery_urls'] as $index => $urlData) {
                if (! empty($urlData['url'])) {
                    ProductImage::create([
                        'product_id' => $productId,
                        'image_path' => null,
                        'image_url' => trim($urlData['url']),
                        'sort_order' => 100 + $index,
                    ]);
                }
            }
        }
    }
}