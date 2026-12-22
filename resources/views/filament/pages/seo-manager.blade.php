<x-filament-panels::page>
    <div class="space-y-5">
        <div class="flex flex-wrap items-center gap-3 bg-white rounded-lg p-4 shadow-sm" style="border: 1.5px solid #64748b;">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-600">Live SEO Files:</span>
            <a href="{{ route('seo.sitemap') }}" target="_blank" rel="noopener" class="px-3 py-1.5 rounded bg-[#0f294a] text-white text-xs font-bold hover:opacity-90">
                Open sitemap.xml &rarr;
            </a>
            <a href="{{ route('seo.robots') }}" target="_blank" rel="noopener" class="px-3 py-1.5 rounded bg-[#72BF44] text-black text-xs font-bold hover:opacity-90">
                Open robots.txt &rarr;
            </a>
        </div>

        <form wire:submit="save" class="space-y-6">
            {{ $this->form }}

            <div class="flex justify-end pt-2">
                <x-filament::button type="submit" size="lg" icon="heroicon-o-check">
                    Save SEO Settings
                </x-filament::button>
            </div>
        </form>
    </div>
</x-filament-panels::page>
