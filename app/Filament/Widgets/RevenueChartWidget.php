<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;
use Carbon\Carbon;

class RevenueChartWidget extends ChartWidget
{
    protected static ?int $sort = 30;
    protected ?string $maxHeight = '320px';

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
        return app()->getLocale() === 'ar' ? 'الإيرادات الشهرية' : 'Monthly Revenue';
    }

    public function getSubheading(): ?string
    {
        return app()->getLocale() === 'ar' ? 'آخر 6 أشهر' : 'Last 6 Months';
    }

    protected function getData(): array
    {
        $isEnglish = app()->getLocale() === 'ar';

        $currentData = Trend::query(
            Order::query()->where('payment_status', 'paid')
        )
            ->between(
                start: now()->subMonths(6),
                end: now()
            )
            ->perMonth()
            ->sum('total_amount');

        $previousData = Trend::query(
            Order::query()->where('payment_status', 'paid')
        )
            ->between(
                start: now()->subMonths(12),
                end: now()->subMonths(6)
            )
            ->perMonth()
            ->sum('total_amount');

        $labels = $currentData->map(fn (TrendValue $value) => Carbon::parse($value->date)->format($isEnglish ? 'M Y' : 'Y M'))->toArray();

        $currentValues = $currentData->map(fn (TrendValue $value) => (float) $value->aggregate)->toArray();
        $previousValues = $previousData->map(fn (TrendValue $value) => (float) $value->aggregate)->toArray();

        while (count($previousValues) < count($currentValues)) {
            array_unshift($previousValues, 0);
        }

        return [
            'datasets' => [
                [
                    'label' => $isEnglish ? 'هذا الشهر' : 'This Month',
                    'data' => $currentValues,
                    'backgroundColor' => 'rgba(59, 130, 246, 0.9)',
                    'borderColor' => '#3b82f6',
                    'borderWidth' => 3,
                    'borderRadius' => 10,
                    'borderSkipped' => false,
                ],
                [
                    'label' => $isEnglish ? 'الشهر السابق' : 'Previous Month',
                    'data' => $previousValues,
                    'backgroundColor' => 'rgba(156, 163, 175, 0.5)',
                    'borderColor' => '#9ca3af',
                    'borderWidth' => 3,
                    'borderRadius' => 10,
                    'borderSkipped' => false,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'top',
                    'labels' => [
                        'font' => [
                            'family' => 'Cairo',
                            'size' => 12,
                        ],
                        'color' => '#9ca3af',
                        'padding' => 15,
                        'usePointStyle' => true,
                        'pointStyle' => 'circle',
                    ],
                ],
                'tooltip' => [
                    'backgroundColor' => 'rgba(0, 0, 0, 0.8)',
                    'titleFont' => [
                        'family' => 'Cairo',
                    ],
                    'bodyFont' => [
                        'family' => 'Cairo',
                    ],
                    'padding' => 12,
                    'cornerRadius' => 8,
                    'callbacks' => [
                        'label' => 'function(context) { return context.dataset.label + ": $" + context.raw.toLocaleString(); }',
                    ],
                ],
            ],
            'scales' => [
                'x' => [
                    'grid' => [
                        'display' => false,
                    ],
                    'ticks' => [
                        'font' => [
                            'family' => 'Cairo',
                            'size' => 11,
                        ],
                        'color' => '#9ca3af',
                    ],
                ],
                'y' => [
                    'grid' => [
                        'color' => 'rgba(156, 163, 175, 0.1)',
                    ],
                    'ticks' => [
                        'font' => [
                            'family' => 'Cairo',
                            'size' => 11,
                        ],
                        'color' => '#9ca3af',
                        'callback' => 'function(value) { return "$" + value.toLocaleString(); }',
                    ],
                ],
            ],
            'responsive' => true,
            'maintainAspectRatio' => false,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}