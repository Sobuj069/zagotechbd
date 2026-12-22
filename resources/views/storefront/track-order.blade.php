@extends('layouts.storefront')

@section('title', 'Track Order — Zagotechbd')

@section('content')
    <div class="max-w-3xl mx-auto px-3 sm:px-5 py-8">
        <div class="ryans-section-bar">
            <h1 class="ryans-section-tag">Track Order</h1>
        </div>

        <div class="bg-white rounded border border-neutral-200 p-6">
            <p class="text-sm text-neutral-600 mb-4">
                Enter your Zagotechbd order number (for example, <strong>NT-20261222-XXXX</strong>) to check live order and payment status.
            </p>

            <form action="{{ route('order.track') }}" method="GET" class="flex flex-col sm:flex-row gap-2.5">
                <input
                    type="text"
                    name="order_number"
                    value="{{ $query }}"
                    placeholder="Enter Order ID (e.g. NT-20261222-YNF2)"
                    required
                    class="flex-1 h-10 px-3.5 rounded border border-neutral-300 text-sm focus:outline-none focus:border-[#72BF44]"
                >
                <button type="submit" class="h-10 px-6 rounded bg-[#72BF44] hover:bg-[#5EA632] text-white text-sm font-bold transition cursor-pointer">
                    Track Order
                </button>
            </form>

            @if($query !== '')
                @if($order)
                    <div class="mt-6 pt-5 border-t border-neutral-200">
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 rounded bg-[#F7F7F7] border border-neutral-200 p-4 text-sm">
                            <div>
                                <p class="text-[11px] text-neutral-500">Order Number</p>
                                <p class="font-extrabold text-neutral-950">{{ $order->order_number }}</p>
                            </div>
                            <div>
                                <p class="text-[11px] text-neutral-500">Order Status</p>
                                <p class="font-bold text-[#5EA632]">{{ $order->status->getLabel() }}</p>
                            </div>
                            <div>
                                <p class="text-[11px] text-neutral-500">Payment</p>
                                <p class="font-bold text-neutral-900">{{ $order->payment_status->getLabel() }} ({{ $order->payment_method->getLabel() }})</p>
                            </div>
                            <div>
                                <p class="text-[11px] text-neutral-500">Total</p>
                                <p class="font-extrabold text-neutral-950">Tk {{ number_format((float) $order->total, 0) }}</p>
                            </div>
                        </div>

                        <h2 class="mt-5 text-xs font-extrabold uppercase tracking-wider text-neutral-500 mb-2">Order Items</h2>
                        <ul class="divide-y divide-neutral-100 text-sm">
                            @foreach($order->items as $item)
                                <li class="py-2 flex justify-between gap-4">
                                    <span>{{ $item->product_name }} &times; {{ $item->quantity }}</span>
                                    <span class="font-bold">Tk {{ number_format((float) $item->line_total, 0) }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @else
                    <div class="mt-5 rounded border border-[#DC3545] bg-red-50 p-4 text-sm text-red-800">
                        No order found matching <strong>{{ $query }}</strong>. Please check your Order ID and try again.
                    </div>
                @endif
            @endif
        </div>
    </div>
@endsection
