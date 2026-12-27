<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public const string SESSION_KEY = 'shop.wishlist_ids';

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
                ->values();

        return view('storefront.favorites', [
            'products' => $products,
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
            $message = 'Removed from favorites.';
        } else {
            $ids[] = $product->id;
            $added = true;
            $message = 'Added to favorites!';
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

    /**
     * @return array<int, int>
     */
    public static function ids(): array
    {
        return array_values(array_unique(array_map('intval', (array) session()->get(self::SESSION_KEY, []))));
    }
}
