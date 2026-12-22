<?php

namespace App\Services;

use App\Models\Order;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PathaoService
{
    public function getBaseUrl(?string $env = null): string
    {
        $environment = $env ?: (string) SiteSetting::getValue('pathao_environment', 'sandbox');

        return $environment === 'production'
            ? 'https://api-hermes.pathao.com'
            : 'https://courier-api-sandbox.pathao.com';
    }

    public function isConfigured(): bool
    {
        return trim((string) SiteSetting::getValue('pathao_client_id', '')) !== ''
            && trim((string) SiteSetting::getValue('pathao_client_secret', '')) !== ''
            && trim((string) SiteSetting::getValue('pathao_client_email', '')) !== ''
            && trim((string) SiteSetting::getValue('pathao_client_password', '')) !== '';
    }

    public function isEnabled(): bool
    {
        return $this->isConfigured() && SiteSetting::bool('pathao_enabled', true);
    }

    /**
     * @param  array<string, mixed>|null  $overrideCredentials
     */
    public function issueToken(bool $forceRefresh = false, ?array $overrideCredentials = null): ?string
    {
        $clientId = trim((string) ($overrideCredentials['client_id'] ?? SiteSetting::getValue('pathao_client_id', '')));
        $clientSecret = trim((string) ($overrideCredentials['client_secret'] ?? SiteSetting::getValue('pathao_client_secret', '')));
        $username = trim((string) ($overrideCredentials['email'] ?? SiteSetting::getValue('pathao_client_email', '')));
        $password = (string) ($overrideCredentials['password'] ?? SiteSetting::getValue('pathao_client_password', ''));
        $env = (string) ($overrideCredentials['environment'] ?? SiteSetting::getValue('pathao_environment', 'sandbox'));

        if ($clientId === '' || $clientSecret === '' || $username === '' || $password === '') {
            return null;
        }

        $cacheKey = 'pathao_token_'.md5($clientId.$username.$env);

        if (! $forceRefresh && ! $overrideCredentials && Cache::has($cacheKey)) {
            return (string) Cache::get($cacheKey);
        }

        $baseUrl = $this->getBaseUrl($env);

        try {
            $response = Http::timeout(15)
                ->acceptJson()
                ->asJson()
                ->post("{$baseUrl}/aladdin/api/v1/issue-token", [
                    'client_id' => $clientId,
                    'client_secret' => $clientSecret,
                    'username' => $username,
                    'password' => $password,
                    'grant_type' => 'password',
                ]);

            if ($response->successful()) {
                $data = $response->json();
                $token = $data['access_token'] ?? null;
                $expiresIn = (int) ($data['expires_in'] ?? 3600);

                if ($token) {
                    Cache::put($cacheKey, $token, max(60, $expiresIn - 300));

                    return (string) $token;
                }
            }

            Log::error('Pathao issue-token failed: '.$response->body());

            return null;
        } catch (\Throwable $e) {
            Log::error('Pathao issue-token exception: '.$e->getMessage());

            return null;
        }
    }

    /**
     * @param  array<string, mixed>|null  $credentials
     * @return array{success: bool, message: string, stores: array<int, array<string, mixed>>}
     */
    public function testConnection(?array $credentials = null): array
    {
        $token = $this->issueToken(forceRefresh: true, overrideCredentials: $credentials);

        if (! $token) {
            return [
                'success' => false,
                'message' => 'Failed to authenticate with Pathao. Please verify Client ID, Client Secret, Email, and Password.',
                'stores' => [],
            ];
        }

        $env = (string) ($credentials['environment'] ?? SiteSetting::getValue('pathao_environment', 'sandbox'));
        $stores = $this->getStores($token, $env);

        return [
            'success' => true,
            'message' => 'Pathao connected successfully! Found '.count($stores).' store(s).',
            'stores' => $stores,
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getStores(?string $token = null, ?string $env = null): array
    {
        $token = $token ?: $this->issueToken();
        if (! $token) {
            return [];
        }

        $baseUrl = $this->getBaseUrl($env);

        try {
            $response = Http::timeout(10)
                ->withToken($token)
                ->acceptJson()
                ->get("{$baseUrl}/aladdin/api/v1/stores");

            if ($response->successful()) {
                $data = $response->json();

                return $data['data']['data'] ?? $data['data'] ?? [];
            }
        } catch (\Throwable $e) {
            Log::error('Pathao getStores exception: '.$e->getMessage());
        }

        return [];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getCities(?string $token = null): array
    {
        $token = $token ?: $this->issueToken();
        if (! $token) {
            return [];
        }

        return Cache::remember('pathao_cities_list', 86400, function () use ($token): array {
            try {
                $baseUrl = $this->getBaseUrl();
                $response = Http::timeout(10)
                    ->withToken($token)
                    ->acceptJson()
                    ->get("{$baseUrl}/aladdin/api/v1/countries/1/city-list");

                if ($response->successful()) {
                    return $response->json()['data']['data'] ?? [];
                }
            } catch (\Throwable $e) {
                Log::error('Pathao getCities exception: '.$e->getMessage());
            }

            return [];
        });
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getZones(int $cityId, ?string $token = null): array
    {
        $token = $token ?: $this->issueToken();
        if (! $token || ! $cityId) {
            return [];
        }

        return Cache::remember("pathao_zones_city_{$cityId}", 86400, function () use ($token, $cityId): array {
            try {
                $baseUrl = $this->getBaseUrl();
                $response = Http::timeout(10)
                    ->withToken($token)
                    ->acceptJson()
                    ->get("{$baseUrl}/aladdin/api/v1/cities/{$cityId}/zone-list");

                if ($response->successful()) {
                    return $response->json()['data']['data'] ?? [];
                }
            } catch (\Throwable $e) {
                Log::error('Pathao getZones exception: '.$e->getMessage());
            }

            return [];
        });
    }

    /**
     * @param  array<string, mixed>  $custom
     * @return array{success: bool, consignment_id?: string, tracking_code?: string, courier_status?: string, message: string, raw?: mixed}
     */
    public function createOrder(Order $order, array $custom = []): array
    {
        if (! $this->isConfigured()) {
            return [
                'success' => false,
                'message' => 'Pathao API credentials are not configured in Courier Settings.',
            ];
        }

        $token = $this->issueToken();
        if (! $token) {
            return [
                'success' => false,
                'message' => 'Unable to authenticate with Pathao API. Please verify your credentials.',
            ];
        }

        $storeId = $custom['store_id'] ?? SiteSetting::getValue('pathao_store_id');
        if (empty($storeId)) {
            $stores = $this->getStores($token);
            $storeId = $stores[0]['store_id'] ?? null;
        }

        if (empty($storeId)) {
            return [
                'success' => false,
                'message' => 'No Pathao Store ID found. Please set a Store ID in Courier Settings.',
            ];
        }

        $phone = preg_replace('/\D+/', '', (string) ($custom['recipient_phone'] ?? $order->customer_phone)) ?? '';
        if (str_starts_with($phone, '880')) {
            $phone = substr($phone, 2);
        }

        $order->loadMissing('items');
        $itemDescription = $custom['item_description'] ?? null;
        if (! $itemDescription) {
            $itemsSummary = $order->items->pluck('product_name')->take(2)->implode(', ');
            $itemDescription = 'Zagotechbd: '.($itemsSummary ?: 'Tech Product');
        }

        $cityId = (int) ($custom['recipient_city'] ?? SiteSetting::getValue('pathao_default_city_id', 1));
        $zoneId = (int) ($custom['recipient_zone'] ?? SiteSetting::getValue('pathao_default_zone_id', 1));

        $amountToCollect = isset($custom['amount_to_collect'])
            ? (float) $custom['amount_to_collect']
            : ($order->payment_status?->value === 'paid' ? 0.0 : (float) $order->total);

        $address = trim((string) ($custom['recipient_address'] ?? $order->shipping_address));
        if ($order->city && ! str_contains(strtolower($address), strtolower($order->city))) {
            $address .= ', '.$order->city;
        }

        $payload = [
            'store_id' => (int) $storeId,
            'merchant_order_id' => $order->order_number,
            'recipient_name' => (string) ($custom['recipient_name'] ?? $order->customer_name),
            'recipient_phone' => $phone,
            'recipient_address' => mb_substr($address, 0, 220),
            'recipient_city' => max(1, $cityId),
            'recipient_zone' => max(1, $zoneId),
            'delivery_type' => (int) ($custom['delivery_type'] ?? 48),
            'item_type' => (int) ($custom['item_type'] ?? 2),
            'special_instruction' => mb_substr((string) ($custom['special_instruction'] ?? ($order->notes ?: 'Handle with care')), 0, 200),
            'item_quantity' => (int) ($custom['item_quantity'] ?? max(1, (int) $order->items->sum('quantity'))),
            'item_weight' => max(0.5, (float) ($custom['item_weight'] ?? 0.5)),
            'amount_to_collect' => (int) round($amountToCollect),
            'item_description' => mb_substr((string) $itemDescription, 0, 200),
        ];

        if (! empty($custom['recipient_area'])) {
            $payload['recipient_area'] = (int) $custom['recipient_area'];
        }

        $baseUrl = $this->getBaseUrl();

        try {
            $response = Http::timeout(20)
                ->withToken($token)
                ->acceptJson()
                ->asJson()
                ->post("{$baseUrl}/aladdin/api/v1/orders", $payload);

            $data = $response->json();

            if ($response->successful() && ! empty($data['data']['consignment_id'])) {
                $orderData = $data['data'];

                return [
                    'success' => true,
                    'consignment_id' => (string) $orderData['consignment_id'],
                    'tracking_code' => (string) $orderData['consignment_id'],
                    'courier_status' => (string) ($orderData['order_status'] ?? 'Pending'),
                    'message' => (string) ($data['message'] ?? 'Order dispatched to Pathao successfully.'),
                    'raw' => $data,
                ];
            }

            $errorMessage = (string) ($data['message'] ?? 'Failed to create order on Pathao.');
            if (! empty($data['errors'])) {
                $errorMessage .= ' ('.(is_array($data['errors']) ? json_encode($data['errors']) : (string) $data['errors']).')';
            }

            Log::warning('Pathao createOrder failed', ['order' => $order->order_number, 'response' => $data]);

            return [
                'success' => false,
                'message' => $errorMessage,
                'raw' => $data,
            ];
        } catch (\Throwable $e) {
            Log::error('Pathao createOrder exception: '.$e->getMessage());

            return [
                'success' => false,
                'message' => 'Network error connecting to Pathao API: '.$e->getMessage(),
            ];
        }
    }

    /**
     * @return array{success: bool, status?: string, message?: string, raw?: mixed}
     */
    public function trackOrder(string $consignmentId): array
    {
        $token = $this->issueToken();
        if (! $token) {
            return [
                'success' => false,
                'message' => 'Authentication failed with Pathao.',
            ];
        }

        $baseUrl = $this->getBaseUrl();

        try {
            $response = Http::timeout(10)
                ->withToken($token)
                ->acceptJson()
                ->get("{$baseUrl}/aladdin/api/v1/orders/{$consignmentId}/info");

            if ($response->successful()) {
                $data = $response->json();

                return [
                    'success' => true,
                    'status' => (string) ($data['data']['order_status'] ?? 'Unknown'),
                    'raw' => $data,
                ];
            }

            return [
                'success' => false,
                'message' => 'Could not fetch status from Pathao: '.$response->body(),
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => 'Pathao tracking error: '.$e->getMessage(),
            ];
        }
    }

    public function trackingUrl(?string $consignmentId): ?string
    {
        return $consignmentId ? 'https://merchant.pathao.com/tracking?consignment_id='.urlencode($consignmentId) : null;
    }
}
