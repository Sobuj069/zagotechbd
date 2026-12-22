<?php

namespace App\Filament\Widgets;

use App\Enums\OrderStatus;
use App\Models\Order;
use Filament\Widgets\ChartWidget;

class RevenueTrendChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected ?string $heading = 'Sales Revenue Trend (৳)';

    protected ?string $description = 'Daily revenue from non-cancelled orders';

    protected ?string $maxHeight = '300px';

    protected int|string|array $columnSpan = 'full';

    public ?string $filter = '7';

    /**
     * @return array<string, string>|null
     */
    protected function getFilters(): ?array
    {
        return [
            '7' => 'Last 7 days',
            '14' => 'Last 14 days',
            '30' => 'Last 30 days',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function getData(): array
    {
        $daysCount = in_array((int) $this->filter, [7, 14, 30], true) ? (int) $this->filter : 7;
        $since = now()->subDays($daysCount - 1)->startOfDay();

        $orders = Order::query()
            ->where('status', '!=', OrderStatus::Cancelled)
            ->where('created_at', '>=', $since)
            ->get(['total', 'created_at']);

        $labels = [];
        $revenues = [];
        $counts = [];

        for ($i = $daysCount - 1; $i >= 0; $i--) {
            $day = now()->subDays($i);
            $key = $day->format('Y-m-d');
            $dayOrders = $orders->filter(fn (Order $order): bool => $order->created_at?->format('Y-m-d') === $key);

            $labels[] = $day->format($daysCount > 14 ? 'd M' : 'D, d M');
            $revenues[] = round((float) $dayOrders->sum('total'), 0);
            $counts[] = $dayOrders->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Revenue (৳)',
                    'data' => $revenues,
                    'borderColor' => '#1d4ed8',
                    'backgroundColor' => 'rgba(29, 78, 216, 0.14)',
                    'fill' => true,
                    'tension' => 0.38,
                    'pointRadius' => 4,
                    'pointHoverRadius' => 6,
                    'pointBackgroundColor' => '#72BF44',
                    'pointBorderColor' => '#0b1f3a',
                    'pointBorderWidth' => 2,
                ],
                [
                    'label' => 'Orders Count',
                    'data' => $counts,
                    'borderColor' => '#72BF44',
                    'backgroundColor' => 'rgba(114, 191, 68, 0.12)',
                    'borderDash' => [5, 4],
                    'tension' => 0.38,
                    'yAxisID' => 'y1',
                    'pointRadius' => 3,
                ],
            ],
            'labels' => $labels,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function getOptions(): array
    {
        return [
            'responsive' => true,
            'maintainAspectRatio' => false,
            'animation' => [
                'duration' => 700,
                'easing' => 'easeOutQuart',
            ],
            'interaction' => [
                'mode' => 'index',
                'intersect' => false,
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'grid' => ['color' => 'rgba(148, 163, 184, 0.25)'],
                ],
                'y1' => [
                    'beginAtZero' => true,
                    'position' => 'right',
                    'grid' => ['drawOnChartArea' => false],
                ],
                'x' => [
                    'grid' => ['display' => false],
                ],
            ],
            'plugins' => [
                'legend' => ['position' => 'top'],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
