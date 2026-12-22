<?php

namespace App\Services;

use App\Models\Order;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SteadfastService
{
    public function getBaseUrl(?string $override = null): string
    {
        $url = trim((string) ($override ?: SiteSetting::getValue('steadfast_base_url', 'https://portal.packzy.com/api/v1')));

        return rtrim($url !== '' ? $url : 'https://portal.packzy.com/api/v1', '/');
    }

    public function isConfigured(): bool
    {
        return trim((string) SiteSetting::getValue('steadfast_api_key', '')) !== ''
            && trim((string) SiteSetting::getValue('steadfast_secret_key', '')) !== '';
    }

    public function isEnabled(): bool
    {
        return $this->isConfigured() && SiteSetting::bool('steadfast_enabled', true);
    }

    /**
     * @return array<string, string>
     */
    protected function headers(?string $apiKey = null, ?string $secretKey = null): array
    {
        return [
            'Api-Key' => trim((string) ($apiKey ?? SiteSetting::getValue('steadfast_api_key', ''))),
            'Secret-Key' => trim((string) ($secretKey ?? SiteSetting::getValue('steadfast_secret_key', ''))),
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ];
    }

    /**
     * Test Steadfast API credentials using the balance endpoint.
     *
     * @param  array<string, mixed>|null  $credentials
     * @return array{success: bool, message: string, balance?: float|null}
     */
    public function testConnection(?array $credentials = null): array
    {
        $apiKey = trim((string) ($credentials['api_key'] ?? SiteSetting::getValue('steadfast_api_key', '')));
        $secretKey = trim((string) ($credentials['secret_key'] ?? SiteSetting::getValue('steadfast_secret_key', '')));
        $baseUrl = $this->getBaseUrl($credentials['base_url'] ?? null);

        if ($apiKey === '' || $secretKey === '') {
            return [
                'success' => false,
                'message' => 'Please enter both Steadfast API Key and Secret Key.',
            ];
        }

        try {
            $response = Http::timeout(15)
                ->withHeaders($this->headers($apiKey, $secretKey))
                ->get("{$baseUrl}/get_balance");

            $data = $response->json();

            if ($response->successful() && (int) ($data['status'] ?? 0) === 200) {
                $balance = isset($data['current_balance']) ? (float) $data['current_balance'] : null;

                return [
                    'success' => true,
                    'balance' => $balance,
                    'message' => 'Steadfast connected successfully!'.($balance !== null ? ' Current balance: ৳'.number_format($balance, 2) : ''),
                ];
            }

            return [
                'success' => false,
                'message' => (string) ($data['message'] ?? 'Steadfast rejected the credentials (HTTP '.$response->status().').'),
            ];
        } catch (\Throwable $e) {
            Log::error('Steadfast testConnection failed: '.$e->getMessage());

            return [
                'success' => false,
                'message' => 'Could not reach Steadfast API: '.$e->getMessage(),
            ];
        }
    }

    /**
     * Dispatch an order to Steadfast Courier.
     *
     * @param  array<string, mixed>  $custom
     * @return array{success: bool, consignment_id?: string, tracking_code?: string, courier_status?: string, message: string, raw?: mixed}
     */
    public function createOrder(Order $order, array $custom = []): array
    {
        if (! $this->isConfigured()) {
            return [
                'success' => false,
                'message' => 'Steadfast API credentials are not configured in Courier Settings.',
            ];
        }

        $phone = $this->normalizePhone((string) ($custom['recipient_phone'] ?? $order->customer_phone));
        $codAmount = isset($custom['cod_amount'])
            ? (float) $custom['cod_amount']
            : ($order->payment_status?->value === 'paid' ? 0.0 : (float) $order->total);

        $address = trim((string) ($custom['recipient_address'] ?? $order->shipping_address));
        if ($order->city && ! str_contains(strtolower($address), strtolower($order->city))) {
            $address .= ', '.$order->city;
        }

        $payload = [
            'invoice' => $order->order_number,
            'recipient_name' => (string) ($custom['recipient_name'] ?? $order->customer_name),
            'recipient_phone' => $phone,
            'recipient_address' => mb_substr($address, 0, 250),
            'cod_amount' => (int) round($codAmount),
            'note' => mb_substr((string) ($custom['note'] ?? ($order->notes ?: 'Handle with care — Electronics')), 0, 200),
        ];

        $baseUrl = $this->getBaseUrl();

        try {
            $response = Http::timeout(20)
                ->withHeaders($this->headers())
                ->post("{$baseUrl}/create_order", $payload);

            $data = $response->json();
            $consignment = $data['consignment'] ?? null;

            if ($response->successful() && is_array($consignment) && ! empty($consignment['consignment_id'])) {
                return [
                    'success' => true,
                    'consignment_id' => (string) $consignment['consignment_id'],
                    'tracking_code' => (string) ($consignment['tracking_code'] ?? $consignment['consignment_id']),
                    'courier_status' => (string) ($consignment['status'] ?? 'in_review'),
                    'message' => (string) ($data['message'] ?? 'Order dispatched to Steadfast successfully.'),
                    'raw' => $data,
                ];
            }

            $errorMessage = (string) ($data['message'] ?? 'Failed to create Steadfast consignment.');
            if (! empty($data['errors']) && is_array($data['errors'])) {
                $errorMessage .= ' ('.json_encode($data['errors']).')';
            }

            Log::warning('Steadfast createOrder failed', ['order' => $order->order_number, 'response' => $data]);

            return [
                'success' => false,
                'message' => $errorMessage,
                'raw' => $data,
            ];
        } catch (\Throwable $e) {
            Log::error('Steadfast createOrder exception: '.$e->getMessage());

            return [
                'success' => false,
                'message' => 'Network error connecting to Steadfast API: '.$e->getMessage(),
            ];
        }
    }

    /**
     * Fetch live delivery status from Steadfast.
     *
     * @return array{success: bool, status?: string, message?: string, raw?: mixed}
     */
    public function trackOrder(?string $consignmentId = null, ?string $trackingCode = null): array
    {
        if (! $this->isConfigured()) {
            return [
                'success' => false,
                'message' => 'Steadfast API credentials are not configured.',
            ];
        }

        $baseUrl = $this->getBaseUrl();
        $endpoint = $consignmentId
            ? "{$baseUrl}/status_by_cid/".urlencode($consignmentId)
            : ($trackingCode ? "{$baseUrl}/status_by_trackingcode/".urlencode($trackingCode) : null);

        if (! $endpoint) {
            return [
                'success' => false,
                'message' => 'No consignment ID or tracking code available.',
            ];
        }

        try {
            $response = Http::timeout(12)
                ->withHeaders($this->headers())
                ->get($endpoint);

            $data = $response->json();

            if ($response->successful() && (int) ($data['status'] ?? 0) === 200) {
                return [
                    'success' => true,
                    'status' => (string) ($data['delivery_status'] ?? 'unknown'),
                    'raw' => $data,
                ];
            }

            return [
                'success' => false,
                'message' => (string) ($data['message'] ?? 'Could not fetch status from Steadfast.'),
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => 'Steadfast tracking error: '.$e->getMessage(),
            ];
        }
    }

    public function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';
        if (str_starts_with($digits, '880')) {
            $digits = substr($digits, 2);
        }

        return $digits;
    }

    public function trackingUrl(?string $trackingCode): ?string
    {
        return $trackingCode ? 'https://steadfast.com.bd/t/'.urlencode($trackingCode) : null;
    }
}
