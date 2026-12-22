<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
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

        $featuredProducts = Product::query()
            ->active()
            ->featured()
            ->with(['category', 'brand'])
            ->latest()
            ->limit(6)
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

        return view('storefront.home', [
            'categories' => $categories,
            'featuredProducts' => $featuredProducts,
            'collectionProducts' => $collectionProducts,
            'brands' => $brands,
        ]);
    }
}
