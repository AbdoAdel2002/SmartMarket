<?php

namespace App\Filament\Resources\Branches;

use App\Filament\Resources\Branches\Pages\ManageBranches;
use App\Models\Branch;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BranchResource extends Resource
{
    protected static ?string $model = Branch::class;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-building-storefront';
    }

    public static function getNavigationLabel(): string
    {
        return __('Branches');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Branches');
    }

    public static function getModelLabel(): string
    {
        return __('Branch');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('Branch Information'))
                    ->description(__('Manage the name and location details of this branch.'))
                    ->icon('heroicon-o-building-storefront')
                    ->schema([
                        TextInput::make('name')
                            ->label(__('Branch Name'))
                            ->placeholder('e.g. Main Hub')
                            ->prefixIcon('heroicon-o-building-office-2')
                            ->required()
                            ->maxLength(255),
                            
                        TextInput::make('location')
                            ->label(__('Location / Address'))
                            ->placeholder('e.g. Downtown NY')
                            ->prefixIcon('heroicon-o-map-pin')
                            ->maxLength(255),
                            
                        Toggle::make('is_active')
                            ->label(__('Active Status'))
                            ->helperText(__('Toggle to enable or disable operations for this branch.'))
                            ->onIcon('heroicon-s-check')
                            ->offIcon('heroicon-s-x-mark')
                            ->onColor('success')
                            ->offColor('danger')
                            ->required()
                            ->default(true),
                    ])->columns(1)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('Name'))
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->icon('heroicon-o-building-office-2')
                    ->color('primary'),
                    
                TextColumn::make('location')
                    ->label(__('Address'))
                    ->searchable()
                    ->icon('heroicon-o-map-pin')
                    ->color('gray'),
                    
                IconColumn::make('is_active')
                    ->label(__('Status'))
                    ->boolean()
                    ->trueIcon('heroicon-s-check-circle')
                    ->falseIcon('heroicon-s-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->sortable(),
                    
                TextColumn::make('created_at')
                    ->label(__('Created At'))
                    ->dateTime('M d, Y')
                    ->sortable()
                    ->color('gray')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make()
                    ->successNotification(
                        \Filament\Notifications\Notification::make()
                            ->success()
                            ->title(__('Branch Updated'))
                            ->body(__('Branch details have been saved.'))
                            ->duration(1500)
                    ),
                DeleteAction::make()
                    ->successNotification(
                        \Filament\Notifications\Notification::make()
                            ->danger()
                            ->title(__('Branch Deleted'))
                            ->body(__('The branch has been permanently removed.'))
                            ->duration(1500)
                    ),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageBranches::route('/'),
        ];
    }
}
