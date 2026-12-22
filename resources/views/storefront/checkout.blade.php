@extends('layouts.storefront')

@section('title', 'Checkout — Zagotechbd')

@section('content')
    <div class="max-w-[1380px] mx-auto px-3 sm:px-5 py-6">
        <div class="ryans-section-bar">
            <h1 class="ryans-section-tag">Checkout</h1>
            <a href="{{ route('cart.index') }}" class="text-xs font-semibold text-[#72BF44] hover:underline pb-1.5">&larr; Back to Cart</a>
        </div>

        <form action="{{ route('checkout.store') }}" method="POST" id="checkoutForm" class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
            @csrf

            <div class="lg:col-span-7 space-y-4">
                <section class="bg-white rounded border border-neutral-200 p-5">
                    <h2 class="text-base font-extrabold text-neutral-900 pb-3 mb-4 border-b border-neutral-100">
                        1. Customer &amp; Delivery Information
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label for="customer_name" class="block text-xs font-bold text-neutral-700 mb-1">Full Name *</label>
                            <input id="customer_name" type="text" name="customer_name" value="{{ old('customer_name') }}" required class="w-full h-10 px-3 rounded border border-neutral-300 text-sm focus:outline-none focus:border-[#72BF44]">
                            @error('customer_name') <p class="text-xs text-[#DC3545] mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="customer_email" class="block text-xs font-bold text-neutral-700 mb-1">Email *</label>
                            <input id="customer_email" type="email" name="customer_email" value="{{ old('customer_email') }}" required class="w-full h-10 px-3 rounded border border-neutral-300 text-sm focus:outline-none focus:border-[#72BF44]">
                            @error('customer_email') <p class="text-xs text-[#DC3545] mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="customer_phone" class="block text-xs font-bold text-neutral-700 mb-1">Phone Number *</label>
                            <input id="customer_phone" type="tel" name="customer_phone" value="{{ old('customer_phone') }}" placeholder="01XXXXXXXXX" required class="w-full h-10 px-3 rounded border border-neutral-300 text-sm focus:outline-none focus:border-[#72BF44]">
                            @error('customer_phone') <p class="text-xs text-[#DC3545] mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label for="shipping_address" class="block text-xs font-bold text-neutral-700 mb-1">Delivery Address *</label>
                            <textarea id="shipping_address" name="shipping_address" rows="2" required class="w-full p-3 rounded border border-neutral-300 text-sm focus:outline-none focus:border-[#72BF44]">{{ old('shipping_address') }}</textarea>
                            @error('shipping_address') <p class="text-xs text-[#DC3545] mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="city" class="block text-xs font-bold text-neutral-700 mb-1">District / City *</label>
                            <select id="city" name="city" required class="w-full h-10 px-3 rounded border border-neutral-300 text-sm bg-white focus:outline-none focus:border-[#72BF44]">
                                @foreach(['Dhaka', 'Chattogram', 'Sylhet', 'Rajshahi', 'Khulna', 'Barishal', 'Rangpur', 'Mymensingh'] as $cityOption)
                                    <option value="{{ $cityOption }}" @selected(old('city', 'Dhaka') === $cityOption)>{{ $cityOption }}</option>
                                @endforeach
                            </select>
                            @error('city') <p class="text-xs text-[#DC3545] mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="postal_code" class="block text-xs font-bold text-neutral-700 mb-1">Postal Code</label>
                            <input id="postal_code" type="text" name="postal_code" value="{{ old('postal_code') }}" class="w-full h-10 px-3 rounded border border-neutral-300 text-sm focus:outline-none focus:border-[#72BF44]">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="notes" class="block text-xs font-bold text-neutral-700 mb-1">Order Notes (optional)</label>
                            <textarea id="notes" name="notes" rows="2" class="w-full p-3 rounded border border-neutral-300 text-sm focus:outline-none focus:border-[#72BF44]">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </section>

                <section class="bg-white rounded border border-neutral-200 p-5">
                    <h2 class="text-base font-extrabold text-neutral-900 pb-3 mb-4 border-b border-neutral-100">
                        2. Payment Method
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($paymentMethods as $method)
                            <label class="flex items-center gap-3 p-3.5 rounded border border-neutral-300 hover:border-[#72BF44] cursor-pointer transition">
                                <input type="radio" name="payment_method" value="{{ $method->value }}" @checked(old('payment_method', 'cod') === $method->value) class="accent-[#72BF44]">
                                <span class="text-sm font-bold text-neutral-900">{{ $method->getLabel() }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('payment_method') <p class="text-xs text-[#DC3545] mt-2">{{ $message }}</p> @enderror
                </section>
            </div>

            <aside class="lg:col-span-5">
                <div class="bg-white rounded border border-neutral-200 p-5 sticky top-40">
                    <h2 class="text-base font-extrabold text-neutral-900 pb-3 mb-3 border-b border-neutral-100">Order Summary</h2>
                    <ul class="divide-y divide-neutral-100 mb-4">
                        @foreach($items as $item)
                            <li class="py-2.5 flex justify-between gap-4 text-sm">
                                <div>
                                    <p class="font-semibold text-neutral-900">{{ $item['product']->name }}</p>
                                    <p class="text-xs text-neutral-500">Qty: {{ $item['quantity'] }}</p>
                                </div>
                                <p class="font-bold text-neutral-900 whitespace-nowrap">Tk {{ number_format((float) $item['line_total'], 0) }}</p>
                            </li>
                        @endforeach
                    </ul>

                    <dl class="space-y-2 text-sm border-t border-neutral-200 pt-3.5">
                        <div class="flex justify-between">
                            <dt class="text-neutral-600">Subtotal</dt>
                            <dd class="font-bold text-neutral-900">Tk {{ number_format($subtotal, 0) }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-neutral-600">Shipping (est. Dhaka)</dt>
                            <dd class="font-bold {{ $shipping === 0.0 ? 'text-[#5EA632]' : 'text-neutral-900' }}">
                                {{ $shipping === 0.0 ? 'Free' : 'Tk '.number_format($shipping, 0) }}
                            </dd>
                        </div>
                        @if(! empty($appliedCoupon) && ($discount ?? 0) > 0)
                            <div class="flex justify-between text-[#5EA632]">
                                <dt class="font-semibold">Coupon ({{ $appliedCoupon }})</dt>
                                <dd class="font-bold">-Tk {{ number_format((float) $discount, 0) }}</dd>
                            </div>
                        @endif
                        <div class="flex justify-between text-base border-t border-neutral-200 pt-3">
                            <dt class="font-extrabold text-neutral-950">Estimated Total</dt>
                            <dd class="font-extrabold text-neutral-950">Tk {{ number_format($total, 0) }}</dd>
                        </div>
                    </dl>

                    <button type="submit" class="mt-5 w-full h-11 rounded bg-[#72BF44] hover:bg-[#5EA632] text-white font-bold text-sm transition cursor-pointer">
                        Confirm &amp; Place Order
                    </button>
                </div>
            </aside>
        </form>

        {{-- Coupon Code Form (separate from main checkout form) --}}
        <div class="mt-5 max-w-md lg:ml-auto bg-white rounded border border-neutral-200 p-4">
            <h3 class="text-xs font-extrabold uppercase tracking-wider text-neutral-700 mb-2">Have a Coupon Code?</h3>
            @if(! empty($appliedCoupon))
                <div class="flex items-center justify-between gap-2 text-xs">
                    <span class="font-bold text-[#5EA632]">Applied: {{ $appliedCoupon }} (-Tk {{ number_format((float) ($discount ?? 0), 0) }})</span>
                    <form action="{{ route('checkout.coupon.remove') }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-[#DC3545] font-bold hover:underline cursor-pointer">Remove</button>
                    </form>
                </div>
            @else
                <form action="{{ route('checkout.coupon.apply') }}" method="POST" class="flex gap-2">
                    @csrf
                    <input type="text" name="coupon_code" placeholder="Enter code (e.g. ZAGO500)" required class="flex-1 h-9 px-3 rounded border border-neutral-300 text-xs uppercase focus:outline-none focus:border-[#72BF44]">
                    <button type="submit" class="h-9 px-4 rounded bg-black hover:bg-[#72BF44] text-white text-xs font-bold transition cursor-pointer">Apply</button>
                </form>
            @endif
        </div>
    </div>
@endsection
