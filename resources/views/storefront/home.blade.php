@extends('layouts.storefront')

@section('title', ($settings['site_name'] ?? 'Zagotechbd').' — '.($settings['site_tagline'] ?? 'Trusted Computer & Tech Shop in Bangladesh'))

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

        $slides = $heroBanners->isNotEmpty()
            ? $heroBanners->map(fn ($b) => [
                'badge' => trim((string) $b->badge),
                'badgeBg' => $b->badgeClasses(),
                'title' => trim((string) $b->title),
                'image' => $b->imageUrl() ?: asset('images/banners/hero-gaming.jpg'),
                'ctaLabel' => trim((string) $b->cta_label),
                'ctaUrl' => $b->cta_url ?: route('shop.index'),
            ])->values()->all()
            : [
                [
                    'badge' => 'Winter Tech Fest',
                    'badgeBg' => 'bg-[#72BF44] text-black',
                    'title' => 'Up to 20% Off',
                    'image' => asset('images/banners/hero-gaming.jpg'),
                    'ctaLabel' => 'Shop Now',
                    'ctaUrl' => route('shop.index'),
                ],
                [
                    'badge' => '12.12 Tech Sale',
                    'badgeBg' => 'bg-[#FFD700] text-black',
                    'title' => 'Free Dhaka Delivery',
                    'image' => asset('images/banners/promo-sale.jpg'),
                    'ctaLabel' => 'Shop Deals',
                    'ctaUrl' => route('shop.index', ['sort' => 'featured']),
                ],
                [
                    'badge' => 'Spotlight',
                    'badgeBg' => 'bg-[#72BF44] text-black',
                    'title' => '4K & 240Hz Monitors',
                    'image' => asset('images/banners/promo-monitor.jpg'),
                    'ctaLabel' => 'Explore',
                    'ctaUrl' => route('shop.index', ['category' => 'monitors']),
                ],
            ];

        $promos = $promoBanners->isNotEmpty()
            ? $promoBanners->map(fn ($b) => [
                'badge' => trim((string) $b->badge),
                'badgeBg' => $b->badgeClasses(),
                'title' => trim((string) $b->title),
                'image' => $b->imageUrl() ?: asset('images/banners/promo-sale.jpg'),
                'ctaLabel' => trim((string) $b->cta_label),
                'ctaUrl' => $b->cta_url ?: route('shop.index'),
            ])->values()->all()
            : [
                [
                    'badge' => '12.12 Sale',
                    'badgeBg' => 'bg-[#FFD700] text-black',
                    'title' => 'Free Dhaka Delivery',
                    'image' => asset('images/banners/promo-sale.jpg'),
                    'ctaLabel' => 'Shop',
                    'ctaUrl' => route('shop.index', ['sort' => 'featured']),
                ],
                [
                    'badge' => 'Spotlight',
                    'badgeBg' => 'bg-[#72BF44] text-black',
                    'title' => '4K Gaming Monitors',
                    'image' => asset('images/banners/promo-monitor.jpg'),
                    'ctaLabel' => 'View',
                    'ctaUrl' => route('shop.index', ['category' => 'monitors']),
                ],
            ];

        $showUsp = in_array($settings['show_usp_strip'] ?? '1', [true, 1, '1', 'true'], true);
        $showCategories = in_array($settings['show_top_categories'] ?? '1', [true, 1, '1', 'true'], true);
        $showCollections = in_array($settings['show_collections'] ?? '1', [true, 1, '1', 'true'], true);
        $showBrands = in_array($settings['show_top_brands'] ?? '1', [true, 1, '1', 'true'], true);
        $showShowrooms = in_array($settings['show_showrooms'] ?? '1', [true, 1, '1', 'true'], true);
    @endphp

    <div class="max-w-[1380px] mx-auto px-3 sm:px-5 pt-3 space-y-5 sm:space-y-6">
        {{-- 1. Dynamic Hero Slider + Right Stacked Promo Cards (Zoom-proof proportional sizing — zero cropping) --}}
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-3 lg:items-stretch">
            <div
                x-data="{
                    active: 0,
                    total: {{ count($slides) }},
                    timer: null,
                    start() { if (this.total > 1) { this.timer = setInterval(() => this.next(), 5000); } },
                    stop() { clearInterval(this.timer); },
                    next() { this.active = (this.active + 1) % this.total; },
                    prev() { this.active = (this.active - 1 + this.total) % this.total; },
                    go(i) { this.active = i; this.stop(); this.start(); }
                }"
                x-init="start()"
                @mouseenter="stop()"
                @mouseleave="start()"
                class="lg:col-span-8 min-w-0"
            >
                <div class="relative w-full aspect-[21/10] rounded overflow-hidden bg-neutral-950 text-white shadow-sm">
                    @foreach($slides as $idx => $slide)
                        @php $hasOverlay = ($slide['badge'] !== '') || ($slide['title'] !== '') || ($slide['ctaLabel'] !== ''); @endphp
                        <a
                            href="{{ $slide['ctaUrl'] }}"
                            x-show="active === {{ $idx }}"
                            x-transition:enter="transition-opacity ease-out duration-300"
                            x-transition:enter-start="opacity-0"
                            x-transition:enter-end="opacity-100"
                            x-transition:leave="transition-opacity ease-in duration-200"
                            x-transition:leave-start="opacity-100"
                            x-transition:leave-end="opacity-0"
                            @if($idx !== 0) x-cloak @endif
                            class="absolute inset-0 flex items-end sm:items-center p-4 sm:p-8 lg:p-10 group"
                        >
                            {{-- Soft blurred backdrop prevents black bars if uploaded banner ratio differs --}}
                            <img
                                src="{{ $slide['image'] }}"
                                alt=""
                                aria-hidden="true"
                                class="absolute inset-0 w-full h-full object-cover scale-110 blur-xl opacity-45 pointer-events-none"
                            >
                            {{-- Crisp full-image layer: never clips logos or edges at any zoom level --}}
                            <img
                                src="{{ $slide['image'] }}"
                                alt="{{ $slide['title'] ?: ($settings['site_name'] ?? 'Zagotechbd') }}"
                                class="absolute inset-0 w-full h-full object-contain object-center group-hover:scale-[1.015] transition duration-500"
                            >
                            @if($hasOverlay)
                                <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/20 to-transparent pointer-events-none"></div>

                                <div class="relative z-10 max-w-[58%] sm:max-w-[46%]">
                                    @if($slide['badge'])
                                        <span class="inline-block px-2 py-0.5 rounded-[2px] {{ $slide['badgeBg'] }} text-[10px] font-extrabold uppercase tracking-wider mb-1 sm:mb-2">
                                            {{ $slide['badge'] }}
                                        </span>
                                    @endif
                                    @if($slide['title'])
                                        <h1 class="text-sm sm:text-2xl lg:text-3xl font-extrabold tracking-tight leading-tight drop-shadow-sm">
                                            {{ $slide['title'] }}
                                        </h1>
                                    @endif
                                    @if($slide['ctaLabel'])
                                        <span class="mt-2 sm:mt-4 inline-flex items-center px-3 py-1 sm:px-5 sm:py-2 rounded bg-[#72BF44] group-hover:bg-[#5EA632] text-white font-bold text-[11px] sm:text-sm transition shadow-sm">
                                            {{ $slide['ctaLabel'] }} &rarr;
                                        </span>
                                    @endif
                                </div>
                            @endif
                        </a>
                    @endforeach

                    @if(count($slides) > 1)
                        <button type="button" @click="prev()" aria-label="Previous slide" class="hidden sm:flex absolute left-2.5 top-1/2 -translate-y-1/2 z-20 w-8 h-8 rounded-full bg-black/45 hover:bg-black/80 text-white items-center justify-center transition cursor-pointer">
                            &#8249;
                        </button>
                        <button type="button" @click="next()" aria-label="Next slide" class="hidden sm:flex absolute right-2.5 top-1/2 -translate-y-1/2 z-20 w-8 h-8 rounded-full bg-black/45 hover:bg-black/80 text-white items-center justify-center transition cursor-pointer">
                            &#8250;
                        </button>

                        <div class="absolute bottom-2.5 inset-x-0 z-20 flex items-center justify-center gap-1.5 pointer-events-none">
                            @foreach($slides as $idx => $slide)
                                <button
                                    type="button"
                                    @click="go({{ $idx }})"
                                    aria-label="Go to slide {{ $idx + 1 }}"
                                    :class="active === {{ $idx }} ? 'bg-white w-7' : 'bg-white/50 hover:bg-white/80 w-4'"
                                    class="h-[3px] rounded-full transition-all cursor-pointer pointer-events-auto shadow-xs"
                                ></button>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="hidden lg:flex lg:col-span-4 flex-col gap-3 min-w-0 h-full">
                @foreach($promos as $promo)
                    @php $hasPromoOverlay = ($promo['badge'] !== '') || ($promo['title'] !== '') || ($promo['ctaLabel'] !== ''); @endphp
                    <a href="{{ $promo['ctaUrl'] }}" class="group relative flex-1 min-h-0 rounded overflow-hidden bg-neutral-950 text-white p-4 flex items-end border border-neutral-800 hover:border-[#72BF44] transition">
                        <img
                            src="{{ $promo['image'] }}"
                            alt=""
                            aria-hidden="true"
                            class="absolute inset-0 w-full h-full object-cover scale-110 blur-xl opacity-45 pointer-events-none"
                        >
                        <img
                            src="{{ $promo['image'] }}"
                            alt="{{ $promo['title'] ?: ($settings['site_name'] ?? 'Zagotechbd') }}"
                            class="absolute inset-0 w-full h-full object-contain object-center group-hover:scale-[1.02] transition duration-500"
                        >
                        @if($hasPromoOverlay)
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/15 to-transparent pointer-events-none"></div>
                            <div class="relative z-10 flex items-end justify-between w-full gap-2">
                                <div>
                                    @if($promo['badge'])
                                        <span class="inline-block px-2 py-0.5 rounded-[2px] {{ $promo['badgeBg'] }} text-[10px] font-extrabold uppercase tracking-wider">
                                            {{ $promo['badge'] }}
                                        </span>
                                    @endif
                                    @if($promo['title'])
                                        <h2 class="mt-1 text-base font-extrabold leading-tight group-hover:text-[#72BF44] transition">
                                            {{ $promo['title'] }}
                                        </h2>
                                    @endif
                                </div>
                                @if($promo['ctaLabel'])
                                    <span class="text-xs font-bold text-[#72BF44] shrink-0">{{ $promo['ctaLabel'] }} &rarr;</span>
                                @endif
                            </div>
                        @endif
                    </a>
                @endforeach
            </div>
        </section>

        {{-- 2. Dynamic USP / Trust Strip (Sleek Responsive Cards — never hides icons or leaves orphan rows) --}}
        @if($showUsp && count($uspItems) > 0)
            @php
                $uspCount = count($uspItems);
                $uspLgCols = match ($uspCount) {
                    1 => 'lg:grid-cols-1',
                    2 => 'lg:grid-cols-2',
                    3 => 'lg:grid-cols-3',
                    5 => 'lg:grid-cols-5',
                    default => 'lg:grid-cols-4',
                };
            @endphp
            <section class="grid grid-cols-2 {{ $uspLgCols }} gap-2.5 sm:gap-3">
                @foreach($uspItems as $usp)
                    <div class="group bg-white rounded-lg border border-slate-200 hover:border-[#0E94C4] hover:shadow-md px-3 py-3 sm:px-4 sm:py-3.5 flex items-center gap-3 transition duration-200">
                        <span
                            class="w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-sky-50 border border-sky-200/80 flex items-center justify-center shrink-0 group-hover:scale-105 transition"
                            style="color: var(--color-brand, #0E94C4);"
                        >
                            @switch($usp['icon'] ?? 'shield')
                                @case('phone')
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                    @break
                                @case('support')
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    @break
                                @case('card')
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                    @break
                                @case('truck')
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                                    @break
                                @default
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            @endswitch
                        </span>
                        <span class="min-w-0 text-[11px] sm:text-xs lg:text-[13px] font-bold text-[#0B2F56] leading-snug break-words">
                            <span class="lg:hidden">{{ $usp['mobile_label'] ?? $usp['desktop_label'] }}</span>
                            <span class="hidden lg:inline">{{ $usp['desktop_label'] }}</span>
                        </span>
                    </div>
                @endforeach
            </section>
        @endif

        {{-- 3. Categories (Centered Heading + Auto-Scrolling Horizontal Carousel with Left/Right Arrows) --}}
        @if($showCategories && $categories->isNotEmpty())
            @php
                $rawCatTitle = trim((string) ($settings['section_categories_title'] ?? ''));
                $catHeading = ($rawCatTitle === '' || strcasecmp($rawCatTitle, 'Top Categories') === 0)
                    ? 'Category'
                    : $rawCatTitle;
            @endphp
            <section
                x-data="{
                    paused: false,
                    rafId: null,
                    start() {
                        const track = this.$refs.catTrack;
                        if (!track) return;
                        const step = () => {
                            if (!this.paused && track.scrollWidth > track.clientWidth) {
                                track.scrollLeft += 0.65;
                                const half = track.scrollWidth / 2;
                                if (half > 0 && track.scrollLeft >= half) {
                                    track.scrollLeft -= half;
                                }
                            }
                            this.rafId = requestAnimationFrame(step);
                        };
                        this.rafId = requestAnimationFrame(step);
                    },
                    destroy() {
                        if (this.rafId) cancelAnimationFrame(this.rafId);
                    },
                    nudge(dir) {
                        const track = this.$refs.catTrack;
                        if (!track) return;
                        const half = track.scrollWidth / 2;
                        if (dir < 0 && track.scrollLeft <= 10 && half > 0) {
                            track.scrollLeft += half;
                        }
                        track.scrollBy({ left: dir * 240, behavior: 'smooth' });
                    }
                }"
                x-init="start()"
                @mouseenter="paused = true"
                @mouseleave="paused = false"
                @touchstart.passive="paused = true"
                @touchend.passive="setTimeout(() => { paused = false; }, 1500)"
            >
                <div class="relative flex items-center justify-center mb-3.5 pb-2 border-b border-neutral-200">
                    <div class="text-center">
                        <h2 class="text-base sm:text-lg font-extrabold tracking-wide uppercase text-neutral-900">
                            {{ $catHeading }}
                        </h2>
                        <span class="block mx-auto mt-1 h-[3px] w-12 rounded-full bg-[#72BF44]"></span>
                    </div>
                    <a href="{{ route('shop.index') }}" class="absolute right-0 bottom-2 text-xs font-semibold text-[#72BF44] hover:underline">
                        See all &rsaquo;
                    </a>
                </div>

                <div class="relative group/cat">
                    <button
                        type="button"
                        @click="nudge(-1)"
                        aria-label="Scroll categories left"
                        class="hidden sm:flex absolute left-0 top-1/2 -translate-y-1/2 -translate-x-2 z-10 w-8 h-8 rounded-full bg-white border border-neutral-300 shadow-md text-neutral-800 hover:bg-[#72BF44] hover:text-white hover:border-[#72BF44] items-center justify-center text-lg font-bold transition cursor-pointer"
                    >
                        &#8249;
                    </button>

                    <div
                        x-ref="catTrack"
                        class="flex items-stretch gap-3 overflow-x-auto no-scrollbar py-1 px-0.5"
                    >
                        @foreach([1, 2] as $pass)
                            @foreach($categories as $index => $category)
                                @php
                                    $grad = $chipGradients[$index % count($chipGradients)];
                                    $catImage = $category->imageUrl();
                                @endphp
                                <a
                                    href="{{ route('shop.index', ['category' => $category->slug]) }}"
                                    @if($pass === 2) aria-hidden="true" tabindex="-1" @endif
                                    class="w-[138px] sm:w-[162px] lg:w-[180px] shrink-0 rounded-xl md:rounded-md {{ $catImage ? 'bg-white border border-neutral-200 hover:border-[#72BF44] text-neutral-900' : 'bg-gradient-to-br '.$grad.' text-white' }} px-3 py-3.5 md:py-4 flex flex-col items-center justify-center text-center shadow-xs hover:shadow-md hover:-translate-y-0.5 transition"
                                >
                                    @if($catImage)
                                        <div class="w-16 h-16 md:w-20 md:h-20 mb-2 flex items-center justify-center overflow-hidden rounded-lg bg-white p-1">
                                            <img src="{{ $catImage }}" alt="{{ $category->name }}" class="max-w-full max-h-full object-contain">
                                        </div>
                                    @else
                                        @include('components.category-icon', ['slug' => $category->slug, 'class' => 'w-6 h-6 md:w-7 md:h-7 mb-1'])
                                    @endif
                                    <span class="text-xs font-bold leading-tight">{{ $category->name }}</span>
                                    <span class="text-[10px] {{ $catImage ? 'text-neutral-500' : 'text-white/85' }} mt-0.5">{{ $category->products_count }} items</span>
                                </a>
                            @endforeach
                        @endforeach
                    </div>

                    <button
                        type="button"
                        @click="nudge(1)"
                        aria-label="Scroll categories right"
                        class="hidden sm:flex absolute right-0 top-1/2 -translate-y-1/2 translate-x-2 z-10 w-8 h-8 rounded-full bg-white border border-neutral-300 shadow-md text-neutral-800 hover:bg-[#72BF44] hover:text-white hover:border-[#72BF44] items-center justify-center text-lg font-bold transition cursor-pointer"
                    >
                        &#8250;
                    </button>
                </div>
            </section>
        @endif

        {{-- 4. Collections Grid --}}
        @if($showCollections)
            <section>
                <div class="ryans-section-bar">
                    <h2 class="ryans-section-tag">{{ $settings['section_collections_title'] ?? 'Collections' }}</h2>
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
        @endif

        {{-- 4b. Dynamic Homepage Rows (Best Selling, Discounted, Suggested, Customer Favorites, etc.) --}}
        @foreach($dynamicRows ?? [] as $row)
            <section>
                <div class="ryans-section-bar">
                    <h2 class="ryans-section-tag">{{ $row['title'] }}</h2>
                    <a href="{{ $row['url'] }}" class="text-xs font-semibold text-[#72BF44] hover:underline pb-1.5">
                        See all &rsaquo;
                    </a>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-2.5 sm:gap-3">
                    @foreach($row['products'] as $product)
                        <x-product-card :product="$product" variant="home" />
                    @endforeach
                </div>
            </section>
        @endforeach

        {{-- 5. Top Brands (Single-Row Continuous Side-by-Side Auto-Scroll Marquee) --}}
        @if($showBrands && $brands->isNotEmpty())
            <section>
                <div class="ryans-section-bar">
                    <h2 class="ryans-section-tag">{{ $settings['section_brands_title'] ?? 'Top Brands' }}</h2>
                    <a href="{{ route('shop.index') }}" class="text-xs font-semibold text-[#72BF44] hover:underline pb-1.5">
                        See all brands &rsaquo;
                    </a>
                </div>
                <div class="zago-brand-marquee py-1">
                    <div class="zago-brand-track">
                        @foreach([1, 2] as $loopPass)
                            @foreach($brands as $brand)
                                @php $brandLogo = $brand->logoUrl(); @endphp
                                <a
                                    href="{{ route('shop.index', ['brand' => $brand->slug]) }}"
                                    title="{{ $brand->name }}"
                                    @if($loopPass === 2) aria-hidden="true" tabindex="-1" @endif
                                    class="group shrink-0 w-[160px] sm:w-[190px] h-16 px-5 bg-white rounded border border-neutral-200 hover:border-[#0E94C4] hover:shadow-sm flex items-center justify-center transition"
                                >
                                    @if($brandLogo)
                                        <img src="{{ $brandLogo }}" alt="{{ $brand->name }}" class="max-h-8 max-w-[125px] w-auto object-contain group-hover:scale-105 transition">
                                    @else
                                        <span class="font-extrabold text-sm tracking-wide text-neutral-800 group-hover:text-[#0E94C4] whitespace-nowrap">{{ $brand->name }}</span>
                                    @endif
                                </a>
                            @endforeach
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        {{-- 6. Dynamic SEO Intro & Showroom Branches --}}
        @if($showShowrooms)
            <section id="showrooms" class="bg-white rounded border border-neutral-200 p-4 sm:p-6">
                <h2 class="text-base sm:text-lg font-extrabold text-neutral-900">
                    {{ $settings['seo_heading'] ?? 'Zagotechbd — Trusted Computer & Tech Shop in Bangladesh' }}
                </h2>
                <p class="mt-2 text-xs sm:text-sm text-neutral-600 leading-relaxed">
                    {{ $settings['seo_description'] ?? '' }}
                    <a href="{{ route('shop.index') }}" class="text-[#72BF44] font-semibold hover:underline ml-1">Browse Catalog &rarr;</a>
                </p>

                @if($branches->isNotEmpty())
                    <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                        @foreach($branches as $branch)
                            @php $mapUrl = $branch->map_url ?: ''; @endphp
                            <div class="rounded border border-neutral-200 bg-[#FAFAFA] p-4 flex flex-col justify-between">
                                <div>
                                    <h3 class="text-sm font-bold text-neutral-900">{{ $branch->name }}</h3>
                                    <p class="mt-1 text-xs text-neutral-600 leading-relaxed">{{ $branch->address }}</p>
                                    <p class="mt-2 text-xs font-semibold text-neutral-800">Hotline: {{ $branch->phone }}</p>
                                </div>
                                @if($mapUrl !== '')
                                    <a href="{{ $mapUrl }}" @if(str_starts_with($mapUrl, 'http')) target="_blank" rel="noopener" @endif class="mt-3 inline-flex items-center gap-1 text-xs font-semibold text-[#72BF44] hover:underline">
                                        <span>&#9679;</span>
                                        <span>See in Map</span>
                                    </a>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        @endif
    </div>
@endsection
