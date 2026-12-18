<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $summary = $this->buildCartSummary();

        $recommended = Product::query()
            ->with('brand')
            ->where('is_active', true)
            ->orderByDesc('is_best_seller')
            ->take(8)
            ->get();

        $coupons = Coupon::query()->where('is_active', true)->get();

        return view('storefront.cart', [
            'cartItems' => $summary['items'],
            'subtotal' => $summary['subtotal'],
            'mrpTotal' => $summary['mrp_total'],
            'bagSavings' => $summary['bag_savings'],
            'coupon' => $summary['coupon'],
            'couponDiscount' => $summary['coupon_discount'],
            'shipping' => $summary['shipping'],
            'grandTotal' => $summary['grand_total'],
            'freeShippingThreshold' => $summary['free_shipping_threshold'],
            'recommended' => $recommended,
            'coupons' => $coupons,
        ]);
    }

    public function add(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'size' => ['nullable', 'string', 'max:25'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:10'],
            'buy_now' => ['nullable', 'boolean'],
        ]);

        $product = Product::query()->with('brand')->where('is_active', true)->findOrFail($validated['product_id']);
        $size = $validated['size'] ?: ($product->sizes[0] ?? 'M');
        $qty = (int) ($validated['quantity'] ?? 1);
        $key = $product->id.'_'.$size;

        $cart = session('cart', []);
        if (isset($cart[$key])) {
            $cart[$key]['quantity'] = min(10, $cart[$key]['quantity'] + $qty);
        } else {
            $cart[$key] = [
                'key' => $key,
                'product_id' => $product->id,
                'slug' => $product->slug,
                'name' => $product->name,
                'brand' => $product->brand?->name ?? 'Pantaloons',
                'image' => $product->image_url,
                'price' => (float) $product->price,
                'mrp' => (float) $product->mrp,
                'discount_percent' => $product->effective_discount,
                'color' => $product->color,
                'size' => $size,
                'quantity' => $qty,
            ];
        }

        session(['cart' => $cart]);
        $cartCount = collect($cart)->sum('quantity');

        if ($request->boolean('buy_now')) {
            return redirect()->route('checkout.index');
        }

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Added to your Pantaloons Bag!',
                'cart_count' => $cartCount,
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Item added to your shopping bag!');
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'key' => ['required', 'string'],
            'quantity' => ['required', 'integer', 'min:0', 'max:10'],
        ]);

        $cart = session('cart', []);
        if (isset($cart[$validated['key']])) {
            if ($validated['quantity'] <= 0) {
                unset($cart[$validated['key']]);
            } else {
                $cart[$validated['key']]['quantity'] = $validated['quantity'];
            }
            session(['cart' => $cart]);
        }

        return back()->with('success', 'Bag updated.');
    }

    public function remove(Request $request): RedirectResponse
    {
        $key = $request->string('key')->toString();
        $cart = session('cart', []);
        unset($cart[$key]);
        session(['cart' => $cart]);

        if (empty($cart)) {
            session()->forget('applied_coupon');
        }

        return back()->with('success', 'Item removed from bag.');
    }

    public function applyCoupon(Request $request): RedirectResponse
    {
        $code = strtoupper(trim($request->string('code')->toString()));
        if ($code === '') {
            session()->forget('applied_coupon');

            return back()->with('success', 'Coupon removed.');
        }

        $coupon = Coupon::query()->where('code', $code)->where('is_active', true)->first();
        if (! $coupon) {
            return back()->with('error', 'Invalid or expired coupon code.');
        }

        $summary = $this->buildCartSummary();
        if ($summary['subtotal'] < (float) $coupon->min_order_amount) {
            return back()->with('error', 'Minimum order of ₹'.number_format((float) $coupon->min_order_amount)." required for {$coupon->code}.");
        }

        session(['applied_coupon' => $coupon->code]);

        return back()->with('success', "Coupon {$coupon->code} applied successfully!");
    }

    /**
     * @return array<string, mixed>
     */
    public function buildCartSummary(): array
    {
        $cart = session('cart', []);
        $items = collect($cart)->values();

        $subtotal = $items->sum(fn ($item) => $item['price'] * $item['quantity']);
        $mrpTotal = $items->sum(fn ($item) => max($item['mrp'], $item['price']) * $item['quantity']);
        $bagSavings = max(0, $mrpTotal - $subtotal);

        $couponCode = session('applied_coupon');
        $coupon = $couponCode ? Coupon::query()->where('code', $couponCode)->where('is_active', true)->first() : null;
        $couponDiscount = $coupon ? $coupon->calculateDiscount((float) $subtotal) : 0.0;

        $freeShippingThreshold = (float) SiteSetting::getValue('free_shipping_threshold', '1000');
        $standardShippingFee = (float) SiteSetting::getValue('standard_shipping_fee', '99');
        $shipping = ($subtotal > 0 && $subtotal < $freeShippingThreshold) ? $standardShippingFee : 0.0;
        $grandTotal = max(0, $subtotal - $couponDiscount + $shipping);

        return [
            'items' => $items,
            'subtotal' => $subtotal,
            'mrp_total' => $mrpTotal,
            'bag_savings' => $bagSavings,
            'coupon' => $coupon,
            'coupon_discount' => $couponDiscount,
            'shipping' => $shipping,
            'standard_shipping_fee' => $standardShippingFee,
            'grand_total' => $grandTotal,
            'free_shipping_threshold' => $freeShippingThreshold,
        ];
    }
}
