<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Services\ShiprocketService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShippingSettingController extends Controller
{
    public function index(): View
    {
        SiteSetting::ensureDefaults();

        return view('admin.shipping.index', [
            'settings' => SiteSetting::allKeyed(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        SiteSetting::ensureDefaults();

        $validated = $request->validate([
            'shiprocket_email' => ['nullable', 'string', 'max:150'],
            'shiprocket_password' => ['nullable', 'string', 'max:150'],
            'shiprocket_pickup_location' => ['nullable', 'string', 'max:120'],
            'shiprocket_channel_id' => ['nullable', 'string', 'max:80'],
            'free_shipping_threshold' => ['required', 'numeric', 'min:0'],
            'standard_shipping_fee' => ['required', 'numeric', 'min:0'],
            'express_shipping_fee' => ['nullable', 'numeric', 'min:0'],
            'estimated_delivery_days' => ['nullable', 'string', 'max:80'],
            'delhivery_api_token' => ['nullable', 'string', 'max:250'],
            'bluedart_license_key' => ['nullable', 'string', 'max:250'],
        ]);

        SiteSetting::setValue('shiprocket_enabled', $request->boolean('shiprocket_enabled') ? '1' : '0', 'shipping', 'Enable Shiprocket Integration', 'boolean');
        SiteSetting::setValue('shiprocket_email', trim((string) ($validated['shiprocket_email'] ?? '')), 'shipping', 'Shiprocket API Email', 'text');
        if ($request->filled('shiprocket_password')) {
            SiteSetting::setValue('shiprocket_password', trim((string) $validated['shiprocket_password']), 'shipping', 'Shiprocket API Password', 'password');
        }
        SiteSetting::setValue('shiprocket_pickup_location', trim((string) ($validated['shiprocket_pickup_location'] ?? 'Primary')), 'shipping', 'Shiprocket Pickup Location', 'text');
        SiteSetting::setValue('shiprocket_channel_id', trim((string) ($validated['shiprocket_channel_id'] ?? '')), 'shipping', 'Shiprocket Channel ID', 'text');

        SiteSetting::setValue('free_shipping_threshold', (string) $validated['free_shipping_threshold'], 'shipping', 'Free Shipping Above (₹)', 'text');
        SiteSetting::setValue('standard_shipping_fee', (string) $validated['standard_shipping_fee'], 'shipping', 'Standard Delivery Fee (₹)', 'text');
        SiteSetting::setValue('express_shipping_enabled', $request->boolean('express_shipping_enabled') ? '1' : '0', 'shipping', 'Enable Express Delivery', 'boolean');
        SiteSetting::setValue('express_shipping_fee', (string) ($validated['express_shipping_fee'] ?? '149'), 'shipping', 'Express Delivery Fee (₹)', 'text');
        SiteSetting::setValue('store_pickup_enabled', $request->boolean('store_pickup_enabled') ? '1' : '0', 'shipping', 'Enable Store Pickup', 'boolean');
        SiteSetting::setValue('estimated_delivery_days', trim((string) ($validated['estimated_delivery_days'] ?? '3-5 Business Days')), 'shipping', 'Estimated Delivery Timeline', 'text');

        SiteSetting::setValue('delhivery_enabled', $request->boolean('delhivery_enabled') ? '1' : '0', 'shipping', 'Enable Delhivery Courier', 'boolean');
        if ($request->filled('delhivery_api_token')) {
            SiteSetting::setValue('delhivery_api_token', trim((string) $validated['delhivery_api_token']), 'shipping', 'Delhivery API Token', 'password');
        }
        SiteSetting::setValue('bluedart_enabled', $request->boolean('bluedart_enabled') ? '1' : '0', 'shipping', 'Enable BlueDart Courier', 'boolean');
        if ($request->filled('bluedart_license_key')) {
            SiteSetting::setValue('bluedart_license_key', trim((string) $validated['bluedart_license_key']), 'shipping', 'BlueDart License Key', 'password');
        }
        SiteSetting::setValue('dtdc_enabled', $request->boolean('dtdc_enabled') ? '1' : '0', 'shipping', 'Enable DTDC Courier', 'boolean');
        SiteSetting::setValue('xpressbees_enabled', $request->boolean('xpressbees_enabled') ? '1' : '0', 'shipping', 'Enable Xpressbees Courier', 'boolean');

        SiteSetting::clearCache();

        return back()->with('success', 'Shiprocket & Delivery Partner settings saved!');
    }

    public function testShiprocket(ShiprocketService $shiprocket): RedirectResponse
    {
        $result = $shiprocket->testConnection();

        return back()->with($result['ok'] ? 'success' : 'error', $result['message']);
    }
}
