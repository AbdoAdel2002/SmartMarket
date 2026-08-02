<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\Product;
use App\Models\User;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class OrderForm
{
    public const TAX_PERCENTAGE = 14.0;

    public static function configure(Schema $schema): Schema
    {
        $t = fn (string $ar, string $en) => app()->getLocale() === 'ar' ? $ar : $en;

        return $schema->components([
            Section::make($t('معلومات الطلب', 'Order Information'))
                ->description($t('بيانات العميل والفرع وحالة الطلب', 'Customer, branch, and order status details'))
                ->schema([
                    Placeholder::make('order_number')
                        ->label($t('رقم الطلب', 'Order Number'))
                        ->content(fn ($record) => $record?->order_number ?: $t('سيتم الإنشاء تلقائياً', 'Will be generated automatically'))
                        ->columnSpanFull(),

                    Select::make('user_id')
                        ->label($t('العميل', 'Customer'))
                        ->relationship('user', 'name', fn ($query) => $query->where('role', '!=', 'admin')->orderBy('name'))
                        ->searchable(['name', 'email'])
                        ->getOptionLabelFromRecordUsing(fn (User $user) => "{$user->name} — {$user->email}")
                        ->preload()
                        ->required()
                        ->columnSpan(1),

                    Select::make('branch_id')
                        ->label($t('الفرع', 'Branch'))
                        ->relationship('branch', 'name')
                        ->required()
                        ->live(onBlur: false)
                        ->afterStateUpdated(fn (Set $set, Get $get) => self::recalcFromRoot($set, $get))
                        ->columnSpan(1),

                    Select::make('status')
                        ->label($t('حالة الطلب', 'Order Status'))
                        ->options([
                            'pending' => $t('قيد الانتظار', 'Pending'),
                            'processing' => $t('قيد المعالجة', 'Processing'),
                            'shipped' => $t('تم الشحن', 'Shipped'),
                            'delivered' => $t('تم التوصيل', 'Delivered'),
                            'cancelled' => $t('ملغى', 'Cancelled'),
                            'refunded' => $t('تم الاسترداد', 'Refunded'),
                        ])
                        ->default('pending')
                        ->required()
                        ->columnSpan(1),

                    Select::make('payment_status')
                        ->label($t('حالة الدفع', 'Payment Status'))
                        ->options([
                            'pending' => $t('قيد الانتظار', 'Pending'),
                            'paid' => $t('مدفوع', 'Paid'),
                            'failed' => $t('فشل', 'Failed'),
                        ])
                        ->default('pending')
                        ->required()
                        ->columnSpan(1),

                    Select::make('payment_method')
                        ->label($t('طريقة الدفع', 'Payment Method'))
                        ->options([
                            'cod' => $t('الدفع عند الاستلام', 'Cash on Delivery'),
                            'card' => $t('بطاقة', 'Card'),
                            'bank_transfer' => $t('تحويل بنكي', 'Bank Transfer'),
                        ])
                        ->default('cod')
                        ->columnSpanFull(),
                ])
                ->columns([
                    'default' => 1,
                    'md' => 2,
                ])
                ->columnSpanFull(),

            Section::make($t('منتجات الطلب', 'Order Products'))
                ->description($t('اختر المنتج والكمية، وسيتم حساب السعر والإجمالي تلقائياً', 'Choose products and quantities, prices and totals will be calculated automatically'))
                ->schema([
                    Repeater::make('items')
                        ->label($t('العناصر', 'Items'))
                        ->schema([
                            Select::make('product_id')
                                ->label($t('المنتج', 'Product'))
                                ->searchable()
                                ->preload()
                                ->options(fn () => Product::query()
                                    ->with('category')
                                    ->orderBy('name')
                                    ->limit(50)
                                    ->get()
                                    ->mapWithKeys(fn (Product $product) => [
                                        $product->id => $product->getAdminOrderLabel(),
                                    ])
                                    ->toArray())
                                ->getSearchResultsUsing(fn (string $search): array => Product::query()
                                    ->with('category')
                                    ->where(function ($query) use ($search) {
                                        $query->where('name', 'like', "%{$search}%")
                                            ->orWhereHas('category', fn ($categoryQuery) => $categoryQuery->where('name', 'like', "%{$search}%"));
                                    })
                                    ->orderBy('name')
                                    ->limit(50)
                                    ->get()
                                    ->mapWithKeys(fn (Product $product) => [
                                        $product->id => $product->getAdminOrderLabel(),
                                    ])
                                    ->toArray())
                                ->getOptionLabelUsing(fn ($value): ?string => Product::query()
                                    ->with('category')
                                    ->find($value)
                                    ?->getAdminOrderLabel())
                                ->required()
                                ->live(onBlur: false)
                                ->afterStateUpdated(function ($state, Set $set, Get $get) {
                                    if (! $state) {
                                        $set('product_sku', null);
                                        $set('price', 0);
                                        $set('line_total', 0);
                                        self::recalcFromRepeater($set, $get);
                                        return;
                                    }

                                    $product = Product::query()->with('category')->find($state);

                                    if (! $product) {
                                        return;
                                    }

                                    $price = self::getProductPrice($product);
                                    $quantity = max(1, (int) ($get('quantity') ?: 1));

                                    $set('product_sku', $product->sku ?? null);
                                    $set('quantity', $quantity);
                                    $set('price', $price);
                                    $set('line_total', round($quantity * $price, 2));

                                    self::recalcFromRepeater($set, $get);
                                })
                                ->columnSpanFull(),

                            Grid::make([
                                'default' => 1,
                                'md' => 3,
                            ])->schema([
                                TextInput::make('quantity')
                                    ->label($t('الكمية', 'Quantity'))
                                    ->numeric()
                                    ->default(1)
                                    ->minValue(1)
                                    ->required()
                                    ->live(onBlur: false)
                                    ->afterStateUpdated(function ($state, Set $set, Get $get) {
                                        $quantity = max(1, (int) ($state ?: 1));
                                        $price = (float) ($get('price') ?: 0);

                                        $set('quantity', $quantity);
                                        $set('line_total', round($quantity * $price, 2));

                                        self::recalcFromRepeater($set, $get);
                                    }),

                                TextInput::make('price')
                                    ->label($t('السعر', 'Price'))
                                    ->numeric()
                                    ->prefix('$')
                                    ->disabled()
                                    ->dehydrated(true)
                                    ->extraInputAttributes([
                                        'readonly' => true,
                                        'style' => 'pointer-events:none;',
                                    ])
                                    ->columnSpan(2),
                                TextInput::make('line_total')
                                    ->label($t('الإجمالي', 'Total'))
                                    ->numeric()
                                    ->prefix('$')
                                    ->disabled()
                                    ->dehydrated(false),
                            ])->columnSpanFull(),

                            Hidden::make('product_sku'),
                        ])
                        ->columns(1)
                        ->defaultItems(1)
                        ->minItems(1)
                        ->addActionLabel($t('أضف منتج', 'Add Product'))
                        ->reorderable(false)
                        ->collapsible()
                        ->itemLabel(function (array $state): ?string {
                            if (empty($state['product_id'])) {
                                return null;
                            }

                            return Product::query()
                                ->with('category')
                                ->find($state['product_id'])
                                ?->getAdminOrderLabel();
                        }),
                ])
                ->columnSpanFull(),

            Section::make($t('ملخص الطلب', 'Order Summary'))
                ->description($t('يتم حساب الخصم والضريبة والإجمالي تلقائياً', 'Discount, tax, and total are calculated automatically'))
                ->schema([
                    TextInput::make('subtotal')
                        ->label($t('المجموع الفرعي', 'Subtotal'))
                        ->numeric()
                        ->prefix('$')
                        ->disabled()
                        ->dehydrated(true)
                        ->default(0)
                        ->columnSpan(1),

                    TextInput::make('discount_percentage')
                        ->label($t('الخصم %', 'Discount %'))
                        ->numeric()
                        ->minValue(0)
                        ->maxValue(100)
                        ->default(0)
                        ->suffix('%')
                        ->live(onBlur: false)
                        ->afterStateUpdated(fn (Set $set, Get $get) => self::recalcFromRoot($set, $get))
                        ->columnSpan(1),

                    TextInput::make('discount_amount')
                        ->label($t('قيمة الخصم', 'Discount Amount'))
                        ->numeric()
                        ->prefix('$')
                        ->disabled()
                        ->dehydrated(true)
                        ->default(0)
                        ->columnSpan(1),

                    TextInput::make('shipping_fee')
                        ->label($t('رسوم الشحن', 'Shipping Fee'))
                        ->numeric()
                        ->minValue(0)
                        ->prefix('$')
                        ->default(0)
                        ->live(onBlur: false)
                        ->afterStateUpdated(fn (Set $set, Get $get) => self::recalcFromRoot($set, $get))
                        ->columnSpan(1),

                    TextInput::make('tax_percentage')
                        ->label($t('الضريبة 14%', 'Tax 14%'))
                        ->numeric()
                        ->disabled()
                        ->dehydrated(true)
                        ->default(self::TAX_PERCENTAGE)
                        ->suffix('%')
                        ->columnSpan(1),

                    TextInput::make('tax_amount')
                        ->label($t('قيمة الضريبة', 'Tax Amount'))
                        ->numeric()
                        ->prefix('$')
                        ->disabled()
                        ->dehydrated(true)
                        ->default(0)
                        ->columnSpan(1),

                    TextInput::make('total_amount')
                        ->label($t('المبلغ الإجمالي', 'Total Amount'))
                        ->numeric()
                        ->prefix('$')
                        ->disabled()
                        ->dehydrated(true)
                        ->default(0)
                        ->columnSpanFull(),
                ])
                ->columns([
                    'default' => 1,
                    'md' => 2,
                    'xl' => 3,
                ])
                ->columnSpanFull(),
        ]);
    }

    public static function recalcFromRoot(Set $set, Get $get): void
    {
        self::applyTotals($set, $get, '');
    }

    public static function recalcFromRepeater(Set $set, Get $get): void
    {
        self::applyTotals($set, $get, '../../');
    }

    protected static function applyTotals(Set $set, Get $get, string $prefix): void
    {
        $items = $get($prefix . 'items') ?? [];

        $subtotal = collect($items)->sum(function ($item) {
            $quantity = max(1, (int) ($item['quantity'] ?? 1));
            $price = max(0, (float) ($item['price'] ?? 0));

            return $quantity * $price;
        });

        $subtotal = round($subtotal, 2);

        $discountPercentage = min(100, max(0, (float) ($get($prefix . 'discount_percentage') ?? 0)));
        $discountAmount = round($subtotal * ($discountPercentage / 100), 2);

        $taxBase = max(0, $subtotal - $discountAmount);
        $taxAmount = round($taxBase * (self::TAX_PERCENTAGE / 100), 2);

        $shippingFee = max(0, (float) ($get($prefix . 'shipping_fee') ?? 0));
        $totalAmount = round($taxBase + $taxAmount + $shippingFee, 2);

        $set($prefix . 'subtotal', $subtotal);
        $set($prefix . 'discount_percentage', $discountPercentage);
        $set($prefix . 'discount_amount', $discountAmount);
        $set($prefix . 'tax_percentage', self::TAX_PERCENTAGE);
        $set($prefix . 'tax_amount', $taxAmount);
        $set($prefix . 'shipping_fee', $shippingFee);
        $set($prefix . 'total_amount', max(0, $totalAmount));
    }

    public static function recalculateSubtotal(array $items): float
    {
        return round(collect($items)
            ->filter(fn ($item) => isset($item['product_id'], $item['quantity'], $item['price']))
            ->sum(fn ($item) => ((float) $item['price']) * ((int) $item['quantity'])), 2);
    }

    protected static function getProductPrice(Product $product): float
    {
        foreach (['price', 'sale_price', 'final_price', 'regular_price'] as $column) {
            if (isset($product->{$column}) && $product->{$column} !== null) {
                return (float) $product->{$column};
            }
        }

        return 0.0;
    }
}