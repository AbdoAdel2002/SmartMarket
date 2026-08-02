<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Pages\Page;
use Illuminate\Contracts\Support\Htmlable;

class Dashboard extends Page
{
    protected string $view = 'admin.dashboard';

    protected static ?string $title = 'Dashboard';
    protected static ?string $slug = 'dashboard';
    protected static ?int $navigationSort = -999;

    public static function getNavigationLabel(): string
    {
        return app()->getLocale() === 'ar' ? 'لوحة التحكم' : 'Dashboard';
    }

    public static function getNavigationIcon(): string | BackedEnum | null
    {
        return 'heroicon-o-chart-bar-square';
    }

    public function getTitle(): string | Htmlable
    {
        return app()->getLocale() === 'ar'
            ? 'لوحة التحكم'
            : 'Dashboard';
    }

    public function getMaxContentWidth(): ?string
    {
        return null;
    }
}