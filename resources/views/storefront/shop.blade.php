@extends('layouts.storefront')

@section('title', 'Shop All Tech — New Tech')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-bold tracking-tight text-slate-900">Tech Catalog</h1>
                <p class="text-sm text-slate-500 mt-1">
                    Showing {{ $products->total() }} {{ Str::plural('product', $products->total()) }}
                    @if($search)
                        for &ldquo;{{ $search }}&rdquo;
                    @endif
                </p>
            </div>

            <form method="GET" action="{{ route('shop.index') }}" class="flex items-center gap-3">
                @if($search)
                    <input type="hidden" name="q" value="{{ $search }}">
                @endif
                @if($activeCategory)
                    <input type="hidden" name="category" value="{{ $activeCategory }}">
                @endif
                @if($activeBrand)
                    <input type="hidden" name="brand" value="{{ $activeBrand }}">
                @endif
                <label for="sort" class="text-xs font-medium text-slate-500">Sort by</label>
                <select id="sort" name="sort" onchange="this.form.submit()" class="h-10 rounded-xl border border-slate-200 bg-white px-3 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="latest" @selected($sort === 'latest')>Latest</option>
                    <option value="featured" @selected($sort === 'featured')>Featured</option>
                    <option value="price_asc" @selected($sort === 'price_asc')>Price: Low to High</option>
                    <option value="price_desc" @selected($sort === 'price_desc')>Price: High to Low</option>
                </select>
            </form>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <aside class="lg:col-span-3 space-y-6">
                <form method="GET" action="{{ route('shop.index') }}" class="bg-white rounded-2xl border border-slate-200 p-5 space-y-6">
                    <div>
                        <label for="q" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">Search</label>
                        <input id="q" type="search" name="q" value="{{ $search }}" placeholder="Product name or SKU..." class="w-full h-10 px-3 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white">
                    </div>

                    <div>
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2.5">Categories</h3>
                        <div class="space-y-1.5">
                            <label class="flex items-center justify-between text-sm cursor-pointer">
                                <span class="flex items-center gap-2">
                                    <input type="radio" name="category" value="" @checked(! $activeCategory) class="accent-indigo-600">
                                    <span>All Categories</span>
                                </span>
                            </label>
                            @foreach($categories as $category)
                                <label class="flex items-center justify-between text-sm cursor-pointer">
                                    <span class="flex items-center gap-2">
                                        <input type="radio" name="category" value="{{ $category->slug }}" @checked($activeCategory === $category->slug) class="accent-indigo-600">
                                        <span>{{ $category->name }}</span>
                                    </span>
                                    <span class="text-xs text-slate-400">{{ $category->products_count }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2.5">Brands</h3>
                        <select name="brand" class="w-full h-10 rounded-xl border border-slate-200 bg-slate-50 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="">All Brands</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->slug }}" @selected($activeBrand === $brand->slug)>{{ $brand->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <label class="flex items-center gap-2 text-sm cursor-pointer">
                        <input type="checkbox" name="in_stock" value="1" @checked(request()->boolean('in_stock')) class="rounded accent-indigo-600">
                        <span>In stock only</span>
                    </label>

                    <div class="flex gap-2 pt-2">
                        <button type="submit" class="flex-1 h-10 rounded-xl bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition cursor-pointer">Apply</button>
                        <a href="{{ route('shop.index') }}" class="h-10 px-4 rounded-xl border border-slate-200 text-sm font-medium text-slate-600 hover:bg-slate-50 flex items-center">Reset</a>
                    </div>
                </form>
            </aside>

            <div class="lg:col-span-9">
                @if($products->isEmpty())
                    <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center">
                        <h2 class="text-lg font-bold text-slate-900">No products found</h2>
                        <p class="text-sm text-slate-500 mt-1">Try adjusting your search query or clearing filters.</p>
                        <a href="{{ route('shop.index') }}" class="inline-flex mt-5 px-5 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition">Clear Filters</a>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                        @foreach($products as $product)
                            <x-product-card :product="$product" />
                        @endforeach
                    </div>

                    <div class="mt-8">
                        {{ $products->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
