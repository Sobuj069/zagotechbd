@extends('layouts.storefront')

@section('title', 'Compare Products — Zagotechbd')

@section('content')
    <div class="max-w-[1380px] mx-auto px-3 sm:px-5 py-6 space-y-5">
        <div class="ryans-section-bar">
            <h1 class="ryans-section-tag">Product Comparison ({{ $products->count() }}/4)</h1>
            @if($products->isNotEmpty())
                <form action="{{ route('compare.clear') }}" method="POST" class="pb-1.5">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs font-bold text-[#DC3545] hover:underline cursor-pointer">Clear All</button>
                </form>
            @endif
        </div>

        @if($products->isEmpty())
            <div class="bg-white rounded-md border border-neutral-200 p-10 text-center space-y-3">
                <p class="text-base font-extrabold text-neutral-900">Your compare list is empty</p>
                <p class="text-xs sm:text-sm text-neutral-600">Click the compare arrows icon (⇄) on up to 4 products to compare specs and prices side by side.</p>
                <a href="{{ route('shop.index') }}" class="inline-flex items-center px-5 py-2.5 rounded bg-[#0E94C4] hover:bg-[#0A78A0] text-white text-xs sm:text-sm font-bold transition">
                    Browse Products &rarr;
                </a>
            </div>
        @else
            <div class="bg-white rounded-md border border-neutral-300 shadow-xs overflow-x-auto">
                <table class="w-full min-w-[680px] text-xs sm:text-sm border-collapse">
                    <thead>
                        <tr class="bg-slate-50">
                            <th class="w-44 text-left px-4 py-3 border-b border-r border-neutral-200 font-extrabold text-[#0B2F56]">Product</th>
                            @foreach($products as $product)
                                <th class="px-4 py-4 border-b border-r border-neutral-200 last:border-r-0 align-top text-center">
                                    <form action="{{ route('compare.toggle') }}" method="POST" class="flex justify-end mb-1">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <button type="submit" class="text-[11px] font-bold text-[#DC3545] hover:underline cursor-pointer">&times; Remove</button>
                                    </form>
                                    <a href="{{ route('product.show', $product) }}" class="block">
                                        <div class="h-28 flex items-center justify-center mb-2">
                                            @if($thumb = $product->thumbnailUrl())
                                                <img src="{{ $thumb }}" alt="{{ $product->name }}" class="max-h-full max-w-full object-contain">
                                            @endif
                                        </div>
                                        <p class="font-bold text-neutral-900 hover:text-[#0E94C4] line-clamp-2">{{ $product->name }}</p>
                                    </a>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-200">
                        <tr>
                            <td class="px-4 py-2.5 font-bold bg-slate-50 border-r border-neutral-200">Price</td>
                            @foreach($products as $product)
                                <td class="px-4 py-2.5 text-center border-r border-neutral-200 last:border-r-0 font-extrabold text-[#0B2F56]">
                                    Tk {{ number_format((float) $product->price, 0) }}
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="px-4 py-2.5 font-bold bg-slate-50 border-r border-neutral-200">Brand / Category</td>
                            @foreach($products as $product)
                                <td class="px-4 py-2.5 text-center border-r border-neutral-200 last:border-r-0 text-neutral-700">
                                    {{ $product->brand?->name ?? '—' }} / {{ $product->category?->name ?? '—' }}
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="px-4 py-2.5 font-bold bg-slate-50 border-r border-neutral-200">Availability</td>
                            @foreach($products as $product)
                                <td class="px-4 py-2.5 text-center border-r border-neutral-200 last:border-r-0 font-bold {{ $product->stock > 0 ? 'text-emerald-700' : 'text-[#DC3545]' }}">
                                    {{ $product->stock > 0 ? 'In Stock ('.$product->stock.')' : 'Out of Stock' }}
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="px-4 py-2.5 font-bold bg-slate-50 border-r border-neutral-200">Warranty</td>
                            @foreach($products as $product)
                                <td class="px-4 py-2.5 text-center border-r border-neutral-200 last:border-r-0">{{ $product->warranty ?: '—' }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="px-4 py-2.5 font-bold bg-slate-50 border-r border-neutral-200">Colors</td>
                            @foreach($products as $product)
                                <td class="px-4 py-2.5 text-center border-r border-neutral-200 last:border-r-0">
                                    @if(! empty($product->colors))
                                        <div class="inline-flex flex-wrap justify-center gap-1.5">
                                            @foreach($product->colors as $c)
                                                <span title="{{ $c['name'] ?? '' }}" class="w-4 h-4 rounded-full border border-neutral-300 inline-block" style="background: {{ $c['hex'] ?? '#000' }};"></span>
                                            @endforeach
                                        </div>
                                    @else
                                        —
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                        @foreach($specKeys as $specKey)
                            <tr>
                                <td class="px-4 py-2.5 font-bold bg-slate-50 border-r border-neutral-200">{{ $specKey }}</td>
                                @foreach($products as $product)
                                    <td class="px-4 py-2.5 text-center border-r border-neutral-200 last:border-r-0 text-neutral-700">
                                        {{ $product->specs[$specKey] ?? '—' }}
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                        <tr>
                            <td class="px-4 py-3 font-bold bg-slate-50 border-r border-neutral-200">Action</td>
                            @foreach($products as $product)
                                <td class="px-4 py-3 text-center border-r border-neutral-200 last:border-r-0">
                                    @if($product->stock > 0)
                                        <button type="button" @click="$store.shop.addToCart({{ $product->id }}, 1)" class="px-4 py-2 rounded bg-[#0E94C4] hover:bg-[#0A78A0] text-white text-xs font-bold cursor-pointer">
                                            Add to Cart
                                        </button>
                                    @else
                                        <span class="text-xs text-neutral-400">Out of Stock</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
