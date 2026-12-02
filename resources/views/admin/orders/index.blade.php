@extends('layouts.admin')

@section('title', 'Orders')
@section('page_title', 'Orders Management')

@section('content')
<div class="adm-card">
    <div class="adm-card-head">
        <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Order #, customer, phone..." class="adm-input" style="width:240px;">
            <select name="status" class="adm-select" style="width:160px;" onchange="this.form.submit()">
                <option value="">All Statuses</option>
                @foreach(['pending', 'confirmed', 'packed', 'shipped', 'delivered', 'cancelled'] as $st)
                    <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>
                @endforeach
            </select>
            <button type="submit" class="adm-btn adm-btn-light">Filter</button>
        </form>
    </div>

    <div class="adm-table-wrap">
        <table class="adm-table">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Payment</th>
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
                    <tr>
                        <td><strong>{{ $order->order_number }}</strong></td>
                        <td>{{ $order->customer_name }}<div style="font-size:11.5px;color:#64748b;">{{ $order->customer_phone }} • {{ $order->city }}</div></td>
                        <td>{{ $order->items_count }}</td>
                        <td><strong>₹ {{ number_format((float) $order->total_amount, 0) }}</strong></td>
                        <td>{{ strtoupper($order->payment_method) }} <span class="adm-badge {{ $order->payment_status === 'paid' ? 'badge-green' : 'badge-amber' }}">{{ $order->payment_status }}</span></td>
                        <td><span class="adm-badge {{ $badge }}">{{ $order->status }}</span></td>
                        <td>{{ $order->created_at->format('d M Y') }}</td>
                        <td>
                            <div style="display:flex;gap:6px;">
                                <a href="{{ route('admin.orders.show', $order) }}" class="adm-btn adm-btn-primary adm-btn-sm">View / Update</a>
                                <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" onsubmit="return confirm('Delete order?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" style="text-align:center;color:#64748b;padding:26px;">No orders found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:14px 20px;">{{ $orders->links() }}</div>
</div>
@endsection
