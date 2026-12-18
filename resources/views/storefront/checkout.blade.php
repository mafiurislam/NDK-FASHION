@extends('layouts.storefront')

@section('title', 'Secure Checkout — '.($siteSettings['site_name'] ?? 'Pantaloons'))

@section('content')
@php
    $currency = $siteSettings['currency_symbol'] ?? '₹';
    $phonepeEnabled = ($settings['phonepe_enabled'] ?? '1') === '1';
    $codEnabled = ($settings['cod_enabled'] ?? '1') === '1';
    $cardNetEnabled = ($settings['card_netbanking_enabled'] ?? '1') === '1';
    $expressEnabled = ($settings['express_shipping_enabled'] ?? '1') === '1';
    $pickupEnabled = ($settings['store_pickup_enabled'] ?? '1') === '1';
    $expressFee = (float) ($settings['express_shipping_fee'] ?? 149);
    $codFee = (float) ($settings['cod_extra_fee'] ?? 0);

    $defaultPayment = $razorpayActive ? 'razorpay' : ($codEnabled ? 'cod' : ($phonepeEnabled ? 'upi' : 'card'));
@endphp

<div class="ptl-container" style="padding:20px 24px 60px;">
    <nav class="ptl-breadcrumb">
        <a href="{{ route('home') }}">{{ $siteSettings['site_name'] ?? 'Pantaloons' }}</a> <span>/</span>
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

    <div id="checkoutErrorBox" class="ptl-alert ptl-alert-error" style="display:none;"></div>

    <form action="{{ route('checkout.store') }}" method="POST" id="ptlCheckoutForm">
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

                {{-- 2. Delivery Method --}}
                <h3 style="font-family:var(--font-serif);font-size:20px;margin:26px 0 14px;padding-top:18px;border-top:1px solid #eeeeee;">2. Delivery Method</h3>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:12px;">
                    <label style="border:1.5px solid #e0e0e0;border-radius:10px;padding:12px;cursor:pointer;display:flex;gap:10px;align-items:flex-start;">
                        <input type="radio" name="delivery_method" value="standard" data-fee="{{ $summary['shipping'] }}" checked style="margin-top:3px;">
                        <div>
                            <div style="font-weight:700;font-size:13.5px;">Standard Delivery</div>
                            <div style="font-size:12px;color:#666;">{{ $settings['estimated_delivery_days'] ?? '3-5 Business Days' }} • {{ $summary['shipping'] == 0 ? 'FREE' : $currency.number_format($summary['shipping'], 0) }}</div>
                        </div>
                    </label>
                    @if($expressEnabled)
                        <label style="border:1.5px solid #e0e0e0;border-radius:10px;padding:12px;cursor:pointer;display:flex;gap:10px;align-items:flex-start;">
                            <input type="radio" name="delivery_method" value="express" data-fee="{{ $expressFee }}" style="margin-top:3px;">
                            <div>
                                <div style="font-weight:700;font-size:13.5px;">Express Courier</div>
                                <div style="font-size:12px;color:#666;">Priority 1-2 Days • {{ $currency }}{{ number_format($expressFee, 0) }}</div>
                            </div>
                        </label>
                    @endif
                    @if($pickupEnabled)
                        <label style="border:1.5px solid #e0e0e0;border-radius:10px;padding:12px;cursor:pointer;display:flex;gap:10px;align-items:flex-start;">
                            <input type="radio" name="delivery_method" value="pickup" data-fee="0" style="margin-top:3px;">
                            <div>
                                <div style="font-weight:700;font-size:13.5px;">Instore Pickup</div>
                                <div style="font-size:12px;color:#666;">Collect from store • FREE</div>
                            </div>
                        </label>
                    @endif
                </div>

                {{-- 3. Payment Method --}}
                <h3 style="font-family:var(--font-serif);font-size:20px;margin:26px 0 14px;padding-top:18px;border-top:1px solid #eeeeee;">3. Payment Method</h3>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                    @if($razorpayActive)
                        <label style="border:1.5px solid #00b0b5;background:#f0fdfa;border-radius:10px;padding:14px;cursor:pointer;display:flex;gap:10px;align-items:flex-start;">
                            <input type="radio" name="payment_method" value="razorpay" @checked(old('payment_method', $defaultPayment) === 'razorpay') style="margin-top:3px;">
                            <div>
                                <div style="font-weight:700;font-size:13.5px;">Razorpay Secure Pay</div>
                                <div style="font-size:12px;color:#0f766e;">UPI, Cards, NetBanking &amp; Wallets</div>
                            </div>
                        </label>
                    @endif

                    @if($phonepeEnabled)
                        <label style="border:1.5px solid #e0e0e0;border-radius:10px;padding:14px;cursor:pointer;display:flex;gap:10px;align-items:flex-start;">
                            <input type="radio" name="payment_method" value="upi" @checked(old('payment_method', $defaultPayment) === 'upi') style="margin-top:3px;">
                            <div>
                                <div style="font-weight:700;font-size:13.5px;">PhonePe / UPI Direct</div>
                                <div style="font-size:12px;color:#666;">Instant zero-fee UPI transfer</div>
                            </div>
                        </label>
                    @endif

                    @if($codEnabled)
                        <label style="border:1.5px solid #e0e0e0;border-radius:10px;padding:14px;cursor:pointer;display:flex;gap:10px;align-items:flex-start;">
                            <input type="radio" name="payment_method" value="cod" @checked(old('payment_method', $defaultPayment) === 'cod') style="margin-top:3px;">
                            <div>
                                <div style="font-weight:700;font-size:13.5px;">Cash on Delivery (COD)</div>
                                <div style="font-size:12px;color:#666;">Pay at your doorstep{{ $codFee > 0 ? ' (+'.$currency.number_format($codFee, 0).')' : '' }}</div>
                            </div>
                        </label>
                    @endif

                    @if($cardNetEnabled && !$razorpayActive)
                        <label style="border:1.5px solid #e0e0e0;border-radius:10px;padding:14px;cursor:pointer;display:flex;gap:10px;align-items:flex-start;">
                            <input type="radio" name="payment_method" value="card" @checked(old('payment_method', $defaultPayment) === 'card') style="margin-top:3px;">
                            <div>
                                <div style="font-weight:700;font-size:13.5px;">Credit / Debit Card</div>
                                <div style="font-size:12px;color:#666;">Visa, Mastercard, RuPay</div>
                            </div>
                        </label>
                        <label style="border:1.5px solid #e0e0e0;border-radius:10px;padding:14px;cursor:pointer;display:flex;gap:10px;align-items:flex-start;">
                            <input type="radio" name="payment_method" value="netbanking" @checked(old('payment_method', $defaultPayment) === 'netbanking') style="margin-top:3px;">
                            <div>
                                <div style="font-weight:700;font-size:13.5px;">Net Banking</div>
                                <div style="font-size:12px;color:#666;">All major Indian banks</div>
                            </div>
                        </label>
                    @endif
                </div>

                @if($phonepeEnabled)
                    <div id="ptlPhonePeBox" style="display:none;margin-top:14px;padding:14px 16px;border-radius:10px;background:#f5f3ff;border:1px solid #ddd6fe;font-size:13px;">
                        <div style="font-weight:700;color:#5b21b6;margin-bottom:6px;">PhonePe / UPI Payment Details</div>
                        @if(!empty($settings['phonepe_number']))
                            <div><strong>PhonePe Number:</strong> {{ $settings['phonepe_number'] }}</div>
                        @endif
                        @if(!empty($settings['upi_id']))
                            <div><strong>UPI ID:</strong> {{ $settings['upi_id'] }} ({{ $settings['upi_merchant_name'] ?? 'Store' }})</div>
                        @endif
                        <div style="margin-top:10px;">
                            <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Transaction / UTR Reference (Optional)</label>
                            <input type="text" name="payment_reference" value="{{ old('payment_reference') }}" placeholder="Enter 12-digit UTR / Ref ID after payment"
                                   style="width:100%;border:1px solid #c4b5fd;border-radius:8px;padding:8px 10px;">
                        </div>
                    </div>
                @endif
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
                    <div style="display:flex;justify-content:space-between;"><span>Shipping</span><span id="ptlCheckoutShipping">{{ $summary['shipping'] == 0 ? 'FREE' : $currency.' '.number_format($summary['shipping'], 0) }}</span></div>
                    <div style="display:flex;justify-content:space-between;font-size:18px;font-weight:700;padding-top:10px;border-top:1px solid #eeeeee;">
                        <span>Payable Amount</span>
                        <span id="ptlCheckoutTotal">{{ $currency }} {{ number_format($summary['grand_total'], 0) }}</span>
                    </div>
                </div>

                <button type="submit" id="ptlPlaceOrderBtn" class="ptl-btn-pill" style="width:100%;margin-top:20px;padding:13px;">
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

@push('scripts')
@if($razorpayActive)
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
@endif
<script>
(function () {
    const form = document.getElementById('ptlCheckoutForm');
    if (!form) return;

    const currency = @json($currency);
    const baseNet = {{ max(0, (float)$summary['subtotal'] - (float)$summary['coupon_discount']) }};
    const codExtraFee = {{ $codFee }};

    function refreshTotals() {
        const del = form.querySelector('input[name="delivery_method"]:checked');
        const pay = form.querySelector('input[name="payment_method"]:checked');
        const shipFee = del ? parseFloat(del.dataset.fee || '0') : 0;
        const extraCod = (pay && pay.value === 'cod') ? codExtraFee : 0;
        const grand = Math.max(0, baseNet + shipFee + extraCod);

        const shipEl = document.getElementById('ptlCheckoutShipping');
        const totalEl = document.getElementById('ptlCheckoutTotal');
        if (shipEl) shipEl.textContent = shipFee === 0 ? 'FREE' : `${currency} ${Math.round(shipFee).toLocaleString('en-IN')}`;
        if (totalEl) totalEl.textContent = `${currency} ${Math.round(grand).toLocaleString('en-IN')}`;

        const phonepeBox = document.getElementById('ptlPhonePeBox');
        if (phonepeBox) phonepeBox.style.display = (pay && pay.value === 'upi') ? 'block' : 'none';
    }

    form.querySelectorAll('input[name="delivery_method"], input[name="payment_method"]').forEach(el => {
        el.addEventListener('change', refreshTotals);
    });
    refreshTotals();

    @if($razorpayActive)
    form.addEventListener('submit', function (e) {
        const selected = form.querySelector('input[name="payment_method"]:checked');
        if (!selected || selected.value !== 'razorpay') {
            return;
        }
        e.preventDefault();

        const btn = document.getElementById('ptlPlaceOrderBtn');
        const errBox = document.getElementById('checkoutErrorBox');
        if (errBox) errBox.style.display = 'none';
        if (btn) { btn.disabled = true; btn.textContent = 'INITIALIZING RAZORPAY...'; }

        fetch(form.action, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: new FormData(form)
        })
        .then(r => r.json())
        .then(data => {
            if (!data.ok) {
                throw new Error(data.message || 'Unable to start Razorpay checkout.');
            }
            if (!data.razorpay) {
                window.location.href = data.redirect_url;
                return;
            }
            if (typeof Razorpay === 'undefined') {
                throw new Error('Razorpay checkout script failed to load. Check internet connection.');
            }

            const options = {
                key: data.key_id,
                amount: data.amount,
                currency: data.currency || 'INR',
                name: data.name || 'Store Checkout',
                description: data.description || data.order_number,
                order_id: data.razorpay_order_id || undefined,
                prefill: {
                    name: data.customer_name,
                    email: data.customer_email,
                    contact: data.customer_phone
                },
                handler: function (response) {
                    fetch(data.verify_url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({
                            order_number: data.order_number,
                            razorpay_payment_id: response.razorpay_payment_id,
                            razorpay_order_id: response.razorpay_order_id || null,
                            razorpay_signature: response.razorpay_signature || null
                        })
                    })
                    .then(r => r.json())
                    .then(v => {
                        if (v.ok && v.redirect_url) {
                            window.location.href = v.redirect_url;
                        } else {
                            throw new Error(v.message || 'Payment verification failed.');
                        }
                    })
                    .catch(err => {
                        if (errBox) { errBox.textContent = err.message; errBox.style.display = 'block'; }
                        if (btn) { btn.disabled = false; btn.textContent = 'PLACE ORDER'; }
                    });
                },
                modal: {
                    ondismiss: function () {
                        if (btn) { btn.disabled = false; btn.textContent = 'PLACE ORDER'; }
                    }
                }
            };
            const rzp = new Razorpay(options);
            rzp.open();
        })
        .catch(err => {
            if (errBox) { errBox.textContent = err.message; errBox.style.display = 'block'; }
            if (btn) { btn.disabled = false; btn.textContent = 'PLACE ORDER'; }
        });
    });
    @endif
})();
</script>
@endpush
