<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Services\AnalyticsService;
use App\Services\SeoService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::query()
            ->active()
            ->with(['category', 'brand']);

        if ($search = trim((string) $request->string('q'))) {
            $query->where(function ($subQuery) use ($search): void {
                $subQuery
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%");
            });
        }

        if ($categorySlug = (string) $request->string('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }

        $selectedBrands = array_values(array_filter(
            (array) $request->input('brands', $request->filled('brand') ? [(string) $request->string('brand')] : [])
        ));

        if ($selectedBrands !== []) {
            $query->whereHas('brand', fn ($q) => $q->whereIn('slug', $selectedBrands));
        }

        $minPrice = $request->filled('min_price') ? max(0, (float) $request->input('min_price')) : null;
        $maxPrice = $request->filled('max_price') ? max(0, (float) $request->input('max_price')) : null;

        if ($minPrice !== null) {
            $query->where('price', '>=', $minPrice);
        }

        if ($maxPrice !== null && $maxPrice > 0) {
            $query->where('price', '<=', $maxPrice);
        }

        if ($request->boolean('in_stock')) {
            $query->where('stock', '>', 0);
        }

        $sort = (string) $request->string('sort', 'latest');
        match ($sort) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'featured' => $query->orderByDesc('is_featured')->latest(),
            default => $query->latest(),
        };

        $perPage = in_array((int) $request->input('per_page', 12), [12, 24, 36], true)
            ? (int) $request->input('per_page', 12)
            : 12;

        $products = $query->paginate($perPage)->withQueryString();

        $categories = Category::query()
            ->active()
            ->withCount(['products' => fn ($q) => $q->active()])
            ->orderBy('sort_order')
            ->get();

        $brands = Brand::query()
            ->active()
            ->withCount(['products' => fn ($q) => $q->active()])
            ->orderBy('name')
            ->get();

        $currentCategory = $categorySlug
            ? $categories->firstWhere('slug', $categorySlug)
            : null;

        return view('storefront.shop', [
            'products' => $products,
            'categories' => $categories,
            'brands' => $brands,
            'currentCategory' => $currentCategory,
            'activeCategory' => $categorySlug,
            'selectedBrands' => $selectedBrands,
            'minPrice' => $minPrice,
            'maxPrice' => $maxPrice,
            'search' => $search,
            'sort' => $sort,
            'perPage' => $perPage,
        ]);
    }

    public function show(Request $request, Product $product): View
    {
        abort_unless($product->is_active, 404);

        $product->load(['category', 'brand', 'approvedReviews']);
        app(AnalyticsService::class)->recordProductView($request, $product);

        $relatedProducts = Product::query()
            ->active()
            ->with(['category', 'brand'])
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->latest()
            ->limit(5)
            ->get();

        if ($relatedProducts->count() < 5) {
            $extra = Product::query()
                ->active()
                ->with(['category', 'brand'])
                ->whereKeyNot($product->id)
                ->whereNotIn('id', $relatedProducts->pluck('id'))
                ->latest()
                ->limit(5 - $relatedProducts->count())
                ->get();

            $relatedProducts = $relatedProducts->concat($extra);
        }

        return view('storefront.product', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
            'seo' => app(SeoService::class)->forProduct($product),
        ]);
    }
}
