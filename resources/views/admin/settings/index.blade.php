@extends('layouts.admin')

@section('title', 'Site Settings')
@section('page_title', 'Global Storefront & Admin Settings')

@section('content')
<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @foreach($settingGroups as $groupName => $items)
        <div class="adm-card">
            <div class="adm-card-head">
                <h2 class="adm-card-title" style="text-transform:capitalize;">{{ $groupName }} Settings</h2>
            </div>
            <div class="adm-card-body">
                <div class="adm-form-grid">
                    @foreach($items as $setting)
                        <div class="adm-field" @if($setting->type === 'textarea') style="grid-column:span 2;" @endif>
                            <label>{{ $setting->label ?: $setting->key }}</label>
                            @if($setting->type === 'textarea')
                                <textarea name="settings[{{ $setting->key }}]" rows="3" class="adm-textarea">{{ $setting->value }}</textarea>
                            @elseif($setting->type === 'color')
                                <div style="display:flex;gap:8px;align-items:center;">
                                    <input type="color" name="settings[{{ $setting->key }}]" value="{{ $setting->value }}" class="adm-input" style="width:70px;height:42px;padding:4px;">
                                    <span style="font-family:monospace;color:#64748b;">{{ $setting->value }}</span>
                                </div>
                            @else
                                <input type="text" name="settings[{{ $setting->key }}]" value="{{ $setting->value }}" class="adm-input">
                            @endif
                        </div>
                    @endforeach

                    @if($groupName === 'general')
                        <div class="adm-field">
                            <label>Upload Custom Storefront Logo (Optional)</label>
                            <input type="file" name="logo_file" accept="image/*" class="adm-input">
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endforeach

    <div style="margin-bottom:28px;">
        <button type="submit" class="adm-btn adm-btn-primary" style="padding:12px 28px;font-size:14px;">Save All Storefront Settings</button>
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
