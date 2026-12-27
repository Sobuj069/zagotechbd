@extends('layouts.storefront')

@section('title', 'Track Order — Zagotechbd')

@section('content')
    <div class="max-w-4xl mx-auto px-3 sm:px-5 py-8">
        <div class="ryans-section-bar">
            <h1 class="ryans-section-tag">Track Order</h1>
            @auth
                <a href="{{ route('customer.account') }}" class="text-xs font-semibold text-[#5EA632] hover:underline pb-1.5">My Orders Dashboard &rarr;</a>
            @endauth
        </div>

        <div class="bg-white rounded-md border border-neutral-200 shadow-xs p-5 sm:p-6">
            <p class="text-sm text-neutral-600 mb-4">
                Enter your Zagotechbd <strong>Order ID</strong> (e.g. <strong>NT-20261222-XXXX</strong>) or courier tracking code to check live order and delivery status.
            </p>

            <form action="{{ route('order.track') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-2.5">
                <input
                    type="text"
                    name="order_number"
                    value="{{ $query }}"
                    placeholder="Order ID or Courier Tracking Code"
                    required
                    class="sm:col-span-6 h-10 px-3.5 rounded border border-neutral-300 text-sm focus:outline-none focus:border-[#72BF44]"
                >
                <input
                    type="tel"
                    name="phone"
                    value="{{ $phone ?? '' }}"
                    placeholder="Phone (optional)"
                    class="sm:col-span-3 h-10 px-3.5 rounded border border-neutral-300 text-sm focus:outline-none focus:border-[#72BF44]"
                >
                <button type="submit" class="sm:col-span-3 h-10 px-6 rounded bg-[#72BF44] hover:bg-[#5EA632] text-white text-sm font-bold transition cursor-pointer">
                    Track Order
                </button>
            </form>

            @if(! empty($syncMessage))
                <div class="mt-4 rounded border border-sky-300 bg-sky-50 px-4 py-2 text-xs font-semibold text-sky-900">
                    {{ $syncMessage }}
                </div>
            @endif

            @if($query !== '')
                @if($order)
                    @php
                        $steps = [
                            ['key' => 'pending', 'label' => 'Order Placed', 'sub' => $order->created_at?->format('d M, h:i A')],
                            ['key' => 'processing', 'label' => 'Processing', 'sub' => 'Packing & QC check'],
                            ['key' => 'shipped', 'label' => 'Shipped', 'sub' => $order->courier_sent_at?->format('d M, h:i A') ?: 'With courier'],
                            ['key' => 'delivered', 'label' => 'Delivered', 'sub' => 'Order completed'],
                        ];
                        $rank = match ($order->status->value) {
                            'pending' => 0,
                            'processing' => 1,
                            'shipped' => 2,
                            'delivered' => 3,
                            default => -1,
                        };
                    @endphp

                    <div class="mt-6 pt-5 border-t border-neutral-200 space-y-5">
                        {{-- Top Summary Grid --}}
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 rounded-md bg-[#F7F7F7] border border-neutral-200 p-4 text-sm">
                            <div>
                                <p class="text-[11px] text-neutral-500">Order Number</p>
                                <p class="font-extrabold text-neutral-950">{{ $order->order_number }}</p>
                            </div>
                            <div>
                                <p class="text-[11px] text-neutral-500">Order Status</p>
                                <p class="font-bold {{ $order->status->value === 'cancelled' ? 'text-[#DC3545]' : 'text-[#5EA632]' }}">{{ $order->status->getLabel() }}</p>
                            </div>
                            <div>
                                <p class="text-[11px] text-neutral-500">Payment</p>
                                <p class="font-bold text-neutral-900">{{ $order->payment_status->getLabel() }}</p>
                                <p class="text-[11px] text-neutral-500">{{ $order->payment_method->getLabel() }}</p>
                            </div>
                            <div>
                                <p class="text-[11px] text-neutral-500">Total Amount</p>
                                <p class="font-extrabold text-neutral-950">Tk {{ number_format((float) $order->total, 0) }}</p>
                            </div>
                        </div>

                        {{-- Visual Order Progress Timeline --}}
                        @if($order->status->value === 'cancelled')
                            <div class="rounded-md border border-[#DC3545] bg-red-50 p-4 text-sm text-red-800 font-semibold">
                                This order has been cancelled. Contact our hotline if you need assistance.
                            </div>
                        @else
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                @foreach($steps as $i => $step)
                                    @php $done = $i <= $rank; @endphp
                                    <div class="rounded-md border p-3 {{ $done ? 'border-[#72BF44] bg-emerald-50/70' : 'border-neutral-200 bg-white' }}">
                                        <div class="flex items-center gap-2 mb-1">
                                            <span class="w-6 h-6 rounded-full text-xs font-extrabold flex items-center justify-center {{ $done ? 'bg-[#72BF44] text-white' : 'bg-neutral-200 text-neutral-600' }}">
                                                @if($done) &#10003; @else {{ $i + 1 }} @endif
                                            </span>
                                            <span class="text-xs font-extrabold {{ $done ? 'text-neutral-950' : 'text-neutral-500' }}">{{ $step['label'] }}</span>
                                        </div>
                                        <p class="text-[11px] text-neutral-500 pl-8">{{ $step['sub'] }}</p>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        {{-- Live Courier Tracking Card --}}
                        @if($order->courier_provider && $order->courier_consignment_id)
                            <div class="rounded-md border-2 border-[#0f294a] bg-slate-50 p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                <div class="space-y-1 text-xs">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="px-2 py-0.5 rounded bg-[#0f294a] text-white font-bold uppercase tracking-wider text-[10px]">
                                            {{ $courierLabel ?? ucfirst($order->courier_provider) }}
                                        </span>
                                        <span class="font-bold text-neutral-800">Courier Status: {{ ucwords(str_replace('_', ' ', (string) ($order->courier_status ?: 'Dispatched'))) }}</span>
                                    </div>
                                    <p class="text-neutral-600">
                                        Consignment ID: <strong class="text-neutral-950">{{ $order->courier_consignment_id }}</strong>
                                        @if($order->courier_tracking_code && $order->courier_tracking_code !== $order->courier_consignment_id)
                                            &bull; Tracking Code: <strong class="text-neutral-950">{{ $order->courier_tracking_code }}</strong>
                                        @endif
                                    </p>
                                </div>
                                <div class="flex flex-wrap gap-2">
                                    <a
                                        href="{{ route('order.track', ['order_number' => $order->order_number, 'refresh' => 1]) }}"
                                        class="px-3 py-2 rounded bg-white border border-neutral-300 hover:border-[#0f294a] text-xs font-bold text-neutral-800 transition"
                                    >
                                        &#8635; Refresh Status
                                    </a>
                                    @if(! empty($courierTrackingUrl))
                                        <a
                                            href="{{ $courierTrackingUrl }}"
                                            target="_blank"
                                            rel="noopener"
                                            class="px-3 py-2 rounded bg-[#0f294a] hover:bg-black text-white text-xs font-bold transition"
                                        >
                                            Track on Courier &rarr;
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @else
                            <div class="rounded-md border border-sky-200 bg-sky-50 p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-xs text-sky-900">
                                <div>
                                    <p class="font-extrabold">Courier Status: Waiting for dispatch</p>
                                    <p class="text-sky-800 mt-0.5">Your order is being prepared. Once handed over to Steadfast or Pathao, live courier tracking will appear right here automatically.</p>
                                </div>
                                <a href="{{ route('order.confirmation', $order) }}" class="shrink-0 px-3 py-1.5 rounded bg-white border border-sky-300 font-bold text-[#0B2F56] hover:bg-sky-100 transition">
                                    View Invoice &rarr;
                                </a>
                            </div>
                        @endif

                        {{-- Shipping & Items --}}
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                            <div class="md:col-span-5 rounded-md border border-neutral-200 p-4 text-xs space-y-1">
                                <h2 class="text-[11px] font-extrabold uppercase tracking-wider text-neutral-500 mb-2">Delivery Destination</h2>
                                <p class="font-bold text-neutral-900">{{ $order->customer_name }}</p>
                                <p class="text-neutral-600">{{ $order->shipping_address }}</p>
                                <p class="text-neutral-600">{{ $order->city }}{{ $order->postal_code ? ' - '.$order->postal_code : '' }}</p>
                            </div>

                            <div class="md:col-span-7 rounded-md border border-neutral-200 p-4">
                                <h2 class="text-[11px] font-extrabold uppercase tracking-wider text-neutral-500 mb-2">Order Items</h2>
                                <ul class="divide-y divide-neutral-100 text-xs sm:text-sm">
                                    @foreach($order->items as $item)
                                        <li class="py-2 flex justify-between gap-4">
                                            <span class="font-medium text-neutral-800">{{ $item->product_name }} &times; {{ $item->quantity }}</span>
                                            <span class="font-bold whitespace-nowrap">Tk {{ number_format((float) $item->line_total, 0) }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                                <div class="mt-2 pt-2 border-t border-neutral-200 text-xs space-y-1">
                                    <div class="flex justify-between text-neutral-600">
                                        <span>Shipping</span>
                                        <span>Tk {{ number_format((float) $order->shipping_cost, 0) }}</span>
                                    </div>
                                    @if((float) $order->discount > 0)
                                        <div class="flex justify-between text-[#5EA632] font-semibold">
                                            <span>Discount {{ $order->coupon_code ? '('.$order->coupon_code.')' : '' }}</span>
                                            <span>-Tk {{ number_format((float) $order->discount, 0) }}</span>
                                        </div>
                                    @endif
                                    <div class="flex justify-between text-sm font-extrabold text-neutral-950 pt-1">
                                        <span>Total</span>
                                        <span>Tk {{ number_format((float) $order->total, 0) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="mt-5 rounded border border-[#DC3545] bg-red-50 p-4 text-sm text-red-800">
                        No order found matching <strong>{{ $query }}</strong>. Please verify your Order ID or tracking code and try again.
                    </div>
                @endif
            @endif
        </div>
    </div>
@endsection
