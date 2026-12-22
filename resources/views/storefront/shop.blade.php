@extends('layouts.storefront')

@section('title', ($currentCategory ? $currentCategory->name.' in Bangladesh' : 'Shop All Tech').' — Zagotechbd')

@section('content')
    <div class="max-w-[1380px] mx-auto px-3 sm:px-5 py-5">
        {{-- Breadcrumb & Category Banner Bar --}}
        <div class="bg-white rounded border border-neutral-200 p-4 sm:p-5 mb-4">
            <nav class="text-xs text-neutral-500 flex flex-wrap items-center gap-1.5 mb-2">
                <a href="{{ route('home') }}" class="hover:text-[#72BF44]">Home</a>
                <span>/</span>
                <a href="{{ route('shop.index') }}" class="hover:text-[#72BF44]">Shop</a>
                @if($currentCategory)
                    <span>/</span>
                    <span class="text-neutral-900 font-semibold">{{ $currentCategory->name }}</span>
                @endif
            </nav>

            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-neutral-900">
                        {{ $currentCategory ? $currentCategory->name.' in Bangladesh' : 'All Tech Products in Bangladesh' }}
                    </h1>
                    @if($search)
                        <p class="text-xs text-neutral-600 mt-1">Search results for &ldquo;<strong>{{ $search }}</strong>&rdquo;</p>
                    @endif
                </div>
                <p class="text-xs font-medium text-neutral-500">
                    {{ $products->total() }} {{ \Illuminate\Support\Str::plural('model', $products->total()) }} available
                </p>
            </div>

            {{-- Quick Category Pill Tabs --}}
            <div class="mt-4 flex items-center gap-2 overflow-x-auto no-scrollbar pb-0.5">
                <a href="{{ route('shop.index') }}" class="px-3.5 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap border transition {{ ! $activeCategory ? 'bg-[#72BF44] border-[#72BF44] text-white' : 'bg-white border-neutral-300 text-neutral-700 hover:border-[#72BF44] hover:text-[#5EA632]' }}">
                    All Products
                </a>
                @foreach($categories as $catTab)
                    <a href="{{ route('shop.index', ['category' => $catTab->slug]) }}" class="px-3.5 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap border transition {{ $activeCategory === $catTab->slug ? 'bg-[#72BF44] border-[#72BF44] text-white' : 'bg-white border-neutral-300 text-neutral-700 hover:border-[#72BF44] hover:text-[#5EA632]' }}">
                        {{ $catTab->name }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
            {{-- Left 260px Filter Sidebar (Ryans / Stitch Style Stacked Accordion Cards) --}}
            <aside class="lg:col-span-3 space-y-3">
                <form method="GET" action="{{ route('shop.index') }}" class="space-y-3">
                    @if($search)
                        <input type="hidden" name="q" value="{{ $search }}">
                    @endif
                    @if($sort && $sort !== 'latest')
                        <input type="hidden" name="sort" value="{{ $sort }}">
                    @endif

                    {{-- Price Range Card --}}
                    <div class="bg-white rounded border border-neutral-200 p-4">
                        <h2 class="text-sm font-bold text-neutral-900 pb-2.5 mb-3 border-b border-neutral-100">Price Range (Tk)</h2>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label for="min_price" class="block text-[11px] text-neutral-500 mb-1">Min (Tk)</label>
                                <input id="min_price" type="number" name="min_price" value="{{ $minPrice !== null ? (int) $minPrice : '' }}" placeholder="0" min="0" class="w-full h-8 px-2.5 rounded border border-neutral-300 text-xs text-neutral-900 focus:outline-none focus:border-[#72BF44]">
                            </div>
                            <div>
                                <label for="max_price" class="block text-[11px] text-neutral-500 mb-1">Max (Tk)</label>
                                <input id="max_price" type="number" name="max_price" value="{{ $maxPrice !== null ? (int) $maxPrice : '' }}" placeholder="300000" min="0" class="w-full h-8 px-2.5 rounded border border-neutral-300 text-xs text-neutral-900 focus:outline-none focus:border-[#72BF44]">
                            </div>
                        </div>
                        <button type="submit" class="mt-3 w-full h-8 rounded bg-[#72BF44] hover:bg-[#5EA632] text-white text-xs font-bold transition cursor-pointer">
                            Apply
                        </button>
                    </div>

                    {{-- Availability Card --}}
                    <div class="bg-white rounded border border-neutral-200 p-4">
                        <h2 class="text-sm font-bold text-neutral-900 pb-2.5 mb-3 border-b border-neutral-100">Availability</h2>
                        <label class="flex items-center gap-2 text-xs text-neutral-700 cursor-pointer">
                            <input type="checkbox" name="in_stock" value="1" @checked(request()->boolean('in_stock')) class="rounded accent-[#72BF44]">
                            <span>In Stock Only</span>
                        </label>
                    </div>

                    {{-- Categories Card --}}
                    <div class="bg-white rounded border border-neutral-200 p-4">
                        <h2 class="text-sm font-bold text-neutral-900 pb-2.5 mb-3 border-b border-neutral-100">Category</h2>
                        <div class="space-y-2 text-xs">
                            <label class="flex items-center justify-between cursor-pointer text-neutral-700">
                                <span class="flex items-center gap-2">
                                    <input type="radio" name="category" value="" @checked(! $activeCategory) class="accent-[#72BF44]">
                                    <span>All Categories</span>
                                </span>
                            </label>
                            @foreach($categories as $category)
                                <label class="flex items-center justify-between cursor-pointer text-neutral-700">
                                    <span class="flex items-center gap-2">
                                        <input type="radio" name="category" value="{{ $category->slug }}" @checked($activeCategory === $category->slug) class="accent-[#72BF44]">
                                        <span>{{ $category->name }}</span>
                                    </span>
                                    <span class="text-neutral-400">({{ $category->products_count }})</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Brands Card --}}
                    <div class="bg-white rounded border border-neutral-200 p-4">
                        <h2 class="text-sm font-bold text-neutral-900 pb-2.5 mb-3 border-b border-neutral-100">Brand</h2>
                        <div class="space-y-2 text-xs">
                            @foreach($brands as $brand)
                                <label class="flex items-center justify-between cursor-pointer text-neutral-700">
                                    <span class="flex items-center gap-2">
                                        <input type="checkbox" name="brands[]" value="{{ $brand->slug }}" @checked(in_array($brand->slug, $selectedBrands, true)) class="rounded accent-[#72BF44]">
                                        <span>{{ $brand->name }}</span>
                                    </span>
                                    <span class="text-neutral-400">({{ $brand->products_count }})</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex gap-2">
                        <button type="submit" class="flex-1 h-9 rounded bg-[#72BF44] hover:bg-[#5EA632] text-white text-xs font-bold transition cursor-pointer">
                            Filter Products
                        </button>
                        <a href="{{ route('shop.index') }}" class="h-9 px-4 rounded border border-neutral-300 bg-white text-neutral-700 hover:bg-neutral-100 text-xs font-semibold flex items-center justify-center">
                            Reset
                        </a>
                    </div>
                </form>
            </aside>

            {{-- Right Product Listing Area --}}
            <div class="lg:col-span-9 space-y-4">
                {{-- Toolbar --}}
                <div class="bg-white rounded border border-neutral-200 px-4 py-2.5 flex flex-wrap items-center justify-between gap-3">
                    <p class="text-xs text-neutral-600">
                        @if($products->total() > 0)
                            Showing <strong>{{ $products->firstItem() }}&ndash;{{ $products->lastItem() }}</strong> of <strong>{{ $products->total() }}</strong> products
                        @else
                            Showing <strong>0</strong> products
                        @endif
                    </p>

                    <form method="GET" action="{{ route('shop.index') }}" class="flex flex-wrap items-center gap-3 text-xs">
                        @if($search)<input type="hidden" name="q" value="{{ $search }}">@endif
                        @if($activeCategory)<input type="hidden" name="category" value="{{ $activeCategory }}">@endif
                        @foreach($selectedBrands as $b)<input type="hidden" name="brands[]" value="{{ $b }}">@endforeach
                        @if($minPrice !== null)<input type="hidden" name="min_price" value="{{ $minPrice }}">@endif
                        @if($maxPrice !== null)<input type="hidden" name="max_price" value="{{ $maxPrice }}">@endif
                        @if(request()->boolean('in_stock'))<input type="hidden" name="in_stock" value="1">@endif

                        <label class="flex items-center gap-1.5 text-neutral-600">
                            <span>Sort By:</span>
                            <select name="sort" onchange="this.form.submit()" class="h-8 rounded border border-neutral-300 bg-white px-2.5 text-xs font-medium text-neutral-900 focus:outline-none focus:border-[#72BF44]">
                                <option value="latest" @selected($sort === 'latest')>Latest</option>
                                <option value="featured" @selected($sort === 'featured')>Featured</option>
                                <option value="price_asc" @selected($sort === 'price_asc')>Price: Low to High</option>
                                <option value="price_desc" @selected($sort === 'price_desc')>Price: High to Low</option>
                            </select>
                        </label>

                        <label class="flex items-center gap-1.5 text-neutral-600">
                            <span>Show:</span>
                            <select name="per_page" onchange="this.form.submit()" class="h-8 rounded border border-neutral-300 bg-white px-2 text-xs font-medium text-neutral-900 focus:outline-none focus:border-[#72BF44]">
                                @foreach([12, 24, 36] as $size)
                                    <option value="{{ $size }}" @selected($perPage === $size)>{{ $size }}</option>
                                @endforeach
                            </select>
                        </label>
                    </form>
                </div>

                @if($products->isEmpty())
                    <div class="bg-white rounded border border-neutral-200 p-12 text-center">
                        <h2 class="text-lg font-bold text-neutral-900">No products matched your filters</h2>
                        <p class="text-xs text-neutral-500 mt-1">Try broadening your price range, clearing brand filters, or searching another keyword.</p>
                        <a href="{{ route('shop.index') }}" class="inline-flex mt-4 px-5 py-2 rounded bg-[#72BF44] hover:bg-[#5EA632] text-white text-xs font-bold transition">
                            Clear All Filters
                        </a>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-3.5">
                        @foreach($products as $product)
                            <x-product-card :product="$product" variant="catalog" />
                        @endforeach
                    </div>

                    <div class="pt-2">
                        {{ $products->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
