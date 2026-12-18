<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function __construct(private readonly ImageUploadService $uploader) {}

    public function index(): View
    {
        SiteSetting::ensureDefaults();

        $settings = SiteSetting::query()
            ->whereNotIn('group', ['payment', 'shipping'])
            ->orderBy('group')
            ->orderBy('id')
            ->get()
            ->groupBy('group');

        return view('admin.settings.index', [
            'settingGroups' => $settings,
            'settings' => SiteSetting::allKeyed(),
            'adminUser' => Auth::user(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        SiteSetting::ensureDefaults();

        $values = $request->input('settings', []);
        foreach ($values as $key => $val) {
            SiteSetting::setValue((string) $key, is_string($val) ? trim($val) : $val);
        }

        if ($request->has('whatsapp_enabled_present')) {
            SiteSetting::setValue('whatsapp_enabled', $request->boolean('whatsapp_enabled') ? '1' : '0', 'contact', 'Enable WhatsApp Support Button', 'boolean');
        }

        if ($request->hasFile('logo_file')) {
            $path = $this->uploader->upload($request->file('logo_file'), 'branding');
            SiteSetting::setValue('logo_url', $path, 'general', 'Logo URL', 'image');
        }

        SiteSetting::clearCache();

        return back()->with('success', 'Site branding, WhatsApp & settings saved and live across the storefront!');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:60'],
            'new_password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        $user = Auth::user();
        $user->username = trim($validated['username']);
        if (! empty($validated['new_password'])) {
            $user->password = Hash::make($validated['new_password']);
        }
        $user->save();

        return back()->with('success', 'Admin account credentials updated!');
    }
}
