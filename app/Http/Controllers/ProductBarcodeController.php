<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\BarcodeService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductBarcodeController extends Controller
{
    public function show(Request $request, BarcodeService $barcode): View
    {
        abort_unless($request->user()?->is_admin, 403);

        $ids = collect(explode(',', (string) $request->query('ids', '')))
            ->map(fn (string $id): int => (int) trim($id))
            ->filter(fn (int $id): bool => $id > 0)
            ->unique()
            ->values()
            ->all();

        abort_if($ids === [], 404, 'No products selected for barcode printing.');

        $products = Product::query()
            ->whereIn('id', $ids)
            ->orderByDesc('id')
            ->get();

        abort_if($products->isEmpty(), 404, 'Selected products not found.');

        $design = BarcodeService::getDesignConfig();
        $copies = max(1, min(100, (int) $request->query('copies', 1)));
        $layout = in_array($request->query('layout'), ['grid', 'thermal'], true)
            ? (string) $request->query('layout')
            : (string) ($design['sheet_layout'] ?? 'grid');
        $columns = max(1, min(6, (int) $request->query('cols', (int) ($design['sheet_columns'] ?? 3))));

        $stickers = [];
        foreach ($products as $product) {
            $code = $product->barcodeValue();
            $svg = $barcode->renderSvg(
                $code,
                height: (int) ($design['bar_height'] ?? 34),
                barWidth: (float) ($design['bar_width'] ?? 1.4),
                showText: false,
                barColor: (string) ($design['bar_color'] ?? '#000000'),
                bgColor: (string) ($design['bg_color'] ?? '#ffffff'),
                quietZone: (int) ($design['quiet_zone'] ?? 8),
            );

            for ($i = 0; $i < $copies; $i++) {
                $stickers[] = [
                    'product' => $product,
                    'code' => $code,
                    'svg' => $svg,
                ];
            }
        }

        return view('admin.product-barcodes', [
            'stickers' => $stickers,
            'design' => $design,
            'fontStack' => BarcodeService::fontStack((string) ($design['font_family'] ?? 'mono')),
            'copies' => $copies,
            'layout' => $layout,
            'columns' => $columns,
            'idsQuery' => implode(',', $ids),
        ]);
    }
}
