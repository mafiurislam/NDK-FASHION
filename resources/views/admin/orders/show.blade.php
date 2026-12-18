@extends('layouts.admin')

@section('title', 'Order '.$order->order_number)
@section('page_title', 'Order Details — '.$order->order_number)

@section('content')
<div style="margin-bottom:14px;">
    <a href="{{ route('admin.orders.index') }}" class="adm-btn adm-btn-light adm-btn-sm">&larr; Back to Orders</a>
</div>

<div class="adm-grid-2">
    <div class="adm-card">
        <div class="adm-card-head">
            <h2 class="adm-card-title">Order Items</h2>
            <button type="button" onclick="window.print()" class="adm-btn adm-btn-light adm-btn-sm">🖨 Print Invoice</button>
        </div>
        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr><th>Item</th><th>Size / Color</th><th>Qty</th><th>Unit Price</th><th>Line Total</th></tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:10px;">
                                    <img src="{{ $item->image_url }}" alt="" style="width:40px;height:52px;border-radius:6px;object-fit:cover;">
                                    <div>
                                        <div style="font-weight:700;">{{ $item->product_name }}</div>
                                        <div style="font-size:11.5px;color:#64748b;">{{ $item->brand_name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $item->size }} / {{ $item->color }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>₹ {{ number_format((float) $item->unit_price, 0) }}</td>
                            <td><strong>₹ {{ number_format((float) $item->line_total, 0) }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="adm-card-body" style="border-top:1px solid #e2e8f0;display:flex;justify-content:flex-end;">
            <div style="width:270px;display:flex;flex-direction:column;gap:6px;font-size:13.5px;">
                <div style="display:flex;justify-content:space-between;"><span>Subtotal</span><span>₹ {{ number_format((float)$order->subtotal,0) }}</span></div>
                <div style="display:flex;justify-content:space-between;color:#15803d;"><span>Discount {{ $order->coupon_code ? '('.$order->coupon_code.')' : '' }}</span><span>− ₹ {{ number_format((float)$order->discount_amount,0) }}</span></div>
                <div style="display:flex;justify-content:space-between;"><span>Shipping</span><span>₹ {{ number_format((float)$order->shipping_amount,0) }}</span></div>
                <div style="display:flex;justify-content:space-between;font-size:17px;font-weight:800;padding-top:8px;border-top:1px solid #e2e8f0;"><span>Grand Total</span><span>₹ {{ number_format((float)$order->total_amount,0) }}</span></div>
            </div>
        </div>
    </div>

    <div>
        {{-- Order Status --}}
        <div class="adm-card">
            <div class="adm-card-head"><h2 class="adm-card-title">Update Order Status</h2></div>
            <div class="adm-card-body">
                <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                    @csrf @method('PATCH')
                    <div class="adm-field">
                        <label>Fulfillment Status</label>
                        <select name="status" class="adm-select">
                            @foreach(['pending', 'confirmed', 'packed', 'shipped', 'delivered', 'cancelled'] as $st)
                                <option value="{{ $st }}" @selected($order->status === $st)>{{ ucfirst($st) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="adm-field">
                        <label>Payment Status</label>
                        <select name="payment_status" class="adm-select">
                            @foreach(['pending', 'paid', 'failed', 'refunded'] as $ps)
                                <option value="{{ $ps }}" @selected($order->payment_status === $ps)>{{ ucfirst($ps) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="adm-btn adm-btn-primary" style="width:100%;">Update Status</button>
                </form>
            </div>
        </div>

        {{-- Shiprocket & Courier Dispatch --}}
        <div class="adm-card">
            <div class="adm-card-head">
                <h2 class="adm-card-title">🚀 Shiprocket &amp; Courier Dispatch</h2>
                @if($order->shiprocket_order_id)
                    <span class="adm-badge badge-green">SR #{{ $order->shiprocket_order_id }}</span>
                @endif
            </div>
            <div class="adm-card-body">
                <form action="{{ route('admin.orders.shiprocket', $order) }}" method="POST" style="margin-bottom:14px;">
                    @csrf
                    <button type="submit" class="adm-btn adm-btn-indigo" style="width:100%;">
                        {{ $order->shiprocket_order_id ? 'Re-Sync Order to Shiprocket' : 'Push Order to Shiprocket API' }}
                    </button>
                </form>

                <form action="{{ route('admin.orders.shipping', $order) }}" method="POST" style="border-top:1px solid #e2e8f0;padding-top:14px;">
                    @csrf @method('PATCH')
                    <div class="adm-field">
                        <label>Delivery Method</label>
                        <select name="delivery_method" class="adm-select">
                            <option value="standard" @selected($order->delivery_method === 'standard')>Standard Delivery</option>
                            <option value="express" @selected($order->delivery_method === 'express')>Express Delivery</option>
                            <option value="pickup" @selected($order->delivery_method === 'pickup')>Instore Pickup</option>
                        </select>
                    </div>
                    <div class="adm-field">
                        <label>Courier Partner</label>
                        <input type="text" name="courier_provider" value="{{ old('courier_provider', $order->courier_provider) }}" placeholder="Shiprocket / Delhivery / BlueDart" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label>AWB / Tracking Number</label>
                        <input type="text" name="awb_code" value="{{ old('awb_code', $order->awb_code) }}" placeholder="e.g. AWB123456789" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label>Tracking Link URL</label>
                        <input type="text" name="tracking_url" value="{{ old('tracking_url', $order->tracking_url) }}" placeholder="https://shiprocket.co/tracking/..." class="adm-input">
                    </div>
                    <button type="submit" class="adm-btn adm-btn-emerald" style="width:100%;">Save Courier &amp; Tracking</button>
                </form>
            </div>
        </div>

        {{-- Customer & Payment Info --}}
        <div class="adm-card">
            <div class="adm-card-head"><h2 class="adm-card-title">Customer &amp; Payment Info</h2></div>
            <div class="adm-card-body" style="font-size:13.5px;line-height:1.7;">
                <div><strong>{{ $order->customer_name }}</strong></div>
                <div>📧 {{ $order->customer_email }}</div>
                <div>📞 {{ $order->customer_phone }}</div>
                <div style="margin-top:8px;">{{ $order->shipping_address }}, {{ $order->city }}, {{ $order->state }} — <strong>{{ $order->pincode }}</strong></div>
                <div style="margin-top:8px;">Payment Method: <strong>{{ strtoupper($order->payment_method) }}</strong></div>
                @if($order->payment_reference || $order->razorpay_payment_id)
                    <div>Ref / Txn ID: <code>{{ $order->razorpay_payment_id ?: $order->payment_reference }}</code></div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
