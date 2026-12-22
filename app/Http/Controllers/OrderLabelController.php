<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\SiteSetting;
use App\Services\BarcodeService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderLabelController extends Controller
{
    public function show(Request $request, BarcodeService $barcode): View
    {
        abort_unless($request->user()?->is_admin, 403);

        $rawIds = (string) $request->query('ids', '');
        $ids = collect(explode(',', $rawIds))
            ->map(fn (string $id): int => (int) trim($id))
            ->filter(fn (int $id): bool => $id > 0)
            ->unique()
            ->values()
            ->all();

        abort_if($ids === [], 404, 'No orders selected for label printing.');

        $orders = Order::query()
            ->with('items')
            ->whereIn('id', $ids)
            ->orderByDesc('created_at')
            ->get();

        abort_if($orders->isEmpty(), 404, 'Selected orders not found.');

        $design = BarcodeService::getLabelConfig();
        $layout = in_array($request->query('layout'), ['thermal', 'a4'], true)
            ? (string) $request->query('layout')
            : (string) ($design['default_layout'] ?? 'thermal');

        $labels = $orders->map(function (Order $order) use ($barcode, $design): array {
            $code = (string) ($order->courier_tracking_code ?: $order->courier_consignment_id ?: $order->order_number);

            return [
                'order' => $order,
                'barcode_value' => $code,
                'barcode_svg' => $barcode->renderSvg(
                    $code,
                    height: (int) ($design['bar_height'] ?? 42),
                    barWidth: (float) ($design['bar_width'] ?? 1.55),
                    showText: true,
                    barColor: (string) ($design['bar_color'] ?? '#000000'),
                    bgColor: (string) ($design['bg_color'] ?? '#ffffff'),
                ),
                'cod_amount' => $order->payment_status?->value === 'paid' ? 0.0 : (float) $order->total,
            ];
        });

        return view('admin.order-labels', [
            'labels' => $labels,
            'design' => $design,
            'fontStack' => BarcodeService::fontStack((string) ($design['font_family'] ?? 'sans')),
            'layout' => $layout,
            'idsQuery' => implode(',', $ids),
            'siteName' => (string) ($design['brand_text'] ?: SiteSetting::getValue('site_name', 'ZAGOTECHBD')),
            'hotline' => (string) SiteSetting::getValue('hotline', '09612-000810'),
            'headOffice' => (string) SiteSetting::getValue('head_office', 'Dhaka, Bangladesh'),
        ]);
    }
}
