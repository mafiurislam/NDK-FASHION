<?php

namespace App\Services;

use App\Models\Order;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class ShiprocketService
{
    private const BASE_URL = 'https://apiv2.shiprocket.in/v1/external';

    public function isConfigured(): bool
    {
        return SiteSetting::getValue('shiprocket_enabled', '0') === '1'
            && trim((string) SiteSetting::getValue('shiprocket_email', '')) !== ''
            && trim((string) SiteSetting::getValue('shiprocket_password', '')) !== '';
    }

    /**
     * @return array{ok: bool, token?: string, message?: string}
     */
    public function authenticate(bool $fresh = false): array
    {
        if ($fresh) {
            Cache::forget('shiprocket_api_token');
        }

        $cached = Cache::get('shiprocket_api_token');
        if (is_string($cached) && $cached !== '') {
            return ['ok' => true, 'token' => $cached];
        }

        $email = trim((string) SiteSetting::getValue('shiprocket_email', ''));
        $password = trim((string) SiteSetting::getValue('shiprocket_password', ''));

        if ($email === '' || $password === '') {
            return ['ok' => false, 'message' => 'Shiprocket API email & password are required.'];
        }

        try {
            $response = Http::timeout(12)->post(self::BASE_URL.'/auth/login', [
                'email' => $email,
                'password' => $password,
            ]);

            if ($response->successful() && $response->json('token')) {
                $token = (string) $response->json('token');
                Cache::put('shiprocket_api_token', $token, now()->addDays(9));

                return ['ok' => true, 'token' => $token];
            }

            return [
                'ok' => false,
                'message' => (string) ($response->json('message') ?? 'Shiprocket authentication failed.'),
            ];
        } catch (Throwable $e) {
            return ['ok' => false, 'message' => 'Shiprocket connection failed: '.$e->getMessage()];
        }
    }

    /**
     * @return array{ok: bool, message: string}
     */
    public function testConnection(): array
    {
        $auth = $this->authenticate(true);
        if (! $auth['ok']) {
            return ['ok' => false, 'message' => $auth['message'] ?? 'Connection failed'];
        }

        return ['ok' => true, 'message' => 'Shiprocket API connected & authenticated successfully!'];
    }

    /**
     * @return array{ok: bool, message: string}
     */
    public function pushOrder(Order $order): array
    {
        if (! $this->isConfigured()) {
            return ['ok' => false, 'message' => 'Enable Shiprocket and save API credentials in Delivery & Shiprocket settings first.'];
        }

        $auth = $this->authenticate();
        if (! $auth['ok']) {
            return ['ok' => false, 'message' => $auth['message'] ?? 'Shiprocket authentication failed.'];
        }

        $order->loadMissing('items');
        $nameParts = explode(' ', trim($order->customer_name), 2);
        $firstName = $nameParts[0] ?: 'Customer';
        $lastName = $nameParts[1] ?? '.';

        $itemsPayload = $order->items->map(fn ($item): array => [
            'name' => $item->product_name,
            'sku' => 'SKU-'.$item->id.'-'.($item->size ?: 'M'),
            'units' => (int) $item->quantity,
            'selling_price' => (float) $item->unit_price,
            'discount' => 0,
            'tax' => 0,
            'hsn' => 6204,
        ])->values()->all();

        $payload = [
            'order_id' => $order->order_number,
            'order_date' => $order->created_at->format('Y-m-d H:i'),
            'pickup_location' => SiteSetting::getValue('shiprocket_pickup_location', 'Primary') ?: 'Primary',
            'billing_customer_name' => $firstName,
            'billing_last_name' => $lastName,
            'billing_address' => $order->shipping_address,
            'billing_city' => $order->city,
            'billing_pincode' => $order->pincode,
            'billing_state' => $order->state,
            'billing_country' => 'India',
            'billing_email' => $order->customer_email,
            'billing_phone' => preg_replace('/[^0-9]/', '', $order->customer_phone),
            'shipping_is_billing' => true,
            'order_items' => $itemsPayload,
            'payment_method' => $order->payment_method === 'cod' ? 'COD' : 'Prepaid',
            'sub_total' => (float) $order->total_amount,
            'length' => 28,
            'breadth' => 22,
            'height' => 6,
            'weight' => 0.5,
        ];

        $channelId = trim((string) SiteSetting::getValue('shiprocket_channel_id', ''));
        if ($channelId !== '') {
            $payload['channel_id'] = $channelId;
        }

        try {
            $response = Http::withToken($auth['token'])
                ->timeout(15)
                ->post(self::BASE_URL.'/orders/create/adhoc', $payload);

            if ($response->successful() && $response->json('order_id')) {
                $srOrderId = (string) $response->json('order_id');
                $srShipmentId = (string) ($response->json('shipment_id') ?? '');
                $awb = (string) ($response->json('awb_code') ?? '');

                $order->update([
                    'courier_provider' => 'Shiprocket',
                    'shiprocket_order_id' => $srOrderId,
                    'shiprocket_shipment_id' => $srShipmentId ?: null,
                    'awb_code' => $awb ?: $order->awb_code,
                    'tracking_url' => $awb ? "https://shiprocket.co/tracking/{$awb}" : $order->tracking_url,
                ]);

                return [
                    'ok' => true,
                    'message' => "Order pushed to Shiprocket (#{$srOrderId}) successfully!",
                ];
            }

            return [
                'ok' => false,
                'message' => (string) ($response->json('message') ?? 'Shiprocket rejected the order payload.'),
            ];
        } catch (Throwable $e) {
            return ['ok' => false, 'message' => 'Shiprocket API request failed: '.$e->getMessage()];
        }
    }
}
