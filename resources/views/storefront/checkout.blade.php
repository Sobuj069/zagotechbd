@extends('layouts.storefront')

@section('title', 'Checkout — Zagotechbd')

@section('content')
    @php
        $initialCity = old('city', $user?->city ?: 'Dhaka');
        $districts = [
            'Dhaka', 'Chattogram', 'Sylhet', 'Rajshahi', 'Khulna', 'Barishal', 'Rangpur', 'Mymensingh',
            'Gazipur', 'Narayanganj', 'Cumilla', 'Bogura', 'Cox\'s Bazar', 'Jessore', 'Dinajpur', 'Tangail',
            'Faridpur', 'Noakhali', 'Feni', 'Brahmanbaria', 'Narsingdi', 'Pabna', 'Sirajganj', 'Kushtia',
        ];
    @endphp

    <div
        class="max-w-[1380px] mx-auto px-3 sm:px-5 py-6"
        x-data="{
            subtotal: {{ (float) $subtotal }},
            discount: {{ (float) $discount }},
            shippingDhaka: {{ (float) $shippingDhaka }},
            shippingOutside: {{ (float) $shippingOutside }},
            freeThreshold: {{ (float) $freeShippingThreshold }},
            city: @js($initialCity),
            name: @js(old('customer_name', $user?->name ?? '')),
            email: @js(old('customer_email', $user?->email ?? '')),
            phone: @js(old('customer_phone', $user?->phone ?? '')),
            address: @js(old('shipping_address', $user?->address ?? '')),
            paymentMethod: @js(old('payment_method', 'cod')),
            leadTimer: null,
            leadSaved: false,
            get shippingCost() {
                if (this.subtotal <= 0) return 0;
                const isDhaka = this.city.toLowerCase() === 'dhaka';
                if (isDhaka && this.freeThreshold > 0 && this.subtotal >= this.freeThreshold) return 0;
                return isDhaka ? this.shippingDhaka : this.shippingOutside;
            },
            get grandTotal() {
                return Math.max(0, this.subtotal + this.shippingCost - this.discount);
            },
            formatTk(val) {
                return 'Tk ' + Math.round(val).toLocaleString('en-US');
            },
            scheduleLeadSave() {
                clearTimeout(this.leadTimer);
                const hasContact = this.phone.trim().length >= 6 || this.email.includes('@');
                if (!hasContact) return;
                this.leadTimer = setTimeout(() => this.saveLead(), 600);
            },
            saveLead() {
                const hasContact = this.phone.trim().length >= 6 || this.email.includes('@');
                if (!hasContact) return;
                const token = document.querySelector('meta[name=csrf-token]')?.content || '';
                fetch('{{ route('checkout.lead') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token,
                    },
                    body: JSON.stringify({
                        customer_name: this.name,
                        customer_phone: this.phone,
                        customer_email: this.email,
                        shipping_address: this.address,
                        city: this.city,
                    }),
                    keepalive: true,
                }).then(r => { if (r.ok) this.leadSaved = true; }).catch(() => {});
            }
        }"
    >
        <div class="ryans-section-bar">
            <h1 class="ryans-section-tag">Checkout</h1>
            <a href="{{ route('cart.index') }}" class="text-xs font-semibold text-[#5EA632] hover:underline pb-1.5">&larr; Back to Cart</a>
        </div>

        @if($errors->any())
            <div class="mb-4 rounded border border-[#DC3545] bg-red-50 px-4 py-3 text-xs text-red-800">
                <p class="font-bold mb-1">Please fix the following before placing your order:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @guest
            <div class="mb-4 rounded border border-neutral-200 bg-white px-4 py-2.5 text-xs text-neutral-700 flex flex-wrap items-center justify-between gap-2">
                <span>Returning customer? Sign in to auto-fill your address and track orders easily.</span>
                <a href="{{ route('customer.login', ['redirect' => '/checkout']) }}" class="font-bold text-[#5EA632] hover:underline">Sign In / Register &rarr;</a>
            </div>
        @endguest

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
            {{-- Left Column: Checkout Form --}}
            <form action="{{ route('checkout.store') }}" method="POST" id="checkoutForm" class="lg:col-span-7 space-y-4">
                @csrf

                <section class="bg-white rounded-md border border-neutral-200 shadow-xs p-4 sm:p-5">
                    <div class="flex items-center gap-2.5 pb-3 mb-4 border-b border-neutral-100">
                        <span class="w-6 h-6 rounded-full bg-black text-[#72BF44] text-xs font-extrabold flex items-center justify-center shrink-0">1</span>
                        <h2 class="text-base font-extrabold text-neutral-900">Customer &amp; Delivery Information</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label for="customer_name" class="block text-xs font-bold text-neutral-700 mb-1">Full Name <span class="text-[#DC3545]">*</span></label>
                            <input
                                id="customer_name"
                                type="text"
                                name="customer_name"
                                x-model="name"
                                @input="scheduleLeadSave()"
                                @blur="saveLead()"
                                placeholder="e.g. Tanvir Hasan"
                                required
                                class="w-full h-10 px-3 rounded border border-neutral-300 bg-white text-sm focus:outline-none focus:border-[#72BF44]"
                            >
                            @error('customer_name') <p class="text-xs text-[#DC3545] mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="customer_phone" class="block text-xs font-bold text-neutral-700 mb-1">Mobile Number <span class="text-[#DC3545]">*</span></label>
                            <input
                                id="customer_phone"
                                type="tel"
                                name="customer_phone"
                                x-model="phone"
                                @input="scheduleLeadSave()"
                                @blur="saveLead()"
                                placeholder="01XXXXXXXXX"
                                required
                                class="w-full h-10 px-3 rounded border border-neutral-300 bg-white text-sm focus:outline-none focus:border-[#72BF44]"
                            >
                            @error('customer_phone') <p class="text-xs text-[#DC3545] mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="customer_email" class="block text-xs font-bold text-neutral-700 mb-1">Email Address <span class="text-[#DC3545]">*</span></label>
                            <input
                                id="customer_email"
                                type="email"
                                name="customer_email"
                                x-model="email"
                                @input="scheduleLeadSave()"
                                @blur="saveLead()"
                                placeholder="you@example.com"
                                required
                                class="w-full h-10 px-3 rounded border border-neutral-300 bg-white text-sm focus:outline-none focus:border-[#72BF44]"
                            >
                            @error('customer_email') <p class="text-xs text-[#DC3545] mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="shipping_address" class="block text-xs font-bold text-neutral-700 mb-1">Full Delivery Address <span class="text-[#DC3545]">*</span></label>
                            <textarea
                                id="shipping_address"
                                name="shipping_address"
                                rows="2"
                                x-model="address"
                                @input="scheduleLeadSave()"
                                @blur="saveLead()"
                                placeholder="House, Road, Area, Thana..."
                                required
                                class="w-full p-3 rounded border border-neutral-300 bg-white text-sm focus:outline-none focus:border-[#72BF44]"
                            ></textarea>
                            @error('shipping_address') <p class="text-xs text-[#DC3545] mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="city" class="block text-xs font-bold text-neutral-700 mb-1">District / City <span class="text-[#DC3545]">*</span></label>
                            <select
                                id="city"
                                name="city"
                                x-model="city"
                                @change="scheduleLeadSave()"
                                required
                                class="w-full h-10 px-3 rounded border border-neutral-300 bg-white text-sm focus:outline-none focus:border-[#72BF44]"
                            >
                                @foreach($districts as $cityOption)
                                    <option value="{{ $cityOption }}">{{ $cityOption }}</option>
                                @endforeach
                            </select>
                            @error('city') <p class="text-xs text-[#DC3545] mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="postal_code" class="block text-xs font-bold text-neutral-700 mb-1">Postal Code</label>
                            <input
                                id="postal_code"
                                type="text"
                                name="postal_code"
                                value="{{ old('postal_code', $user?->postal_code) }}"
                                placeholder="e.g. 1207"
                                class="w-full h-10 px-3 rounded border border-neutral-300 bg-white text-sm focus:outline-none focus:border-[#72BF44]"
                            >
                        </div>

                        <div class="sm:col-span-2">
                            <label for="notes" class="block text-xs font-bold text-neutral-700 mb-1">Order Notes (optional)</label>
                            <textarea
                                id="notes"
                                name="notes"
                                rows="2"
                                placeholder="Delivery instructions, preferred time, etc."
                                class="w-full p-3 rounded border border-neutral-300 bg-white text-sm focus:outline-none focus:border-[#72BF44]"
                            >{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </section>

                <section class="bg-white rounded-md border border-neutral-200 shadow-xs p-4 sm:p-5">
                    <div class="flex items-center gap-2.5 pb-3 mb-4 border-b border-neutral-100">
                        <span class="w-6 h-6 rounded-full bg-black text-[#72BF44] text-xs font-extrabold flex items-center justify-center shrink-0">2</span>
                        <h2 class="text-base font-extrabold text-neutral-900">Payment Method</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($paymentMethods as $method)
                            <label
                                class="flex items-center gap-3 p-3.5 rounded-md border-2 cursor-pointer transition"
                                :class="paymentMethod === '{{ $method->value }}' ? 'border-[#72BF44] bg-emerald-50/50' : 'border-neutral-200 hover:border-neutral-400 bg-white'"
                            >
                                <input
                                    type="radio"
                                    name="payment_method"
                                    value="{{ $method->value }}"
                                    x-model="paymentMethod"
                                    class="accent-[#72BF44] w-4 h-4 shrink-0"
                                >
                                <span class="text-sm font-bold text-neutral-900">{{ $method->getLabel() }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('payment_method') <p class="text-xs text-[#DC3545] mt-2">{{ $message }}</p> @enderror
                </section>

                {{-- Mobile Submit Button (shows below form on small screens while desktop uses summary CTA) --}}
                <button type="submit" class="lg:hidden w-full h-12 rounded-md bg-[#72BF44] hover:bg-[#5EA632] text-white font-extrabold text-sm shadow-sm transition cursor-pointer">
                    Confirm &amp; Place Order (<span x-text="formatTk(grandTotal)">Tk {{ number_format($total, 0) }}</span>)
                </button>
            </form>

            {{-- Right Column: Sticky Order Summary + Embedded Coupon Box --}}
            <aside class="lg:col-span-5 lg:sticky lg:top-28 space-y-4">
                <div class="bg-white rounded-md border border-neutral-200 shadow-xs p-4 sm:p-5">
                    <div class="flex items-center justify-between pb-3 mb-3 border-b border-neutral-100">
                        <h2 class="text-base font-extrabold text-neutral-900">Order Summary</h2>
                        <span class="text-xs font-bold text-neutral-500">{{ $items->sum('quantity') }} item(s)</span>
                    </div>

                    <ul class="divide-y divide-neutral-100 max-h-72 overflow-y-auto pr-1 mb-4">
                        @foreach($items as $item)
                            @php $thumb = $item['product']->thumbnailUrl(); @endphp
                            <li class="py-2.5 flex items-center gap-3 text-sm">
                                <div class="w-12 h-12 rounded border border-neutral-200 bg-neutral-50 flex items-center justify-center shrink-0 overflow-hidden p-1">
                                    @if($thumb)
                                        <img src="{{ $thumb }}" alt="{{ $item['product']->name }}" class="w-full h-full object-contain">
                                    @else
                                        <span class="text-[9px] font-bold text-neutral-400">TECH</span>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="font-semibold text-neutral-900 text-xs sm:text-sm leading-snug line-clamp-2">{{ $item['product']->name }}</p>
                                    <p class="text-[11px] text-neutral-500 mt-0.5">Qty: {{ $item['quantity'] }} &times; Tk {{ number_format((float) $item['product']->price, 0) }}</p>
                                </div>
                                <p class="font-extrabold text-neutral-900 text-xs sm:text-sm whitespace-nowrap">Tk {{ number_format((float) $item['line_total'], 0) }}</p>
                            </li>
                        @endforeach
                    </ul>

                    {{-- Coupon Form inside Summary Card (separate form tag, linked cleanly via layout) --}}
                    <div class="mb-4 rounded-md bg-neutral-50 border border-neutral-200 p-3">
                        <p class="text-[11px] font-extrabold uppercase tracking-wider text-neutral-600 mb-2">Have a Coupon Code?</p>
                        @if(! empty($appliedCoupon))
                            <div class="flex items-center justify-between gap-2 text-xs">
                                <span class="font-bold text-[#5EA632]">&#10003; {{ $appliedCoupon }} applied (-Tk {{ number_format((float) ($discount ?? 0), 0) }})</span>
                                <form action="{{ route('checkout.coupon.remove') }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-[#DC3545] font-bold hover:underline cursor-pointer">Remove</button>
                                </form>
                            </div>
                        @else
                            <form action="{{ route('checkout.coupon.apply') }}" method="POST" class="flex gap-2">
                                @csrf
                                <input
                                    type="text"
                                    name="coupon_code"
                                    placeholder="e.g. ZAGO500"
                                    required
                                    class="flex-1 h-9 px-3 rounded border border-neutral-300 bg-white text-xs uppercase focus:outline-none focus:border-[#72BF44]"
                                >
                                <button type="submit" class="h-9 px-4 rounded bg-black hover:bg-[#72BF44] text-white text-xs font-bold transition cursor-pointer shrink-0">
                                    Apply
                                </button>
                            </form>
                        @endif
                    </div>

                    <dl class="space-y-2 text-sm border-t border-neutral-200 pt-3.5">
                        <div class="flex justify-between">
                            <dt class="text-neutral-600">Subtotal</dt>
                            <dd class="font-bold text-neutral-900">Tk {{ number_format($subtotal, 0) }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-neutral-600">Delivery (<span x-text="city">Dhaka</span>)</dt>
                            <dd class="font-bold" :class="shippingCost === 0 ? 'text-[#5EA632]' : 'text-neutral-900'" x-text="shippingCost === 0 ? 'Free' : formatTk(shippingCost)">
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
                            <dt class="font-extrabold text-neutral-950">Total Payable</dt>
                            <dd class="font-extrabold text-neutral-950" x-text="formatTk(grandTotal)">Tk {{ number_format($total, 0) }}</dd>
                        </div>
                    </dl>

                    <button
                        type="submit"
                        form="checkoutForm"
                        class="mt-5 w-full h-11 rounded-md bg-[#72BF44] hover:bg-[#5EA632] text-white font-extrabold text-sm shadow-sm transition cursor-pointer"
                    >
                        Confirm &amp; Place Order
                    </button>

                    <p class="mt-3 text-[11px] text-neutral-500 text-center">
                        Cash on Delivery available nationwide &bull; Authentic official warranty
                    </p>
                </div>
            </aside>
        </div>
    </div>
@endsection
