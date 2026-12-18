<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentSettingController extends Controller
{
    public function index(): View
    {
        SiteSetting::ensureDefaults();

        return view('admin.payments.index', [
            'settings' => SiteSetting::allKeyed(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        SiteSetting::ensureDefaults();

        $validated = $request->validate([
            'razorpay_mode' => ['nullable', 'in:test,live'],
            'razorpay_key_id' => ['nullable', 'string', 'max:200'],
            'razorpay_key_secret' => ['nullable', 'string', 'max:200'],
            'razorpay_webhook_secret' => ['nullable', 'string', 'max:200'],
            'phonepe_number' => ['nullable', 'string', 'max:30'],
            'upi_id' => ['nullable', 'string', 'max:120'],
            'upi_merchant_name' => ['nullable', 'string', 'max:120'],
            'cod_extra_fee' => ['nullable', 'numeric', 'min:0'],
        ]);

        $razorpayKeyId = trim((string) ($validated['razorpay_key_id'] ?? ''));
        $razorpayEnabled = $request->has('razorpay_enabled')
            ? ($request->boolean('razorpay_enabled') ? '1' : '0')
            : ($razorpayKeyId !== '' ? '1' : '0');

        // Auto-enable Razorpay when user saves a Razorpay API Key ID unless explicitly turned off via toggle hidden input
        if ($razorpayKeyId !== '' && $request->boolean('auto_enable_razorpay', true) && $request->input('razorpay_enabled_submitted') !== '1') {
            $razorpayEnabled = '1';
        }

        SiteSetting::setValue('razorpay_enabled', $razorpayEnabled, 'payment', 'Enable Razorpay Gateway', 'boolean');
        SiteSetting::setValue('razorpay_mode', $validated['razorpay_mode'] ?? 'test', 'payment', 'Razorpay Mode', 'text');
        SiteSetting::setValue('razorpay_key_id', $razorpayKeyId, 'payment', 'Razorpay API Key ID', 'text');

        if ($request->filled('razorpay_key_secret')) {
            SiteSetting::setValue('razorpay_key_secret', trim((string) $validated['razorpay_key_secret']), 'payment', 'Razorpay Key Secret', 'password');
        }
        if ($request->filled('razorpay_webhook_secret')) {
            SiteSetting::setValue('razorpay_webhook_secret', trim((string) $validated['razorpay_webhook_secret']), 'payment', 'Razorpay Webhook Secret', 'password');
        }

        SiteSetting::setValue('phonepe_enabled', $request->boolean('phonepe_enabled') ? '1' : '0', 'payment', 'Enable PhonePe / UPI Payment', 'boolean');
        SiteSetting::setValue('phonepe_number', trim((string) ($validated['phonepe_number'] ?? '')), 'payment', 'PhonePe Number', 'text');
        SiteSetting::setValue('upi_id', trim((string) ($validated['upi_id'] ?? '')), 'payment', 'Merchant UPI ID', 'text');
        SiteSetting::setValue('upi_merchant_name', trim((string) ($validated['upi_merchant_name'] ?? 'NDK Fashion')), 'payment', 'Merchant Display Name', 'text');

        SiteSetting::setValue('cod_enabled', $request->boolean('cod_enabled') ? '1' : '0', 'payment', 'Enable Cash on Delivery (COD)', 'boolean');
        SiteSetting::setValue('cod_extra_fee', (string) ($validated['cod_extra_fee'] ?? '0'), 'payment', 'COD Handling Fee (₹)', 'text');
        SiteSetting::setValue('card_netbanking_enabled', $request->boolean('card_netbanking_enabled') ? '1' : '0', 'payment', 'Enable Card & NetBanking Option', 'boolean');

        SiteSetting::clearCache();

        $msg = 'Payment methods & gateway settings saved!';
        if ($razorpayEnabled === '1' && $razorpayKeyId !== '') {
            $msg = 'Razorpay is now ACTIVE and all payment methods are live on Checkout!';
        }

        return back()->with('success', $msg);
    }
}
