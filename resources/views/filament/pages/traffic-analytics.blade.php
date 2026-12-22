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

    <div class="space-y-6">
        {{-- Filter & Noise Cleanup Toolbar --}}
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                @foreach([0 => 'Today', 7 => '7 Days', 30 => '30 Days', -1 => 'All Time'] as $val => $label)
                    <button
                        type="button"
                        wire:click="setRange({{ $val }})"
                        class="px-3.5 py-1.5 rounded-lg text-xs font-bold border transition cursor-pointer {{ $days === $val ? 'bg-[#0f294a] text-white border-[#0f294a]' : 'bg-white text-slate-700 border-slate-400 hover:bg-slate-100' }}"
                    >
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            <div class="flex items-center gap-2">
                <span class="text-xs text-slate-600">Bots filtered: <strong>{{ $report['filtered_noise_count'] ?? 0 }}</strong></span>
                <x-filament::button wire:click="purgeBots" color="warning" size="sm" icon="heroicon-o-trash">
                    Purge Bot Noise
                </x-filament::button>
            </div>
        </div>

        {{-- Conversion Funnel KPI Row --}}
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
            @foreach([
                ['label' => 'Visitors', 'value' => $funnel['visitors'] ?? 0, 'sub' => ($funnel['page_views'] ?? 0).' page views', 'accent' => '#0f294a'],
                ['label' => 'Product Views', 'value' => $funnel['product_views'] ?? 0, 'sub' => 'Viewed detail page', 'accent' => '#1d4ed8'],
                ['label' => 'Add to Cart', 'value' => $funnel['add_to_cart'] ?? 0, 'sub' => 'Active carts', 'accent' => '#0891b2'],
                ['label' => 'Checkout Started', 'value' => $funnel['checkout_reached'] ?? 0, 'sub' => ($funnel['abandoned_checkouts'] ?? 0).' abandoned', 'accent' => '#d97706'],
                ['label' => 'Purchases', 'value' => $funnel['purchased'] ?? 0, 'sub' => 'Completed orders', 'accent' => '#72BF44'],
                ['label' => 'Conversion Rate', 'value' => ($funnel['overall_conversion_rate'] ?? 0).'%', 'sub' => 'Visitors → Order', 'accent' => '#16a34a'],
            ] as $kpi)
                <div class="bg-white rounded-xl p-4 shadow-sm" style="border: 1.5px solid #94a3b8; border-top: 4px solid {{ $kpi['accent'] }};">
                    <p class="text-[11px] font-bold uppercase tracking-wide text-slate-500">{{ $kpi['label'] }}</p>
                    <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $kpi['value'] }}</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">{{ $kpi['sub'] }}</p>
                </div>
            @endforeach
        </div>

        {{-- Traffic Sources & Top Products --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            <div class="bg-white rounded-lg overflow-hidden shadow-sm" style="border: 1.5px solid #64748b;">
                <div class="px-4 py-3 font-bold text-sm text-slate-900" style="background: #e2e8f0; border-bottom: 1.5px solid #64748b;">
                    Traffic Sources Attribution
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs border-collapse">
                        <thead>
                            <tr class="bg-slate-100 text-slate-800">
                                <th class="text-left p-2.5 font-bold" style="border-bottom: 1px solid #94a3b8; border-right: 1px solid #cbd5e1;">Source</th>
                                <th class="text-right p-2.5 font-bold" style="border-bottom: 1px solid #94a3b8; border-right: 1px solid #cbd5e1;">Visits</th>
                                <th class="text-right p-2.5 font-bold" style="border-bottom: 1px solid #94a3b8; border-right: 1px solid #cbd5e1;">Checkouts</th>
                                <th class="text-right p-2.5 font-bold" style="border-bottom: 1px solid #94a3b8; border-right: 1px solid #cbd5e1;">Orders</th>
                                <th class="text-right p-2.5 font-bold" style="border-bottom: 1px solid #94a3b8;">Conv. %</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($sources as $src)
                                <tr class="even:bg-slate-50">
                                    <td class="p-2.5 font-semibold text-slate-900" style="border-bottom: 1px solid #cbd5e1; border-right: 1px solid #cbd5e1;">{{ $src['source'] }}</td>
                                    <td class="p-2.5 text-right" style="border-bottom: 1px solid #cbd5e1; border-right: 1px solid #cbd5e1;">{{ $src['visits'] }}</td>
                                    <td class="p-2.5 text-right" style="border-bottom: 1px solid #cbd5e1; border-right: 1px solid #cbd5e1;">{{ $src['checkouts'] }}</td>
                                    <td class="p-2.5 text-right font-bold text-emerald-700" style="border-bottom: 1px solid #cbd5e1; border-right: 1px solid #cbd5e1;">{{ $src['orders'] }}</td>
                                    <td class="p-2.5 text-right font-bold" style="border-bottom: 1px solid #cbd5e1;">{{ $src['conversion_rate'] }}%</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="p-5 text-center text-slate-500">No traffic sessions recorded yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white rounded-lg overflow-hidden shadow-sm" style="border: 1.5px solid #64748b;">
                <div class="px-4 py-3 font-bold text-sm text-slate-900" style="background: #e2e8f0; border-bottom: 1.5px solid #64748b;">
                    Top Viewed Products
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs border-collapse">
                        <thead>
                            <tr class="bg-slate-100 text-slate-800">
                                <th class="text-left p-2.5 font-bold" style="border-bottom: 1px solid #94a3b8; border-right: 1px solid #cbd5e1;">Product</th>
                                <th class="text-right p-2.5 font-bold" style="border-bottom: 1px solid #94a3b8; border-right: 1px solid #cbd5e1;">Views</th>
                                <th class="text-right p-2.5 font-bold" style="border-bottom: 1px solid #94a3b8;">Unique</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topProducts as $row)
                                <tr class="even:bg-slate-50">
                                    <td class="p-2.5 font-semibold text-slate-900" style="border-bottom: 1px solid #cbd5e1; border-right: 1px solid #cbd5e1;">{{ $row->product?->name ?? 'Deleted Product' }}</td>
                                    <td class="p-2.5 text-right font-bold" style="border-bottom: 1px solid #cbd5e1; border-right: 1px solid #cbd5e1;">{{ $row->views_count }}</td>
                                    <td class="p-2.5 text-right" style="border-bottom: 1px solid #cbd5e1;">{{ $row->unique_viewers }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="p-5 text-center text-slate-500">No product views recorded yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Top Searches, Devices & SEO Status --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            <div class="bg-white rounded-lg overflow-hidden shadow-sm" style="border: 1.5px solid #64748b;">
                <div class="px-4 py-3 font-bold text-sm text-slate-900" style="background: #e2e8f0; border-bottom: 1.5px solid #64748b;">
                    Top Search Keywords
                </div>
                <table class="w-full text-xs border-collapse">
                    <tbody>
                        @forelse($topSearches as $s)
                            <tr class="even:bg-slate-50">
                                <td class="p-2.5 font-medium text-slate-800" style="border-bottom: 1px solid #cbd5e1;">{{ $s->search_query }}</td>
                                <td class="p-2.5 text-right font-bold" style="border-bottom: 1px solid #cbd5e1;">{{ $s->search_count }}</td>
                            </tr>
                        @empty
                            <tr><td class="p-4 text-center text-slate-500">No searches yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="bg-white rounded-lg overflow-hidden shadow-sm" style="border: 1.5px solid #64748b;">
                <div class="px-4 py-3 font-bold text-sm text-slate-900" style="background: #e2e8f0; border-bottom: 1.5px solid #64748b;">
                    Devices
                </div>
                <table class="w-full text-xs border-collapse">
                    <tbody>
                        @forelse($devices as $d)
                            <tr class="even:bg-slate-50">
                                <td class="p-2.5 font-medium text-slate-800" style="border-bottom: 1px solid #cbd5e1;">{{ $d['device'] }}</td>
                                <td class="p-2.5 text-right font-bold" style="border-bottom: 1px solid #cbd5e1;">{{ $d['count'] }}</td>
                            </tr>
                        @empty
                            <tr><td class="p-4 text-center text-slate-500">No data yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="bg-white rounded-lg overflow-hidden shadow-sm p-4 space-y-2 text-xs" style="border: 1.5px solid #64748b;">
                <p class="font-bold text-sm text-slate-900 pb-2" style="border-bottom: 1px solid #cbd5e1;">SEO &amp; Tracking Readiness</p>
                <p>Products with SEO Meta: <strong>{{ $seo['products_with_seo'] ?? 0 }} / {{ $seo['active_products'] ?? 0 }}</strong></p>
                <p>Categories with SEO Meta: <strong>{{ $seo['categories_with_seo'] ?? 0 }} / {{ $seo['total_categories'] ?? 0 }}</strong></p>
                <p>JSON-LD Schema: <strong class="{{ ($seo['schema_enabled'] ?? false) ? 'text-emerald-700' : 'text-rose-600' }}">{{ ($seo['schema_enabled'] ?? false) ? 'Enabled' : 'Disabled' }}</strong></p>
                <p>GA4 ID: <strong>{{ ($seo['ga4_configured'] ?? false) ? 'Configured' : 'Not set' }}</strong></p>
                <p>Meta Pixel: <strong>{{ ($seo['pixel_configured'] ?? false) ? 'Configured' : 'Not set' }}</strong></p>
            </div>
        </div>

        {{-- Abandoned Checkouts Table --}}
        <div class="bg-white rounded-lg overflow-hidden shadow-sm" style="border: 1.5px solid #64748b;">
            <div class="px-4 py-3 font-bold text-sm text-slate-900 flex items-center justify-between" style="background: #e2e8f0; border-bottom: 1.5px solid #64748b;">
                <span>Abandoned Checkouts (Follow-up Leads)</span>
                <span class="text-xs font-semibold text-amber-800">Value: ৳{{ number_format((float) ($funnel['abandoned_checkout_value'] ?? 0), 0) }}</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs border-collapse">
                    <thead>
                        <tr class="bg-slate-100 text-slate-800">
                            <th class="text-left p-2.5 font-bold" style="border-bottom: 1px solid #94a3b8; border-right: 1px solid #cbd5e1;">Source</th>
                            <th class="text-left p-2.5 font-bold" style="border-bottom: 1px solid #94a3b8; border-right: 1px solid #cbd5e1;">Device / IP</th>
                            <th class="text-right p-2.5 font-bold" style="border-bottom: 1px solid #94a3b8; border-right: 1px solid #cbd5e1;">Cart Value</th>
                            <th class="text-right p-2.5 font-bold" style="border-bottom: 1px solid #94a3b8;">Reached At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($abandoned as $ab)
                            <tr class="even:bg-slate-50">
                                <td class="p-2.5 font-semibold" style="border-bottom: 1px solid #cbd5e1; border-right: 1px solid #cbd5e1;">{{ $ab->traffic_source }}</td>
                                <td class="p-2.5" style="border-bottom: 1px solid #cbd5e1; border-right: 1px solid #cbd5e1;">{{ ucfirst($ab->device_type) }} &bull; {{ $ab->ip_address }}</td>
                                <td class="p-2.5 text-right font-bold" style="border-bottom: 1px solid #cbd5e1; border-right: 1px solid #cbd5e1;">৳{{ number_format((float) $ab->cart_subtotal, 0) }}</td>
                                <td class="p-2.5 text-right text-slate-500" style="border-bottom: 1px solid #cbd5e1;">{{ $ab->reached_checkout_at?->diffForHumans() }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="p-5 text-center text-slate-500">No abandoned checkouts in this timeframe.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-filament-panels::page>
