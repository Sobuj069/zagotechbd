<x-filament-panels::page>
    <style>
        .zago-seo-bar {
            display: flex; flex-wrap: wrap; align-items: center; gap: 0.75rem;
            background: #ffffff; border: 1.5px solid #64748b; border-radius: 0.65rem;
            padding: 0.85rem 1.1rem; margin-bottom: 1.25rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
        }
        .zago-seo-bar-label {
            font-size: 0.72rem; font-weight: 800; text-transform: uppercase;
            letter-spacing: 0.05em; color: #334155; margin-right: 0.25rem;
        }
        .zago-seo-btn {
            display: inline-flex; align-items: center; gap: 0.35rem;
            padding: 0.45rem 0.9rem; border-radius: 0.45rem;
            font-size: 0.78rem; font-weight: 700; text-decoration: none;
            transition: opacity 150ms ease, transform 150ms ease;
        }
        .zago-seo-btn:hover { opacity: 0.9; transform: translateY(-1px); }
        .zago-seo-btn-navy { background: #0f294a; color: #ffffff; }
        .zago-seo-btn-green { background: #72BF44; color: #0b1f3a; }
    </style>

    <div class="zago-seo-bar">
        <span class="zago-seo-bar-label">Live SEO Files:</span>
        <a href="{{ route('seo.sitemap') }}" target="_blank" rel="noopener" class="zago-seo-btn zago-seo-btn-navy">
            Open sitemap.xml &rarr;
        </a>
        <a href="{{ route('seo.robots') }}" target="_blank" rel="noopener" class="zago-seo-btn zago-seo-btn-green">
            Open robots.txt &rarr;
        </a>
    </div>

    <form wire:submit="save" style="display: flex; flex-direction: column; gap: 1.25rem;">
        {{ $this->form }}

        <div style="display: flex; justify-content: flex-end; padding-top: 0.5rem;">
            <x-filament::button type="submit" size="lg" icon="heroicon-o-check">
                Save SEO Settings
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
