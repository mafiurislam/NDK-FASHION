@extends('layouts.storefront')

@section('title', 'Pantaloons Greencard — Loyalty Program')

@section('content')
<div class="ptl-container" style="padding:36px 24px 70px;max-width:960px;">
    <div style="background:linear-gradient(135deg,#006c70 0%,#00b0b5 100%);color:#fff;border-radius:20px;padding:42px 34px;display:grid;grid-template-columns:1.2fr 0.8fr;gap:28px;align-items:center;">
        <div>
            <span style="background:var(--ptl-yellow);color:#111;padding:4px 12px;border-radius:999px;font-size:11px;font-weight:700;letter-spacing:1.2px;">LOYALTY CLUB</span>
            <h1 style="font-family:var(--font-serif);font-size:34px;font-weight:500;margin:12px 0 10px;">Pantaloons Greencard</h1>
            <p style="font-size:15px;opacity:0.95;margin:0 0 22px;">Join 25+ million Greencard members enjoying extended 90-day returns, instant points on every bill, free alterations &amp; birthday month discounts.</p>
            <button type="button" class="ptl-btn-pill" style="background:#fff;color:var(--ptl-teal);border-color:#fff;" data-open-modal="ptlLoginModal">JOIN GREENCARD FREE</button>
        </div>
        <div style="text-align:center;">
            <img src="{{ \App\Support\MediaUrl::resolve($siteSettings['greencard_image'] ?? 'https://imagescdn.pantaloons.com/img/app/brands/pantaloons/greencard/greencard.png?q=75&auto=format') }}"
                 alt="Greencard" style="max-width:260px;margin:0 auto;filter:drop-shadow(0 16px 28px rgba(0,0,0,0.3));">
        </div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:18px;margin-top:32px;">
        @foreach([
            ['1 Star Member', 'Free enrollment on your first purchase + earn points on every order.'],
            ['3 Star Member', 'Priority checkout, birthday month flat 10% OFF & exclusive previews.'],
            ['5 Star Member', 'Free shipping on all orders, 60-day returns & complimentary alterations.'],
            ['7 Star Member', '90-day extended return window, personal stylist & VIP sale access.'],
        ] as [$tier, $desc])
            <div style="border:1px solid #e6e6e6;border-radius:14px;padding:22px;background:#fff;">
                <div style="color:var(--ptl-teal);font-weight:700;font-size:15px;margin-bottom:6px;">★ {{ $tier }}</div>
                <p style="font-size:13px;color:#555;margin:0;">{{ $desc }}</p>
            </div>
        @endforeach
    </div>
</div>
@endsection
