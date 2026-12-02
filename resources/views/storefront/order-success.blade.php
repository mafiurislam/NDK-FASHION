@extends('layouts.storefront')

@section('title', 'Order Confirmed — Pantaloons')

@section('content')
@php $currency = $siteSettings['currency_symbol'] ?? '₹'; @endphp

<div class="ptl-container" style="padding:48px 24px 70px;max-width:760px;">
    <div style="border:1px solid #e6e6e6;border-radius:18px;padding:38px 30px;text-align:center;background:#ffffff;box-shadow:0 12px 36px rgba(0,0,0,0.05);">
        <div style="width:68px;height:68px;border-radius:50%;background:var(--ptl-teal-tint);color:var(--ptl-teal);font-size:32px;display:inline-flex;align-items:center;justify-content:center;margin-bottom:14px;">✓</div>
        <h1 style="font-family:var(--font-serif);font-size:30px;font-weight:500;margin:0 0 8px;">Thank You for Shopping with Pantaloons!</h1>
        <p style="color:#666;margin:0 0 18px;">Your order <strong>{{ $order->order_number }}</strong> has been confirmed and is being prepared.</p>

        <div style="background:#fafafa;border-radius:12px;padding:18px;text-align:left;margin:22px 0;">
            <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:10px;font-size:13px;padding-bottom:12px;border-bottom:1px solid #eaeaea;">
                <div><strong>Delivering to:</strong> {{ $order->customer_name }}, {{ $order->city }} ({{ $order->pincode }})</div>
                <div><strong>Payment:</strong> {{ strtoupper($order->payment_method) }}</div>
                <div><strong>Total Paid:</strong> {{ $currency }} {{ number_format((float) $order->total_amount, 0) }}</div>
            </div>
            @foreach($order->items as $item)
                <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid #f0f0f0;font-size:13px;">
                    <div><strong>{{ $item->brand_name }}</strong> — {{ $item->product_name }} (Size {{ $item->size }} × {{ $item->quantity }})</div>
                    <div style="font-weight:700;">{{ $currency }} {{ number_format((float) $item->line_total, 0) }}</div>
                </div>
            @endforeach
        </div>

        <div style="display:flex;justify-content:center;gap:12px;flex-wrap:wrap;">
            <a href="{{ route('pages.track', ['order_number' => $order->order_number]) }}" class="ptl-btn-pill">TRACK ORDER</a>
            <a href="{{ route('home') }}" class="ptl-btn-pill ptl-btn-outline">CONTINUE SHOPPING</a>
        </div>
    </div>
</div>
@endsection
