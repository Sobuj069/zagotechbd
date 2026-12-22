@extends('layouts.storefront')

@section('title', 'Shopping Cart — New Tech')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex items-center justify-between mb-8">
            <h1 class="text-3xl font-bold tracking-tight text-slate-900">Your Cart</h1>
            @if($items->isNotEmpty())
                <form action="{{ route('cart.clear') }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-sm font-medium text-rose-600 hover:text-rose-700 cursor-pointer">Clear Cart</button>
                </form>
            @endif
        </div>

        @if($items->isEmpty())
            <div class="bg-white rounded-3xl border border-slate-200 p-14 text-center">
                <h2 class="text-xl font-bold text-slate-900">Your cart is empty</h2>
                <p class="text-sm text-slate-500 mt-2">Explore our laptops, phones, monitors, and PC components.</p>
                <a href="{{ route('shop.index') }}" class="inline-flex mt-6 px-6 py-3 rounded-xl bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition">Start Shopping</a>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <div class="lg:col-span-8 space-y-4">
                    @foreach($items as $item)
                        @php $product = $item['product']; @endphp
                        <div class="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col sm:flex-row sm:items-center gap-5">
                            <div class="w-24 h-20 rounded-xl bg-slate-100 flex items-center justify-center shrink-0 overflow-hidden">
                                @if($product->thumbnailUrl())
                                    <img src="{{ $product->thumbnailUrl() }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                @else
                                    <span class="text-xs font-bold text-slate-400">{{ $product->brand?->name ?? 'TECH' }}</span>
                                @endif
                            </div>

                            <div class="flex-1 min-w-0">
                                <a href="{{ route('product.show', $product) }}" class="font-semibold text-slate-900 hover:text-indigo-600 transition line-clamp-1">{{ $product->name }}</a>
                                <p class="text-xs text-slate-500 mt-0.5">SKU: {{ $product->sku }} • ৳{{ number_format((float) $product->price, 0) }} each</p>
                                <p class="text-xs text-emerald-600 mt-1">{{ $product->stock }} available</p>
                            </div>

                            <div class="flex items-center gap-4">
                                <form action="{{ route('cart.update', $product) }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="{{ $product->stock }}" class="w-16 h-9 rounded-lg border border-slate-300 text-center text-sm font-semibold">
                                    <button type="submit" class="h-9 px-3 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold hover:bg-slate-200 cursor-pointer">Update</button>
                                </form>

                                <div class="text-right min-w-[90px]">
                                    <p class="font-bold text-slate-900">৳{{ number_format((float) $item['line_total'], 0) }}</p>
                                </div>

                                <form action="{{ route('cart.remove', $product) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" aria-label="Remove item" class="p-2 text-slate-400 hover:text-rose-600 transition cursor-pointer">&times;</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <aside class="lg:col-span-4">
                    <div class="bg-white rounded-2xl border border-slate-200 p-6 sticky top-28">
                        <h2 class="text-lg font-bold text-slate-900 mb-4">Order Summary</h2>
                        <dl class="space-y-3 text-sm">
                            <div class="flex justify-between">
                                <dt class="text-slate-600">Subtotal</dt>
                                <dd class="font-semibold text-slate-900">৳{{ number_format($subtotal, 0) }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-slate-600">Est. Shipping (Dhaka)</dt>
                                <dd class="font-semibold {{ $shipping === 0.0 ? 'text-emerald-600' : 'text-slate-900' }}">
                                    {{ $shipping === 0.0 ? 'Free' : '৳'.number_format($shipping, 0) }}
                                </dd>
                            </div>
                            <div class="border-t border-slate-100 pt-3 flex justify-between text-base">
                                <dt class="font-bold text-slate-900">Total</dt>
                                <dd class="font-bold text-slate-900">৳{{ number_format($total, 0) }}</dd>
                            </div>
                        </dl>
                        <a href="{{ route('checkout.index') }}" class="mt-6 w-full h-12 rounded-xl bg-indigo-600 text-white font-semibold text-sm flex items-center justify-center hover:bg-indigo-700 transition">
                            Proceed to Checkout
                        </a>
                        <p class="mt-3 text-xs text-slate-500 text-center">Free inside Dhaka for orders ≥ ৳50,000</p>
                    </div>
                </aside>
            </div>
        @endif
    </div>
@endsection
