<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\SiteSetting;

class CourierManager
{
    public function __construct(
        public SteadfastService $steadfast,
        public PathaoService $pathao,
    ) {}

    /**
     * Return all dynamically enabled & configured couriers.
     *
     * @return array<string, string>
     */
    public function availableProviders(): array
    {
        $providers = [];

        if ($this->steadfast->isEnabled()) {
            $providers['steadfast'] = 'Steadfast';
        }
        if ($this->pathao->isEnabled()) {
            $providers['pathao'] = 'Pathao';
        }

        return $providers;
    }

    public function defaultProvider(): ?string
    {
        $available = $this->availableProviders();
        if ($available === []) {
            return null;
        }

        $configured = (string) SiteSetting::getValue('courier_default', '');
        if ($configured !== '' && isset($available[$configured])) {
            return $configured;
        }

        return array_key_first($available);
    }

    public function providerLabel(?string $provider): string
    {
        return match ($provider) {
            'steadfast' => 'Steadfast Courier',
            'pathao' => 'Pathao Courier',
            default => $provider ? ucfirst($provider) : 'Not Assigned',
        };
    }

    public function trackingUrl(Order $order): ?string
    {
        return match ($order->courier_provider) {
            'steadfast' => $this->steadfast->trackingUrl($order->courier_tracking_code ?: $order->courier_consignment_id),
            'pathao' => $this->pathao->trackingUrl($order->courier_consignment_id),
            default => null,
        };
    }

    /**
     * Dispatch an order to the requested courier provider and persist tracking info.
     *
     * @param  array<string, mixed>  $custom
     * @return array{success: bool, message: string, consignment_id?: string, tracking_code?: string}
     */
    public function send(Order $order, string $provider, array $custom = []): array
    {
        $result = match ($provider) {
            'steadfast' => $this->steadfast->createOrder($order, $custom),
            'pathao' => $this->pathao->createOrder($order, $custom),
            default => ['success' => false, 'message' => "Unsupported courier provider: {$provider}"],
        };

        if (! ($result['success'] ?? false)) {
            return $result;
        }

        $updates = [
            'courier_provider' => $provider,
            'courier_consignment_id' => $result['consignment_id'] ?? null,
            'courier_tracking_code' => $result['tracking_code'] ?? ($result['consignment_id'] ?? null),
            'courier_status' => $result['courier_status'] ?? 'pending',
            'courier_sent_at' => now(),
            'courier_response_json' => $result['raw'] ?? null,
        ];

        if (in_array($order->status, [OrderStatus::Pending, OrderStatus::Processing], true)) {
            $updates['status'] = OrderStatus::Shipped;
        }

        $order->update($updates);

        return $result;
    }

    /**
     * Refresh live status from the assigned courier API and update the order.
     *
     * @return array{success: bool, status?: string, message?: string}
     */
    public function syncStatus(Order $order): array
    {
        if (! $order->courier_provider || (! $order->courier_consignment_id && ! $order->courier_tracking_code)) {
            return [
                'success' => false,
                'message' => 'This order has not been dispatched to a courier yet.',
            ];
        }

        $result = match ($order->courier_provider) {
            'steadfast' => $this->steadfast->trackOrder($order->courier_consignment_id, $order->courier_tracking_code),
            'pathao' => $this->pathao->trackOrder((string) $order->courier_consignment_id),
            default => ['success' => false, 'message' => 'Unsupported courier provider.'],
        };

        if (! ($result['success'] ?? false)) {
            return $result;
        }

        $statusText = (string) ($result['status'] ?? 'unknown');
        $updates = [
            'courier_status' => $statusText,
            'courier_response_json' => $result['raw'] ?? $order->courier_response_json,
        ];

        $normalized = strtolower($statusText);
        if (str_contains($normalized, 'delivered') && ! str_contains($normalized, 'partial')) {
            $updates['status'] = OrderStatus::Delivered;
        } elseif (str_contains($normalized, 'cancelled') || str_contains($normalized, 'returned')) {
            $updates['status'] = OrderStatus::Cancelled;
        }

        $order->update($updates);

        return [
            'success' => true,
            'status' => $statusText,
            'message' => "Courier status updated: {$statusText}",
        ];
    }
}
