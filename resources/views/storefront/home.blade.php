@extends('layouts.storefront')

@section('title', 'Zagotechbd — Trusted Computer & Tech Shop in Bangladesh')

@section('content')
    @php
        $chipGradients = [
            'from-[#FF6B81] to-[#F5576C]',
            'from-[#7B68EE] to-[#5F5BF6]',
            'from-[#36B5E8] to-[#1890FF]',
            'from-[#43D06E] to-[#6DD400]',
            'from-[#F6A623] to-[#E68A1E]',
            'from-[#EC589D] to-[#C850C0]',
        ];
        $heroSlides = $featuredProducts->take(3);
    @endphp

    <div class="max-w-[1380px] mx-auto px-3 sm:px-5 pt-3 space-y-6">
        {{-- 1. Asymmetric 2-Column Hero Grid (~2:1 Split — Ryans Style) --}}
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-3">
            {{-- Left Campaign Hero Banner (8 cols) --}}
            <div class="lg:col-span-8 relative rounded overflow-hidden bg-neutral-950 text-white min-h-[280px] sm:min-h-[360px] flex flex-col justify-between p-6 sm:p-10 shadow-sm">
                <img
                    src="{{ asset('images/banners/hero-gaming.jpg') }}"
                    alt="Winter Tech Fest Gaming Laptops & RTX GPUs"
                    class="absolute inset-0 w-full h-full object-cover object-right"
                >
                <div class="absolute inset-0 bg-gradient-to-r from-black/90 via-black/65 to-black/20 pointer-events-none"></div>

                <div class="relative z-10 max-w-xl my-auto">
                    <span class="inline-block px-2.5 py-1 rounded-[2px] bg-[#72BF44] text-black text-[11px] font-extrabold uppercase tracking-wider mb-3">
                        Winter Tech Fest
                    </span>
                    <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-[1.1] drop-shadow-sm">
                        Up to 20% Off + 0% EMI
                    </h1>
                    <p class="mt-3 text-sm sm:text-base text-neutral-200 leading-relaxed max-w-lg">
                        Flagship Gaming Laptops, Apple Silicon, 4K Monitors &amp; Custom PC Workstations with official warranty and 64-district delivery.
                    </p>
                    <div class="mt-6 flex flex-wrap items-center gap-3">
                        <a href="{{ route('shop.index') }}" class="px-6 py-2.5 rounded bg-[#72BF44] hover:bg-[#5EA632] text-white font-bold text-sm transition shadow-sm">
                            Shop Now
                        </a>
                        <a href="{{ route('pc-builder.index') }}" class="px-5 py-2.5 rounded border border-[#72BF44] bg-black/75 text-[#FFD700] hover:bg-[#72BF44] hover:text-black font-bold text-sm transition">
                            Build Your PC
                        </a>
                    </div>
                </div>

                <div class="relative z-10 mt-6 pt-4 border-t border-white/15 flex items-center justify-between text-xs text-neutral-300">
                    <span class="font-semibold tracking-wider uppercase">Power Up Your Game | Zagotechbd</span>
                    <div class="flex items-center gap-1.5">
                        <span class="w-6 h-1 rounded-full bg-[#72BF44]"></span>
                        <span class="w-4 h-1 rounded-full bg-white/40"></span>
                        <span class="w-4 h-1 rounded-full bg-white/40"></span>
                    </div>
                </div>
            </div>

            {{-- Right 2 Stacked Promo Cards (4 cols) --}}
            <div class="lg:col-span-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-3">
                <a href="{{ route('shop.index', ['sort' => 'featured']) }}" class="group relative rounded overflow-hidden bg-neutral-950 text-white p-5 flex flex-col justify-between min-h-[168px] border border-neutral-800 hover:border-[#72BF44] transition">
                    <img
                        src="{{ asset('images/banners/promo-sale.jpg') }}"
                        alt="12.12 Super Tech Sale"
                        class="absolute inset-0 w-full h-full object-cover object-right group-hover:scale-105 transition duration-500"
                    >
                    <div class="absolute inset-0 bg-gradient-to-r from-black/90 via-black/70 to-black/20 pointer-events-none"></div>
                    <div class="relative z-10 max-w-[72%]">
                        <span class="inline-block px-2 py-0.5 rounded-[2px] bg-[#FFD700] text-black text-[10px] font-extrabold uppercase tracking-wider">
                            12.12 Super Tech Sale
                        </span>
                        <h2 class="mt-2.5 text-xl font-extrabold leading-tight group-hover:text-[#72BF44] transition">
                            Free Express Delivery in Dhaka
                        </h2>
                        <p class="mt-1 text-xs text-neutral-200">On all tech orders over Tk 50,000</p>
                    </div>
                    <span class="relative z-10 mt-3 inline-flex items-center gap-1 text-xs font-bold text-[#72BF44]">
                        Shop Deals &rarr;
                    </span>
                </a>

                <a href="{{ route('shop.index', ['category' => 'monitors']) }}" class="group relative rounded overflow-hidden bg-neutral-950 text-white p-5 flex flex-col justify-between min-h-[168px] border border-neutral-800 hover:border-[#72BF44] transition">
                    <img
                        src="{{ asset('images/banners/promo-monitor.jpg') }}"
                        alt="4K Monitors & Smart Gadgets"
                        class="absolute inset-0 w-full h-full object-cover object-right group-hover:scale-105 transition duration-500"
                    >
                    <div class="absolute inset-0 bg-gradient-to-r from-black/90 via-black/70 to-black/20 pointer-events-none"></div>
                    <div class="relative z-10 max-w-[72%]">
                        <span class="inline-block px-2 py-0.5 rounded-[2px] bg-[#72BF44] text-black text-[10px] font-extrabold uppercase tracking-wider">
                            Spotlight Deal
                        </span>
                        <h2 class="mt-2.5 text-xl font-extrabold leading-tight group-hover:text-[#72BF44] transition">
                            4K Monitors &amp; Smart Gadgets
                        </h2>
                        <p class="mt-1 text-xs text-neutral-200">240Hz Gaming Displays, ProArt 4K &amp; Studio Audio</p>
                    </div>
                    <span class="relative z-10 mt-3 inline-flex items-center gap-1 text-xs font-bold text-[#FFD700]">
                        Explore Monitors &rarr;
                    </span>
                </a>
            </div>
        </section>

        {{-- 2. Trust / USP Inline Bar --}}
        <section class="bg-white rounded border border-neutral-200 px-4 py-3 grid grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 lg:divide-x divide-neutral-200">
            <div class="flex items-center justify-center gap-2.5 py-2 px-3">
                <svg class="w-5 h-5 text-[#3EC327] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                </svg>
                <span class="text-xs sm:text-[13px] font-bold text-[#AD7A2A]">0% EMI</span>
            </div>
            <div class="flex items-center justify-center gap-2.5 py-2 px-3">
                <svg class="w-5 h-5 text-[#3EC327] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="text-xs sm:text-[13px] font-bold text-[#AD7A2A]">24/7 Online Support</span>
            </div>
            <div class="flex items-center justify-center gap-2.5 py-2 px-3">
                <svg class="w-5 h-5 text-[#3EC327] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
                <span class="text-xs sm:text-[13px] font-bold text-[#AD7A2A]">No charge on card payment</span>
            </div>
            <div class="flex items-center justify-center gap-2.5 py-2 px-3">
                <svg class="w-5 h-5 text-[#3EC327] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                </svg>
                <span class="text-xs sm:text-[13px] font-bold text-[#AD7A2A]">Cash on delivery in 64 districts</span>
            </div>
        </section>

        {{-- 3. Top Categories — Colorful Gradient Pills --}}
        <section>
            <div class="ryans-section-bar">
                <h2 class="ryans-section-tag">Top Categories</h2>
                <a href="{{ route('shop.index') }}" class="text-xs font-semibold text-[#72BF44] hover:underline pb-1.5">
                    See all categories &rsaquo;
                </a>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-2.5">
                @foreach($categories as $index => $category)
                    @php $grad = $chipGradients[$index % count($chipGradients)]; @endphp
                    <a href="{{ route('shop.index', ['category' => $category->slug]) }}" class="rounded-md bg-gradient-to-br {{ $grad }} text-white px-3 py-4 flex flex-col items-center justify-center text-center shadow-xs hover:brightness-105 hover:-translate-y-0.5 transition">
                        @include('components.category-icon', ['slug' => $category->slug, 'class' => 'w-7 h-7 mb-1.5'])
                        <span class="text-xs font-bold leading-tight">{{ $category->name }}</span>
                        <span class="text-[10px] text-white/85 mt-0.5">{{ $category->products_count }} items</span>
                    </a>
                @endforeach
            </div>
        </section>

        {{-- 4. Collections — Dense 6-Column Ryans Product Grid --}}
        <section>
            <div class="ryans-section-bar">
                <h2 class="ryans-section-tag">Collections</h2>
                <a href="{{ route('shop.index') }}" class="text-xs font-semibold text-[#72BF44] hover:underline pb-1.5">
                    See all products &rsaquo;
                </a>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
                @foreach($collectionProducts as $product)
                    <x-product-card :product="$product" variant="home" />
                @endforeach
            </div>
        </section>

        {{-- 5. Top Brands — Crisp White Tile Strip --}}
        <section>
            <div class="ryans-section-bar">
                <h2 class="ryans-section-tag">Top Brands</h2>
                <a href="{{ route('shop.index') }}" class="text-xs font-semibold text-[#72BF44] hover:underline pb-1.5">
                    See all brands &rsaquo;
                </a>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-2.5">
                @foreach($brands as $brand)
                    @php $brandLogo = $brand->logoUrl(); @endphp
                    <a href="{{ route('shop.index', ['brand' => $brand->slug]) }}" title="{{ $brand->name }}" class="group h-16 px-5 bg-white rounded border border-neutral-200 hover:border-[#72BF44] hover:shadow-sm flex items-center justify-center transition">
                        @if($brandLogo)
                            <img src="{{ $brandLogo }}" alt="{{ $brand->name }}" class="max-h-7 max-w-[110px] w-auto object-contain group-hover:scale-105 transition">
                        @else
                            <span class="font-extrabold text-sm tracking-wide text-neutral-800 group-hover:text-[#5EA632]">{{ $brand->name }}</span>
                        @endif
                    </a>
                @endforeach
            </div>
        </section>

        {{-- 6. SEO Editorial Copy & Showroom Branch Cards --}}
        <section id="showrooms" class="bg-white rounded border border-neutral-200 p-5 sm:p-6">
            <h2 class="text-lg font-extrabold text-neutral-900">
                Zagotechbd — Trusted Computer &amp; Tech Shop in Bangladesh
            </h2>
            <p class="mt-2 text-xs sm:text-sm text-neutral-600 leading-relaxed">
                Zagotechbd is Bangladesh's premier destination for authentic laptops, custom desktop PCs, gaming components, 4K monitors, flagship smartphones, audio gear, and office electronics. With 0% EMI facilities, official brand warranties, expert PC building support, and nationwide cash-on-delivery across 64 districts, we deliver unmatched value and technical service.
                <a href="{{ route('shop.index') }}" class="text-[#72BF44] font-semibold hover:underline ml-1">Browse Catalog &rarr;</a>
            </p>

            <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                @foreach([
                    ['name' => 'Multiplan Center, Dhaka', 'address' => 'Shop 412, Level 4, Elephant Road, Dhaka 1205', 'phone' => '09612-000811'],
                    ['name' => 'IDB Bhaban, Agargaon', 'address' => 'BCS Computer City, Shop 204, Agargaon, Dhaka', 'phone' => '09612-000812'],
                    ['name' => 'Uttara Sector 7', 'address' => 'House 18, Road 12, Sector 7, Uttara, Dhaka', 'phone' => '09612-000813'],
                    ['name' => 'Chattogram GEC Circle', 'address' => 'Yunusco City Centre, Level 3, GEC Circle, Chattogram', 'phone' => '09612-000814'],
                ] as $branch)
                    <div class="rounded border border-neutral-200 bg-[#FAFAFA] p-4 flex flex-col justify-between">
                        <div>
                            <h3 class="text-sm font-bold text-neutral-900">{{ $branch['name'] }}</h3>
                            <p class="mt-1 text-xs text-neutral-600 leading-relaxed">{{ $branch['address'] }}</p>
                            <p class="mt-2 text-xs font-semibold text-neutral-800">Hotline: {{ $branch['phone'] }}</p>
                        </div>
                        <a href="{{ route('order.track') }}" class="mt-3 inline-flex items-center gap-1 text-xs font-semibold text-[#72BF44] hover:underline">
                            <span>&#9679;</span>
                            <span>See in Map</span>
                        </a>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
@endsection
