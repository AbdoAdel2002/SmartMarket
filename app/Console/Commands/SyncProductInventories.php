<?php

namespace App\Console\Commands;

use App\Models\Inventory;
use App\Models\Product;
use Illuminate\Console\Command;

class SyncProductInventories extends Command
{
    protected $signature = 'app:sync-product-inventories {--force : Overwrite existing inventory quantities}';

    protected $description = 'Sync all products with inventory records';

    public function handle(): int
    {
        $force = $this->option('force');

        $products = Product::whereNotNull('branch_id')->get();
        $total = $products->count();
        $created = 0;
        $synced = 0;

        $this->info("Syncing {$total} products with inventory...");

        foreach ($products as $product) {
            $existing = Inventory::where('product_id', $product->id)
                ->where('branch_id', $product->branch_id)
                ->first();

            if ($existing) {
                if ($force) {
                    $existing->update(['quantity' => $product->stock_quantity ?? 0]);
                    $this->line("  Updated inventory for: {$product->name} ({$existing->quantity})");
                    $synced++;
                } else {
                    $this->line("  Skipped (exists): {$product->name}");
                }
            } else {
                Inventory::create([
                    'product_id' => $product->id,
                    'branch_id' => $product->branch_id,
                    'quantity' => $product->stock_quantity ?? 0,
                ]);
                $this->info("  Created inventory for: {$product->name}");
                $created++;
            }
        }

        $this->info("Done! Created: {$created}, Updated: {$synced}, Total products: {$total}");

        return Command::SUCCESS;
    }
}