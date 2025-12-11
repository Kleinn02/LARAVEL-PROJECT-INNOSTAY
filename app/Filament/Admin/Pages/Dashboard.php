<?php

namespace App\Filament\Admin\Pages;

use App\Filament\Admin\Widgets\RevenueStats;
use App\Filament\Admin\Widgets\BookingChart;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    public function getHeaderWidgets(): array
    {
        return [
            RevenueStats::class, // ✅ add this
        ];
    }

    public function getWidgets(): array
    {
        return [
            BookingChart::class,
        ];
    }
}
