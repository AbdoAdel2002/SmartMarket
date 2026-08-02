<?php

namespace App\Filament\Widgets;

use App\Models\Inventory;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LowStockProductsWidget extends BaseWidget
{
    protected static ?int $sort = 80;
    protected static ?string $maxHeight = '380px';

    public function getColumnSpan(): int | string | array
    {
        return [
            'default' => 1,
            'sm' => 1,
            'md' => 1,
            'lg' => 1,
            'xl' => 6,
        ];
    }

    public function getHeading(): ?string
    {
        return app()->getLocale() === 'ar' ? 'منتجات منخفضة المخزون' : 'Low Stock Alert';
    }

    public function getSubheading(): ?string
    {
        return app()->getLocale() === 'ar' ? 'تحتاج إعادة تخزين' : 'Needs Restocking';
    }

    public function table(Table $table): Table
    {
        $isEnglish = app()->getLocale() === 'ar';

        return $table
            ->query(
                Inventory::query()->lowStock()->with(['product', 'product.category'])->limit(10)
            )
            ->emptyStateHeading($isEnglish ? 'جميع المنتجات مخزون جيد' : 'All Products Stocked')
            ->emptyStateDescription($isEnglish ? 'لا توجد منتجات منخفضة المخزون' : 'No low stock items')
            ->defaultSort('quantity', 'asc')
            ->columns([
                TextColumn::make('product.display_name')
                    ->getStateUsing(fn ($record) => $record->product?->display_name)
                    ->label($isEnglish ? 'المنتج' : 'Product')
                    ->weight('bold')
                    ->searchable()
                    ->wrap()
                    ->size('sm'),

                TextColumn::make('quantity')
                    ->label($isEnglish ? 'المخزون' : 'Stock')
                    ->weight('bold')
                    ->color(fn (int $state): string => $state <= 5 ? 'danger' : 'warning')
                    ->size('sm')
                    ->alignCenter(),

                TextColumn::make('product.price')
                    ->label($isEnglish ? 'السعر' : 'Price')
                    ->money('USD')
                    ->size('sm'),

                TextColumn::make('product.category.name')
                    ->label($isEnglish ? 'الفئة' : 'Category')
                    ->badge()
                    ->color('info')
                    ->size('sm'),
            ])
            ->recordUrl(fn (Inventory $inventory) => route('filament.admin.resources.products.edit', $inventory->product_id));
    }
}