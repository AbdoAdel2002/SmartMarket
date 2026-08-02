<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;
use Illuminate\Support\Carbon;

class SalesChartWidget extends ChartWidget
{
    protected static ?int $sort = 20;
    protected ?string $maxHeight = '340px';

    protected ?Carbon $startDate = null;
    protected ?Carbon $endDate = null;

    public function getColumnSpan(): int | string | array
    {
        return [
            'default' => 1,
            'sm' => 1,
            'md' => 2,
            'lg' => 2,
            'xl' => 12,
        ];
    }

    public function getHeading(): ?string
    {
        return app()->getLocale() === 'ar' ? 'المبيعات اليومية' : 'Daily Sales Trend';
    }

    public function getSubheading(): ?string
    {
        $start = $this->startDate ?? now()->subDays(14);
        $end = $this->endDate ?? now();

        return $start->format('M d') . ' - ' . $end->format('M d, Y');
    }

    protected function getData(): array
    {
        $isEnglish = app()->getLocale() === 'ar';

        $start = $this->startDate ?? now()->subDays(14);
        $end = $this->endDate ?? now();

        $data = Trend::query(
            Order::query()->where('payment_status', 'paid')
        )
            ->between(
                start: $start,
                end: $end
            )
            ->perDay()
            ->sum('total_amount');

        $labels = $data->map(fn (TrendValue $value) => Carbon::parse($value->date)->format($isEnglish ? 'M d' : 'd M'))->toArray();

        $total = $data->sum(fn (TrendValue $value) => $value->aggregate);
        $avg = $data->count() > 0 ? $total / $data->count() : 0;

        return [
            'datasets' => [
                [
                    'label' => $isEnglish ? 'المبيعات ($)' : 'Sales ($)',
                    'data' => $data->map(fn (TrendValue $value) => (float) $value->aggregate)->toArray(),
                    'borderColor' => '#3b82f6',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                    'fill' => true,
                    'tension' => 0.4,
                    'pointRadius' => 4,
                    'pointHoverRadius' => 6,
                    'pointBackgroundColor' => '#3b82f6',
                    'pointBorderColor' => '#ffffff',
                    'pointBorderWidth' => 2,
                    'borderWidth' => 3,
                ],
            ],
            'labels' => $labels,
            'total' => $total,
            'average' => $avg,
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
        return 'line';
    }
}