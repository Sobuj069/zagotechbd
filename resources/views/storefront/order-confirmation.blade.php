@extends('layouts.storefront')

@section('title', 'Order Confirmed — New Tech')

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="bg-white rounded-3xl border border-slate-200 p-8 sm:p-10">
            <div class="w-14 h-14 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center mb-5">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-slate-900">Order Confirmed!</h1>
            <p class="mt-2 text-slate-600">Thank you, <strong>{{ $order->customer_name }}</strong>. Your order has been received and is now being processed.</p>

            <div class="mt-6 rounded-2xl bg-slate-50 border border-slate-200 p-4 grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
                <div>
                    <p class="text-xs text-slate-500">Order Number</p>
                    <p class="font-bold text-slate-900">{{ $order->order_number }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-500">Status</p>
                    <p class="font-semibold text-indigo-600">{{ $order->status->getLabel() }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-500">Payment</p>
                    <p class="font-semibold text-slate-900">{{ $order->payment_method->getLabel() }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-500">Total</p>
                    <p class="font-bold text-slate-900">৳{{ number_format((float) $order->total, 0) }}</p>
                </div>
            </div>

            <div class="mt-6 border-t border-slate-100 pt-6">
                <h2 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-3">Items Ordered</h2>
                <ul class="divide-y divide-slate-100 text-sm">
                    @foreach($order->items as $item)
                        <li class="py-3 flex justify-between gap-4">
                            <div>
                                <p class="font-medium text-slate-900">{{ $item->product_name }}</p>
                                <p class="text-xs text-slate-500">SKU: {{ $item->product_sku }} • Qty: {{ $item->quantity }}</p>
                            </div>
                            <p class="font-semibold text-slate-900">৳{{ number_format((float) $item->line_total, 0) }}</p>
                        </li>
                    @endforeach
                </ul>
                <dl class="mt-4 pt-4 border-t border-slate-100 space-y-1.5 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-slate-600">Subtotal</dt>
                        <dd>৳{{ number_format((float) $order->subtotal, 0) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-600">Shipping ({{ $order->city }})</dt>
                        <dd>{{ (float) $order->shipping_cost === 0.0 ? 'Free' : '৳'.number_format((float) $order->shipping_cost, 0) }}</dd>
                    </div>
                    <div class="flex justify-between text-base font-bold text-slate-900 pt-2">
                        <dt>Total</dt>
                        <dd>৳{{ number_format((float) $order->total, 0) }}</dd>
                    </div>
                </dl>
            </div>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('shop.index') }}" class="px-6 py-3 rounded-xl bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition">Continue Shopping</a>
                <a href="{{ route('home') }}" class="px-6 py-3 rounded-xl border border-slate-200 text-slate-700 text-sm font-semibold hover:bg-slate-50 transition">Back to Home</a>
            </div>
        </div>
    </div>
@endsection
