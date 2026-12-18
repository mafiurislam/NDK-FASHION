@extends('layouts.storefront')

@section('title', 'Track Order — Pantaloons')

@section('content')
@php $currency = $siteSettings['currency_symbol'] ?? '₹'; @endphp

<div class="ptl-container" style="padding:28px 24px 70px;max-width:740px;">
    <h1 style="font-family:var(--font-serif);font-size:30px;font-weight:500;margin:0 0 8px;">Track Your Pantaloons Order</h1>
    <p style="color:#666;margin:0 0 22px;">Enter your Order Number (e.g. <strong>PTL-2026-1001</strong>) or registered mobile number.</p>

    <form method="GET" action="{{ route('pages.track') }}" style="display:flex;gap:10px;margin-bottom:28px;">
        <input type="text" name="order_number" value="{{ $orderNumber }}" required placeholder="Enter Order ID or Mobile Number"
               style="flex:1;border:1px solid #d5d5d5;border-radius:999px;padding:11px 18px;font-size:14px;outline:none;">
        <button type="submit" class="ptl-btn-pill">TRACK</button>
    </form>

    @if($searched)
        @if($order)
            @php
                $steps = ['pending', 'confirmed', 'packed', 'shipped', 'delivered'];
                $currentIdx = array_search($order->status, $steps, true);
            @endphp
            <div style="border:1px solid #e6e6e6;border-radius:16px;padding:26px;background:#fff;">
                <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:20px;">
                    <div>
                        <div style="font-size:12px;color:#777;">ORDER NUMBER</div>
                        <div style="font-size:20px;font-weight:700;">{{ $order->order_number }}</div>
                    </div>
                    <div style="text-align:right;">
                        <div style="font-size:12px;color:#777;">STATUS</div>
                        <span style="background:var(--ptl-teal);color:#fff;padding:4px 14px;border-radius:999px;font-size:12px;font-weight:700;text-transform:uppercase;">{{ $order->status }}</span>
                    </div>
                </div>

                @if($order->status !== 'cancelled')
                    <div style="display:grid;grid-template-columns:repeat(5,1fr);gap:8px;margin:22px 0;text-align:center;">
                        @foreach($steps as $idx => $st)
                            @php $done = $currentIdx !== false && $idx <= $currentIdx; @endphp
                            <div>
                                <div style="height:6px;border-radius:999px;background:{{ $done ? 'var(--ptl-teal)' : '#e5e5e5' }};margin-bottom:6px;"></div>
                                <div style="font-size:11.5px;font-weight:{{ $done ? '700' : '500' }};color:{{ $done ? 'var(--ptl-teal-dark)' : '#888' }};text-transform:capitalize;">{{ $st }}</div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div style="border-top:1px solid #eee;padding-top:14px;font-size:13.5px;line-height:1.7;">
                    <strong>Recipient:</strong> {{ $order->customer_name }} — {{ $order->shipping_address }}, {{ $order->city }} ({{ $order->pincode }})<br>
                    <strong>Total Amount:</strong> {{ $currency }} {{ number_format((float) $order->total_amount, 0) }} ({{ strtoupper($order->payment_method) }})<br>
                    @if($order->courier_provider || $order->awb_code)
                        <strong>Courier / AWB:</strong> {{ $order->courier_provider ?: 'Shiprocket' }} {{ $order->awb_code ? '• AWB '.$order->awb_code : '' }}
                        @if($order->tracking_url)
                            — <a href="{{ $order->tracking_url }}" target="_blank" style="color:var(--ptl-teal-dark);font-weight:700;text-decoration:underline;">Live Courier Tracking ↗</a>
                        @endif
                    @endif
                </div>
            </div>
        @else
            <div class="ptl-alert ptl-alert-error">No order found matching "{{ $orderNumber }}". Please check your Order ID and try again.</div>
        @endif
    @endif
</div>
@endsection
