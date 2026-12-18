@extends('layouts.admin')

@section('title', 'Orders')
@section('page_title', 'Orders & Dispatch Management')

@section('content')
@if($unseenOrders->isNotEmpty())
    <div class="adm-alert adm-alert-order" style="display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;">
        <div>
            <div style="font-size:14.5px;font-weight:800;margin-bottom:4px;">
                🔴 {{ $unseenOrders->count() }} Unread Incoming Order{{ $unseenOrders->count() > 1 ? 's' : '' }}
            </div>
            <div style="font-size:12.5px;">
                Click any red-highlighted order below to inspect details &amp; push to Shiprocket, or mark all notifications as seen.
            </div>
        </div>
        <form action="{{ route('admin.orders.mark-seen') }}" method="POST">
            @csrf
            <button type="submit" class="adm-btn adm-btn-rose adm-btn-sm">✓ Mark All Seen</button>
        </form>
    </div>
@endif

<div class="adm-card">
    <div class="adm-card-head">
        <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Order #, customer, phone..." class="adm-input" style="width:230px;">
            <select name="status" class="adm-select" style="width:160px;" onchange="this.form.submit()">
                <option value="">All Statuses</option>
                @foreach(['pending', 'confirmed', 'packed', 'shipped', 'delivered', 'cancelled'] as $st)
                    <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>
                @endforeach
            </select>
            <button type="submit" class="adm-btn adm-btn-light">Filter</button>
            @if(request()->boolean('unseen'))
                <a href="{{ route('admin.orders.index') }}" class="adm-btn adm-btn-light adm-btn-sm">Show All</a>
            @elseif($unseenOrders->isNotEmpty())
                <a href="{{ route('admin.orders.index', ['unseen' => 1]) }}" class="adm-btn adm-btn-rose adm-btn-sm">New Orders ({{ $unseenOrders->count() }})</a>
            @endif
        </form>
    </div>

    <div class="adm-table-wrap">
        <table class="adm-table adm-mobile-cards">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Delivery / Courier</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    @php
                        $badge = match($order->status) {
                            'delivered' => 'badge-green',
                            'shipped', 'packed' => 'badge-blue',
                            'confirmed' => 'badge-purple',
                            'cancelled' => 'badge-red',
                            default => 'badge-amber',
                        };
                    @endphp
                    <tr class="{{ !$order->is_seen_by_admin ? 'is-unseen' : '' }}">
                        <td class="no-label">
                            <strong>{{ $order->order_number }}</strong>
                            @if(!$order->is_seen_by_admin)
                                <span class="adm-badge badge-red" style="font-size:10px;padding:2px 6px;">NEW</span>
                            @endif
                        </td>
                        <td data-label="Customer">{{ $order->customer_name }}<div style="font-size:11.5px;color:#64748b;">{{ $order->customer_phone }} • {{ $order->city }}</div></td>
                        <td data-label="Items">{{ $order->items_count }}</td>
                        <td data-label="Total"><strong>₹ {{ number_format((float) $order->total_amount, 0) }}</strong></td>
                        <td data-label="Payment">
                            <span class="adm-badge badge-slate">{{ strtoupper($order->payment_method) }}</span>
                            <span class="adm-badge {{ $order->payment_status === 'paid' ? 'badge-green' : 'badge-amber' }}">{{ $order->payment_status }}</span>
                        </td>
                        <td data-label="Courier">
                            <div style="font-size:12px;font-weight:700;text-transform:capitalize;">{{ $order->courier_provider ?: $order->delivery_method }}</div>
                            @if($order->awb_code)
                                <div style="font-size:11px;color:#0284c7;">AWB: {{ $order->awb_code }}</div>
                            @elseif($order->shiprocket_order_id)
                                <div style="font-size:11px;color:#15803d;">SR #{{ $order->shiprocket_order_id }}</div>
                            @endif
                        </td>
                        <td data-label="Status"><span class="adm-badge {{ $badge }}">{{ $order->status }}</span></td>
                        <td data-label="Date">{{ $order->created_at->format('d M Y') }}</td>
                        <td data-label="">
                            <div style="display:flex;gap:6px;">
                                <a href="{{ route('admin.orders.show', $order) }}" class="adm-btn adm-btn-primary adm-btn-sm">Manage</a>
                                <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" onsubmit="return confirm('Delete order?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" style="text-align:center;color:#64748b;padding:26px;">No orders found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:14px 20px;">{{ $orders->links() }}</div>
</div>
@endsection
