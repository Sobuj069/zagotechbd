@props(['product', 'variant' => 'home'])

@php
    $discount = $product->discountPercent();
    $savings = ($product->compare_price && (float) $product->compare_price > (float) $product->price)
        ? (float) $product->compare_price - (float) $product->price
        : 0;
    $thumbnail = $product->thumbnailUrl();
    $categorySlug = $product->category?->slug ?? 'tech';
    $specsList = is_array($product->specs) ? array_slice($product->specs, 0, 4, true) : [];
    $colorSwatches = is_array($product->colors) ? array_values($product->colors) : [];
@endphp

@if($variant === 'catalog')
    {{-- Dense Retail Catalog Card with Always-Visible Ryans Fav & Compare Icons --}}
    <article class="group bg-white rounded border border-neutral-200 hover:border-[#0E94C4] hover:shadow-md transition flex flex-col overflow-hidden">
        <div class="relative p-3 pb-2 bg-white">
            <div class="flex items-center justify-between gap-1 mb-1">
                @if($product->is_featured)
                    <span class="px-2 py-0.5 rounded-[2px] bg-[#FFC107] text-black text-[10px] font-bold">New Arrival</span>
                @elseif($product->stock > 0)
                    <span class="px-2 py-0.5 rounded-[2px] bg-[#0E94C4] text-white text-[10px] font-bold">In Stock</span>
                @else
                    <span class="px-2 py-0.5 rounded-[2px] bg-neutral-700 text-white text-[10px] font-bold">Out of Stock</span>
                @endif

                @if($discount)
                    <span class="px-1.5 py-0.5 rounded-[2px] bg-[#DC3545] text-white text-[10px] font-bold">-{{ $discount }}%</span>
                @endif
            </div>

            {{-- Ryans-Style Favorite & Compare Icons --}}
            <div class="absolute top-9 right-2 z-10 flex flex-col gap-1">
                <button
                    type="button"
                    @click.prevent="$store.shop.toggleWishlist({{ $product->id }})"
                    :class="$store.shop.hasWishlist({{ $product->id }}) ? 'bg-[#DC3545] text-white border-[#DC3545]' : 'bg-white/95 text-neutral-600 border-neutral-200 hover:text-[#DC3545] hover:border-[#DC3545]'"
                    title="Add to Favorites"
                    aria-label="Add to Favorites"
                    class="w-7 h-7 rounded-full border shadow-xs flex items-center justify-center transition cursor-pointer"
                >
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                </button>
                <button
                    type="button"
                    @click.prevent="$store.shop.toggleCompare({{ $product->id }})"
                    :class="$store.shop.hasCompare({{ $product->id }}) ? 'bg-[#0B2F56] text-white border-[#0B2F56]' : 'bg-white/95 text-neutral-600 border-neutral-200 hover:text-[#0E94C4] hover:border-[#0E94C4]'"
                    title="Add to Compare"
                    aria-label="Add to Compare"
                    class="w-7 h-7 rounded-full border shadow-xs flex items-center justify-center transition cursor-pointer"
                >
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                    </svg>
                </button>
            </div>

            <a href="{{ route('product.show', $product) }}" class="block aspect-[4/3] flex items-center justify-center overflow-hidden rounded bg-white">
                @if($thumbnail)
                    <img src="{{ $thumbnail }}" alt="{{ $product->name }}" class="w-full h-full object-contain p-2 group-hover:scale-105 transition duration-300">
                @else
                    <div class="flex flex-col items-center justify-center text-neutral-400">
                        @include('components.category-icon', ['slug' => $categorySlug, 'class' => 'w-14 h-14'])
                    </div>
                @endif
            </a>
        </div>

        <div class="px-3.5 pb-3.5 pt-1 flex-1 flex flex-col border-t border-neutral-100">
            <a href="{{ route('product.show', $product) }}" class="font-bold text-[13px] text-neutral-900 leading-snug line-clamp-2 hover:text-[#0E94C4] transition">
                {{ $product->name }}
            </a>

            @if($colorSwatches !== [])
                <div class="mt-1.5 flex items-center gap-1">
                    @foreach(array_slice($colorSwatches, 0, 5) as $swatch)
                        <span title="{{ $swatch['name'] ?? '' }}" class="w-3 h-3 rounded-full border border-neutral-300 inline-block" style="background: {{ $swatch['hex'] ?? '#0f172a' }};"></span>
                    @endforeach
                </div>
            @endif

            @if($specsList !== [])
                <ul class="mt-2 space-y-1 text-[11px] text-neutral-600 leading-tight">
                    @foreach($specsList as $specKey => $specVal)
                        <li class="flex items-start gap-1.5">
                            <span class="text-neutral-400">&bull;</span>
                            <span class="line-clamp-1">{{ $specVal }}</span>
                        </li>
                    @endforeach
                </ul>
            @elseif($product->short_description)
                <p class="mt-2 text-[11px] text-neutral-600 line-clamp-2">{{ $product->short_description }}</p>
            @endif

            <div class="mt-auto pt-3 border-t border-neutral-100">
                <div class="flex items-baseline gap-2">
                    <span class="text-[15px] font-extrabold text-neutral-900">Tk {{ number_format((float) $product->price, 0) }}</span>
                    @if($savings > 0)
                        <span class="text-[11px] text-neutral-400 line-through">Tk {{ number_format((float) $product->compare_price, 0) }}</span>
                    @endif
                </div>

                @if($savings > 0)
                    <p class="mt-0.5 text-[11px] font-semibold text-[#5B2C8D]">
                        Save Extra Tk {{ number_format($savings, 0) }} on online order
                    </p>
                @endif

                <div class="mt-2.5 flex items-center gap-1.5">
                    @if($product->stock > 0)
                        <form action="{{ route('cart.add') }}" method="POST" @submit.prevent="$store.shop.addToCart({{ $product->id }}, 1)" class="flex-1">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="w-full h-8 rounded bg-[#0E94C4] hover:bg-[#0A78A0] text-white text-xs font-bold transition cursor-pointer">
                                Add to Cart
                            </button>
                        </form>
                    @else
                        <span class="flex-1 h-8 rounded bg-neutral-200 text-neutral-500 text-xs font-bold flex items-center justify-center">
                            Out of Stock
                        </span>
                    @endif
                    <button
                        type="button"
                        @click="$store.shop.toggleCompare({{ $product->id }})"
                        :class="$store.shop.hasCompare({{ $product->id }}) ? 'bg-[#0B2F56] text-white border-[#0B2F56]' : 'border-neutral-300 text-neutral-600 hover:border-[#0E94C4] hover:text-[#0E94C4]'"
                        title="Add to Compare"
                        class="w-8 h-8 rounded border flex items-center justify-center transition cursor-pointer"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </article>
@else
    {{-- Homepage Card with Visible Ryans-Style Fav, Compare & Cart Icons --}}
    <article class="group relative bg-white rounded border border-neutral-200 hover:border-[#0E94C4] hover:shadow-md transition flex flex-col overflow-hidden">
        <div class="relative p-3 pb-2 bg-white">
            @if($product->is_featured)
                <span class="absolute top-2 left-2 z-10 px-2 py-0.5 rounded-[2px] bg-[#FFC107] text-black text-[10px] font-bold shadow-xs">
                    New
                </span>
            @elseif($discount)
                <span class="absolute top-2 left-2 z-10 px-1.5 py-0.5 rounded-[2px] bg-[#DC3545] text-white text-[10px] font-bold shadow-xs">
                    -{{ $discount }}%
                </span>
            @elseif($product->stock <= 0)
                <span class="absolute top-2 left-2 z-10 px-2 py-0.5 rounded-[2px] bg-neutral-800 text-white text-[10px] font-bold">
                    Out
                </span>
            @endif

            {{-- Always-Visible Ryans-Style Favorite & Compare Icons --}}
            <div class="absolute top-2 right-2 z-10 flex flex-col gap-1">
                <button
                    type="button"
                    @click.prevent="$store.shop.toggleWishlist({{ $product->id }})"
                    :class="$store.shop.hasWishlist({{ $product->id }}) ? 'bg-[#DC3545] text-white border-[#DC3545]' : 'bg-white/95 text-neutral-600 border-neutral-200 hover:text-[#DC3545] hover:border-[#DC3545]'"
                    title="Add to Favorites"
                    aria-label="Add to Favorites"
                    class="w-7 h-7 rounded-full border shadow-xs flex items-center justify-center transition cursor-pointer"
                >
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                </button>
                <button
                    type="button"
                    @click.prevent="$store.shop.toggleCompare({{ $product->id }})"
                    :class="$store.shop.hasCompare({{ $product->id }}) ? 'bg-[#0B2F56] text-white border-[#0B2F56]' : 'bg-white/95 text-neutral-600 border-neutral-200 hover:text-[#0E94C4] hover:border-[#0E94C4]'"
                    title="Add to Compare"
                    aria-label="Add to Compare"
                    class="w-7 h-7 rounded-full border shadow-xs flex items-center justify-center transition cursor-pointer"
                >
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                    </svg>
                </button>
                @if($product->stock > 0)
                    <button
                        type="button"
                        @click.prevent="$store.shop.addToCart({{ $product->id }}, 1)"
                        title="Add to Cart"
                        aria-label="Add to Cart"
                        class="w-7 h-7 rounded-full bg-white/95 border border-neutral-200 shadow-xs text-neutral-600 hover:bg-[#0E94C4] hover:text-white hover:border-[#0E94C4] flex items-center justify-center transition cursor-pointer opacity-0 group-hover:opacity-100"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9m12-9l2 9"/>
                        </svg>
                    </button>
                @endif
            </div>

            <a href="{{ route('product.show', $product) }}" class="block aspect-square flex items-center justify-center overflow-hidden rounded bg-white">
                @if($thumbnail)
                    <img src="{{ $thumbnail }}" alt="{{ $product->name }}" class="w-full h-full object-contain p-2 group-hover:scale-105 transition duration-300">
                @else
                    <div class="flex flex-col items-center justify-center text-neutral-400">
                        @include('components.category-icon', ['slug' => $categorySlug, 'class' => 'w-14 h-14'])
                    </div>
                @endif
            </a>
        </div>

        <div class="px-2.5 pb-3 pt-1 flex-1 flex flex-col text-center">
            <p class="text-[11px] font-bold text-neutral-800">
                {{ $product->brand?->name }} {{ \Illuminate\Support\Str::singular($product->category?->name ?? 'Tech') }}
            </p>
            <a href="{{ route('product.show', $product) }}" title="{{ $product->name }}" class="mt-1 text-[12px] text-neutral-700 leading-snug line-clamp-2 hover:text-[#0E94C4] transition">
                {{ $product->name }}
            </a>
            @if($colorSwatches !== [])
                <div class="mt-1.5 flex items-center justify-center gap-1">
                    @foreach(array_slice($colorSwatches, 0, 5) as $swatch)
                        <span title="{{ $swatch['name'] ?? '' }}" class="w-2.5 h-2.5 rounded-full border border-neutral-300 inline-block" style="background: {{ $swatch['hex'] ?? '#0f172a' }};"></span>
                    @endforeach
                </div>
            @endif
            <div class="mt-auto pt-2.5">
                <p class="text-[14px] font-extrabold text-neutral-950">
                    Tk {{ number_format((float) $product->price, 0) }}
                </p>
                @if($savings > 0)
                    <p class="mt-0.5 text-[10px] font-semibold text-[#5B2C8D] leading-tight">
                        Save Extra Tk {{ number_format($savings, 0) }} on online order
                    </p>
                @endif
            </div>
        </div>
    </article>
@endif
