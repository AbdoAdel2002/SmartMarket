<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Models\Product;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        $t = fn (string $ar, string $en) => app()->getLocale() === 'ar' ? $ar : $en;

        return $schema->components([
            Section::make($t('معلومات المنتج', 'Product Information'))
                ->schema([
                    TextInput::make('name')
                        ->label($t('اسم المنتج', 'Product Name'))
                        ->required()
                        ->maxLength(255),

                    TextInput::make('slug')
                        ->label($t('الرابط الدائم', 'Slug'))
                        ->required()
                        ->maxLength(255)
                        ->unique(ignoreRecord: true),

                    Textarea::make('description')
                        ->label($t('الوصف', 'Description'))
                        ->rows(4)
                        ->maxLength(65535)
                        ->columnSpanFull(),

                    Select::make('category_id')
                        ->label($t('التصنيف', 'Category'))
                        ->relationship('category', 'name')
                        ->searchable()
                        ->preload()
                        ->required(),

                    Select::make('direct_product_category_id')
                        ->label($t('فئة المنتج المباشرة', 'Direct Product Category'))
                        ->relationship('directProductCategory', 'name')
                        ->searchable()
                        ->preload()
                        ->nullable()
                        ->helperText($t('اختر الفئة المشتركة بين متغيرات هذا المنتج (الألوان/الموديلات)', 'Select the shared category for product variants (colors/models)')),

                    Select::make('branch_id')
                        ->label($t('الفرع', 'Branch'))
                        ->relationship('branch', 'name')
                        ->searchable()
                        ->preload()
                        ->nullable(),
                ])
                ->columns(2),

            Section::make($t('الصور', 'Images'))
                ->schema([
                    FileUpload::make('featured_image')
                        ->label($t('الصورة الرئيسية', 'Main Image'))
                        ->image()
                        ->directory('products/featured')
                        ->nullable()
                        ->helperText($t('ارفع صورة من جهازك', 'Upload an image from your device')),

                    TextInput::make('featured_image_url')
                        ->label($t('رابط الصورة الرئيسية', 'Main Image URL'))
                        ->url()
                        ->nullable()
                        ->dehydrated(true)
                        ->helperText($t('أو أدخل رابط صورة من الإنترنت', 'Or enter an image URL from the web')),

                    FileUpload::make('gallery_images')
                        ->label($t('صور المنتج', 'Product Images'))
                        ->image()
                        ->multiple()
                        ->directory('products/gallery')
                        ->maxFiles(10)
                        ->nullable(),

                    Repeater::make('gallery_urls')
                        ->label($t('روابط صور المنتج', 'Product Image URLs'))
                        ->schema([
                            TextInput::make('url')
                                ->label($t('رابط صورة', 'Image URL'))
                                ->url()
                                ->required(),
                        ])
                        ->addActionLabel($t('إضافة رابط صورة', 'Add Image URL'))
                        ->default([])
                        ->columnSpanFull(),
                ])
                ->columns(2),

            Section::make($t('السعر والمخزون', 'Pricing & Stock'))
                ->schema([
                    TextInput::make('price')
                        ->label($t('السعر', 'Price'))
                        ->numeric()
                        ->required()
                        ->minValue(0)
                        ->prefix('$'),

                    TextInput::make('compare_at_price')
                        ->label($t('السعر المقارن', 'Compare At Price'))
                        ->numeric()
                        ->minValue(0)
                        ->prefix('$'),

                    TextInput::make('sku')
                        ->label($t('رمز المنتج', 'SKU'))
                        ->maxLength(255)
                        ->hint(fn ($state) => $state ? strtoupper($state) : '')
                        ->live(onBlur: true)
                        ->afterStateUpdated(function ($state, callable $set) {
                            if ($state) {
                                $normalized = strtoupper(trim($state));
                                $normalized = preg_replace('/\s+/', '-', $normalized);
                                $set('sku', $normalized);
                            }
                        })
                        ->default(function () {
                            do {
                                $sku = 'SKU-' . strtoupper(Str::random(10));
                            } while (Product::where('sku', $sku)->exists());
                            return $sku;
                        })
                        ->unique(
                            table: Product::class,
                            column: 'sku',
                            ignoreRecord: true
                        )
                        ->validationMessages([
                            'unique' => $t('هذا الـ SKU مستخدم بالفعل.', 'This SKU is already in use.'),
                        ]),

                    TextInput::make('stock_quantity')
                        ->label($t('كمية المخزون', 'Stock Quantity'))
                        ->numeric()
                        ->default(0)
                        ->minValue(0),
                ])
                ->columns(2),

            Section::make($t('الحالة', 'Status'))
                ->schema([
                    Toggle::make('is_active')
                        ->label($t('نشط', 'Active'))
                        ->required()
                        ->default(true),

                    Select::make('status')
                        ->label($t('حالة المنتج', 'Product Status'))
                        ->options([
                            'available' => $t('متوفر', 'Available'),
                            'out_of_stock' => $t('غير متوفر', 'Out of Stock'),
                            'discontinued' => $t('متوقف', 'Discontinued'),
                        ])
                        ->default('available')
                        ->required(),
                ])
                ->columns(2),
        ]);
    }
}