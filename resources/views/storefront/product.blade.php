@extends('layouts.storefront')

@section('title', $product->name.' — Zagotechbd')

@section('content')
    @php
        $discount = $product->discountPercent();
        $savings = ($product->compare_price && (float) $product->compare_price > (float) $product->price)
            ? (float) $product->compare_price - (float) $product->price
            : 0;
        $emiBase = $product->compare_price && (float) $product->compare_price > (float) $product->price
            ? (float) $product->compare_price
            : round((float) $product->price * 1.035);
        $monthlyEmi = round($emiBase / 12);
        $thumbnail = $product->thumbnailUrl();
        $colorOptions = $product->colorOptions();
        $sizeOptions = $product->sizeOptions();
        $variantMedia = $product->variantMediaList();
        $galleryUrls = collect($product->galleryUrls());
        $specs = is_array($product->specs) ? $product->specs : [];
        $initialColor = $colorOptions[0]['name'] ?? '';
        $initialSize = $sizeOptions[0]['name'] ?? '';
    @endphp

    <div class="max-w-[1380px] mx-auto px-3 sm:px-5 py-5 space-y-6">
        {{-- Breadcrumb --}}
        <nav class="text-xs text-neutral-500 flex flex-wrap items-center gap-1.5">
            <a href="{{ route('home') }}" class="hover:text-[#72BF44]">Home</a>
            <span>/</span>
            @if($product->category)
                <a href="{{ route('shop.index', ['category' => $product->category->slug]) }}" class="hover:text-[#72BF44]">{{ $product->category->name }}</a>
                <span>/</span>
            @endif
            @if($product->brand)
                <a href="{{ route('shop.index', ['brand' => $product->brand->slug]) }}" class="hover:text-[#72BF44]">{{ $product->brand->name }}</a>
                <span>/</span>
            @endif
            <span class="text-neutral-900 font-semibold truncate">{{ $product->name }}</span>
        </nav>

        {{-- Main White Product Hero Card (Stitch Product Details Design) --}}
        <section
            x-data="{
                defaultImage: @js($thumbnail ?? ''),
                activeImage: @js($thumbnail ?? ''),
                selectedColor: @js($initialColor),
                selectedSize: @js($initialSize),
                colors: @js($colorOptions),
                sizes: @js($sizeOptions),
                variants: @js($variantMedia),
                norm(val) {
                    return String(val ?? '').trim().toLowerCase();
                },
                findComboImage(color, size) {
                    const c = this.norm(color);
                    const s = this.norm(size);
                    if (!c && !s) return null;
                    const exact = this.variants.find(v => this.norm(v.color) === c && this.norm(v.size) === s && v.image_url);
                    if (exact) return exact.image_url;
                    return null;
                },
                findColorImage(color) {
                    const c = this.norm(color);
                    if (!c) return null;
                    const found = this.colors.find(item => this.norm(item.name) === c && item.image_url);
                    if (found) return found.image_url;
                    const variantOnlyColor = this.variants.find(v => this.norm(v.color) === c && !this.norm(v.size) && v.image_url);
                    return variantOnlyColor ? variantOnlyColor.image_url : null;
                },
                findSizeImage(size) {
                    const s = this.norm(size);
                    if (!s) return null;
                    const found = this.sizes.find(item => this.norm(item.name) === s && item.image_url);
                    if (found) return found.image_url;
                    const variantOnlySize = this.variants.find(v => !this.norm(v.color) && this.norm(v.size) === s && v.image_url);
                    return variantOnlySize ? variantOnlySize.image_url : null;
                },
                selectColor(name) {
                    this.selectedColor = name;
                    this.activeImage = this.findComboImage(name, this.selectedSize)
                        || this.findColorImage(name)
                        || this.findSizeImage(this.selectedSize)
                        || this.defaultImage;
                },
                selectSize(name) {
                    this.selectedSize = name;
                    this.activeImage = this.findComboImage(this.selectedColor, name)
                        || this.findSizeImage(name)
                        || this.findColorImage(this.selectedColor)
                        || this.defaultImage;
                },
                init() {
                    const initial = this.findComboImage(this.selectedColor, this.selectedSize)
                        || this.findColorImage(this.selectedColor)
                        || this.findSizeImage(this.selectedSize)
                        || this.defaultImage;
                    if (initial) this.activeImage = initial;
                }
            }"
            class="bg-white rounded border border-neutral-200 p-5 sm:p-7 grid grid-cols-1 lg:grid-cols-12 gap-8"
        >
            {{-- Left Gallery (5 cols) --}}
            <div class="lg:col-span-5">
                <div class="relative aspect-[4/3] rounded border border-neutral-200 bg-white flex items-center justify-center overflow-hidden p-4">
                    @if($product->is_featured)
                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-[2px] bg-[#FFC107] text-black text-xs font-bold">
                            New Arrival
                        </span>
                    @endif

                    @if($thumbnail || $galleryUrls->isNotEmpty())
                        <img
                            id="mainProductImage"
                            :src="activeImage || @js($galleryUrls->first() ?? '')"
                            src="{{ $thumbnail ?? $galleryUrls->first() }}"
                            alt="{{ $product->name }}"
                            class="w-full h-full object-contain transition duration-200"
                        >
                    @else
                        <div class="flex flex-col items-center justify-center text-neutral-400">
                            @include('components.category-icon', ['slug' => $product->category?->slug ?? 'tech', 'class' => 'w-28 h-28'])
                            <span class="mt-3 text-xs font-bold uppercase tracking-wider text-neutral-400">{{ $product->brand?->name ?? $product->category?->name }}</span>
                        </div>
                    @endif
                </div>

                @if($galleryUrls->count() > 1)
                    <div class="mt-3 flex flex-wrap gap-2">
                        @foreach($galleryUrls as $index => $imgUrl)
                            <button
                                type="button"
                                @click="activeImage = @js($imgUrl)"
                                :class="activeImage === @js($imgUrl) ? 'border-[#0E94C4] ring-1 ring-[#0E94C4]' : 'border-neutral-200 hover:border-[#0E94C4]'"
                                class="w-[calc(25%-6px)] aspect-[4/3] rounded border bg-white p-1 overflow-hidden cursor-pointer transition"
                            >
                                <img src="{{ $imgUrl }}" alt="{{ $product->name }}" class="w-full h-full object-contain">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Right Buy Box (7 cols) --}}
            <div class="lg:col-span-7 flex flex-col">
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-neutral-900 leading-tight">
                    {{ $product->name }}
                </h1>

                {{-- Metadata Pills --}}
                <div class="mt-3 flex flex-wrap items-center gap-2 text-xs">
                    <span class="px-2.5 py-1 rounded bg-neutral-100 border border-neutral-200 text-neutral-700 font-medium">
                        SKU: <strong>{{ $product->sku }}</strong>
                    </span>
                    @if($product->brand)
                        <a href="{{ route('shop.index', ['brand' => $product->brand->slug]) }}" class="px-2.5 py-1 rounded bg-neutral-100 border border-neutral-200 text-neutral-700 hover:border-[#72BF44] font-medium">
                            Brand: <strong>{{ $product->brand->name }}</strong>
                        </a>
                    @endif
                    @if($product->stock > 0)
                        <span class="px-2.5 py-1 rounded bg-[#72BF44] text-white font-bold">
                            In Stock &mdash; {{ $product->stock }} units
                        </span>
                    @else
                        <span class="px-2.5 py-1 rounded bg-[#DC3545] text-white font-bold">
                            Out of Stock
                        </span>
                    @endif
                    @if($product->warranty)
                        <span class="px-2.5 py-1 rounded bg-neutral-100 border border-neutral-200 text-neutral-700 font-medium">
                            {{ $product->warranty }}
                        </span>
                    @endif
                </div>

                {{-- Dual Price Cards Row (Special Cash Price vs Regular / EMI Price) --}}
                <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="rounded border-2 border-[#72BF44] bg-emerald-50/30 p-3.5 relative">
                        @if($discount)
                            <span class="absolute top-2.5 right-2.5 px-2 py-0.5 rounded-full bg-[#DC3545] text-white text-[11px] font-bold">
                                -{{ $discount }}%
                            </span>
                        @endif
                        <p class="text-xs font-bold text-[#5EA632]">Special Cash Price</p>
                        <div class="mt-1 flex items-baseline gap-2.5">
                            <span class="text-2xl sm:text-3xl font-extrabold text-neutral-950">
                                Tk {{ number_format((float) $product->price, 0) }}
                            </span>
                            @if($savings > 0)
                                <span class="text-sm text-neutral-400 line-through">
                                    Tk {{ number_format((float) $product->compare_price, 0) }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="rounded border border-neutral-300 bg-neutral-50 p-3.5">
                        <p class="text-xs font-semibold text-neutral-600">Regular / EMI Price</p>
                        <p class="mt-1 text-xl font-extrabold text-neutral-900">
                            Tk {{ number_format($emiBase, 0) }}
                        </p>
                        <p class="text-[11px] text-neutral-500 mt-0.5">
                            0% EMI from Tk {{ number_format($monthlyEmi, 0) }}/mo for 12 months
                        </p>
                    </div>
                </div>

                @if($savings > 0)
                    <div class="mt-3 rounded border border-amber-300 bg-amber-50 px-3.5 py-2 text-xs font-semibold text-[#5B2C8D] flex items-center gap-2">
                        <span>&#9889;</span>
                        <span>Save Extra Tk {{ number_format($savings, 0) }} on online bKash / Card payment</span>
                    </div>
                @endif

                {{-- Key Features --}}
                @if($specs !== [])
                    <div class="mt-5">
                        <h2 class="text-sm font-bold text-neutral-900 mb-2">Key Features</h2>
                        <ul class="space-y-1.5 text-xs sm:text-sm text-neutral-700">
                            @foreach(array_slice($specs, 0, 5, true) as $key => $val)
                                <li class="flex items-start gap-2">
                                    <span class="text-[#72BF44] font-bold mt-0.5">&#10003;</span>
                                    <span><strong>{{ $key }}:</strong> {{ $val }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @elseif($product->short_description)
                    <p class="mt-4 text-sm text-neutral-600 leading-relaxed">{{ $product->short_description }}</p>
                @endif

                {{-- Quantity Stepper + Add to Cart (Alpine Cart Drawer) + Buy Now --}}
                @if($product->stock > 0)
                    <form
                        x-data="{ qty: 1 }"
                        action="{{ route('cart.add') }}"
                        method="POST"
                        class="mt-6 flex flex-wrap items-center gap-2.5"
                    >
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        <div class="inline-flex items-center h-10 rounded border border-neutral-300 bg-white overflow-hidden">
                            <button type="button" @click="qty = Math.max(1, qty - 1)" class="w-9 h-full text-neutral-700 hover:bg-neutral-100 font-bold cursor-pointer">&minus;</button>
                            <input id="qtyInput" type="number" name="quantity" x-model.number="qty" min="1" max="{{ $product->stock }}" class="w-12 h-full text-center text-sm font-bold text-neutral-900 focus:outline-none">
                            <button type="button" @click="qty = Math.min({{ $product->stock }}, qty + 1)" class="w-9 h-full text-neutral-700 hover:bg-neutral-100 font-bold cursor-pointer">+</button>
                        </div>

                        <button
                            type="submit"
                            @click.prevent="$store.shop.addToCart({{ $product->id }}, qty)"
                            class="h-10 px-6 rounded bg-[#72BF44] hover:bg-[#5EA632] text-white text-sm font-bold transition cursor-pointer"
                        >
                            Add to Cart
                        </button>

                        <button type="submit" name="buy_now" value="1" class="h-10 px-6 rounded bg-black hover:bg-neutral-800 text-white text-sm font-bold transition cursor-pointer">
                            Buy Now
                        </button>

                        <button
                            type="button"
                            @click="$store.shop.toggleWishlist({{ $product->id }})"
                            :class="$store.shop.hasWishlist({{ $product->id }}) ? 'bg-[#DC3545] text-white border-[#DC3545]' : 'border-neutral-300 text-neutral-700 hover:border-[#DC3545] hover:text-[#DC3545]'"
                            class="h-10 px-3.5 rounded border text-xs font-bold inline-flex items-center gap-1.5 transition cursor-pointer"
                        >
                            <span>&hearts;</span>
                            <span x-text="$store.shop.hasWishlist({{ $product->id }}) ? 'Saved' : 'Favorite'">Favorite</span>
                        </button>

                        <button
                            type="button"
                            @click="$store.shop.toggleCompare({{ $product->id }})"
                            :class="$store.shop.hasCompare({{ $product->id }}) ? 'bg-[#0B2F56] text-white border-[#0B2F56]' : 'border-neutral-300 text-neutral-700 hover:border-[#0E94C4] hover:text-[#0E94C4]'"
                            class="h-10 px-3.5 rounded border text-xs font-bold inline-flex items-center gap-1.5 transition cursor-pointer"
                        >
                            <span>&#8644;</span>
                            <span x-text="$store.shop.hasCompare({{ $product->id }}) ? 'In Compare' : 'Compare'">Compare</span>
                        </button>

                        <a href="{{ route('pc-builder.index') }}" class="h-10 px-4 rounded border border-[#72BF44] text-[#5EA632] hover:bg-[#72BF44] hover:text-white text-xs font-bold inline-flex items-center gap-1.5 transition">
                            <span>Add to PC Build</span>
                        </a>
                    </form>
                @endif

                @if($colorOptions !== [])
                    <div class="mt-4">
                        <p class="text-xs font-bold text-neutral-700 mb-1.5">Available Colors: <span class="text-[#0B2F56]" x-text="selectedColor"></span></p>
                        <div class="flex flex-wrap items-center gap-2">
                            @foreach($colorOptions as $c)
                                <button
                                    type="button"
                                    @click="selectColor(@js($c['name']))"
                                    :class="norm(selectedColor) === norm(@js($c['name'])) ? 'border-[#0E94C4] ring-2 ring-[#0E94C4]/40 bg-sky-50/60' : 'border-neutral-300 bg-white opacity-90 hover:opacity-100 hover:border-[#0E94C4]'"
                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border text-[11px] font-semibold text-neutral-800 cursor-pointer transition"
                                >
                                    <span class="w-3.5 h-3.5 rounded-full border border-neutral-300 inline-block shrink-0" style="background: {{ $c['hex'] }};"></span>
                                    <span>{{ $c['name'] }}</span>
                                    @if($c['image_url'])
                                        <img src="{{ $c['image_url'] }}" alt="{{ $c['name'] }}" class="w-4 h-4 rounded-full object-cover border border-neutral-200 shrink-0">
                                    @endif
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if($sizeOptions !== [])
                    <div class="mt-4">
                        <p class="text-xs font-bold text-neutral-700 mb-1.5">Available Sizes: <span class="text-[#0B2F56]" x-text="selectedSize"></span></p>
                        <div class="flex flex-wrap items-center gap-2">
                            @foreach($sizeOptions as $s)
                                <button
                                    type="button"
                                    @click="selectSize(@js($s['name']))"
                                    :class="norm(selectedSize) === norm(@js($s['name'])) ? 'border-[#0E94C4] bg-[#0B2F56] text-white' : 'border-neutral-300 bg-white text-neutral-800 hover:border-[#0E94C4]'"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded border text-xs font-bold cursor-pointer transition"
                                >
                                    @if($s['image_url'])
                                        <img src="{{ $s['image_url'] }}" alt="{{ $s['name'] }}" class="w-4 h-4 rounded-xs object-cover border border-neutral-200 shrink-0">
                                    @endif
                                    <span>{{ $s['name'] }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Inline Trust Strip --}}
                <div class="mt-6 pt-4 border-t border-neutral-100 flex flex-wrap items-center gap-5 text-xs text-neutral-600">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="text-[#3EC327] font-bold">&#10003;</span>
                        <span>64-District Delivery</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="text-[#3EC327] font-bold">&#10003;</span>
                        <span>Official Brand Warranty</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="text-[#3EC327] font-bold">&#10003;</span>
                        <span>Free Dhaka Shipping over Tk 50,000</span>
                    </span>
                </div>
            </div>
        </section>

        {{-- Detailed Specification & Description Card --}}
        <section class="bg-white rounded border border-neutral-200 overflow-hidden">
            <div class="border-b border-neutral-200 px-5 flex items-center gap-6 overflow-x-auto no-scrollbar text-sm font-bold">
                <button type="button" data-tab="spec" onclick="switchProductTab('spec')" class="product-tab py-3.5 border-b-2 border-[#72BF44] text-neutral-950 whitespace-nowrap cursor-pointer">
                    Specification
                </button>
                <button type="button" data-tab="desc" onclick="switchProductTab('desc')" class="product-tab py-3.5 border-b-2 border-transparent text-neutral-500 hover:text-neutral-900 whitespace-nowrap cursor-pointer">
                    Description
                </button>
                <button type="button" data-tab="warranty" onclick="switchProductTab('warranty')" class="product-tab py-3.5 border-b-2 border-transparent text-neutral-500 hover:text-neutral-900 whitespace-nowrap cursor-pointer">
                    Warranty &amp; Support
                </button>
            </div>

            <div class="p-5 sm:p-6">
                {{-- Tab 1: Specification --}}
                <div id="tab-spec" class="product-tab-panel space-y-4">
                    <div class="rounded border border-neutral-200 overflow-hidden">
                        <div class="bg-[#EFEFEF] px-4 py-2 text-xs font-extrabold uppercase tracking-wider text-neutral-800">
                            Technical Specifications
                        </div>
                        @if($specs !== [])
                            <dl class="divide-y divide-neutral-200 text-sm">
                                @foreach($specs as $label => $value)
                                    <div class="grid grid-cols-1 sm:grid-cols-12 px-4 py-2.5 {{ $loop->even ? 'bg-neutral-50/70' : 'bg-white' }}">
                                        <dt class="sm:col-span-4 font-medium text-neutral-600">{{ $label }}</dt>
                                        <dd class="sm:col-span-8 font-semibold text-neutral-900">{{ $value }}</dd>
                                    </div>
                                @endforeach
                            </dl>
                        @else
                            <p class="p-4 text-sm text-neutral-600">Standard manufacturer specifications apply.</p>
                        @endif
                    </div>

                    <div class="rounded border border-neutral-200 overflow-hidden">
                        <div class="bg-[#EFEFEF] px-4 py-2 text-xs font-extrabold uppercase tracking-wider text-neutral-800">
                            General &amp; Warranty
                        </div>
                        <dl class="divide-y divide-neutral-200 text-sm">
                            <div class="grid grid-cols-1 sm:grid-cols-12 px-4 py-2.5 bg-white">
                                <dt class="sm:col-span-4 font-medium text-neutral-600">Product SKU</dt>
                                <dd class="sm:col-span-8 font-semibold text-neutral-900">{{ $product->sku }}</dd>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-12 px-4 py-2.5 bg-neutral-50/70">
                                <dt class="sm:col-span-4 font-medium text-neutral-600">Brand</dt>
                                <dd class="sm:col-span-8 font-semibold text-neutral-900">{{ $product->brand?->name ?? 'Official Brand' }}</dd>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-12 px-4 py-2.5 bg-white">
                                <dt class="sm:col-span-4 font-medium text-neutral-600">Warranty</dt>
                                <dd class="sm:col-span-8 font-semibold text-neutral-900">{{ $product->warranty ?? 'Official Brand Warranty' }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>

                {{-- Tab 2: Description --}}
                <div id="tab-desc" class="product-tab-panel hidden text-sm text-neutral-700 leading-relaxed whitespace-pre-line">
                    {{ $product->description ?: $product->short_description ?: 'No additional description available for this product.' }}
                </div>

                {{-- Tab 3: Warranty --}}
                <div id="tab-warranty" class="product-tab-panel hidden text-sm text-neutral-700 space-y-2 leading-relaxed">
                    <p><strong>Warranty Coverage:</strong> {{ $product->warranty ?? 'Official Manufacturer Warranty' }}</p>
                    <p>All products sold by Zagotechbd are 100% genuine with authorized warranty support at our Dhaka &amp; Chattogram showrooms.</p>
                    <p>For warranty claims or technical assistance, call <strong>09612-000810</strong> or email <strong>support@zagotechbd.com</strong>.</p>
                </div>
            </div>
        </section>

        {{-- Customer Product Reviews Section --}}
        @php
            $reviews = $product->relationLoaded('approvedReviews') ? $product->approvedReviews : $product->approvedReviews()->get();
            $avgRating = $reviews->count() > 0 ? round((float) $reviews->avg('rating'), 1) : 0;
        @endphp
        <section class="bg-white rounded border border-neutral-200 p-5 sm:p-6">
            <div class="flex flex-wrap items-center justify-between gap-3 pb-4 mb-5 border-b border-neutral-200">
                <div>
                    <h2 class="text-lg font-extrabold text-neutral-900">Customer Reviews</h2>
                    <p class="text-xs text-neutral-500 mt-0.5">
                        @if($reviews->count() > 0)
                            <span class="text-[#FFC107] font-bold">{{ str_repeat('★', (int) round($avgRating)) }}</span>
                            <strong>{{ $avgRating }}/5</strong> based on {{ $reviews->count() }} verified {{ \Illuminate\Support\Str::plural('review', $reviews->count()) }}
                        @else
                            No reviews yet — be the first to review this product!
                        @endif
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-7 space-y-3">
                    @forelse($reviews as $review)
                        <div class="rounded border border-neutral-200 bg-[#FAFAFA] p-4">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-bold text-sm text-neutral-900">{{ $review->reviewer_name }}</span>
                                <span class="text-xs text-[#FFC107] font-bold">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</span>
                            </div>
                            @if($review->title)
                                <p class="text-xs font-bold text-neutral-800 mt-1">{{ $review->title }}</p>
                            @endif
                            <p class="text-xs sm:text-sm text-neutral-600 mt-1 leading-relaxed">{{ $review->comment }}</p>
                            <p class="text-[10px] text-neutral-400 mt-2">{{ $review->created_at?->format('d M Y') }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-neutral-500">Share your experience using this product to help other buyers.</p>
                    @endforelse
                </div>

                <div class="lg:col-span-5">
                    <form action="{{ route('product.review', $product) }}" method="POST" class="rounded border border-neutral-200 bg-neutral-50 p-4 space-y-3">
                        @csrf
                        <h3 class="text-sm font-extrabold text-neutral-900">Write a Review</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <input type="text" name="reviewer_name" value="{{ old('reviewer_name') }}" placeholder="Your Name *" required class="h-9 px-3 rounded border border-neutral-300 bg-white text-xs">
                            <input type="email" name="reviewer_email" value="{{ old('reviewer_email') }}" placeholder="Your Email *" required class="h-9 px-3 rounded border border-neutral-300 bg-white text-xs">
                        </div>
                        <select name="rating" required class="w-full h-9 px-3 rounded border border-neutral-300 bg-white text-xs">
                            <option value="5">★★★★★ — Excellent (5/5)</option>
                            <option value="4">★★★★☆ — Good (4/5)</option>
                            <option value="3">★★★☆☆ — Average (3/5)</option>
                            <option value="2">★★☆☆☆ — Fair (2/5)</option>
                            <option value="1">★☆☆☆☆ — Poor (1/5)</option>
                        </select>
                        <input type="text" name="title" value="{{ old('title') }}" placeholder="Review Headline (optional)" class="w-full h-9 px-3 rounded border border-neutral-300 bg-white text-xs">
                        <textarea name="comment" rows="3" placeholder="Write your honest feedback *" required class="w-full p-3 rounded border border-neutral-300 bg-white text-xs">{{ old('comment') }}</textarea>
                        <button type="submit" class="w-full h-9 rounded bg-[#72BF44] hover:bg-[#5EA632] text-white text-xs font-bold transition cursor-pointer">
                            Submit Review
                        </button>
                    </form>
                </div>
            </div>
        </section>

        {{-- Related Products --}}
        @if($relatedProducts->isNotEmpty())
            <section>
                <div class="ryans-section-bar">
                    <h2 class="ryans-section-tag">Related Products</h2>
                    <a href="{{ route('shop.index', ['category' => $product->category?->slug]) }}" class="text-xs font-semibold text-[#72BF44] hover:underline pb-1.5">
                        View category &rsaquo;
                    </a>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
                    @foreach($relatedProducts as $related)
                        <x-product-card :product="$related" variant="home" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    <script>
        function switchProductTab(tabName) {
            document.querySelectorAll('.product-tab-panel').forEach(p => p.classList.add('hidden'));
            document.getElementById('tab-' + tabName)?.classList.remove('hidden');
            document.querySelectorAll('.product-tab').forEach(btn => {
                const active = btn.dataset.tab === tabName;
                btn.classList.toggle('border-[#72BF44]', active);
                btn.classList.toggle('text-neutral-950', active);
                btn.classList.toggle('border-transparent', !active);
                btn.classList.toggle('text-neutral-500', !active);
            });
        }
    </script>
@endsection
