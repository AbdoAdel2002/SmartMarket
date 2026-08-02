<?php

namespace App\Console\Commands;

use App\Models\Branch;
use App\Models\Inventory;
use App\Models\Product;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SyncInventory extends Command
{
    protected $signature = 'inventory:sync {--branch= : Specific branch ID to sync}';
    protected $description = 'Sync inventory records: create missing rows for products without inventory';

    public function handle(): int
    {
        $branchId = $this->option('branch');

        if ($branchId) {
            $branches = Branch::where('id', $branchId)->get();
            if ($branches->isEmpty()) {
                $this->error("Branch ID {$branchId} not found.");
                return Command::FAILURE;
            }
        } else {
            $branches = Branch::all();
        }

        if ($branches->isEmpty()) {
            $this->error('No branches found. Please create at least one branch first.');
            return Command::FAILURE;
        }

        $totalCreated = 0;
        $totalSkipped = 0;
        $totalProducts = 0;
        $bar = $this->output->createProgressBar($branches->count());
        $bar->start();

        foreach ($branches as $branch) {
            $products = Product::where('is_active', true)->get();
            $totalProducts += $products->count();

            foreach ($products as $product) {
                $exists = Inventory::withoutGlobalScopes()
                    ->where('product_id', $product->id)
                    ->where('branch_id', $branch->id)
                    ->exists();

                if (! $exists) {
                    Inventory::withoutGlobalScopes()->create([
                        'product_id' => $product->id,
                        'branch_id' => $branch->id,
                        'quantity' => 0,
                        'low_stock_threshold' => 5,
                    ]);
                    $totalCreated++;
                } else {
                    $totalSkipped++;
                }
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        if ($totalCreated > 0) {
            $this->info("Inventory sync complete:");
            $this->line("  - Products scanned: {$totalProducts}");
            $this->line("  - Inventory rows created: {$totalCreated}");
            $this->line("  - Already existed (skipped): {$totalSkipped}");
            $this->line("  - Branches processed: {$branches->count()}");
        } else {
            $this->info("All products already have inventory records.");
            $this->line("  - Products scanned: {$totalProducts}");
            $this->line("  - Branches processed: {$branches->count()}");
        }

        return Command::SUCCESS;
    }
}