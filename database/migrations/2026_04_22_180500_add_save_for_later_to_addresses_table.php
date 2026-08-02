<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('addresses', 'save_for_later')) {
            Schema::table('addresses', function (Blueprint $table): void {
                $table->boolean('save_for_later')->default(false)->after('is_default');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('addresses', 'save_for_later')) {
            Schema::table('addresses', function (Blueprint $table): void {
                $table->dropColumn('save_for_later');
            });
        }
    }
};
