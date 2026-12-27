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

<div class="zago-topbar-actions" aria-label="Quick admin actions">
    <a href="{{ url('/admin/products/create') }}" class="zago-tb-btn zago-tb-primary" title="Add New Product (Alt + N)">
        <svg class="zago-tb-icon" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
        </svg>
        <span>New Product</span>
    </a>

    <a href="{{ url('/admin/orders') }}" class="zago-tb-btn" title="Orders (Alt + O)">
        <svg class="zago-tb-icon" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z"/>
        </svg>
        <span>Orders</span>
        @if($pendingOrdersCount > 0)
            <span class="zago-tb-dot">{{ $pendingOrdersCount }}</span>
        @endif
    </a>

    <a href="{{ url('/') }}" target="_blank" rel="noopener" class="zago-tb-btn zago-tb-hide-md" title="View Live Store (Alt + V)">
        <span>Store</span>
        <svg class="zago-tb-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
        </svg>
    </a>
</div>
