@php $iconClass = $class ?? 'w-6 h-6'; @endphp
@switch($slug ?? 'default')
    @case('laptops')
        <svg class="{{ $iconClass }}" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h14a2 2 0 012 2v10H3V5zm-1 10h20l-1.5 3.5a1 1 0 01-.92.6H4.42a1 1 0 01-.92-.6L2 15z"/>
        </svg>
        @break
    @case('smartphones')
        <svg class="{{ $iconClass }}" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M7 2h10a2 2 0 012 2v16a2 2 0 01-2 2H7a2 2 0 01-2-2V4a2 2 0 012-2zm5 16h.01"/>
        </svg>
        @break
    @case('monitors')
        <svg class="{{ $iconClass }}" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h14a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V5zm5 15h8m-4-4v4"/>
        </svg>
        @break
    @case('audio')
        <svg class="{{ $iconClass }}" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 13a8 8 0 0116 0m0 0v3a2 2 0 01-2 2h-1a1 1 0 01-1-1v-4a1 1 0 011-1h3zm-16 0v3a2 2 0 002 2h1a1 1 0 001-1v-4a1 1 0 00-1-1H4z"/>
        </svg>
        @break
    @case('peripherals')
        <svg class="{{ $iconClass }}" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7zm4 3h.01M10 10h.01M13 10h.01M16 10h.01M7 14h10"/>
        </svg>
        @break
    @default
        <svg class="{{ $iconClass }}" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
        </svg>
@endswitch
