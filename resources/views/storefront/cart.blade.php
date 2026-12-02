@extends('layouts.storefront')

@section('title', 'My Bag — Pantaloons')

@section('content')
@php $currency = $siteSettings['currency_symbol'] ?? '₹'; @endphp

<div class="ptl-container" style="padding-bottom:50px;">
    <nav class="ptl-breadcrumb">
        <a href="{{ route('home') }}">Pantaloons</a>
        <span>/</span>
        <strong style="color:#111;">My Bag</strong>
    </nav>

    @if($cartItems->isEmpty())
        {{-- Pantaloons Signature Empty Bag State --}}
        <div style="text-align:center;padding:48px 20px 36px;max-width:520px;margin:0 auto;">
            <div style="width:130px;height:130px;margin:0 auto 20px;position:relative;display:flex;align-items:center;justify-content:center;">
                <svg viewBox="0 0 140 140" width="130" height="130">
                    <path d="M22,74 C16,38 45,14 78,18 C112,22 132,54 124,86 C116,118 82,130 50,122 C28,116 26,96 22,74 Z" fill="#fef3c0"/>
                    <rect x="44" y="48" width="52" height="58" rx="8" fill="#ffffff" stroke="#222" stroke-width="3"/>
                    <path d="M56,48 C56,34 84,34 84,48" fill="none" stroke="#222" stroke-width="3"/>
                    <circle cx="62" cy="70" r="2.5" fill="#222"/><circle cx="78" cy="70" r="2.5" fill="#222"/>
                    <path d="M63,84 Q70,78 77,84" fill="none" stroke="#222" stroke-width="2.5" stroke-linecap="round"/>
                    <path d="M98,42 C98,38 104,36 107,40 C110,36 116,38 116,42 C116,48 107,53 107,53 C107,53 98,48 98,42 Z" fill="#00b0b5"/>
                </svg>
            </div>
            <h1 style="font-family:var(--font-serif);font-size:26px;font-weight:500;margin:0 0 8px;">Oops! It’s empty in here.</h1>
            <p style="font-size:14px;color:#666;margin:0 0 24px;">Log in to view your bag or let’s find you your fashion fix.</p>
            <div style="display:flex;justify-content:center;gap:12px;flex-wrap:wrap;">
                <a href="{{ route('shop.index') }}" class="ptl-btn-pill ptl-btn-outline">EXPLORE</a>
                @guest
                    <button type="button" class="ptl-btn-pill" data-open-modal="ptlLoginModal">LOGIN</button>
                @endguest
            </div>
        </div>
    @else
        <div style="display:grid;grid-template-columns:1.35fr 0.85fr;gap:30px;align-items:start;margin-top:16px;" class="ptl-cart-grid">
            {{-- Bag Items --}}
            <div>
                <h1 style="font-family:var(--font-serif);font-size:26px;font-weight:500;margin:0 0 18px;">My Shopping Bag ({{ $cartItems->sum('quantity') }} items)</h1>

                @foreach($cartItems as $item)
                    <div style="display:flex;gap:16px;border:1px solid #eaeaea;border-radius:12px;padding:16px;margin-bottom:14px;background:#fff;">
                        <a href="{{ route('product.show', $item['slug']) }}" style="width:105px;height:142px;flex-shrink:0;border-radius:6px;overflow:hidden;background:#f5f5f5;">
                            <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" style="width:100%;height:100%;object-fit:cover;">
                        </a>
                        <div style="flex:1;min-width:0;">
                            <div style="display:flex;justify-content:space-between;gap:10px;">
                                <div>
                                    <div style="font-weight:700;font-size:13px;text-transform:uppercase;">{{ $item['brand'] }}</div>
                                    <a href="{{ route('product.show', $item['slug']) }}" style="font-size:14.5px;color:#333;display:block;margin:2px 0 6px;">{{ $item['name'] }}</a>
                                </div>
                                <form action="{{ route('cart.remove') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="key" value="{{ $item['key'] }}">
                                    <button type="submit" style="background:none;border:none;color:#888;cursor:pointer;font-size:18px;" title="Remove">&times;</button>
                                </form>
                            </div>

                            <div style="display:flex;gap:12px;font-size:12.5px;color:#555;margin-bottom:10px;">
                                <span style="background:#f5f5f5;padding:3px 10px;border-radius:999px;">Size: <strong>{{ $item['size'] }}</strong></span>
                                <span style="background:#f5f5f5;padding:3px 10px;border-radius:999px;">Color: <strong>{{ $item['color'] }}</strong></span>
                            </div>

                            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
                                <div class="ptl-card-price-row">
                                    <span class="ptl-price-now" style="font-size:16px;">{{ $currency }} {{ number_format($item['price'] * $item['quantity'], 0) }}</span>
                                    @if($item['mrp'] > $item['price'])
                                        <span class="ptl-price-mrp">{{ $currency }} {{ number_format($item['mrp'] * $item['quantity'], 0) }}</span>
                                    @endif
                                </div>

                                <div style="display:flex;align-items:center;gap:6px;">
                                    <form action="{{ route('cart.update') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="key" value="{{ $item['key'] }}">
                                        <input type="hidden" name="quantity" value="{{ $item['quantity'] - 1 }}">
                                        <button type="submit" style="width:28px;height:28px;border:1px solid #d5d5d5;background:#fff;border-radius:50%;cursor:pointer;">−</button>
                                    </form>
                                    <span style="min-width:24px;text-align:center;font-weight:700;">{{ $item['quantity'] }}</span>
                                    <form action="{{ route('cart.update') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="key" value="{{ $item['key'] }}">
                                        <input type="hidden" name="quantity" value="{{ $item['quantity'] + 1 }}">
                                        <button type="submit" style="width:28px;height:28px;border:1px solid #d5d5d5;background:#fff;border-radius:50%;cursor:pointer;">+</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Order Summary + Coupons --}}
            <div style="border:1px solid #e6e6e6;border-radius:14px;padding:22px;background:#ffffff;position:sticky;top:88px;">
                <h3 style="font-family:var(--font-serif);font-size:20px;margin:0 0 14px;">Apply Coupon</h3>
                <form action="{{ route('cart.coupon') }}" method="POST" style="display:flex;gap:8px;margin-bottom:10px;">
                    @csrf
                    <input type="text" name="code" value="{{ $coupon?->code }}" placeholder="Enter coupon e.g. PTEXTRA1000"
                           style="flex:1;border:1px solid #d5d5d5;border-radius:999px;padding:8px 14px;font-size:13px;text-transform:uppercase;outline:none;">
                    <button type="submit" class="ptl-btn-pill" style="padding:8px 18px;font-size:11.5px;">APPLY</button>
                </form>

                @if($coupons->isNotEmpty())
                    <div style="display:flex;gap:6px;flex-wrap:wrap;margin-bottom:18px;">
                        @foreach($coupons as $c)
                            <span style="font-size:11px;background:var(--ptl-teal-tint);color:var(--ptl-teal-dark);padding:4px 10px;border-radius:999px;font-weight:600;">
                                {{ $c->code }} ({{ $c->title }})
                            </span>
                        @endforeach
                    </div>
                @endif

                <h3 style="font-family:var(--font-serif);font-size:20px;margin:0 0 12px;padding-top:14px;border-top:1px solid #eeeeee;">Order Summary</h3>
                <div style="display:flex;flex-direction:column;gap:10px;font-size:13.5px;">
                    <div style="display:flex;justify-content:space-between;"><span>Total MRP</span><span>{{ $currency }} {{ number_format($mrpTotal, 0) }}</span></div>
                    <div style="display:flex;justify-content:space-between;color:#0c6b58;"><span>Bag Discount</span><span>− {{ $currency }} {{ number_format($bagSavings, 0) }}</span></div>
                    @if($couponDiscount > 0)
                        <div style="display:flex;justify-content:space-between;color:#0c6b58;"><span>Coupon ({{ $coupon->code }})</span><span>− {{ $currency }} {{ number_format($couponDiscount, 0) }}</span></div>
                    @endif
                    <div style="display:flex;justify-content:space-between;">
                        <span>Shipping</span>
                        <span style="color:{{ $shipping == 0 ? '#0c6b58' : '#111' }};font-weight:600;">
                            {{ $shipping == 0 ? 'FREE' : $currency.' '.number_format($shipping, 0) }}
                        </span>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:17px;font-weight:700;padding-top:12px;border-top:1px solid #eeeeee;">
                        <span>Grand Total</span>
                        <span>{{ $currency }} {{ number_format($grandTotal, 0) }}</span>
                    </div>
                </div>

                <a href="{{ route('checkout.index') }}" class="ptl-btn-pill" style="width:100%;margin-top:20px;padding:13px;">
                    PROCEED TO CHECKOUT
                </a>
                <a href="{{ route('shop.index') }}" class="ptl-btn-pill ptl-btn-outline" style="width:100%;margin-top:10px;padding:10px;">
                    CONTINUE SHOPPING
                </a>
            </div>
        </div>
    @endif

    {{-- Styles Recommended For You --}}
    @if($recommended->isNotEmpty())
        <section class="ptl-section" style="margin-top:26px;">
            <div class="ptl-section-head">
                <h2 class="ptl-section-title">STYLES RECOMMENDED FOR YOU</h2>
            </div>
            <div class="ptl-hscroll">
                @foreach($recommended as $rec)
                    @include('storefront.partials.product-card', ['product' => $rec])
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection

@push('styles')
<style>
@media (max-width: 860px) {
    .ptl-cart-grid { grid-template-columns: 1fr !important; }
}
</style>
@endpush
