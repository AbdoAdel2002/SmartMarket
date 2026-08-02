<?php

namespace App\Filament\Resources\Inventories;

use App\Filament\Resources\Inventories\Pages\ManageInventories;
use App\Models\Inventory;
use App\Models\Product;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class InventoryResource extends Resource
{
    protected static ?string $model = Inventory::class;

    protected static ?string $recordTitleAttribute = 'id';

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-archive-box';
    }

    public static function getNavigationLabel(): string
    {
        return app()->getLocale() === 'ar' ? 'المخزون' : 'Inventory';
    }

    public static function getPluralModelLabel(): string
    {
        return app()->getLocale() === 'ar' ? 'المخزون' : 'Inventory';
    }

    public static function getModelLabel(): string
    {
        return app()->getLocale() === 'ar' ? 'مخزون' : 'Inventory';
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['product.category', 'branch']);
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('product_id')
                    ->label(fn () => __('Product'))
                    ->relationship('product', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('branch_id')
                    ->label(fn () => __('Branch'))
                    ->relationship('branch', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('quantity')
                    ->label(fn () => __('Quantity'))
                    ->numeric()
                    ->default(0)
                    ->required()
                    ->afterStateUpdated(function ($state, $record) {
                        if ($record && $record->product_id) {
                            Product::where('id', $record->product_id)
                                ->update(['stock_quantity' => (int) $state]);
                        }
                    }),

                TextInput::make('low_stock_threshold')
                    ->label(fn () => __('Low Stock Threshold'))
                    ->numeric()
                    ->default(5)
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultGroup('branch.name')
            ->groups([
                \Filament\Tables\Grouping\Group::make('branch.name')
                    ->label(fn () => app()->getLocale() === 'ar' ? 'الفرع' : 'Branch')
                    ->collapsible(),
            ])
            ->columns([
                TextColumn::make('product.name')
                    ->label(fn () => app()->getLocale() === 'ar' ? 'المنتج' : 'Product')
                    ->getStateUsing(fn ($record) => $record->product?->display_name ?? $record->product?->name ?? '—')
                    ->searchable(['name'])
                    ->sortable()
                    ->icon('heroicon-o-cube')
                    ->weight('bold')
                    ->wrap(),

                TextColumn::make('product.category.name')
                    ->label(fn () => app()->getLocale() === 'ar' ? 'الفئة' : 'Category')
                    ->badge()
                    ->color('info')
                    ->sortable(),

                TextColumn::make('product.price')
                    ->label(fn () => app()->getLocale() === 'ar' ? 'السعر' : 'Price')
                    ->getStateUsing(fn ($record) => $record->product?->price
                        ? number_format((float) $record->product->price, 2) . ' EGP'
                        : '—'
                    )
                    ->icon('heroicon-o-banknotes')
                    ->color('success')
                    ->sortable(),

                TextColumn::make('quantity')
                    ->label(fn () => app()->getLocale() === 'ar' ? 'الكمية المتاحة' : 'Available Qty')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color(fn ($record): string => match (true) {
                        $record?->quantity === 0                                    => 'danger',
                        $record?->quantity <= ($record?->low_stock_threshold ?? 5)  => 'warning',
                        default                                                     => 'success',
                    })
                    ->formatStateUsing(fn ($state) => $state . ' ' . (app()->getLocale() === 'ar' ? 'قطعة' : 'pcs')),

                TextColumn::make('stock_status')
                    ->label(fn () => app()->getLocale() === 'ar' ? 'الحالة' : 'Status')
                    ->getStateUsing(function ($record) {
                        if (! $record) return 'unknown';
                        if ($record->quantity === 0) return 'out_of_stock';
                        if ($record->quantity <= ($record->low_stock_threshold ?? 5)) return 'low_stock';
                        return 'in_stock';
                    })
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'out_of_stock' => 'danger',
                        'low_stock'    => 'warning',
                        'in_stock'     => 'success',
                        default        => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'out_of_stock' => app()->getLocale() === 'ar' ? 'نفذ المخزون' : 'Out of Stock',
                        'low_stock'    => app()->getLocale() === 'ar' ? 'مخزون منخفض' : 'Low Stock',
                        'in_stock'     => app()->getLocale() === 'ar' ? 'متوفر' : 'In Stock',
                        default        => '—',
                    }),

                TextColumn::make('low_stock_threshold')
                    ->label(fn () => app()->getLocale() === 'ar' ? 'حد التنبيه' : 'Alert Threshold')
                    ->numeric()
                    ->color('gray')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label(fn () => app()->getLocale() === 'ar' ? 'آخر تحديث' : 'Last Updated')
                    ->dateTime('M d, Y')
                    ->sortable()
                    ->color('gray')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('branch')
                    ->label(fn () => app()->getLocale() === 'ar' ? 'الفرع' : 'Branch')
                    ->relationship('branch', 'name')
                    ->searchable()
                    ->preload(),

                Filter::make('low_stock')
                    ->label(fn () => app()->getLocale() === 'ar' ? 'مخزون منخفض' : 'Low Stock')
                    ->query(fn ($query) => $query->whereColumn('quantity', '<=', 'low_stock_threshold')->where('quantity', '>', 0)),

                Filter::make('out_of_stock')
                    ->label(fn () => app()->getLocale() === 'ar' ? 'نفذ من المخزون' : 'Out of Stock')
                    ->query(fn ($query) => $query->where('quantity', 0)),
            ])
            ->actions([
                EditAction::make()
                    ->label(fn () => __('Edit'))
                    ->successNotification(
                        Notification::make()
                            ->success()
                            ->title(__('Inventory Updated'))
                            ->duration(1500)
                    ),

                DeleteAction::make()
                    ->label(fn () => __('Delete'))
                    ->icon('heroicon-o-trash')
                    ->color('danger')
                    ->successNotification(
                        Notification::make()
                            ->danger()
                            ->title(__('Inventory Deleted'))
                            ->duration(1500)
                    ),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    BulkAction::make('syncStockFromInventory')
                        ->label(fn () => app()->getLocale() === 'ar'
                            ? 'مزامنة المخزون للمنتج'
                            : 'Sync Stock to Product')
                        ->icon('heroicon-o-arrow-right-circle')
                        ->color('warning')
                        ->action(function (Collection $records) {
                            $updated = 0;
                            foreach ($records as $inv) {
                                if ($inv->product_id) {
                                    Product::where('id', $inv->product_id)
                                        ->update(['stock_quantity' => $inv->quantity]);
                                    $updated++;
                                }
                            }
                            Notification::make()
                                ->title(app()->getLocale() === 'ar' ? 'تم التحديث' : 'Updated')
                                ->body(app()->getLocale() === 'ar'
                                    ? "تم تحديث {$updated} منتج."
                                    : "{$updated} products updated.")
                                ->success()
                                ->duration(1500)
                                ->send();
                        }),

                    DeleteBulkAction::make()
                        ->label(fn () => app()->getLocale() === 'ar' ? 'حذف المحدد' : 'Delete Selected'),
                ]),
            ]);
    }

    public static function getHeaderActions(): array
    {
        return [
            Action::make('syncAll')
                ->label(fn () => app()->getLocale() === 'ar' ? 'مزامنة الكل' : 'Sync All')
                ->icon('heroicon-o-refresh')
                ->color('info')
                ->action(function () {
                    $count = 0;
                    Product::whereNotNull('branch_id')->chunk(100, function ($products) use (&$count) {
                        foreach ($products as $product) {
                            Inventory::updateOrCreate(
                                ['product_id' => $product->id, 'branch_id' => $product->branch_id],
                                ['quantity' => $product->stock_quantity ?? 0]
                            );
                            $count++;
                        }
                    });
                    Notification::make()
                        ->title(app()->getLocale() === 'ar' ? 'تمت المزامنة' : 'Synced')
                        ->body(app()->getLocale() === 'ar'
                            ? "تم مزامنة {$count} منتج."
                            : "{$count} products synced.")
                        ->success()
                        ->send();
                }),
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageInventories::route('/'),
        ];
    }
}