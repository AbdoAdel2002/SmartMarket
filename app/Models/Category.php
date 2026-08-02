<?php

namespace App\Models;

use App\Services\CategoryCacheService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'image',
        'image_url',
        'is_visible',
        'is_direct_product_category',
        'parent_id',
    ];

    protected $casts = [
        'is_visible' => 'boolean',
        'is_direct_product_category' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $category): void {
            if (blank($category->slug)) {
                $category->slug = static::generateUniqueSlug($category->name, $category->id);
            } else {
                $category->slug = Str::slug($category->slug);
            }
        });

        static::created(fn () => CategoryCacheService::invalidate());
        static::updated(fn () => CategoryCacheService::invalidate());
        static::deleted(fn () => CategoryCacheService::invalidate());
    }

    public static function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name) ?: 'category';
        $slug = $baseSlug;
        $counter = 1;

        while (
            static::query()
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function childrenRecursive(): HasMany
    {
        return $this->children()->with('childrenRecursive');
    }

    public function parents(): BelongsToMany
    {
        return $this->belongsToMany(
            Category::class,
            'category_parent',
            'category_id',
            'parent_id'
        )->withTimestamps();
    }

    public function parentCategories(): BelongsToMany
    {
        return $this->parents();
    }

    public function ancestorIds(): array
    {
        $ids = [];
        $category = $this->loadMissing('parent');

        while ($category->parent) {
            $ids[] = $category->parent->id;
            $category = $category->parent->loadMissing('parent');
        }

        return array_values(array_unique($ids));
    }

    public function descendantIds(): array
    {
        $ids = [];

        $this->loadMissing('childrenRecursive');

        foreach ($this->childrenRecursive as $child) {
            $ids[] = $child->id;
            $ids = array_merge($ids, $child->descendantIds());
        }

        return array_values(array_unique($ids));
    }

    public function allCategoryIds(): array
    {
        return array_values(array_unique([
            $this->id,
            ...$this->descendantIds(),
        ]));
    }

    /**
     * Frontend product inheritance rules:
     *
     * Normal categories inherit descendant products.
     * Direct product categories show only direct products.
     * Children of direct product categories show only their own products.
     * Normal parents include direct product category itself but stop before its children.
     */
    public function frontendProductCategoryIds(): array
    {
        $this->loadMissing('parent', 'children');

        if ($this->is_direct_product_category) {
            return [$this->id];
        }

        if ($this->parent?->is_direct_product_category) {
            return [$this->id];
        }

        $ids = [$this->id];

        $walk = function (Category $category) use (&$walk, &$ids): void {
            $category->loadMissing('children');

            foreach ($category->children as $child) {
                $ids[] = $child->id;

                if ($child->is_direct_product_category) {
                    continue;
                }

                $walk($child);
            }
        };

        $walk($this);

        return array_values(array_unique($ids));
    }

    /**
     * Backward-compatible alias for old code.
     */
    public function branchCategoryIds(): array
    {
        return $this->frontendProductCategoryIds();
    }

    public function frontendProductsCount(): int
    {
        return Product::query()
            ->whereIn('category_id', $this->frontendProductCategoryIds())
            ->where('is_active', true)
            ->count();
    }

    public function productsInBranchCount(): int
    {
        return $this->frontendProductsCount();
    }

    public function productsIncludingChildren()
    {
        return Product::query()
            ->whereIn('category_id', $this->frontendProductCategoryIds())
            ->where('is_active', true)
            ->get();
    }

    public function productsIncludingChildrenCount(): int
    {
        return $this->frontendProductsCount();
    }

    public function getDisplayImageAttribute(): ?string
    {
        return $this->image ?: $this->image_url;
    }

    public function scopeVisible($query)
    {
        return $query->where('is_visible', true);
    }

    public function scopeDirectProductCategory($query)
    {
        return $query->where('is_direct_product_category', true);
    }

    public function scopeVisibleDirectProduct($query)
    {
        return $query->visible()->directProductCategory();
    }
}