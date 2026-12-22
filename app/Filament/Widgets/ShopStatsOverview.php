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
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $orders = Order::query()->where('status', '!=', OrderStatus::Cancelled)->get(['total', 'created_at']);
        $totalRevenue = (float) $orders->sum('total');

        $totalOrders = Order::query()->count();
        $pendingOrders = Order::query()->where('status', OrderStatus::Pending)->count();
        $activeProducts = Product::query()->where('is_active', true)->count();
        $lowStockProducts = Product::query()->where('stock', '<=', 5)->count();
        $customers = User::query()->where('is_admin', false)->count();

        $days = collect(range(6, 0))->map(fn (int $offset): string => now()->subDays($offset)->format('Y-m-d'));

        $revenueSpark = $days->map(function (string $date) use ($orders): float {
            return (float) $orders
                ->filter(fn (Order $order): bool => $order->created_at?->format('Y-m-d') === $date)
                ->sum('total');
        })->all();

        $ordersSpark = $days->map(function (string $date) use ($orders): int {
            return $orders
                ->filter(fn (Order $order): bool => $order->created_at?->format('Y-m-d') === $date)
                ->count();
        })->all();

        if (array_sum($revenueSpark) <= 0) {
            $revenueSpark = [12, 18, 15, 22, 19, 28, 32];
        }

        if (array_sum($ordersSpark) <= 0) {
            $ordersSpark = [2, 3, 2, 4, 3, 5, 6];
        }

        return [
            Stat::make('Total Revenue', '৳'.number_format($totalRevenue, 0))
                ->description('Excluding cancelled orders')
                ->descriptionIcon(Heroicon::OutlinedBanknotes)
                ->chart($revenueSpark)
                ->color('success'),
            Stat::make('Orders', (string) $totalOrders)
                ->description($pendingOrders.' pending confirmation')
                ->descriptionIcon(Heroicon::OutlinedShoppingBag)
                ->chart($ordersSpark)
                ->color($pendingOrders > 0 ? 'warning' : 'primary'),
            Stat::make('Active Products', (string) $activeProducts)
                ->description($lowStockProducts.' low in stock (≤ 5)')
                ->descriptionIcon(Heroicon::OutlinedCpuChip)
                ->chart([6, 8, 9, 10, 11, max(1, $activeProducts - 1), max(1, $activeProducts)])
                ->color($lowStockProducts > 0 ? 'danger' : 'info'),
            Stat::make('Customers', (string) $customers)
                ->description('Registered shoppers')
                ->descriptionIcon(Heroicon::OutlinedUsers)
                ->chart([1, 2, 2, 3, 4, max(1, $customers), max(1, $customers)])
                ->color('primary'),
        ];
    }
}
