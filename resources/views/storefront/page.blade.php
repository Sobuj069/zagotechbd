@extends('layouts.storefront')

@section('title', ($page->meta_title ?: $page->title).' — Zagotechbd')

@section('content')
    <style>
        .zago-prose h2 { font-size: 1.35rem; font-weight: 800; color: #0B2F56; margin: 1.25rem 0 0.6rem; }
        .zago-prose h2:first-child { margin-top: 0; }
        .zago-prose h3 { font-size: 1.05rem; font-weight: 800; color: #0f172a; margin: 1rem 0 0.45rem; }
        .zago-prose p { margin: 0.55rem 0; line-height: 1.7; color: #334155; font-size: 0.92rem; }
        .zago-prose ul { list-style: disc; padding-left: 1.35rem; margin: 0.55rem 0; color: #334155; font-size: 0.92rem; }
        .zago-prose ol { list-style: decimal; padding-left: 1.35rem; margin: 0.55rem 0; color: #334155; font-size: 0.92rem; }
        .zago-prose li { margin: 0.35rem 0; line-height: 1.6; }
        .zago-prose strong { color: #0f172a; font-weight: 700; }
        .zago-prose a { color: #0E94C4; text-decoration: underline; font-weight: 600; }
    </style>

    <div class="max-w-[1380px] mx-auto px-3 sm:px-5 py-6">
        <div class="ryans-section-bar">
            <h1 class="ryans-section-tag">{{ $page->title }}</h1>
            <a href="{{ route('home') }}" class="text-xs font-semibold text-[#0E94C4] hover:underline pb-1.5">&larr; Back to Home</a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
            {{-- Main Dynamic Page Content --}}
            <article class="lg:col-span-9 bg-white rounded-md border border-neutral-200 shadow-xs p-5 sm:p-8">
                <div class="zago-prose">
                    {!! $page->content !!}
                </div>

                <div class="mt-8 pt-4 border-t border-neutral-200 flex flex-wrap items-center justify-between gap-2 text-xs text-neutral-500">
                    <span>Last updated: {{ $page->updated_at?->format('d M Y') }}</span>
                    <a href="{{ route('order.track') }}" class="font-bold text-[#0E94C4] hover:underline">Track Your Order &rarr;</a>
                </div>
            </article>

            {{-- Dynamic Sidebar Navigation --}}
            <aside class="lg:col-span-3 space-y-4">
                @if(! empty($footerLinks['company']))
                    <div class="bg-white rounded-md border border-neutral-200 shadow-xs overflow-hidden">
                        <div class="bg-[#0B2F56] text-white px-4 py-2.5 text-xs font-extrabold uppercase tracking-wider">Company</div>
                        <ul class="divide-y divide-neutral-100 text-xs sm:text-sm">
                            @foreach($footerLinks['company'] as $item)
                                <li>
                                    <a
                                        href="{{ route('page.show', $item['slug']) }}"
                                        class="block px-4 py-2.5 transition {{ $page->slug === $item['slug'] ? 'bg-sky-50 text-[#0E94C4] font-bold border-l-4 border-[#0E94C4]' : 'text-neutral-700 hover:bg-neutral-50 hover:text-[#0E94C4]' }}"
                                    >{{ $item['title'] }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(! empty($footerLinks['policies']))
                    <div class="bg-white rounded-md border border-neutral-200 shadow-xs overflow-hidden">
                        <div class="bg-[#0B2F56] text-white px-4 py-2.5 text-xs font-extrabold uppercase tracking-wider">Policies &amp; Help</div>
                        <ul class="divide-y divide-neutral-100 text-xs sm:text-sm">
                            @foreach($footerLinks['policies'] as $item)
                                <li>
                                    <a
                                        href="{{ route('page.show', $item['slug']) }}"
                                        class="block px-4 py-2.5 transition {{ $page->slug === $item['slug'] ? 'bg-sky-50 text-[#0E94C4] font-bold border-l-4 border-[#0E94C4]' : 'text-neutral-700 hover:bg-neutral-50 hover:text-[#0E94C4]' }}"
                                    >{{ $item['title'] }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </aside>
        </div>
    </div>
@endsection
