@extends('layouts.storefront')

@section('title', $product->name.' — New Tech')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <nav class="text-xs text-slate-500 mb-6 flex items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-indigo-600">Home</a>
            <span>/</span>
            <a href="{{ route('shop.index', ['category' => $product->category?->slug]) }}" class="hover:text-indigo-600">{{ $product->category?->name }}</a>
            <span>/</span>
            <span class="text-slate-900 font-medium truncate">{{ $product->name }}</span>
        </nav>

        <div class="bg-white rounded-3xl border border-slate-200 p-6 lg:p-10 grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-6">
                <div class="aspect-[4/3] rounded-2xl bg-gradient-to-br from-slate-100 via-slate-50 to-indigo-50 flex flex-col items-center justify-center overflow-hidden border border-slate-100">
                    @if($product->thumbnailUrl())
                        <img src="{{ $product->thumbnailUrl() }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                    @else
                        <svg class="w-28 h-28 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                        </svg>
                        <span class="mt-3 text-sm font-medium text-slate-400 uppercase tracking-wider">{{ $product->brand?->name ?? $product->category?->name }}</span>
                    @endif
                </div>
            </div>

            <div class="lg:col-span-6 flex flex-col">
                <div class="flex flex-wrap items-center gap-2 text-xs mb-3">
                    @if($product->brand)
                        <a href="{{ route('shop.index', ['brand' => $product->brand->slug]) }}" class="px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-700 font-semibold">{{ $product->brand->name }}</a>
                    @endif
                    <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 font-medium">SKU: {{ $product->sku }}</span>
                    @if($product->stock > 0)
                        <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 font-semibold">In Stock ({{ $product->stock }})</span>
                    @else
                        <span class="px-2.5 py-1 rounded-full bg-rose-50 text-rose-700 font-semibold">Out of Stock</span>
                    @endif
                </div>

                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">{{ $product->name }}</h1>
                @if($product->short_description)
                    <p class="mt-3 text-slate-600 leading-relaxed">{{ $product->short_description }}</p>
                @endif

                <div class="mt-6 flex items-baseline gap-3">
                    <span class="text-3xl font-bold text-slate-900">৳{{ number_format((float) $product->price, 0) }}</span>
                    @if($product->compare_price && (float) $product->compare_price > (float) $product->price)
                        <span class="text-lg text-slate-400 line-through">৳{{ number_format((float) $product->compare_price, 0) }}</span>
                        <span class="px-2 py-0.5 rounded-full bg-rose-600 text-white text-xs font-bold">Save {{ $product->discountPercent() }}%</span>
                    @endif
                </div>

                @if($product->warranty)
                    <div class="mt-5 rounded-xl bg-slate-50 border border-slate-200 px-4 py-3 text-sm text-slate-700 flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-indigo-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        <span><strong>Warranty:</strong> {{ $product->warranty }}</span>
                    </div>
                @endif

                @if($product->stock > 0)
                    <form action="{{ route('cart.add') }}" method="POST" class="mt-6 flex flex-wrap items-center gap-3">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <div class="flex items-center">
                            <label for="quantity" class="sr-only">Quantity</label>
                            <input id="quantity" type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="w-20 h-12 rounded-xl border border-slate-300 text-center font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <button type="submit" class="flex-1 min-w-[200px] h-12 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700 transition cursor-pointer shadow-md shadow-indigo-600/20">
                            Add to Cart
                        </button>
                    </form>
                @endif

                @if($product->description)
                    <div class="mt-8 border-t border-slate-100 pt-6">
                        <h2 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-2">Overview</h2>
                        <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $product->description }}</p>
                    </div>
                @endif
            </div>
        </div>

        @if(! empty($product->specs))
            <section class="mt-8 bg-white rounded-3xl border border-slate-200 p-6 lg:p-8">
                <h2 class="text-xl font-bold text-slate-900 mb-5">Technical Specifications</h2>
                <dl class="divide-y divide-slate-100">
                    @foreach($product->specs as $label => $value)
                        <div class="py-3 grid grid-cols-1 sm:grid-cols-3 gap-2 text-sm">
                            <dt class="font-medium text-slate-500">{{ $label }}</dt>
                            <dd class="sm:col-span-2 font-semibold text-slate-900">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
            </section>
        @endif

        @if($relatedProducts->isNotEmpty())
            <section class="mt-14">
                <h2 class="text-2xl font-bold text-slate-900 mb-6">Related Products</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach($relatedProducts as $related)
                        <x-product-card :product="$related" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
