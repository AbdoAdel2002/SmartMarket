<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentOrdersWidget extends BaseWidget
{
    protected static ?int $sort = 90;
    protected static ?string $maxHeight = '380px';

    public function getColumnSpan(): int | string | array
    {
        return [
            'default' => 1,
            'sm' => 1,
            'md' => 1,
            'lg' => 1,
            'xl' => 6,
        ];
    }

    public function getHeading(): ?string
    {
        return app()->getLocale() === 'ar' ? 'الطلبات الأخيرة' : 'Recent Orders';
    }

    public function getSubheading(): ?string
    {
        return app()->getLocale() === 'ar' ? 'أحدث الطلبات المستلمة' : 'Latest Received Orders';
    }

    public function table(Table $table): Table
    {
        $isEnglish = app()->getLocale() === 'ar';

        return $table
            ->query(Order::query()->latest()->limit(10))
            ->emptyStateHeading($isEnglish ? 'لا توجد طلبات' : 'No Orders Yet')
            ->emptyStateDescription($isEnglish ? 'ستظهر الطلبات هنا بمجرد تقديمها' : 'Orders will appear here once placed')
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('order_number')
                    ->label($isEnglish ? 'رقم الطلب' : 'Order #')
                    ->weight('bold')
                    ->searchable()
                    ->size('sm'),

                TextColumn::make('user.name')
                    ->label($isEnglish ? 'العميل' : 'Customer')
                    ->searchable()
                    ->placeholder('—')
                    ->size('sm'),

                TextColumn::make('total_amount')
                    ->label($isEnglish ? 'الإجمالي' : 'Total')
                    ->money('USD')
                    ->weight('bold')
                    ->color('success')
                    ->size('sm'),

                TextColumn::make('status')
                    ->label($isEnglish ? 'الحالة' : 'Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'processing' => 'info',
                        'shipped' => 'primary',
                        'delivered' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => Order::statusLabel($state))
                    ->size('sm'),

                TextColumn::make('created_at')
                    ->label($isEnglish ? 'التاريخ' : 'Date')
                    ->dateTime('d M, H:i')
                    ->size('sm'),
            ])
            ->recordUrl(fn (Order $order) => route('filament.admin.resources.orders.edit', $order));
    }
}