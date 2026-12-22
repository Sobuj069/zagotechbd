<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Services\SeoService;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    public function __construct(protected SeoService $seoService) {}

    public function index(): Response
    {
        $xml = Cache::remember(SeoService::CACHE_SITEMAP_KEY, 3600, function (): string {
            $categories = Category::query()->active()->orderBy('sort_order')->get();
            $products = Product::query()->active()->latest('updated_at')->get();

            $urls = [
                ['loc' => route('home'), 'lastmod' => now()->toAtomString(), 'changefreq' => 'daily', 'priority' => '1.0'],
                ['loc' => route('shop.index'), 'lastmod' => now()->toAtomString(), 'changefreq' => 'daily', 'priority' => '0.9'],
                ['loc' => route('pc-builder.index'), 'lastmod' => now()->toAtomString(), 'changefreq' => 'weekly', 'priority' => '0.7'],
            ];

            foreach ($categories as $category) {
                $urls[] = [
                    'loc' => route('shop.index', ['category' => $category->slug]),
                    'lastmod' => ($category->updated_at ?? now())->toAtomString(),
                    'changefreq' => 'daily',
                    'priority' => '0.8',
                ];
            }

            foreach ($products as $product) {
                $urls[] = [
                    'loc' => route('product.show', $product),
                    'lastmod' => ($product->updated_at ?? now())->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ];
            }

            return view('seo.sitemap', ['urls' => $urls])->render();
        });

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(): Response
    {
        $settings = $this->seoService->getSettings();

        return response($settings['seo_robots_txt'], 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
