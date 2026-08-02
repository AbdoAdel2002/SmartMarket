<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;
use Carbon\Carbon;

class NetProfitChartWidget extends ChartWidget
{
    protected static ?int $sort = 40;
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
        return app()->getLocale() === 'ar' ? 'صافي الربح' : 'Net Profit Trend';
    }

    public function getSubheading(): ?string
    {
        return app()->getLocale() === 'ar' ? '25% هامش الربح' : '25% Profit Margin';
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

        $profitData = $data->map(fn (TrendValue $value) => (float) $value->aggregate * 0.25);

        $labels = $data->map(fn (TrendValue $value) => Carbon::parse($value->date)->format($isEnglish ? 'M d' : 'd M'))->toArray();

        $totalProfit = $profitData->sum();
        $avgProfit = $profitData->count() > 0 ? $totalProfit / $profitData->count() : 0;

        return [
            'datasets' => [
                [
                    'label' => $isEnglish ? 'صافي الربح ($)' : 'Net Profit ($)',
                    'data' => $profitData->toArray(),
                    'borderColor' => '#22c55e',
                    'backgroundColor' => 'rgba(34, 197, 94, 0.15)',
                    'fill' => true,
                    'tension' => 0.4,
                    'pointRadius' => 4,
                    'pointHoverRadius' => 6,
                    'pointBackgroundColor' => '#22c55e',
                    'pointBorderColor' => '#ffffff',
                    'pointBorderWidth' => 2,
                    'borderWidth' => 3,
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
                    'display' => false,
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
                        'label' => 'function(context) { return "$" + context.raw.toLocaleString(); }',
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
                        'callback' => 'function(value) { return "$" + value; }',
                    ],
                ],
            ],
            'responsive' => true,
            'maintainAspectRatio' => false,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}