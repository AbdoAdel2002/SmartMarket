<?php

namespace App\Filament\Resources\Categories\Tables;

use App\Models\Category;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\BulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\ActionGroup;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Collection;

class CategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                IconColumn::make('is_visible')
                    ->label(fn () => __('الظهور'))
                    ->boolean()
                    ->trueIcon('heroicon-o-eye')
                    ->falseIcon('heroicon-o-eye-slash')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->alignCenter(),

                IconColumn::make('is_direct_product_category')
                    ->label(fn () => __('تصنيف منتجات مباشر'))
                    ->boolean()
                    ->trueIcon('heroicon-o-shopping-bag')
                    ->falseIcon('heroicon-o-minus-circle')
                    ->trueColor('info')
                    ->falseColor('gray')
                    ->alignCenter(),

                ImageColumn::make('image')
                    ->label(fn () => __('الصورة'))
                    ->square()
                    ->limit(1)
                    ->defaultImageUrl(fn ($record) => $record->image_url),

                TextColumn::make('name')
                    ->label(fn () => __('الاسم'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('parents.name')
                    ->label(fn () => __('التصنيفات الأب'))
                    ->listWithLineBreaks()
                    ->bulleted()
                    ->searchable()
                    ->sortable(query: fn ($query) => $query->withAggregate('parents', 'name')),

                TextColumn::make('slug')
                    ->label(fn () => __('الرابط'))
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('products_count')
                    ->label(fn () => __('المنتجات'))
                    ->state(fn ($record) => $record->productsInBranchCount())
                    ->sortable(false),

                TextColumn::make('created_at')
                    ->label(fn () => __('تاريخ الإنشاء'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('is_visible')
                    ->label(fn () => __('الظهور'))
                    ->options([
                        '' => __('الكل'),
                        '1' => __('مرئي'),
                        '0' => __('مخفي'),
                    ]),

                SelectFilter::make('is_direct_product_category')
                    ->label(fn () => __('تصنيف منتجات مباشر'))
                    ->options([
                        '' => __('الكل'),
                        '1' => app()->getLocale() === 'ar' ? 'نعم' : 'Yes',
                        '0' => app()->getLocale() === 'ar' ? 'لا' : 'No',
                    ]),

                SelectFilter::make('parent_id')
                    ->label(fn () => __('التصنيف الأب'))
                    ->relationship('parent', 'name')
                    ->searchable(),

                SelectFilter::make('trashed')
                    ->label(fn () => __('المحذوفة'))
                    ->query(fn ($query, array $state) => $state['value'] === 'only'
                        ? $query->onlyTrashed()
                        : ($state['value'] === 'with' ? $query->withTrashed() : $query)
                    )
                    ->options([
                        '' => __('الكل'),
                        'with' => __('مع المحذوفة'),
                        'only' => __('المحذوفة فقط'),
                    ]),
            ])
            ->actions([
                ActionGroup::make([
                    Action::make('toggleVisibility')
                        ->label(fn (Category $record) => $record->is_visible ? __('إخفاء') : __('إظهار'))
                        ->icon(fn (Category $record) => $record->is_visible ? 'heroicon-o-eye-slash' : 'heroicon-o-eye')
                        ->color(fn (Category $record) => $record->is_visible ? 'warning' : 'success')
                        ->action(function (Category $record, Action $action) {
                            $newState = ! $record->is_visible;
                            $record->is_visible = $newState;
                            $record->save();

                            Notification::make()
                                ->title($newState
                                    ? __('تم إظهار التصنيف للمستخدمين')
                                    : __('تم إخفاء التصنيف عن المستخدمين'))
                                ->body($newState
                                    ? __('Category is now visible to users')
                                    : __('Category is now hidden from users'))
                                ->success()
                                ->send();

                            $action->success();
                        })
                        ->requiresConfirmation(),

                    Action::make('toggleDirectProduct')
                        ->label(fn (Category $record) => $record->is_direct_product_category
                            ? __('إلغاء تصنيف المنتجات المباشر')
                            : __('تعيين كتصنيف منتجات مباشر'))
                        ->icon(fn (Category $record) => $record->is_direct_product_category
                            ? 'heroicon-o-minus-circle'
                            : 'heroicon-o-shopping-bag')
                        ->color(fn (Category $record) => $record->is_direct_product_category ? 'gray' : 'info')
                        ->action(function (Category $record, Action $action) {
                            $newState = ! $record->is_direct_product_category;
                            $record->is_direct_product_category = $newState;
                            $record->save();

                            Notification::make()
                                ->title($newState
                                    ? __('تم تعيين التصنيف كتصنيف منتجات مباشر')
                                    : __('تم إلغاء تصنيف المنتجات المباشر'))
                                ->body($newState
                                    ? __('Category is now marked as a direct product category')
                                    : __('Category is no longer a direct product category'))
                                ->success()
                                ->send();

                            $action->success();
                        })
                        ->requiresConfirmation(),

                    EditAction::make()
                        ->label(fn () => __('تعديل')),

                    DeleteAction::make()
                        ->label(fn () => __('حذف'))
                        ->icon('heroicon-o-trash')
                        ->color('danger')
                        ->modalHeading(fn () => app()->getLocale() === 'ar' ? 'حذف التصنيف' : 'Delete Category')
                        ->modalDescription(fn () =>
                            app()->getLocale() === 'ar'
                                ? 'هل أنت متأكد من حذف هذا التصنيف؟ لا يمكن التراجع عن هذا الإجراء.'
                                : 'Are you sure you want to delete this category? This action cannot be undone.'
                        )
                        ->authorize(fn (Category $record) =>
                            $record->products()->count() === 0 && $record->children()->count() === 0
                        )
                        ->before(function (DeleteAction $action, Category $record) {
                            if ($record->products()->count() > 0 || $record->children()->count() > 0) {
                                Notification::make()
                                    ->title(app()->getLocale() === 'ar' ? 'لا يمكن الحذف' : 'Cannot Delete')
                                    ->body(
                                        app()->getLocale() === 'ar'
                                            ? 'لا يمكن حذف التصنيف لأنه يحتوي على منتجات أو تصنيفات فرعية.'
                                            : 'Cannot delete category because it contains products or child categories.'
                                    )
                                    ->danger()
                                    ->send();

                                $action->cancel();
                            }
                        }),
                ])
                ->label(fn () => app()->getLocale() === 'ar' ? 'الإجراءات' : 'Actions')
                ->icon('heroicon-o-ellipsis-horizontal')
                ->size('sm')
                ->color('gray'),
            ])
            ->headerActions([
                RestoreAction::make()
                    ->label(fn () => __('استعادة'))
                    ->visible(fn () => Category::onlyTrashed()->exists()),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    BulkAction::make('showSelected')
                        ->label(fn () => app()->getLocale() === 'ar' ? 'إظهار المحدد' : 'Show Selected')
                        ->icon('heroicon-o-eye')
                        ->color('success')
                        ->action(function (Collection $records) {
                            $records->each(function ($record) {
                                $record->is_visible = true;
                                $record->save();
                            });

                            Notification::make()
                                ->title(__('تمت العملية بنجاح'))
                                ->body(__('Selected categories are now visible'))
                                ->success()
                                ->send();
                        }),

                    BulkAction::make('hideSelected')
                        ->label(fn () => app()->getLocale() === 'ar' ? 'إخفاء المحدد' : 'Hide Selected')
                        ->icon('heroicon-o-eye-slash')
                        ->color('warning')
                        ->action(function (Collection $records) {
                            $records->each(function ($record) {
                                $record->is_visible = false;
                                $record->save();
                            });

                            Notification::make()
                                ->title(__('تمت العملية بنجاح'))
                                ->body(__('Selected categories are now hidden'))
                                ->success()
                                ->send();
                        }),

                    BulkAction::make('markDirectProduct')
                        ->label(fn () => app()->getLocale() === 'ar'
                            ? 'تعيين كتصنيف منتجات مباشر'
                            : 'Mark as Direct Product Category')
                        ->icon('heroicon-o-shopping-bag')
                        ->color('info')
                        ->action(function (Collection $records) {
                            $records->each(function ($record) {
                                $record->is_direct_product_category = true;
                                $record->save();
                            });

                            Notification::make()
                                ->title(__('تمت العملية بنجاح'))
                                ->body(__('Selected categories are now direct product categories'))
                                ->success()
                                ->send();
                        }),

                    BulkAction::make('unmarkDirectProduct')
                        ->label(fn () => app()->getLocale() === 'ar'
                            ? 'إلغاء تعيين كتصنيف منتجات مباشر'
                            : 'Unmark Direct Product Category')
                        ->icon('heroicon-o-minus-circle')
                        ->color('gray')
                        ->action(function (Collection $records) {
                            $records->each(function ($record) {
                                $record->is_direct_product_category = false;
                                $record->save();
                            });

                            Notification::make()
                                ->title(__('تمت العملية بنجاح'))
                                ->body(__('Selected categories are no longer direct product categories'))
                                ->success()
                                ->send();
                        }),

                    BulkAction::make('deleteSelected')
                        ->label(fn () => app()->getLocale() === 'ar' ? 'حذف المحدد' : 'Delete Selected')
                        ->icon('heroicon-o-trash')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->action(function (Collection $records, Action $action) {
                            $protected = $records->filter(fn ($r) => $r->products()->count() > 0 || $r->children()->count() > 0);
                            $deletable = $records->diff($protected);

                            if ($protected->isNotEmpty()) {
                                Notification::make()
                                    ->title(app()->getLocale() === 'ar' ? 'تم الحذف جزئياً' : 'Partially Deleted')
                                    ->body(
                                        app()->getLocale() === 'ar'
                                            ? 'لا يمكن حذف بعض التصنيفات لأنها تحتوي على منتجات أو تصنيفات فرعية.'
                                            : 'Some categories cannot be deleted because they contain products or child categories.'
                                    )
                                    ->warning()
                                    ->send();
                            }

                            if ($deletable->isNotEmpty()) {
                                $deletable->each(fn ($r) => $r->delete());

                                Notification::make()
                                    ->title(__('تم الحذف'))
                                    ->body(
                                        app()->getLocale() === 'ar'
                                            ? "تم حذف {$deletable->count()} تصنيف بنجاح."
                                            : "{$deletable->count()} categories deleted successfully."
                                    )
                                    ->success()
                                    ->send();
                            }

                            $action->success();
                        }),

                    RestoreBulkAction::make()
                        ->label(fn () => app()->getLocale() === 'ar' ? 'استعادة المحدد' : 'Restore Selected'),
                ]),
            ]);
    }
}