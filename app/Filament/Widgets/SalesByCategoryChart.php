<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use Filament\Widgets\ChartWidget;

class SalesByCategoryChart extends ChartWidget
{
    protected static ?int $sort = 4;

    protected ?string $heading = 'Catalog & Stock by Category';

    protected ?string $description = 'Active products vs total units in stock';

    protected ?string $maxHeight = '280px';

    protected int|string|array $columnSpan = 1;

    /**
     * @return array<string, mixed>
     */
    protected function getData(): array
    {
        $categories = Category::query()
            ->active()
            ->with(['products' => fn ($q) => $q->active()->select('id', 'category_id', 'stock')])
            ->orderBy('sort_order')
            ->get();

        $labels = $categories->pluck('name')->all();
        $productCounts = $categories->map(fn (Category $cat): int => $cat->products->count())->all();
        $stockTotals = $categories->map(fn (Category $cat): int => (int) $cat->products->sum('stock'))->all();

        return [
            'datasets' => [
                [
                    'label' => 'Stock Units',
                    'data' => $stockTotals,
                    'backgroundColor' => '#0f294a',
                    'borderRadius' => 6,
                ],
                [
                    'label' => 'Products',
                    'data' => $productCounts,
                    'backgroundColor' => '#72BF44',
                    'borderRadius' => 6,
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
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'grid' => ['color' => 'rgba(148, 163, 184, 0.22)'],
                ],
                'x' => [
                    'grid' => ['display' => false],
                ],
            ],
            'plugins' => [
                'legend' => ['position' => 'bottom'],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
