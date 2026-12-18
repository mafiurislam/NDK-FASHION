@extends('layouts.admin')

@section('title', 'Payment Gateways & Razorpay')
@section('page_title', 'Payment Methods & Razorpay API')

@section('content')
@php
    $rzpActive = ($settings['razorpay_enabled'] ?? '0') === '1' && !empty($settings['razorpay_key_id']);
    $phonepeActive = ($settings['phonepe_enabled'] ?? '1') === '1';
    $codActive = ($settings['cod_enabled'] ?? '1') === '1';
    $cardNetActive = ($settings['card_netbanking_enabled'] ?? '1') === '1';
@endphp

<form action="{{ route('admin.payments.update') }}" method="POST">
    @csrf
    <input type="hidden" name="razorpay_enabled_submitted" value="1">

    {{-- Razorpay Integration Card --}}
    <div class="adm-card">
        <div class="adm-card-head" style="background:linear-gradient(90deg, rgba(6,182,212,0.08), rgba(99,102,241,0.08));">
            <div style="display:flex;align-items:center;gap:12px;">
                <span class="adm-tile-icon grad-blue" style="width:40px;height:40px;font-size:18px;">⚡</span>
                <div>
                    <h2 class="adm-card-title">Razorpay Payment Gateway API</h2>
                    <div style="font-size:12px;color:#64748b;">Just paste your Razorpay API Key ID &amp; Secret and save — Razorpay turns ON automatically at Checkout!</div>
                </div>
            </div>
            <span class="adm-badge {{ $rzpActive ? 'badge-green' : 'badge-amber' }}">
                {{ $rzpActive ? '✓ Razorpay LIVE on Checkout' : 'Waiting for API Key' }}
            </span>
        </div>
        <div class="adm-card-body">
            <div style="margin-bottom:18px;padding:14px 16px;background:#f8fafc;border-radius:14px;border:1px solid #e2e8f0;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
                <label class="adm-switch">
                    <input type="checkbox" name="razorpay_enabled" value="1" @checked(($settings['razorpay_enabled'] ?? '0') === '1')>
                    <span>Enable Razorpay Online Payments (Cards, UPI, NetBanking, Wallets)</span>
                </label>
                <div style="display:flex;align-items:center;gap:8px;">
                    <span style="font-size:12px;font-weight:700;color:#475569;">Environment:</span>
                    <select name="razorpay_mode" class="adm-select" style="width:130px;padding:6px 10px;">
                        <option value="test" @selected(($settings['razorpay_mode'] ?? 'test') === 'test')>Test / Sandbox</option>
                        <option value="live" @selected(($settings['razorpay_mode'] ?? 'test') === 'live')>Live Production</option>
                    </select>
                </div>
            </div>

            <div class="adm-form-grid">
                <div class="adm-field">
                    <label>Razorpay API Key ID *</label>
                    <input type="text" name="razorpay_key_id" value="{{ old('razorpay_key_id', $settings['razorpay_key_id'] ?? '') }}" placeholder="rzp_test_xxxxxxxxxxxx or rzp_live_xxxxxxxxxxxx" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Razorpay Key Secret {{ !empty($settings['razorpay_key_secret']) ? '(Saved — enter new to replace)' : '' }}</label>
                    <input type="password" name="razorpay_key_secret" value="" placeholder="{{ !empty($settings['razorpay_key_secret']) ? '••••••••••••••••••••' : 'Enter Razorpay Key Secret' }}" class="adm-input">
                </div>
                <div class="adm-field" style="grid-column:span 2;">
                    <label>Razorpay Webhook Secret (Optional)</label>
                    <input type="password" name="razorpay_webhook_secret" value="" placeholder="{{ !empty($settings['razorpay_webhook_secret']) ? '••••••••••••••••••••' : 'Optional webhook verification secret' }}" class="adm-input">
                </div>
            </div>
        </div>
    </div>

    {{-- PhonePe & Direct UPI Card --}}
    <div class="adm-card">
        <div class="adm-card-head" style="background:linear-gradient(90deg, rgba(139,92,246,0.08), rgba(236,72,153,0.08));">
            <div style="display:flex;align-items:center;gap:12px;">
                <span class="adm-tile-icon grad-violet" style="width:40px;height:40px;font-size:18px;">📱</span>
                <div>
                    <h2 class="adm-card-title">PhonePe Number &amp; Direct UPI</h2>
                    <div style="font-size:12px;color:#64748b;">Update your PhonePe mobile number or UPI ID anytime — reflected immediately on Checkout.</div>
                </div>
            </div>
            <span class="adm-badge {{ $phonepeActive ? 'badge-green' : 'badge-slate' }}">{{ $phonepeActive ? 'Enabled' : 'Disabled' }}</span>
        </div>
        <div class="adm-card-body">
            <div style="margin-bottom:16px;">
                <label class="adm-switch">
                    <input type="checkbox" name="phonepe_enabled" value="1" @checked($phonepeActive)>
                    <span>Show PhonePe / GPay / UPI Option at Checkout</span>
                </label>
            </div>
            <div class="adm-form-grid">
                <div class="adm-field">
                    <label>PhonePe Number</label>
                    <input type="text" name="phonepe_number" value="{{ old('phonepe_number', $settings['phonepe_number'] ?? '') }}" placeholder="e.g. 9830123456" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Merchant UPI ID</label>
                    <input type="text" name="upi_id" value="{{ old('upi_id', $settings['upi_id'] ?? '') }}" placeholder="e.g. business@ybl" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Payee / Merchant Display Name</label>
                    <input type="text" name="upi_merchant_name" value="{{ old('upi_merchant_name', $settings['upi_merchant_name'] ?? 'NDK Fashion') }}" class="adm-input">
                </div>
            </div>
        </div>
    </div>

    {{-- Cash on Delivery & Other Methods --}}
    <div class="adm-card">
        <div class="adm-card-head">
            <div style="display:flex;align-items:center;gap:12px;">
                <span class="adm-tile-icon grad-emerald" style="width:40px;height:40px;font-size:18px;">💵</span>
                <div>
                    <h2 class="adm-card-title">Cash on Delivery (COD) &amp; Direct Card/NetBanking</h2>
                    <div style="font-size:12px;color:#64748b;">Control doorstep cash collection and fallback card options.</div>
                </div>
            </div>
        </div>
        <div class="adm-card-body">
            <div class="adm-form-grid">
                <div class="adm-field">
                    <label class="adm-switch" style="margin-bottom:10px;">
                        <input type="checkbox" name="cod_enabled" value="1" @checked($codActive)>
                        <span>Enable Cash on Delivery (COD)</span>
                    </label>
                    <label style="margin-top:8px;">Optional COD Handling Fee (₹)</label>
                    <input type="number" step="1" min="0" name="cod_extra_fee" value="{{ old('cod_extra_fee', $settings['cod_extra_fee'] ?? '0') }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label class="adm-switch" style="margin-bottom:10px;">
                        <input type="checkbox" name="card_netbanking_enabled" value="1" @checked($cardNetActive)>
                        <span>Show Direct Card / NetBanking Option (when Razorpay is off)</span>
                    </label>
                </div>
            </div>
        </div>
    </div>

    <div style="display:flex;gap:12px;align-items:center;">
        <button type="submit" class="adm-btn adm-btn-primary" style="padding:13px 28px;font-size:14.5px;">
            💾 Save &amp; Activate Payment Settings
        </button>
        <a href="{{ route('checkout.index') }}" target="_blank" class="adm-btn adm-btn-light">Preview Checkout ↗</a>
    </div>
</form>
@endsection
