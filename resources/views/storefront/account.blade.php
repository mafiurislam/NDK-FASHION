@extends('layouts.storefront')

@section('title', 'My Account — Pantaloons')

@section('content')
@php $currency = $siteSettings['currency_symbol'] ?? '₹'; @endphp

<div class="ptl-container" style="padding:24px 24px 60px;">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:14px;border-bottom:1px solid #ececec;padding-bottom:18px;margin-bottom:24px;">
        <div>
            <h1 style="font-family:var(--font-serif);font-size:28px;font-weight:500;margin:0;">Hello, {{ $user->name }}</h1>
            <p style="font-size:13px;color:#666;margin:4px 0 0;">Phone: {{ $user->phone ?: 'N/A' }} • Email: {{ $user->email }}</p>
        </div>
        <div style="display:flex;gap:10px;">
            <a href="{{ route('wishlist.index') }}" class="ptl-btn-pill ptl-btn-outline" style="padding:8px 18px;font-size:12px;">MY WISHLIST</a>
            <form action="{{ route('customer.logout') }}" method="POST">
                @csrf
                <button type="submit" class="ptl-btn-pill" style="padding:8px 18px;font-size:12px;">LOGOUT</button>
            </form>
        </div>
    </div>

    <h2 style="font-family:var(--font-serif);font-size:22px;margin:0 0 16px;">My Orders ({{ $orders->count() }})</h2>
    @forelse($orders as $order)
        <div style="border:1px solid #e6e6e6;border-radius:12px;padding:18px;margin-bottom:14px;background:#fff;">
            <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:10px;border-bottom:1px solid #f0f0f0;padding-bottom:10px;margin-bottom:10px;">
                <div><strong>Order #{{ $order->order_number }}</strong> • {{ $order->created_at->format('d M Y') }}</div>
                <div style="display:flex;gap:10px;align-items:center;">
                    <span style="background:var(--ptl-teal-tint);color:var(--ptl-teal-dark);padding:3px 12px;border-radius:999px;font-size:12px;font-weight:700;text-transform:uppercase;">{{ $order->status }}</span>
                    <strong>{{ $currency }} {{ number_format((float) $order->total_amount, 0) }}</strong>
                </div>
            </div>
            @foreach($order->items as $item)
                <div style="font-size:13px;color:#444;padding:4px 0;">
                    {{ $item->brand_name }} — {{ $item->product_name }} (Size {{ $item->size }} × {{ $item->quantity }})
                </div>
            @endforeach
        </div>
    @empty
        <div style="background:#fafafa;border-radius:12px;padding:34px;text-align:center;">
            <p style="color:#666;margin:0 0 14px;">You haven't placed any orders yet.</p>
            <a href="{{ route('shop.index') }}" class="ptl-btn-pill">START SHOPPING</a>
        </div>
    @endforelse
</div>
@endsection
