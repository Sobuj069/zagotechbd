@extends('layouts.storefront')

@section('title', 'My Favorites — Zagotechbd')

@section('content')
    <div class="max-w-[1380px] mx-auto px-3 sm:px-5 py-6 space-y-5">
        <div class="ryans-section-bar">
            <h1 class="ryans-section-tag">My Favorites ({{ $products->count() }})</h1>
            <a href="{{ route('shop.index') }}" class="text-xs font-semibold text-[#0E94C4] hover:underline pb-1.5">Continue Shopping &rarr;</a>
        </div>

        @if($products->isEmpty())
            <div class="bg-white rounded-md border border-neutral-200 p-10 text-center space-y-3">
                <p class="text-base font-extrabold text-neutral-900">No favorite items saved yet</p>
                <p class="text-xs sm:text-sm text-neutral-600">Tap the heart icon on any product to save it here for later.</p>
                <a href="{{ route('shop.index') }}" class="inline-flex items-center px-5 py-2.5 rounded bg-[#0E94C4] hover:bg-[#0A78A0] text-white text-xs sm:text-sm font-bold transition">
                    Browse Catalog &rarr;
                </a>
            </div>
        @else
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-2.5 sm:gap-3">
                @foreach($products as $product)
                    <x-product-card :product="$product" variant="home" />
                @endforeach
            </div>
        @endif
    </div>
@endsection
