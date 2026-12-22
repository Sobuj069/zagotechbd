<?php

namespace App\Filament\Pages;

use App\Models\Order;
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

    protected static ?string $navigationLabel = 'Barcode & Label Designer';

    protected static ?string $title = 'Barcode & Shipping Label Designer';

    protected string $view = 'filament.pages.barcode-studio';

    public string $mode = 'barcode';

    /**
     * @var array<string, mixed>
     */
    public array $design = [];

    /**
     * @var array<string, mixed>
     */
    public array $labelDesign = [];

    public ?int $sampleProductId = null;

    public ?int $sampleOrderId = null;

    /**
     * @var array<int, array{id: int, name: string, sku: string, barcode: string, price: float}>
     */
    public array $sampleProducts = [];

    /**
     * @var array<string, mixed>
     */
    public array $sampleOrder = [];

    public string $previewSvg = '';

    public string $labelPreviewSvg = '';

    public function mount(): void
    {
        $this->mode = request()->query('mode') === 'label' ? 'label' : 'barcode';
        $this->design = BarcodeService::getDesignConfig();
        $this->labelDesign = BarcodeService::getLabelConfig();
        $this->loadSamples();
        $this->refreshSvg();
        $this->refreshLabelSvg();
    }

    public function switchMode(string $mode): void
    {
        $this->mode = $mode === 'label' ? 'label' : 'barcode';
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

        $order = Order::query()->with('items')->latest()->first();
        if ($order) {
            $this->sampleOrderId = $order->id;
            $this->sampleOrder = [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'customer_name' => $order->customer_name,
                'customer_phone' => $order->customer_phone,
                'address' => $order->shipping_address,
                'city' => $order->city,
                'courier' => strtoupper((string) ($order->courier_provider ?: 'STEADFAST')),
                'code' => (string) ($order->courier_tracking_code ?: $order->courier_consignment_id ?: $order->order_number),
                'cod' => $order->payment_status?->value === 'paid' ? 0.0 : (float) $order->total,
                'note' => (string) ($order->notes ?: 'Handle with care — Electronics'),
                'date' => $order->created_at?->format('d M Y, h:i A') ?: now()->format('d M Y, h:i A'),
                'items' => $order->items->take(3)->map(fn ($i): array => [
                    'name' => $i->product_name,
                    'sku' => $i->product_sku,
                    'qty' => $i->quantity,
                    'total' => (float) $i->line_total,
                ])->all(),
            ];
        } else {
            $this->sampleOrderId = null;
            $this->sampleOrder = [
                'id' => null,
                'order_number' => 'NT-20261222-DEMO',
                'customer_name' => 'Tanvir Hasan',
                'customer_phone' => '01712-345678',
                'address' => 'House 12, Road 4, Mirpur 10',
                'city' => 'Dhaka',
                'courier' => 'STEADFAST',
                'code' => 'NT-20261222-DEMO',
                'cod' => 12500.0,
                'note' => 'Call before delivery',
                'date' => now()->format('d M Y, h:i A'),
                'items' => [
                    ['name' => 'Wireless Gaming Mouse', 'sku' => 'ZGO-MSE-01', 'qty' => 1, 'total' => 12500.0],
                ],
            ];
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

    public function applyLabelPreset(float $width, float $height, int $barHeight = 42, string $layout = 'thermal'): void
    {
        $this->labelDesign['width_mm'] = $width;
        $this->labelDesign['height_mm'] = $height;
        $this->labelDesign['bar_height'] = $barHeight;
        $this->labelDesign['default_layout'] = $layout;
        $this->refreshLabelSvg();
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

    public function refreshLabelSvg(): void
    {
        $code = (string) ($this->sampleOrder['code'] ?? 'NT-20261222-DEMO');

        $this->labelPreviewSvg = app(BarcodeService::class)->renderSvg(
            $code,
            height: max(20, min(80, (int) ($this->labelDesign['bar_height'] ?? 42))),
            barWidth: max(0.9, min(2.6, (float) ($this->labelDesign['bar_width'] ?? 1.55))),
            showText: true,
            barColor: (string) ($this->labelDesign['bar_color'] ?? '#000000'),
            bgColor: (string) ($this->labelDesign['bg_color'] ?? '#ffffff'),
        );
    }

    public function saveDesign(): void
    {
        $this->design = BarcodeService::saveDesignConfig($this->design);
        $this->loadSamples();
        $this->refreshSvg();

        Notification::make()
            ->title('Product barcode design saved!')
            ->body('All Product Barcodes will now print using your custom design.')
            ->success()
            ->send();
    }

    public function resetDesign(): void
    {
        $this->design = BarcodeService::resetDesignConfig();
        $this->loadSamples();
        $this->refreshSvg();

        Notification::make()
            ->title('Barcode design reset to default')
            ->success()
            ->send();
    }

    public function saveLabelDesign(): void
    {
        $this->labelDesign = BarcodeService::saveLabelConfig($this->labelDesign);
        $this->refreshLabelSvg();

        Notification::make()
            ->title('Shipping label design saved!')
            ->body('All Order Shipping Labels will now print using your custom design.')
            ->success()
            ->send();
    }

    public function resetLabelDesign(): void
    {
        $this->labelDesign = BarcodeService::resetLabelConfig();
        $this->refreshLabelSvg();

        Notification::make()
            ->title('Shipping label design reset to default')
            ->success()
            ->send();
    }
}
