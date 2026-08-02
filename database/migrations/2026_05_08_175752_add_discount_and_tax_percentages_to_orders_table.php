<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'discount_percentage')) {
                $table->decimal('discount_percentage', 5, 2)->default(0)->after('discount_amount');
            }
            if (!Schema::hasColumn('orders', 'tax_percentage')) {
                $table->decimal('tax_percentage', 5, 2)->default(14)->after('tax_amount');
            }
            if (!Schema::hasColumn('orders', 'shipping_fee')) {
                $table->renameColumn('shipping_amount', 'shipping_fee');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'discount_percentage')) {
                $table->dropColumn('discount_percentage');
            }
            if (Schema::hasColumn('orders', 'tax_percentage')) {
                $table->dropColumn('tax_percentage');
            }
            if (Schema::hasColumn('orders', 'shipping_fee')) {
                $table->renameColumn('shipping_fee', 'shipping_amount');
            }
        });
    }
};