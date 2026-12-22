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

        $heroSlides = [
            [
                'badge' => 'Winter Tech Fest',
                'badgeBg' => 'bg-[#72BF44] text-black',
                'title' => 'Up to 20% Off + 0% EMI',
                'subtitle' => 'Flagship Gaming Laptops, Apple Silicon, 4K Monitors & Custom PC Workstations.',
                'image' => asset('images/banners/hero-gaming.jpg'),
                'ctaLabel' => 'Shop Now',
                'ctaUrl' => route('shop.index'),
                'secondaryLabel' => 'Build Your PC',
                'secondaryUrl' => route('pc-builder.index'),
            ],
            [
                'badge' => '12.12 Super Tech Sale',
                'badgeBg' => 'bg-[#FFD700] text-black',
                'title' => 'Free Express Delivery in Dhaka',
                'subtitle' => 'Enjoy zero delivery fee on all tech orders over Tk 50,000 across Dhaka.',
                'image' => asset('images/banners/promo-sale.jpg'),
                'ctaLabel' => 'Shop Deals',
                'ctaUrl' => route('shop.index', ['sort' => 'featured']),
                'secondaryLabel' => 'All Products',
                'secondaryUrl' => route('shop.index'),
            ],
            [
                'badge' => 'Spotlight Deal',
                'badgeBg' => 'bg-[#72BF44] text-black',
                'title' => '4K Monitors & Smart Gadgets',
                'subtitle' => '240Hz curved gaming monitors, ProArt 4K displays, and studio audio gear.',
                'image' => asset('images/banners/promo-monitor.jpg'),
                'ctaLabel' => 'Explore Monitors',
                'ctaUrl' => route('shop.index', ['category' => 'monitors']),
                'secondaryLabel' => 'Audio Gear',
                'secondaryUrl' => route('shop.index', ['category' => 'audio']),
            ],
        ];
    @endphp

    <div class="max-w-[1380px] mx-auto px-3 sm:px-5 pt-3 space-y-5 sm:space-y-6">
        {{-- 1. Mobile-Responsive Hero Slider + Desktop 2 Right Promo Banners --}}
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-3">
            {{-- Left Campaign Hero Slider (Alpine.js Carousel — Full Width on Mobile, 8 Cols on Desktop) --}}
            <div
                x-data="{
                    active: 0,
                    total: {{ count($heroSlides) }},
                    timer: null,
                    start() { this.timer = setInterval(() => this.next(), 5000); },
                    stop() { clearInterval(this.timer); },
                    next() { this.active = (this.active + 1) % this.total; },
                    prev() { this.active = (this.active - 1 + this.total) % this.total; },
                    go(i) { this.active = i; this.stop(); this.start(); }
                }"
                x-init="start()"
                @mouseenter="stop()"
                @mouseleave="start()"
                class="lg:col-span-8 flex flex-col"
            >
                <div class="relative rounded overflow-hidden bg-neutral-950 text-white h-[195px] sm:h-[290px] lg:h-[365px] shadow-sm">
                    @foreach($heroSlides as $idx => $slide)
                        <div
                            x-show="active === {{ $idx }}"
                            x-transition:enter="transition-opacity ease-out duration-300"
                            x-transition:enter-start="opacity-0"
                            x-transition:enter-end="opacity-100"
                            x-transition:leave="transition-opacity ease-in duration-200"
                            x-transition:leave-start="opacity-100"
                            x-transition:leave-end="opacity-0"
                            @if($idx !== 0) x-cloak @endif
                            class="absolute inset-0 flex flex-col justify-between p-4 sm:p-8 lg:p-10"
                        >
                            <img
                                src="{{ $slide['image'] }}"
                                alt="{{ $slide['title'] }}"
                                class="absolute inset-0 w-full h-full object-cover object-right"
                            >
                            <div class="absolute inset-0 bg-gradient-to-r from-black/95 via-black/70 to-black/20 pointer-events-none"></div>

                            <div class="relative z-10 max-w-[75%] sm:max-w-lg my-auto">
                                <span class="inline-block px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-[2px] {{ $slide['badgeBg'] }} text-[10px] sm:text-[11px] font-extrabold uppercase tracking-wider mb-1.5 sm:mb-3">
                                    {{ $slide['badge'] }}
                                </span>
                                <h1 class="text-xl sm:text-3xl lg:text-5xl font-extrabold tracking-tight leading-[1.12] drop-shadow-sm">
                                    {{ $slide['title'] }}
                                </h1>
                                <p class="mt-1.5 sm:mt-3 text-[11px] sm:text-sm lg:text-base text-neutral-200 leading-snug sm:leading-relaxed line-clamp-2 max-w-md">
                                    {{ $slide['subtitle'] }}
                                </p>
                                <div class="mt-3 sm:mt-5 flex flex-wrap items-center gap-2 sm:gap-3">
                                    <a href="{{ $slide['ctaUrl'] }}" class="px-3.5 py-1.5 sm:px-6 sm:py-2.5 rounded bg-[#72BF44] hover:bg-[#5EA632] text-white font-bold text-xs sm:text-sm transition shadow-sm">
                                        {{ $slide['ctaLabel'] }}
                                    </a>
                                    <a href="{{ $slide['secondaryUrl'] }}" class="hidden sm:inline-flex px-5 py-2.5 rounded border border-[#72BF44] bg-black/75 text-[#FFD700] hover:bg-[#72BF44] hover:text-black font-bold text-sm transition">
                                        {{ $slide['secondaryLabel'] }}
                                    </a>
                                </div>
                            </div>

                            <div class="relative z-10 hidden sm:flex pt-3 border-t border-white/15 items-center justify-between text-xs text-neutral-300">
                                <span class="font-semibold tracking-wider uppercase">Power Up Your Game | Zagotechbd</span>
                                <span class="text-neutral-400">Hotline: 09612-000810</span>
                            </div>
                        </div>
                    @endforeach

                    {{-- Prev / Next Controls (Desktop Hover) --}}
                    <button type="button" @click="prev()" aria-label="Previous slide" class="hidden sm:flex absolute left-2.5 top-1/2 -translate-y-1/2 z-20 w-8 h-8 rounded-full bg-black/50 hover:bg-black/80 text-white items-center justify-center transition cursor-pointer">
                        &#8249;
                    </button>
                    <button type="button" @click="next()" aria-label="Next slide" class="hidden sm:flex absolute right-2.5 top-1/2 -translate-y-1/2 z-20 w-8 h-8 rounded-full bg-black/50 hover:bg-black/80 text-white items-center justify-center transition cursor-pointer">
                        &#8250;
                    </button>
                </div>

                {{-- Centered Ryans-Style Horizontal Dash Indicators --}}
                <div class="flex items-center justify-center gap-2 pt-2">
                    @foreach($heroSlides as $idx => $slide)
                        <button
                            type="button"
                            @click="go({{ $idx }})"
                            aria-label="Go to slide {{ $idx + 1 }}"
                            :class="active === {{ $idx }} ? 'bg-black w-7' : 'bg-neutral-400 hover:bg-neutral-600 w-5'"
                            class="h-[3px] rounded-full transition-all cursor-pointer"
                        ></button>
                    @endforeach
                </div>
            </div>

            {{-- Right 2 Stacked Promo Cards (Desktop Only — Mobile gets them inside the Hero Slider above!) --}}
            <div class="hidden lg:grid lg:col-span-4 grid-cols-1 gap-3 h-[365px]">
                <a href="{{ route('shop.index', ['sort' => 'featured']) }}" class="group relative rounded overflow-hidden bg-neutral-950 text-white p-5 flex flex-col justify-between border border-neutral-800 hover:border-[#72BF44] transition">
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
                        <h2 class="mt-2 text-lg font-extrabold leading-tight group-hover:text-[#72BF44] transition">
                            Free Express Delivery in Dhaka
                        </h2>
                        <p class="mt-1 text-xs text-neutral-200">On all tech orders over Tk 50,000</p>
                    </div>
                    <span class="relative z-10 mt-2 inline-flex items-center gap-1 text-xs font-bold text-[#72BF44]">
                        Shop Deals &rarr;
                    </span>
                </a>

                <a href="{{ route('shop.index', ['category' => 'monitors']) }}" class="group relative rounded overflow-hidden bg-neutral-950 text-white p-5 flex flex-col justify-between border border-neutral-800 hover:border-[#72BF44] transition">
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
                        <h2 class="mt-2 text-lg font-extrabold leading-tight group-hover:text-[#72BF44] transition">
                            4K Monitors &amp; Smart Gadgets
                        </h2>
                        <p class="mt-1 text-xs text-neutral-200">240Hz Gaming Displays, ProArt 4K &amp; Studio Audio</p>
                    </div>
                    <span class="relative z-10 mt-2 inline-flex items-center gap-1 text-xs font-bold text-[#FFD700]">
                        Explore Monitors &rarr;
                    </span>
                </a>
            </div>
        </section>

        {{-- 2. Trust / USP Strip (Mobile: Exact Ryans 2x2 Green-Icon Cards | Desktop: 4-Col Inline Bar) --}}
        <section class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 lg:gap-0 lg:bg-white lg:rounded lg:border lg:border-neutral-200 lg:divide-x lg:divide-neutral-200">
            <a href="tel:09612000810" class="flex items-center gap-2.5 bg-white rounded border border-neutral-200 lg:border-0 lg:rounded-none overflow-hidden lg:justify-center lg:py-3 lg:px-3">
                <span class="w-10 h-11 lg:w-auto lg:h-auto bg-[#72BF44] lg:bg-transparent text-white lg:text-[#3EC327] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                </span>
                <span class="text-[11px] sm:text-xs lg:text-[13px] font-bold text-neutral-800 lg:text-[#AD7A2A] pr-2 leading-tight">
                    <span class="lg:hidden">09612-000810</span>
                    <span class="hidden lg:inline">0% EMI</span>
                </span>
            </a>

            <div class="flex items-center gap-2.5 bg-white rounded border border-neutral-200 lg:border-0 lg:rounded-none overflow-hidden lg:justify-center lg:py-3 lg:px-3">
                <span class="w-10 h-11 lg:w-auto lg:h-auto bg-[#72BF44] lg:bg-transparent text-white lg:text-[#3EC327] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </span>
                <span class="text-[11px] sm:text-xs lg:text-[13px] font-bold text-neutral-800 lg:text-[#AD7A2A] pr-2 leading-tight">24/7 Online Support</span>
            </div>

            <div class="flex items-center gap-2.5 bg-white rounded border border-neutral-200 lg:border-0 lg:rounded-none overflow-hidden lg:justify-center lg:py-3 lg:px-3">
                <span class="w-10 h-11 lg:w-auto lg:h-auto bg-[#72BF44] lg:bg-transparent text-white lg:text-[#3EC327] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                    </svg>
                </span>
                <span class="text-[11px] sm:text-xs lg:text-[13px] font-bold text-neutral-800 lg:text-[#AD7A2A] pr-2 leading-tight">No charge on card payment</span>
            </div>

            <div class="flex items-center gap-2.5 bg-white rounded border border-neutral-200 lg:border-0 lg:rounded-none overflow-hidden lg:justify-center lg:py-3 lg:px-3">
                <span class="w-10 h-11 lg:w-auto lg:h-auto bg-[#72BF44] lg:bg-transparent text-white lg:text-[#3EC327] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                    </svg>
                </span>
                <span class="text-[11px] sm:text-xs lg:text-[13px] font-bold text-neutral-800 lg:text-[#AD7A2A] pr-2 leading-tight">Cash on delivery in 64 districts</span>
            </div>
        </section>

        {{-- 3. Top Categories — Mobile Swipeable Gradient Pills / Desktop 6-Col Grid --}}
        <section>
            <div class="ryans-section-bar">
                <h2 class="ryans-section-tag">Top Categories</h2>
                <a href="{{ route('shop.index') }}" class="text-xs font-semibold text-[#72BF44] hover:underline pb-1.5">
                    See all categories &rsaquo;
                </a>
            </div>
            <div class="flex md:grid md:grid-cols-6 gap-2.5 overflow-x-auto no-scrollbar snap-x pb-1">
                @foreach($categories as $index => $category)
                    @php $grad = $chipGradients[$index % count($chipGradients)]; @endphp
                    <a href="{{ route('shop.index', ['category' => $category->slug]) }}" class="min-w-[116px] md:min-w-0 shrink-0 snap-start rounded-xl md:rounded-md bg-gradient-to-br {{ $grad }} text-white px-3 py-3 md:py-4 flex flex-col items-center justify-center text-center shadow-xs hover:brightness-105 md:hover:-translate-y-0.5 transition">
                        @include('components.category-icon', ['slug' => $category->slug, 'class' => 'w-6 h-6 md:w-7 md:h-7 mb-1'])
                        <span class="text-xs font-bold leading-tight">{{ $category->name }}</span>
                        <span class="text-[10px] text-white/85 mt-0.5">{{ $category->products_count }} items</span>
                    </a>
                @endforeach
            </div>
        </section>

        {{-- 4. Collections — Dense 6-Column Desktop / 2-Column Mobile Product Grid --}}
        <section>
            <div class="ryans-section-bar">
                <h2 class="ryans-section-tag">Collections</h2>
                <a href="{{ route('shop.index') }}" class="text-xs font-semibold text-[#72BF44] hover:underline pb-1.5">
                    See all products &rsaquo;
                </a>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-2.5 sm:gap-3">
                @foreach($collectionProducts as $product)
                    <x-product-card :product="$product" variant="home" />
                @endforeach
            </div>
        </section>

        {{-- 5. Top Brands — Authentic SVG Brand Logos --}}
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
        <section id="showrooms" class="bg-white rounded border border-neutral-200 p-4 sm:p-6">
            <h2 class="text-base sm:text-lg font-extrabold text-neutral-900">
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
