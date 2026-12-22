<?php

namespace App\Services;

use App\Models\AnalyticsEvent;
use App\Models\AnalyticsSession;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AnalyticsService
{
    /**
     * @var array<string, int>
     */
    protected const STAGE_ORDER = [
        'visit' => 1,
        'product_view' => 2,
        'add_to_cart' => 3,
        'checkout' => 4,
        'purchased' => 5,
    ];

    public function isReady(): bool
    {
        try {
            return Schema::hasTable('analytics_sessions') && Schema::hasTable('analytics_events');
        } catch (\Throwable) {
            return false;
        }
    }

    public function isBot(?string $userAgent): bool
    {
        $ua = trim((string) $userAgent);
        if ($ua === '') {
            return true;
        }

        return (bool) preg_match(
            '/(\bbot\b|googlebot|adsbot|bingbot|slurp|duckduckbot|baiduspider|yandex|facebookexternalhit|facebot|meta-externalagent|twitterbot|linkedinbot|whatsapp|telegrambot|applebot|semrush|ahrefs|gptbot|chatgpt-user|claudebot|perplexitybot|crawler|spider|scraper|headless|phantomjs|selenium|puppeteer|playwright|lighthouse|pagespeed|uptimerobot|pingdom|curl\/|wget\/|python-requests|httpx|axios\/|node-fetch|guzzlehttp|postmanruntime)/i',
            $ua
        );
    }

    public function detectTrafficSource(?string $referrer, ?string $utmSource, string $currentHost = ''): string
    {
        $utm = Str::lower(trim((string) $utmSource));
        if ($utm !== '') {
            return match (true) {
                str_contains($utm, 'google') => 'Google Search',
                str_contains($utm, 'facebook') || $utm === 'fb' => 'Facebook',
                str_contains($utm, 'instagram') || $utm === 'ig' => 'Instagram',
                str_contains($utm, 'tiktok') => 'TikTok',
                str_contains($utm, 'youtube') => 'YouTube',
                str_contains($utm, 'bing') => 'Bing Search',
                default => Str::title($utm),
            };
        }

        if ($referrer) {
            $refHost = Str::lower((string) parse_url($referrer, PHP_URL_HOST));
            $ownHost = Str::lower($currentHost);

            if ($refHost === '' || ($ownHost !== '' && ($refHost === $ownHost || str_ends_with($refHost, '.'.$ownHost)))) {
                return 'Direct';
            }

            return match (true) {
                str_contains($refHost, 'google.') => 'Google Search',
                str_contains($refHost, 'bing.') => 'Bing Search',
                str_contains($refHost, 'yahoo.') => 'Yahoo Search',
                str_contains($refHost, 'duckduckgo.') => 'DuckDuckGo',
                str_contains($refHost, 'facebook.com') || str_contains($refHost, 'fb.com') || str_contains($refHost, 'fb.me') => 'Facebook',
                str_contains($refHost, 'instagram.com') => 'Instagram',
                str_contains($refHost, 'youtube.com') || str_contains($refHost, 'youtu.be') => 'YouTube',
                str_contains($refHost, 'tiktok.com') => 'TikTok',
                default => 'Referral',
            };
        }

        return 'Direct';
    }

    public function detectDeviceType(?string $userAgent): string
    {
        if (! $userAgent) {
            return 'desktop';
        }
        if (preg_match('/(tablet|ipad|playbook|silk)|(android(?!.*mobi))/i', $userAgent)) {
            return 'tablet';
        }
        if (preg_match('/(mobile|iphone|ipod|android|blackberry|opera mini|iemobile|wpdesktop)/i', $userAgent)) {
            return 'mobile';
        }

        return 'desktop';
    }

    public function touchSession(Request $request, ?string $stage = null): ?AnalyticsSession
    {
        if (! $this->isReady() || (Auth::check() && Auth::user()?->is_admin) || $this->isBot($request->userAgent()) || ! $request->hasSession()) {
            return null;
        }

        try {
            $sessionId = (string) $request->session()->get('_analytics_sid', '');
            if ($sessionId === '') {
                $sessionId = (string) ($request->session()->getId() ?: Str::random(40));
                $request->session()->put('_analytics_sid', $sessionId);
            }

            $referrer = $request->headers->get('referer');
            $utmSource = $request->query('utm_source');
            $detectedSource = $this->detectTrafficSource($referrer, $utmSource, (string) $request->getHost());
            $path = '/'.ltrim($request->path(), '/');
            $ipAddress = trim((string) $request->ip());
            $userAgent = Str::limit((string) $request->userAgent(), 500, '');

            $session = AnalyticsSession::query()->where('session_id', $sessionId)->first();

            if (! $session && $ipAddress !== '' && $userAgent !== '') {
                $session = AnalyticsSession::query()
                    ->where('ip_address', $ipAddress)
                    ->where('user_agent', $userAgent)
                    ->where('last_activity_at', '>=', now()->subMinutes(60))
                    ->orderByDesc('last_activity_at')
                    ->first();

                if ($session) {
                    $request->session()->put('_analytics_sid', $session->session_id);
                }
            }

            $authCustomer = (Auth::check() && ! Auth::user()?->is_admin) ? Auth::user() : null;

            if (! $session) {
                return AnalyticsSession::query()->create([
                    'session_id' => $sessionId,
                    'user_id' => $authCustomer?->id,
                    'customer_name' => $authCustomer?->name,
                    'customer_phone' => $authCustomer?->phone,
                    'customer_email' => $authCustomer?->email,
                    'landing_path' => Str::limit($path, 500, ''),
                    'referrer_url' => $referrer ? Str::limit($referrer, 1000, '') : null,
                    'traffic_source' => $detectedSource,
                    'utm_source' => $utmSource ? Str::limit((string) $utmSource, 120, '') : null,
                    'utm_medium' => $request->query('utm_medium') ? Str::limit((string) $request->query('utm_medium'), 120, '') : null,
                    'utm_campaign' => $request->query('utm_campaign') ? Str::limit((string) $request->query('utm_campaign'), 120, '') : null,
                    'device_type' => $this->detectDeviceType($request->userAgent()),
                    'ip_address' => $ipAddress ?: null,
                    'user_agent' => $userAgent,
                    'highest_stage' => $stage ?: 'visit',
                    'last_page_url' => Str::limit($path, 500, ''),
                    'last_activity_at' => now(),
                ]);
            }

            $updates = [
                'last_page_url' => Str::limit($path, 500, ''),
                'last_activity_at' => now(),
            ];

            if ($session->traffic_source === 'Direct' && $detectedSource !== 'Direct') {
                $updates['traffic_source'] = $detectedSource;
                if ($referrer) {
                    $updates['referrer_url'] = Str::limit($referrer, 1000, '');
                }
            }

            if ($stage !== null) {
                $currentRank = self::STAGE_ORDER[$session->highest_stage] ?? 1;
                $newRank = self::STAGE_ORDER[$stage] ?? 1;
                if ($newRank > $currentRank || in_array($stage, ['checkout', 'purchased'], true)) {
                    $updates['highest_stage'] = $stage;
                }
            }

            $session->update($updates);

            return $session->fresh();
        } catch (\Throwable) {
            return null;
        }
    }

    public function recordPageView(Request $request): void
    {
        $session = $this->touchSession($request);
        if (! $session) {
            return;
        }

        try {
            $path = '/'.ltrim($request->path(), '/');

            AnalyticsEvent::query()->create([
                'session_id' => $session->session_id,
                'event_type' => 'page_view',
                'page_path' => Str::limit($path, 500, ''),
                'traffic_source' => $session->traffic_source,
                'created_at' => now(),
            ]);

            if ($request->filled('q')) {
                $queryText = Str::limit(trim((string) $request->query('q')), 255, '');
                if ($queryText !== '') {
                    AnalyticsEvent::query()->create([
                        'session_id' => $session->session_id,
                        'event_type' => 'search',
                        'search_query' => $queryText,
                        'page_path' => Str::limit($path, 500, ''),
                        'traffic_source' => $session->traffic_source,
                        'created_at' => now(),
                    ]);
                }
            }
        } catch (\Throwable) {
        }
    }

    public function recordProductView(Request $request, Product $product): void
    {
        $session = $this->touchSession($request, 'product_view');
        if (! $session) {
            return;
        }

        try {
            AnalyticsEvent::query()->create([
                'session_id' => $session->session_id,
                'event_type' => 'product_view',
                'product_id' => $product->id,
                'category_id' => $product->category_id,
                'page_path' => '/product/'.$product->slug,
                'traffic_source' => $session->traffic_source,
                'meta_json' => [
                    'name' => $product->name,
                    'price' => (float) $product->price,
                ],
                'created_at' => now(),
            ]);
        } catch (\Throwable) {
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $cartItems
     */
    public function recordAddToCart(Request $request, Product $product, int $quantity, array $cartItems, float $subtotal): void
    {
        $session = $this->touchSession($request, 'add_to_cart');
        if (! $session) {
            return;
        }

        try {
            $session->update([
                'cart_items_json' => $cartItems,
                'cart_subtotal' => $subtotal,
            ]);

            AnalyticsEvent::query()->create([
                'session_id' => $session->session_id,
                'event_type' => 'add_to_cart',
                'product_id' => $product->id,
                'category_id' => $product->category_id,
                'page_path' => '/cart/add',
                'traffic_source' => $session->traffic_source,
                'meta_json' => [
                    'name' => $product->name,
                    'quantity' => $quantity,
                    'price' => (float) $product->price,
                ],
                'created_at' => now(),
            ]);
        } catch (\Throwable) {
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $cartItems
     */
    public function recordCheckoutStart(Request $request, array $cartItems, float $subtotal): void
    {
        $session = $this->touchSession($request, 'checkout');
        if (! $session) {
            return;
        }

        try {
            $session->update([
                'cart_items_json' => $cartItems,
                'cart_subtotal' => $subtotal,
                'reached_checkout_at' => now(),
                'highest_stage' => 'checkout',
            ]);

            AnalyticsEvent::query()->create([
                'session_id' => $session->session_id,
                'event_type' => 'checkout_start',
                'page_path' => '/checkout',
                'traffic_source' => $session->traffic_source,
                'meta_json' => [
                    'subtotal' => $subtotal,
                    'item_count' => count($cartItems),
                ],
                'created_at' => now(),
            ]);
        } catch (\Throwable) {
        }
    }

    /**
     * Capture customer contact info while typing on checkout for abandoned checkout follow-up leads.
     *
     * @param  array<string, mixed>  $lead
     * @param  array<int, array<string, mixed>>  $cartItems
     */
    public function captureCheckoutLead(Request $request, array $lead, array $cartItems, float $subtotal): ?AnalyticsSession
    {
        if (! $this->isReady() || $this->isBot($request->userAgent()) || ! $request->hasSession()) {
            return null;
        }

        $name = trim((string) ($lead['customer_name'] ?? ''));
        $phone = trim((string) ($lead['customer_phone'] ?? ''));
        $email = trim((string) ($lead['customer_email'] ?? ''));
        $address = trim((string) ($lead['shipping_address'] ?? ''));
        $city = trim((string) ($lead['city'] ?? ''));

        if ($phone === '' && $email === '' && $name === '') {
            return null;
        }

        $session = $this->touchSession($request, 'checkout');
        if (! $session) {
            return null;
        }

        try {
            $updates = [
                'reached_checkout_at' => $session->reached_checkout_at ?: now(),
                'highest_stage' => 'checkout',
                'cart_items_json' => $cartItems !== [] ? $cartItems : $session->cart_items_json,
                'cart_subtotal' => $subtotal > 0 ? $subtotal : $session->cart_subtotal,
                'last_activity_at' => now(),
            ];

            if ($name !== '') {
                $updates['customer_name'] = Str::limit($name, 120, '');
            }
            if ($phone !== '') {
                $updates['customer_phone'] = Str::limit($phone, 30, '');
            }
            if ($email !== '') {
                $updates['customer_email'] = Str::limit($email, 150, '');
            }
            if ($address !== '') {
                $updates['delivery_address'] = Str::limit($address, 500, '');
            }
            if ($city !== '') {
                $updates['city'] = Str::limit($city, 80, '');
            }
            if ($session->lead_status === 'dismissed' || $session->lead_status === null) {
                $updates['lead_status'] = 'new';
            }

            $session->update($updates);

            return $session->fresh();
        } catch (\Throwable) {
            return null;
        }
    }

    public function updateLeadStatus(int $sessionId, string $status): bool
    {
        if (! in_array($status, ['new', 'contacted', 'recovered', 'dismissed'], true)) {
            return false;
        }

        $session = AnalyticsSession::query()->find($sessionId);
        if (! $session) {
            return false;
        }

        return $session->update(['lead_status' => $status]);
    }

    public function recordPurchase(Request $request, string $orderNumber, float $total, ?string $name = null, ?string $phone = null, ?string $email = null): void
    {
        $session = $this->touchSession($request, 'purchased');
        if (! $session) {
            return;
        }

        try {
            $session->update([
                'customer_name' => $name ?: $session->customer_name,
                'customer_phone' => $phone ?: $session->customer_phone,
                'customer_email' => $email ?: $session->customer_email,
                'purchased_at' => now(),
                'last_order_number' => $orderNumber,
                'lead_status' => 'recovered',
                'highest_stage' => 'purchased',
            ]);

            if ($phone) {
                AnalyticsSession::query()
                    ->where('customer_phone', $phone)
                    ->whereNull('purchased_at')
                    ->whereNotNull('reached_checkout_at')
                    ->where('id', '!=', $session->id)
                    ->update([
                        'purchased_at' => now(),
                        'last_order_number' => $orderNumber,
                        'lead_status' => 'recovered',
                    ]);
            }

            AnalyticsEvent::query()->create([
                'session_id' => $session->session_id,
                'event_type' => 'purchase',
                'page_path' => '/order/'.$orderNumber.'/confirmation',
                'traffic_source' => $session->traffic_source,
                'meta_json' => [
                    'order_number' => $orderNumber,
                    'total' => $total,
                ],
                'created_at' => now(),
            ]);
        } catch (\Throwable) {
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function getReport(?int $days = 30): array
    {
        $since = $days !== null
            ? ($days === 0 ? Carbon::today() : Carbon::now()->subDays($days))
            : null;

        $sessionQuery = AnalyticsSession::query();
        if ($since) {
            $sessionQuery->where('last_activity_at', '>=', $since);
        }

        $rawSessions = $sessionQuery->get();
        [$sessions, $excludedSessionIds] = $this->filterCleanSessions($rawSessions);

        $totalVisitors = $sessions->count();
        $productViewers = $sessions->filter(fn (AnalyticsSession $s): bool => (self::STAGE_ORDER[$s->highest_stage] ?? 1) >= 2)->count();
        $cartAdders = $sessions->filter(fn (AnalyticsSession $s): bool => (self::STAGE_ORDER[$s->highest_stage] ?? 1) >= 3)->count();
        $checkoutVisitors = $sessions->filter(fn (AnalyticsSession $s): bool => $s->reached_checkout_at !== null || (self::STAGE_ORDER[$s->highest_stage] ?? 1) >= 4)->count();
        $purchasers = $sessions->filter(fn (AnalyticsSession $s): bool => $s->purchased_at !== null)->count();

        $abandonedCheckouts = $sessions
            ->filter(fn (AnalyticsSession $s): bool => $s->reached_checkout_at !== null
                && $s->lead_status !== 'dismissed'
                && ($s->purchased_at === null || $s->reached_checkout_at->gt($s->purchased_at)))
            ->sortByDesc(fn (AnalyticsSession $s): string => ($s->customer_phone ? '1-' : '0-').($s->reached_checkout_at?->toIso8601String() ?? ''))
            ->values();

        $trafficSources = $sessions
            ->groupBy('traffic_source')
            ->map(function (Collection $group, string $source): array {
                $visits = $group->count();
                $checkouts = $group->filter(fn (AnalyticsSession $s): bool => $s->reached_checkout_at !== null)->count();
                $orders = $group->filter(fn (AnalyticsSession $s): bool => $s->purchased_at !== null)->count();

                return [
                    'source' => $source,
                    'visits' => $visits,
                    'checkouts' => $checkouts,
                    'orders' => $orders,
                    'conversion_rate' => $visits > 0 ? round(($orders / $visits) * 100, 1) : 0.0,
                ];
            })
            ->sortByDesc('visits')
            ->values()
            ->all();

        $eventBase = AnalyticsEvent::query();
        if ($since) {
            $eventBase->where('created_at', '>=', $since);
        }
        foreach (array_chunk($excludedSessionIds, 400) as $chunk) {
            $eventBase->whereNotIn('session_id', $chunk);
        }

        $totalPageViews = (clone $eventBase)->where('event_type', 'page_view')->count();

        $topViewedProducts = (clone $eventBase)
            ->where('event_type', 'product_view')
            ->whereNotNull('product_id')
            ->select('product_id', DB::raw('COUNT(*) as views_count'), DB::raw('COUNT(DISTINCT session_id) as unique_viewers'))
            ->groupBy('product_id')
            ->orderByDesc('views_count')
            ->with('product.category')
            ->limit(10)
            ->get();

        $topSearches = (clone $eventBase)
            ->where('event_type', 'search')
            ->whereNotNull('search_query')
            ->select('search_query', DB::raw('COUNT(*) as search_count'))
            ->groupBy('search_query')
            ->orderByDesc('search_count')
            ->limit(10)
            ->get();

        $deviceBreakdown = $sessions
            ->groupBy('device_type')
            ->map(fn (Collection $group, string $device): array => [
                'device' => ucfirst($device),
                'count' => $group->count(),
            ])
            ->sortByDesc('count')
            ->values()
            ->all();

        $seoSettings = app(SeoService::class)->getSettings();

        return [
            'funnel' => [
                'visitors' => $totalVisitors,
                'page_views' => $totalPageViews,
                'product_views' => $productViewers,
                'add_to_cart' => $cartAdders,
                'checkout_reached' => $checkoutVisitors,
                'purchased' => $purchasers,
                'abandoned_checkouts' => $abandonedCheckouts->count(),
                'abandoned_checkout_value' => (float) $abandonedCheckouts->sum('cart_subtotal'),
                'overall_conversion_rate' => $totalVisitors > 0 ? round(($purchasers / $totalVisitors) * 100, 1) : 0.0,
            ],
            'traffic_sources' => $trafficSources,
            'device_breakdown' => $deviceBreakdown,
            'top_viewed_products' => $topViewedProducts,
            'top_searches' => $topSearches,
            'abandoned_checkout_sessions' => $abandonedCheckouts->take(15),
            'filtered_noise_count' => count($excludedSessionIds),
            'seo_status' => [
                'active_products' => Product::query()->active()->count(),
                'products_with_seo' => Product::query()->active()->whereNotNull('meta_title')->where('meta_title', '!=', '')->count(),
                'total_categories' => Category::query()->count(),
                'categories_with_seo' => Category::query()->whereNotNull('meta_title')->where('meta_title', '!=', '')->count(),
                'ga4_configured' => ! empty($seoSettings['seo_ga4_id']),
                'pixel_configured' => ! empty($seoSettings['seo_fb_pixel_id']),
                'schema_enabled' => ($seoSettings['seo_schema_enabled'] ?? '1') === '1',
            ],
        ];
    }

    /**
     * @param  Collection<int, AnalyticsSession>  $rawSessions
     * @return array{0: Collection<int, AnalyticsSession>, 1: array<int, string>}
     */
    protected function filterCleanSessions(Collection $rawSessions): array
    {
        $excludedIds = [];
        $humanSessions = collect();

        foreach ($rawSessions as $session) {
            if ($this->isBot($session->user_agent)) {
                $excludedIds[] = $session->session_id;

                continue;
            }
            $humanSessions->push($session);
        }

        return [$humanSessions, array_values(array_unique($excludedIds))];
    }

    public function purgeBotSessions(): int
    {
        $botIds = [];
        foreach (AnalyticsSession::query()->get(['session_id', 'user_agent']) as $session) {
            if ($this->isBot($session->user_agent)) {
                $botIds[] = $session->session_id;
            }
        }

        if ($botIds !== []) {
            AnalyticsEvent::query()->whereIn('session_id', $botIds)->delete();
            AnalyticsSession::query()->whereIn('session_id', $botIds)->delete();
        }

        return count($botIds);
    }
}
