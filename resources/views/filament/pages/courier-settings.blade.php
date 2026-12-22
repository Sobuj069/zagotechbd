<x-filament-panels::page>
    <style>
        .zago-courier-bar {
            display: grid; gap: 0.9rem; grid-template-columns: repeat(1, minmax(0, 1fr));
            margin-bottom: 1.25rem;
        }
        @media (min-width: 768px) { .zago-courier-bar { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        .zago-courier-card {
            background: #ffffff; border: 1.5px solid #64748b; border-radius: 0.7rem;
            padding: 1rem 1.15rem; display: flex; align-items: center; justify-content: space-between;
            gap: 1rem; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
        }
        .zago-courier-title { font-size: 0.95rem; font-weight: 800; color: #0f172a; margin: 0; }
        .zago-courier-sub { font-size: 0.75rem; color: #64748b; margin: 0.2rem 0 0; }
        .zago-status-on {
            padding: 0.25rem 0.65rem; border-radius: 999px; font-size: 0.72rem; font-weight: 800;
            background: #dcfce7; color: #166534; white-space: nowrap;
        }
        .zago-status-off {
            padding: 0.25rem 0.65rem; border-radius: 999px; font-size: 0.72rem; font-weight: 800;
            background: #f1f5f9; color: #475569; white-space: nowrap;
        }
        .zago-courier-actions {
            display: flex; flex-wrap: wrap; gap: 0.65rem; align-items: center; justify-content: space-between;
            margin-top: 1.25rem;
        }
        .zago-store-list {
            margin-top: 1rem; background: #f8fafc; border: 1.5px solid #94a3b8;
            border-radius: 0.6rem; padding: 0.85rem 1rem; font-size: 0.8rem; color: #0f172a;
        }
    </style>

    <div class="zago-courier-bar">
        <div class="zago-courier-card" style="border-left: 4px solid {{ $steadfastActive ? '#16a34a' : '#94a3b8' }};">
            <div>
                <p class="zago-courier-title">Steadfast Courier</p>
                <p class="zago-courier-sub">1-click parcel dispatch &amp; live delivery tracking</p>
            </div>
            <span class="{{ $steadfastActive ? 'zago-status-on' : 'zago-status-off' }}">
                {{ $steadfastActive ? 'Active' : 'Not Configured' }}
            </span>
        </div>

        <div class="zago-courier-card" style="border-left: 4px solid {{ $pathaoActive ? '#16a34a' : '#94a3b8' }};">
            <div>
                <p class="zago-courier-title">Pathao Courier</p>
                <p class="zago-courier-sub">OAuth2 token caching, store auto-detect &amp; live sync</p>
            </div>
            <span class="{{ $pathaoActive ? 'zago-status-on' : 'zago-status-off' }}">
                {{ $pathaoActive ? 'Active' : 'Not Configured' }}
            </span>
        </div>
    </div>

    <form wire:submit="save">
        {{ $this->form }}

        @if(! empty($pathaoStores))
            <div class="zago-store-list">
                <strong>Detected Pathao Stores:</strong>
                <ul style="margin: 0.45rem 0 0 1.1rem; list-style: disc;">
                    @foreach($pathaoStores as $store)
                        <li>ID: <strong>{{ $store['store_id'] ?? '-' }}</strong> — {{ $store['store_name'] ?? 'Store' }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="zago-courier-actions">
            <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                <x-filament::button type="button" color="info" wire:click="testSteadfast" icon="heroicon-o-signal">
                    Test Steadfast
                </x-filament::button>
                <x-filament::button type="button" color="info" wire:click="testPathao" icon="heroicon-o-signal">
                    Test Pathao &amp; Fetch Stores
                </x-filament::button>
            </div>

            <x-filament::button type="submit" size="lg" icon="heroicon-o-check">
                Save Courier Settings
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
