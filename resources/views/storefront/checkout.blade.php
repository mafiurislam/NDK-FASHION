@extends('layouts.storefront')

@section('title', 'Secure Checkout — Pantaloons')

@section('content')
@php $currency = $siteSettings['currency_symbol'] ?? '₹'; @endphp

<div class="ptl-container" style="padding:20px 24px 60px;">
    <nav class="ptl-breadcrumb">
        <a href="{{ route('home') }}">Pantaloons</a> <span>/</span>
        <a href="{{ route('cart.index') }}">My Bag</a> <span>/</span>
        <strong style="color:#111;">Checkout</strong>
    </nav>

    <h1 style="font-family:var(--font-serif);font-size:28px;font-weight:500;margin:8px 0 22px;">Secure Checkout</h1>

    @if($errors->any())
        <div class="ptl-alert ptl-alert-error">
            @foreach($errors->all() as $err)
                <div>• {{ $err }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf
        <div style="display:grid;grid-template-columns:1.3fr 0.85fr;gap:30px;align-items:start;" class="ptl-checkout-grid">
            <div style="border:1px solid #e6e6e6;border-radius:14px;padding:26px;background:#fff;">
                <h3 style="font-family:var(--font-serif);font-size:20px;margin:0 0 16px;">1. Delivery Address</h3>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                    <div>
                        <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:5px;">Full Name *</label>
                        <input type="text" name="customer_name" required value="{{ old('customer_name', $user?->name) }}"
                               style="width:100%;border:1px solid #d5d5d5;border-radius:8px;padding:10px 12px;">
                    </div>
                    <div>
                        <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:5px;">Mobile Number *</label>
                        <input type="tel" name="customer_phone" required value="{{ old('customer_phone', $user?->phone) }}"
                               style="width:100%;border:1px solid #d5d5d5;border-radius:8px;padding:10px 12px;">
                    </div>
                </div>

                <div style="margin-top:14px;">
                    <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:5px;">Email Address *</label>
                    <input type="email" name="customer_email" required value="{{ old('customer_email', $user?->email) }}"
                           style="width:100%;border:1px solid #d5d5d5;border-radius:8px;padding:10px 12px;">
                </div>

                <div style="margin-top:14px;">
                    <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:5px;">Street Address / House / Landmark *</label>
                    <textarea name="shipping_address" rows="2" required style="width:100%;border:1px solid #d5d5d5;border-radius:8px;padding:10px 12px;">{{ old('shipping_address') }}</textarea>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:14px;margin-top:14px;">
                    <div>
                        <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:5px;">City *</label>
                        <input type="text" name="city" required value="{{ old('city') }}"
                               style="width:100%;border:1px solid #d5d5d5;border-radius:8px;padding:10px 12px;">
                    </div>
                    <div>
                        <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:5px;">State *</label>
                        <input type="text" name="state" required value="{{ old('state') }}"
                               style="width:100%;border:1px solid #d5d5d5;border-radius:8px;padding:10px 12px;">
                    </div>
                    <div>
                        <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:5px;">Pincode *</label>
                        <input type="text" name="pincode" required maxlength="10" value="{{ old('pincode') }}"
                               style="width:100%;border:1px solid #d5d5d5;border-radius:8px;padding:10px 12px;">
                    </div>
                </div>

                <h3 style="font-family:var(--font-serif);font-size:20px;margin:26px 0 14px;padding-top:18px;border-top:1px solid #eeeeee;">2. Payment Method</h3>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                    @foreach([
                        'cod' => ['Cash on Delivery (COD)', 'Pay at your doorstep'],
                        'upi' => ['UPI / GPay / PhonePe', 'Instant zero-fee payment'],
                        'card' => ['Credit / Debit Card', 'Visa, Mastercard, RuPay'],
                        'netbanking' => ['Net Banking', 'All major Indian banks'],
                    ] as $val => [$label, $sub])
                        <label style="border:1.5px solid #e0e0e0;border-radius:10px;padding:14px;cursor:pointer;display:flex;gap:10px;align-items:flex-start;">
                            <input type="radio" name="payment_method" value="{{ $val }}" @checked(old('payment_method', 'cod') === $val) style="margin-top:3px;">
                            <div>
                                <div style="font-weight:700;font-size:13.5px;">{{ $label }}</div>
                                <div style="font-size:12px;color:#666;">{{ $sub }}</div>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <div style="border:1px solid #e6e6e6;border-radius:14px;padding:22px;background:#ffffff;">
                <h3 style="font-family:var(--font-serif);font-size:20px;margin:0 0 14px;">Order Summary</h3>
                <div style="display:flex;flex-direction:column;gap:12px;margin-bottom:16px;">
                    @foreach($summary['items'] as $item)
                        <div style="display:flex;gap:12px;align-items:center;">
                            <img src="{{ $item['image'] }}" alt="" style="width:52px;height:68px;object-fit:cover;border-radius:6px;">
                            <div style="flex:1;min-width:0;">
                                <div style="font-size:12px;font-weight:700;">{{ $item['brand'] }}</div>
                                <div style="font-size:12.5px;color:#555;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $item['name'] }}</div>
                                <div style="font-size:11.5px;color:#777;">Size: {{ $item['size'] }} × {{ $item['quantity'] }}</div>
                            </div>
                            <div style="font-weight:700;font-size:13.5px;">{{ $currency }} {{ number_format($item['price'] * $item['quantity'], 0) }}</div>
                        </div>
                    @endforeach
                </div>

                <div style="border-top:1px solid #eeeeee;padding-top:12px;display:flex;flex-direction:column;gap:8px;font-size:13.5px;">
                    <div style="display:flex;justify-content:space-between;"><span>Subtotal</span><span>{{ $currency }} {{ number_format($summary['subtotal'], 0) }}</span></div>
                    @if($summary['coupon_discount'] > 0)
                        <div style="display:flex;justify-content:space-between;color:#0c6b58;"><span>Coupon Discount</span><span>− {{ $currency }} {{ number_format($summary['coupon_discount'], 0) }}</span></div>
                    @endif
                    <div style="display:flex;justify-content:space-between;"><span>Shipping</span><span>{{ $summary['shipping'] == 0 ? 'FREE' : $currency.' '.number_format($summary['shipping'], 0) }}</span></div>
                    <div style="display:flex;justify-content:space-between;font-size:18px;font-weight:700;padding-top:10px;border-top:1px solid #eeeeee;">
                        <span>Payable Amount</span>
                        <span>{{ $currency }} {{ number_format($summary['grand_total'], 0) }}</span>
                    </div>
                </div>

                <button type="submit" class="ptl-btn-pill" style="width:100%;margin-top:20px;padding:13px;">
                    PLACE ORDER
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('styles')
<style>
@media (max-width: 860px) {
    .ptl-checkout-grid { grid-template-columns: 1fr !important; }
}
</style>
@endpush
