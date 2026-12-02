<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(CartController $cartController): View|RedirectResponse
    {
        $summary = $cartController->buildCartSummary();
        if ($summary['items']->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your shopping bag is empty.');
        }

        return view('storefront.checkout', [
            'summary' => $summary,
            'user' => Auth::user(),
        ]);
    }

    public function store(Request $request, CartController $cartController): RedirectResponse
    {
        $summary = $cartController->buildCartSummary();
        if ($summary['items']->isEmpty()) {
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
            'payment_method' => ['required', 'in:cod,upi,card,netbanking'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $order = DB::transaction(function () use ($validated, $summary): Order {
            $orderNumber = 'PTL-'.now()->format('Y').'-'.strtoupper(Str::random(6));
            $paymentStatus = $validated['payment_method'] === 'cod' ? 'pending' : 'paid';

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
                'payment_status' => $paymentStatus,
                'status' => 'confirmed',
                'subtotal' => $summary['subtotal'],
                'discount_amount' => $summary['coupon_discount'],
                'shipping_amount' => $summary['shipping'],
                'total_amount' => $summary['grand_total'],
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

        session()->forget(['cart', 'applied_coupon']);

        return redirect()->route('checkout.success', $order->order_number);
    }

    public function success(string $orderNumber): View
    {
        $order = Order::query()->with('items')->where('order_number', $orderNumber)->firstOrFail();

        return view('storefront.order-success', ['order' => $order]);
    }
}
