<?php
require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== Category hierarchy check ===\n";
$cats = App\Models\Category::select('id','name','parent_id')->with('parent')->orderBy('id')->get();
foreach ($cats as $c) {
    $parentName = $c->parent ? $c->parent->name : 'null';
    echo "ID:{$c->id} | {$c->name} | parent_id:{$c->parent_id} ({$parentName})\n";
}

echo "\n=== Testing descendantIds() per category ===\n";
foreach ($cats as $c) {
    $cat = App\Models\Category::find($c->id);
    $cat->loadMissing('parent');
    $desc = $cat->descendantIds();
    $anc = $cat->ancestorIds();
    $branch = $cat->branchCategoryIds();
    $count = $cat->productsInBranchCount();
    echo "\n{$c->name} (ID:{$c->id}, parent_id:{$c->parent_id}):\n";
    echo "  ancestors: " . json_encode($anc) . "\n";
    echo "  descendants: " . json_encode($desc) . "\n";
    echo "  branch: " . json_encode($branch) . "\n";
    echo "  productsInBranch: {$count}\n";
}

echo "\n=== Simulating iPhone descendants step-by-step ===\n";
$iPhone = App\Models\Category::where('name', 'iPhone')->first();
echo "iPhone id: {$iPhone->id}, parent_id: {$iPhone->parent_id}\n";
$children = $iPhone->children()->get();
echo "iPhone direct children count: " . $children->count() . "\n";
foreach ($children as $ch) {
    echo "  Child: {$ch->name} (ID:{$ch->id})\n";
}
echo "Now calling descendantIds():\n";
echo "Result: " . json_encode($iPhone->descendantIds()) . "\n";

echo "\n=== Simulating Apple descendants step-by-step ===\n";
$apple = App\Models\Category::where('name', 'Apple')->first();
echo "Apple id: {$apple->id}, parent_id: {$apple->parent_id}\n";
$appleChildren = $apple->children()->get();
echo "Apple direct children count: " . $appleChildren->count() . "\n";
foreach ($appleChildren as $ch) {
    echo "  Child: {$ch->name} (ID:{$ch->id})\n";
}
echo "Now calling descendantIds():\n";
echo "Result: " . json_encode($apple->descendantIds()) . "\n";