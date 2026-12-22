@props(['product'])

@php
    $discount = $product->discountPercent();
    $thumbnail = $product->thumbnailUrl();
    $categorySlug = $product->category?->slug ?? 'tech';
@endphp

<article class="group bg-white rounded-2xl border border-slate-200 overflow-hidden flex flex-col hover:border-indigo-300 hover:shadow-lg hover:shadow-indigo-500/5 transition">
    <a href="{{ route('product.show', $product) }}" class="relative block aspect-[4/3] bg-gradient-to-br from-slate-100 via-slate-50 to-indigo-50/60 overflow-hidden">
        @if($thumbnail)
            <img src="{{ $thumbnail }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
        @else
            <div class="w-full h-full flex flex-col items-center justify-center text-slate-400 group-hover:text-indigo-600 transition">
                @switch($categorySlug)
                    @case('laptops')
                        <svg class="w-16 h-16" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h14a2 2 0 012 2v10H3V5zm-1 10h20l-1.5 3.5a1 1 0 01-.92.6H4.42a1 1 0 01-.92-.6L2 15z"/>
                        </svg>
                        @break
                    @case('smartphones')
                        <svg class="w-16 h-16" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 2h10a2 2 0 012 2v16a2 2 0 01-2 2H7a2 2 0 01-2-2V4a2 2 0 012-2zm5 16h.01"/>
                        </svg>
                        @break
                    @case('monitors')
                        <svg class="w-16 h-16" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h14a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V5zm5 15h8m-4-4v4"/>
                        </svg>
                        @break
                    @case('audio')
                        <svg class="w-16 h-16" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 13a8 8 0 0116 0m0 0v3a2 2 0 01-2 2h-1a1 1 0 01-1-1v-4a1 1 0 011-1h3zm-16 0v3a2 2 0 002 2h1a1 1 0 001-1v-4a1 1 0 00-1-1H4z"/>
                        </svg>
                        @break
                    @default
                        <svg class="w-16 h-16" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                        </svg>
                @endswitch
                <span class="mt-2 text-[11px] font-medium uppercase tracking-wider text-slate-400">{{ $product->brand?->name ?? $product->category?->name }}</span>
            </div>
        @endif

        <div class="absolute top-3 left-3 flex flex-col gap-1.5">
            @if($discount)
                <span class="px-2 py-0.5 text-[11px] font-bold rounded-full bg-rose-600 text-white shadow-sm">-{{ $discount }}%</span>
            @endif
            @if($product->is_featured)
                <span class="px-2 py-0.5 text-[11px] font-semibold rounded-full bg-slate-900/90 text-white">Featured</span>
            @endif
        </div>

        @if($product->stock <= 0)
            <span class="absolute top-3 right-3 px-2 py-0.5 text-[11px] font-semibold rounded-full bg-slate-800 text-white">Out of Stock</span>
        @elseif($product->stock <= 5)
            <span class="absolute top-3 right-3 px-2 py-0.5 text-[11px] font-semibold rounded-full bg-amber-500 text-white">Low Stock</span>
        @endif
    </a>

    <div class="p-4 flex-1 flex flex-col">
        <div class="flex items-center justify-between text-xs text-slate-500 mb-1.5">
            <span>{{ $product->category?->name }}</span>
            <span class="font-medium text-indigo-600">{{ $product->brand?->name }}</span>
        </div>

        <a href="{{ route('product.show', $product) }}" class="font-semibold text-sm text-slate-900 leading-snug line-clamp-2 hover:text-indigo-600 transition">
            {{ $product->name }}
        </a>

        <div class="mt-auto pt-4 flex items-end justify-between gap-2">
            <div>
                <p class="text-base font-bold text-slate-900">৳{{ number_format((float) $product->price, 0) }}</p>
                @if($product->compare_price && (float) $product->compare_price > (float) $product->price)
                    <p class="text-xs text-slate-400 line-through">৳{{ number_format((float) $product->compare_price, 0) }}</p>
                @endif
            </div>

            @if($product->stock > 0)
                <form action="{{ route('cart.add') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="px-3 py-2 rounded-xl bg-slate-900 text-white text-xs font-semibold hover:bg-indigo-600 transition cursor-pointer">
                        Add
                    </button>
                </form>
            @else
                <span class="px-3 py-2 rounded-xl bg-slate-100 text-slate-400 text-xs font-semibold">Sold Out</span>
            @endif
        </div>
    </div>
</article>
