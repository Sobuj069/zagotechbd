@props([
    'variant' => 'light', // 'light' (for dark navy/black bg) or 'dark' (for white bg)
    'size' => 'md', // 'sm', 'md', 'lg'
    'customUrl' => null,
    'brandName' => 'Zagotechbd',
])

@php
    $zColor = $variant === 'dark' ? '#0B2F56' : '#FFFFFF';
    $textColor = $variant === 'dark' ? '#0B2F56' : '#FFFFFF';
    $cyan = 'var(--color-brand, #0E94C4)';

    $iconClass = match ($size) {
        'sm' => 'h-7 w-7',
        'lg' => 'h-10 w-10',
        default => 'h-9 w-9',
    };

    $textClass = match ($size) {
        'sm' => 'text-[14px]',
        'lg' => 'text-[22px]',
        default => 'text-[18px]',
    };

    $imgHeight = match ($size) {
        'sm' => 'h-8 max-w-[145px]',
        'lg' => 'h-10 max-w-[200px]',
        default => 'h-9 max-w-[185px]',
    };
@endphp

@if($customUrl)
    <img src="{{ $customUrl }}" alt="{{ $brandName }}" class="{{ $imgHeight }} object-contain">
@else
    <span class="inline-flex items-center gap-0.5 select-none leading-none">
        <svg viewBox="0 0 96 88" fill="none" class="{{ $iconClass }} shrink-0 -mr-1" aria-hidden="true">
            <rect x="3" y="8" width="8" height="8" rx="1" style="fill: {{ $cyan }};"/>
            <rect x="14" y="11" width="6" height="6" rx="1" fill="#38BDF8"/>
            <rect x="6" y="20" width="7" height="7" rx="1" style="fill: {{ $cyan }};"/>
            <rect x="16" y="22" width="6" height="6" rx="1" fill="#7DD3FC"/>
            <rect x="11" y="32" width="6" height="6" rx="1" style="fill: {{ $cyan }};"/>
            <path d="M22 17H86V31L44 70H86V83H20V69L62 30H22V17Z" fill="{{ $zColor }}"/>
            <path d="M10 41C31 45 49 56 66 83H53C43 62 29 50 8 44L10 41Z" style="fill: {{ $cyan }};"/>
            <path d="M12 38C34 42 54 54 72 83H66C50 57 32 45 10 41L12 38Z" fill="#38BDF8"/>
        </svg>
        <span style="font-family: 'Michroma', sans-serif; color: {{ $textColor }}; letter-spacing: 0.01em;" class="{{ $textClass }} font-normal whitespace-nowrap">
            agotech<span style="color: {{ $cyan }};">bd</span>
        </span>
    </span>
@endif
