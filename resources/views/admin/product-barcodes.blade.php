<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Product Barcodes ({{ count($stickers) }})</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 16px;
            background: #e2e8f0;
            color: #0f172a;
            font-family: 'Segoe UI', Arial, sans-serif;
        }
        .toolbar {
            max-width: 1020px;
            margin: 0 auto 16px;
            background: #0b1f3a;
            color: #fff;
            padding: 12px 16px;
            border-radius: 8px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .toolbar-form { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; font-size: 12px; }
        .toolbar input, .toolbar select {
            height: 30px; padding: 0 8px; border-radius: 5px; border: 1px solid #64748b;
            background: #ffffff; color: #0f172a; font-size: 12px; font-weight: 700;
        }
        .btn {
            display: inline-flex; align-items: center; gap: 5px; padding: 6px 12px;
            border-radius: 6px; font-size: 12px; font-weight: 700; text-decoration: none;
            border: 1px solid transparent; cursor: pointer;
        }
        .btn-green { background: #72BF44; color: #fff; }
        .btn-blue { background: #1d4ed8; color: #fff; }
        .btn-outline { background: transparent; color: #e2e8f0; border-color: #64748b; }

        .sheet-grid {
            display: grid;
            grid-template-columns: repeat({{ $columns }}, max-content);
            gap: {{ (float) ($design['gap_mm'] ?? 3) }}mm;
            justify-content: center;
            margin: 0 auto;
        }
        .sheet-thermal {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
        }

        .sticker {
            width: {{ (float) ($design['width_mm'] ?? 50) }}mm;
            min-height: {{ (float) ($design['height_mm'] ?? 30) }}mm;
            padding: {{ (float) ($design['padding_mm'] ?? 2.5) }}mm;
            background: {{ $design['bg_color'] ?? '#ffffff' }};
            color: {{ $design['text_color'] ?? '#0f172a' }};
            border: {{ ($design['border_style'] ?? 'solid') === 'none' ? 0 : (int) ($design['border_width'] ?? 1) }}px {{ $design['border_style'] ?? 'solid' }} {{ $design['border_color'] ?? '#0f172a' }};
            border-radius: {{ (int) ($design['border_radius'] ?? 3) }}px;
            font-family: {!! $fontStack !!};
            text-align: {{ $design['text_align'] ?? 'center' }};
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 2px;
            overflow: hidden;
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .st-brand {
            font-size: {{ (int) ($design['brand_size'] ?? 9) }}px;
            font-weight: {{ ! empty($design['brand_bold']) ? 800 : 400 }};
            font-style: {{ ! empty($design['brand_italic']) ? 'italic' : 'normal' }};
            text-transform: {{ ! empty($design['brand_uppercase']) ? 'uppercase' : 'none' }};
            color: {{ $design['brand_color'] ?? '#0f172a' }};
            letter-spacing: 0.06em;
            line-height: 1.1;
        }
        .st-title {
            font-size: {{ (int) ($design['title_size'] ?? 9) }}px;
            font-weight: {{ ! empty($design['title_bold']) ? 700 : 400 }};
            font-style: {{ ! empty($design['title_italic']) ? 'italic' : 'normal' }};
            line-height: 1.15;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .st-code {
            font-size: {{ (int) ($design['code_size'] ?? 9) }}px;
            font-weight: {{ ! empty($design['code_bold']) ? 700 : 400 }};
            letter-spacing: {{ (float) ($design['code_spacing'] ?? 1.2) }}px;
            line-height: 1.1;
        }
        .st-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 6px;
            margin-top: 1px;
        }
        .st-sku { font-size: {{ (int) ($design['meta_size'] ?? 8) }}px; opacity: 0.85; }
        .st-price {
            font-size: {{ (int) ($design['price_size'] ?? 10) }}px;
            font-weight: {{ ! empty($design['price_bold']) ? 800 : 500 }};
            color: {{ $design['price_color'] ?? '#0f172a' }};
            margin-left: auto;
        }
        .st-note { font-size: {{ max(6, (int) ($design['meta_size'] ?? 8) - 1) }}px; opacity: 0.78; line-height: 1.1; }

        @media print {
            body { padding: 0; background: #fff; }
            .toolbar { display: none !important; }
            .sheet-thermal { gap: 0; }
            .sheet-thermal .sticker {
                page-break-after: always;
                break-after: page;
            }
            .sheet-thermal .sticker:last-child { page-break-after: auto; break-after: auto; }
            @page {
                size: {{ $layout === 'thermal' ? ((float) ($design['width_mm'] ?? 50) + 2).'mm '.((float) ($design['height_mm'] ?? 30) + 2).'mm' : 'A4 portrait' }};
                margin: {{ $layout === 'thermal' ? '1mm' : '6mm' }};
            }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <div style="font-size:14px;font-weight:800;">
            Product Barcodes ({{ count($stickers) }} sticker{{ count($stickers) === 1 ? '' : 's' }})
        </div>

        <form method="GET" action="{{ route('admin.products.barcodes') }}" class="toolbar-form">
            <input type="hidden" name="ids" value="{{ $idsQuery }}">
            <label>Copies: <input type="number" name="copies" min="1" max="100" value="{{ $copies }}" style="width:60px;"></label>
            <select name="layout">
                <option value="grid" @selected($layout === 'grid')>A4 Sheet Grid</option>
                <option value="thermal" @selected($layout === 'thermal')>Thermal Roll</option>
            </select>
            <select name="cols">
                @for($c = 1; $c <= 6; $c++)
                    <option value="{{ $c }}" @selected($columns === $c)>{{ $c }} / row</option>
                @endfor
            </select>
            <button type="submit" class="btn btn-outline">Apply</button>
        </form>

        <div style="display:flex;flex-wrap:wrap;gap:6px;">
            <a href="{{ url('/admin/barcode-studio') }}" class="btn btn-blue">&#9998; Edit Design</a>
            <button type="button" class="btn btn-green" onclick="window.print()">&#128424; Print</button>
            <a href="{{ url('/admin/products') }}" class="btn btn-outline">&larr; Products</a>
        </div>
    </div>

    <div class="{{ $layout === 'thermal' ? 'sheet-thermal' : 'sheet-grid' }}">
        @foreach($stickers as $entry)
            @php $product = $entry['product']; @endphp
            <article class="sticker">
                @if(! empty($design['show_brand']))
                    <div class="st-brand">{{ $design['brand_text'] ?: 'ZAGOTECHBD' }}</div>
                @endif
                @if(! empty($design['show_title']))
                    <div class="st-title">{{ $product->name }}</div>
                @endif
                @if(! empty($design['show_barcode']))
                    <div style="margin:2px 0;max-width:100%;">{!! $entry['svg'] !!}</div>
                @endif
                @if(! empty($design['show_code']))
                    <div class="st-code">{{ $entry['code'] }}</div>
                @endif
                @if(! empty($design['show_sku']) || ! empty($design['show_price']))
                    <div class="st-meta">
                        @if(! empty($design['show_sku']))
                            <span class="st-sku">{{ $product->sku }}</span>
                        @endif
                        @if(! empty($design['show_price']))
                            <span class="st-price">{{ $design['price_prefix'] ?? '৳' }}{{ number_format((float) $product->price, 0) }}</span>
                        @endif
                    </div>
                @endif
                @if(! empty($design['custom_note']))
                    <div class="st-note">{{ $design['custom_note'] }}</div>
                @endif
            </article>
        @endforeach
    </div>
</body>
</html>
