<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\AnalyticsService;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(public CartService $cart) {}

    public function index(): View
    {
        $items = $this->cart->items();
        $subtotal = $this->cart->subtotal();
        $shipping = $this->cart->shippingCost('Dhaka');

        return view('storefront.cart', [
            'items' => $items,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total' => $subtotal + $shipping,
        ]);
    }

    public function summary(): JsonResponse
    {
        return response()->json([
            'cart' => $this->cart->toArray(),
        ]);
    }

    public function add(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:50'],
            'buy_now' => ['nullable', 'boolean'],
        ]);

        $product = Product::query()->active()->findOrFail($validated['product_id']);
        if ($product->stock <= 0) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => "{$product->name} is currently out of stock.",
                    'cart' => $this->cart->toArray(),
                ], 422);
            }

            return back()->with('error', "{$product->name} is currently out of stock.");
        }

        $qty = (int) ($validated['quantity'] ?? 1);
        $this->cart->add($product, $qty);
        $cartData = $this->cart->toArray();
        app(AnalyticsService::class)->recordAddToCart($request, $product, $qty, $cartData['items'], $cartData['subtotal']);

        if ($request->boolean('buy_now')) {
            return redirect()->route('checkout.index');
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "{$product->name} added to your cart.",
                'cart' => $cartData,
            ]);
        }

        return back()->with('success', "{$product->name} added to your cart.");
    }

    public function update(Request $request, Product $product): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:50'],
        ]);

        $this->cart->update($product, (int) $validated['quantity']);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Cart updated.',
                'cart' => $this->cart->toArray(),
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Cart updated.');
    }

    public function remove(Request $request, Product $product): RedirectResponse|JsonResponse
    {
        $this->cart->remove($product);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Item removed from cart.',
                'cart' => $this->cart->toArray(),
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Item removed from cart.');
    }

    public function clear(Request $request): RedirectResponse|JsonResponse
    {
        $this->cart->clear();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Cart cleared.',
                'cart' => $this->cart->toArray(),
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Cart cleared.');
    }
}
