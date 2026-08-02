<?php

namespace App\Models;

use App\Traits\HasBranch;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasBranch, HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'status',
        'admin_id',
        'user_id',
        'category_id',
        'direct_product_category_id',
        'branch_id',
        'price',
        'compare_at_price',
        'sku',
        'stock_quantity',
        'is_active',
        'featured_image',
        'featured_image_url',
        'gallery_images',
        'gallery_urls',
        'rating',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'compare_at_price' => 'decimal:2',
        'gallery_images' => 'array',
        'gallery_urls' => 'array',
        'is_active' => 'boolean',
        'rating' => 'decimal:2',
    ];

    protected $appends = [
        'primary_image',
        'in_stock',
    ];

    public static function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        while (
            static::query()
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }

    public static function generateUniqueSku(string $base = '', ?int $ignoreId = null): string
    {
        if ($base === '') {
            $base = 'SKU';
        }

        $slug = strtoupper(Str::slug($base, '-'));
        $slug = preg_replace('/[^A-Z0-9\-]/', '', $slug);
        $slug = substr($slug, 0, 24);
        $original = $slug ?: 'SKU';
        $counter = 1;
        $sku = $original;

        while (
            static::query()
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->where('sku', $sku)
                ->exists()
        ) {
            $sku = $original . '-' . $counter;
            $counter++;
        }

        return $sku;
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query
            ->where('is_active', true)
            ->where('status', 'available')
            ->where('stock_quantity', '>', 0);
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function directProductCategory(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'direct_product_category_id');
    }

    public function variants(): Builder
    {
        if (! $this->direct_product_category_id) {
            return Product::query()->whereNull('id');
        }

        return Product::query()
            ->where('direct_product_category_id', $this->direct_product_category_id)
            ->where('id', '!=', $this->id)
            ->where('is_active', true);
    }

    public function hasVariants(): bool
    {
        return (bool) $this->direct_product_category_id
            && self::query()
                ->where('direct_product_category_id', $this->direct_product_category_id)
                ->where('id', '!=', $this->id)
                ->where('is_active', true)
                ->exists();
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class)->latest();
    }

    public function averageRating(): float
    {
        return round((float) $this->reviews()->avg('rating'), 1);
    }

    public function reviewsCount(): int
    {
        return $this->reviews()->count();
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function wishlistedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'wishlists')
            ->withTimestamps();
    }

public function inventories(): HasMany
    {
        return $this->hasMany(Inventory::class);
    }

    public function inventory(): HasOne
    {
        return $this->hasOne(Inventory::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function getImageUrlAttribute(): ?string
    {
        if ($this->featured_image) {
            return asset('storage/' . $this->featured_image);
        }

        if ($this->featured_image_url) {
            return $this->featured_image_url;
        }

        return null;
    }

    public function getMainImageUrlAttribute(): ?string
    {
        if ($this->featured_image) {
            return asset('storage/' . $this->featured_image);
        }

        if ($this->featured_image_url) {
            return $this->featured_image_url;
        }

        if ($this->images()->count() > 0) {
            $firstImage = $this->images()->first();
            if ($firstImage) {
                return $firstImage->url;
            }
        }

        return null;
    }

    public function getGalleryImageUrlsAttribute(): array
    {
        return $this->images()
            ->get()
            ->map(fn ($img) => $img->url)
            ->filter()
            ->values()
            ->all();
    }

    public function getAllImageUrlsAttribute(): array
    {
        $urls = [];

        if ($this->featured_image) {
            $urls[] = asset('storage/' . $this->featured_image);
        } elseif ($this->featured_image_url) {
            $urls[] = $this->featured_image_url;
        }

        $gallery = $this->gallery_image_urls ?? [];
        foreach ($gallery as $url) {
            if ($url && ! in_array($url, $urls)) {
                $urls[] = $url;
            }
        }

        return array_values(array_filter($urls));
    }

    protected static function booted(): void
    {
        static::saving(function (self $product): void {
            if (! $product->slug || $product->isDirty('name')) {
                $product->slug = static::generateUniqueSlug($product->name, $product->id);
            }

            if ($product->stock_quantity <= 0) {
                $product->status = 'out_of_stock';
            } elseif ($product->status === 'out_of_stock') {
                $product->status = 'available';
            }
        });

        static::deleting(function (self $product): void {
            if ($product->featured_image) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($product->featured_image);
            }

            foreach ($product->images as $image) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($image->image_path);
            }
        });
    }

    public function getAvailableStockAttribute(): int
    {
        $branchId = session('current_branch_id');
        if (! $branchId) {
            return $this->stock_quantity;
        }

        return $this->inventories()
            ->where('branch_id', $branchId)
            ->value('quantity') ?? 0;
    }

    public function getPrimaryImageAttribute(): ?string
    {
        if ($this->featured_image) {
            return $this->featured_image;
        }

        if (is_array($this->gallery_images) && ! empty($this->gallery_images[0])) {
            return $this->gallery_images[0];
        }

        return null;
    }

    public function getInStockAttribute(): bool
    {
        return $this->stock_quantity > 0 && $this->status === 'available';
    }

    public function refreshRating(): void
    {
        $this->update([
            'rating' => (float) $this->reviews()->avg('rating') ?: 0,
        ]);
    }

    public function scopeForBranch(Builder $query): Builder
    {
        if (session()->has('current_branch_id')) {
            return $query->where('branch_id', session('current_branch_id'));
        }

        return $query;
    }

    public function scopeVisibleToUser(Builder $query, ?User $user = null): Builder
    {
        $user = $user ?? auth()->user();
        if (! $user) {
            return $query;
        }
        if ($user->isAdmin()) {
            return $query;
        }
        if ($user->isManager()) {
            return $query->where('branch_id', $user->branch_id);
        }

        return $query;
    }

    public function getDisplayNameAttribute(): string
    {
        $name = trim($this->name ?? '');

        if (! $this->relationLoaded('category') && $this->category_id) {
            $this->loadMissing('category');
        }

        $category = $this->category;

        if (! $category || ! $category->is_direct_product_category) {
            return $name;
        }

        $categoryName = trim($category->name ?? '');

        if ($categoryName === '') {
            return $name;
        }

        if (str_starts_with(mb_strtolower($name), mb_strtolower($categoryName))) {
            return $name;
        }

        return trim($categoryName . ' ' . $name);
    }

    public function getAdminOrderLabel(): string
    {
        return $this->display_name;
    }

    public function syncInventory(): void
    {
        if (! $this->branch_id) {
            return;
        }

        \App\Models\Inventory::updateOrCreate(
            [
                'product_id' => $this->id,
                'branch_id' => $this->branch_id,
            ],
            [
                'quantity' => $this->stock_quantity ?? 0,
            ]
        );
    }
}
