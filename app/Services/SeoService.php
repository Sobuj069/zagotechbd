<?php

namespace App\Services;

use App\Models\Product;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class SeoService
{
    public const string CACHE_SITEMAP_KEY = 'seo_sitemap_xml_v1';

    /**
     * @return array<string, string>
     */
    public function getSettings(): array
    {
        $stored = SiteSetting::allCached();

        $defaults = [
            'seo_home_title' => 'Zagotechbd — Buy Laptops, Smartphones, Monitors & PC Components in Bangladesh',
            'seo_home_description' => 'Shop authentic laptops, flagship smartphones, 4K gaming monitors, studio audio, peripherals, and PC components in Bangladesh with official warranty and 64-district Cash on Delivery.',
            'seo_home_keywords' => 'laptop price in bd, pc builder bangladesh, gaming monitor bd, smartphone bd, computer shop dhaka, zagotechbd',
            'seo_title_suffix' => 'Zagotechbd',
            'seo_default_og_image' => 'images/banners/hero-gaming.jpg',
            'seo_organization_name' => 'Zagotechbd',
            'seo_city' => 'Dhaka',
            'seo_country' => 'BD',
            'seo_price_range' => '৳500 - ৳300000',
            'seo_schema_enabled' => '1',
            'seo_google_verification' => '',
            'seo_bing_verification' => '',
            'seo_facebook_domain_verification' => '',
            'seo_ga4_id' => '',
            'seo_gtm_id' => '',
            'seo_fb_pixel_id' => '',
            'seo_robots_txt' => $this->defaultRobotsTxt(),
        ];

        $merged = [];
        foreach ($defaults as $key => $fallback) {
            $val = $stored[$key] ?? null;
            $merged[$key] = ($val !== null && $val !== '') ? (string) $val : (string) $fallback;
        }

        return $merged;
    }

    public function clearCache(): void
    {
        SiteSetting::flushCache();
        Cache::forget(self::CACHE_SITEMAP_KEY);
    }

    public function defaultRobotsTxt(): string
    {
        $sitemapUrl = rtrim(url('/'), '/').'/sitemap.xml';

        return implode("\n", [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /admin/*',
            'Disallow: /cart',
            'Disallow: /checkout',
            'Disallow: /deploy/*',
            '',
            'Sitemap: '.$sitemapUrl,
        ]);
    }

    public function absoluteAssetUrl(?string $path): string
    {
        $candidate = trim((string) ($path ?: 'images/banners/hero-gaming.jpg'));

        if (str_starts_with($candidate, 'http://') || str_starts_with($candidate, 'https://')) {
            return $candidate;
        }

        return asset(ltrim($candidate, '/'));
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function buildGlobalSchemas(): array
    {
        $settings = $this->getSettings();
        if ($settings['seo_schema_enabled'] !== '1') {
            return [];
        }

        $baseUrl = rtrim(url('/'), '/');

        return [
            [
                '@context' => 'https://schema.org',
                '@type' => 'Store',
                '@id' => $baseUrl.'/#store',
                'name' => $settings['seo_organization_name'],
                'url' => $baseUrl,
                'image' => $this->absoluteAssetUrl($settings['seo_default_og_image']),
                'description' => $settings['seo_home_description'],
                'telephone' => (string) SiteSetting::getValue('hotline', '09612-000810'),
                'email' => (string) SiteSetting::getValue('support_email', 'support@zagotechbd.com'),
                'priceRange' => $settings['seo_price_range'],
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => (string) SiteSetting::getValue('head_office', 'Dhaka, Bangladesh'),
                    'addressLocality' => $settings['seo_city'],
                    'addressCountry' => $settings['seo_country'],
                ],
            ],
            [
                '@context' => 'https://schema.org',
                '@type' => 'WebSite',
                '@id' => $baseUrl.'/#website',
                'name' => $settings['seo_organization_name'],
                'url' => $baseUrl,
                'potentialAction' => [
                    '@type' => 'SearchAction',
                    'target' => $baseUrl.'/shop?q={search_term_string}',
                    'query-input' => 'required name=search_term_string',
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function forProduct(Product $product): array
    {
        $settings = $this->getSettings();
        $price = number_format((float) $product->price, 0);
        $title = $product->meta_title ?: "{$product->name} — Tk {$price} | {$settings['seo_title_suffix']}";
        $description = Str::limit(trim(strip_tags((string) ($product->meta_description ?: $product->short_description ?: $product->description ?: $title))), 160);
        $schemas = $this->buildGlobalSchemas();

        if ($settings['seo_schema_enabled'] === '1') {
            $productSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'Product',
                'name' => $product->name,
                'image' => $product->galleryUrls(),
                'description' => $description,
                'sku' => $product->sku,
                'brand' => [
                    '@type' => 'Brand',
                    'name' => $product->brand?->name ?? $settings['seo_organization_name'],
                ],
                'offers' => [
                    '@type' => 'Offer',
                    'url' => route('product.show', $product),
                    'priceCurrency' => 'BDT',
                    'price' => number_format((float) $product->price, 2, '.', ''),
                    'availability' => $product->stock > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
                ],
            ];

            $approvedReviews = $product->relationLoaded('approvedReviews') ? $product->approvedReviews : $product->approvedReviews()->get();
            if ($approvedReviews->count() > 0) {
                $productSchema['aggregateRating'] = [
                    '@type' => 'AggregateRating',
                    'ratingValue' => number_format((float) $approvedReviews->avg('rating'), 1, '.', ''),
                    'reviewCount' => $approvedReviews->count(),
                    'bestRating' => '5',
                    'worstRating' => '1',
                ];
            }

            $schemas[] = $productSchema;
        }

        return [
            'title' => $title,
            'description' => $description,
            'keywords' => $product->meta_keywords ?: $settings['seo_home_keywords'],
            'canonical' => route('product.show', $product),
            'og_image' => $product->thumbnailUrl() ?: $this->absoluteAssetUrl($settings['seo_default_og_image']),
            'schemas' => $schemas,
        ];
    }
}
