<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\ShiprocketService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = Order::query()
            ->withCount('items')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')->toString()))
            ->when($request->boolean('unseen'), fn ($q) => $q->where('is_seen_by_admin', false))
            ->when($request->filled('q'), function ($q) use ($request): void {
                $term = trim($request->string('q')->toString());
                $q->where(function ($sub) use ($term): void {
                    $sub->where('order_number', 'like', "%{$term}%")
                        ->orWhere('customer_name', 'like', "%{$term}%")
                        ->orWhere('customer_phone', 'like', "%{$term}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $unseenOrders = Order::query()
            ->where('is_seen_by_admin', false)
            ->latest()
            ->take(10)
            ->get();

        return view('admin.orders.index', [
            'orders' => $orders,
            'unseenOrders' => $unseenOrders,
        ]);
    }

    public function show(Order $order): View
    {
        if (! $order->is_seen_by_admin) {
            $order->update(['is_seen_by_admin' => true]);
        }

        $order->load('items.product');

        return view('admin.orders.show', ['order' => $order]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,confirmed,packed,shipped,delivered,cancelled'],
            'payment_status' => ['required', 'in:pending,paid,failed,refunded'],
        ]);

        $order->update($validated + ['is_seen_by_admin' => true]);

        return back()->with('success', "Order {$order->order_number} updated to ".ucfirst($validated['status']).'.');
    }

    public function updateShipping(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'delivery_method' => ['required', 'string', 'max:40'],
            'courier_provider' => ['nullable', 'string', 'max:60'],
            'awb_code' => ['nullable', 'string', 'max:80'],
            'tracking_url' => ['nullable', 'string', 'max:400'],
        ]);

        $order->update($validated);

        return back()->with('success', "Shipping & courier details saved for {$order->order_number}.");
    }

    public function pushToShiprocket(Order $order, ShiprocketService $shiprocket): RedirectResponse
    {
        $result = $shiprocket->pushOrder($order);

        return back()->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    public function markAllSeen(): RedirectResponse
    {
        Order::query()->where('is_seen_by_admin', false)->update(['is_seen_by_admin' => true]);

        return back()->with('success', 'All incoming order notifications marked as seen.');
    }

    public function notifications(): JsonResponse
    {
        $unseen = Order::query()
            ->where('is_seen_by_admin', false)
            ->latest()
            ->take(8)
            ->get(['id', 'order_number', 'customer_name', 'total_amount', 'status', 'payment_method', 'created_at']);

        return response()->json([
            'unseen_count' => Order::query()->where('is_seen_by_admin', false)->count(),
            'orders' => $unseen->map(fn (Order $o): array => [
                'id' => $o->id,
                'order_number' => $o->order_number,
                'customer_name' => $o->customer_name,
                'total_amount' => number_format((float) $o->total_amount, 0),
                'status' => ucfirst($o->status),
                'payment_method' => strtoupper($o->payment_method),
                'url' => route('admin.orders.show', $o),
                'time' => $o->created_at?->diffForHumans() ?? 'Just now',
            ]),
        ]);
    }

    public function destroy(Order $order): RedirectResponse
    {
        $order->delete();

        return redirect()->route('admin.orders.index')->with('success', 'Order deleted.');
    }
}
