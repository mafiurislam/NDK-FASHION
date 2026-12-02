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
        $settings = SiteSetting::query()->orderBy('group')->orderBy('id')->get()->groupBy('group');

        return view('admin.settings.index', [
            'settingGroups' => $settings,
            'adminUser' => Auth::user(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $values = $request->input('settings', []);
        foreach ($values as $key => $val) {
            SiteSetting::query()->where('key', $key)->update(['value' => is_string($val) ? trim($val) : $val]);
        }

        if ($request->hasFile('logo_file')) {
            $path = $this->uploader->upload($request->file('logo_file'), 'branding');
            SiteSetting::query()->where('key', 'logo_url')->update(['value' => $path]);
        }

        SiteSetting::clearCache();

        return back()->with('success', 'Site settings saved and live across the storefront!');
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
