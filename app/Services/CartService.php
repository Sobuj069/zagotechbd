<?php

namespace App\Services;

use App\Models\Product;
use App\Models\SiteSetting;
use Illuminate\Support\Collection;

class CartService
{
    private const string SESSION_KEY = 'cart.items';

    /**
     * @return array<int, int>
     */
    public function raw(): array
    {
        /** @var array<int|string, int> $items */
        $items = session()->get(self::SESSION_KEY, []);

        $normalized = [];
        foreach ($items as $productId => $quantity) {
            $qty = (int) $quantity;
            if ($qty > 0) {
                $normalized[(int) $productId] = $qty;
            }
        }

        return $normalized;
    }

    /**
     * @return Collection<int, array{product: Product, quantity: int, line_total: float}>
     */
    public function items(): Collection
    {
        $raw = $this->raw();
        if ($raw === []) {
            return collect();
        }

        $products = Product::query()
            ->with(['category', 'brand'])
            ->whereIn('id', array_keys($raw))
            ->active()
            ->get()
            ->keyBy('id');

        $items = collect();
        foreach ($raw as $productId => $quantity) {
            $product = $products->get($productId);
            if (! $product || $product->stock <= 0) {
                continue;
            }

            $safeQuantity = min($quantity, $product->stock);
            $items->push([
                'product' => $product,
                'quantity' => $safeQuantity,
                'line_total' => (float) $product->price * $safeQuantity,
            ]);
        }

        return $items;
    }

    public function count(): int
    {
        return array_sum($this->raw());
    }

    public function subtotal(): float
    {
        return (float) $this->items()->sum('line_total');
    }

    public function shippingCost(string $city = 'Dhaka'): float
    {
        return $this->shippingCostForSubtotal($this->subtotal(), $city);
    }

    public function shippingCostForSubtotal(float $subtotal, string $city = 'Dhaka'): float
    {
        if ($subtotal <= 0) {
            return 0.0;
        }

        $threshold = (float) SiteSetting::getValue('free_shipping_threshold', 50000);
        $dhakaFee = (float) SiteSetting::getValue('shipping_dhaka', 60);
        $outsideFee = (float) SiteSetting::getValue('shipping_outside', 120);

        $isDhaka = strtolower(trim($city)) === 'dhaka';
        if ($isDhaka && $threshold > 0 && $subtotal >= $threshold) {
            return 0.0;
        }

        return $isDhaka ? $dhakaFee : $outsideFee;
    }

    public function add(Product $product, int $quantity = 1): void
    {
        if (! $product->is_active || $product->stock <= 0) {
            return;
        }

        $items = $this->raw();
        $nextQuantity = ($items[$product->id] ?? 0) + max(1, $quantity);
        $items[$product->id] = min($nextQuantity, $product->stock);

        session()->put(self::SESSION_KEY, $items);
    }

    public function update(Product $product, int $quantity): void
    {
        $items = $this->raw();

        if ($quantity <= 0 || $product->stock <= 0) {
            unset($items[$product->id]);
        } else {
            $items[$product->id] = min($quantity, $product->stock);
        }

        session()->put(self::SESSION_KEY, $items);
    }

    public function remove(Product $product): void
    {
        $items = $this->raw();
        unset($items[$product->id]);

        session()->put(self::SESSION_KEY, $items);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    /**
     * @return array{
     *     count: int,
     *     subtotal: float,
     *     shipping: float,
     *     total: float,
     *     items: array<int, array{
     *         id: int,
     *         name: string,
     *         url: string,
     *         sku: string,
     *         price: float,
     *         quantity: int,
     *         stock: int,
     *         line_total: float,
     *         thumbnail: ?string
     *     }>
     * }
     */
    public function toArray(): array
    {
        $items = $this->items();
        $subtotal = (float) $items->sum('line_total');
        $shipping = $this->shippingCost('Dhaka');

        return [
            'count' => (int) $items->sum('quantity'),
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total' => $subtotal + $shipping,
            'items' => $items->map(fn (array $item): array => [
                'id' => $item['product']->id,
                'name' => $item['product']->name,
                'url' => route('product.show', $item['product']),
                'sku' => $item['product']->sku,
                'price' => (float) $item['product']->price,
                'quantity' => $item['quantity'],
                'stock' => $item['product']->stock,
                'line_total' => (float) $item['line_total'],
                'thumbnail' => $item['product']->thumbnailUrl(),
            ])->values()->all(),
        ];
    }
}
