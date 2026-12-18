<?php

namespace App\Services;

use App\Models\Order;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Http;
use Throwable;

class RazorpayService
{
    public function isActive(): bool
    {
        return SiteSetting::getValue('razorpay_enabled', '0') === '1'
            && trim((string) SiteSetting::getValue('razorpay_key_id', '')) !== '';
    }

    public function keyId(): string
    {
        return trim((string) SiteSetting::getValue('razorpay_key_id', ''));
    }

    public function keySecret(): string
    {
        return trim((string) SiteSetting::getValue('razorpay_key_secret', ''));
    }

    /**
     * Create a Razorpay Order when Key Secret is configured.
     * Falls back gracefully to client-side standard checkout when only Key ID is entered.
     *
     * @return array{ok: bool, razorpay_order_id?: string, error?: string}
     */
    public function createOrder(Order $order): array
    {
        $keyId = $this->keyId();
        $keySecret = $this->keySecret();

        if ($keyId === '') {
            return ['ok' => false, 'error' => 'Razorpay API Key ID is not configured.'];
        }

        if ($keySecret === '') {
            return ['ok' => true];
        }

        try {
            $response = Http::withBasicAuth($keyId, $keySecret)
                ->timeout(12)
                ->post('https://api.razorpay.com/v1/orders', [
                    'amount' => (int) round(((float) $order->total_amount) * 100),
                    'currency' => 'INR',
                    'receipt' => $order->order_number,
                    'notes' => [
                        'order_number' => $order->order_number,
                        'customer_name' => $order->customer_name,
                    ],
                ]);

            if ($response->successful() && $response->json('id')) {
                return [
                    'ok' => true,
                    'razorpay_order_id' => (string) $response->json('id'),
                ];
            }

            $errMsg = $response->json('error.description') ?? 'Unable to initialize Razorpay order.';

            return ['ok' => false, 'error' => $errMsg];
        } catch (Throwable $e) {
            return ['ok' => false, 'error' => 'Razorpay API connection error: '.$e->getMessage()];
        }
    }

    public function verifySignature(?string $razorpayOrderId, string $razorpayPaymentId, ?string $signature): bool
    {
        $secret = $this->keySecret();
        if ($secret === '' || ! $razorpayOrderId || ! $signature) {
            return $razorpayPaymentId !== '';
        }

        $expected = hash_hmac('sha256', $razorpayOrderId.'|'.$razorpayPaymentId, $secret);

        return hash_equals($expected, $signature);
    }
}
