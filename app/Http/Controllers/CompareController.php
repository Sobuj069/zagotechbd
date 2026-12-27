<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompareController extends Controller
{
    public const string SESSION_KEY = 'shop.compare_ids';

    public const int MAX_ITEMS = 4;

    public function index(): View
    {
        $ids = static::ids();
        $products = $ids === []
            ? collect()
            : Product::query()
                ->with(['category', 'brand'])
                ->active()
                ->whereIn('id', $ids)
                ->get()
                ->sortBy(function (Product $p) use ($ids): int {
                    $position = array_search($p->id, $ids, true);

                    return $position !== false ? $position : 999;
                })
                ->values();

        $specKeys = $products
            ->flatMap(fn (Product $p): array => is_array($p->specs) ? array_keys($p->specs) : [])
            ->unique()
            ->values();

        return view('storefront.compare', [
            'products' => $products,
            'specKeys' => $specKeys,
        ]);
    }

    public function toggle(Request $request): JsonResponse|RedirectResponse
    {
        $productId = (int) $request->input('product_id', 0);
        $product = Product::query()->active()->findOrFail($productId);

        $ids = static::ids();
        if (in_array($product->id, $ids, true)) {
            $ids = array_values(array_diff($ids, [$product->id]));
            $added = false;
            $message = 'Removed from compare list.';
        } else {
            if (count($ids) >= self::MAX_ITEMS) {
                array_shift($ids);
            }
            $ids[] = $product->id;
            $added = true;
            $message = 'Added to compare list!';
        }

        session()->put(self::SESSION_KEY, $ids);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'added' => $added,
                'ids' => $ids,
                'count' => count($ids),
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }

    public function clear(Request $request): JsonResponse|RedirectResponse
    {
        session()->forget(self::SESSION_KEY);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['ids' => [], 'count' => 0]);
        }

        return back()->with('success', 'Compare list cleared.');
    }

    /**
     * @return array<int, int>
     */
    public static function ids(): array
    {
        return array_values(array_unique(array_map('intval', (array) session()->get(self::SESSION_KEY, []))));
    }
}
