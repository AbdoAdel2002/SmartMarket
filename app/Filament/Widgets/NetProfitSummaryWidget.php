<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class NetProfitSummaryWidget extends BaseWidget
{
    protected static ?int $sort = 70;
    protected ?string $heading = null;
    protected ?string $maxHeight = null;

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
        return app()->getLocale() === 'ar' ? 'ملخص الأرباح' : 'Profit Summary';
    }

    public function getSubheading(): ?string
    {
        return app()->getLocale() === 'ar' ? 'الأداء المالي' : 'Financial Performance';
    }

    protected function getStats(): array
    {
        $isEnglish = app()->getLocale() === 'ar';

        $currentRevenue = Order::where('payment_status', 'paid')->whereMonth('created_at', now()->month)->sum('total_amount');
        $previousRevenue = Order::where('payment_status', 'paid')->whereMonth('created_at', now()->subMonth()->month)->sum('total_amount');
        $revenueChange = $previousRevenue > 0 ? round((($currentRevenue - $previousRevenue) / $previousRevenue) * 100, 1) : 0;

        $netProfit = $currentRevenue * 0.25;
        $previousProfit = $previousRevenue * 0.25;
        $profitChange = $previousRevenue > 0 ? round((($netProfit - $previousProfit) / $previousProfit) * 100, 1) : 0;

        $costs = $currentRevenue * 0.65;
        $previousCosts = $previousRevenue * 0.65;
        $costsChange = $previousRevenue > 0 ? round((($costs - $previousCosts) / $previousCosts) * 100, 1) : 0;

        $grossProfit = $currentRevenue - $costs;
        $previousGross = $previousRevenue - $previousCosts;
        $grossChange = $previousRevenue > 0 ? round((($grossProfit - $previousGross) / $previousGross) * 100, 1) : 0;

        return [
            Stat::make($isEnglish ? 'إجمالي الإيرادات' : 'Total Revenue', number_format($currentRevenue, 0) . ' $')
                ->description(($revenueChange >= 0 ? '+' : '') . $revenueChange . '% ' . ($isEnglish ? 'vs last month' : 'مقارنة'))
                ->descriptionIcon($revenueChange >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($revenueChange >= 0 ? 'primary' : 'danger')
                ->chart([50, 45, 55, 60, 52, 65, 58])
                ->chartColor('primary'),

            Stat::make($isEnglish ? 'صافي الربح' : 'Net Profit', number_format($netProfit, 0) . ' $')
                ->description('25% ' . ($isEnglish ? 'margin' : 'هامش'))
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color('success')
                ->chart([20, 25, 22, 30, 28, 35, 32])
                ->chartColor('success'),

            Stat::make($isEnglish ? 'التكاليف' : 'Costs', number_format($costs, 0) . ' $')
                ->description(($costsChange >= 0 ? '+' : '') . $costsChange . '% ' . ($isEnglish ? 'vs last month' : 'مقارنة'))
                ->descriptionIcon($costsChange <= 0 ? 'heroicon-m-arrow-trending-down' : 'heroicon-m-arrow-trending-up')
                ->color($costsChange <= 0 ? 'success' : 'danger')
                ->chart([30, 35, 32, 28, 40, 38, 35])
                ->chartColor('danger'),

            Stat::make($isEnglish ? 'الربح الإجمالي' : 'Gross Profit', number_format($grossProfit, 0) . ' $')
                ->description(($grossChange >= 0 ? '+' : '') . $grossChange . '% ' . ($isEnglish ? 'vs last month' : 'مقارنة'))
                ->descriptionIcon($grossChange >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($grossChange >= 0 ? 'success' : 'danger')
                ->chart([15, 18, 16, 20, 19, 22, 20])
                ->chartColor('success'),
        ];
    }

    protected function getGrid(): array | int
    {
        return [
            'default' => 2,
            'sm' => 2,
            'md' => 2,
            'lg' => 2,
            'xl' => 2,
        ];
    }
}