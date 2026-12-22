<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Zagotechbd — Trusted Computer & Tech Shop in Bangladesh')</title>
    <meta name="description" content="@yield('meta_description', 'Shop laptops, desktop PCs, smartphones, 4K monitors, audio, peripherals, and PC components with official warranty and 64-district delivery across Bangladesh.')">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F2F2F2] text-neutral-900 antialiased flex flex-col min-h-screen font-sans">
    @php
        $cartCount = app(\App\Services\CartService::class)->count();
        $navCategories = \App\Models\Category::query()->active()->orderBy('sort_order')->get();
    @endphp

    {{-- 3-Tier Pure Black Sticky Header (Ryans Computers Inspired) --}}
    <header class="sticky top-0 z-40 bg-black text-white shadow-md">
        {{-- Tier 1: Top Utility Bar --}}
        <div class="border-b border-neutral-800/90 text-[11px] text-neutral-300">
            <div class="max-w-[1380px] mx-auto px-3 sm:px-5 h-9 flex items-center justify-between gap-4">
                <div class="flex items-center gap-4 overflow-x-auto no-scrollbar">
                    <a href="tel:09612000810" class="inline-flex items-center gap-1.5 whitespace-nowrap hover:text-[#72BF44] transition">
                        <span class="w-4 h-4 rounded-full bg-neutral-800 text-[#72BF44] inline-flex items-center justify-center">
                            <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </span>
                        <span class="font-medium text-white">09612-000810</span>
                    </a>
                    <a href="mailto:support@zagotechbd.com" class="hidden sm:inline-flex items-center gap-1.5 whitespace-nowrap hover:text-[#72BF44] transition">
                        <span class="w-4 h-4 rounded-full bg-neutral-800 text-[#72BF44] inline-flex items-center justify-center">
                            <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </span>
                        <span>support@zagotechbd.com</span>
                    </a>
                </div>
                <div class="flex items-center gap-4 shrink-0">
                    <a href="{{ route('order.track') }}" class="hidden md:inline-flex items-center gap-1 hover:text-[#72BF44] transition">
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
                    <a href="{{ url('/admin') }}" class="hidden sm:inline-flex items-center gap-1 text-[#72BF44] hover:text-white transition font-medium">
                        <span>Admin</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Tier 2: Main Header Bar --}}
        <div class="max-w-[1380px] mx-auto px-3 sm:px-5 py-2.5 flex flex-wrap md:flex-nowrap items-center justify-between gap-3">
            {{-- Brand Wordmark + Bangladesh Flag --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2 shrink-0 group">
                <span class="text-xl sm:text-2xl font-extrabold italic tracking-tight text-[#72BF44] group-hover:brightness-110 transition">
                    ZAGOTECHBD
                </span>
                <svg class="w-5 h-3.5 rounded-[2px] shrink-0 shadow-xs" viewBox="0 0 20 14" aria-label="Bangladesh">
                    <rect width="20" height="14" fill="#006A4E"/>
                    <circle cx="9" cy="7" r="4" fill="#F42A41"/>
                </svg>
            </a>

            {{-- Center Search Input + #72BF44 Submit Button --}}
            <form action="{{ route('shop.index') }}" method="GET" class="order-3 md:order-2 w-full md:flex-1 md:max-w-2xl">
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

            {{-- Right Actions: SYSTEM BUILDER + Icons with Red Counters --}}
            <div class="order-2 md:order-3 flex items-center gap-2.5 sm:gap-3.5 shrink-0">
                <a href="{{ route('pc-builder.index') }}" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded border border-[#72BF44] bg-black text-[#FFD700] hover:bg-[#72BF44] hover:text-black text-xs font-bold tracking-wide uppercase transition">
                    <span>System Builder</span>
                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
                </a>

                <a href="{{ route('cart.index') }}" aria-label="Shopping Cart" class="relative p-1.5 text-white hover:text-[#72BF44] transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9m12-9l2 9M9 22a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z"/>
                    </svg>
                    <span class="absolute -top-0.5 -right-1 min-w-[17px] h-[17px] px-1 rounded-full bg-[#DC3545] text-white text-[10px] font-bold flex items-center justify-center leading-none">
                        {{ $cartCount }}
                    </span>
                </a>

                <a href="{{ route('shop.index', ['sort' => 'featured']) }}" aria-label="Wishlist & Deals" class="relative p-1.5 text-white hover:text-[#72BF44] transition hidden sm:inline-flex">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                    <span class="absolute -top-0.5 -right-1 min-w-[17px] h-[17px] px-1 rounded-full bg-[#DC3545] text-white text-[10px] font-bold flex items-center justify-center leading-none">0</span>
                </a>

                <a href="{{ route('pc-builder.index') }}" aria-label="Compare & Build" class="relative p-1.5 text-white hover:text-[#72BF44] transition hidden sm:inline-flex">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                    </svg>
                    <span class="absolute -top-0.5 -right-1 min-w-[17px] h-[17px] px-1 rounded-full bg-[#DC3545] text-white text-[10px] font-bold flex items-center justify-center leading-none">0</span>
                </a>

                <a href="{{ url('/admin') }}" aria-label="Account & Admin" class="p-1.5 text-white hover:text-[#72BF44] transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </a>
            </div>
        </div>

        {{-- Tier 3: Horizontal Category Mega-Menu Bar --}}
        <nav aria-label="Primary categories" class="border-t border-neutral-800/90 bg-neutral-950">
            <div class="max-w-[1380px] mx-auto px-3 sm:px-5 h-10 flex items-center gap-4 sm:gap-5 overflow-x-auto no-scrollbar text-[12px] font-medium">
                <a href="{{ route('home') }}" aria-label="Home" class="shrink-0 {{ request()->routeIs('home') ? 'text-[#72BF44]' : 'text-neutral-200 hover:text-[#72BF44]' }} transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </a>
                <a href="{{ route('shop.index') }}" class="whitespace-nowrap {{ request()->routeIs('shop.index') && ! request('category') ? 'text-[#72BF44] font-semibold' : 'text-neutral-200 hover:text-[#72BF44]' }} transition">
                    All Products
                </a>
                @foreach($navCategories as $navCategory)
                    <a href="{{ route('shop.index', ['category' => $navCategory->slug]) }}" class="whitespace-nowrap {{ request('category') === $navCategory->slug ? 'text-[#72BF44] font-semibold' : 'text-neutral-200 hover:text-[#72BF44]' }} transition">
                        {{ $navCategory->name }}
                    </a>
                @endforeach
                <a href="{{ route('pc-builder.index') }}" class="whitespace-nowrap {{ request()->routeIs('pc-builder.*') ? 'text-[#FFD700] font-semibold' : 'text-neutral-200 hover:text-[#FFD700]' }} transition">
                    PC Builder
                </a>
                <a href="{{ route('shop.index', ['sort' => 'featured']) }}" class="whitespace-nowrap text-neutral-200 hover:text-[#72BF44] transition">
                    Featured Deals
                </a>
                <a href="{{ route('order.track') }}" class="whitespace-nowrap {{ request()->routeIs('order.track') ? 'text-[#72BF44] font-semibold' : 'text-neutral-200 hover:text-[#72BF44]' }} transition">
                    Track Order
                </a>
            </div>
        </nav>
    </header>

    @if(session('success'))
        <div class="max-w-[1380px] mx-auto w-full px-3 sm:px-5 mt-3">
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
        <div class="max-w-[1380px] mx-auto w-full px-3 sm:px-5 mt-3">
            <div class="rounded bg-red-50 border border-[#DC3545] px-4 py-2.5 text-sm text-red-800">
                {{ session('error') }}
            </div>
        </div>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Pure Black 4-Column Footer (Ryans Computers Inspired) --}}
    <footer class="bg-black text-neutral-400 mt-14 border-t border-neutral-900">
        <div class="max-w-[1380px] mx-auto px-3 sm:px-5 py-10 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8">
            {{-- Col 1: Logo, Socials, CTAs & Order Tracking --}}
            <div class="lg:col-span-4 space-y-4">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2">
                    <span class="text-xl font-extrabold italic tracking-tight text-[#72BF44]">ZAGOTECHBD</span>
                    <svg class="w-5 h-3.5 rounded-[2px]" viewBox="0 0 20 14" aria-hidden="true">
                        <rect width="20" height="14" fill="#006A4E"/>
                        <circle cx="9" cy="7" r="4" fill="#F42A41"/>
                    </svg>
                </a>

                <div class="flex items-center gap-2">
                    @foreach(['FB', 'YT', 'IG', 'IN', 'X'] as $social)
                        <a href="{{ route('home') }}" class="w-7 h-7 rounded-full bg-neutral-800 hover:bg-[#72BF44] text-neutral-200 hover:text-black text-[10px] font-bold flex items-center justify-center transition">
                            {{ $social }}
                        </a>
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

            {{-- Col 2: Company --}}
            <div class="lg:col-span-2">
                <h3 class="text-white text-sm font-bold mb-3">Company</h3>
                <ul class="space-y-2 text-xs">
                    <li><a href="{{ route('home') }}#showrooms" class="hover:text-[#72BF44] transition">About Us</a></li>
                    <li><a href="{{ route('home') }}#showrooms" class="hover:text-[#72BF44] transition">Branches &amp; Pickup</a></li>
                    <li><a href="{{ route('shop.index') }}" class="hover:text-[#72BF44] transition">Warranty Policy</a></li>
                    <li><a href="{{ route('pc-builder.index') }}" class="hover:text-[#72BF44] transition">PC Builder</a></li>
                    <li><a href="{{ route('shop.index', ['sort' => 'featured']) }}" class="hover:text-[#72BF44] transition">0% EMI Deals</a></li>
                    <li><a href="{{ url('/admin') }}" class="text-[#72BF44] hover:underline transition">Filament Admin</a></li>
                </ul>
            </div>

            {{-- Col 3: Policies --}}
            <div class="lg:col-span-3">
                <h3 class="text-white text-sm font-bold mb-3">Policies &amp; Help</h3>
                <ul class="space-y-2 text-xs">
                    <li><a href="{{ route('cart.index') }}" class="hover:text-[#72BF44] transition">Order Procedure</a></li>
                    <li><a href="{{ route('order.track') }}" class="hover:text-[#72BF44] transition">Track Your Order</a></li>
                    <li><a href="{{ route('shop.index') }}" class="hover:text-[#72BF44] transition">Return, Refund &amp; Cancellation</a></li>
                    <li><a href="{{ route('shop.index') }}" class="hover:text-[#72BF44] transition">Payment Methods</a></li>
                    <li><a href="{{ route('shop.index') }}" class="hover:text-[#72BF44] transition">Terms &amp; Conditions</a></li>
                    <li><a href="{{ route('shop.index') }}" class="hover:text-[#72BF44] transition">Privacy Policy</a></li>
                </ul>
            </div>

            {{-- Col 4: Contact Us --}}
            <div class="lg:col-span-3">
                <h3 class="text-white text-sm font-bold mb-3">Contact Us</h3>
                <ul class="space-y-2.5 text-xs leading-relaxed">
                    <li class="flex items-start gap-2">
                        <span class="text-[#72BF44] mt-0.5">&#9679;</span>
                        <span>Head Office: Kusholi Bhaban, 4th Floor, 238/1 Begum Rokeya Sarani, Dhaka-1207</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="text-[#72BF44]">&#9742;</span>
                        <a href="tel:09612000810" class="text-white font-semibold hover:text-[#72BF44]">Hotline: 09612-000810</a>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="text-[#25D366]">&#9993;</span>
                        <span>WhatsApp Support: +880 1711-000810</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="text-[#72BF44]">&#64;</span>
                        <span>support@zagotechbd.com</span>
                    </li>
                </ul>
            </div>
        </div>

        {{-- Bottom Payment & Copyright Strip --}}
        <div class="border-t border-neutral-800/90">
            <div class="max-w-[1380px] mx-auto px-3 sm:px-5 py-4 flex flex-col lg:flex-row items-center justify-between gap-4">
                <div class="flex flex-wrap items-center justify-center lg:justify-start gap-2 text-xs">
                    <span class="text-neutral-300 font-semibold mr-1">Pay With:</span>
                    @foreach(['bKash', 'Nagad', 'Rocket', 'Upay', 'Visa', 'Mastercard', 'Amex', 'BanglaQR'] as $gateway)
                        <span class="px-2.5 py-1 rounded bg-white text-neutral-900 font-bold text-[11px] tracking-tight">{{ $gateway }}</span>
                    @endforeach
                </div>
                <p class="text-xs text-neutral-500 text-center lg:text-right">
                    &copy; {{ date('Y') }} Zagotechbd. All rights reserved. Prices are subject to change without prior notice.
                </p>
            </div>
        </div>
    </footer>

    {{-- Floating WhatsApp Support Button --}}
    <a
        href="{{ route('order.track') }}"
        title="Customer Support & Order Tracking"
        aria-label="Customer Support"
        class="fixed bottom-5 right-5 z-40 w-12 h-12 rounded-full bg-[#25D366] hover:bg-[#1ebe5d] text-white shadow-lg flex items-center justify-center transition"
    >
        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
        </svg>
    </a>
</body>
</html>
