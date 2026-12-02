@extends('layouts.storefront')

@section('title', 'Pantaloons E-Gift Card')

@section('content')
<div class="ptl-container" style="padding:36px 24px 70px;max-width:960px;">
    <div style="background:linear-gradient(135deg,#1d262b 0%,#49565e 100%);color:#fff;border-radius:20px;padding:42px 34px;display:grid;grid-template-columns:1.2fr 0.8fr;gap:28px;align-items:center;">
        <div>
            <span style="background:var(--ptl-yellow);color:#111;padding:4px 12px;border-radius:999px;font-size:11px;font-weight:700;letter-spacing:1.2px;">GIFTING MADE EASY</span>
            <h1 style="font-family:var(--font-serif);font-size:34px;font-weight:500;margin:12px 0 10px;">Pantaloons E-Gift Card</h1>
            <p style="font-size:15px;opacity:0.92;margin:0 0 22px;">Instant delivery via email &amp; WhatsApp. Valid for 365 days across Pantaloons online &amp; 400+ retail stores.</p>
            <a href="{{ route('shop.index') }}" class="ptl-btn-pill">EXPLORE GIFT STORE</a>
        </div>
        <div style="text-align:center;">
            <img src="{{ \App\Support\MediaUrl::resolve($siteSettings['giftcard_image'] ?? 'https://imagescdn.pantaloons.com/img/app/brands/pantaloons/giftcard-v3.png?q=75&auto=format&width=348&height=226') }}"
                 alt="Gift Card" style="max-width:270px;margin:0 auto;filter:drop-shadow(0 16px 28px rgba(0,0,0,0.35));">
        </div>
    </div>
</div>
@endsection
