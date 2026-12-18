@extends('layouts.admin')

@section('title', 'Logo, WhatsApp & Site Settings')
@section('page_title', 'Website Logo, WhatsApp & Store Settings')

@section('content')
<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="whatsapp_enabled_present" value="1">

    {{-- Branding & Logo Card --}}
    <div class="adm-card">
        <div class="adm-card-head" style="background:linear-gradient(90deg, rgba(6,182,212,0.08), rgba(236,72,153,0.08));">
            <div style="display:flex;align-items:center;gap:12px;">
                <span class="adm-tile-icon grad-pink" style="width:40px;height:40px;font-size:18px;">🎨</span>
                <div>
                    <h2 class="adm-card-title">Storefront Logo, Name &amp; Theme Colors</h2>
                    <div style="font-size:12px;color:#64748b;">Upload a new logo or change store name &amp; colors — updates live on the website header and admin panel.</div>
                </div>
            </div>
        </div>
        <div class="adm-card-body">
            <div style="display:flex;align-items:center;gap:18px;padding:14px 16px;background:#f8fafc;border-radius:14px;border:1px solid #e2e8f0;margin-bottom:18px;flex-wrap:wrap;">
                <img src="{{ \App\Support\MediaUrl::resolve($settings['logo_url'] ?? 'uploads/branding/ndk-fashion-logo.png') }}"
                     alt="Current Logo"
                     style="height:62px;max-width:180px;object-fit:contain;background:#fff;padding:6px 10px;border-radius:12px;border:1px solid #cbd5e1;">
                <div style="flex:1;min-width:220px;">
                    <label style="display:block;font-size:12.5px;font-weight:700;margin-bottom:6px;">Upload New Website Logo (PNG / JPG / SVG / WEBP)</label>
                    <input type="file" name="logo_file" accept="image/*" class="adm-input">
                </div>
            </div>

            <div class="adm-form-grid">
                <div class="adm-field">
                    <label>Store Name</label>
                    <input type="text" name="settings[site_name]" value="{{ $settings['site_name'] ?? 'NDK Fashion' }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Store Tagline</label>
                    <input type="text" name="settings[site_tagline]" value="{{ $settings['site_tagline'] ?? 'Spark Your Imagination' }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Logo URL (Auto-updated when you upload above)</label>
                    <input type="text" name="settings[logo_url]" value="{{ $settings['logo_url'] ?? '' }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Currency Symbol</label>
                    <input type="text" name="settings[currency_symbol]" value="{{ $settings['currency_symbol'] ?? '₹' }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Brand Primary Color</label>
                    <div style="display:flex;gap:10px;align-items:center;">
                        <input type="color" name="settings[primary_color]" value="{{ $settings['primary_color'] ?? '#00b0b5' }}" class="adm-input" style="width:74px;height:42px;padding:4px;">
                        <span style="font-family:monospace;color:#64748b;">{{ $settings['primary_color'] ?? '#00b0b5' }}</span>
                    </div>
                </div>
                <div class="adm-field">
                    <label>Brand Accent Color</label>
                    <div style="display:flex;gap:10px;align-items:center;">
                        <input type="color" name="settings[accent_color]" value="{{ $settings['accent_color'] ?? '#f9c922' }}" class="adm-input" style="width:74px;height:42px;padding:4px;">
                        <span style="font-family:monospace;color:#64748b;">{{ $settings['accent_color'] ?? '#f9c922' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- WhatsApp & Customer Support Card --}}
    <div class="adm-card">
        <div class="adm-card-head" style="background:linear-gradient(90deg, rgba(16,185,129,0.08), rgba(6,182,212,0.08));">
            <div style="display:flex;align-items:center;gap:12px;">
                <span class="adm-tile-icon grad-emerald" style="width:40px;height:40px;font-size:18px;">💬</span>
                <div>
                    <h2 class="adm-card-title">WhatsApp Number &amp; Customer Support</h2>
                    <div style="font-size:12px;color:#64748b;">Change your WhatsApp number, support phone, email &amp; social handles dynamically.</div>
                </div>
            </div>
        </div>
        <div class="adm-card-body">
            <div style="margin-bottom:16px;">
                <label class="adm-switch">
                    <input type="checkbox" name="whatsapp_enabled" value="1" @checked(($settings['whatsapp_enabled'] ?? '1') === '1')>
                    <span>Show Floating WhatsApp Chat Button &amp; Links on Website</span>
                </label>
            </div>
            <div class="adm-form-grid">
                <div class="adm-field">
                    <label>WhatsApp Number (with country code, e.g. 919830123456)</label>
                    <input type="text" name="settings[whatsapp_number]" value="{{ $settings['whatsapp_number'] ?? '' }}" placeholder="919830123456" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Default WhatsApp Message</label>
                    <input type="text" name="settings[whatsapp_message]" value="{{ $settings['whatsapp_message'] ?? '' }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Support Phone</label>
                    <input type="text" name="settings[support_phone]" value="{{ $settings['support_phone'] ?? '' }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Support Timings</label>
                    <input type="text" name="settings[support_hours]" value="{{ $settings['support_hours'] ?? '' }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Support Email</label>
                    <input type="text" name="settings[support_email]" value="{{ $settings['support_email'] ?? '' }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>Instagram Handle</label>
                    <input type="text" name="settings[instagram_handle]" value="{{ $settings['instagram_handle'] ?? '' }}" class="adm-input">
                </div>
            </div>
        </div>
    </div>

    {{-- Additional Storefront & SEO Settings --}}
    <div class="adm-card">
        <div class="adm-card-head">
            <h2 class="adm-card-title">Homepage, Greencard, Footer &amp; SEO Settings</h2>
        </div>
        <div class="adm-card-body">
            <div class="adm-form-grid">
                @foreach($settingGroups as $groupName => $items)
                    @foreach($items as $setting)
                        @continue(in_array($setting->key, ['site_name', 'site_tagline', 'logo_url', 'primary_color', 'accent_color', 'currency_symbol', 'whatsapp_enabled', 'whatsapp_number', 'whatsapp_message', 'support_phone', 'support_hours', 'support_email', 'instagram_handle'], true))
                        <div class="adm-field" @if($setting->type === 'textarea') style="grid-column:span 2;" @endif>
                            <label>{{ $setting->label ?: $setting->key }}</label>
                            @if($setting->type === 'textarea')
                                <textarea name="settings[{{ $setting->key }}]" rows="3" class="adm-textarea">{{ $setting->value }}</textarea>
                            @else
                                <input type="text" name="settings[{{ $setting->key }}]" value="{{ $setting->value }}" class="adm-input">
                            @endif
                        </div>
                    @endforeach
                @endforeach
            </div>
        </div>
    </div>

    <div style="margin-bottom:28px;">
        <button type="submit" class="adm-btn adm-btn-primary" style="padding:13px 28px;font-size:14.5px;">💾 Save All Website Settings</button>
    </div>
</form>

<div class="adm-card">
    <div class="adm-card-head"><h2 class="adm-card-title">Admin Account Security</h2></div>
    <div class="adm-card-body">
        <form action="{{ route('admin.settings.password') }}" method="POST">
            @csrf
            <div class="adm-form-grid">
                <div class="adm-field">
                    <label>Admin Login Username *</label>
                    <input type="text" name="username" required value="{{ $adminUser->username }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label>New Password (Leave blank to keep current)</label>
                    <input type="password" name="new_password" class="adm-input" placeholder="Min 6 characters">
                </div>
                <div class="adm-field">
                    <label>Confirm New Password</label>
                    <input type="password" name="new_password_confirmation" class="adm-input">
                </div>
            </div>
            <button type="submit" class="adm-btn adm-btn-indigo">Update Admin Credentials</button>
        </form>
    </div>
</div>
@endsection
