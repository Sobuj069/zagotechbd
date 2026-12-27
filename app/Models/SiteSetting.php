<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

#[Fillable(['key', 'value'])]
class SiteSetting extends Model
{
    public const string CACHE_KEY = 'site_settings.all';

    /**
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        return [
            'site_name' => 'ZAGOTECHBD',
            'site_tagline' => 'Trusted Computer & Tech Shop in Bangladesh',
            'site_logo' => '',
            'site_favicon' => '',
            'theme_primary_color' => '#0E94C4',
            'theme_primary_dark' => '#0A78A0',
            'theme_header_bg' => '#0B2F56',
            'hotline' => '09612-000810',
            'support_email' => 'support@zagotechbd.com',
            'whatsapp' => '+880 1711-000810',
            'whatsapp_message' => 'Assalamu Alaikum! I need help with a product or order from Zagotechbd.',
            'head_office' => 'Head Office: Kusholi Bhaban, 4th Floor, 238/1 Begum Rokeya Sarani, Dhaka-1207',
            'footer_copyright' => 'Prices are subject to change without prior notice.',
            'facebook_url' => '',
            'youtube_url' => '',
            'instagram_url' => '',
            'linkedin_url' => '',
            'x_url' => '',
            'tiktok_url' => '',
            'free_shipping_threshold' => '50000',
            'shipping_dhaka' => '60',
            'shipping_outside' => '120',
            'courier_default' => '',
            'steadfast_enabled' => '0',
            'steadfast_base_url' => 'https://portal.packzy.com/api/v1',
            'steadfast_api_key' => '',
            'steadfast_secret_key' => '',
            'pathao_enabled' => '0',
            'pathao_environment' => 'sandbox',
            'pathao_client_id' => '',
            'pathao_client_secret' => '',
            'pathao_client_email' => '',
            'pathao_client_password' => '',
            'pathao_store_id' => '',
            'pathao_default_city_id' => '1',
            'pathao_default_zone_id' => '1',
            'show_usp_strip' => '1',
            'show_cookie_banner' => '1',
            'show_top_categories' => '1',
            'show_collections' => '1',
            'show_top_brands' => '1',
            'show_showrooms' => '1',
            'section_categories_title' => 'Top Categories',
            'section_collections_title' => 'Collections',
            'section_brands_title' => 'Top Brands',
            'home_sections' => json_encode([
                ['title' => 'Best Selling', 'type' => 'best_selling', 'category_slug' => '', 'limit' => 6, 'is_active' => true],
                ['title' => 'Discounted Deals', 'type' => 'discounted', 'category_slug' => '', 'limit' => 6, 'is_active' => true],
                ['title' => 'Suggested Items', 'type' => 'featured', 'category_slug' => '', 'limit' => 6, 'is_active' => true],
                ['title' => 'Customer Favorites', 'type' => 'top_rated', 'category_slug' => '', 'limit' => 6, 'is_active' => true],
            ]),
            'seo_heading' => 'Zagotechbd — Trusted Computer & Tech Shop in Bangladesh',
            'seo_description' => "Zagotechbd is Bangladesh's premier destination for authentic laptops, custom desktop PCs, gaming components, 4K monitors, flagship smartphones, audio gear, and office electronics. With 0% EMI facilities, official brand warranties, expert PC building support, and nationwide cash-on-delivery across 64 districts, we deliver unmatched value and technical service.",
            'usp_items' => json_encode([
                ['icon' => 'phone', 'desktop_label' => '0% EMI', 'mobile_label' => '09612-000810'],
                ['icon' => 'support', 'desktop_label' => '24/7 Online Support', 'mobile_label' => '24/7 Online Support'],
                ['icon' => 'card', 'desktop_label' => 'No charge on card payment', 'mobile_label' => 'No charge on card payment'],
                ['icon' => 'truck', 'desktop_label' => 'Cash on delivery in 64 districts', 'mobile_label' => 'Cash on delivery in 64 districts'],
            ]),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function allCached(): array
    {
        $defaults = static::defaults();

        try {
            if (! Schema::hasTable('site_settings')) {
                return $defaults;
            }

            /** @var array<string, string|null> $stored */
            $stored = Cache::rememberForever(
                self::CACHE_KEY,
                fn (): array => static::query()->pluck('value', 'key')->all(),
            );

            return array_merge($defaults, $stored);
        } catch (\Throwable) {
            return $defaults;
        }
    }

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $all = static::allCached();

        return $all[$key] ?? $default;
    }

    public static function bool(string $key, bool $default = true): bool
    {
        $value = static::getValue($key, $default ? '1' : '0');

        return in_array($value, [true, 1, '1', 'true', 'yes', 'on'], true);
    }

    /**
     * @return array<int, array{icon: string, desktop_label: string, mobile_label: string}>
     */
    public static function uspItems(): array
    {
        $raw = static::getValue('usp_items');
        $decoded = is_string($raw) ? json_decode($raw, true) : $raw;

        if (! is_array($decoded) || $decoded === []) {
            $decoded = json_decode((string) static::defaults()['usp_items'], true);
        }

        return is_array($decoded) ? array_values($decoded) : [];
    }

    /**
     * @return array<int, array{title: string, type: string, category_slug?: string, limit?: int, is_active?: bool}>
     */
    public static function homeSections(): array
    {
        $raw = static::getValue('home_sections');
        $decoded = is_string($raw) ? json_decode($raw, true) : $raw;

        if (! is_array($decoded)) {
            $decoded = json_decode((string) static::defaults()['home_sections'], true);
        }

        return is_array($decoded) ? array_values($decoded) : [];
    }

    /**
     * @param  array<string, mixed>  $values
     */
    public static function setMany(array $values): void
    {
        foreach ($values as $key => $value) {
            $storedValue = is_array($value)
                ? json_encode(array_values($value))
                : (is_bool($value) ? ($value ? '1' : '0') : (string) ($value ?? ''));

            static::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $storedValue],
            );
        }

        Cache::forget(self::CACHE_KEY);
    }

    public static function flushCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    public static function mediaUrl(string $key): ?string
    {
        $val = trim((string) static::getValue($key, ''));
        if ($val === '') {
            return null;
        }

        if (str_starts_with($val, 'http://') || str_starts_with($val, 'https://')) {
            return $val;
        }

        $normalized = ltrim($val, '/');
        if (str_starts_with($normalized, 'images/')) {
            return asset($normalized);
        }

        return Storage::disk('public')->url($val);
    }

    public static function whatsappUrl(): string
    {
        $raw = (string) static::getValue('whatsapp', '');
        $digits = preg_replace('/\D+/', '', $raw) ?? '';
        if ($digits === '') {
            return route('order.track');
        }
        if (str_starts_with($digits, '0')) {
            $digits = '88'.$digits;
        }

        $msg = trim((string) static::getValue('whatsapp_message', ''));
        $url = 'https://wa.me/'.$digits;

        return $msg !== '' ? $url.'?text='.urlencode($msg) : $url;
    }
}
