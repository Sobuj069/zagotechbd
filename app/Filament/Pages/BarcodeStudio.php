<?php

namespace App\Filament\Pages;

use App\Models\Product;
use App\Services\BarcodeService;
use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class BarcodeStudio extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedQrCode;

    protected static string|UnitEnum|null $navigationGroup = 'Catalog';

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationLabel = 'Barcode Designer';

    protected static ?string $title = 'Barcode & Label Designer (A-to-Z)';

    protected string $view = 'filament.pages.barcode-studio';

    /**
     * @var array<string, mixed>
     */
    public array $design = [];

    public ?int $sampleProductId = null;

    /**
     * @var array<int, array{id: int, name: string, sku: string, barcode: string, price: float}>
     */
    public array $sampleProducts = [];

    public string $previewSvg = '';

    public function mount(): void
    {
        $this->design = BarcodeService::getDesignConfig();
        $this->loadSamples();
        $this->refreshSvg();
    }

    public function loadSamples(): void
    {
        $products = Product::query()
            ->orderByDesc('id')
            ->limit(25)
            ->get(['id', 'name', 'sku', 'barcode', 'price']);

        $this->sampleProducts = $products->map(fn (Product $p): array => [
            'id' => $p->id,
            'name' => $p->name,
            'sku' => (string) $p->sku,
            'barcode' => $p->barcodeValue(),
            'price' => (float) $p->price,
        ])->all();

        if (! $this->sampleProductId && $this->sampleProducts !== []) {
            $this->sampleProductId = $this->sampleProducts[0]['id'];
        }
    }

    public function currentSample(): array
    {
        foreach ($this->sampleProducts as $item) {
            if ($item['id'] === (int) $this->sampleProductId) {
                return $item;
            }
        }

        return [
            'id' => 1,
            'name' => 'Sample Tech Product Name',
            'sku' => 'ZGO-LAP-01',
            'barcode' => BarcodeService::formatProductCode(1, (string) ($this->design['barcode_prefix'] ?? 'ZGO')),
            'price' => 14500.0,
        ];
    }

    public function updatedSampleProductId(): void
    {
        $this->refreshSvg();
    }

    public function applyPreset(float $width, float $height, int $barHeight = 32, int $cols = 3): void
    {
        $this->design['width_mm'] = $width;
        $this->design['height_mm'] = $height;
        $this->design['bar_height'] = $barHeight;
        $this->design['sheet_columns'] = $cols;
        $this->refreshSvg();
    }

    public function refreshSvg(): void
    {
        $sample = $this->currentSample();
        $code = (string) ($sample['barcode'] ?: BarcodeService::formatProductCode(1));

        $this->previewSvg = app(BarcodeService::class)->renderSvg(
            $code,
            height: max(14, min(90, (int) ($this->design['bar_height'] ?? 34))),
            barWidth: max(0.8, min(3.0, (float) ($this->design['bar_width'] ?? 1.4))),
            showText: false,
            barColor: (string) ($this->design['bar_color'] ?? '#000000'),
            bgColor: (string) ($this->design['bg_color'] ?? '#ffffff'),
            quietZone: max(4, min(16, (int) ($this->design['quiet_zone'] ?? 8))),
        );
    }

    public function saveDesign(): void
    {
        $this->design = BarcodeService::saveDesignConfig($this->design);
        $this->loadSamples();
        $this->refreshSvg();

        Notification::make()
            ->title('Barcode design saved!')
            ->body('All Product Barcodes will now print using your custom A-to-Z design.')
            ->success()
            ->send();
    }

    public function resetDesign(): void
    {
        $this->design = BarcodeService::resetDesignConfig();
        $this->loadSamples();
        $this->refreshSvg();

        Notification::make()
            ->title('Design reset to default')
            ->success()
            ->send();
    }
}
