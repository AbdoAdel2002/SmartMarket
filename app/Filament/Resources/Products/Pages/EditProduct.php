<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use App\Models\ProductImage;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title(__('Product Updated'))
            ->body(__('Product has been updated successfully.'))
            ->duration(1500);
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        if (isset($data['gallery_urls']) && is_array($data['gallery_urls'])) {
            $data['gallery_urls'] = array_values(array_map(
                fn ($url) => ['url' => $url],
                $data['gallery_urls']
            ));
        } else {
            $data['gallery_urls'] = [];
        }

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data = $this->cleanBasicProductData($data);
        $record = $this->getRecord();

        if (Schema::hasColumn('products', 'slug')) {
            $data['slug'] = $this->generateSlug($data, $record->id);
        }

        if (Schema::hasColumn('products', 'sku') && ! empty($data['sku'])) {
            $normalized = strtoupper(trim($data['sku']));
            $normalized = preg_replace('/\s+/', '-', $normalized);
            $data['sku'] = \App\Models\Product::generateUniqueSku($normalized, $record->id);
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

    protected function afterSave(): void
    {
        $record = $this->getRecord();
        $data = $this->form->getState();

        $this->syncGalleryImages($record->id, $data);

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

    private function generateSlug(array $data, int $ignoreId = null): string
    {
        $base = $data['slug'] ?? $data['name'] ?? 'product';

        $slug = Str::slug($base);

        if ($slug === '') {
            $slug = 'product-' . ($ignoreId ?? time());
        }

        $original = $slug;
        $counter = 1;

        while (\App\Models\Product::query()
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->where('slug', $slug)
            ->exists()) {
            $slug = $original . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    private function syncGalleryImages(int $productId, array $data): void
    {
        $record = $this->getRecord();

        $uploadedPaths = array_values(array_filter((array) ($data['gallery_images'] ?? [])));
        $urlRows = array_values(array_filter(
            (array) ($data['gallery_urls'] ?? []),
            fn ($item) => ! empty($item['url'])
        ));

        $urls = array_map(
            fn ($item) => trim($item['url']),
            $urlRows
        );

        foreach ($record->images as $image) {
            if ($image->image_path && ! in_array($image->image_path, $uploadedPaths, true)) {
                $image->delete();
            }

            if ($image->image_url && ! in_array($image->image_url, $urls, true)) {
                $image->delete();
            }
        }

        $existingPaths = $record->images()
            ->whereNull('image_url')
            ->pluck('image_path')
            ->toArray();

        foreach ($uploadedPaths as $index => $imagePath) {
            if (! in_array($imagePath, $existingPaths, true)) {
                ProductImage::create([
                    'product_id' => $productId,
                    'image_path' => $imagePath,
                    'image_url' => null,
                    'sort_order' => $index,
                ]);
            }
        }

        $existingUrls = $record->images()
            ->whereNotNull('image_url')
            ->pluck('image_url')
            ->toArray();

        foreach ($urls as $index => $url) {
            if (! in_array($url, $existingUrls, true)) {
                ProductImage::create([
                    'product_id' => $productId,
                    'image_path' => null,
                    'image_url' => $url,
                    'sort_order' => 100 + $index,
                ]);
            }
        }
    }
}