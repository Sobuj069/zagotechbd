<x-filament-panels::page>
    @php
        $sample = $this->currentSample();
        $testPrintIds = implode(',', array_slice(array_column($sampleProducts, 'id'), 0, 1));
    @endphp

    <style>
        .zb-studio { display: flex; flex-direction: column; gap: 1rem; }
        .zb-mode-bar {
            display: flex; flex-wrap: wrap; gap: 0.6rem; align-items: center;
            background: #0b1f3a; padding: 0.65rem; border-radius: 0.7rem;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.15);
        }
        .zb-mode-btn {
            flex: 1; min-width: 190px; padding: 0.65rem 1rem; border-radius: 0.5rem;
            border: 1.5px solid transparent; background: rgba(255, 255, 255, 0.08);
            color: #e2e8f0; font-size: 0.85rem; font-weight: 800; cursor: pointer;
            transition: all 150ms ease; text-align: center;
        }
        .zb-mode-btn:hover { background: rgba(255, 255, 255, 0.16); }
        .zb-mode-btn.active {
            background: #72BF44; color: #ffffff; border-color: #8fd962;
            box-shadow: 0 2px 8px rgba(114, 191, 68, 0.35);
        }

        .zb-ribbon {
            background: #ffffff; border: 1.5px solid #64748b; border-radius: 0.7rem;
            padding: 0.65rem 0.9rem; display: flex; flex-wrap: wrap; align-items: center; gap: 0.6rem;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.06);
        }
        .zb-ribbon-group {
            display: flex; align-items: center; gap: 0.35rem;
            padding-right: 0.65rem; border-right: 1px solid #cbd5e1;
        }
        .zb-ribbon-group:last-child { border-right: none; padding-right: 0; }
        .zb-rlabel { font-size: 0.65rem; font-weight: 800; text-transform: uppercase; color: #64748b; letter-spacing: 0.04em; margin-right: 0.15rem; }
        .zb-tool-btn {
            min-width: 30px; height: 30px; padding: 0 0.5rem; border-radius: 0.38rem;
            border: 1.5px solid #cbd5e1; background: #f8fafc; color: #0f172a;
            font-size: 0.78rem; font-weight: 700; cursor: pointer; transition: all 120ms ease;
        }
        .zb-tool-btn:hover { background: #e2e8f0; border-color: #64748b; }
        .zb-tool-btn.active { background: #0f294a; border-color: #0f294a; color: #ffffff; }
        .zb-preset-btn {
            height: 28px; padding: 0 0.55rem; border-radius: 0.38rem;
            border: 1.5px solid #94a3b8; background: #f8fafc; color: #0f172a;
            font-size: 0.72rem; font-weight: 700; cursor: pointer;
        }
        .zb-preset-btn:hover { background: #0f294a; color: #ffffff; border-color: #0f294a; }

        .zb-grid { display: grid; gap: 1.15rem; grid-template-columns: minmax(0, 1fr); align-items: start; }
        @media (min-width: 1100px) { .zb-grid { grid-template-columns: 1.12fr 0.88fr; } }

        .zb-panel {
            background: #ffffff; border: 1.5px solid #64748b; border-radius: 0.7rem;
            overflow: hidden; box-shadow: 0 1px 4px rgba(15, 23, 42, 0.07);
        }
        .zb-panel-head {
            background: #e2e8f0; border-bottom: 1.5px solid #64748b;
            padding: 0.65rem 1rem; font-size: 0.82rem; font-weight: 800; color: #0f172a;
            display: flex; align-items: center; justify-content: space-between; gap: 0.5rem;
        }
        .zb-panel-body { padding: 1rem; display: flex; flex-direction: column; gap: 0.9rem; }
        .zb-tabs { display: flex; flex-wrap: wrap; gap: 0.35rem; background: #f1f5f9; padding: 0.4rem; border-bottom: 1px solid #cbd5e1; }
        .zb-tab {
            padding: 0.4rem 0.75rem; border-radius: 0.4rem; font-size: 0.75rem; font-weight: 700;
            border: none; background: transparent; color: #334155; cursor: pointer;
        }
        .zb-tab.active { background: #0f294a; color: #ffffff; }

        .zb-fields { display: grid; gap: 0.75rem; grid-template-columns: repeat(2, minmax(0, 1fr)); }
        @media (min-width: 640px) { .zb-fields-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        .zb-field { display: flex; flex-direction: column; gap: 0.25rem; }
        .zb-field label { font-size: 0.7rem; font-weight: 700; color: #334155; }
        .zb-input, .zb-select {
            height: 34px; padding: 0 0.6rem; border-radius: 0.42rem;
            border: 1.5px solid #94a3b8; font-size: 0.8rem; color: #0f172a; background: #ffffff;
        }
        .zb-color { width: 100%; height: 34px; padding: 2px; border: 1.5px solid #94a3b8; border-radius: 0.42rem; cursor: pointer; background: #fff; }
        .zb-check {
            display: flex; align-items: center; gap: 0.45rem; font-size: 0.78rem; font-weight: 600;
            color: #0f172a; padding: 0.45rem 0.65rem; border: 1.5px solid #cbd5e1; border-radius: 0.45rem;
            background: #f8fafc; cursor: pointer;
        }
        .zb-check input { width: 15px; height: 15px; accent-color: #0f294a; }

        .zb-preview-stage {
            min-height: 300px; padding: 1.5rem;
            background:
                linear-gradient(45deg, #e2e8f0 25%, transparent 25%),
                linear-gradient(-45deg, #e2e8f0 25%, transparent 25%),
                linear-gradient(45deg, transparent 75%, #e2e8f0 75%),
                linear-gradient(-45deg, transparent 75%, #e2e8f0 75%);
            background-size: 18px 18px;
            background-position: 0 0, 0 9px, 9px -9px, -9px 0px;
            background-color: #f8fafc;
            display: flex; align-items: center; justify-content: center; overflow: auto;
        }
        .zb-sticker {
            box-shadow: 0 8px 24px -8px rgba(15, 23, 42, 0.35);
            display: flex; flex-direction: column; justify-content: center; gap: 2px;
            transform-origin: center center; overflow: hidden; box-sizing: border-box;
        }
        .zb-label-card {
            box-shadow: 0 8px 24px -8px rgba(15, 23, 42, 0.35);
            display: flex; flex-direction: column; gap: 6px;
            transform-origin: center center; box-sizing: border-box;
        }
        .zb-sticky { position: sticky; top: 5rem; }
        .zb-footer-bar {
            display: flex; flex-wrap: wrap; gap: 0.6rem; justify-content: space-between; align-items: center;
            padding: 0.8rem 1rem; border-top: 1px solid #cbd5e1; background: #f8fafc;
        }
    </style>

    <div
        class="zb-studio"
        x-data="{
            tab: 'text',
            ltab: 'content',
            zoom: 1.45,
            lzoom: 0.88,
            d: @entangle('design'),
            l: @entangle('labelDesign'),
            fontStack(key) {
                if (key === 'sans') return `'Inter', 'Segoe UI', Arial, sans-serif`;
                if (key === 'serif') return `Georgia, 'Times New Roman', serif`;
                if (key === 'modern') return `'Segoe UI', Futura, 'Trebuchet MS', sans-serif`;
                if (key === 'condensed') return `'Arial Narrow', 'Roboto Condensed', Arial, sans-serif`;
                return `ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace`;
            },
            stickerStyle() {
                const bStyle = this.d.border_style || 'solid';
                const bWidth = bStyle === 'none' ? 0 : (this.d.border_width ?? 1);
                return [
                    `width: ${this.d.width_mm}mm`,
                    `min-height: ${this.d.height_mm}mm`,
                    `padding: ${this.d.padding_mm}mm`,
                    `background: ${this.d.bg_color || '#ffffff'}`,
                    `color: ${this.d.text_color || '#0f172a'}`,
                    `border: ${bWidth}px ${bStyle} ${this.d.border_color || '#0f172a'}`,
                    `border-radius: ${this.d.border_radius ?? 0}px`,
                    `font-family: ${this.fontStack(this.d.font_family)}`,
                    `text-align: ${this.d.text_align || 'center'}`,
                    `transform: scale(${this.zoom})`
                ].join('; ');
            },
            labelStyle() {
                const bStyle = this.l.border_style || 'solid';
                const bWidth = bStyle === 'none' ? 0 : (this.l.border_width ?? 2);
                return [
                    `width: ${this.l.width_mm}mm`,
                    `min-height: ${this.l.height_mm}mm`,
                    `padding: ${this.l.padding_mm}mm`,
                    `background: ${this.l.bg_color || '#ffffff'}`,
                    `color: ${this.l.text_color || '#0f172a'}`,
                    `border: ${bWidth}px ${bStyle} ${this.l.border_color || '#0f172a'}`,
                    `border-radius: ${this.l.border_radius ?? 6}px`,
                    `font-family: ${this.fontStack(this.l.font_family)}`,
                    `transform: scale(${this.lzoom})`
                ].join('; ');
            }
        }"
    >
        {{-- Top Mode Switcher --}}
        <div class="zb-mode-bar">
            <button type="button" class="zb-mode-btn {{ $mode === 'barcode' ? 'active' : '' }}" wire:click="switchMode('barcode')">
                Product Barcode Designer
            </button>
            <button type="button" class="zb-mode-btn {{ $mode === 'label' ? 'active' : '' }}" wire:click="switchMode('label')">
                Order Shipping Label Designer
            </button>
        </div>

        {{-- MODE 1: PRODUCT BARCODE DESIGNER --}}
        @if($mode === 'barcode')
            <div class="zb-ribbon">
                <div class="zb-ribbon-group">
                    <span class="zb-rlabel">Font</span>
                    <select class="zb-select" style="height:30px;font-size:0.75rem;" x-model="d.font_family">
                        <option value="mono">Monospace</option>
                        <option value="sans">Sans (Inter/Arial)</option>
                        <option value="serif">Serif (Georgia)</option>
                        <option value="modern">Modern (Segoe/Futura)</option>
                        <option value="condensed">Condensed Narrow</option>
                    </select>
                </div>

                <div class="zb-ribbon-group">
                    <span class="zb-rlabel">Brand</span>
                    <button type="button" class="zb-tool-btn" :class="{ active: d.brand_bold }" @click="d.brand_bold = !d.brand_bold">B</button>
                    <button type="button" class="zb-tool-btn" style="font-style:italic;" :class="{ active: d.brand_italic }" @click="d.brand_italic = !d.brand_italic">I</button>
                    <button type="button" class="zb-tool-btn" :class="{ active: d.brand_uppercase }" @click="d.brand_uppercase = !d.brand_uppercase">AA</button>
                </div>

                <div class="zb-ribbon-group">
                    <span class="zb-rlabel">Title</span>
                    <button type="button" class="zb-tool-btn" :class="{ active: d.title_bold }" @click="d.title_bold = !d.title_bold">B</button>
                    <button type="button" class="zb-tool-btn" style="font-style:italic;" :class="{ active: d.title_italic }" @click="d.title_italic = !d.title_italic">I</button>
                </div>

                <div class="zb-ribbon-group">
                    <span class="zb-rlabel">Align</span>
                    <button type="button" class="zb-tool-btn" :class="{ active: d.text_align === 'left' }" @click="d.text_align = 'left'">L</button>
                    <button type="button" class="zb-tool-btn" :class="{ active: d.text_align === 'center' }" @click="d.text_align = 'center'">C</button>
                    <button type="button" class="zb-tool-btn" :class="{ active: d.text_align === 'right' }" @click="d.text_align = 'right'">R</button>
                </div>

                <div class="zb-ribbon-group">
                    <span class="zb-rlabel">Presets</span>
                    <button type="button" class="zb-preset-btn" wire:click="applyPreset(40, 25, 26, 4)">40&times;25</button>
                    <button type="button" class="zb-preset-btn" wire:click="applyPreset(50, 30, 34, 3)">50&times;30</button>
                    <button type="button" class="zb-preset-btn" wire:click="applyPreset(60, 40, 42, 3)">60&times;40</button>
                    <button type="button" class="zb-preset-btn" wire:click="applyPreset(70, 45, 48, 2)">70&times;45</button>
                    <button type="button" class="zb-preset-btn" wire:click="applyPreset(100, 60, 56, 2)">100&times;60</button>
                </div>
            </div>

            <div class="zb-grid">
                <div class="zb-panel">
                    <div class="zb-tabs">
                        <button type="button" class="zb-tab" :class="{ active: tab === 'text' }" @click="tab = 'text'">Content &amp; Show/Hide</button>
                        <button type="button" class="zb-tab" :class="{ active: tab === 'typo' }" @click="tab = 'typo'">Font Sizes &amp; Barcode</button>
                        <button type="button" class="zb-tab" :class="{ active: tab === 'size' }" @click="tab = 'size'">Size &amp; Border</button>
                        <button type="button" class="zb-tab" :class="{ active: tab === 'colors' }" @click="tab = 'colors'">Colors</button>
                        <button type="button" class="zb-tab" :class="{ active: tab === 'sheet' }" @click="tab = 'sheet'">Print Sheet</button>
                    </div>

                    <div class="zb-panel-body">
                        <div x-show="tab === 'text'" style="display:flex;flex-direction:column;gap:0.85rem;">
                            <div class="zb-fields">
                                <div class="zb-field">
                                    <label>Brand / Shop Header Text</label>
                                    <input type="text" class="zb-input" x-model="d.brand_text" placeholder="ZAGOTECHBD">
                                </div>
                                <div class="zb-field">
                                    <label>Auto-Barcode Prefix</label>
                                    <input type="text" class="zb-input" x-model="d.barcode_prefix" placeholder="ZGO" maxlength="8">
                                </div>
                                <div class="zb-field">
                                    <label>Price Prefix</label>
                                    <input type="text" class="zb-input" x-model="d.price_prefix" placeholder="৳ or MRP: Tk ">
                                </div>
                                <div class="zb-field">
                                    <label>Extra Footer Note (optional)</label>
                                    <input type="text" class="zb-input" x-model="d.custom_note" placeholder="e.g. Official Warranty">
                                </div>
                            </div>
                            <div class="zb-fields zb-fields-3">
                                <label class="zb-check"><input type="checkbox" x-model="d.show_brand"> Show Brand</label>
                                <label class="zb-check"><input type="checkbox" x-model="d.show_title"> Show Product Name</label>
                                <label class="zb-check"><input type="checkbox" x-model="d.show_barcode"> Show Barcode Bars</label>
                                <label class="zb-check"><input type="checkbox" x-model="d.show_code"> Show Code Number</label>
                                <label class="zb-check"><input type="checkbox" x-model="d.show_sku"> Show SKU</label>
                                <label class="zb-check"><input type="checkbox" x-model="d.show_price"> Show Price</label>
                            </div>
                        </div>

                        <div x-show="tab === 'typo'" x-cloak class="zb-fields zb-fields-3">
                            <div class="zb-field"><label>Brand Font Size (px)</label><input type="number" min="6" max="20" class="zb-input" x-model.number="d.brand_size"></div>
                            <div class="zb-field"><label>Product Title Size (px)</label><input type="number" min="6" max="22" class="zb-input" x-model.number="d.title_size"></div>
                            <div class="zb-field"><label>Barcode Text Size (px)</label><input type="number" min="6" max="22" class="zb-input" x-model.number="d.code_size"></div>
                            <div class="zb-field"><label>Letter Spacing (px)</label><input type="number" step="0.2" min="0" max="6" class="zb-input" x-model.number="d.code_spacing"></div>
                            <div class="zb-field"><label>SKU / Meta Size (px)</label><input type="number" min="6" max="16" class="zb-input" x-model.number="d.meta_size"></div>
                            <div class="zb-field"><label>Price Size (px)</label><input type="number" min="6" max="22" class="zb-input" x-model.number="d.price_size"></div>
                            <div class="zb-field"><label>Bar Height (px)</label><input type="number" min="14" max="90" class="zb-input" x-model.number="d.bar_height" wire:change="refreshSvg"></div>
                            <div class="zb-field"><label>Bar Width (x-dim)</label><input type="number" step="0.1" min="0.8" max="3.0" class="zb-input" x-model.number="d.bar_width" wire:change="refreshSvg"></div>
                            <div class="zb-field"><label>Quiet Zone</label><input type="number" min="4" max="16" class="zb-input" x-model.number="d.quiet_zone" wire:change="refreshSvg"></div>
                            <label class="zb-check"><input type="checkbox" x-model="d.code_bold"> Bold Code</label>
                            <label class="zb-check"><input type="checkbox" x-model="d.price_bold"> Bold Price</label>
                        </div>

                        <div x-show="tab === 'size'" x-cloak class="zb-fields zb-fields-3">
                            <div class="zb-field"><label>Width (mm)</label><input type="number" step="0.5" min="25" max="120" class="zb-input" x-model.number="d.width_mm"></div>
                            <div class="zb-field"><label>Height (mm)</label><input type="number" step="0.5" min="15" max="160" class="zb-input" x-model.number="d.height_mm"></div>
                            <div class="zb-field"><label>Padding (mm)</label><input type="number" step="0.5" min="0.5" max="12" class="zb-input" x-model.number="d.padding_mm"></div>
                            <div class="zb-field"><label>Grid Gap (mm)</label><input type="number" step="0.5" min="0" max="12" class="zb-input" x-model.number="d.gap_mm"></div>
                            <div class="zb-field">
                                <label>Border Style</label>
                                <select class="zb-select" x-model="d.border_style">
                                    <option value="solid">Solid Line</option>
                                    <option value="dashed">Dashed Cut Line</option>
                                    <option value="dotted">Dotted Line</option>
                                    <option value="none">No Border</option>
                                </select>
                            </div>
                            <div class="zb-field"><label>Border Width (px)</label><input type="number" min="0" max="4" class="zb-input" x-model.number="d.border_width"></div>
                            <div class="zb-field"><label>Corner Radius (px)</label><input type="number" min="0" max="16" class="zb-input" x-model.number="d.border_radius"></div>
                        </div>

                        <div x-show="tab === 'colors'" x-cloak class="zb-fields zb-fields-3">
                            <div class="zb-field"><label>Background</label><input type="color" class="zb-color" x-model="d.bg_color" wire:change="refreshSvg"></div>
                            <div class="zb-field"><label>Barcode Color</label><input type="color" class="zb-color" x-model="d.bar_color" wire:change="refreshSvg"></div>
                            <div class="zb-field"><label>Body Text</label><input type="color" class="zb-color" x-model="d.text_color"></div>
                            <div class="zb-field"><label>Brand Header</label><input type="color" class="zb-color" x-model="d.brand_color"></div>
                            <div class="zb-field"><label>Price Color</label><input type="color" class="zb-color" x-model="d.price_color"></div>
                            <div class="zb-field"><label>Border Color</label><input type="color" class="zb-color" x-model="d.border_color"></div>
                        </div>

                        <div x-show="tab === 'sheet'" x-cloak class="zb-fields">
                            <div class="zb-field">
                                <label>Default Print Mode</label>
                                <select class="zb-select" x-model="d.sheet_layout">
                                    <option value="grid">A4 Sticker Sheet Grid</option>
                                    <option value="thermal">Thermal Roll (1 per page)</option>
                                </select>
                            </div>
                            <div class="zb-field">
                                <label>Stickers Per Row</label>
                                <select class="zb-select" x-model.number="d.sheet_columns">
                                    @for($c = 1; $c <= 6; $c++)
                                        <option value="{{ $c }}">{{ $c }} per row</option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="zb-footer-bar">
                        <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                            <x-filament::button type="button" color="gray" wire:click="resetDesign" icon="heroicon-o-arrow-path">Reset Default</x-filament::button>
                            @if($testPrintIds !== '')
                                <x-filament::button tag="a" color="info" :href="route('admin.products.barcodes', ['ids' => $testPrintIds, 'copies' => 6])" target="_blank" icon="heroicon-o-printer">Test Print</x-filament::button>
                            @endif
                        </div>
                        <x-filament::button type="button" color="success" wire:click="saveDesign" icon="heroicon-o-check" size="lg">Save Barcode Design</x-filament::button>
                    </div>
                </div>

                <div class="zb-panel zb-sticky">
                    <div class="zb-panel-head">
                        <span>Live Barcode Preview (<span x-text="d.width_mm + '×' + d.height_mm + ' mm'"></span>)</span>
                        <div style="display:flex;align-items:center;gap:0.4rem;font-size:0.72rem;">
                            <span>Zoom</span>
                            <input type="range" min="1" max="2.4" step="0.05" x-model.number="zoom" style="width:76px;">
                        </div>
                    </div>
                    <div style="padding:0.6rem 1rem;border-bottom:1px solid #cbd5e1;background:#f8fafc;display:flex;gap:0.5rem;align-items:center;">
                        <label style="font-size:0.7rem;font-weight:700;color:#475569;white-space:nowrap;">Sample:</label>
                        <select class="zb-select" style="flex:1;height:30px;font-size:0.75rem;" wire:model.live="sampleProductId">
                            @forelse($sampleProducts as $sp)
                                <option value="{{ $sp['id'] }}">{{ $sp['name'] }} ({{ $sp['sku'] }})</option>
                            @empty
                                <option value="">Sample Tech Product</option>
                            @endforelse
                        </select>
                    </div>
                    <div class="zb-preview-stage">
                        <div class="zb-sticker" :style="stickerStyle()">
                            <div x-show="d.show_brand" :style="`font-size:${d.brand_size}px;font-weight:${d.brand_bold?800:400};font-style:${d.brand_italic?'italic':'normal'};text-transform:${d.brand_uppercase?'uppercase':'none'};color:${d.brand_color};letter-spacing:0.06em;line-height:1.1;`" x-text="d.brand_text || 'ZAGOTECHBD'"></div>
                            <div x-show="d.show_title" :style="`font-size:${d.title_size}px;font-weight:${d.title_bold?700:400};font-style:${d.title_italic?'italic':'normal'};line-height:1.15;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;`">{{ $sample['name'] }}</div>
                            <div x-show="d.show_barcode" style="margin:2px 0;max-width:100%;">{!! $previewSvg !!}</div>
                            <div x-show="d.show_code" :style="`font-size:${d.code_size}px;font-weight:${d.code_bold?700:400};letter-spacing:${d.code_spacing}px;line-height:1.1;`">{{ $sample['barcode'] }}</div>
                            <div x-show="d.show_sku || d.show_price" style="display:flex;justify-content:space-between;align-items:center;gap:6px;margin-top:1px;">
                                <span x-show="d.show_sku" :style="`font-size:${d.meta_size}px;opacity:0.85;`">{{ $sample['sku'] }}</span>
                                <span x-show="d.show_price" :style="`font-size:${d.price_size}px;font-weight:${d.price_bold?800:500};color:${d.price_color};margin-left:auto;`"><span x-text="d.price_prefix"></span>{{ number_format((float) $sample['price'], 0) }}</span>
                            </div>
                            <div x-show="d.custom_note" :style="`font-size:${Math.max(6, (d.meta_size || 8) - 1)}px;opacity:0.75;line-height:1.1;margin-top:1px;`" x-text="d.custom_note"></div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- MODE 2: ORDER SHIPPING LABEL DESIGNER --}}
        @if($mode === 'label')
            <div class="zb-ribbon">
                <div class="zb-ribbon-group">
                    <span class="zb-rlabel">Font</span>
                    <select class="zb-select" style="height:30px;font-size:0.75rem;" x-model="l.font_family">
                        <option value="sans">Sans (Inter/Arial)</option>
                        <option value="mono">Monospace</option>
                        <option value="serif">Serif (Georgia)</option>
                        <option value="modern">Modern</option>
                        <option value="condensed">Condensed</option>
                    </select>
                </div>

                <div class="zb-ribbon-group">
                    <span class="zb-rlabel">Brand</span>
                    <button type="button" class="zb-tool-btn" :class="{ active: l.brand_bold }" @click="l.brand_bold = !l.brand_bold">B</button>
                    <button type="button" class="zb-tool-btn" style="font-style:italic;" :class="{ active: l.brand_italic }" @click="l.brand_italic = !l.brand_italic">I</button>
                </div>

                <div class="zb-ribbon-group">
                    <span class="zb-rlabel">Label Presets</span>
                    <button type="button" class="zb-preset-btn" wire:click="applyLabelPreset(100, 150, 44, 'thermal')">4&times;6&Prime; (100&times;150)</button>
                    <button type="button" class="zb-preset-btn" wire:click="applyLabelPreset(100, 100, 34, 'thermal')">4&times;4&Prime; (100&times;100)</button>
                    <button type="button" class="zb-preset-btn" wire:click="applyLabelPreset(75, 100, 30, 'thermal')">3&times;4&Prime; (75&times;100)</button>
                    <button type="button" class="zb-preset-btn" wire:click="applyLabelPreset(100, 132, 40, 'a4')">A4 2-Col</button>
                </div>
            </div>

            <div class="zb-grid">
                <div class="zb-panel">
                    <div class="zb-tabs">
                        <button type="button" class="zb-tab" :class="{ active: ltab === 'content' }" @click="ltab = 'content'">Content &amp; Show/Hide</button>
                        <button type="button" class="zb-tab" :class="{ active: ltab === 'typo' }" @click="ltab = 'typo'">Font Sizes &amp; Barcode</button>
                        <button type="button" class="zb-tab" :class="{ active: ltab === 'size' }" @click="ltab = 'size'">Size, Border &amp; Colors</button>
                    </div>

                    <div class="zb-panel-body">
                        <div x-show="ltab === 'content'" style="display:flex;flex-direction:column;gap:0.85rem;">
                            <div class="zb-fields">
                                <div class="zb-field">
                                    <label>Shop Header Text</label>
                                    <input type="text" class="zb-input" x-model="l.brand_text" placeholder="ZAGOTECHBD">
                                </div>
                                <div class="zb-field">
                                    <label>Footer Website Text</label>
                                    <input type="text" class="zb-input" x-model="l.footer_text" placeholder="zagotechbd.com">
                                </div>
                                <div class="zb-field">
                                    <label>Default Print Layout</label>
                                    <select class="zb-select" x-model="l.default_layout">
                                        <option value="thermal">Thermal (1 label per page)</option>
                                        <option value="a4">A4 Grid (2 labels per row)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="zb-fields zb-fields-3">
                                <label class="zb-check"><input type="checkbox" x-model="l.show_hotline"> Hotline</label>
                                <label class="zb-check"><input type="checkbox" x-model="l.show_date"> Order Date</label>
                                <label class="zb-check"><input type="checkbox" x-model="l.show_courier_badge"> Courier Badge</label>
                                <label class="zb-check"><input type="checkbox" x-model="l.show_barcode"> Barcode</label>
                                <label class="zb-check"><input type="checkbox" x-model="l.show_cod"> COD Box</label>
                                <label class="zb-check"><input type="checkbox" x-model="l.show_order_number"> Order ID Box</label>
                                <label class="zb-check"><input type="checkbox" x-model="l.show_items"> Items Table</label>
                                <label class="zb-check"><input type="checkbox" x-model="l.show_sku"> Item SKU</label>
                                <label class="zb-check"><input type="checkbox" x-model="l.show_note"> Order Note</label>
                                <label class="zb-check"><input type="checkbox" x-model="l.show_footer"> Footer</label>
                            </div>
                        </div>

                        <div x-show="ltab === 'typo'" x-cloak class="zb-fields zb-fields-3">
                            <div class="zb-field"><label>Brand Size (px)</label><input type="number" min="10" max="28" class="zb-input" x-model.number="l.brand_size"></div>
                            <div class="zb-field"><label>Customer Name (px)</label><input type="number" min="10" max="24" class="zb-input" x-model.number="l.name_size"></div>
                            <div class="zb-field"><label>Phone Size (px)</label><input type="number" min="10" max="24" class="zb-input" x-model.number="l.phone_size"></div>
                            <div class="zb-field"><label>Address Size (px)</label><input type="number" min="8" max="18" class="zb-input" x-model.number="l.addr_size"></div>
                            <div class="zb-field"><label>COD Amount (px)</label><input type="number" min="12" max="28" class="zb-input" x-model.number="l.cod_size"></div>
                            <div class="zb-field"><label>Items Table (px)</label><input type="number" min="8" max="15" class="zb-input" x-model.number="l.table_size"></div>
                            <div class="zb-field"><label>Barcode Height (px)</label><input type="number" min="20" max="80" class="zb-input" x-model.number="l.bar_height" wire:change="refreshLabelSvg"></div>
                            <div class="zb-field"><label>Bar Width</label><input type="number" step="0.1" min="0.9" max="2.6" class="zb-input" x-model.number="l.bar_width" wire:change="refreshLabelSvg"></div>
                        </div>

                        <div x-show="ltab === 'size'" x-cloak class="zb-fields zb-fields-3">
                            <div class="zb-field"><label>Label Width (mm)</label><input type="number" step="1" min="60" max="200" class="zb-input" x-model.number="l.width_mm"></div>
                            <div class="zb-field"><label>Label Height (mm)</label><input type="number" step="1" min="60" max="280" class="zb-input" x-model.number="l.height_mm"></div>
                            <div class="zb-field"><label>Padding (mm)</label><input type="number" step="0.5" min="1" max="12" class="zb-input" x-model.number="l.padding_mm"></div>
                            <div class="zb-field">
                                <label>Border Style</label>
                                <select class="zb-select" x-model="l.border_style">
                                    <option value="solid">Solid</option>
                                    <option value="dashed">Dashed</option>
                                    <option value="dotted">Dotted</option>
                                    <option value="none">None</option>
                                </select>
                            </div>
                            <div class="zb-field"><label>Border Width (px)</label><input type="number" min="0" max="4" class="zb-input" x-model.number="l.border_width"></div>
                            <div class="zb-field"><label>Corner Radius (px)</label><input type="number" min="0" max="16" class="zb-input" x-model.number="l.border_radius"></div>
                            <div class="zb-field"><label>Accent Color</label><input type="color" class="zb-color" x-model="l.accent_color"></div>
                            <div class="zb-field"><label>Border Color</label><input type="color" class="zb-color" x-model="l.border_color"></div>
                            <div class="zb-field"><label>Background</label><input type="color" class="zb-color" x-model="l.bg_color" wire:change="refreshLabelSvg"></div>
                            <div class="zb-field"><label>Text Color</label><input type="color" class="zb-color" x-model="l.text_color"></div>
                            <div class="zb-field"><label>Barcode Color</label><input type="color" class="zb-color" x-model="l.bar_color" wire:change="refreshLabelSvg"></div>
                        </div>
                    </div>

                    <div class="zb-footer-bar">
                        <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                            <x-filament::button type="button" color="gray" wire:click="resetLabelDesign" icon="heroicon-o-arrow-path">Reset Default</x-filament::button>
                            @if(! empty($sampleOrder['id']))
                                <x-filament::button tag="a" color="info" :href="route('admin.orders.labels', ['ids' => $sampleOrder['id']])" target="_blank" icon="heroicon-o-printer">Test Label Print</x-filament::button>
                            @endif
                        </div>
                        <x-filament::button type="button" color="success" wire:click="saveLabelDesign" icon="heroicon-o-check" size="lg">Save Label Design</x-filament::button>
                    </div>
                </div>

                {{-- Live Shipping Label Preview --}}
                <div class="zb-panel zb-sticky">
                    <div class="zb-panel-head">
                        <span>Live Shipping Label (<span x-text="l.width_mm + '×' + l.height_mm + ' mm'"></span>)</span>
                        <div style="display:flex;align-items:center;gap:0.4rem;font-size:0.72rem;">
                            <span>Zoom</span>
                            <input type="range" min="0.55" max="1.2" step="0.05" x-model.number="lzoom" style="width:76px;">
                        </div>
                    </div>
                    <div class="zb-preview-stage">
                        <div class="zb-label-card" :style="labelStyle()">
                            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:6px;padding-bottom:6px;" :style="`border-bottom:2px solid ${l.accent_color}`">
                                <div>
                                    <div :style="`font-size:${l.brand_size}px;font-weight:${l.brand_bold?900:500};font-style:${l.brand_italic?'italic':'normal'};color:${l.accent_color};line-height:1.1;`" x-text="l.brand_text || 'ZAGOTECHBD'"></div>
                                    <div style="font-size:9px;color:#334155;margin-top:2px;" x-show="l.show_hotline || l.show_date">
                                        <span x-show="l.show_hotline">Hotline: 09612-000810<br></span>
                                        <span x-show="l.show_date">{{ $sampleOrder['date'] ?? '' }}</span>
                                    </div>
                                </div>
                                <span x-show="l.show_courier_badge" style="padding:3px 7px;border-radius:4px;color:#fff;font-size:9px;font-weight:800;" :style="`background:${l.accent_color}`">{{ $sampleOrder['courier'] ?? 'STEADFAST' }}</span>
                            </div>

                            <div x-show="l.show_barcode" style="border:1px dashed #64748b;border-radius:4px;padding:4px 6px;text-align:center;">
                                {!! $labelPreviewSvg !!}
                            </div>

                            <div x-show="l.show_cod || l.show_order_number" style="display:flex;border-radius:4px;overflow:hidden;" :style="`border:2px solid ${l.accent_color}`">
                                <div x-show="l.show_cod" style="flex:1;padding:4px 8px;background:#f8fafc;">
                                    <div style="font-size:8px;font-weight:800;color:#475569;text-transform:uppercase;">Cash To Collect</div>
                                    <div :style="`font-size:${l.cod_size}px;font-weight:900;line-height:1.1;`">৳{{ number_format((float) ($sampleOrder['cod'] ?? 0), 0) }}</div>
                                </div>
                                <div x-show="l.show_order_number" style="padding:4px 8px;color:#fff;text-align:right;display:flex;flex-direction:column;justify-content:center;" :style="`background:${l.accent_color}`">
                                    <small style="font-size:7px;text-transform:uppercase;color:#cbd5e1;">Order ID</small>
                                    <strong style="font-size:10px;font-family:monospace;">{{ $sampleOrder['order_number'] ?? '' }}</strong>
                                </div>
                            </div>

                            <div style="border:1.5px solid #334155;border-radius:4px;padding:6px 8px;">
                                <div style="font-size:8px;font-weight:800;color:#475569;text-transform:uppercase;">Ship To</div>
                                <div :style="`font-size:${l.name_size}px;font-weight:900;`">{{ $sampleOrder['customer_name'] ?? '' }}</div>
                                <div :style="`font-size:${l.phone_size}px;font-weight:800;font-family:monospace;`">&#9742; {{ $sampleOrder['customer_phone'] ?? '' }}</div>
                                <div :style="`font-size:${l.addr_size}px;line-height:1.35;`">{{ $sampleOrder['address'] ?? '' }}, <strong>{{ $sampleOrder['city'] ?? '' }}</strong></div>
                            </div>

                            <div x-show="l.show_items" style="border:1.5px solid #334155;border-radius:4px;padding:5px 7px;">
                                <table style="width:100%;border-collapse:collapse;" :style="`font-size:${l.table_size}px;`">
                                    <thead><tr><th style="text-align:left;border-bottom:1px solid #0f172a;">Product</th><th style="text-align:right;border-bottom:1px solid #0f172a;">Qty</th></tr></thead>
                                    <tbody>
                                        @foreach(($sampleOrder['items'] ?? []) as $it)
                                            <tr>
                                                <td style="padding:2px 0;"><strong>{{ $it['name'] }}</strong> <span x-show="l.show_sku" style="color:#64748b;">({{ $it['sku'] }})</span></td>
                                                <td style="text-align:right;">{{ $it['qty'] }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div x-show="l.show_note" style="font-size:9px;background:#fef9c3;border:1px solid #ca8a04;border-radius:4px;padding:4px 7px;color:#713f12;">
                                <strong>Note:</strong> {{ $sampleOrder['note'] ?? '' }}
                            </div>

                            <div x-show="l.show_footer" style="margin-top:auto;padding-top:5px;border-top:1px dashed #64748b;display:flex;justify-content:space-between;font-size:8px;color:#475569;">
                                <span>Dhaka, Bangladesh</span>
                                <strong x-text="l.footer_text || 'zagotechbd.com'"></strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-filament-panels::page>
