<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Services\AnalyticsService;
use App\Services\BlocklistService;
use App\Services\CartService;
use App\Services\CouponService;
use App\Services\CourierManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    private const string COUPON_SESSION_KEY = 'checkout.coupon_code';

    public function __construct(
        public CartService $cart,
        public CouponService $coupons,
        public BlocklistService $blocklist,
        public AnalyticsService $analytics,
        public CourierManager $couriers,
    ) {}

    public function index(Request $request): View|RedirectResponse
    {
        $items = $this->cart->items();
        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty. Add products before checking out.');
        }

        $subtotal = $this->cart->subtotal();
        $defaultCity = old('city', $request->user()?->city ?: 'Dhaka');
        $shipping = $this->cart->shippingCost((string) $defaultCity);
        $discount = 0.0;
        $appliedCoupon = null;

        if ($savedCode = (string) session()->get(self::COUPON_SESSION_KEY, '')) {
            $eval = $this->coupons->evaluate($savedCode, $subtotal, $shipping);
            if ($eval['valid']) {
                $discount = $eval['discount'];
                $appliedCoupon = $eval['code'];
            } else {
                session()->forget(self::COUPON_SESSION_KEY);
            }
        }

        $this->analytics->recordCheckoutStart($request, $this->cart->toArray()['items'], $subtotal);

        return view('storefront.checkout', [
            'items' => $items,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'shippingDhaka' => (float) SiteSetting::getValue('shipping_dhaka', 60),
            'shippingOutside' => (float) SiteSetting::getValue('shipping_outside', 120),
            'freeShippingThreshold' => (float) SiteSetting::getValue('free_shipping_threshold', 50000),
            'discount' => $discount,
            'appliedCoupon' => $appliedCoupon,
            'total' => max(0.0, $subtotal + $shipping - $discount),
            'paymentMethods' => PaymentMethod::cases(),
            'user' => $request->user(),
        ]);
    }

    public function captureLead(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_name' => ['nullable', 'string', 'max:120'],
            'customer_phone' => ['nullable', 'string', 'max:30'],
            'customer_email' => ['nullable', 'string', 'max:150'],
            'shipping_address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:80'],
        ]);

        $cartArray = $this->cart->toArray();
        $session = $this->analytics->captureCheckoutLead(
            $request,
            $validated,
            $cartArray['items'] ?? [],
            (float) ($cartArray['subtotal'] ?? 0),
        );

        return response()->json([
            'saved' => $session !== null,
        ]);
    }

    public function applyCoupon(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'coupon_code' => ['required', 'string', 'max:50'],
        ]);

        $subtotal = $this->cart->subtotal();
        $shipping = $this->cart->shippingCost('Dhaka');
        $result = $this->coupons->evaluate($validated['coupon_code'], $subtotal, $shipping);

        if (! $result['valid']) {
            session()->forget(self::COUPON_SESSION_KEY);

            return back()->with('error', $result['message']);
        }

        session()->put(self::COUPON_SESSION_KEY, $result['code']);

        return back()->with('success', $result['message']);
    }

    public function removeCoupon(): RedirectResponse
    {
        session()->forget(self::COUPON_SESSION_KEY);

        return back()->with('success', 'Coupon removed.');
    }

    public function store(Request $request): RedirectResponse
    {
        $cartItems = $this->cart->raw();
        if ($cartItems === []) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'shipping_address' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'payment_method' => ['required', Rule::enum(PaymentMethod::class)],
        ]);

        $blocked = $this->blocklist->checkAndRecordHit($validated['customer_phone'], $request->ip());
        if ($blocked) {
            return back()->withInput()->with('error', 'Unable to process this order. Please contact our customer support hotline.');
        }

        $couponCode = (string) session()->get(self::COUPON_SESSION_KEY, '');

        $order = DB::transaction(function () use ($validated, $cartItems, $request, $couponCode): ?Order {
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

            $shippingCost = $this->cart->shippingCostForSubtotal($subtotal, $validated['city']);
            $discount = 0.0;
            $appliedCode = null;

            if ($couponCode !== '') {
                $eval = $this->coupons->evaluate($couponCode, $subtotal, $shippingCost);
                if ($eval['valid'] && $eval['coupon'] instanceof Coupon) {
                    $discount = $eval['discount'];
                    $appliedCode = $eval['code'];
                    $eval['coupon']->increment('used_count');
                }
            }

            $order = Order::query()->create([
                'user_id' => $request->user()?->id,
                'customer_name' => $validated['customer_name'],
                'customer_email' => filled($validated['customer_email'] ?? null) ? trim((string) $validated['customer_email']) : null,
                'customer_ip' => $request->ip(),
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
                'discount' => $discount,
                'coupon_code' => $appliedCode,
                'total' => max(0.0, $subtotal + $shippingCost - $discount),
            ]);

            $order->items()->createMany($lineItems);

            return $order;
        });

        if (! $order) {
            return redirect()->route('cart.index')->with('error', 'Some items in your cart are out of stock. Please review quantities.');
        }

        $this->analytics->recordPurchase(
            $request,
            $order->order_number,
            (float) $order->total,
            $order->customer_name,
            $order->customer_phone,
            $order->customer_email,
        );

        $this->cart->clear();
        session()->forget(self::COUPON_SESSION_KEY);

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
        $phone = trim((string) $request->string('phone'));
        $order = null;
        $courierTrackingUrl = null;
        $syncMessage = null;

        if ($query !== '') {
            $cleanQuery = trim((string) preg_replace('/^[#\s"\']+|[\s.,;:!?"\']+$/u', '', $query));
            $normalizedQuery = Str::upper($cleanQuery);
            $builder = Order::query()
                ->with('items')
                ->where(function ($q) use ($cleanQuery, $normalizedQuery): void {
                    $q->where('order_number', $cleanQuery)
                        ->orWhere('order_number', $normalizedQuery)
                        ->orWhere('courier_tracking_code', $cleanQuery)
                        ->orWhere('courier_tracking_code', $normalizedQuery)
                        ->orWhere('courier_consignment_id', $cleanQuery);
                });

            if ($phone !== '') {
                $cleanPhone = preg_replace('/\D+/', '', $phone) ?? '';
                if ($cleanPhone !== '') {
                    $builder->where('customer_phone', 'like', '%'.substr($cleanPhone, -8).'%');
                }
            }

            $order = $builder->first();

            if ($order) {
                $cacheKey = 'courier_auto_sync_'.$order->id;
                $shouldAutoSync = $order->courier_consignment_id && ($request->boolean('refresh') || ! Cache::has($cacheKey));

                if ($shouldAutoSync) {
                    $sync = $this->couriers->syncStatus($order);
                    if ($sync['success'] ?? false) {
                        $order->refresh();
                        Cache::put($cacheKey, true, now()->addMinutes(2));
                    }
                    if ($request->boolean('refresh')) {
                        $syncMessage = $sync['message'] ?? null;
                    }
                }

                $courierTrackingUrl = $this->couriers->trackingUrl($order);
            }
        }

        return view('storefront.track-order', [
            'query' => $query,
            'phone' => $phone,
            'order' => $order,
            'courierTrackingUrl' => $courierTrackingUrl,
            'courierLabel' => $order ? $this->couriers->providerLabel($order->courier_provider) : null,
            'syncMessage' => $syncMessage,
        ]);
    }
}
