@extends('layouts.storefront')

@section('title', 'System / PC Builder — Zagotechbd')

@section('content')
    <div class="max-w-[1380px] mx-auto px-3 sm:px-5 py-6">
        <div class="ryans-section-bar">
            <h1 class="ryans-section-tag">System Builder</h1>
            <span class="text-xs font-semibold text-neutral-600 pb-1.5">Build your custom workstation or gaming setup</span>
        </div>

        <form action="{{ route('pc-builder.add') }}" method="POST" class="bg-white rounded border border-neutral-200 overflow-hidden">
            @csrf
            <div class="bg-black text-white px-5 py-4 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-xs uppercase tracking-wider text-[#FFD700] font-bold">Zagotechbd Custom Rig</p>
                    <p class="text-sm text-neutral-300 mt-0.5">Select products from each category below and add your complete setup to cart in one click.</p>
                </div>
                <div class="text-right">
                    <p class="text-[11px] text-neutral-400">Estimated Build Total</p>
                    <p id="builderTotal" class="text-2xl font-extrabold text-[#72BF44]">Tk 0</p>
                </div>
            </div>

            <div class="divide-y divide-neutral-200">
                @foreach($categories as $category)
                    <div class="p-4 sm:px-6 flex flex-col md:flex-row md:items-center justify-between gap-3">
                        <div class="flex items-center gap-3 md:w-56 shrink-0">
                            <div class="w-10 h-10 rounded bg-neutral-100 text-neutral-700 flex items-center justify-center shrink-0">
                                @include('components.category-icon', ['slug' => $category->slug, 'class' => 'w-5 h-5'])
                            </div>
                            <div>
                                <p class="text-sm font-bold text-neutral-900">{{ $category->name }}</p>
                                <p class="text-[11px] text-neutral-500">{{ $category->products->count() }} available</p>
                            </div>
                        </div>

                        <div class="flex-1">
                            <select
                                name="products[{{ $category->id }}]"
                                onchange="recalcBuilderTotal()"
                                class="builder-select w-full h-10 px-3 rounded border border-neutral-300 bg-white text-sm text-neutral-900 focus:outline-none focus:border-[#72BF44]"
                            >
                                <option value="" data-price="0">-- Choose {{ $category->name }} (optional) --</option>
                                @foreach($category->products as $prod)
                                    <option value="{{ $prod->id }}" data-price="{{ (float) $prod->price }}">
                                        {{ $prod->name }} — Tk {{ number_format((float) $prod->price, 0) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="bg-[#F7F7F7] px-5 py-4 border-t border-neutral-200 flex flex-wrap items-center justify-between gap-3">
                <a href="{{ route('shop.index') }}" class="text-xs font-semibold text-neutral-600 hover:text-black">&larr; Browse full catalog</a>
                <button type="submit" class="h-10 px-6 rounded bg-[#72BF44] hover:bg-[#5EA632] text-white text-sm font-bold transition cursor-pointer">
                    Add Selected Build to Cart
                </button>
            </div>
        </form>
    </div>

    <script>
        function recalcBuilderTotal() {
            let total = 0;
            document.querySelectorAll('.builder-select').forEach(sel => {
                const opt = sel.options[sel.selectedIndex];
                total += parseFloat(opt?.dataset.price || 0);
            });
            document.getElementById('builderTotal').textContent = 'Tk ' + total.toLocaleString('en-US', { maximumFractionDigits: 0 });
        }
    </script>
@endsection
