@extends('layouts.storefront')

@section('title', 'Order Confirmed — Zagotechbd')

@section('content')
    <div class="max-w-3xl mx-auto px-3 sm:px-5 py-10">
        <div class="bg-white rounded border border-neutral-200 p-6 sm:p-8">
            <div class="w-12 h-12 rounded bg-[#72BF44] text-white flex items-center justify-center mb-4">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-neutral-900">Order Confirmed!</h1>
            <p class="mt-2 text-sm text-neutral-600">
                Thank you, <strong>{{ $order->customer_name }}</strong>. Your Zagotechbd order has been placed and is now being processed.
            </p>

            <div class="mt-5 rounded bg-[#F7F7F7] border border-neutral-200 p-4 grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
                <div>
                    <p class="text-[11px] text-neutral-500">Order Number</p>
                    <p class="font-extrabold text-neutral-950">{{ $order->order_number }}</p>
                </div>
                <div>
                    <p class="text-[11px] text-neutral-500">Status</p>
                    <p class="font-bold text-[#5EA632]">{{ $order->status->getLabel() }}</p>
                </div>
                <div>
                    <p class="text-[11px] text-neutral-500">Payment</p>
                    <p class="font-bold text-neutral-900">{{ $order->payment_method->getLabel() }}</p>
                </div>
                <div>
                    <p class="text-[11px] text-neutral-500">Total</p>
                    <p class="font-extrabold text-neutral-950">Tk {{ number_format((float) $order->total, 0) }}</p>
                </div>
            </div>

            <div class="mt-6 border-t border-neutral-200 pt-5">
                <h2 class="text-xs font-extrabold uppercase tracking-wider text-neutral-500 mb-3">Items Ordered</h2>
                <ul class="divide-y divide-neutral-100 text-sm">
                    @foreach($order->items as $item)
                        <li class="py-2.5 flex justify-between gap-4">
                            <div>
                                <p class="font-bold text-neutral-900">{{ $item->product_name }}</p>
                                <p class="text-xs text-neutral-500">SKU: {{ $item->product_sku }} &bull; Qty: {{ $item->quantity }}</p>
                            </div>
                            <p class="font-bold text-neutral-900">Tk {{ number_format((float) $item->line_total, 0) }}</p>
                        </li>
                    @endforeach
                </ul>
                <dl class="mt-4 pt-3 border-t border-neutral-200 space-y-1.5 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-neutral-600">Subtotal</dt>
                        <dd class="font-semibold">Tk {{ number_format((float) $order->subtotal, 0) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-neutral-600">Shipping ({{ $order->city }})</dt>
                        <dd class="font-semibold">{{ (float) $order->shipping_cost === 0.0 ? 'Free' : 'Tk '.number_format((float) $order->shipping_cost, 0) }}</dd>
                    </div>
                    <div class="flex justify-between text-base font-extrabold text-neutral-950 pt-2">
                        <dt>Total</dt>
                        <dd>Tk {{ number_format((float) $order->total, 0) }}</dd>
                    </div>
                </dl>
            </div>

            <div class="mt-7 flex flex-wrap gap-3">
                <a href="{{ route('shop.index') }}" class="px-5 py-2.5 rounded bg-[#72BF44] hover:bg-[#5EA632] text-white text-sm font-bold transition">Continue Shopping</a>
                <a href="{{ route('order.track', ['order_number' => $order->order_number]) }}" class="px-5 py-2.5 rounded bg-black hover:bg-neutral-800 text-white text-sm font-bold transition">Track This Order</a>
            </div>
        </div>
    </div>
@endsection
