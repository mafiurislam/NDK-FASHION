@extends('layouts.admin')

@section('title', 'Delivery & Shiprocket')
@section('page_title', 'Delivery Methods & Shiprocket Integration')

@section('content')
@php
    $srActive = ($settings['shiprocket_enabled'] ?? '0') === '1' && !empty($settings['shiprocket_email']);
@endphp

<form action="{{ route('admin.shipping.update') }}" method="POST">
    @csrf

    {{-- Shiprocket API Card --}}
    <div class="adm-card">
        <div class="adm-card-head" style="background:linear-gradient(90deg, rgba(59,130,246,0.08), rgba(6,182,212,0.08));">
            <div style="display:flex;align-items:center;gap:12px;">
                <span class="adm-tile-icon grad-blue" style="width:40px;height:40px;font-size:18px;">🚀</span>
                <div>
                    <h2 class="adm-card-title">Shiprocket Logistics API</h2>
                    <div style="font-size:12px;color:#64748b;">Connect Shiprocket to push confirmed orders &amp; generate AWB tracking directly from Order Details.</div>
                </div>
            </div>
            <div style="display:flex;align-items:center;gap:8px;">
                <span class="adm-badge {{ $srActive ? 'badge-green' : 'badge-amber' }}">{{ $srActive ? 'Connected' : 'Setup Needed' }}</span>
                <button type="submit" form="testShiprocketForm" class="adm-btn adm-btn-light adm-btn-sm">Test Connection</button>
            </div>
        </div>
        <div class="adm-card-body">
            <div style="margin-bottom:16px;">
                <label class="adm-switch">
                    <input type="checkbox" name="shiprocket_enabled" value="1" @checked(($settings['shiprocket_enabled'] ?? '0') === '1')>
                    <span>Enable Shiprocket Order Dispatch Integration</span>
                </label>
            </div>
            <div class="adm-form-grid">
                <div class="adm-field">
                    <label>Shiprocket API User Email</label>
                    <input type="email" name="shiprocket_email" value="{{ old('shiprocket_email', $settings['shiprocket_email'] ?? '') }}" placeholder="api-user@yourcompany.com" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Shiprocket API Password {{ !empty($settings['shiprocket_password']) ? '(Saved — leave blank to keep)' : '' }}</label>
                    <input type="password" name="shiprocket_password" value="" placeholder="{{ !empty($settings['shiprocket_password']) ? '••••••••••••' : 'Enter Shiprocket API Password' }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Warehouse Pickup Location Name (from Shiprocket Panel)</label>
                    <input type="text" name="shiprocket_pickup_location" value="{{ old('shiprocket_pickup_location', $settings['shiprocket_pickup_location'] ?? 'Primary') }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Channel ID (Optional)</label>
                    <input type="text" name="shiprocket_channel_id" value="{{ old('shiprocket_channel_id', $settings['shiprocket_channel_id'] ?? '') }}" placeholder="Leave blank for default" class="adm-input">
                </div>
            </div>
        </div>
    </div>

    {{-- Delivery Methods & Pricing Rules --}}
    <div class="adm-card">
        <div class="adm-card-head">
            <div style="display:flex;align-items:center;gap:12px;">
                <span class="adm-tile-icon grad-teal" style="width:40px;height:40px;font-size:18px;">📦</span>
                <div>
                    <h2 class="adm-card-title">Storefront Delivery Methods &amp; Rates</h2>
                    <div style="font-size:12px;color:#64748b;">Control Standard, Express, Free Shipping threshold &amp; Instore Pickup at Checkout.</div>
                </div>
            </div>
        </div>
        <div class="adm-card-body">
            <div class="adm-form-grid">
                <div class="adm-field">
                    <label>Free Shipping Above (₹)</label>
                    <input type="number" step="1" min="0" name="free_shipping_threshold" required value="{{ old('free_shipping_threshold', $settings['free_shipping_threshold'] ?? '1000') }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Standard Delivery Fee (₹)</label>
                    <input type="number" step="1" min="0" name="standard_shipping_fee" required value="{{ old('standard_shipping_fee', $settings['standard_shipping_fee'] ?? '99') }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Express Delivery Fee (₹)</label>
                    <input type="number" step="1" min="0" name="express_shipping_fee" value="{{ old('express_shipping_fee', $settings['express_shipping_fee'] ?? '149') }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Estimated Delivery Timeline</label>
                    <input type="text" name="estimated_delivery_days" value="{{ old('estimated_delivery_days', $settings['estimated_delivery_days'] ?? '3-5 Business Days') }}" class="adm-input">
                </div>
            </div>

            <div style="display:flex;gap:24px;flex-wrap:wrap;padding-top:8px;">
                <label class="adm-switch">
                    <input type="checkbox" name="express_shipping_enabled" value="1" @checked(($settings['express_shipping_enabled'] ?? '1') === '1')>
                    <span>Offer Express Delivery at Checkout</span>
                </label>
                <label class="adm-switch">
                    <input type="checkbox" name="store_pickup_enabled" value="1" @checked(($settings['store_pickup_enabled'] ?? '1') === '1')>
                    <span>Offer Store Pickup (Free) at Checkout</span>
                </label>
            </div>
        </div>
    </div>

    {{-- Additional Courier Partners --}}
    <div class="adm-card">
        <div class="adm-card-head">
            <div style="display:flex;align-items:center;gap:12px;">
                <span class="adm-tile-icon grad-amber" style="width:40px;height:40px;font-size:18px;">🚚</span>
                <div>
                    <h2 class="adm-card-title">Courier Partners (Delhivery, BlueDart, DTDC, Xpressbees)</h2>
                    <div style="font-size:12px;color:#64748b;">Enable direct courier partners for manual or API dispatch tracking.</div>
                </div>
            </div>
        </div>
        <div class="adm-card-body">
            <div class="adm-form-grid">
                <div class="adm-field" style="padding:14px;background:#f8fafc;border-radius:12px;border:1px solid #e2e8f0;">
                    <label class="adm-switch" style="margin-bottom:10px;">
                        <input type="checkbox" name="delhivery_enabled" value="1" @checked(($settings['delhivery_enabled'] ?? '0') === '1')>
                        <span>Delhivery Direct</span>
                    </label>
                    <input type="password" name="delhivery_api_token" placeholder="{{ !empty($settings['delhivery_api_token']) ? 'Token Saved •••••••••' : 'Delhivery API Token (Optional)' }}" class="adm-input">
                </div>
                <div class="adm-field" style="padding:14px;background:#f8fafc;border-radius:12px;border:1px solid #e2e8f0;">
                    <label class="adm-switch" style="margin-bottom:10px;">
                        <input type="checkbox" name="bluedart_enabled" value="1" @checked(($settings['bluedart_enabled'] ?? '0') === '1')>
                        <span>BlueDart Express</span>
                    </label>
                    <input type="password" name="bluedart_license_key" placeholder="{{ !empty($settings['bluedart_license_key']) ? 'Key Saved •••••••••' : 'BlueDart License Key (Optional)' }}" class="adm-input">
                </div>
            </div>
            <div style="display:flex;gap:24px;flex-wrap:wrap;margin-top:8px;">
                <label class="adm-switch">
                    <input type="checkbox" name="dtdc_enabled" value="1" @checked(($settings['dtdc_enabled'] ?? '0') === '1')>
                    <span>DTDC Courier</span>
                </label>
                <label class="adm-switch">
                    <input type="checkbox" name="xpressbees_enabled" value="1" @checked(($settings['xpressbees_enabled'] ?? '0') === '1')>
                    <span>Xpressbees Courier</span>
                </label>
            </div>
        </div>
    </div>

    <button type="submit" class="adm-btn adm-btn-primary" style="padding:13px 28px;font-size:14.5px;">
        💾 Save Delivery &amp; Shiprocket Settings
    </button>
</form>

<form id="testShiprocketForm" action="{{ route('admin.shipping.test-shiprocket') }}" method="POST" style="display:none;">
    @csrf
</form>
@endsection
