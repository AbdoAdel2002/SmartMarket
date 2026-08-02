<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('main_image_url')
                    ->label(__('الصورة'))
                    ->square()
                    ->limit(1)
                    ->height(60)
                    ->width(60),
                TextColumn::make('name')
                    ->label(fn () => app()->getLocale() === 'ar' ? 'المنتج' : 'Product')
                    ->getStateUsing(fn ($record) => $record->display_name)
                    ->searchable(['name'])
                    ->sortable(),
                TextColumn::make('category.name')
                    ->label(__('Category'))
                    ->sortable(),
                TextColumn::make('branch.name')
                    ->label(__('Branch'))
                    ->sortable(),
                TextColumn::make('price')
                    ->label(__('Price'))
                    ->money()
                    ->sortable(),
                TextColumn::make('stock_quantity')
                    ->label(__('Stock quantity'))
                    ->numeric()
                    ->sortable(),
                IconColumn::make('is_active')
                    ->label(__('Active'))
                    ->boolean(),
                TextColumn::make('status')
                    ->label(__('Status'))
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'available' => __('Available'),
                        'out_of_stock' => __('Out of Stock'),
                        'discontinued' => __('Discontinued'),
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'available' => 'success',
                        'out_of_stock' => 'danger',
                        'discontinued' => 'warning',
                        default => 'gray',
                    }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->label(__('Category'))
                    ->relationship('category', 'name'),
                Tables\Filters\SelectFilter::make('branch')
                    ->label(__('Branch'))
                    ->relationship('branch', 'name'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
