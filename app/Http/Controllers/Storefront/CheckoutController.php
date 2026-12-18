<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Services\RazorpayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(CartController $cartController, RazorpayService $razorpay): View|RedirectResponse
    {
        SiteSetting::ensureDefaults();
        $summary = $cartController->buildCartSummary();
        if ($summary['items']->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your shopping bag is empty.');
        }

        $settings = SiteSetting::allKeyed();

        return view('storefront.checkout', [
            'summary' => $summary,
            'user' => Auth::user(),
            'settings' => $settings,
            'razorpayActive' => $razorpay->isActive(),
            'razorpayKeyId' => $razorpay->keyId(),
        ]);
    }

    public function store(Request $request, CartController $cartController, RazorpayService $razorpay): RedirectResponse|JsonResponse
    {
        SiteSetting::ensureDefaults();
        $summary = $cartController->buildCartSummary();
        if ($summary['items']->isEmpty()) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => 'Your shopping bag is empty.'], 422);
            }

            return redirect()->route('cart.index')->with('error', 'Your shopping bag is empty.');
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_email' => ['required', 'email', 'max:120'],
            'customer_phone' => ['required', 'string', 'min:10', 'max:20'],
            'shipping_address' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:80'],
            'state' => ['required', 'string', 'max:80'],
            'pincode' => ['required', 'string', 'min:6', 'max:10'],
            'payment_method' => ['required', 'in:cod,upi,phonepe,razorpay,card,netbanking'],
            'payment_reference' => ['nullable', 'string', 'max:120'],
            'delivery_method' => ['nullable', 'in:standard,express,pickup'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $deliveryMethod = $validated['delivery_method'] ?? 'standard';
        $shippingAmount = (float) $summary['shipping'];
        if ($deliveryMethod === 'express') {
            $shippingAmount = (float) SiteSetting::getValue('express_shipping_fee', '149');
        } elseif ($deliveryMethod === 'pickup') {
            $shippingAmount = 0.0;
        }

        $codFee = $validated['payment_method'] === 'cod'
            ? (float) SiteSetting::getValue('cod_extra_fee', '0')
            : 0.0;

        $grandTotal = max(0, (float) $summary['subtotal'] - (float) $summary['coupon_discount'] + $shippingAmount + $codFee);

        $isRazorpayFlow = $validated['payment_method'] === 'razorpay' && $razorpay->isActive();

        $order = DB::transaction(function () use ($validated, $summary, $deliveryMethod, $shippingAmount, $grandTotal, $isRazorpayFlow): Order {
            $orderNumber = 'PTL-'.now()->format('Y').'-'.strtoupper(Str::random(6));
            $paymentStatus = ($validated['payment_method'] === 'cod' || $isRazorpayFlow) ? 'pending' : 'paid';
            $orderStatus = $isRazorpayFlow ? 'pending' : 'confirmed';

            $order = Order::query()->create([
                'order_number' => $orderNumber,
                'user_id' => Auth::id(),
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'customer_phone' => $validated['customer_phone'],
                'shipping_address' => $validated['shipping_address'],
                'city' => $validated['city'],
                'state' => $validated['state'],
                'pincode' => $validated['pincode'],
                'payment_method' => $validated['payment_method'],
                'payment_reference' => $validated['payment_reference'] ?? null,
                'payment_status' => $paymentStatus,
                'delivery_method' => $deliveryMethod,
                'status' => $orderStatus,
                'is_seen_by_admin' => false,
                'subtotal' => $summary['subtotal'],
                'discount_amount' => $summary['coupon_discount'],
                'shipping_amount' => $shippingAmount,
                'total_amount' => $grandTotal,
                'coupon_code' => $summary['coupon']?->code,
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($summary['items'] as $item) {
                OrderItem::query()->create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'product_name' => $item['name'],
                    'brand_name' => $item['brand'],
                    'product_image' => $item['image'],
                    'size' => $item['size'],
                    'color' => $item['color'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['price'],
                    'mrp' => $item['mrp'],
                    'line_total' => $item['price'] * $item['quantity'],
                ]);

                Product::query()->where('id', $item['product_id'])->decrement('stock', $item['quantity']);
            }

            if ($summary['coupon']) {
                $summary['coupon']->increment('used_count');
            }

            return $order;
        });

        if ($isRazorpayFlow && $request->expectsJson()) {
            $rzpOrder = $razorpay->createOrder($order);
            if (! $rzpOrder['ok']) {
                return response()->json([
                    'ok' => false,
                    'message' => $rzpOrder['error'] ?? 'Could not initialize Razorpay checkout.',
                ], 422);
            }

            if (! empty($rzpOrder['razorpay_order_id'])) {
                $order->update(['razorpay_order_id' => $rzpOrder['razorpay_order_id']]);
            }

            return response()->json([
                'ok' => true,
                'razorpay' => true,
                'key_id' => $razorpay->keyId(),
                'amount' => (int) round(((float) $order->total_amount) * 100),
                'currency' => 'INR',
                'name' => SiteSetting::getValue('site_name', 'NDK Fashion'),
                'description' => 'Order '.$order->order_number,
                'razorpay_order_id' => $rzpOrder['razorpay_order_id'] ?? null,
                'order_number' => $order->order_number,
                'customer_name' => $order->customer_name,
                'customer_email' => $order->customer_email,
                'customer_phone' => $order->customer_phone,
                'verify_url' => route('checkout.razorpay.verify'),
            ]);
        }

        session()->forget(['cart', 'applied_coupon']);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'razorpay' => false,
                'redirect_url' => route('checkout.success', $order->order_number),
            ]);
        }

        return redirect()->route('checkout.success', $order->order_number);
    }

    public function verifyRazorpay(Request $request, RazorpayService $razorpay): JsonResponse
    {
        $validated = $request->validate([
            'order_number' => ['required', 'string'],
            'razorpay_payment_id' => ['required', 'string'],
            'razorpay_order_id' => ['nullable', 'string'],
            'razorpay_signature' => ['nullable', 'string'],
        ]);

        $order = Order::query()->where('order_number', $validated['order_number'])->firstOrFail();

        $valid = $razorpay->verifySignature(
            $validated['razorpay_order_id'] ?? $order->razorpay_order_id,
            $validated['razorpay_payment_id'],
            $validated['razorpay_signature'] ?? null
        );

        if (! $valid) {
            $order->update(['payment_status' => 'failed']);

            return response()->json(['ok' => false, 'message' => 'Razorpay payment signature verification failed.'], 422);
        }

        $order->update([
            'payment_status' => 'paid',
            'status' => 'confirmed',
            'is_seen_by_admin' => false,
            'payment_reference' => $validated['razorpay_payment_id'],
            'razorpay_payment_id' => $validated['razorpay_payment_id'],
            'razorpay_order_id' => $validated['razorpay_order_id'] ?? $order->razorpay_order_id,
            'razorpay_signature' => $validated['razorpay_signature'] ?? null,
        ]);

        session()->forget(['cart', 'applied_coupon']);

        return response()->json([
            'ok' => true,
            'redirect_url' => route('checkout.success', $order->order_number),
        ]);
    }

    public function success(string $orderNumber): View
    {
        $order = Order::query()->with('items')->where('order_number', $orderNumber)->firstOrFail();

        return view('storefront.order-success', ['order' => $order]);
    }
}
