<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'New Tech — Premium Tech & Gadgets Store')</title>
    <meta name="description" content="@yield('meta_description', 'Shop laptops, smartphones, monitors, audio, peripherals, and PC components with official warranty in Bangladesh.')">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900 antialiased flex flex-col min-h-screen">
    @php
        $cartCount = app(\App\Services\CartService::class)->count();
        $navCategories = \App\Models\Category::query()->active()->orderBy('sort_order')->limit(6)->get();
    @endphp

    <div class="bg-slate-950 text-slate-300 text-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-9 flex items-center justify-between">
            <p class="truncate">Official warranty • Free delivery in Dhaka on orders over ৳50,000</p>
            <div class="flex items-center gap-4 shrink-0">
                <a href="{{ route('shop.index') }}" class="hover:text-white transition">Track Deals</a>
                <a href="{{ url('/admin') }}" class="text-indigo-300 hover:text-indigo-200 font-medium transition">Admin Panel</a>
            </div>
        </div>
    </div>

    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="h-16 flex items-center justify-between gap-4">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0 group">
                    <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-600 to-cyan-500 text-white flex items-center justify-center shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                        </svg>
                    </span>
                    <span class="font-bold text-lg tracking-tight text-slate-900">New <span class="text-indigo-600">Tech</span></span>
                </a>

                <form action="{{ route('shop.index') }}" method="GET" class="hidden md:flex flex-1 max-w-xl">
                    <div class="relative w-full">
                        <input
                            type="search"
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="Search laptops, monitors, SSDs, SKU..."
                            class="w-full h-10 pl-4 pr-11 rounded-xl border border-slate-200 bg-slate-50 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition"
                        >
                        <button type="submit" aria-label="Search" class="absolute right-1.5 top-1.5 h-7 w-7 rounded-lg bg-indigo-600 text-white flex items-center justify-center hover:bg-indigo-700 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 110-15 7.5 7.5 0 010 15z"/>
                            </svg>
                        </button>
                    </div>
                </form>

                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route('shop.index') }}" class="hidden sm:inline-flex items-center px-3 py-2 text-sm font-medium text-slate-700 hover:text-indigo-600 transition">Shop</a>
                    <a href="{{ route('cart.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-slate-900 text-white text-sm font-medium hover:bg-indigo-600 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9m12-9l2 9M9 22a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z"/>
                        </svg>
                        <span>Cart</span>
                        <span class="px-1.5 py-0.5 text-xs font-semibold rounded-md bg-white/20">{{ $cartCount }}</span>
                    </a>
                </div>
            </div>

            @if($navCategories->isNotEmpty())
                <nav class="flex items-center gap-5 overflow-x-auto py-2.5 text-sm border-t border-slate-100">
                    <a href="{{ route('shop.index') }}" class="whitespace-nowrap font-medium {{ request()->routeIs('shop.index') && ! request('category') ? 'text-indigo-600' : 'text-slate-600 hover:text-indigo-600' }}">All Products</a>
                    @foreach($navCategories as $navCategory)
                        <a href="{{ route('shop.index', ['category' => $navCategory->slug]) }}" class="whitespace-nowrap font-medium {{ request('category') === $navCategory->slug ? 'text-indigo-600' : 'text-slate-600 hover:text-indigo-600' }}">
                            {{ $navCategory->name }}
                        </a>
                    @endforeach
                </nav>
            @endif
        </div>
    </header>

    @if(session('success'))
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-4">
            <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 flex items-center justify-between gap-4">
                <span>{{ session('success') }}</span>
                <a href="{{ route('cart.index') }}" class="font-semibold underline hover:text-emerald-950 whitespace-nowrap">View Cart</a>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-4">
            <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800">
                {{ session('error') }}
            </div>
        </div>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="bg-slate-950 text-slate-400 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="md:col-span-2">
                <div class="flex items-center gap-2.5 text-white font-bold text-lg">
                    <span class="w-8 h-8 rounded-lg bg-gradient-to-br from-indigo-600 to-cyan-500 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                        </svg>
                    </span>
                    <span>New Tech</span>
                </div>
                <p class="mt-3 text-sm max-w-md leading-relaxed">
                    Trusted tech destination for laptops, flagship smartphones, monitors, audio, peripherals, and custom PC components with official warranty support.
                </p>
            </div>
            <div>
                <h3 class="text-white text-sm font-semibold mb-3">Shop</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('shop.index') }}" class="hover:text-white transition">All Products</a></li>
                    @foreach($navCategories->take(4) as $footerCategory)
                        <li><a href="{{ route('shop.index', ['category' => $footerCategory->slug]) }}" class="hover:text-white transition">{{ $footerCategory->name }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h3 class="text-white text-sm font-semibold mb-3">Payments & Admin</h3>
                <ul class="space-y-2 text-sm">
                    <li>Cash on Delivery (COD)</li>
                    <li>bKash / Nagad / Card</li>
                    <li><a href="{{ route('cart.index') }}" class="hover:text-white transition">Shopping Cart</a></li>
                    <li><a href="{{ url('/admin') }}" class="text-indigo-400 hover:text-indigo-300 transition">Filament Admin</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-slate-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 text-xs flex flex-col sm:flex-row justify-between gap-2">
                <span>&copy; {{ date('Y') }} New Tech. All rights reserved.</span>
                <span>Built with Laravel 13, MySQL &amp; Filament</span>
            </div>
        </div>
    </footer>
</body>
</html>
