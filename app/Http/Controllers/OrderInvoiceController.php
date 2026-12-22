<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\SiteSetting;
use App\Services\BarcodeService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderInvoiceController extends Controller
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

        abort_if($ids === [], 404, 'No orders selected for invoice printing.');

        $orders = Order::query()
            ->with('items')
            ->whereIn('id', $ids)
            ->orderByDesc('created_at')
            ->get();

        abort_if($orders->isEmpty(), 404, 'Selected orders not found.');

        $paper = $request->query('paper') === 'a5' ? 'a5' : 'a4';

        $invoices = $orders->map(function (Order $order) use ($barcode): array {
            $code = (string) ($order->courier_tracking_code ?: $order->order_number);

            return [
                'order' => $order,
                'barcode_svg' => $barcode->renderSvg($code, 34, 1.35, true),
            ];
        });

        return view('admin.order-invoice', [
            'invoices' => $invoices,
            'paper' => $paper,
            'idsQuery' => implode(',', $ids),
            'siteName' => (string) SiteSetting::getValue('site_name', 'ZAGOTECHBD'),
            'siteTagline' => (string) SiteSetting::getValue('site_tagline', 'Trusted Computer & Tech Shop in Bangladesh'),
            'hotline' => (string) SiteSetting::getValue('hotline', '09612-000810'),
            'supportEmail' => (string) SiteSetting::getValue('support_email', 'support@zagotechbd.com'),
            'headOffice' => (string) SiteSetting::getValue('head_office', 'Dhaka, Bangladesh'),
        ]);
    }
}
