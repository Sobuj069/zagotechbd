@extends('layouts.storefront')

@section('title', 'Order Confirmed — '.$order->order_number.' — Zagotechbd')

@section('content')
    @php
        $customLogo = \App\Models\SiteSetting::mediaUrl('site_logo');
        $darkFallbackLogo = asset('images/brand/zagotechbd-logo-dark.svg');
        $siteName = \App\Models\SiteSetting::getValue('site_name', 'ZAGOTECHBD');
        $siteHotline = \App\Models\SiteSetting::getValue('hotline', '09612-000810');
        $siteEmail = \App\Models\SiteSetting::getValue('support_email', 'support@zagotechbd.com');
        $siteAddress = \App\Models\SiteSetting::getValue('head_office', 'Dhaka, Bangladesh');
        $isPaid = $order->payment_status?->value === 'paid';
        $barcodeSvg = app(\App\Services\BarcodeService::class)->renderSvg(
            (string) ($order->courier_tracking_code ?: $order->order_number),
            height: 36,
            barWidth: 1.4,
            showText: true,
        );
    @endphp

    <style>
        .zago-inv-header-dark {
            background: #0B2F56;
            color: #ffffff;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .zago-inv-table { width: 100%; border-collapse: collapse; }
        .zago-inv-table th {
            background: #0B2F56 !important;
            color: #ffffff !important;
            border: 1px solid #0B2F56;
            padding: 9px 11px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .zago-inv-table td {
            border: 1px solid #94a3b8;
            padding: 9px 11px;
            vertical-align: top;
        }
        .zago-inv-table tbody tr:nth-child(even) td {
            background: #f8fafc !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .zago-inv-grand {
            background: #0B2F56 !important;
            color: #ffffff !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        @media print {
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            @page {
                size: A4 portrait;
                margin: 10mm;
            }
            header, footer, nav, .no-print, a[aria-label="Chat on WhatsApp"] { display: none !important; }
            html, body { background: #ffffff !important; margin: 0 !important; padding: 0 !important; }
            main { margin: 0 !important; padding: 0 !important; }
            .zago-confirm-wrap { max-width: 100% !important; width: 100% !important; margin: 0 !important; padding: 0 !important; }
            .zago-confirm-card {
                box-shadow: none !important;
                border: 1.5px solid #0B2F56 !important;
                border-radius: 0 !important;
                margin: 0 !important;
                padding: 0 !important;
                overflow: hidden;
            }
        }
    </style>

    <div class="zago-confirm-wrap max-w-3xl mx-auto px-3 sm:px-5 py-8 sm:py-10" x-data="{ copied: false }">
        {{-- Screen-only Thank You Alert Bar --}}
        <div class="no-print mb-4 rounded-md bg-sky-50 border border-[#0E94C4] px-4 py-3.5 flex items-center gap-3">
            <span class="w-9 h-9 rounded-full bg-[#0E94C4] text-white flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
            </span>
            <div>
                <h1 class="text-base sm:text-lg font-extrabold text-[#0B2F56] leading-tight">Thank You! Your Order is Confirmed</h1>
                <p class="text-xs text-neutral-600">We received your order, <strong>{{ $order->customer_name }}</strong>. Below is your official invoice receipt.</p>
            </div>
        </div>

        <div class="zago-confirm-card bg-white rounded-md border border-neutral-300 shadow-sm overflow-hidden">
            {{-- Deep Navy Corporate Invoice Header (ensures white logo pops on BOTH screen & PDF print!) --}}
            <div class="zago-inv-header-dark px-6 py-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="space-y-1.5">
                    @if($customLogo)
                        <img src="{{ $customLogo }}" alt="{{ $siteName }}" class="h-9 max-w-[190px] w-auto object-contain block">
                    @else
                        <img src="{{ asset('images/brand/zagotechbd-logo-light.svg') }}" alt="{{ $siteName }}" class="h-9 max-w-[190px] w-auto object-contain block">
                    @endif
                    <p class="text-[11px] text-sky-100 leading-relaxed max-w-md">
                        {{ $siteAddress }}<br>
                        Hotline: <strong class="text-white">{{ $siteHotline }}</strong> &bull; {{ $siteEmail }}
                    </p>
                </div>

                <div class="sm:text-right shrink-0">
                    <p class="text-[10px] font-bold uppercase tracking-widest text-sky-300">Official Invoice</p>
                    <div class="flex sm:justify-end items-center gap-2 mt-0.5">
                        <p class="text-xl font-black font-mono text-white tracking-wide">{{ $order->order_number }}</p>
                        <button
                            type="button"
                            @click="navigator.clipboard?.writeText('{{ $order->order_number }}'); copied = true; setTimeout(() => copied = false, 1800)"
                            class="no-print px-2 py-0.5 rounded border border-sky-300/60 text-[10px] font-bold text-white hover:bg-[#0E94C4] cursor-pointer"
                            x-text="copied ? 'Copied!' : 'Copy'"
                        >Copy</button>
                    </div>
                    <p class="text-[11px] text-sky-100 mt-0.5">Date: {{ $order->created_at?->format('d M Y, h:i A') }}</p>
                    <span class="inline-block mt-1.5 px-2.5 py-0.5 rounded text-[10px] font-extrabold uppercase tracking-wider {{ $isPaid ? 'bg-emerald-500 text-white' : 'bg-amber-400 text-[#0B2F56]' }}">
                        {{ $isPaid ? 'PAID' : 'UNPAID · '.strtoupper($order->payment_method->getLabel()) }}
                    </span>
                </div>
            </div>

            <div class="p-5 sm:p-7 space-y-5">
                {{-- Status Summary Strip --}}
                <div class="rounded border border-slate-300 bg-slate-50 px-4 py-3 grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs sm:text-sm">
                    <div>
                        <p class="text-[10px] font-bold uppercase text-slate-500">Order Status</p>
                        <p class="font-extrabold text-[#0E94C4]">{{ $order->status->getLabel() }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase text-slate-500">Payment Method</p>
                        <p class="font-bold text-slate-900">{{ $order->payment_method->getLabel() }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase text-slate-500">Payment Status</p>
                        <p class="font-bold {{ $isPaid ? 'text-emerald-700' : 'text-amber-700' }}">{{ $order->payment_status->getLabel() }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase text-slate-500">Total Payable</p>
                        <p class="font-black text-[#0B2F56]">Tk {{ number_format((float) $order->total, 0) }}</p>
                    </div>
                </div>

                {{-- Customer & Courier Boxes --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs sm:text-[13px]">
                    <div class="rounded border border-slate-300 p-4 space-y-1">
                        <h2 class="text-[10px] font-extrabold uppercase tracking-wider text-slate-500 border-b border-slate-200 pb-1.5 mb-2">Bill To / Ship To</h2>
                        <p class="font-extrabold text-slate-900 text-sm">{{ $order->customer_name }}</p>
                        <p class="text-slate-800">Phone: <strong>{{ $order->customer_phone }}</strong></p>
                        @if($order->customer_email)
                            <p class="text-slate-600">Email: {{ $order->customer_email }}</p>
                        @endif
                        <p class="text-slate-700">{{ $order->shipping_address }}</p>
                        <p class="text-slate-800 font-semibold">{{ $order->city }}{{ $order->postal_code ? ' - '.$order->postal_code : '' }}</p>
                    </div>

                    <div class="rounded border border-slate-300 p-4 space-y-1">
                        <h2 class="text-[10px] font-extrabold uppercase tracking-wider text-slate-500 border-b border-slate-200 pb-1.5 mb-2">Courier &amp; Order Tracking</h2>
                        @if($order->courier_provider)
                            <p class="text-slate-800">Courier: <strong>{{ ucfirst($order->courier_provider) }} Courier</strong></p>
                            @if($order->courier_consignment_id)
                                <p class="text-slate-700">Consignment ID: <strong>{{ $order->courier_consignment_id }}</strong></p>
                            @endif
                            <p class="text-slate-700">Live Status: <strong class="text-[#0E94C4]">{{ ucwords(str_replace('_', ' ', (string) ($order->courier_status ?: 'Dispatched'))) }}</strong></p>
                        @else
                            <p class="text-slate-600 leading-relaxed">
                                Track your order live anytime at <strong>zagotechbd.com/track-order</strong> using Order ID <strong class="text-[#0B2F56]">{{ $order->order_number }}</strong>.
                            </p>
                        @endif
                        @if($order->notes)
                            <p class="text-slate-700 pt-1.5 mt-1 border-t border-dashed border-slate-300"><strong>Note:</strong> {{ $order->notes }}</p>
                        @endif
                    </div>
                </div>

                {{-- Bordered Corporate Items Table --}}
                <div class="overflow-x-auto">
                    <table class="zago-inv-table text-xs sm:text-sm">
                        <thead>
                            <tr>
                                <th class="text-center" style="width:36px;">#</th>
                                <th class="text-left">Item Description</th>
                                <th class="text-left" style="width:110px;">SKU</th>
                                <th class="text-center" style="width:52px;">Qty</th>
                                <th class="text-right" style="width:105px;">Unit Price</th>
                                <th class="text-right" style="width:110px;">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $idx => $item)
                                <tr>
                                    <td class="text-center font-semibold text-slate-600">{{ $idx + 1 }}</td>
                                    <td class="font-bold text-slate-900">{{ $item->product_name }}</td>
                                    <td class="font-mono text-[11px] text-slate-600">{{ $item->product_sku ?: '—' }}</td>
                                    <td class="text-center font-bold">{{ $item->quantity }}</td>
                                    <td class="text-right whitespace-nowrap">Tk {{ number_format((float) $item->unit_price, 0) }}</td>
                                    <td class="text-right font-extrabold whitespace-nowrap text-slate-900">Tk {{ number_format((float) $item->line_total, 0) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Bottom Terms + Barcode + Totals Box --}}
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-5 items-start pt-1">
                    <div class="sm:col-span-7 space-y-3">
                        <div class="text-[11px] text-slate-600 leading-relaxed">
                            <p class="font-bold text-slate-800 uppercase tracking-wider text-[10px] mb-1">Warranty &amp; Terms</p>
                            <p>1. Please keep this invoice safe for official warranty claims.</p>
                            <p>2. Check the parcel in front of the delivery agent before accepting.</p>
                            <p>3. Goods once sold are covered under our Return &amp; Warranty Policy.</p>
                        </div>
                        <div class="max-w-[230px]">
                            {!! $barcodeSvg !!}
                        </div>
                    </div>

                    <div class="sm:col-span-5 rounded border-2 border-[#0B2F56] overflow-hidden text-xs sm:text-sm">
                        <div class="flex justify-between px-3.5 py-2 border-b border-slate-200">
                            <span class="text-slate-600">Subtotal</span>
                            <strong class="text-slate-900">Tk {{ number_format((float) $order->subtotal, 0) }}</strong>
                        </div>
                        <div class="flex justify-between px-3.5 py-2 border-b border-slate-200">
                            <span class="text-slate-600">Shipping ({{ $order->city }})</span>
                            <strong class="text-slate-900">{{ (float) $order->shipping_cost === 0.0 ? 'Free' : 'Tk '.number_format((float) $order->shipping_cost, 0) }}</strong>
                        </div>
                        @if((float) $order->discount > 0)
                            <div class="flex justify-between px-3.5 py-2 border-b border-slate-200 text-emerald-700 font-semibold">
                                <span>Discount {{ $order->coupon_code ? '('.$order->coupon_code.')' : '' }}</span>
                                <strong>-Tk {{ number_format((float) $order->discount, 0) }}</strong>
                            </div>
                        @endif
                        <div class="zago-inv-grand flex justify-between px-3.5 py-2.5 text-sm sm:text-base font-black">
                            <span>Grand Total</span>
                            <span>Tk {{ number_format((float) $order->total, 0) }}</span>
                        </div>
                    </div>
                </div>

                {{-- Print Signatures & Footer --}}
                <div class="pt-8 mt-4 flex justify-between gap-10 text-xs text-slate-600">
                    <div class="flex-1 max-w-[170px] border-t border-slate-500 pt-1.5 text-center font-bold">Customer Signature</div>
                    <div class="flex-1 max-w-[170px] border-t border-slate-500 pt-1.5 text-center font-bold">Authorized Signature</div>
                </div>

                <p class="pt-3 border-t border-dashed border-slate-300 text-center text-[10px] text-slate-500">
                    Thank you for shopping with <strong>{{ $siteName }}</strong> &bull; System-generated invoice &bull; Hotline: {{ $siteHotline }}
                </p>

                {{-- Screen-only Action Buttons --}}
                <div class="no-print pt-3 border-t border-slate-200 flex flex-wrap gap-2.5">
                    <a href="{{ route('order.track', ['order_number' => $order->order_number]) }}" class="px-5 py-2.5 rounded bg-[#0E94C4] hover:bg-[#0A78A0] text-white text-sm font-bold transition">
                        Track This Order &rarr;
                    </a>
                    <button type="button" onclick="window.print()" class="px-5 py-2.5 rounded bg-[#0B2F56] hover:bg-black text-white text-sm font-bold transition cursor-pointer">
                        &#128424; Print / Save Invoice PDF
                    </button>
                    <a href="{{ route('shop.index') }}" class="px-5 py-2.5 rounded border border-neutral-300 bg-white hover:bg-neutral-50 text-neutral-800 text-sm font-bold transition">
                        Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
