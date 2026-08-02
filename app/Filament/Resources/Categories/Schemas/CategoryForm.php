<?php

namespace App\Filament\Resources\Categories\Schemas;

use App\Models\Category;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('اسم التصنيف')
                ->required()
                ->maxLength(255)
                ->live(onBlur: true)
                ->afterStateUpdated(function ($operation, $state, $set) {
                    if ($operation === 'create') {
                        $set('slug', Str::slug($state));
                    }
                })
                ->unique(ignoreRecord: true),

            TextInput::make('slug')
                ->label('رابط التصنيف')
                ->required()
                ->maxLength(255)
                ->dehydrateStateUsing(fn ($state) => Str::slug($state))
                ->unique(ignoreRecord: true),

            Select::make('parent_id')
                ->label('التصنيف الأب')
                ->options(function ($record) {
                    return Category::query()
                        ->when($record, fn ($query) => $query->where('id', '!=', $record->id))
                        ->orderBy('name')
                        ->pluck('name', 'id')
                        ->toArray();
                })
                ->searchable()
                ->preload()
                ->nullable()
                ->dehydrated(true),

            Textarea::make('description')
                ->label('الوصف')
                ->nullable()
                ->rows(3)
                ->columnSpanFull(),

            FileUpload::make('image')
                ->label('صورة التصنيف')
                ->disk('public')
                ->directory('categories')
                ->image()
                ->nullable(),

            TextInput::make('image_url')
                ->label('رابط الصورة')
                ->url()
                ->nullable()
                ->columnSpanFull(),

            Toggle::make('is_visible')
                ->label('عرض للمستخدمين')
                ->default(true)
                ->dehydrated(true),

            Toggle::make('is_direct_product_category')
                ->label('هل هذا التصنيف خاص بمنتجات مباشرة؟')
                ->default(false)
                ->dehydrated(true)
                ->helperText('فعّله فقط لتصنيف يمثل موديل منتج مباشر مثل iphone 17 pro max، وليس smart phones أو Apple أو iPhone.'),
        ]);
    }
}