<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Order;
use App\Models\Template;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $today = now()->startOfDay();
        $monthStart = now()->startOfMonth();

        $totalRevenue = (float) Order::where('status', Order::STATUS_PAID)->sum('total');
        $monthRevenue = (float) Order::where('status', Order::STATUS_PAID)->where('paid_at', '>=', $monthStart)->sum('total');

        $todayOrders = Order::where('created_at', '>=', $today)->count();
        $totalOrders = Order::count();

        return [
            Stat::make('Total revenue', '$' . number_format($totalRevenue, 2))
                ->description("This month: $" . number_format($monthRevenue, 2))
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),

            Stat::make('Total orders', $totalOrders)
                ->description($todayOrders . ' today')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('primary'),

            Stat::make('Customers', User::role('customer')->count() ?: User::count())
                ->description('Registered users')
                ->descriptionIcon('heroicon-m-users')
                ->color('info'),

            Stat::make('Templates', Template::count())
                ->description(Template::where('is_active', true)->count() . ' active')
                ->descriptionIcon('heroicon-m-rectangle-stack')
                ->color('warning'),
        ];
    }
}
