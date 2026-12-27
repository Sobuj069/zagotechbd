@php
    $pendingOrdersCount = 0;
    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('orders')) {
            $pendingOrdersCount = \App\Models\Order::query()
                ->where('status', \App\Enums\OrderStatus::Pending)
                ->count();
        }
    } catch (\Throwable) {
        $pendingOrdersCount = 0;
    }
@endphp

<div class="zago-topbar-shortcuts" aria-label="Quick admin shortcuts">
    <a href="{{ url('/admin/products/create') }}" class="zago-shortcut-pill zago-shortcut-cta" title="Create New Product (Alt + N)">
        <svg class="zago-sp-icon" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
        </svg>
        <span class="zago-sp-label">New Product</span>
        <kbd class="zago-kbd">Alt+N</kbd>
    </a>

    <a href="{{ url('/admin/orders') }}" class="zago-shortcut-pill" title="Manage Orders (Alt + O)">
        <svg class="zago-sp-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z"/>
        </svg>
        <span class="zago-sp-label">Orders</span>
        @if($pendingOrdersCount > 0)
            <span class="zago-sp-badge">{{ $pendingOrdersCount }}</span>
        @endif
        <kbd class="zago-kbd">Alt+O</kbd>
    </a>

    <a href="{{ url('/admin/products') }}" class="zago-shortcut-pill" title="All Products & Sections (Alt + P)">
        <svg class="zago-sp-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/>
        </svg>
        <span class="zago-sp-label">Products</span>
        <kbd class="zago-kbd">Alt+P</kbd>
    </a>

    <a href="{{ url('/admin/barcode-studio') }}" class="zago-shortcut-pill zago-hide-lg" title="Barcode & Label Designer (Alt + B)">
        <svg class="zago-sp-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z"/>
        </svg>
        <span class="zago-sp-label">Labels</span>
        <kbd class="zago-kbd">Alt+B</kbd>
    </a>

    <a href="{{ url('/admin/site-settings') }}" class="zago-shortcut-pill zago-hide-lg" title="Site Settings (Alt + S)">
        <svg class="zago-sp-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z"/>
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
        </svg>
        <span class="zago-sp-label">Settings</span>
        <kbd class="zago-kbd">Alt+S</kbd>
    </a>

    <a href="{{ url('/') }}" target="_blank" rel="noopener" class="zago-shortcut-pill zago-shortcut-store" title="Open Live Storefront (Alt + V)">
        <svg class="zago-sp-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
        </svg>
        <span class="zago-sp-label">Live Site</span>
        <kbd class="zago-kbd">Alt+V</kbd>
    </a>

    <button
        type="button"
        onclick="const i = document.querySelector('.fi-global-search-field input'); if (i) { i.focus(); i.select(); }"
        class="zago-shortcut-pill zago-shortcut-search-hint"
        title="Quick Search (Ctrl + K)"
    >
        <kbd class="zago-kbd">Ctrl+K</kbd>
    </button>
</div>
