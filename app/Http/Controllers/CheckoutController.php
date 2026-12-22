<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(public CartService $cart) {}

    public function index(): View|RedirectResponse
    {
        $items = $this->cart->items();
        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty. Add products before checking out.');
        }

        $subtotal = $this->cart->subtotal();
        $shipping = $this->cart->shippingCost('Dhaka');

        return view('storefront.checkout', [
            'items' => $items,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total' => $subtotal + $shipping,
            'paymentMethods' => PaymentMethod::cases(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $cartItems = $this->cart->raw();
        if ($cartItems === []) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'shipping_address' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'payment_method' => ['required', Rule::enum(PaymentMethod::class)],
        ]);

        $order = DB::transaction(function () use ($validated, $cartItems, $request): ?Order {
            $products = Product::query()
                ->whereIn('id', array_keys($cartItems))
                ->active()
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $lineItems = [];
            $subtotal = 0.0;

            foreach ($cartItems as $productId => $quantity) {
                $product = $products->get($productId);
                if (! $product || $product->stock < $quantity) {
                    return null;
                }

                $lineTotal = (float) $product->price * $quantity;
                $subtotal += $lineTotal;

                $lineItems[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_sku' => $product->sku,
                    'unit_price' => $product->price,
                    'quantity' => $quantity,
                    'line_total' => $lineTotal,
                ];

                $product->decrement('stock', $quantity);
            }

            if ($lineItems === []) {
                return null;
            }

            $isDhaka = strtolower(trim($validated['city'])) === 'dhaka';
            $shippingCost = ($isDhaka && $subtotal >= 50000) ? 0.0 : ($isDhaka ? 60.0 : 120.0);

            $order = Order::query()->create([
                'user_id' => $request->user()?->id,
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'customer_phone' => $validated['customer_phone'],
                'shipping_address' => $validated['shipping_address'],
                'city' => $validated['city'],
                'postal_code' => $validated['postal_code'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'payment_method' => $validated['payment_method'],
                'payment_status' => PaymentStatus::Unpaid,
                'status' => OrderStatus::Pending,
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'discount' => 0,
                'total' => $subtotal + $shippingCost,
            ]);

            $order->items()->createMany($lineItems);

            return $order;
        });

        if (! $order) {
            return redirect()->route('cart.index')->with('error', 'Some items in your cart are out of stock. Please review quantities.');
        }

        $this->cart->clear();

        return redirect()->route('order.confirmation', $order)->with('success', 'Order placed successfully!');
    }

    public function confirmation(Order $order): View
    {
        $order->load('items');

        return view('storefront.order-confirmation', [
            'order' => $order,
        ]);
    }

    public function track(Request $request): View
    {
        $query = trim((string) $request->string('order_number'));
        $order = null;

        if ($query !== '') {
            $order = Order::query()
                ->with('items')
                ->where('order_number', $query)
                ->first();
        }

        return view('storefront.track-order', [
            'query' => $query,
            'order' => $order,
        ]);
    }
}
