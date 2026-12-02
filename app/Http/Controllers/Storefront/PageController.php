<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\Store;
use App\Models\Subscriber;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function stores(Request $request): View
    {
        $city = $request->string('city')->toString();
        $stores = Store::query()
            ->where('is_active', true)
            ->when($city !== '', fn ($q) => $q->where('city', 'like', "%{$city}%")->orWhere('pincode', 'like', "%{$city}%"))
            ->orderBy('city')
            ->get();

        $cities = Store::query()->where('is_active', true)->distinct()->pluck('city');

        return view('storefront.pages.stores', [
            'stores' => $stores,
            'cities' => $cities,
            'selectedCity' => $city,
        ]);
    }

    public function trackOrder(Request $request): View
    {
        $orderNumber = trim($request->string('order_number')->toString());
        $order = null;
        $searched = false;

        if ($orderNumber !== '') {
            $searched = true;
            $order = Order::query()
                ->with('items')
                ->where('order_number', $orderNumber)
                ->orWhere('customer_phone', $orderNumber)
                ->latest()
                ->first();
        }

        return view('storefront.pages.track-order', [
            'order' => $order,
            'orderNumber' => $orderNumber,
            'searched' => $searched,
        ]);
    }

    public function greencard(): View
    {
        return view('storefront.pages.greencard');
    }

    public function giftCard(): View
    {
        return view('storefront.pages.gift-card');
    }

    public function contact(): View
    {
        return view('storefront.pages.contact');
    }

    public function submitContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:120'],
            'phone' => ['nullable', 'string', 'max:20'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:1500'],
        ]);

        ContactMessage::query()->create($validated + ['status' => 'new']);

        return back()->with('success', 'Thank you for contacting Pantaloons Care! Our team will get back to you shortly.');
    }

    public function subscribe(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:150'],
        ]);

        Subscriber::query()->firstOrCreate(['email' => strtolower($validated['email'])]);

        return back()->with('success', 'You are now subscribed to Pantaloons Style Updates & Exclusive Offers!');
    }

    public function checkPincode(Request $request): JsonResponse
    {
        $pincode = preg_replace('/[^0-9]/', '', $request->string('pincode')->toString());
        if (strlen($pincode) !== 6) {
            return response()->json(['ok' => false, 'message' => 'Please enter a valid 6-digit pincode.'], 422);
        }

        $store = Store::query()->where('is_active', true)->where('pincode', $pincode)->first()
            ?? Store::query()->where('is_active', true)->first();

        return response()->json([
            'ok' => true,
            'pincode' => $pincode,
            'delivery_text' => 'Express Delivery by '.now()->addDays(2)->format('D, d M').' — Free on orders above ₹1000',
            'cod_available' => true,
            'pickup_store' => $store ? $store->name.' ('.$store->city.')' : 'Nearest Pantaloons Flagship Store',
        ]);
    }
}
