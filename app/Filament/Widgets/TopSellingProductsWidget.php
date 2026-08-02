<?php

namespace App\Filament\Widgets;

use App\Models\OrderItem;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Facades\DB;

class TopSellingProductsWidget extends BaseWidget
{
    public function getHeading(): ?string
    {
        return app()->getLocale() === 'ar' ? 'أفضل المنتجات مبيعاً' : 'Top Selling Products';
    }

    public function getColumnSpan(): array|string|int
    {
        return [
            'md' => 6,
            'lg' => 4,
        ];
    }

    public function table(Table $table): Table
    {
        $isEnglish = app()->getLocale() === 'ar';

        return $table
            ->query(
                OrderItem::query()
                    ->select('product_id', 'product_name', DB::raw('SUM(quantity) as total_sold'), DB::raw('SUM(quantity * price) as total_revenue'))
                    ->groupBy('product_id', 'product_name')
                    ->orderByDesc('total_sold')
                    ->limit(10)
            )
            ->columns([
                TextColumn::make('product_name')
                    ->label($isEnglish ? 'Product' : 'المنتج')
                    ->weight('bold')
                    ->wrap(),

                TextColumn::make('total_sold')
                    ->label($isEnglish ? 'Units Sold' : 'الوحدات المباعة')
                    ->weight('bold')
                    ->color('success')
                    ->formatStateUsing(fn (int $state): string => number_format($state)),

                TextColumn::make('total_revenue')
                    ->label($isEnglish ? 'Revenue' : 'الإيرادات')
                    ->money('USD')
                    ->weight('bold')
                    ->color('primary'),
            ]);
    }
}