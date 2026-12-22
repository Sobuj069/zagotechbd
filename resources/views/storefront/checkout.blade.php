@extends('layouts.storefront')

@section('title', 'Checkout — New Tech')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <h1 class="text-3xl font-bold tracking-tight text-slate-900 mb-8">Checkout</h1>

        <form action="{{ route('checkout.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            @csrf

            <div class="lg:col-span-7 space-y-6">
                <section class="bg-white rounded-2xl border border-slate-200 p-6">
                    <h2 class="text-lg font-bold text-slate-900 mb-5">Customer &amp; Shipping Details</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label for="customer_name" class="block text-sm font-medium text-slate-700 mb-1">Full Name *</label>
                            <input id="customer_name" type="text" name="customer_name" value="{{ old('customer_name') }}" required class="w-full h-11 px-3.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            @error('customer_name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="customer_email" class="block text-sm font-medium text-slate-700 mb-1">Email *</label>
                            <input id="customer_email" type="email" name="customer_email" value="{{ old('customer_email') }}" required class="w-full h-11 px-3.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            @error('customer_email') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="customer_phone" class="block text-sm font-medium text-slate-700 mb-1">Phone Number *</label>
                            <input id="customer_phone" type="tel" name="customer_phone" value="{{ old('customer_phone') }}" placeholder="01XXXXXXXXX" required class="w-full h-11 px-3.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            @error('customer_phone') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label for="shipping_address" class="block text-sm font-medium text-slate-700 mb-1">Delivery Address *</label>
                            <textarea id="shipping_address" name="shipping_address" rows="2" required class="w-full p-3.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('shipping_address') }}</textarea>
                            @error('shipping_address') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="city" class="block text-sm font-medium text-slate-700 mb-1">City *</label>
                            <select id="city" name="city" required class="w-full h-11 px-3.5 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                @foreach(['Dhaka', 'Chattogram', 'Sylhet', 'Rajshahi', 'Khulna', 'Barishal', 'Rangpur', 'Mymensingh'] as $cityOption)
                                    <option value="{{ $cityOption }}" @selected(old('city', 'Dhaka') === $cityOption)>{{ $cityOption }}</option>
                                @endforeach
                            </select>
                            @error('city') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="postal_code" class="block text-sm font-medium text-slate-700 mb-1">Postal Code</label>
                            <input id="postal_code" type="text" name="postal_code" value="{{ old('postal_code') }}" class="w-full h-11 px-3.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="notes" class="block text-sm font-medium text-slate-700 mb-1">Order Notes (optional)</label>
                            <textarea id="notes" name="notes" rows="2" class="w-full p-3.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </section>

                <section class="bg-white rounded-2xl border border-slate-200 p-6">
                    <h2 class="text-lg font-bold text-slate-900 mb-4">Payment Method</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($paymentMethods as $method)
                            <label class="flex items-center gap-3 p-4 rounded-xl border border-slate-200 hover:border-indigo-400 cursor-pointer transition">
                                <input type="radio" name="payment_method" value="{{ $method->value }}" @checked(old('payment_method', 'cod') === $method->value) class="accent-indigo-600">
                                <span class="text-sm font-semibold text-slate-900">{{ $method->getLabel() }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('payment_method') <p class="text-xs text-rose-600 mt-2">{{ $message }}</p> @enderror
                </section>
            </div>

            <aside class="lg:col-span-5">
                <div class="bg-white rounded-2xl border border-slate-200 p-6 sticky top-28">
                    <h2 class="text-lg font-bold text-slate-900 mb-4">Order Summary</h2>
                    <ul class="divide-y divide-slate-100 mb-4">
                        @foreach($items as $item)
                            <li class="py-3 flex justify-between gap-4 text-sm">
                                <div>
                                    <p class="font-medium text-slate-900">{{ $item['product']->name }}</p>
                                    <p class="text-xs text-slate-500">Qty: {{ $item['quantity'] }}</p>
                                </div>
                                <p class="font-semibold text-slate-900 whitespace-nowrap">৳{{ number_format((float) $item['line_total'], 0) }}</p>
                            </li>
                        @endforeach
                    </ul>

                    <dl class="space-y-2.5 text-sm border-t border-slate-100 pt-4">
                        <div class="flex justify-between">
                            <dt class="text-slate-600">Subtotal</dt>
                            <dd class="font-semibold text-slate-900">৳{{ number_format($subtotal, 0) }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-slate-600">Shipping (est. Dhaka)</dt>
                            <dd class="font-semibold {{ $shipping === 0.0 ? 'text-emerald-600' : 'text-slate-900' }}">
                                {{ $shipping === 0.0 ? 'Free' : '৳'.number_format($shipping, 0) }}
                            </dd>
                        </div>
                        <div class="flex justify-between text-base border-t border-slate-100 pt-3">
                            <dt class="font-bold text-slate-900">Estimated Total</dt>
                            <dd class="font-bold text-slate-900">৳{{ number_format($total, 0) }}</dd>
                        </div>
                    </dl>

                    <button type="submit" class="mt-6 w-full h-12 rounded-xl bg-indigo-600 text-white font-semibold text-sm hover:bg-indigo-700 transition cursor-pointer shadow-md shadow-indigo-600/20">
                        Place Order
                    </button>
                </div>
            </aside>
        </form>
    </div>
@endsection
