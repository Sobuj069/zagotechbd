<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice ({{ strtoupper($paper) }}) — {{ $siteName }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 18px;
            background: #e2e8f0;
            color: #0f172a;
            font-family: 'Segoe UI', Arial, Helvetica, sans-serif;
        }
        .toolbar {
            max-width: {{ $paper === 'a5' ? '148mm' : '210mm' }};
            margin: 0 auto 14px;
            background: #0b1f3a;
            color: #ffffff;
            padding: 10px 14px;
            border-radius: 8px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }
        .toolbar-btns { display: flex; flex-wrap: wrap; gap: 6px; }
        .btn {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 700;
            text-decoration: none; border: 1px solid transparent; cursor: pointer;
        }
        .btn-green { background: #0E94C4; color: #fff; }
        .btn-outline { background: transparent; color: #e2e8f0; border-color: #64748b; }
        .btn-outline.active { background: #fff; color: #0f172a; border-color: #fff; }

        .invoice-page {
            background: #ffffff;
            margin: 0 auto 18px;
            border: 1px solid #cbd5e1;
            box-shadow: 0 6px 20px -8px rgba(15, 23, 42, 0.2);
            display: flex;
            flex-direction: column;
            page-break-after: always;
            break-after: page;
        }
        .invoice-page:last-child { page-break-after: auto; break-after: auto; }

        /* A4 vs A5 exact dimensions & density tuning */
        .paper-a4 .invoice-page {
            width: 210mm;
            min-height: 285mm;
            padding: 14mm 15mm;
            font-size: 12px;
        }
        .paper-a5 .invoice-page {
            width: 148mm;
            min-height: 200mm;
            padding: 8mm 9mm;
            font-size: 9.5px;
        }

        .inv-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            padding-bottom: 10px;
            border-bottom: 3px solid #0b1f3a;
        }
        .inv-brand {
            font-size: {{ $paper === 'a5' ? '18px' : '24px' }};
            font-weight: 900;
            font-style: italic;
            letter-spacing: -0.02em;
            color: #0b1f3a;
            margin: 0;
        }
        .inv-brand span { color: #0E94C4; }
        .inv-sub { font-size: {{ $paper === 'a5' ? '8.5px' : '10.5px' }}; color: #475569; line-height: 1.4; margin-top: 3px; }
        .inv-title-box { text-align: right; }
        .inv-title {
            font-size: {{ $paper === 'a5' ? '16px' : '22px' }};
            font-weight: 900;
            letter-spacing: 0.08em;
            color: #0b1f3a;
            margin: 0;
        }
        .inv-status {
            display: inline-block;
            margin-top: 4px;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: {{ $paper === 'a5' ? '8px' : '10px' }};
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .inv-status.paid { background: #dcfce7; color: #166534; border: 1px solid #16a34a; }
        .inv-status.unpaid { background: #fef3c7; color: #92400e; border: 1px solid #d97706; }

        .inv-meta-grid {
            display: grid;
            grid-template-columns: 1.25fr 1fr;
            gap: {{ $paper === 'a5' ? '8px' : '14px' }};
            margin-top: {{ $paper === 'a5' ? '8px' : '14px' }};
        }
        .inv-box {
            border: 1.2px solid #94a3b8;
            border-radius: 4px;
            padding: {{ $paper === 'a5' ? '6px 8px' : '9px 12px' }};
            background: #f8fafc;
        }
        .inv-box-title {
            font-size: {{ $paper === 'a5' ? '7.5px' : '9px' }};
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #475569;
            margin-bottom: 4px;
        }
        .inv-box p { margin: 1.5px 0; line-height: 1.35; }

        .inv-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: {{ $paper === 'a5' ? '9px' : '14px' }};
        }
        .inv-table th {
            background: #0b1f3a;
            color: #ffffff;
            text-align: left;
            font-weight: 700;
            font-size: {{ $paper === 'a5' ? '8px' : '10px' }};
            text-transform: uppercase;
            letter-spacing: 0.04em;
            padding: {{ $paper === 'a5' ? '5px 6px' : '7px 9px' }};
            border: 1px solid #0b1f3a;
        }
        .inv-table td {
            padding: {{ $paper === 'a5' ? '5px 6px' : '7px 9px' }};
            border: 1px solid #94a3b8;
            vertical-align: top;
        }
        .inv-table tbody tr:nth-child(even) { background: #f8fafc; }
        .text-right { text-align: right !important; }
        .text-center { text-align: center !important; }

        .inv-bottom-grid {
            display: grid;
            grid-template-columns: 1fr {{ $paper === 'a5' ? '58mm' : '76mm' }};
            gap: 12px;
            margin-top: {{ $paper === 'a5' ? '9px' : '14px' }};
            align-items: start;
        }
        .inv-totals {
            border: 1.5px solid #0b1f3a;
            border-radius: 4px;
            overflow: hidden;
        }
        .inv-total-row {
            display: flex;
            justify-content: space-between;
            padding: {{ $paper === 'a5' ? '4px 7px' : '6px 10px' }};
            border-bottom: 1px solid #cbd5e1;
        }
        .inv-total-row.grand {
            background: #0b1f3a;
            color: #ffffff;
            font-weight: 900;
            font-size: {{ $paper === 'a5' ? '11px' : '14px' }};
            border-bottom: none;
        }
        .inv-terms {
            font-size: {{ $paper === 'a5' ? '7.5px' : '9.5px' }};
            color: #475569;
            line-height: 1.45;
        }
        .inv-barcode-wrap {
            margin-top: 8px;
            max-width: {{ $paper === 'a5' ? '50mm' : '68mm' }};
        }

        .inv-signatures {
            margin-top: auto;
            padding-top: {{ $paper === 'a5' ? '16px' : '28px' }};
            display: flex;
            justify-content: space-between;
            gap: 24px;
        }
        .inv-sig {
            flex: 1;
            max-width: 180px;
            border-top: 1px solid #334155;
            padding-top: 4px;
            text-align: center;
            font-size: {{ $paper === 'a5' ? '8px' : '10px' }};
            font-weight: 700;
            color: #334155;
        }
        .inv-footer {
            margin-top: 10px;
            padding-top: 6px;
            border-top: 1px dashed #94a3b8;
            text-align: center;
            font-size: {{ $paper === 'a5' ? '7.5px' : '9px' }};
            color: #64748b;
        }

        @media print {
            body { padding: 0; background: #ffffff; }
            .toolbar { display: none !important; }
            .invoice-page {
                margin: 0;
                border: none;
                box-shadow: none;
                width: 100% !important;
                min-height: auto !important;
            }
            @page {
                size: {{ $paper === 'a5' ? 'A5 portrait' : 'A4 portrait' }};
                margin: {{ $paper === 'a5' ? '5mm' : '8mm' }};
            }
        }
    </style>
</head>
<body class="paper-{{ $paper }}">
    <div class="toolbar">
        <div style="font-size:13px;font-weight:800;">
            {{ count($invoices) }} Invoice{{ count($invoices) === 1 ? '' : 's' }} &bull; {{ strtoupper($paper) }}
        </div>
        <div class="toolbar-btns">
            <a href="{{ route('admin.orders.invoices', ['ids' => $idsQuery, 'paper' => 'a4']) }}" class="btn btn-outline {{ $paper === 'a4' ? 'active' : '' }}">A4</a>
            <a href="{{ route('admin.orders.invoices', ['ids' => $idsQuery, 'paper' => 'a5']) }}" class="btn btn-outline {{ $paper === 'a5' ? 'active' : '' }}">A5</a>
            <a href="{{ route('admin.orders.labels', ['ids' => $idsQuery]) }}" class="btn btn-outline">Shipping Label</a>
            <button type="button" class="btn btn-green" onclick="window.print()">&#128424; Print Invoice</button>
            <a href="{{ url('/admin/orders') }}" class="btn btn-outline">&larr; Orders</a>
        </div>
    </div>

    @foreach($invoices as $entry)
        @php
            /** @var \App\Models\Order $order */
            $order = $entry['order'];
            $isPaid = $order->payment_status?->value === 'paid';
        @endphp
        <section class="invoice-page">
            <header class="inv-header">
                <div>
                    <img src="{{ \App\Models\SiteSetting::mediaUrl('site_logo') ?: asset('images/brand/zagotechbd-logo-dark.svg') }}" alt="{{ $siteName }}" style="height: {{ $paper === 'a5' ? '26px' : '36px' }}; width: auto; max-width: 210px; object-fit: contain; display: block; margin-bottom: 4px;">
                    <div class="inv-sub">
                        {{ $siteTagline }}<br>
                        {{ $headOffice }}<br>
                        Hotline: <strong>{{ $hotline }}</strong> &bull; {{ $supportEmail }}
                    </div>
                </div>
                <div class="inv-title-box">
                    <h2 class="inv-title">INVOICE</h2>
                    <div class="inv-sub" style="margin-top:2px;">
                        <strong>{{ $order->order_number }}</strong><br>
                        Date: {{ $order->created_at?->format('d M Y, h:i A') }}
                    </div>
                    <span class="inv-status {{ $isPaid ? 'paid' : 'unpaid' }}">
                        {{ $isPaid ? 'PAID' : strtoupper($order->payment_method?->getLabel() ?? 'COD').' · UNPAID' }}
                    </span>
                </div>
            </header>

            <div class="inv-meta-grid">
                <div class="inv-box">
                    <div class="inv-box-title">Bill To / Ship To</div>
                    <p><strong>{{ $order->customer_name }}</strong></p>
                    <p>Phone: <strong>{{ $order->customer_phone }}</strong></p>
                    @if($order->customer_email)
                        <p>Email: {{ $order->customer_email }}</p>
                    @endif
                    <p>{{ $order->shipping_address }}, <strong>{{ $order->city }}</strong>{{ $order->postal_code ? ' - '.$order->postal_code : '' }}</p>
                </div>
                <div class="inv-box">
                    <div class="inv-box-title">Order &amp; Courier Info</div>
                    <p>Order Status: <strong>{{ $order->status->getLabel() }}</strong></p>
                    <p>Payment: <strong>{{ $order->payment_method->getLabel() }}</strong></p>
                    @if($order->courier_provider)
                        <p>Courier: <strong>{{ ucfirst($order->courier_provider) }}</strong></p>
                    @endif
                    @if($order->courier_consignment_id)
                        <p>Consignment: <strong>{{ $order->courier_consignment_id }}</strong></p>
                    @endif
                </div>
            </div>

            <table class="inv-table">
                <thead>
                    <tr>
                        <th class="text-center" style="width:32px;">#</th>
                        <th>Item Description</th>
                        <th style="width:82px;">SKU</th>
                        <th class="text-center" style="width:44px;">Qty</th>
                        <th class="text-right" style="width:80px;">Unit Price</th>
                        <th class="text-right" style="width:88px;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $idx => $item)
                        <tr>
                            <td class="text-center">{{ $idx + 1 }}</td>
                            <td><strong>{{ $item->product_name }}</strong></td>
                            <td style="font-family:ui-monospace,Menlo,monospace;font-size:0.9em;">{{ $item->product_sku ?: '—' }}</td>
                            <td class="text-center">{{ $item->quantity }}</td>
                            <td class="text-right">৳{{ number_format((float) $item->unit_price, 0) }}</td>
                            <td class="text-right"><strong>৳{{ number_format((float) $item->line_total, 0) }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="inv-bottom-grid">
                <div>
                    <div class="inv-terms">
                        <strong>Warranty &amp; Terms:</strong><br>
                        1. Please keep this invoice safe for official warranty claims.<br>
                        2. Check the parcel in front of the delivery agent before receiving.<br>
                        @if($order->notes)
                            <span style="color:#0f172a;"><strong>Note:</strong> {{ $order->notes }}</span>
                        @endif
                    </div>
                    <div class="inv-barcode-wrap">
                        {!! $entry['barcode_svg'] !!}
                    </div>
                </div>

                <div class="inv-totals">
                    <div class="inv-total-row">
                        <span>Subtotal</span>
                        <strong>৳{{ number_format((float) $order->subtotal, 0) }}</strong>
                    </div>
                    <div class="inv-total-row">
                        <span>Shipping Fee</span>
                        <strong>৳{{ number_format((float) $order->shipping_cost, 0) }}</strong>
                    </div>
                    @if((float) $order->discount > 0)
                        <div class="inv-total-row" style="color:#15803d;">
                            <span>Discount {{ $order->coupon_code ? '('.$order->coupon_code.')' : '' }}</span>
                            <strong>-৳{{ number_format((float) $order->discount, 0) }}</strong>
                        </div>
                    @endif
                    <div class="inv-total-row grand">
                        <span>Grand Total</span>
                        <span>৳{{ number_format((float) $order->total, 0) }}</span>
                    </div>
                </div>
            </div>

            <div class="inv-signatures">
                <div class="inv-sig">Customer Signature</div>
                <div class="inv-sig">Authorized Signature</div>
            </div>

            <footer class="inv-footer">
                Thank you for shopping with <strong>{{ $siteName }}</strong> &bull; System-generated invoice &bull; Hotline: {{ $hotline }}
            </footer>
        </section>
    @endforeach
</body>
</html>
