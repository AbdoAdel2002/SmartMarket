<?php

namespace App\Filament\Resources\Coupons\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CouponForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('code')
                    ->label(__('Code'))
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                Select::make('type')
                    ->label(__('Type'))
                    ->options([
                        'fixed' => __('Fixed Amount'),
                        'percentage' => __('Percentage'),
                    ])
                    ->required(),
                TextInput::make('value')
                    ->label(__('Value'))
                    ->numeric()
                    ->required(),
                TextInput::make('min_order_amount')
                    ->label(__('Min Order Amount'))
                    ->numeric()
                    ->default(0),
                TextInput::make('max_uses')
                    ->label(__('Max Uses'))
                    ->numeric()
                    ->nullable(),
                TextInput::make('used_count')
                    ->label(__('Used Count'))
                    ->numeric()
                    ->default(0)
                    ->disabled(),
                DateTimePicker::make('expires_at')
                    ->label(__('Expires At')),
                Toggle::make('is_active')
                    ->label(__('Active'))
                    ->required()
                    ->default(true),
                Select::make('branch_id')
                    ->label(__('Branch'))
                    ->relationship('branch', 'name')
                    ->nullable()
                    ->helperText(__('Leave empty for global coupons')),
            ]);
    }
}
