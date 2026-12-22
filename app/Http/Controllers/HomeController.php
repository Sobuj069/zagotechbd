<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Branch;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\SiteSetting;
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

        return view('storefront.home', [
            'categories' => $categories,
            'collectionProducts' => $collectionProducts,
            'brands' => $brands,
            'heroBanners' => $heroBanners,
            'promoBanners' => $promoBanners,
            'branches' => $branches,
            'settings' => SiteSetting::allCached(),
            'uspItems' => SiteSetting::uspItems(),
        ]);
    }
}
