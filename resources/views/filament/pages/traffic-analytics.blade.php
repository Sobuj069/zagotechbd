<x-filament-panels::page>
    @php
        $funnel = $report['funnel'] ?? [];
        $sources = $report['traffic_sources'] ?? [];
        $devices = $report['device_breakdown'] ?? [];
        $topProducts = $report['top_viewed_products'] ?? collect();
        $topSearches = $report['top_searches'] ?? collect();
        $abandoned = $report['abandoned_checkout_sessions'] ?? collect();
        $seo = $report['seo_status'] ?? [];
    @endphp

    <style>
        .zago-an-wrap { display: flex; flex-direction: column; gap: 1.25rem; }
        .zago-an-toolbar {
            display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
            gap: 0.75rem; background: #ffffff; border: 1.5px solid #94a3b8;
            border-radius: 0.75rem; padding: 0.75rem 1rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
        }
        .zago-an-ranges { display: flex; flex-wrap: wrap; gap: 0.5rem; align-items: center; }
        .zago-an-range-btn {
            padding: 0.42rem 0.9rem; border-radius: 0.5rem; font-size: 0.78rem; font-weight: 700;
            border: 1.5px solid #94a3b8; background: #f8fafc; color: #1e293b; cursor: pointer;
            transition: all 150ms ease;
        }
        .zago-an-range-btn:hover { background: #e2e8f0; border-color: #475569; }
        .zago-an-range-btn.is-active {
            background: #0f294a; border-color: #0f294a; color: #ffffff;
            box-shadow: 0 2px 6px rgba(15, 41, 74, 0.25);
        }
        .zago-an-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 0.75rem; font-size: 0.78rem; color: #334155; }

        .zago-an-kpis {
            display: grid; gap: 0.85rem;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        @media (min-width: 768px) { .zago-an-kpis { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        @media (min-width: 1280px) { .zago-an-kpis { grid-template-columns: repeat(6, minmax(0, 1fr)); } }

        .zago-an-kpi {
            background: #ffffff; border: 1.5px solid #94a3b8; border-radius: 0.75rem;
            padding: 1rem 1.05rem; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
            transition: transform 220ms cubic-bezier(0.22, 1, 0.36, 1), box-shadow 220ms ease;
        }
        .zago-an-kpi:hover { transform: translateY(-2px); box-shadow: 0 10px 20px -8px rgba(15, 41, 74, 0.16); }
        .zago-an-kpi-label { font-size: 0.68rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; margin: 0; }
        .zago-an-kpi-value { font-size: 1.65rem; font-weight: 800; color: #0f172a; line-height: 1.2; margin: 0.35rem 0 0.2rem; }
        .zago-an-kpi-sub { font-size: 0.7rem; color: #64748b; margin: 0; }

        .zago-an-grid-2 { display: grid; gap: 1.1rem; grid-template-columns: minmax(0, 1fr); }
        @media (min-width: 1024px) { .zago-an-grid-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); } }

        .zago-an-grid-3 { display: grid; gap: 1.1rem; grid-template-columns: minmax(0, 1fr); }
        @media (min-width: 1024px) { .zago-an-grid-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); } }

        .zago-an-card {
            background: #ffffff; border: 1.5px solid #64748b; border-radius: 0.6rem;
            overflow: hidden; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.08);
        }
        .zago-an-card-head {
            display: flex; align-items: center; justify-content: space-between; gap: 0.5rem;
            background: #e2e8f0; border-bottom: 1.5px solid #64748b;
            padding: 0.7rem 1rem; font-size: 0.85rem; font-weight: 800; color: #0f172a;
        }
        .zago-an-table-wrap { overflow-x: auto; }
        .zago-an-table { width: 100%; border-collapse: collapse; font-size: 0.78rem; color: #0f172a; }
        .zago-an-table thead tr { background: #f1f5f9; }
        .zago-an-table th {
            text-align: left; font-weight: 700; color: #0f172a; padding: 0.6rem 0.85rem;
            border-bottom: 1.5px solid #94a3b8; border-right: 1px solid #cbd5e1; white-space: nowrap;
        }
        .zago-an-table td {
            padding: 0.6rem 0.85rem; border-bottom: 1px solid #cbd5e1; border-right: 1px solid #cbd5e1;
        }
        .zago-an-table th:last-child, .zago-an-table td:last-child { border-right: none; }
        .zago-an-table tbody tr:nth-child(even) { background: #f8fafc; }
        .zago-an-table tbody tr:hover { background: #ecfdf5; }
        .zago-an-right { text-align: right !important; }
        .zago-an-empty { text-align: center; padding: 1.5rem 1rem !important; color: #64748b; font-style: italic; }

        .zago-an-funnel-bars { padding: 1rem; display: flex; flex-direction: column; gap: 0.7rem; }
        .zago-an-bar-row { display: grid; grid-template-columns: 140px 1fr 70px; align-items: center; gap: 0.75rem; font-size: 0.78rem; }
        .zago-an-bar-track { height: 12px; background: #e2e8f0; border-radius: 999px; overflow: hidden; }
        .zago-an-bar-fill { height: 100%; border-radius: 999px; transition: width 450ms cubic-bezier(0.22, 1, 0.36, 1); }

        .zago-an-seo-body { padding: 0.85rem 1rem; display: flex; flex-direction: column; gap: 0.55rem; font-size: 0.8rem; }
        .zago-an-seo-row { display: flex; align-items: center; justify-content: space-between; padding-bottom: 0.45rem; border-bottom: 1px dashed #cbd5e1; }
        .zago-an-seo-row:last-child { border-bottom: none; padding-bottom: 0; }
        .zago-pill-ok { background: #dcfce7; color: #166534; font-weight: 700; padding: 0.15rem 0.55rem; border-radius: 999px; font-size: 0.72rem; }
        .zago-pill-off { background: #fee2e2; color: #991b1b; font-weight: 700; padding: 0.15rem 0.55rem; border-radius: 999px; font-size: 0.72rem; }
        .zago-pill-blue { background: #dbeafe; color: #1e40af; font-weight: 700; padding: 0.15rem 0.55rem; border-radius: 999px; font-size: 0.72rem; }
    </style>

    <div class="zago-an-wrap">
        {{-- Filter & Noise Cleanup Toolbar --}}
        <div class="zago-an-toolbar">
            <div class="zago-an-ranges">
                @foreach([0 => 'Today', 7 => '7 Days', 30 => '30 Days', -1 => 'All Time'] as $val => $label)
                    <button
                        type="button"
                        wire:click="setRange({{ $val }})"
                        class="zago-an-range-btn {{ $days === $val ? 'is-active' : '' }}"
                    >
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            <div class="zago-an-actions">
                <span>Bots filtered: <strong>{{ $report['filtered_noise_count'] ?? 0 }}</strong></span>
                <x-filament::button wire:click="purgeBots" color="warning" size="sm" icon="heroicon-o-trash">
                    Purge Bot Noise
                </x-filament::button>
            </div>
        </div>

        {{-- Conversion Funnel KPI Row --}}
        <div class="zago-an-kpis">
            @foreach([
                ['label' => 'Visitors', 'value' => $funnel['visitors'] ?? 0, 'sub' => ($funnel['page_views'] ?? 0).' page views', 'accent' => '#0f294a'],
                ['label' => 'Product Views', 'value' => $funnel['product_views'] ?? 0, 'sub' => 'Viewed detail page', 'accent' => '#1d4ed8'],
                ['label' => 'Add to Cart', 'value' => $funnel['add_to_cart'] ?? 0, 'sub' => 'Active carts', 'accent' => '#0891b2'],
                ['label' => 'Checkout Started', 'value' => $funnel['checkout_reached'] ?? 0, 'sub' => ($funnel['abandoned_checkouts'] ?? 0).' abandoned', 'accent' => '#d97706'],
                ['label' => 'Purchases', 'value' => $funnel['purchased'] ?? 0, 'sub' => 'Completed orders', 'accent' => '#72BF44'],
                ['label' => 'Conversion Rate', 'value' => ($funnel['overall_conversion_rate'] ?? 0).'%', 'sub' => 'Visitors → Order', 'accent' => '#15803d'],
            ] as $kpi)
                <div class="zago-an-kpi" style="border-top: 4px solid {{ $kpi['accent'] }};">
                    <p class="zago-an-kpi-label">{{ $kpi['label'] }}</p>
                    <p class="zago-an-kpi-value">{{ $kpi['value'] }}</p>
                    <p class="zago-an-kpi-sub">{{ $kpi['sub'] }}</p>
                </div>
            @endforeach
        </div>

        {{-- Visual Funnel Progress Bars --}}
        @php
            $baseVisits = max(1, (int) ($funnel['visitors'] ?? 0));
            $funnelBars = [
                ['label' => '1. Visitors', 'count' => (int) ($funnel['visitors'] ?? 0), 'color' => '#0f294a'],
                ['label' => '2. Product Views', 'count' => (int) ($funnel['product_views'] ?? 0), 'color' => '#1d4ed8'],
                ['label' => '3. Add to Cart', 'count' => (int) ($funnel['add_to_cart'] ?? 0), 'color' => '#0891b2'],
                ['label' => '4. Checkout Started', 'count' => (int) ($funnel['checkout_reached'] ?? 0), 'color' => '#d97706'],
                ['label' => '5. Purchased', 'count' => (int) ($funnel['purchased'] ?? 0), 'color' => '#72BF44'],
            ];
        @endphp
        <div class="zago-an-card">
            <div class="zago-an-card-head">
                <span>Conversion Funnel Visualization</span>
                <span class="zago-pill-blue">Overall {{ $funnel['overall_conversion_rate'] ?? 0 }}%</span>
            </div>
            <div class="zago-an-funnel-bars">
                @foreach($funnelBars as $bar)
                    @php $pct = ($funnel['visitors'] ?? 0) > 0 ? round(($bar['count'] / $baseVisits) * 100, 1) : 0; @endphp
                    <div class="zago-an-bar-row">
                        <span style="font-weight: 700; color: #1e293b;">{{ $bar['label'] }}</span>
                        <div class="zago-an-bar-track">
                            <div class="zago-an-bar-fill" style="width: {{ max($bar['count'] > 0 ? 4 : 0, $pct) }}%; background: {{ $bar['color'] }};"></div>
                        </div>
                        <span style="text-align: right; font-weight: 700; color: #0f172a;">{{ $bar['count'] }} ({{ $pct }}%)</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Traffic Sources & Top Products --}}
        <div class="zago-an-grid-2">
            <div class="zago-an-card">
                <div class="zago-an-card-head">
                    <span>Traffic Sources Attribution</span>
                </div>
                <div class="zago-an-table-wrap">
                    <table class="zago-an-table">
                        <thead>
                            <tr>
                                <th>Source</th>
                                <th class="zago-an-right">Visits</th>
                                <th class="zago-an-right">Checkouts</th>
                                <th class="zago-an-right">Orders</th>
                                <th class="zago-an-right">Conv. %</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($sources as $src)
                                <tr>
                                    <td style="font-weight: 700;">{{ $src['source'] }}</td>
                                    <td class="zago-an-right">{{ $src['visits'] }}</td>
                                    <td class="zago-an-right">{{ $src['checkouts'] }}</td>
                                    <td class="zago-an-right" style="font-weight: 700; color: #15803d;">{{ $src['orders'] }}</td>
                                    <td class="zago-an-right" style="font-weight: 700;">{{ $src['conversion_rate'] }}%</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="zago-an-empty">No traffic sessions recorded yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="zago-an-card">
                <div class="zago-an-card-head">
                    <span>Top Viewed Products</span>
                </div>
                <div class="zago-an-table-wrap">
                    <table class="zago-an-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th class="zago-an-right">Views</th>
                                <th class="zago-an-right">Unique</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topProducts as $row)
                                <tr>
                                    <td style="font-weight: 700;">{{ $row->product?->name ?? 'Deleted Product' }}</td>
                                    <td class="zago-an-right" style="font-weight: 700;">{{ $row->views_count }}</td>
                                    <td class="zago-an-right">{{ $row->unique_viewers }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="zago-an-empty">No product views recorded yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Top Searches, Devices & SEO Status --}}
        <div class="zago-an-grid-3">
            <div class="zago-an-card">
                <div class="zago-an-card-head"><span>Top Search Keywords</span></div>
                <table class="zago-an-table">
                    <tbody>
                        @forelse($topSearches as $s)
                            <tr>
                                <td style="font-weight: 600;">{{ $s->search_query }}</td>
                                <td class="zago-an-right" style="font-weight: 700;">{{ $s->search_count }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="zago-an-empty">No searches yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="zago-an-card">
                <div class="zago-an-card-head"><span>Devices</span></div>
                <table class="zago-an-table">
                    <tbody>
                        @forelse($devices as $d)
                            <tr>
                                <td style="font-weight: 600;">{{ $d['device'] }}</td>
                                <td class="zago-an-right" style="font-weight: 700;">{{ $d['count'] }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="zago-an-empty">No data yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="zago-an-card">
                <div class="zago-an-card-head"><span>SEO &amp; Tracking Readiness</span></div>
                <div class="zago-an-seo-body">
                    <div class="zago-an-seo-row">
                        <span>Products with SEO Meta</span>
                        <span class="zago-pill-blue">{{ $seo['products_with_seo'] ?? 0 }} / {{ $seo['active_products'] ?? 0 }}</span>
                    </div>
                    <div class="zago-an-seo-row">
                        <span>Categories with SEO Meta</span>
                        <span class="zago-pill-blue">{{ $seo['categories_with_seo'] ?? 0 }} / {{ $seo['total_categories'] ?? 0 }}</span>
                    </div>
                    <div class="zago-an-seo-row">
                        <span>JSON-LD Schema</span>
                        <span class="{{ ($seo['schema_enabled'] ?? false) ? 'zago-pill-ok' : 'zago-pill-off' }}">{{ ($seo['schema_enabled'] ?? false) ? 'Enabled' : 'Disabled' }}</span>
                    </div>
                    <div class="zago-an-seo-row">
                        <span>Google Analytics 4</span>
                        <span class="{{ ($seo['ga4_configured'] ?? false) ? 'zago-pill-ok' : 'zago-pill-off' }}">{{ ($seo['ga4_configured'] ?? false) ? 'Active' : 'Not set' }}</span>
                    </div>
                    <div class="zago-an-seo-row">
                        <span>Meta / FB Pixel</span>
                        <span class="{{ ($seo['pixel_configured'] ?? false) ? 'zago-pill-ok' : 'zago-pill-off' }}">{{ ($seo['pixel_configured'] ?? false) ? 'Active' : 'Not set' }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Abandoned Checkouts Table --}}
        <div class="zago-an-card">
            <div class="zago-an-card-head">
                <span>Abandoned Checkouts (Follow-up Leads)</span>
                <span style="font-size: 0.78rem; font-weight: 700; color: #92400e;">
                    {{ $abandoned->count() }} leads &bull; Value: ৳{{ number_format((float) ($funnel['abandoned_checkout_value'] ?? 0), 0) }}
                </span>
            </div>
            <div style="padding: 0.55rem 1rem; background: #fffbeb; border-bottom: 1px solid #fde68a; font-size: 0.72rem; color: #92400e;">
                Customer Name, Phone, Email &amp; Address are auto-captured live as shoppers type on Checkout. Note: logged-in Admin visits are excluded from analytics — test checkout in an Incognito window to verify lead capture.
            </div>
            <div class="zago-an-table-wrap">
                <table class="zago-an-table">
                    <thead>
                        <tr>
                            <th>Customer &amp; Contact</th>
                            <th>Cart Items</th>
                            <th>Source / Device</th>
                            <th class="zago-an-right">Cart Value</th>
                            <th>Status</th>
                            <th class="zago-an-right">Reached</th>
                            <th class="zago-an-right">Follow-up</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($abandoned as $ab)
                            @php
                                $cleanPhone = preg_replace('/\D+/', '', (string) $ab->customer_phone);
                                $waPhone = str_starts_with($cleanPhone, '0') ? '88'.$cleanPhone : $cleanPhone;
                                $cartItems = is_array($ab->cart_items_json) ? $ab->cart_items_json : [];
                                $leadStatus = $ab->lead_status ?: 'new';
                            @endphp
                            <tr>
                                <td style="min-width: 190px;">
                                    <div style="font-weight: 800; color: #0f172a;">{{ $ab->customer_name ?: 'Guest Shopper' }}</div>
                                    @if($ab->customer_phone)
                                        <div style="font-size: 0.74rem; color: #1d4ed8; font-weight: 700;">
                                            <a href="tel:{{ $cleanPhone }}">{{ $ab->customer_phone }}</a>
                                        </div>
                                    @else
                                        <div style="font-size: 0.7rem; color: #94a3b8;">No phone entered yet</div>
                                    @endif
                                    @if($ab->customer_email)
                                        <div style="font-size: 0.7rem; color: #475569;">{{ $ab->customer_email }}</div>
                                    @endif
                                    @if($ab->city || $ab->delivery_address)
                                        <div style="font-size: 0.68rem; color: #64748b;">{{ trim(($ab->city ? $ab->city.' — ' : '').($ab->delivery_address ?? '')) }}</div>
                                    @endif
                                </td>
                                <td style="min-width: 160px; font-size: 0.72rem;">
                                    @forelse(array_slice($cartItems, 0, 3) as $ci)
                                        <div>&bull; {{ $ci['name'] ?? 'Item' }} &times;{{ $ci['quantity'] ?? 1 }}</div>
                                    @empty
                                        <span style="color: #94a3b8;">—</span>
                                    @endforelse
                                    @if(count($cartItems) > 3)
                                        <div style="color: #64748b;">+{{ count($cartItems) - 3 }} more</div>
                                    @endif
                                </td>
                                <td>
                                    <div style="font-weight: 700;">{{ $ab->traffic_source }}</div>
                                    <div style="font-size: 0.7rem; color: #64748b;">{{ ucfirst($ab->device_type) }} &bull; {{ $ab->ip_address }}</div>
                                </td>
                                <td class="zago-an-right" style="font-weight: 800;">৳{{ number_format((float) $ab->cart_subtotal, 0) }}</td>
                                <td>
                                    @if($leadStatus === 'contacted')
                                        <span class="zago-pill-ok">Contacted</span>
                                    @elseif($leadStatus === 'recovered')
                                        <span class="zago-pill-blue">Recovered</span>
                                    @else
                                        <span class="zago-pill-off" style="background: #fef3c7; color: #92400e;">New Lead</span>
                                    @endif
                                </td>
                                <td class="zago-an-right" style="color: #64748b; white-space: nowrap;">{{ $ab->reached_checkout_at?->diffForHumans() }}</td>
                                <td class="zago-an-right" style="white-space: nowrap;">
                                    <div style="display: inline-flex; gap: 0.35rem; align-items: center;">
                                        @if($cleanPhone)
                                            <a
                                                href="https://wa.me/{{ $waPhone }}"
                                                target="_blank"
                                                rel="noopener"
                                                style="padding: 0.25rem 0.5rem; border-radius: 0.35rem; background: #16a34a; color: #fff; font-size: 0.7rem; font-weight: 700; text-decoration: none;"
                                            >WA</a>
                                        @endif
                                        @if($leadStatus !== 'contacted')
                                            <button
                                                type="button"
                                                wire:click="markLead({{ $ab->id }}, 'contacted')"
                                                style="padding: 0.25rem 0.5rem; border-radius: 0.35rem; background: #1d4ed8; color: #fff; font-size: 0.7rem; font-weight: 700; border: none; cursor: pointer;"
                                            >Contacted</button>
                                        @endif
                                        <button
                                            type="button"
                                            wire:click="markLead({{ $ab->id }}, 'dismissed')"
                                            style="padding: 0.25rem 0.45rem; border-radius: 0.35rem; background: #e2e8f0; color: #334155; font-size: 0.7rem; font-weight: 700; border: none; cursor: pointer;"
                                        >&times;</button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="zago-an-empty">No abandoned checkouts in this timeframe.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-filament-panels::page>
