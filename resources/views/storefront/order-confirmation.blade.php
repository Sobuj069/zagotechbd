@extends('layouts.storefront')

@section('title', 'Order Confirmed — '.$order->order_number.' — Zagotechbd')

@section('content')
    @php
        $brandLogo = \App\Models\SiteSetting::mediaUrl('site_logo') ?: asset('images/brand/zagotechbd-logo-dark.svg');
        $siteHotline = \App\Models\SiteSetting::getValue('hotline', '09612-000810');
        $siteAddress = \App\Models\SiteSetting::getValue('head_office', 'Dhaka, Bangladesh');
        $isPaid = $order->payment_status?->value === 'paid';
    @endphp

    <style>
        @media print {
            header, footer, nav, .no-print, a[aria-label="Chat on WhatsApp"] { display: none !important; }
            body { background: #ffffff !important; padding: 0 !important; }
            .zago-confirm-card { box-shadow: none !important; border: 1px solid #cbd5e1 !important; margin: 0 !important; }
        }
    </style>

    <div class="max-w-3xl mx-auto px-3 sm:px-5 py-8 sm:py-10" x-data="{ copied: false }">
        <div class="zago-confirm-card bg-white rounded-md border border-neutral-200 shadow-sm p-6 sm:p-8 space-y-6">
            {{-- Printable Invoice Header / Thank You Banner --}}
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 pb-5 border-b-2 border-[#0B2F56]">
                <div class="space-y-2">
                    <div class="flex items-center gap-3 no-print">
                        <span class="w-10 h-10 rounded-full bg-[#0E94C4] text-white flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </span>
                        <div>
                            <h1 class="text-xl sm:text-2xl font-extrabold text-[#0B2F56] leading-tight">Thank You! Order Confirmed</h1>
                            <p class="text-xs sm:text-sm text-neutral-600">
                                We received your order, <strong>{{ $order->customer_name }}</strong>.
                            </p>
                        </div>
                    </div>
                    <img src="{{ $brandLogo }}" alt="Zagotechbd" class="hidden print:block h-8 w-auto object-contain">
                    <p class="hidden print:block text-[11px] text-neutral-600">{{ $siteAddress }} &bull; Hotline: {{ $siteHotline }}</p>
                </div>

                <div class="sm:text-right shrink-0">
                    <p class="text-[10px] font-extrabold uppercase tracking-wider text-neutral-500">Order / Invoice ID</p>
                    <div class="flex sm:justify-end items-center gap-2 mt-0.5">
                        <p class="text-lg font-extrabold font-mono text-[#0B2F56]">{{ $order->order_number }}</p>
                        <button
                            type="button"
                            @click="navigator.clipboard?.writeText('{{ $order->order_number }}'); copied = true; setTimeout(() => copied = false, 1800)"
                            class="no-print px-2 py-0.5 rounded border border-neutral-300 text-[10px] font-bold text-neutral-700 hover:border-[#0E94C4] hover:text-[#0E94C4] cursor-pointer"
                            x-text="copied ? 'Copied!' : 'Copy'"
                        >Copy</button>
                    </div>
                    <p class="text-[11px] text-neutral-500 mt-0.5">{{ $order->created_at?->format('d M Y, h:i A') }}</p>
                </div>
            </div>

            {{-- Order Status Summary Grid --}}
            <div class="rounded-md bg-[#F2F5F9] border border-neutral-200 p-4 grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
                <div>
                    <p class="text-[11px] text-neutral-500">Order Status</p>
                    <p class="font-extrabold text-[#0E94C4]">{{ $order->status->getLabel() }}</p>
                </div>
                <div>
                    <p class="text-[11px] text-neutral-500">Payment Method</p>
                    <p class="font-bold text-neutral-900">{{ $order->payment_method->getLabel() }}</p>
                </div>
                <div>
                    <p class="text-[11px] text-neutral-500">Payment Status</p>
                    <p class="font-bold {{ $isPaid ? 'text-emerald-700' : 'text-amber-700' }}">{{ $order->payment_status->getLabel() }}</p>
                </div>
                <div>
                    <p class="text-[11px] text-neutral-500">Grand Total</p>
                    <p class="font-extrabold text-[#0B2F56]">Tk {{ number_format((float) $order->total, 0) }}</p>
                </div>
            </div>

            {{-- Billing & Shipping Info --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs sm:text-sm">
                <div class="rounded-md border border-neutral-200 p-4 space-y-1">
                    <h2 class="text-[11px] font-extrabold uppercase tracking-wider text-neutral-500 mb-1.5">Customer &amp; Delivery Address</h2>
                    <p class="font-bold text-neutral-900">{{ $order->customer_name }}</p>
                    <p class="text-neutral-700">Phone: <strong>{{ $order->customer_phone }}</strong></p>
                    @if($order->customer_email)
                        <p class="text-neutral-600">Email: {{ $order->customer_email }}</p>
                    @endif
                    <p class="text-neutral-700">{{ $order->shipping_address }}</p>
                    <p class="text-neutral-700">{{ $order->city }}{{ $order->postal_code ? ' - '.$order->postal_code : '' }}</p>
                </div>

                <div class="rounded-md border border-neutral-200 p-4 space-y-1.5">
                    <h2 class="text-[11px] font-extrabold uppercase tracking-wider text-neutral-500 mb-1.5">Order Tracking &amp; Courier</h2>
                    @if($order->courier_provider)
                        <p class="text-neutral-800">Courier: <strong>{{ ucfirst($order->courier_provider) }} Courier</strong></p>
                        @if($order->courier_consignment_id)
                            <p class="text-neutral-700">Consignment ID: <strong>{{ $order->courier_consignment_id }}</strong></p>
                        @endif
                        <p class="text-neutral-700">Status: <strong class="text-[#0E94C4]">{{ ucwords(str_replace('_', ' ', (string) ($order->courier_status ?: 'Dispatched'))) }}</strong></p>
                    @else
                        <p class="text-neutral-600">
                            Save your Order ID <strong class="text-[#0B2F56]">{{ $order->order_number }}</strong>. Once dispatched to courier, live delivery status will appear automatically on the Track Order page.
                        </p>
                    @endif
                    @if($order->notes)
                        <p class="text-neutral-600 pt-1 border-t border-neutral-100"><strong>Note:</strong> {{ $order->notes }}</p>
                    @endif
                </div>
            </div>

            {{-- Invoice Items Table --}}
            <div>
                <h2 class="text-xs font-extrabold uppercase tracking-wider text-neutral-500 mb-2">Invoice Items</h2>
                <div class="overflow-x-auto rounded-md border border-neutral-300">
                    <table class="w-full text-xs sm:text-sm border-collapse">
                        <thead class="bg-[#0B2F56] text-white text-[11px] uppercase">
                            <tr>
                                <th class="text-left px-3 py-2.5">Product</th>
                                <th class="text-center px-3 py-2.5">Qty</th>
                                <th class="text-right px-3 py-2.5">Unit Price</th>
                                <th class="text-right px-3 py-2.5">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-neutral-200">
                            @foreach($order->items as $item)
                                <tr>
                                    <td class="px-3 py-2.5">
                                        <p class="font-bold text-neutral-900">{{ $item->product_name }}</p>
                                        <p class="text-[11px] text-neutral-500">SKU: {{ $item->product_sku }}</p>
                                    </td>
                                    <td class="px-3 py-2.5 text-center font-semibold">{{ $item->quantity }}</td>
                                    <td class="px-3 py-2.5 text-right whitespace-nowrap">Tk {{ number_format((float) $item->unit_price, 0) }}</td>
                                    <td class="px-3 py-2.5 text-right font-bold whitespace-nowrap">Tk {{ number_format((float) $item->line_total, 0) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <dl class="mt-4 ml-auto max-w-xs space-y-1.5 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-neutral-600">Subtotal</dt>
                        <dd class="font-semibold">Tk {{ number_format((float) $order->subtotal, 0) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-neutral-600">Shipping ({{ $order->city }})</dt>
                        <dd class="font-semibold">{{ (float) $order->shipping_cost === 0.0 ? 'Free' : 'Tk '.number_format((float) $order->shipping_cost, 0) }}</dd>
                    </div>
                    @if((float) $order->discount > 0)
                        <div class="flex justify-between text-emerald-700 font-semibold">
                            <dt>Discount {{ $order->coupon_code ? '('.$order->coupon_code.')' : '' }}</dt>
                            <dd>-Tk {{ number_format((float) $order->discount, 0) }}</dd>
                        </div>
                    @endif
                    <div class="flex justify-between text-base font-extrabold text-[#0B2F56] pt-2 border-t-2 border-[#0B2F56]">
                        <dt>Grand Total</dt>
                        <dd>Tk {{ number_format((float) $order->total, 0) }}</dd>
                    </div>
                </dl>
            </div>

            {{-- Action Buttons --}}
            <div class="no-print pt-4 border-t border-neutral-200 flex flex-wrap gap-2.5">
                <a href="{{ route('order.track', ['order_number' => $order->order_number]) }}" class="px-5 py-2.5 rounded bg-[#0E94C4] hover:bg-[#0A78A0] text-white text-sm font-bold transition">
                    Track This Order &rarr;
                </a>
                <button type="button" onclick="window.print()" class="px-5 py-2.5 rounded bg-[#0B2F56] hover:bg-black text-white text-sm font-bold transition cursor-pointer">
                    &#128424; Print Invoice
                </button>
                <a href="{{ route('shop.index') }}" class="px-5 py-2.5 rounded border border-neutral-300 bg-white hover:bg-neutral-50 text-neutral-800 text-sm font-bold transition">
                    Continue Shopping
                </a>
            </div>
        </div>
    </div>
@endsection
