<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SiteSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'group',
        'label',
        'type',
    ];

    /**
     * Default integration & storefront configuration keys.
     *
     * @return array<int, array{key: string, value: string, group: string, label: string, type: string}>
     */
    public static function defaultDefinitions(): array
    {
        return [
            // General & Branding
            ['key' => 'site_name', 'value' => 'NDK Fashion', 'group' => 'general', 'label' => 'Store Name', 'type' => 'text'],
            ['key' => 'site_tagline', 'value' => 'Spark Your Imagination', 'group' => 'general', 'label' => 'Store Tagline', 'type' => 'text'],
            ['key' => 'logo_url', 'value' => 'uploads/branding/ndk-fashion-logo.png', 'group' => 'general', 'label' => 'Logo URL', 'type' => 'image'],
            ['key' => 'primary_color', 'value' => '#00b0b5', 'group' => 'general', 'label' => 'Brand Primary Color', 'type' => 'color'],
            ['key' => 'accent_color', 'value' => '#f9c922', 'group' => 'general', 'label' => 'Brand Accent Yellow', 'type' => 'color'],
            ['key' => 'currency_symbol', 'value' => '₹', 'group' => 'general', 'label' => 'Currency Symbol', 'type' => 'text'],
            ['key' => 'free_shipping_threshold', 'value' => '1000', 'group' => 'shipping', 'label' => 'Free Shipping Above (₹)', 'type' => 'text'],

            // Contact & WhatsApp
            ['key' => 'whatsapp_enabled', 'value' => '1', 'group' => 'contact', 'label' => 'Enable WhatsApp Support Button', 'type' => 'boolean'],
            ['key' => 'whatsapp_number', 'value' => '919830123456', 'group' => 'contact', 'label' => 'WhatsApp Number (with country code)', 'type' => 'text'],
            ['key' => 'whatsapp_message', 'value' => 'Hi! I would like to know more about products on your store.', 'group' => 'contact', 'label' => 'Default WhatsApp Greeting', 'type' => 'text'],
            ['key' => 'support_phone', 'value' => '1800-103-7527', 'group' => 'footer', 'label' => 'Toll-Free Support Phone', 'type' => 'text'],
            ['key' => 'support_hours', 'value' => '10am to 10pm', 'group' => 'footer', 'label' => 'Support Timings', 'type' => 'text'],
            ['key' => 'support_email', 'value' => 'customercare@abfrl.adityabirla.com', 'group' => 'footer', 'label' => 'Support Email', 'type' => 'text'],
            ['key' => 'instagram_handle', 'value' => '@PantaloonsFashion', 'group' => 'footer', 'label' => 'Instagram Handle', 'type' => 'text'],
            ['key' => 'copyright_text', 'value' => 'Copyright Aditya Birla Fashion & Retail Limited. All Rights Reserved.', 'group' => 'footer', 'label' => 'Copyright Footer Text', 'type' => 'text'],

            // Payment Gateways (Razorpay, PhonePe / UPI, COD)
            ['key' => 'razorpay_enabled', 'value' => '0', 'group' => 'payment', 'label' => 'Enable Razorpay Gateway', 'type' => 'boolean'],
            ['key' => 'razorpay_mode', 'value' => 'test', 'group' => 'payment', 'label' => 'Razorpay Mode (test / live)', 'type' => 'text'],
            ['key' => 'razorpay_key_id', 'value' => '', 'group' => 'payment', 'label' => 'Razorpay API Key ID', 'type' => 'text'],
            ['key' => 'razorpay_key_secret', 'value' => '', 'group' => 'payment', 'label' => 'Razorpay Key Secret', 'type' => 'password'],
            ['key' => 'razorpay_webhook_secret', 'value' => '', 'group' => 'payment', 'label' => 'Razorpay Webhook Secret', 'type' => 'password'],
            ['key' => 'phonepe_enabled', 'value' => '1', 'group' => 'payment', 'label' => 'Enable PhonePe / UPI Payment', 'type' => 'boolean'],
            ['key' => 'phonepe_number', 'value' => '9830123456', 'group' => 'payment', 'label' => 'PhonePe Number', 'type' => 'text'],
            ['key' => 'upi_id', 'value' => 'ndkfashion@ybl', 'group' => 'payment', 'label' => 'Merchant UPI ID', 'type' => 'text'],
            ['key' => 'upi_merchant_name', 'value' => 'NDK Fashion', 'group' => 'payment', 'label' => 'Merchant Display Name', 'type' => 'text'],
            ['key' => 'cod_enabled', 'value' => '1', 'group' => 'payment', 'label' => 'Enable Cash on Delivery (COD)', 'type' => 'boolean'],
            ['key' => 'cod_extra_fee', 'value' => '0', 'group' => 'payment', 'label' => 'COD Handling Fee (₹)', 'type' => 'text'],
            ['key' => 'card_netbanking_enabled', 'value' => '1', 'group' => 'payment', 'label' => 'Enable Card & NetBanking Option', 'type' => 'boolean'],

            // Shipping, Shiprocket & Delivery Partners
            ['key' => 'shiprocket_enabled', 'value' => '0', 'group' => 'shipping', 'label' => 'Enable Shiprocket Integration', 'type' => 'boolean'],
            ['key' => 'shiprocket_email', 'value' => '', 'group' => 'shipping', 'label' => 'Shiprocket API Email', 'type' => 'text'],
            ['key' => 'shiprocket_password', 'value' => '', 'group' => 'shipping', 'label' => 'Shiprocket API Password', 'type' => 'password'],
            ['key' => 'shiprocket_pickup_location', 'value' => 'Primary', 'group' => 'shipping', 'label' => 'Shiprocket Pickup Location', 'type' => 'text'],
            ['key' => 'shiprocket_channel_id', 'value' => '', 'group' => 'shipping', 'label' => 'Shiprocket Channel ID', 'type' => 'text'],
            ['key' => 'standard_shipping_fee', 'value' => '99', 'group' => 'shipping', 'label' => 'Standard Delivery Fee (₹)', 'type' => 'text'],
            ['key' => 'express_shipping_enabled', 'value' => '1', 'group' => 'shipping', 'label' => 'Enable Express Delivery', 'type' => 'boolean'],
            ['key' => 'express_shipping_fee', 'value' => '149', 'group' => 'shipping', 'label' => 'Express Delivery Fee (₹)', 'type' => 'text'],
            ['key' => 'store_pickup_enabled', 'value' => '1', 'group' => 'shipping', 'label' => 'Enable Store Pickup', 'type' => 'boolean'],
            ['key' => 'estimated_delivery_days', 'value' => '3-5 Business Days', 'group' => 'shipping', 'label' => 'Estimated Delivery Timeline', 'type' => 'text'],
            ['key' => 'delhivery_enabled', 'value' => '0', 'group' => 'shipping', 'label' => 'Enable Delhivery Courier', 'type' => 'boolean'],
            ['key' => 'delhivery_api_token', 'value' => '', 'group' => 'shipping', 'label' => 'Delhivery API Token', 'type' => 'password'],
            ['key' => 'bluedart_enabled', 'value' => '0', 'group' => 'shipping', 'label' => 'Enable BlueDart Courier', 'type' => 'boolean'],
            ['key' => 'bluedart_license_key', 'value' => '', 'group' => 'shipping', 'label' => 'BlueDart License Key', 'type' => 'password'],
            ['key' => 'dtdc_enabled', 'value' => '0', 'group' => 'shipping', 'label' => 'Enable DTDC Courier', 'type' => 'boolean'],
            ['key' => 'xpressbees_enabled', 'value' => '0', 'group' => 'shipping', 'label' => 'Enable Xpressbees Courier', 'type' => 'boolean'],
        ];
    }

    public static function ensureDefaults(): void
    {
        if (! Schema::hasTable('site_settings')) {
            return;
        }

        $existing = static::query()->pluck('key')->flip();
        $inserted = false;

        foreach (static::defaultDefinitions() as $def) {
            if (! $existing->has($def['key'])) {
                static::query()->create($def);
                $inserted = true;
            }
        }

        if ($inserted) {
            static::clearCache();
        }
    }

    /**
     * @return array<string, string|null>
     */
    public static function allKeyed(): array
    {
        return Cache::remember('pantaloons_site_settings', 300, function (): array {
            return static::query()->pluck('value', 'key')->all();
        });
    }

    public static function getValue(string $key, ?string $default = null): ?string
    {
        $all = static::allKeyed();

        return $all[$key] ?? $default;
    }

    public static function setValue(string $key, ?string $value, string $group = 'general', ?string $label = null, string $type = 'text'): void
    {
        $record = static::query()->where('key', $key)->first();
        if ($record) {
            $record->update(['value' => $value]);
        } else {
            static::query()->create([
                'key' => $key,
                'value' => $value,
                'group' => $group,
                'label' => $label ?? ucwords(str_replace('_', ' ', $key)),
                'type' => $type,
            ]);
        }
        Cache::forget('pantaloons_site_settings');
    }

    public static function clearCache(): void
    {
        Cache::forget('pantaloons_site_settings');
    }
}
