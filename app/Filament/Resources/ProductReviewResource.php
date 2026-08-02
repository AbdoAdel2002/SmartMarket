<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductReviewResource\Pages;
use App\Models\ProductReview;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class ProductReviewResource extends Resource
{
    protected static ?string $model = ProductReview::class;

    protected static ?string $recordTitleAttribute = 'id';

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-star';
    }

    public static function getNavigationLabel(): string
    {
        return 'التقييمات';
    }

    public static function getPluralModelLabel(): string
    {
        return 'التقييمات';
    }

    public static function getModelLabel(): string
    {
        return 'تقييم منتج';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            \Filament\Forms\Components\Select::make('product_id')
                ->label('المنتج')
                ->relationship('product', 'name')
                ->searchable()
                ->required(),

            \Filament\Forms\Components\Select::make('user_id')
                ->label('المستخدم')
                ->relationship('user', 'name')
                ->searchable()
                ->required(),

            \Filament\Forms\Components\TextInput::make('rating')
                ->label('التقييم')
                ->numeric()
                ->minValue(1)
                ->maxValue(5)
                ->required(),

            \Filament\Forms\Components\Textarea::make('comment')
                ->label('التعليق')
                ->rows(4),

            \Filament\Forms\Components\Toggle::make('is_visible')
                ->label('مرئي')
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('id')->label('#'),
                \Filament\Tables\Columns\TextColumn::make('product.name')->label('المنتج')->searchable()->limit(40),
                \Filament\Tables\Columns\TextColumn::make('user.name')->label('المستخدم')->searchable(),
                \Filament\Tables\Columns\TextColumn::make('rating')
                    ->label('التقييم')
                    ->formatStateUsing(fn ($state) => str_repeat('★', $state) . str_repeat('☆', 5 - $state)),
                \Filament\Tables\Columns\TextColumn::make('comment')->label('التعليق')->limit(80),
                \Filament\Tables\Columns\IconColumn::make('is_visible')->label('مرئي')->boolean(),
                \Filament\Tables\Columns\TextColumn::make('created_at')->label('التاريخ')->dateTime('d/m/Y'),
            ])
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('rating')
                    ->label('التقييم')
                    ->options([
                        5 => '★★★★★',
                        4 => '★★★★☆',
                        3 => '★★★☆☆',
                        2 => '★★☆☆☆',
                        1 => '★☆☆☆☆',
                    ]),
            ])
            ->actions([
                // Read-only: no edit or delete
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    BulkAction::make('show')
                        ->label('إظهار المحدد')
                        ->icon('heroicon-o-eye')
                        ->color('success')
                        ->action(fn ($records) => $records->each(fn ($r) => $r->update(['is_visible' => true]))),
                    BulkAction::make('hide')
                        ->label('إخفاء المحدد')
                        ->icon('heroicon-o-eye-slash')
                        ->color('warning')
                        ->action(fn ($records) => $records->each(fn ($r) => $r->update(['is_visible' => false]))),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProductReviews::route('/'),
        ];
    }
}