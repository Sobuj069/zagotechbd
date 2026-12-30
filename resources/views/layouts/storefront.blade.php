<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Zagotechbd — Trusted Computer & Tech Shop in Bangladesh')</title>
    @include('seo.head', ['seo' => $seo ?? null])
    @php
        $initialCart = app(\App\Services\CartService::class)->toArray();
        $siteSettings = \App\Models\SiteSetting::allCached();
        $siteBrand = $siteSettings['site_name'] ?: 'ZAGOTECHBD';
        $siteLogoUrl = \App\Models\SiteSetting::mediaUrl('site_logo');
        $siteFaviconUrl = \App\Models\SiteSetting::mediaUrl('site_favicon');
        $themePrimary = preg_match('/^#[0-9a-fA-F]{6}$/', (string) ($siteSettings['theme_primary_color'] ?? '')) ? $siteSettings['theme_primary_color'] : '#0E94C4';
        $themePrimaryDark = preg_match('/^#[0-9a-fA-F]{6}$/', (string) ($siteSettings['theme_primary_dark'] ?? '')) ? $siteSettings['theme_primary_dark'] : '#0A78A0';
        $themeHeaderBg = preg_match('/^#[0-9a-fA-F]{6}$/', (string) ($siteSettings['theme_header_bg'] ?? '')) ? $siteSettings['theme_header_bg'] : '#0B2F56';
        $whatsappChatUrl = \App\Models\SiteSetting::whatsappUrl();
        $siteHotline = $siteSettings['hotline'] ?: '09612-000810';
        $siteEmail = $siteSettings['support_email'] ?: 'support@zagotechbd.com';
        $siteWhatsapp = $siteSettings['whatsapp'] ?: '+880 1711-000810';
        $siteAddress = $siteSettings['head_office'] ?: '';
        $siteCopyrightNote = $siteSettings['footer_copyright'] ?: '';
        $freeShippingThreshold = (int) ($siteSettings['free_shipping_threshold'] ?? 50000);
        $navCategories = \App\Models\Category::query()
            ->active()
            ->whereNull('parent_id')
            ->with([
                'children' => fn ($q) => $q->active()->with(['products' => fn ($pq) => $pq->active()->with('brand:id,name,slug')->select('id', 'category_id', 'brand_id')]),
                'products' => fn ($q) => $q->active()->with('brand:id,name,slug')->select('id', 'category_id', 'brand_id'),
            ])
            ->orderBy('sort_order')
            ->get();
        $initialWishlist = \App\Http\Controllers\WishlistController::ids();
        $initialCompare = \App\Http\Controllers\CompareController::ids();
        $showCookieBanner = \App\Models\SiteSetting::bool('show_cookie_banner', true);
    @endphp
    <script>
        window.__INITIAL_CART__ = @json($initialCart);
        window.__INITIAL_WISHLIST__ = @json($initialWishlist);
        window.__INITIAL_COMPARE__ = @json($initialCompare);
        window.__FREE_SHIPPING_THRESHOLD__ = {{ $freeShippingThreshold }};
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Michroma&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ $siteFaviconUrl ?: asset('images/brand/zagotechbd-favicon.svg') }}">
    <style>
        :root {
            --color-brand: {{ $themePrimary }};
            --color-brand-dark: {{ $themePrimaryDark }};
            --zago-header-bg: {{ $themeHeaderBg }};
        }
        header.zago-themed-header,
        footer.zago-themed-footer,
        nav.zago-themed-mobile-nav { background-color: var(--zago-header-bg) !important; }
        header.zago-themed-header > div > nav { background-color: rgba(0, 0, 0, 0.28) !important; border-color: rgba(255, 255, 255, 0.14) !important; }
        header.zago-themed-header .border-neutral-800\/90,
        header.zago-themed-header .border-neutral-800 { border-color: rgba(255, 255, 255, 0.15) !important; }
        footer.zago-themed-footer .border-neutral-800\/90,
        footer.zago-themed-footer .border-neutral-900 { border-color: rgba(255, 255, 255, 0.14) !important; }

        /* Dynamic Theme Color Overrides — Admin Site Settings recolors the entire storefront live */
        .bg-\[\#72BF44\],
        .bg-\[\#0E94C4\] { background-color: var(--color-brand) !important; }
        .hover\:bg-\[\#5EA632\]:hover,
        .hover\:bg-\[\#72BF44\]:hover,
        .hover\:bg-\[\#0E94C4\]:hover,
        .hover\:bg-\[\#0A78A0\]:hover,
        .group:hover .group-hover\:bg-\[\#5EA632\] { background-color: var(--color-brand-dark) !important; }
        .text-\[\#72BF44\],
        .text-\[\#5EA632\],
        .text-\[\#3EC327\],
        .text-\[\#0E94C4\],
        .lg\:text-\[\#3EC327\] { color: var(--color-brand) !important; }
        .hover\:text-\[\#72BF44\]:hover,
        .hover\:text-\[\#5EA632\]:hover,
        .hover\:text-\[\#0E94C4\]:hover,
        .group:hover .group-hover\:text-\[\#72BF44\],
        .group:hover .group-hover\:text-\[\#5EA632\],
        .group:hover .group-hover\:text-\[\#0E94C4\] { color: var(--color-brand) !important; }
        .border-\[\#72BF44\],
        .border-\[\#0E94C4\],
        .focus\:border-\[\#72BF44\]:focus,
        .focus\:border-\[\#0E94C4\]:focus,
        .hover\:border-\[\#72BF44\]:hover,
        .hover\:border-\[\#0E94C4\]:hover { border-color: var(--color-brand) !important; }
        .ring-\[\#0E94C4\] { --tw-ring-color: var(--color-brand) !important; }
        .accent-\[\#72BF44\] { accent-color: var(--color-brand) !important; }
        .bg-emerald-50, .bg-emerald-50\/50, .bg-emerald-50\/70 { background-color: color-mix(in srgb, var(--color-brand) 10%, white) !important; }
        .border-emerald-100, .border-emerald-200 { border-color: color-mix(in srgb, var(--color-brand) 30%, white) !important; }
        .bg-sky-50, .bg-sky-50\/60 { background-color: color-mix(in srgb, var(--color-brand) 10%, white) !important; }
        .border-sky-200\/80 { border-color: color-mix(in srgb, var(--color-brand) 30%, white) !important; }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body x-data class="bg-[#F2F2F2] text-neutral-900 antialiased flex flex-col min-h-screen font-sans pb-14 md:pb-0">
    {{-- Sticky Pure Black Header (Desktop 3-Tier + Ryans Mobile Single-Row) --}}
    <header class="zago-themed-header sticky top-0 z-40 bg-black text-white shadow-md">
        {{-- Mobile Header Bar (md:hidden — Ryans Mobile Style) --}}
        <div class="md:hidden">
            <div class="px-3 h-13 flex items-center justify-between gap-2">
                {{-- Left: Hamburger Button for Off-Canvas Category Drawer --}}
                <button
                    type="button"
                    @click="$store.shop.openMenu()"
                    aria-label="Open category menu"
                    class="p-1.5 -ml-1 text-white hover:text-[#72BF44] transition cursor-pointer"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                {{-- Center: ZAGOTECHBD Wordmark + BD Flag --}}
                <a href="{{ route('home') }}" class="flex items-center gap-1.5 shrink-0">
                    <x-brand-logo variant="light" size="sm" :custom-url="$siteLogoUrl" :brand-name="$siteBrand" />
                </a>

                {{-- Right: Search Toggle + Cart Drawer Trigger --}}
                <div class="flex items-center gap-1.5">
                    <button
                        type="button"
                        @click="$store.shop.toggleSearch()"
                        aria-label="Toggle search"
                        class="p-1.5 text-white hover:text-[#72BF44] transition cursor-pointer"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 110-15 7.5 7.5 0 010 15z"/>
                        </svg>
                    </button>

                    <button
                        type="button"
                        @click="$store.shop.openCart()"
                        aria-label="Open cart drawer"
                        class="relative p-1.5 text-white hover:text-[#72BF44] transition cursor-pointer"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9m12-9l2 9M9 22a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z"/>
                        </svg>
                        <span
                            x-text="$store.shop.cart.count"
                            class="absolute -top-0.5 -right-0.5 min-w-[17px] h-[17px] px-1 rounded-full bg-[#DC3545] text-white text-[10px] font-bold flex items-center justify-center leading-none"
                        >{{ $initialCart['count'] }}</span>
                    </button>
                </div>
            </div>

            {{-- Mobile Expandable Search Bar (Alpine.js) --}}
            <div
                x-show="$store.shop.mobileSearchOpen"
                x-cloak
                x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 -translate-y-1"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 -translate-y-1"
                class="px-3 pb-3 pt-1 border-t border-neutral-800 bg-black"
            >
                <form action="{{ route('shop.index') }}" method="GET" class="flex h-9 rounded overflow-hidden bg-white">
                    <input
                        type="search"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Search laptops, phones, monitors..."
                        class="flex-1 px-3 text-sm text-neutral-900 placeholder:text-neutral-400 focus:outline-none"
                    >
                    <button type="submit" aria-label="Search" class="w-11 bg-[#72BF44] hover:bg-[#5EA632] text-white flex items-center justify-center cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 110-15 7.5 7.5 0 010 15z"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>

        {{-- Desktop 3-Tier Header (hidden on mobile, exact Ryans Desktop Style) --}}
        <div class="hidden md:block">
            {{-- Tier 1: Top Utility Bar --}}
            <div class="border-b border-neutral-800/90 text-[11px] text-neutral-300">
                <div class="max-w-[1380px] mx-auto px-5 h-9 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteHotline) }}" class="inline-flex items-center gap-1.5 whitespace-nowrap hover:text-[#72BF44] transition">
                            <span class="w-4 h-4 rounded-full bg-neutral-800 text-[#72BF44] inline-flex items-center justify-center">
                                <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            </span>
                            <span class="font-medium text-white">{{ $siteHotline }}</span>
                        </a>
                        <a href="mailto:{{ $siteEmail }}" class="inline-flex items-center gap-1.5 whitespace-nowrap hover:text-[#72BF44] transition">
                            <span class="w-4 h-4 rounded-full bg-neutral-800 text-[#72BF44] inline-flex items-center justify-center">
                                <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </span>
                            <span>{{ $siteEmail }}</span>
                        </a>
                    </div>
                    <div class="flex items-center gap-4 shrink-0">
                        <a href="{{ route('order.track') }}" class="inline-flex items-center gap-1 hover:text-[#72BF44] transition">
                            <svg class="w-3.5 h-3.5 text-[#72BF44]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Customer Service</span>
                        </a>
                        <a href="{{ route('shop.index', ['sort' => 'featured']) }}" class="inline-flex items-center gap-1 hover:text-[#FFD700] transition">
                            <svg class="w-3.5 h-3.5 text-[#FFD700]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                            <span>Offer</span>
                        </a>
                        <a href="{{ route('shop.index', ['sort' => 'latest']) }}" class="inline-flex items-center gap-1 text-[#FFD700] hover:text-white transition font-medium">
                            <span>New Arrival</span>
                        </a>
                        <a href="{{ route('drivers.index') }}" class="inline-flex items-center gap-1 hover:text-[#72BF44] transition">
                            <span>Drivers</span>
                        </a>
                        <a href="{{ url('/admin') }}" class="inline-flex items-center gap-1 text-[#72BF44] hover:text-white transition font-medium">
                            <span>Admin</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Tier 2: Main Header Bar --}}
            <div class="max-w-[1380px] mx-auto px-5 py-2.5 flex items-center justify-between gap-4">
                <a href="{{ route('home') }}" class="flex items-center gap-2 shrink-0 group">
                    <x-brand-logo variant="light" size="md" :custom-url="$siteLogoUrl" :brand-name="$siteBrand" />
                </a>

                <form action="{{ route('shop.index') }}" method="GET" class="flex-1 max-w-2xl">
                    <div class="flex h-9 rounded overflow-hidden bg-white">
                        <input
                            type="search"
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="Enter Your Keyword..."
                            class="flex-1 px-3.5 text-sm text-neutral-900 placeholder:text-neutral-400 focus:outline-none"
                        >
                        <button type="submit" aria-label="Search products" class="w-11 bg-[#72BF44] hover:bg-[#5EA632] text-white flex items-center justify-center transition cursor-pointer shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 110-15 7.5 7.5 0 010 15z"/>
                            </svg>
                        </button>
                    </div>
                </form>

                <div class="flex items-center gap-3.5 shrink-0">
                    <a href="{{ route('pc-builder.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded border border-[#72BF44] bg-black text-[#FFD700] hover:bg-[#72BF44] hover:text-black text-xs font-bold tracking-wide uppercase transition">
                        <span>System Builder</span>
                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
                    </a>

                    <a
                        href="{{ route('cart.index') }}"
                        @click.prevent="$store.shop.openCart()"
                        aria-label="Open Cart Drawer"
                        class="relative p-1.5 text-white hover:text-[#72BF44] transition cursor-pointer"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9m12-9l2 9M9 22a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z"/>
                        </svg>
                        <span
                            x-text="$store.shop.cart.count"
                            class="absolute -top-0.5 -right-1 min-w-[17px] h-[17px] px-1 rounded-full bg-[#DC3545] text-white text-[10px] font-bold flex items-center justify-center leading-none"
                        >{{ $initialCart['count'] }}</span>
                    </a>

                    <a href="{{ route('wishlist.index') }}" aria-label="My Favorites" title="My Favorites" class="relative p-1.5 text-white hover:text-[#72BF44] transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                        <span x-text="$store.shop.wishlistIds.length" class="absolute -top-0.5 -right-1 min-w-[17px] h-[17px] px-1 rounded-full bg-[#DC3545] text-white text-[10px] font-bold flex items-center justify-center leading-none">{{ count($initialWishlist) }}</span>
                    </a>

                    <a href="{{ route('compare.index') }}" aria-label="Compare Products" title="Compare Products" class="relative p-1.5 text-white hover:text-[#72BF44] transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                        </svg>
                        <span x-text="$store.shop.compareIds.length" class="absolute -top-0.5 -right-1 min-w-[17px] h-[17px] px-1 rounded-full bg-[#DC3545] text-white text-[10px] font-bold flex items-center justify-center leading-none">{{ count($initialCompare) }}</span>
                    </a>

                    <a href="{{ auth()->check() ? route('customer.account') : route('customer.login') }}" aria-label="{{ auth()->check() ? 'My Account' : 'Sign In' }}" class="inline-flex items-center gap-1.5 p-1.5 text-white hover:text-[#72BF44] transition" title="{{ auth()->check() ? auth()->user()->name : 'Customer Sign In' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Tier 3: 3-Level Hover Mega-Menu Bar (Category -> Subcategory -> Brand) --}}
            <nav aria-label="Primary categories" class="border-t border-neutral-800/90 bg-neutral-950 relative">
                <div class="max-w-[1380px] mx-auto px-5 h-10 flex items-center gap-5 text-[12px] font-medium">
                    <a href="{{ route('home') }}" aria-label="Home" class="shrink-0 {{ request()->routeIs('home') ? 'text-[#72BF44]' : 'text-neutral-200 hover:text-[#72BF44]' }} transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                    </a>
                    <a href="{{ route('shop.index') }}" class="whitespace-nowrap {{ request()->routeIs('shop.index') && ! request('category') ? 'text-[#72BF44] font-semibold' : 'text-neutral-200 hover:text-[#72BF44]' }} transition">
                        All Products
                    </a>
                    @foreach($navCategories as $navCategory)
                        @php
                            $subCats = $navCategory->children ?? collect();
                            $navBrands = $navCategory->products->pluck('brand')->filter()->unique('id')->values();
                            $hasDropdown = $subCats->isNotEmpty() || $navBrands->isNotEmpty();
                        @endphp
                        <div class="relative group h-full flex items-center">
                            <a
                                href="{{ route('shop.index', ['category' => $navCategory->slug]) }}"
                                class="whitespace-nowrap inline-flex items-center gap-1 h-full {{ request('category') === $navCategory->slug ? 'text-[#72BF44] font-semibold' : 'text-neutral-200 hover:text-[#72BF44]' }} transition"
                            >
                                <span>{{ $navCategory->name }}</span>
                                @if($hasDropdown)
                                    <svg class="w-3 h-3 opacity-70" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                                @endif
                            </a>

                            @if($hasDropdown)
                                <div class="hidden group-hover:block absolute left-0 top-full pt-0.5 z-50 min-w-[260px]">
                                    <div class="bg-white text-neutral-900 rounded-b-md border border-slate-200 shadow-2xl p-4 {{ $subCats->isNotEmpty() ? 'min-w-[420px] grid grid-cols-2 gap-4' : 'space-y-1' }}">
                                        @if($subCats->isNotEmpty())
                                            @foreach($subCats as $subCat)
                                                @php $subBrands = $subCat->products->pluck('brand')->filter()->unique('id')->values(); @endphp
                                                <div>
                                                    <a href="{{ route('shop.index', ['category' => $subCat->slug]) }}" class="block text-xs font-extrabold text-neutral-900 hover:text-[#72BF44] pb-1 border-b border-slate-200 mb-1.5">
                                                        {{ $subCat->name }}
                                                    </a>
                                                    @forelse($subBrands as $sb)
                                                        <a href="{{ route('shop.index', ['category' => $subCat->slug, 'brand' => $sb->slug]) }}" class="block py-0.5 text-[11px] text-neutral-600 hover:text-[#72BF44]">
                                                            {{ $sb->name }}
                                                        </a>
                                                    @empty
                                                        <a href="{{ route('shop.index', ['category' => $subCat->slug]) }}" class="block py-0.5 text-[11px] text-neutral-500 hover:text-[#72BF44]">View all &rarr;</a>
                                                    @endforelse
                                                </div>
                                            @endforeach
                                        @endif

                                        @if($navBrands->isNotEmpty())
                                            <div class="{{ $subCats->isNotEmpty() ? 'col-span-2 pt-2 border-t border-slate-100' : '' }}">
                                                <p class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 mb-1.5">Brands in {{ $navCategory->name }}</p>
                                                <div class="flex flex-wrap gap-1.5">
                                                    @foreach($navBrands as $nb)
                                                        <a href="{{ route('shop.index', ['category' => $navCategory->slug, 'brand' => $nb->slug]) }}" class="px-2.5 py-1 rounded bg-slate-100 hover:bg-[#72BF44] hover:text-white text-[11px] font-semibold text-slate-700 transition">
                                                            {{ $nb->name }}
                                                        </a>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                    <a href="{{ route('pc-builder.index') }}" class="whitespace-nowrap {{ request()->routeIs('pc-builder.*') ? 'text-[#FFD700] font-semibold' : 'text-neutral-200 hover:text-[#FFD700]' }} transition">
                        PC Builder
                    </a>
                    <a href="{{ route('compare.index') }}" class="whitespace-nowrap {{ request()->routeIs('compare.*') ? 'text-[#72BF44] font-semibold' : 'text-neutral-200 hover:text-[#72BF44]' }} transition">
                        Compare
                    </a>
                    <a href="{{ route('order.track') }}" class="whitespace-nowrap {{ request()->routeIs('order.track') ? 'text-[#72BF44] font-semibold' : 'text-neutral-200 hover:text-[#72BF44]' }} transition">
                        Track Order
                    </a>
                </div>
            </nav>
        </div>
    </header>

    {{-- Mobile Off-Canvas Left Black Category Drawer (Ryans Mobile Style — Alpine.js) --}}
    <div
        x-show="$store.shop.mobileMenuOpen"
        x-cloak
        @keydown.escape.window="$store.shop.closeMenu()"
        class="fixed inset-0 z-50 md:hidden flex"
        role="dialog"
        aria-modal="true"
        aria-label="Category Menu"
    >
        {{-- Backdrop --}}
        <div
            x-show="$store.shop.mobileMenuOpen"
            x-transition:enter="transition-opacity ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="$store.shop.closeMenu()"
            class="fixed inset-0 bg-black/60 backdrop-blur-[1px]"
        ></div>

        {{-- Left Black Drawer Panel --}}
        <div
            x-show="$store.shop.mobileMenuOpen"
            x-transition:enter="transform transition ease-out duration-250"
            x-transition:enter-start="-translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transform transition ease-in duration-200"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="-translate-x-full"
            class="relative w-[285px] max-w-[82vw] h-full bg-[#0B2F56] text-white flex flex-col shadow-2xl overflow-y-auto"
            style="background-color: var(--zago-header-bg, #0B2F56);"
        >
            {{-- Top Close & Home Row --}}
            <div class="flex items-center justify-between px-4 py-3.5 border-b border-white/15" style="background-color: var(--zago-header-bg, #0B2F56);">
                <a href="{{ route('home') }}" @click="$store.shop.closeMenu()" class="inline-flex items-center gap-2">
                    <x-brand-logo variant="light" size="sm" :custom-url="$siteLogoUrl" :brand-name="$siteBrand" />
                </a>
                <button type="button" @click="$store.shop.closeMenu()" aria-label="Close menu" class="p-1 text-neutral-300 hover:text-white cursor-pointer">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Category Accordion List (Exact Ryans + / - Drawer Pattern) --}}
            <ul class="divide-y divide-neutral-800/90 text-sm">
                <li>
                    <a href="{{ route('shop.index') }}" class="flex items-center justify-between px-4 py-3 font-semibold text-white hover:text-[#72BF44]">
                        <span>All Products</span>
                        <span class="text-neutral-500 text-xs">&rarr;</span>
                    </a>
                </li>

                @foreach($navCategories as $drawerCategory)
                    @php
                        $catBrands = $drawerCategory->products
                            ->pluck('brand')
                            ->filter()
                            ->unique('id')
                            ->values();
                    @endphp
                    <li x-data="{ open: false }">
                        <div class="flex items-center justify-between">
                            <a href="{{ route('shop.index', ['category' => $drawerCategory->slug]) }}" class="flex-1 px-4 py-3 font-semibold text-white hover:text-[#72BF44]">
                                {{ $drawerCategory->name }}
                            </a>
                            <button
                                type="button"
                                @click="open = !open"
                                aria-label="Expand {{ $drawerCategory->name }}"
                                class="px-4 py-3 text-neutral-300 hover:text-[#72BF44] font-bold text-base leading-none cursor-pointer"
                            >
                                <span x-text="open ? '−' : '+'">+</span>
                            </button>
                        </div>

                        <div x-show="open" x-cloak class="bg-neutral-950 border-t border-neutral-800/80 px-5 py-2 space-y-1.5 text-xs">
                            <a href="{{ route('shop.index', ['category' => $drawerCategory->slug]) }}" class="block py-1 text-[#72BF44] font-semibold">
                                All {{ $drawerCategory->name }}
                            </a>
                            @foreach($drawerCategory->children as $drawerSub)
                                <div class="pt-1">
                                    <a href="{{ route('shop.index', ['category' => $drawerSub->slug]) }}" class="block py-1 text-sky-300 font-semibold hover:text-white">
                                        {{ $drawerSub->name }}
                                    </a>
                                    @foreach($drawerSub->products->pluck('brand')->filter()->unique('id')->values() as $subBrand)
                                        <a href="{{ route('shop.index', ['category' => $drawerSub->slug, 'brand' => $subBrand->slug]) }}" class="block py-0.5 pl-3 text-[11px] text-neutral-400 hover:text-white">
                                            {{ $subBrand->name }}
                                        </a>
                                    @endforeach
                                </div>
                            @endforeach
                            @foreach($catBrands as $catBrand)
                                <a href="{{ route('shop.index', ['category' => $drawerCategory->slug, 'brand' => $catBrand->slug]) }}" class="block py-1 text-neutral-300 hover:text-white">
                                    {{ $catBrand->name }} {{ $drawerCategory->name }}
                                </a>
                            @endforeach
                        </div>
                    </li>
                @endforeach
            </ul>

            {{-- Drawer Quick Actions Footer --}}
            <div class="mt-auto border-t border-neutral-800 p-4 space-y-2.5 text-xs">
                <a href="{{ route('pc-builder.index') }}" class="block w-full py-2 text-center rounded border border-[#72BF44] text-[#FFD700] font-bold uppercase tracking-wide">
                    System Builder
                </a>
                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('order.track') }}" class="py-2 text-center rounded bg-neutral-900 text-neutral-200 font-semibold">Track Order</a>
                    <a href="{{ auth()->check() ? route('customer.account') : route('customer.login') }}" class="py-2 text-center rounded bg-neutral-900 text-[#72BF44] font-semibold">{{ auth()->check() ? 'My Account' : 'Sign In' }}</a>
                </div>
                <p class="text-center text-[11px] text-neutral-400 pt-1">Hotline: <strong class="text-white">09612-000810</strong></p>
            </div>
        </div>
    </div>

    {{-- Slide-Over Cart Drawer (Alpine.js — Desktop & Mobile) --}}
    <div
        x-show="$store.shop.cartOpen"
        x-cloak
        @keydown.escape.window="$store.shop.closeCart()"
        class="fixed inset-0 z-50 flex justify-end"
        role="dialog"
        aria-modal="true"
        aria-label="Shopping Cart Drawer"
    >
        {{-- Backdrop --}}
        <div
            x-show="$store.shop.cartOpen"
            x-transition:enter="transition-opacity ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="$store.shop.closeCart()"
            class="fixed inset-0 bg-black/60 backdrop-blur-[1px]"
        ></div>

        {{-- Right Drawer Panel --}}
        <div
            x-show="$store.shop.cartOpen"
            x-transition:enter="transform transition ease-out duration-250"
            x-transition:enter-start="translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transform transition ease-in duration-200"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="translate-x-full"
            class="relative w-full max-w-md h-full bg-white text-neutral-900 flex flex-col shadow-2xl"
        >
            {{-- Drawer Header --}}
            <div class="px-4 py-3.5 flex items-center justify-between text-white" style="background-color: var(--zago-header-bg, #0B2F56);">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-[#72BF44]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9m12-9l2 9M9 22a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z"/>
                    </svg>
                    <h2 class="font-bold text-sm tracking-wide uppercase">
                        Your Cart (<span x-text="$store.shop.cart.count">0</span>)
                    </h2>
                </div>
                <button type="button" @click="$store.shop.closeCart()" aria-label="Close cart" class="p-1 text-neutral-300 hover:text-white cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Free Shipping Progress Bar --}}
            <div x-show="$store.shop.cart.count > 0 && window.__FREE_SHIPPING_THRESHOLD__ > 0" class="bg-emerald-50 border-b border-emerald-100 px-4 py-2 text-[11px] text-neutral-700">
                <template x-if="$store.shop.cart.subtotal >= window.__FREE_SHIPPING_THRESHOLD__">
                    <p class="font-semibold text-[#5EA632]">&#10003; You unlocked FREE Express Delivery in Dhaka!</p>
                </template>
                <template x-if="$store.shop.cart.subtotal < window.__FREE_SHIPPING_THRESHOLD__">
                    <p>
                        Add <strong class="text-neutral-900" x-text="$store.shop.formatTk(window.__FREE_SHIPPING_THRESHOLD__ - $store.shop.cart.subtotal)"></strong> more for <strong class="text-[#5EA632]">Free Dhaka Delivery</strong>
                    </p>
                </template>
            </div>

            {{-- Cart Items List --}}
            <div class="flex-1 overflow-y-auto p-4 space-y-3">
                <template x-if="$store.shop.cart.items.length === 0">
                    <div class="h-full flex flex-col items-center justify-center text-center py-12">
                        <div class="w-16 h-16 rounded-full bg-neutral-100 text-neutral-400 flex items-center justify-center mb-3">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9m12-9l2 9M9 22a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z"/>
                            </svg>
                        </div>
                        <p class="font-bold text-neutral-900 text-sm">Your shopping cart is empty</p>
                        <p class="text-xs text-neutral-500 mt-1">Browse laptops, phones, monitors &amp; PC gear.</p>
                        <a href="{{ route('shop.index') }}" @click="$store.shop.closeCart()" class="mt-4 px-5 py-2 rounded bg-[#72BF44] hover:bg-[#5EA632] text-white text-xs font-bold transition">
                            Shop Now
                        </a>
                    </div>
                </template>

                <template x-for="item in $store.shop.cart.items" :key="item.id">
                    <div class="flex gap-3 p-3 rounded border border-neutral-200 bg-white">
                        <a :href="item.url" class="w-16 h-16 rounded border border-neutral-100 bg-white flex items-center justify-center shrink-0 overflow-hidden p-1">
                            <template x-if="item.thumbnail">
                                <img :src="item.thumbnail" :alt="item.name" class="w-full h-full object-contain">
                            </template>
                            <template x-if="!item.thumbnail">
                                <span class="text-[10px] font-bold text-neutral-400">TECH</span>
                            </template>
                        </a>

                        <div class="flex-1 min-w-0">
                            <div class="flex items-start justify-between gap-2">
                                <a :href="item.url" class="text-xs font-bold text-neutral-900 hover:text-[#5EA632] line-clamp-2 leading-snug" x-text="item.name"></a>
                                <button
                                    type="button"
                                    @click="$store.shop.removeItem(item.id)"
                                    :disabled="$store.shop.busy"
                                    aria-label="Remove item"
                                    class="text-neutral-400 hover:text-[#DC3545] font-bold text-base leading-none cursor-pointer px-1"
                                >&times;</button>
                            </div>
                            <p class="text-[11px] text-neutral-500 mt-0.5" x-text="item.sku"></p>

                            <div class="mt-2 flex items-center justify-between gap-2">
                                <div class="inline-flex items-center h-7 rounded border border-neutral-300 overflow-hidden">
                                    <button
                                        type="button"
                                        @click="$store.shop.updateQty(item.id, item.quantity - 1)"
                                        :disabled="$store.shop.busy"
                                        class="w-7 h-full bg-neutral-50 hover:bg-neutral-200 text-xs font-bold cursor-pointer"
                                    >&minus;</button>
                                    <span class="w-8 text-center text-xs font-bold" x-text="item.quantity"></span>
                                    <button
                                        type="button"
                                        @click="$store.shop.updateQty(item.id, Math.min(item.stock, item.quantity + 1))"
                                        :disabled="$store.shop.busy || item.quantity >= item.stock"
                                        class="w-7 h-full bg-neutral-50 hover:bg-neutral-200 text-xs font-bold cursor-pointer disabled:opacity-40"
                                    >+</button>
                                </div>
                                <span class="text-xs font-extrabold text-neutral-950" x-text="$store.shop.formatTk(item.line_total)"></span>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            {{-- Cart Drawer Footer --}}
            <div x-show="$store.shop.cart.items.length > 0" class="border-t border-neutral-200 bg-[#F9F9F9] p-4 space-y-3">
                <dl class="space-y-1.5 text-xs">
                    <div class="flex justify-between">
                        <dt class="text-neutral-600">Subtotal</dt>
                        <dd class="font-bold text-neutral-900" x-text="$store.shop.formatTk($store.shop.cart.subtotal)"></dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-neutral-600">Est. Shipping (Dhaka)</dt>
                        <dd class="font-bold text-[#5EA632]" x-text="$store.shop.cart.shipping === 0 ? 'Free' : $store.shop.formatTk($store.shop.cart.shipping)"></dd>
                    </div>
                    <div class="flex justify-between text-sm pt-2 border-t border-neutral-200">
                        <dt class="font-extrabold text-neutral-950">Total</dt>
                        <dd class="font-extrabold text-neutral-950" x-text="$store.shop.formatTk($store.shop.cart.total)"></dd>
                    </div>
                </dl>

                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('cart.index') }}" class="h-10 rounded border border-neutral-300 bg-white hover:bg-neutral-100 text-neutral-800 text-xs font-bold flex items-center justify-center transition">
                        View Cart
                    </a>
                    <a href="{{ route('checkout.index') }}" class="h-10 rounded bg-[#72BF44] hover:bg-[#5EA632] text-white text-xs font-bold flex items-center justify-center transition">
                        Checkout &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Live Alpine Toast Notification --}}
    <div
        x-show="$store.shop.toast"
        x-cloak
        x-transition
        class="fixed top-16 right-4 z-50 max-w-xs rounded bg-black border border-[#72BF44] text-white px-4 py-2.5 text-xs font-semibold shadow-xl flex items-center gap-2"
    >
        <span class="w-2 h-2 rounded-full bg-[#72BF44] shrink-0"></span>
        <span x-text="$store.shop.toast"></span>
    </div>

    @if(session('success'))
        <div class="no-print max-w-[1380px] mx-auto w-full px-3 sm:px-5 mt-3">
            <div class="rounded bg-emerald-50 border border-[#72BF44] px-4 py-2.5 text-sm text-neutral-900 flex items-center justify-between gap-4">
                <span class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-[#72BF44]"></span>
                    <span>{{ session('success') }}</span>
                </span>
                <a href="{{ route('cart.index') }}" class="font-semibold text-[#5EA632] underline hover:text-black whitespace-nowrap">View Cart</a>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="no-print max-w-[1380px] mx-auto w-full px-3 sm:px-5 mt-3">
            <div class="rounded bg-red-50 border border-[#DC3545] px-4 py-2.5 text-sm text-red-800">
                {{ session('error') }}
            </div>
        </div>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Pure Black 4-Column Footer --}}
    <footer class="zago-themed-footer bg-black text-neutral-400 mt-14 border-t border-neutral-900">
        <div class="max-w-[1380px] mx-auto px-3 sm:px-5 py-10 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-4 space-y-4">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2">
                    <x-brand-logo variant="light" size="md" :custom-url="$siteLogoUrl" :brand-name="$siteBrand" />
                </a>

                @php
                    $socialLinks = array_values(array_filter([
                        ['key' => 'facebook_url', 'label' => 'Facebook', 'bg' => 'background:#1877F2;', 'url' => trim((string) ($siteSettings['facebook_url'] ?? '')), 'svg' => '<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12.06C22 6.5 17.52 2 12 2S2 6.5 2 12.06c0 5.02 3.66 9.18 8.44 9.94v-7.03H7.9v-2.91h2.54V9.85c0-2.52 1.5-3.91 3.78-3.91 1.1 0 2.24.2 2.24.2v2.47h-1.26c-1.24 0-1.63.78-1.63 1.57v1.88h2.78l-.44 2.91h-2.34V22c4.78-.76 8.43-4.92 8.43-9.94z"/></svg>'],
                        ['key' => 'youtube_url', 'label' => 'YouTube', 'bg' => 'background:#FF0000;', 'url' => trim((string) ($siteSettings['youtube_url'] ?? '')), 'svg' => '<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.5 6.2a3.02 3.02 0 00-2.12-2.14C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.38.56A3.02 3.02 0 00.5 6.2 31.6 31.6 0 000 12a31.6 31.6 0 00.5 5.8 3.02 3.02 0 002.12 2.14c1.88.56 9.38.56 9.38.56s7.5 0 9.38-.56a3.02 3.02 0 002.12-2.14A31.6 31.6 0 0024 12a31.6 31.6 0 00-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z"/></svg>'],
                        ['key' => 'instagram_url', 'label' => 'Instagram', 'bg' => 'background:radial-gradient(circle at 30% 107%,#fdf497 0%,#fdf497 5%,#fd5949 45%,#d6249f 60%,#285AEB 90%);', 'url' => trim((string) ($siteSettings['instagram_url'] ?? '')), 'svg' => '<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.2c3.2 0 3.6 0 4.8.1 1.2.1 1.8.2 2.2.4.6.2 1 .5 1.4.9.4.4.7.8.9 1.4.2.4.4 1.1.4 2.2.1 1.3.1 1.6.1 4.8s0 3.6-.1 4.8c-.1 1.2-.2 1.8-.4 2.2-.2.6-.5 1-.9 1.4-.4.4-.8.7-1.4.9-.4.2-1.1.4-2.2.4-1.3.1-1.6.1-4.8.1s-3.6 0-4.8-.1c-1.2-.1-1.8-.2-2.2-.4a3.9 3.9 0 01-1.4-.9 3.9 3.9 0 01-.9-1.4c-.2-.4-.4-1.1-.4-2.2-.1-1.3-.1-1.6-.1-4.8s0-3.6.1-4.8c.1-1.2.2-1.8.4-2.2.2-.6.5-1 .9-1.4.4-.4.8-.7 1.4-.9.4-.2 1.1-.4 2.2-.4 1.2-.1 1.6-.1 4.8-.1zM12 6.8a5.2 5.2 0 100 10.4 5.2 5.2 0 000-10.4zm0 8.6a3.4 3.4 0 110-6.8 3.4 3.4 0 010 6.8zm6.4-8.8a1.2 1.2 0 11-2.4 0 1.2 1.2 0 012.4 0z"/></svg>'],
                        ['key' => 'tiktok_url', 'label' => 'TikTok', 'bg' => 'background:#000000;box-shadow:-1.5px -1.5px 0 #25F4EE,1.5px 1.5px 0 #FE2C55;', 'url' => trim((string) ($siteSettings['tiktok_url'] ?? '')), 'svg' => '<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1v-3.5a6.37 6.37 0 00-.79-.05A6.34 6.34 0 003.15 15.2a6.34 6.34 0 0010.86 4.46 6.27 6.27 0 001.82-4.46V8.73a8.18 8.18 0 004.76 1.52v-3.4a4.85 4.85 0 01-1-.16z"/></svg>'],
                        ['key' => 'linkedin_url', 'label' => 'LinkedIn', 'bg' => 'background:#0A66C2;', 'url' => trim((string) ($siteSettings['linkedin_url'] ?? '')), 'svg' => '<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h14m-.5 15.5v-5.3a3.26 3.26 0 00-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 011.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 001.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 00-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>'],
                        ['key' => 'x_url', 'label' => 'X (Twitter)', 'bg' => 'background:#000000;border:1px solid #475569;', 'url' => trim((string) ($siteSettings['x_url'] ?? '')), 'svg' => '<svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>'],
                        ['key' => 'whatsapp', 'label' => 'WhatsApp', 'bg' => 'background:#25D366;', 'url' => $whatsappChatUrl, 'svg' => '<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0012.04 2zm0 18.15c-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.264 8.264 0 01-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24 2.2 0 4.27.86 5.82 2.42a8.183 8.183 0 012.41 5.83c.02 4.54-3.68 8.23-8.22 8.23zm4.52-6.16c-.25-.12-1.47-.72-1.69-.81-.23-.08-.39-.12-.56.12-.17.25-.64.81-.78.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-1.99-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.02-.38.11-.51.11-.11.25-.29.37-.43.12-.14.17-.25.25-.41.08-.17.04-.31-.02-.43-.06-.12-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.43.06-.66.31-.22.25-.86.85-.86 2.07 0 1.22.89 2.4 1.01 2.56.12.17 1.75 2.67 4.23 3.74.59.26 1.05.41 1.41.52.59.19 1.13.16 1.56.1.48-.07 1.47-.6 1.67-1.18.21-.58.21-1.07.14-1.18-.06-.1-.22-.16-.47-.28z"/></svg>'],
                    ]));
                    $activeSocialLinks = array_values(array_filter($socialLinks, fn (array $s): bool => $s['url'] !== ''));
                @endphp

                <div class="flex flex-wrap items-center gap-2.5">
                    @foreach($socialLinks as $soc)
                        @php $hasUrl = $soc['url'] !== ''; @endphp
                        <a
                            href="{{ $hasUrl ? $soc['url'] : route('home') }}"
                            @if($hasUrl && str_starts_with($soc['url'], 'http')) target="_blank" rel="noopener" @endif
                            title="{{ $soc['label'] }}"
                            aria-label="{{ $soc['label'] }}"
                            style="{{ $soc['bg'] }}"
                            class="w-9 h-9 rounded-full text-white flex items-center justify-center shadow-sm hover:scale-110 transition {{ $hasUrl ? '' : 'opacity-65' }}"
                        >{!! $soc['svg'] !!}</a>
                    @endforeach
                </div>

                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('order.track') }}" class="px-3 py-1.5 rounded border border-[#72BF44] text-white text-xs font-medium hover:bg-[#72BF44] hover:text-black transition">
                        Complaint Box
                    </a>
                    <a href="{{ route('shop.index') }}" class="px-3 py-1.5 rounded border border-[#72BF44] text-white text-xs font-medium hover:bg-[#72BF44] hover:text-black transition">
                        Didn't find your product?
                    </a>
                </div>

                <form action="{{ route('order.track') }}" method="GET" class="pt-1">
                    <label for="footer_order_number" class="sr-only">Order / Warranty Tracking ID</label>
                    <div class="flex h-9 rounded overflow-hidden max-w-sm">
                        <input
                            id="footer_order_number"
                            type="text"
                            name="order_number"
                            placeholder="Order / Warranty Tracking ID"
                            class="flex-1 bg-white px-3 text-xs text-neutral-900 placeholder:text-neutral-500 focus:outline-none"
                        >
                        <button type="submit" class="px-4 bg-[#72BF44] hover:bg-[#5EA632] text-white text-xs font-bold transition cursor-pointer">
                            Track
                        </button>
                    </div>
                </form>
            </div>

            @php
                $dynamicFooterPages = \App\Models\SitePage::footerLinks();
            @endphp

            <div class="lg:col-span-2">
                <h3 class="text-white text-sm font-bold mb-3">Company</h3>
                <ul class="space-y-2 text-xs">
                    @foreach($dynamicFooterPages['company'] as $fp)
                        <li><a href="{{ route('page.show', $fp['slug']) }}" class="hover:text-[#72BF44] transition">{{ $fp['title'] }}</a></li>
                    @endforeach
                    <li><a href="{{ route('home') }}#showrooms" class="hover:text-[#72BF44] transition">Branches &amp; Pickup</a></li>
                    <li><a href="{{ route('pc-builder.index') }}" class="hover:text-[#72BF44] transition">PC Builder</a></li>
                    <li><a href="{{ route('drivers.index') }}" class="hover:text-[#72BF44] transition">Drivers &amp; Downloads</a></li>
                    <li><a href="{{ url('/admin') }}" class="text-[#72BF44] hover:underline transition">Admin Panel</a></li>
                </ul>
            </div>

            <div class="lg:col-span-3">
                <h3 class="text-white text-sm font-bold mb-3">Policies &amp; Help</h3>
                <ul class="space-y-2 text-xs">
                    @foreach($dynamicFooterPages['policies'] as $fp)
                        <li><a href="{{ route('page.show', $fp['slug']) }}" class="hover:text-[#72BF44] transition">{{ $fp['title'] }}</a></li>
                    @endforeach
                    <li><a href="{{ route('order.track') }}" class="hover:text-[#72BF44] transition">Track Your Order</a></li>
                </ul>
            </div>

            <div class="lg:col-span-3">
                <h3 class="text-white text-sm font-bold mb-3">Contact Us</h3>
                <ul class="space-y-2.5 text-xs leading-relaxed">
                    <li class="flex items-start gap-2">
                        <span class="text-[#72BF44] mt-0.5">&#9679;</span>
                        <span>{{ $siteAddress }}</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="text-[#72BF44]">&#9742;</span>
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteHotline) }}" class="text-white font-semibold hover:text-[#72BF44]">Hotline: {{ $siteHotline }}</a>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="text-[#25D366]">&#9993;</span>
                        <span>WhatsApp Support: {{ $siteWhatsapp }}</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="text-[#72BF44]">&#64;</span>
                        <span>{{ $siteEmail }}</span>
                    </li>
                </ul>
                @if(! empty($activeSocialLinks))
                    <div class="mt-4 pt-3 border-t border-white/10">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-neutral-300 mb-2">Follow Us</p>
                        <div class="flex flex-wrap items-center gap-2">
                            @foreach($activeSocialLinks as $soc)
                                <a
                                    href="{{ $soc['url'] }}"
                                    @if(str_starts_with($soc['url'], 'http')) target="_blank" rel="noopener" @endif
                                    title="{{ $soc['label'] }}"
                                    aria-label="{{ $soc['label'] }}"
                                    style="{{ $soc['bg'] }}"
                                    class="w-8 h-8 rounded-full text-white flex items-center justify-center shadow-sm hover:scale-110 transition"
                                >{!! $soc['svg'] !!}</a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Bottom Authentic Payment Logos & Copyright Strip --}}
        <div class="border-t border-neutral-800/90">
            <div class="max-w-[1380px] mx-auto px-3 sm:px-5 py-4 flex flex-col lg:flex-row items-center justify-between gap-4">
                <div class="flex flex-wrap items-center justify-center lg:justify-start gap-2 text-xs">
                    <span class="text-neutral-300 font-semibold mr-1">Pay With:</span>
                    @foreach([
                        ['file' => 'bkash.svg', 'name' => 'bKash'],
                        ['file' => 'nagad.svg', 'name' => 'Nagad'],
                        ['file' => 'rocket.svg', 'name' => 'Rocket'],
                        ['file' => 'upay.svg', 'name' => 'Upay'],
                        ['file' => 'visa.svg', 'name' => 'Visa'],
                        ['file' => 'mastercard.svg', 'name' => 'Mastercard'],
                        ['file' => 'amex.svg', 'name' => 'American Express'],
                        ['file' => 'banglaqr.svg', 'name' => 'Bangla QR'],
                    ] as $gateway)
                        <span title="{{ $gateway['name'] }}" class="h-8 min-w-[54px] px-2.5 rounded bg-white inline-flex items-center justify-center">
                            <img src="{{ asset('images/payments/'.$gateway['file']) }}" alt="{{ $gateway['name'] }}" class="h-5 max-w-[52px] w-auto object-contain">
                        </span>
                    @endforeach
                </div>
                <p class="text-xs text-neutral-500 text-center lg:text-right">
                    &copy; {{ date('Y') }} {{ ucfirst(strtolower($siteBrand)) }}. All rights reserved. {{ $siteCopyrightNote }}
                </p>
            </div>
        </div>
    </footer>

    {{-- Mobile Sticky Bottom Navigation Bar (Exact Ryans Mobile Style) --}}
    <nav aria-label="Mobile navigation" class="zago-themed-mobile-nav md:hidden fixed bottom-0 inset-x-0 z-40 bg-[#0B2F56] border-t border-white/15 text-white grid grid-cols-5 h-14 text-[10px] font-medium">
        <a href="{{ route('pc-builder.index') }}" class="flex flex-col items-center justify-center gap-0.5 {{ request()->routeIs('pc-builder.*') ? 'text-[#FFD700]' : 'text-neutral-200 hover:text-[#72BF44]' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            <span>System Builder</span>
        </a>

        <a href="{{ route('shop.index', ['sort' => 'featured']) }}" class="flex flex-col items-center justify-center gap-0.5 text-neutral-200 hover:text-[#72BF44]">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/>
            </svg>
            <span>Offer</span>
        </a>

        <button type="button" @click="$store.shop.openCart()" class="relative flex flex-col items-center justify-center gap-0.5 text-neutral-200 hover:text-[#72BF44] cursor-pointer">
            <span class="relative">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9m12-9l2 9M9 22a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z"/>
                </svg>
                <span
                    x-text="$store.shop.cart.count"
                    class="absolute -top-1.5 -right-2.5 min-w-[15px] h-[15px] px-1 rounded-full bg-[#DC3545] text-white text-[9px] font-bold flex items-center justify-center leading-none"
                >{{ $initialCart['count'] }}</span>
            </span>
            <span>Cart</span>
        </button>

        <a href="{{ route('order.track') }}" class="flex flex-col items-center justify-center gap-0.5 {{ request()->routeIs('order.track') ? 'text-[#72BF44]' : 'text-neutral-200 hover:text-[#72BF44]' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
            </svg>
            <span>Track</span>
        </a>

        <a href="{{ auth()->check() ? route('customer.account') : route('customer.login') }}" class="flex flex-col items-center justify-center gap-0.5 {{ request()->routeIs('customer.*') ? 'text-[#72BF44]' : 'text-neutral-200 hover:text-[#72BF44]' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            <span>{{ auth()->check() ? 'Account' : 'Login' }}</span>
        </a>
    </nav>

    {{-- Floating WhatsApp Support Button (lifted above mobile bottom nav) --}}
    <a
        href="{{ $whatsappChatUrl }}"
        @if(str_starts_with($whatsappChatUrl, 'http')) target="_blank" rel="noopener" @endif
        title="Chat on WhatsApp"
        aria-label="Chat on WhatsApp"
        class="fixed bottom-18 md:bottom-5 right-3.5 md:right-5 z-30 w-11 h-11 md:w-12 md:h-12 rounded-full bg-[#25D366] hover:bg-[#1ebe5d] text-white shadow-lg flex items-center justify-center transition"
    >
        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
            <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0012.04 2zm0 18.15c-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.264 8.264 0 01-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24 2.2 0 4.27.86 5.82 2.42a8.183 8.183 0 012.41 5.83c.02 4.54-3.68 8.23-8.22 8.23zm4.52-6.16c-.25-.12-1.47-.72-1.69-.81-.23-.08-.39-.12-.56.12-.17.25-.64.81-.78.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-1.99-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.02-.38.11-.51.11-.11.25-.29.37-.43.12-.14.17-.25.25-.41.08-.17.04-.31-.02-.43-.06-.12-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.43.06-.66.31-.22.25-.86.85-.86 2.07 0 1.22.89 2.4 1.01 2.56.12.17 1.75 2.67 4.23 3.74.59.26 1.05.41 1.41.52.59.19 1.13.16 1.56.1.48-.07 1.47-.6 1.67-1.18.21-.58.21-1.07.14-1.18-.06-.1-.22-.16-.47-.28z"/>
        </svg>
    </a>
    @if($showCookieBanner)
        <div
            x-data="{
                show: false,
                init() {
                    try { this.show = !localStorage.getItem('zago_cookie_consent'); } catch (e) { this.show = true; }
                },
                accept(val) {
                    try { localStorage.setItem('zago_cookie_consent', val); } catch (e) {}
                    this.show = false;
                }
            }"
            x-show="show"
            x-cloak
            x-transition
            class="no-print fixed bottom-16 md:bottom-4 inset-x-3 z-40 flex justify-center pointer-events-none"
        >
            <div class="pointer-events-auto w-full max-w-2xl rounded-lg bg-black border border-white/20 text-white px-4 py-3.5 sm:px-5 shadow-2xl flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-xs">
                <p class="leading-relaxed text-neutral-200">
                    We use cookies to keep your cart, favorites, and compare list saved for a smoother shopping experience.
                </p>
                <div class="flex items-center justify-end gap-2 shrink-0">
                    <button type="button" @click="accept('essential')" class="px-3 py-1.5 rounded border border-white/40 text-white hover:bg-white/15 font-bold transition cursor-pointer whitespace-nowrap">Essential Only</button>
                    <button type="button" @click="accept('all')" class="px-4 py-1.5 rounded bg-white text-black hover:bg-neutral-200 font-bold transition cursor-pointer whitespace-nowrap">Accept All Cookies</button>
                </div>
            </div>
        </div>
    @endif
</body>
</html>
