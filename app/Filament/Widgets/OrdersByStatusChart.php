<?php

namespace App\Filament\Widgets;

use App\Enums\OrderStatus;
use App\Models\Order;
use Filament\Widgets\ChartWidget;

class OrdersByStatusChart extends ChartWidget
{
    protected static ?int $sort = 3;

    protected ?string $heading = 'Orders by Status';

    protected ?string $description = 'Live fulfillment pipeline distribution';

    protected ?string $maxHeight = '280px';

    protected int|string|array $columnSpan = 1;

    /**
     * @return array<string, mixed>
     */
    protected function getData(): array
    {
        $counts = Order::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $statuses = OrderStatus::cases();
        $labels = array_map(fn (OrderStatus $s): string => $s->getLabel(), $statuses);
        $data = array_map(fn (OrderStatus $s): int => (int) ($counts[$s->value] ?? 0), $statuses);

        $palette = [
            OrderStatus::Pending->value => '#f59e0b',
            OrderStatus::Processing->value => '#2563eb',
            OrderStatus::Shipped->value => '#06b6d4',
            OrderStatus::Delivered->value => '#72BF44',
            OrderStatus::Cancelled->value => '#dc2626',
        ];

        $colors = array_map(fn (OrderStatus $s): string => $palette[$s->value], $statuses);

        return [
            'datasets' => [
                [
                    'label' => 'Orders',
                    'data' => $data,
                    'backgroundColor' => $colors,
                    'borderColor' => '#ffffff',
                    'borderWidth' => 2,
                    'hoverOffset' => 8,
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
            'cutout' => '64%',
            'animation' => [
                'duration' => 750,
                'easing' => 'easeOutQuart',
            ],
            'plugins' => [
                'legend' => ['position' => 'bottom'],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
