@extends('layouts.storefront')

@section('title', 'Printer Drivers & Downloads — Zagotechbd')

@section('content')
    <div class="max-w-[1380px] mx-auto px-3 sm:px-5 py-6 space-y-5">
        <div class="ryans-section-bar">
            <h1 class="ryans-section-tag">Drivers &amp; Downloads</h1>
            <a href="{{ route('shop.index') }}" class="text-xs font-semibold text-[#5EA632] hover:underline pb-1.5">Browse Shop &rarr;</a>
        </div>

        <form method="GET" action="{{ route('drivers.index') }}" class="bg-white rounded-md border border-neutral-200 p-4 flex flex-col sm:flex-row gap-3">
            <input
                type="search"
                name="q"
                value="{{ $search }}"
                placeholder="Search printer model or driver (e.g. XP-365B, Epson L3210, Canon)..."
                class="flex-1 h-10 px-3.5 rounded border border-neutral-300 text-sm focus:outline-none focus:border-[#72BF44]"
            >
            <select name="brand" class="h-10 px-3 rounded border border-neutral-300 text-sm bg-white focus:outline-none focus:border-[#72BF44]">
                <option value="">All Brands</option>
                @foreach($brands as $brand)
                    <option value="{{ $brand->slug }}" @selected($brandSlug === $brand->slug)>{{ $brand->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="h-10 px-6 rounded bg-[#72BF44] hover:bg-[#5EA632] text-white text-sm font-bold transition cursor-pointer">
                Search
            </button>
        </form>

        <div class="bg-white rounded-md border border-neutral-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm border-collapse">
                    <thead class="bg-neutral-100 text-xs uppercase text-neutral-600">
                        <tr>
                            <th class="text-left px-4 py-3 border-b border-neutral-200">Driver / Printer Model</th>
                            <th class="text-left px-4 py-3 border-b border-neutral-200">Brand</th>
                            <th class="text-left px-4 py-3 border-b border-neutral-200">OS Support</th>
                            <th class="text-left px-4 py-3 border-b border-neutral-200">Version / Size</th>
                            <th class="text-right px-4 py-3 border-b border-neutral-200">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100 text-xs sm:text-sm">
                        @forelse($drivers as $driver)
                            <tr class="hover:bg-neutral-50">
                                <td class="px-4 py-3">
                                    <p class="font-bold text-neutral-900">{{ $driver->title }}</p>
                                    @if($driver->model_number)
                                        <p class="text-[11px] text-neutral-500">Model: {{ $driver->model_number }}</p>
                                    @endif
                                    @if($driver->description)
                                        <p class="text-[11px] text-neutral-500 mt-0.5">{{ $driver->description }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-neutral-700 font-semibold whitespace-nowrap">{{ $driver->brand?->name ?? '—' }}</td>
                                <td class="px-4 py-3 text-neutral-600">{{ $driver->os_support ?: 'Windows / macOS' }}</td>
                                <td class="px-4 py-3 text-neutral-600 whitespace-nowrap">
                                    {{ $driver->version ?: 'Latest' }}
                                    @if($driver->file_size)
                                        <span class="text-[11px] text-neutral-400">({{ $driver->file_size }})</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    @if($driver->fileUrl())
                                        <a
                                            href="{{ route('drivers.download', $driver) }}"
                                            target="_blank"
                                            rel="noopener"
                                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded bg-[#72BF44] hover:bg-[#5EA632] text-white text-xs font-bold transition"
                                        >
                                            &#8681; Download
                                        </a>
                                    @else
                                        <span class="text-xs text-neutral-400">Coming soon</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-10 text-center text-sm text-neutral-500">
                                    No printer drivers uploaded yet. Check back soon or contact our WhatsApp support.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{ $drivers->links() }}
    </div>
@endsection
