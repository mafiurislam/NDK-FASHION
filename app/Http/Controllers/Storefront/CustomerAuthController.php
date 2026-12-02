<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CustomerAuthController extends Controller
{
    public function mobileLogin(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'phone' => ['required', 'string', 'min:10', 'max:15'],
            'name' => ['nullable', 'string', 'max:100'],
        ]);

        $cleanPhone = preg_replace('/[^0-9]/', '', $validated['phone']) ?: $validated['phone'];

        $user = User::query()->where('phone', $cleanPhone)->first();
        if (! $user) {
            $user = User::query()->create([
                'name' => $validated['name'] ?: 'Pantaloons Member',
                'username' => 'ptl_'.substr($cleanPhone, -6).'_'.Str::lower(Str::random(3)),
                'email' => $cleanPhone.'@member.pantaloons.local',
                'phone' => $cleanPhone,
                'password' => Hash::make(Str::random(16)),
                'role' => 'customer',
                'is_active' => true,
            ]);
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return back()->with('success', 'Welcome to Pantaloons, '.$user->name.'! You are now signed in.');
    }

    public function account(): View|RedirectResponse
    {
        if (! Auth::check()) {
            return redirect()->route('home')->with('open_login_modal', true);
        }

        $orders = Order::query()
            ->with('items')
            ->where(function ($q): void {
                $q->where('user_id', Auth::id());
                if (Auth::user()->phone) {
                    $q->orWhere('customer_phone', Auth::user()->phone);
                }
            })
            ->latest()
            ->get();

        return view('storefront.account', [
            'user' => Auth::user(),
            'orders' => $orders,
        ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'You have been logged out.');
    }
}
