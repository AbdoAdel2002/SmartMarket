<?php

namespace App\Filament\Widgets;

use App\Models\OrderItem;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class BestSellingProductsChartWidget extends ChartWidget
{
    protected static ?int $sort = 60;
    protected ?string $maxHeight = '360px';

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
        return app()->getLocale() === 'ar' ? 'أفضل المنتجات مبيعاً' : 'Best Selling Products';
    }

    public function getSubheading(): ?string
    {
        return app()->getLocale() === 'ar' ? 'حسب الوحدات المباعة' : 'By Units Sold';
    }

    protected function getData(): array
    {
        $isEnglish = app()->getLocale() === 'ar';

        $topProducts = OrderItem::select('product_name', DB::raw('SUM(quantity) as total_sold'), DB::raw('SUM(quantity * price) as total_revenue'))
            ->groupBy('product_name')
            ->orderByDesc('total_sold')
            ->limit(8)
            ->get();

        $labels = $topProducts->pluck('product_name')->map(fn ($name) => strlen($name) > 18 ? substr($name, 0, 18) . '...' : $name)->toArray();
        $data = $topProducts->pluck('total_sold')->toArray();

        $colors = [
            'rgba(59, 130, 246, 0.9)',
            'rgba(34, 197, 94, 0.9)',
            'rgba(245, 158, 11, 0.9)',
            'rgba(139, 92, 246, 0.9)',
            'rgba(236, 72, 153, 0.9)',
            'rgba(20, 184, 166, 0.9)',
            'rgba(249, 115, 22, 0.9)',
            'rgba(99, 102, 241, 0.9)',
        ];

        return [
            'datasets' => [
                [
                    'label' => $isEnglish ? 'الوحدات المباعة' : 'Units Sold',
                    'data' => $data,
                    'backgroundColor' => $colors,
                    'borderRadius' => 8,
                    'borderWidth' => 0,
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
                        'label' => 'function(context) { return context.raw + " units"; }',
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
                            'size' => 10,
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
                    ],
                    'beginAtZero' => true,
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