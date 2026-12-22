<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shipping Labels ({{ count($labels) }}) — {{ $siteName }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 16px;
            background: #e2e8f0;
            color: #0f172a;
            font-family: 'Segoe UI', Arial, Helvetica, sans-serif;
        }
        .toolbar {
            max-width: 960px;
            margin: 0 auto 16px;
            background: #0b1f3a;
            color: #ffffff;
            padding: 12px 16px;
            border-radius: 8px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.2);
        }
        .toolbar-title { font-size: 14px; font-weight: 800; letter-spacing: 0.02em; }
        .toolbar-btns { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 13px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
        }
        .btn-green { background: #72BF44; color: #ffffff; }
        .btn-green:hover { background: #5EA632; }
        .btn-dark { background: #1e3a5f; color: #ffffff; border-color: #3b82f6; }
        .btn-outline { background: transparent; color: #e2e8f0; border-color: #64748b; }
        .btn-outline.active { background: #ffffff; color: #0f172a; border-color: #ffffff; }

        .labels-wrap.layout-thermal {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 16px;
        }
        .labels-wrap.layout-a4 {
            max-width: 210mm;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .label-card {
            background: #ffffff;
            border: 2px solid #0f172a;
            border-radius: 6px;
            padding: 12px 14px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .layout-thermal .label-card {
            width: 100mm;
            min-height: 145mm;
        }
        .layout-a4 .label-card {
            width: 100%;
            min-height: 132mm;
        }

        .lbl-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
            padding-bottom: 8px;
            border-bottom: 2px solid #0f172a;
        }
        .lbl-brand { font-size: 16px; font-weight: 900; font-style: italic; letter-spacing: -0.02em; color: #0f172a; }
        .lbl-meta { font-size: 10px; color: #334155; margin-top: 2px; line-height: 1.35; }
        .lbl-courier-badge {
            padding: 4px 8px;
            border-radius: 4px;
            background: #0f172a;
            color: #ffffff;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            white-space: nowrap;
        }
        .lbl-courier-badge.is-steadfast { background: #15803d; }
        .lbl-courier-badge.is-pathao { background: #b91c1c; }

        .lbl-barcode {
            border: 1px dashed #64748b;
            border-radius: 4px;
            padding: 6px 8px;
            text-align: center;
            background: #ffffff;
        }

        .lbl-cod-row {
            display: flex;
            align-items: stretch;
            border: 2px solid #0f172a;
            border-radius: 4px;
            overflow: hidden;
        }
        .lbl-cod-main {
            flex: 1;
            padding: 6px 10px;
            background: #f8fafc;
        }
        .lbl-cod-label { font-size: 9px; font-weight: 800; text-transform: uppercase; color: #475569; letter-spacing: 0.06em; }
        .lbl-cod-val { font-size: 18px; font-weight: 900; color: #0f172a; line-height: 1.15; }
        .lbl-order-box {
            padding: 6px 10px;
            background: #0f172a;
            color: #ffffff;
            text-align: right;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .lbl-order-box small { font-size: 8px; text-transform: uppercase; color: #cbd5e1; letter-spacing: 0.06em; }
        .lbl-order-box strong { font-size: 11px; font-family: ui-monospace, Menlo, monospace; }

        .lbl-section {
            border: 1.5px solid #334155;
            border-radius: 4px;
            padding: 8px 10px;
        }
        .lbl-section-title {
            font-size: 9px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #475569;
            margin-bottom: 3px;
        }
        .lbl-name { font-size: 14px; font-weight: 900; color: #0f172a; }
        .lbl-phone { font-size: 14px; font-weight: 800; color: #0f172a; margin: 2px 0; font-family: ui-monospace, Menlo, monospace; }
        .lbl-addr { font-size: 11px; color: #1e293b; line-height: 1.4; }

        .lbl-items {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
        }
        .lbl-items th {
            text-align: left;
            font-size: 9px;
            text-transform: uppercase;
            padding: 3px 4px;
            border-bottom: 1.5px solid #0f172a;
            background: #f1f5f9;
        }
        .lbl-items td {
            padding: 3px 4px;
            border-bottom: 1px solid #cbd5e1;
            vertical-align: top;
        }
        .lbl-items tr:last-child td { border-bottom: none; }
        .text-right { text-align: right; }

        .lbl-note {
            font-size: 10px;
            background: #fef9c3;
            border: 1px solid #ca8a04;
            border-radius: 4px;
            padding: 5px 8px;
            color: #713f12;
        }
        .lbl-foot {
            margin-top: auto;
            padding-top: 6px;
            border-top: 1px dashed #64748b;
            display: flex;
            justify-content: space-between;
            font-size: 9px;
            color: #475569;
        }

        @media print {
            body { padding: 0; background: #ffffff; }
            .toolbar { display: none !important; }
            .labels-wrap.layout-thermal { gap: 0; }
            .layout-thermal .label-card {
                border-radius: 0;
                margin: 0 auto;
                page-break-after: always;
                break-after: page;
            }
            .layout-thermal .label-card:last-child {
                page-break-after: auto;
                break-after: auto;
            }
            .labels-wrap.layout-a4 {
                max-width: 100%;
                gap: 6mm;
            }
            @page {
                size: {{ $layout === 'a4' ? 'A4 portrait' : '102mm 152mm' }};
                margin: {{ $layout === 'a4' ? '6mm' : '1mm' }};
            }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <div class="toolbar-title">
            {{ $siteName }} &bull; {{ count($labels) }} Shipping Label{{ count($labels) === 1 ? '' : 's' }}
        </div>
        <div class="toolbar-btns">
            <a href="{{ route('admin.orders.labels', ['ids' => $idsQuery, 'layout' => 'thermal']) }}" class="btn btn-outline {{ $layout === 'thermal' ? 'active' : '' }}">
                Thermal 4&times;6&Prime;
            </a>
            <a href="{{ route('admin.orders.labels', ['ids' => $idsQuery, 'layout' => 'a4']) }}" class="btn btn-outline {{ $layout === 'a4' ? 'active' : '' }}">
                A4 Grid (2-col)
            </a>
            <a href="{{ route('admin.orders.invoices', ['ids' => $idsQuery, 'paper' => 'a4']) }}" class="btn btn-outline">
                Invoice (A4/A5)
            </a>
            <a href="{{ url('/admin/barcode-studio') }}" class="btn btn-outline">
                Barcode Designer
            </a>
            <button type="button" class="btn btn-green" onclick="window.print()">
                &#128424; Print Labels
            </button>
            <a href="{{ url('/admin/orders') }}" class="btn btn-dark">
                &larr; Orders
            </a>
        </div>
    </div>

    <div class="labels-wrap layout-{{ $layout }}">
        @foreach($labels as $entry)
            @php
                /** @var \App\Models\Order $order */
                $order = $entry['order'];
                $cod = (float) $entry['cod_amount'];
                $provider = strtolower((string) $order->courier_provider);
            @endphp
            <article class="label-card">
                <div class="lbl-head">
                    <div>
                        <div class="lbl-brand">{{ $siteName }}</div>
                        <div class="lbl-meta">
                            Hotline: <strong>{{ $hotline }}</strong><br>
                            Date: {{ $order->created_at?->format('d M Y, h:i A') }}
                        </div>
                    </div>
                    <div class="lbl-courier-badge {{ $provider === 'steadfast' ? 'is-steadfast' : ($provider === 'pathao' ? 'is-pathao' : '') }}">
                        {{ $provider !== '' ? strtoupper($provider) : 'PARCEL' }}
                    </div>
                </div>

                <div class="lbl-barcode">
                    {!! $entry['barcode_svg'] !!}
                    @if($order->courier_consignment_id)
                        <div style="font-size: 9px; color: #334155; margin-top: 2px;">
                            Consignment ID: <strong>{{ $order->courier_consignment_id }}</strong>
                        </div>
                    @endif
                </div>

                <div class="lbl-cod-row">
                    <div class="lbl-cod-main">
                        <div class="lbl-cod-label">{{ $cod > 0 ? 'Cash To Collect (COD)' : 'Payment Status' }}</div>
                        <div class="lbl-cod-val">
                            {{ $cod > 0 ? '৳'.number_format($cod, 0) : 'PAID' }}
                        </div>
                    </div>
                    <div class="lbl-order-box">
                        <small>Order ID</small>
                        <strong>{{ $order->order_number }}</strong>
                    </div>
                </div>

                <div class="lbl-section">
                    <div class="lbl-section-title">Ship To (Customer)</div>
                    <div class="lbl-name">{{ $order->customer_name }}</div>
                    <div class="lbl-phone">&#9742; {{ $order->customer_phone }}</div>
                    <div class="lbl-addr">
                        {{ $order->shipping_address }}<br>
                        <strong>{{ $order->city }}</strong>{{ $order->postal_code ? ' - '.$order->postal_code : '' }}
                    </div>
                </div>

                <div class="lbl-section" style="padding: 5px 8px;">
                    <div class="lbl-section-title" style="margin-bottom: 4px;">Items ({{ $order->items->sum('quantity') }} pcs)</div>
                    <table class="lbl-items">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th class="text-right">Qty</th>
                                <th class="text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>
                                        <strong>{{ $item->product_name }}</strong>
                                        @if($item->product_sku)
                                            <br><span style="color:#64748b;font-size:9px;">SKU: {{ $item->product_sku }}</span>
                                        @endif
                                    </td>
                                    <td class="text-right">{{ $item->quantity }}</td>
                                    <td class="text-right">৳{{ number_format((float) $item->line_total, 0) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($order->notes)
                    <div class="lbl-note">
                        <strong>Note:</strong> {{ $order->notes }}
                    </div>
                @endif

                <div class="lbl-foot">
                    <span>{{ \Illuminate\Support\Str::limit($headOffice, 42) }}</span>
                    <span><strong>zagotechbd.com</strong></span>
                </div>
            </article>
        @endforeach
    </div>
</body>
</html>
