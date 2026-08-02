<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('products', 'slug')) {
            Schema::table('products', function (Blueprint $table): void {
                $table->string('slug')->nullable()->unique();
            });
        }

        DB::table('products')
            ->whereNull('slug')
            ->select(['id', 'name'])
            ->orderBy('id')
            ->get()
            ->each(function (object $product): void {
                $baseSlug = Str::slug($product->name ?: 'product-'.$product->id);
                $baseSlug = $baseSlug ?: 'product-'.$product->id;
                $slug = $baseSlug;
                $counter = 1;

                while (
                    DB::table('products')
                        ->where('slug', $slug)
                        ->where('id', '!=', $product->id)
                        ->exists()
                ) {
                    $slug = $baseSlug.'-'.$counter;
                    $counter++;
                }

                DB::table('products')
                    ->where('id', $product->id)
                    ->update(['slug' => $slug]);
            });

        Schema::table('products', function (Blueprint $table): void {
            $table->index(['is_active', 'category_id']);
            $table->index('price');
            $table->index('rating');
        });

        if (! Schema::hasColumn('orders', 'order_number')) {
            Schema::table('orders', function (Blueprint $table): void {
                $table->string('order_number')->nullable()->unique()->after('id');
                $table->decimal('subtotal', 10, 2)->default(0)->after('status');
                $table->decimal('tax_amount', 10, 2)->default(0)->after('subtotal');
                $table->decimal('shipping_amount', 10, 2)->default(0)->after('tax_amount');
                $table->decimal('discount_amount', 10, 2)->default(0)->after('shipping_amount');
                $table->string('payment_method')->default('cod')->after('payment_status');
                $table->text('notes')->nullable()->after('payment_method');
            });
        }

        if (! Schema::hasColumn('order_items', 'product_name')) {
            Schema::table('order_items', function (Blueprint $table): void {
                $table->string('product_name')->nullable()->after('product_id');
                $table->string('product_sku')->nullable()->after('product_name');
            });
        }

        if (! Schema::hasColumn('addresses', 'full_name')) {
            Schema::table('addresses', function (Blueprint $table): void {
                $table->string('full_name')->nullable()->after('type');
                $table->string('address_line_2')->nullable()->after('address_line_1');
                $table->boolean('is_default')->default(false)->after('phone');
            });
        }

        DB::table('cart_items')
            ->selectRaw('cart_id, product_id, MIN(id) as keep_id, SUM(quantity) as total_quantity')
            ->groupBy('cart_id', 'product_id')
            ->havingRaw('COUNT(*) > 1')
            ->get()
            ->each(function (object $duplicate): void {
                DB::table('cart_items')
                    ->where('id', $duplicate->keep_id)
                    ->update(['quantity' => (int) $duplicate->total_quantity]);

                DB::table('cart_items')
                    ->where('cart_id', $duplicate->cart_id)
                    ->where('product_id', $duplicate->product_id)
                    ->where('id', '!=', $duplicate->keep_id)
                    ->delete();
            });

        DB::table('wishlists')
            ->selectRaw('user_id, product_id, MIN(id) as keep_id')
            ->groupBy('user_id', 'product_id')
            ->havingRaw('COUNT(*) > 1')
            ->get()
            ->each(function (object $duplicate): void {
                DB::table('wishlists')
                    ->where('user_id', $duplicate->user_id)
                    ->where('product_id', $duplicate->product_id)
                    ->where('id', '!=', $duplicate->keep_id)
                    ->delete();
            });

        DB::table('reviews')
            ->selectRaw('user_id, product_id, MAX(id) as keep_id')
            ->groupBy('user_id', 'product_id')
            ->havingRaw('COUNT(*) > 1')
            ->get()
            ->each(function (object $duplicate): void {
                DB::table('reviews')
                    ->where('user_id', $duplicate->user_id)
                    ->where('product_id', $duplicate->product_id)
                    ->where('id', '!=', $duplicate->keep_id)
                    ->delete();
            });

        Schema::table('cart_items', function (Blueprint $table): void {
            $table->unique(['cart_id', 'product_id']);
        });

        Schema::table('wishlists', function (Blueprint $table): void {
            $table->unique(['user_id', 'product_id']);
        });

        Schema::table('reviews', function (Blueprint $table): void {
            $table->unique(['user_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table): void {
            $table->dropUnique(['user_id', 'product_id']);
        });

        Schema::table('wishlists', function (Blueprint $table): void {
            $table->dropUnique(['user_id', 'product_id']);
        });

        Schema::table('cart_items', function (Blueprint $table): void {
            $table->dropUnique(['cart_id', 'product_id']);
        });

        if (Schema::hasColumn('addresses', 'full_name')) {
            Schema::table('addresses', function (Blueprint $table): void {
                $table->dropColumn(['full_name', 'address_line_2', 'is_default']);
            });
        }

        if (Schema::hasColumn('order_items', 'product_name')) {
            Schema::table('order_items', function (Blueprint $table): void {
                $table->dropColumn(['product_name', 'product_sku']);
            });
        }

        if (Schema::hasColumn('orders', 'order_number')) {
            Schema::table('orders', function (Blueprint $table): void {
                $table->dropColumn([
                    'order_number',
                    'subtotal',
                    'tax_amount',
                    'shipping_amount',
                    'discount_amount',
                    'payment_method',
                    'notes',
                ]);
            });
        }

        Schema::table('products', function (Blueprint $table): void {
            $table->dropIndex(['is_active', 'category_id']);
            $table->dropIndex(['price']);
            $table->dropIndex(['rating']);
        });

        if (Schema::hasColumn('products', 'slug')) {
            Schema::table('products', function (Blueprint $table): void {
                $table->dropUnique(['slug']);
                $table->dropColumn('slug');
            });
        }
    }
};
