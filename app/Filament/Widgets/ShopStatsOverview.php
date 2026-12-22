<?php

namespace App\Filament\Widgets;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ShopStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $totalRevenue = (float) Order::query()
            ->where('status', '!=', OrderStatus::Cancelled)
            ->sum('total');

        $totalOrders = Order::query()->count();
        $pendingOrders = Order::query()->where('status', OrderStatus::Pending)->count();
        $activeProducts = Product::query()->where('is_active', true)->count();
        $lowStockProducts = Product::query()->where('stock', '<=', 5)->count();
        $customers = User::query()->where('is_admin', false)->count();

        return [
            Stat::make('Total Revenue', '৳'.number_format($totalRevenue, 0))
                ->description('Excluding cancelled orders')
                ->descriptionIcon(Heroicon::OutlinedBanknotes)
                ->color('success'),
            Stat::make('Orders', (string) $totalOrders)
                ->description($pendingOrders.' pending confirmation')
                ->descriptionIcon(Heroicon::OutlinedShoppingBag)
                ->color($pendingOrders > 0 ? 'warning' : 'primary'),
            Stat::make('Active Products', (string) $activeProducts)
                ->description($lowStockProducts.' low in stock (≤ 5)')
                ->descriptionIcon(Heroicon::OutlinedCpuChip)
                ->color($lowStockProducts > 0 ? 'danger' : 'info'),
            Stat::make('Customers', (string) $customers)
                ->description('Registered shoppers')
                ->descriptionIcon(Heroicon::OutlinedUsers)
                ->color('gray'),
        ];
    }
}
