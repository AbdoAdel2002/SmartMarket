<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 10;
    protected ?string $heading = null;
    protected ?string $maxHeight = null;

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

    protected function getStats(): array
    {
        $isEnglish = app()->getLocale() === 'ar';

        $currentRevenue = Order::where('payment_status', 'paid')->whereMonth('created_at', now()->month)->sum('total_amount');
        $previousRevenue = Order::where('payment_status', 'paid')->whereMonth('created_at', now()->subMonth()->month)->sum('total_amount');
        $revenueChange = $previousRevenue > 0 ? round((($currentRevenue - $previousRevenue) / $previousRevenue) * 100, 1) : 0;

        $currentOrders = Order::whereDate('created_at', today())->count();
        $previousOrders = Order::whereDate('created_at', today()->subDay())->count();
        $ordersChange = $previousOrders > 0 ? round((($currentOrders - $previousOrders) / $previousOrders) * 100, 1) : 0;

        $currentProfit = $currentRevenue * 0.25;
        $previousProfit = $previousRevenue * 0.25;
        $profitChange = $previousRevenue > 0 ? round((($currentProfit - $previousProfit) / $previousProfit) * 100, 1) : 0;

        $pendingOrders = Order::where('status', 'pending')->count();
        $completedOrders = Order::where('status', 'delivered')->count();

        $avgOrderValue = Order::where('payment_status', 'paid')->avg('total_amount') ?? 0;
        $previousAvg = Order::where('payment_status', 'paid')
            ->whereMonth('created_at', now()->subMonth()->month)
            ->avg('total_amount') ?? 0;
        $avgChange = $previousAvg > 0 ? round((($avgOrderValue - $previousAvg) / $previousAvg) * 100, 1) : 0;

        return [
            Stat::make($isEnglish ? 'إجمالي الإيرادات' : 'Total Revenue', number_format($currentRevenue, 0) . ' $')
                ->description(($revenueChange >= 0 ? '+' : '') . $revenueChange . '% ' . ($isEnglish ? 'vs last month' : 'مقارنة بالشهر السابق'))
                ->descriptionIcon($revenueChange >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($revenueChange >= 0 ? 'success' : 'danger')
                ->chart($this->getRevenueChart())
                ->chartColor($revenueChange >= 0 ? 'success' : 'danger'),

            Stat::make($isEnglish ? 'صافي الربح' : 'Net Profit', number_format($currentProfit, 0) . ' $')
                ->description(($profitChange >= 0 ? '+' : '') . $profitChange . '% ' . ($isEnglish ? 'vs last month' : 'مقارنة بالشهر السابق'))
                ->descriptionIcon($profitChange >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($profitChange >= 0 ? 'success' : 'danger')
                ->chart($this->getProfitChart())
                ->chartColor($profitChange >= 0 ? 'success' : 'danger'),

            Stat::make($isEnglish ? 'طلبات اليوم' : 'Today Orders', $currentOrders)
                ->description(($ordersChange >= 0 ? '+' : '') . $ordersChange . '% ' . ($isEnglish ? 'vs yesterday' : 'مقارنة بالأمس'))
                ->descriptionIcon($ordersChange >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($ordersChange >= 0 ? 'info' : 'warning')
                ->chart($this->getOrdersChart())
                ->chartColor('info'),

            Stat::make($isEnglish ? 'طلبات معلقة' : 'Pending Orders', $pendingOrders)
                ->description($isEnglish ? 'تحتاج معالجة' : 'Needs processing')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning')
                ->chart($this->getPendingChart())
                ->chartColor('warning'),

            Stat::make($isEnglish ? 'طلبات مكتملة' : 'Completed', $completedOrders)
                ->description($isEnglish ? 'هذا الشهر' : 'This month')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success')
                ->chart($this->getCompletedChart())
                ->chartColor('success'),

            Stat::make($isEnglish ? 'متوسط قيمة الطلب' : 'Avg Order Value', number_format($avgOrderValue, 0) . ' $')
                ->description(($avgChange >= 0 ? '+' : '') . $avgChange . '% ' . ($isEnglish ? 'vs last month' : 'مقارنة بالشهر السابق'))
                ->descriptionIcon($avgChange >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($avgChange >= 0 ? 'success' : 'danger')
                ->chart($this->getAvgChart())
                ->chartColor($avgChange >= 0 ? 'success' : 'danger'),
        ];
    }

    private function getRevenueChart(): array
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $data[] = rand(40, 100) + (now()->dayOfWeek + $i) * 10;
        }
        return $data;
    }

    private function getProfitChart(): array
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $data[] = rand(10, 25) + (now()->dayOfWeek + $i) * 3;
        }
        return $data;
    }

    private function getOrdersChart(): array
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $data[] = rand(2, 10) + $i;
        }
        return $data;
    }

    private function getPendingChart(): array
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $data[] = rand(5, 15);
        }
        return $data;
    }

    private function getCompletedChart(): array
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $data[] = rand(10, 30) + $i * 2;
        }
        return $data;
    }

    private function getAvgChart(): array
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $data[] = rand(50, 80) + $i * 5;
        }
        return $data;
    }

    protected function getGrid(): array | int
    {
        return [
            'default' => 2,
            'sm' => 2,
            'md' => 2,
            'lg' => 3,
            'xl' => 3,
        ];
    }
}