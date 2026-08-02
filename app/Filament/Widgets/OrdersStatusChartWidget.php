<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;

class OrdersStatusChartWidget extends ChartWidget
{
    protected static ?int $sort = 50;
    protected ?string $maxHeight = '340px';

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
        return app()->getLocale() === 'ar' ? 'حالة الطلبات' : 'Orders Status Overview';
    }

    public function getSubheading(): ?string
    {
        return app()->getLocale() === 'ar' ? 'توزيع الطلبات حسب الحالة' : 'Order Distribution by Status';
    }

    protected function getData(): array
    {
        $isEnglish = app()->getLocale() === 'ar';

        $pending = Order::where('status', 'pending')->count();
        $processing = Order::where('status', 'processing')->count();
        $shipped = Order::where('status', 'shipped')->count();
        $delivered = Order::where('status', 'delivered')->count();
        $cancelled = Order::where('status', 'cancelled')->count();

        $total = $pending + $processing + $shipped + $delivered + $cancelled;

        $labels = $isEnglish
            ? ['Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled']
            : ['قيد الانتظار', 'قيد المعالجة', 'شحن', 'تم التوصيل', 'ملغى'];

        $counts = [$pending, $processing, $shipped, $delivered, $cancelled];
        $percentages = array_map(fn ($count) => $total > 0 ? round(($count / $total) * 100) : 0, $counts);

        return [
            'datasets' => [
                [
                    'data' => $counts,
                    'backgroundColor' => [
                        'rgba(245, 158, 11, 0.9)',
                        'rgba(59, 130, 246, 0.9)',
                        'rgba(139, 92, 246, 0.9)',
                        'rgba(34, 197, 94, 0.9)',
                        'rgba(239, 68, 68, 0.9)',
                    ],
                    'borderWidth' => 0,
                    'borderRadius' => 8,
                    'hoverOffset' => 12,
                    'cutout' => '60%',
                ],
            ],
            'labels' => $labels,
            'percentages' => $percentages,
            'total' => $total,
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'right',
                    'labels' => [
                        'font' => [
                            'family' => 'Cairo',
                            'size' => 12,
                        ],
                        'color' => '#9ca3af',
                        'padding' => 20,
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
                        'label' => 'function(context) {
                            var total = ' . ($this->getData()['total'] ?? 0) . ';
                            var percentage = total > 0 ? Math.round((context.raw / total) * 100) : 0;
                            return context.label + ": " + context.raw + " orders (" + percentage + "%)";
                        }',
                    ],
                ],
            ],
            'responsive' => true,
            'maintainAspectRatio' => false,
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}