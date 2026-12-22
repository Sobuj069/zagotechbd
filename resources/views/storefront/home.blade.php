@extends('layouts.storefront')

@section('title', 'New Tech — Premium Tech & Gadgets Store')

@section('content')
    <section class="relative overflow-hidden bg-slate-950 text-white">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(99,102,241,0.35),transparent_48%),radial-gradient(circle_at_bottom_left,rgba(6,182,212,0.22),transparent_45%)]"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-7">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-500/20 border border-indigo-400/30 text-indigo-200 text-xs font-semibold mb-5">
                    <span class="w-1.5 h-1.5 rounded-full bg-cyan-400"></span>
                    Official Warranty • Express Delivery Across Bangladesh
                </span>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight leading-[1.08]">
                    Upgrade Your Setup With <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-cyan-300">Next-Gen Tech</span>
                </h1>
                <p class="mt-5 text-base sm:text-lg text-slate-300 max-w-xl leading-relaxed">
                    Discover flagship laptops, smartphones, 4K monitors, studio audio, mechanical gear, and high-performance PC components — curated for builders and creators.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('shop.index') }}" class="px-6 py-3 rounded-xl bg-indigo-600 text-white font-semibold text-sm hover:bg-indigo-500 transition shadow-lg shadow-indigo-600/30">
                        Explore All Products
                    </a>
                    <a href="{{ route('shop.index', ['sort' => 'featured']) }}" class="px-6 py-3 rounded-xl bg-white/10 border border-white/15 text-white font-semibold text-sm hover:bg-white/20 transition">
                        Featured Deals
                    </a>
                </div>
                <dl class="mt-10 grid grid-cols-3 gap-6 max-w-md border-t border-white/10 pt-6">
                    <div>
                        <dt class="text-xs text-slate-400">Products</dt>
                        <dd class="text-2xl font-bold text-white">{{ $categories->sum('products_count') }}+</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-400">Top Brands</dt>
                        <dd class="text-2xl font-bold text-white">{{ $brands->count() }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-400">Support</dt>
                        <dd class="text-2xl font-bold text-white">24/7</dd>
                    </div>
                </dl>
            </div>

            <div class="lg:col-span-5">
                @php $spotlight = $featuredProducts->first(); @endphp
                @if($spotlight)
                    <a href="{{ route('product.show', $spotlight) }}" class="block rounded-3xl bg-white/10 border border-white/15 backdrop-blur p-6 hover:border-indigo-400/60 transition group">
                        <div class="flex items-center justify-between text-xs text-indigo-200 mb-4">
                            <span class="uppercase tracking-wider font-semibold">Spotlight Drop</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-cyan-400/20 text-cyan-200">{{ $spotlight->brand?->name }}</span>
                        </div>
                        <div class="aspect-[16/10] rounded-2xl bg-slate-900/70 flex flex-col items-center justify-center text-indigo-300 group-hover:text-cyan-300 transition">
                            @if($spotlight->thumbnailUrl())
                                <img src="{{ $spotlight->thumbnailUrl() }}" alt="{{ $spotlight->name }}" class="w-full h-full object-cover rounded-2xl">
                            @else
                                <svg class="w-20 h-20" fill="none" stroke="currentColor" stroke-width="1.3" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h14a2 2 0 012 2v10H3V5zm-1 10h20l-1.5 3.5a1 1 0 01-.92.6H4.42a1 1 0 01-.92-.6L2 15z"/>
                                </svg>
                                <span class="mt-2 text-xs text-slate-400">{{ $spotlight->sku }}</span>
                            @endif
                        </div>
                        <h2 class="mt-5 text-xl font-bold text-white leading-snug">{{ $spotlight->name }}</h2>
                        <p class="mt-1.5 text-sm text-slate-300 line-clamp-2">{{ $spotlight->short_description }}</p>
                        <div class="mt-5 flex items-center justify-between">
                            <div>
                                <span class="text-2xl font-bold text-white">৳{{ number_format((float) $spotlight->price, 0) }}</span>
                                @if($spotlight->compare_price)
                                    <span class="ml-2 text-sm text-slate-400 line-through">৳{{ number_format((float) $spotlight->compare_price, 0) }}</span>
                                @endif
                            </div>
                            <span class="text-sm font-semibold text-cyan-300 group-hover:translate-x-1 transition">View &rarr;</span>
                        </div>
                    </a>
                @endif
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-14">
        <div class="flex items-end justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-900">Browse by Category</h2>
                <p class="text-sm text-slate-500 mt-1">Jump straight to the hardware you need</p>
            </div>
            <a href="{{ route('shop.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700">View all &rarr;</a>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
            @foreach($categories as $category)
                <a href="{{ route('shop.index', ['category' => $category->slug]) }}" class="bg-white rounded-2xl border border-slate-200 p-4 hover:border-indigo-400 hover:shadow-md transition text-center group">
                    <div class="w-11 h-11 mx-auto rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center group-hover:bg-indigo-600 group-hover:text-white transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                        </svg>
                    </div>
                    <h3 class="mt-3 font-semibold text-sm text-slate-900">{{ $category->name }}</h3>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $category->products_count }} items</p>
                </a>
            @endforeach
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16">
        <div class="flex items-end justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-900">Featured Gear</h2>
                <p class="text-sm text-slate-500 mt-1">Top-rated picks chosen by our team</p>
            </div>
            <a href="{{ route('shop.index', ['sort' => 'featured']) }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700">See all &rarr;</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($featuredProducts as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16">
        <div class="rounded-3xl bg-white border border-slate-200 p-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Shop Official Brands</h2>
                    <p class="text-sm text-slate-500">100% authentic products backed by brand warranty</p>
                </div>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
                @foreach($brands as $brand)
                    <a href="{{ route('shop.index', ['brand' => $brand->slug]) }}" class="h-14 rounded-xl border border-slate-200 bg-slate-50 hover:bg-indigo-50 hover:border-indigo-300 flex items-center justify-center font-bold text-sm tracking-wide text-slate-700 hover:text-indigo-700 transition">
                        {{ $brand->name }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16">
        <div class="flex items-end justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-900">Latest Arrivals</h2>
                <p class="text-sm text-slate-500 mt-1">Freshly stocked hardware ready to ship</p>
            </div>
            <a href="{{ route('shop.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700">Shop all &rarr;</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($latestProducts as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>
@endsection
