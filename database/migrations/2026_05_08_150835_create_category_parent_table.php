<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('category_parent', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('parent_id')->constrained('categories')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['category_id', 'parent_id'], 'category_parent_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('category_parent');
    }
};