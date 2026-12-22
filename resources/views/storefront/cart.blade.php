@extends('layouts.storefront')

@section('title', 'Shopping Cart — Zagotechbd')

@section('content')
    <div class="max-w-[1380px] mx-auto px-3 sm:px-5 py-6">
        <div class="ryans-section-bar">
            <h1 class="ryans-section-tag">Shopping Cart</h1>
            @if($items->isNotEmpty())
                <form action="{{ route('cart.clear') }}" method="POST" class="pb-1.5">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs font-bold text-[#DC3545] hover:underline cursor-pointer">Clear Cart</button>
                </form>
            @endif
        </div>

        @if($items->isEmpty())
            <div class="bg-white rounded border border-neutral-200 p-12 text-center">
                <h2 class="text-xl font-extrabold text-neutral-900">Your cart is empty</h2>
                <p class="text-sm text-neutral-500 mt-1.5">Explore laptops, smartphones, 4K monitors, audio, and PC components.</p>
                <a href="{{ route('shop.index') }}" class="inline-flex mt-5 px-6 py-2.5 rounded bg-[#72BF44] hover:bg-[#5EA632] text-white text-sm font-bold transition">
                    Start Shopping
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                <div class="lg:col-span-8 space-y-3">
                    @foreach($items as $item)
                        @php $product = $item['product']; @endphp
                        <div class="bg-white rounded border border-neutral-200 p-4 flex flex-col sm:flex-row sm:items-center gap-4">
                            <div class="w-24 h-20 rounded border border-neutral-100 bg-neutral-50 flex items-center justify-center shrink-0 overflow-hidden p-1.5">
                                @if($product->thumbnailUrl())
                                    <img src="{{ $product->thumbnailUrl() }}" alt="{{ $product->name }}" class="w-full h-full object-contain">
                                @else
                                    @include('components.category-icon', ['slug' => $product->category?->slug ?? 'tech', 'class' => 'w-10 h-10 text-neutral-400'])
                                @endif
                            </div>

                            <div class="flex-1 min-w-0">
                                <a href="{{ route('product.show', $product) }}" class="font-bold text-sm text-neutral-900 hover:text-[#5EA632] transition line-clamp-1">
                                    {{ $product->name }}
                                </a>
                                <p class="text-xs text-neutral-500 mt-0.5">
                                    SKU: {{ $product->sku }} &bull; Tk {{ number_format((float) $product->price, 0) }} each
                                </p>
                                <p class="text-xs font-semibold text-[#5EA632] mt-1">{{ $product->stock }} in stock</p>
                            </div>

                            <div class="flex items-center gap-3">
                                <form action="{{ route('cart.update', $product) }}" method="POST" class="flex items-center gap-1.5">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="{{ $product->stock }}" class="w-16 h-8 rounded border border-neutral-300 text-center text-xs font-bold">
                                    <button type="submit" class="h-8 px-3 rounded bg-neutral-900 hover:bg-[#72BF44] text-white text-xs font-bold transition cursor-pointer">
                                        Update
                                    </button>
                                </form>

                                <div class="text-right min-w-[96px]">
                                    <p class="font-extrabold text-sm text-neutral-950">Tk {{ number_format((float) $item['line_total'], 0) }}</p>
                                </div>

                                <form action="{{ route('cart.remove', $product) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" aria-label="Remove item" class="w-7 h-7 rounded border border-neutral-200 hover:border-[#DC3545] text-neutral-500 hover:text-[#DC3545] font-bold flex items-center justify-center cursor-pointer transition">&times;</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <aside class="lg:col-span-4">
                    <div class="bg-white rounded border border-neutral-200 p-5 sticky top-40">
                        <h2 class="text-base font-extrabold text-neutral-900 pb-3 mb-4 border-b border-neutral-100">Order Summary</h2>
                        <dl class="space-y-2.5 text-sm">
                            <div class="flex justify-between">
                                <dt class="text-neutral-600">Subtotal</dt>
                                <dd class="font-bold text-neutral-900">Tk {{ number_format($subtotal, 0) }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-neutral-600">Est. Shipping (Dhaka)</dt>
                                <dd class="font-bold {{ $shipping === 0.0 ? 'text-[#5EA632]' : 'text-neutral-900' }}">
                                    {{ $shipping === 0.0 ? 'Free' : 'Tk '.number_format($shipping, 0) }}
                                </dd>
                            </div>
                            <div class="border-t border-neutral-200 pt-3 flex justify-between text-base">
                                <dt class="font-extrabold text-neutral-950">Total</dt>
                                <dd class="font-extrabold text-neutral-950">Tk {{ number_format($total, 0) }}</dd>
                            </div>
                        </dl>
                        <a href="{{ route('checkout.index') }}" class="mt-5 w-full h-11 rounded bg-[#72BF44] hover:bg-[#5EA632] text-white font-bold text-sm flex items-center justify-center transition">
                            Proceed to Checkout
                        </a>
                        <a href="{{ route('shop.index') }}" class="mt-2.5 w-full h-9 rounded border border-neutral-300 text-neutral-700 hover:bg-neutral-50 font-semibold text-xs flex items-center justify-center transition">
                            Continue Shopping
                        </a>
                        <p class="mt-3 text-[11px] text-neutral-500 text-center">Free delivery inside Dhaka on orders &ge; Tk 50,000</p>
                    </div>
                </aside>
            </div>
        @endif
    </div>
@endsection
