<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Booking;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Payment;

class RevenueStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $totalProfit = Payment::sum('amount');
        $lastWeekProfit = Payment::whereBetween('created_at', [now()->subWeek(), now()])->sum('amount');
        $profitGrowth = $lastWeekProfit ? round((($totalProfit - $lastWeekProfit) / $lastWeekProfit) * 100, 2) : 0;

        $totalUsers = User::count();
        $lastWeekUsers = User::whereBetween('created_at', [now()->subWeek(), now()])->count();
        $userGrowth = $lastWeekUsers ? round((($totalUsers - $lastWeekUsers) / $lastWeekUsers) * 100, 2) : 0;

        return [
            Stat::make('Total Profit', '₱' . number_format($totalProfit / 1000, 2) . 'K')
                ->description($profitGrowth . '% ' . ($profitGrowth >= 0 ? 'increase' : 'decrease'))
                ->descriptionIcon($profitGrowth >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($profitGrowth >= 0 ? 'success' : 'danger'),

            Stat::make('Total Users', number_format($totalUsers))
                ->description($userGrowth . '% ' . ($userGrowth >= 0 ? 'increase' : 'decrease'))
                ->descriptionIcon($userGrowth >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($userGrowth >= 0 ? 'success' : 'danger'),
        ];
    }
}
