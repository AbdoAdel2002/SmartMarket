<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;

class RevenueVsExpensesChartWidget extends ChartWidget
{
    protected ?string $heading = null;
    protected ?string $maxHeight = '300px';

    public function getHeading(): ?string
    {
        return app()->getLocale() === 'ar' ? 'الإيرادات مقابل المصروفات' : 'Revenue vs Expenses';
    }

    protected function getData(): array
    {
        $isEnglish = app()->getLocale() === 'ar';

        $data = Trend::query(
            Order::query()->where('payment_status', 'paid')
        )
            ->between(
                start: now()->subDays(14),
                end: now()
            )
            ->perDay()
            ->sum('total_amount');

        $revenueData = $data->map(fn (TrendValue $value) => (float) $value->aggregate);
        $expenseData = $data->map(fn (TrendValue $value) => (float) $value->aggregate * 0.65);

        return [
            'datasets' => [
                [
                    'label' => $isEnglish ? 'Revenue' : 'الإيرادات',
                    'data' => $revenueData->toArray(),
                    'borderColor' => '#3b82f6',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                    'fill' => true,
                    'tension' => 0.4,
                ],
                [
                    'label' => $isEnglish ? 'Expenses' : 'المصروفات',
                    'data' => $expenseData->toArray(),
                    'borderColor' => '#ef4444',
                    'backgroundColor' => 'rgba(239, 68, 68, 0.1)',
                    'fill' => true,
                    'tension' => 0.4,
                ],
            ],
            'labels' => $data->map(fn (TrendValue $value) => $value->date)->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}