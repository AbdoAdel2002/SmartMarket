<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Orders indexes for filtering and sorting
        DB::statement('CREATE INDEX IF NOT EXISTS orders_status_idx ON orders(status)');
        DB::statement('CREATE INDEX IF NOT EXISTS orders_payment_status_idx ON orders(payment_status)');
        DB::statement('CREATE INDEX IF NOT EXISTS orders_created_at_idx ON orders(created_at)');
        DB::statement('CREATE INDEX IF NOT EXISTS orders_user_id_idx ON orders(user_id)');
        
        // Order items indexes
        DB::statement('CREATE INDEX IF NOT EXISTS order_items_order_id_idx ON order_items(order_id)');
        DB::statement('CREATE INDEX IF NOT EXISTS order_items_product_id_idx ON order_items(product_id)');
        
        // Products indexes
        DB::statement('CREATE INDEX IF NOT EXISTS products_status_idx ON products(status)');
        DB::statement('CREATE INDEX IF NOT EXISTS products_is_active_idx ON products(is_active)');
        DB::statement('CREATE INDEX IF NOT EXISTS products_category_id_idx ON products(category_id)');
        DB::statement('CREATE INDEX IF NOT EXISTS products_admin_id_idx ON products(admin_id)');
        
        // Users indexes
        DB::statement('CREATE INDEX IF NOT EXISTS users_role_idx ON users(role)');
        DB::statement('CREATE INDEX IF NOT EXISTS users_branch_id_idx ON users(branch_id)');
        
        // Carts indexes for session-based filtering
        DB::statement('CREATE INDEX IF NOT EXISTS carts_user_id_idx ON carts(user_id)');
        DB::statement('CREATE INDEX IF NOT EXISTS carts_session_id_idx ON carts(session_id)');
        
        // Cart items indexes
        DB::statement('CREATE INDEX IF NOT EXISTS cart_items_cart_id_idx ON cart_items(cart_id)');
        DB::statement('CREATE INDEX IF NOT EXISTS cart_items_product_id_idx ON cart_items(product_id)');
        
        // Addresses indexes for user filtering
        DB::statement('CREATE INDEX IF NOT EXISTS addresses_user_id_idx ON addresses(user_id)');
        
        // Wishlists indexes
        DB::statement('CREATE INDEX IF NOT EXISTS wishlists_user_id_idx ON wishlists(user_id)');
        DB::statement('CREATE INDEX IF NOT EXISTS wishlists_product_id_idx ON wishlists(product_id)');
        
        // Reviews indexes
        DB::statement('CREATE INDEX IF NOT EXISTS reviews_user_id_idx ON reviews(user_id)');
        DB::statement('CREATE INDEX IF NOT EXISTS reviews_product_id_idx ON reviews(product_id)');
        
        // Coupons indexes
        DB::statement('CREATE INDEX IF NOT EXISTS coupons_code_idx ON coupons(code)');
        DB::statement('CREATE INDEX IF NOT EXISTS coupons_branch_id_idx ON coupons(branch_id)');
        
        // Notifications indexes for performance
        DB::statement('CREATE INDEX IF NOT EXISTS notifications_notifiable_idx ON notifications(notifiable_id, notifiable_type)');
        DB::statement('CREATE INDEX IF NOT EXISTS notifications_read_at_idx ON notifications(read_at)');
        
        // Inventory indexes (ensure composite index is used efficiently)
        DB::statement('CREATE INDEX IF NOT EXISTS inventories_product_id_idx ON inventories(product_id)');
        DB::statement('CREATE INDEX IF NOT EXISTS inventories_branch_id_idx ON inventories(branch_id)');
    }

    public function down(): void
    {
        DB::statement('DROP INDEX IF EXISTS orders_status_idx');
        DB::statement('DROP INDEX IF EXISTS orders_payment_status_idx');
        DB::statement('DROP INDEX IF EXISTS orders_created_at_idx');
        DB::statement('DROP INDEX IF EXISTS orders_user_id_idx');
        
        DB::statement('DROP INDEX IF EXISTS order_items_order_id_idx');
        DB::statement('DROP INDEX IF EXISTS order_items_product_id_idx');
        
        DB::statement('DROP INDEX IF EXISTS products_status_idx');
        DB::statement('DROP INDEX IF EXISTS products_is_active_idx');
        DB::statement('DROP INDEX IF EXISTS products_category_id_idx');
        DB::statement('DROP INDEX IF EXISTS products_admin_id_idx');
        
        DB::statement('DROP INDEX IF EXISTS users_role_idx');
        DB::statement('DROP INDEX IF EXISTS users_branch_id_idx');
        
        DB::statement('DROP INDEX IF EXISTS carts_user_id_idx');
        DB::statement('DROP INDEX IF EXISTS carts_session_id_idx');
        
        DB::statement('DROP INDEX IF EXISTS cart_items_cart_id_idx');
        DB::statement('DROP INDEX IF EXISTS cart_items_product_id_idx');
        
        DB::statement('DROP INDEX IF EXISTS addresses_user_id_idx');
        
        DB::statement('DROP INDEX IF EXISTS wishlists_user_id_idx');
        DB::statement('DROP INDEX IF EXISTS wishlists_product_id_idx');
        
        DB::statement('DROP INDEX IF EXISTS reviews_user_id_idx');
        DB::statement('DROP INDEX IF EXISTS reviews_product_id_idx');
        
        DB::statement('DROP INDEX IF EXISTS coupons_code_idx');
        DB::statement('DROP INDEX IF EXISTS coupons_branch_id_idx');
        
        DB::statement('DROP INDEX IF EXISTS notifications_notifiable_idx');
        DB::statement('DROP INDEX IF EXISTS notifications_read_at_idx');
        
        DB::statement('DROP INDEX IF EXISTS inventories_product_id_idx');
        DB::statement('DROP INDEX IF EXISTS inventories_branch_id_idx');
    }
};