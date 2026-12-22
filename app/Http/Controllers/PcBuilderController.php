<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PcBuilderController extends Controller
{
    public function __construct(public CartService $cart) {}

    public function index(): View
    {
        $categories = Category::query()
            ->active()
            ->with(['products' => fn ($q) => $q->active()->where('stock', '>', 0)->orderBy('price')])
            ->orderBy('sort_order')
            ->get();

        return view('storefront.pc-builder', [
            'categories' => $categories,
        ]);
    }

    public function addToCart(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'products' => ['required', 'array', 'min:1'],
            'products.*' => ['nullable', 'integer', 'exists:products,id'],
        ]);

        $productIds = array_values(array_unique(array_filter($validated['products'])));
        if ($productIds === []) {
            return back()->with('error', 'Select at least one component to add to cart.');
        }

        $products = Product::query()
            ->active()
            ->whereIn('id', $productIds)
            ->where('stock', '>', 0)
            ->get();

        foreach ($products as $product) {
            $this->cart->add($product, 1);
        }

        return redirect()->route('cart.index')->with('success', $products->count().' custom build item(s) added to your cart.');
    }
}
