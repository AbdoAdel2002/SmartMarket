<?php

namespace App\Console\Commands;

use App\Models\Category;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class MigrateParentCategories extends Command
{
    protected $signature = 'app:migrate-parent-categories';

    protected $description = 'Migrate existing parent_id values into the category_parent pivot table';

    public function handle(): int
    {
        $categories = Category::whereNotNull('parent_id')->get();
        $count = 0;

        foreach ($categories as $cat) {
            DB::table('category_parent')->updateOrInsert(
                ['category_id' => $cat->id, 'parent_id' => $cat->parent_id],
                ['created_at' => now(), 'updated_at' => now()]
            );
            $count++;
        }

        $this->info("Migrated: {$count} categories into category_parent pivot table.");

        return Command::SUCCESS;
    }
}