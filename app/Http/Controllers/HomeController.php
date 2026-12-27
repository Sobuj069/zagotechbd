<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Branch;
use App\Models\Brand;
use App\Models\Category;
use App\Models\HomeSection;
use App\Models\Product;
use App\Models\SiteSetting;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->active()
            ->withCount(['products' => fn ($query) => $query->active()])
            ->orderBy('sort_order')
            ->get();

        $collectionProducts = Product::query()
            ->active()
            ->with(['category', 'brand'])
            ->orderByDesc('is_featured')
            ->latest()
            ->limit(12)
            ->get();

        $brands = Brand::query()
            ->active()
            ->orderBy('name')
            ->get();

        $heroBanners = Schema::hasTable('banners')
            ? Banner::query()->active()->where('placement', 'hero_slider')->orderBy('sort_order')->get()
            : collect();

        $promoBanners = Schema::hasTable('banners')
            ? Banner::query()->active()->where('placement', 'promo_right')->orderBy('sort_order')->limit(2)->get()
            : collect();

        $branches = Schema::hasTable('branches')
            ? Branch::query()->active()->orderBy('sort_order')->get()
            : collect();

        $dynamicRows = $this->resolveDynamicRows();

        return view('storefront.home', [
            'categories' => $categories,
            'collectionProducts' => $collectionProducts,
            'dynamicRows' => $dynamicRows,
            'brands' => $brands,
            'heroBanners' => $heroBanners,
            'promoBanners' => $promoBanners,
            'branches' => $branches,
            'settings' => SiteSetting::allCached(),
            'uspItems' => SiteSetting::uspItems(),
        ]);
    }

    /**
     * Build dynamic homepage product rows configured in Admin → Site Settings.
     *
     * @return array<int, array{title: string, type: string, url: string, products: Collection<int, Product>}>
     */
    private function resolveDynamicRows(): array
    {
        if (Schema::hasTable('home_sections')) {
            $sections = HomeSection::query()
                ->active()
                ->ordered()
                ->with(['products' => fn ($query) => $query->active()->with(['category', 'brand'])])
                ->get();

            if ($sections->isNotEmpty()) {
                $rows = [];
                foreach ($sections as $section) {
                    $products = $section->resolveProducts();
                    if ($products->isNotEmpty()) {
                        $rows[] = [
                            'title' => $section->title,
                            'type' => $section->type,
                            'url' => $section->viewAllUrl(),
                            'products' => $products,
                        ];
                    }
                }

                return $rows;
            }
        }

        $configs = SiteSetting::homeSections();
        $rows = [];

        foreach ($configs as $cfg) {
            $active = in_array($cfg['is_active'] ?? true, [true, 1, '1', 'true'], true);
            if (! $active) {
                continue;
            }

            $title = trim((string) ($cfg['title'] ?? ''));
            $type = (string) ($cfg['type'] ?? 'featured');
            $slug = trim((string) ($cfg['category_slug'] ?? ''));
            $limit = max(2, min(24, (int) ($cfg['limit'] ?? 6)));

            if ($title === '') {
                continue;
            }

            $query = Product::query()->active()->with(['category', 'brand']);
            $url = route('shop.index');

            switch ($type) {
                case 'best_selling':
                    $soldIds = Schema::hasTable('order_items')
                        ? DB::table('order_items')
                            ->select('product_id', DB::raw('SUM(quantity) as total_qty'))
                            ->whereNotNull('product_id')
                            ->groupBy('product_id')
                            ->orderByDesc('total_qty')
                            ->limit($limit)
                            ->pluck('product_id')
                            ->all()
                        : [];

                    if ($soldIds !== []) {
                        $products = Product::query()
                            ->active()
                            ->with(['category', 'brand'])
                            ->whereIn('id', $soldIds)
                            ->get()
                            ->sortBy(fn (Product $p): int => array_search($p->id, $soldIds, true) ?: 999)
                            ->values();
                    } else {
                        $products = $query->orderByDesc('is_featured')->latest()->limit($limit)->get();
                    }
                    $url = route('shop.index', ['sort' => 'featured']);
                    break;

                case 'discounted':
                    $products = $query
                        ->whereNotNull('compare_price')
                        ->whereColumn('compare_price', '>', 'price')
                        ->latest()
                        ->limit($limit)
                        ->get();
                    $url = route('shop.index', ['sort' => 'price_asc']);
                    break;

                case 'top_rated':
                    $products = Schema::hasTable('product_reviews')
                        ? $query->withCount(['approvedReviews'])->orderByDesc('approved_reviews_count')->orderByDesc('is_featured')->limit($limit)->get()
                        : $query->orderByDesc('is_featured')->limit($limit)->get();
                    $url = route('shop.index', ['sort' => 'featured']);
                    break;

                case 'category':
                    if ($slug !== '') {
                        $query->whereHas('category', fn ($q) => $q->where('slug', $slug));
                        $url = route('shop.index', ['category' => $slug]);
                    }
                    $products = $query->latest()->limit($limit)->get();
                    break;

                case 'latest':
                    $products = $query->latest()->limit($limit)->get();
                    $url = route('shop.index', ['sort' => 'latest']);
                    break;

                default:
                    $products = $query->orderByDesc('is_featured')->latest()->limit($limit)->get();
                    $url = route('shop.index', ['sort' => 'featured']);
                    break;
            }

            if ($products->isNotEmpty()) {
                $rows[] = [
                    'title' => $title,
                    'type' => $type,
                    'url' => $url,
                    'products' => $products,
                ];
            }
        }

        return $rows;
    }
}
