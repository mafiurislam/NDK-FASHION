@extends('layouts.storefront')

@section('title', ($product->brand?->name ? $product->brand->name.' ' : '').$product->name.' — Pantaloons')

@section('content')
@php
    $currency = $siteSettings['currency_symbol'] ?? '₹';
    $isWished = in_array($product->id, $wishlistIds ?? [], true);
    $images = $product->all_images;
    if (count($images) < 2) {
        $images[] = $product->image_url;
    }
    $sizes = $product->sizes ?: ['XS', 'S', 'M', 'L', 'XL'];
@endphp

<div class="ptl-container ptl-pdp-page">
    {{-- Breadcrumb --}}
    <nav class="ptl-breadcrumb ptl-pdp-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        @if($product->category?->parent)
            <span>/</span>
            <a href="{{ route('category.show', $product->category->parent->slug) }}">{{ $product->category->parent->name }}</a>
        @endif
        @if($product->category)
            <span>/</span>
            <a href="{{ route('category.show', $product->category->slug) }}">{{ $product->category->name }}</a>
        @endif
        <span>/</span>
        <span class="ptl-crumb-current">{{ $product->name }}</span>
    </nav>

    <div class="ptl-pdp-layout">
        {{-- Left Column: Desktop 2-Col Portrait Grid | Mobile Swipeable Peeking Gallery + Thumbnails (Video 01:15-01:26 & 01:40-01:49) --}}
        <div class="ptl-pdp-gallery-wrap">
            <div class="ptl-pdp-gallery" id="ptlPdpGallery">
                @foreach($images as $imgIdx => $img)
                    <div class="ptl-pdp-gallery-item" data-pdp-slide="{{ $imgIdx }}">
                        <img src="{{ $img }}" alt="{{ $product->name }} - View {{ $imgIdx + 1 }}" loading="{{ $imgIdx === 0 ? 'eager' : 'lazy' }}">
                        @if($imgIdx === 0 && $similarProducts->isNotEmpty())
                            <button type="button"
                                    class="ptl-pdp-similar-pill"
                                    onclick="document.getElementById('ptlSimilarSection')?.scrollIntoView({behavior:'smooth'})">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                                <span>Similar</span>
                            </button>
                        @endif
                    </div>
                @endforeach

                {{-- Mobile Quick Product Info Summary Slide (Video 01:42-01:43) --}}
                <div class="ptl-pdp-gallery-item ptl-pdp-info-slide" data-pdp-slide="{{ count($images) }}">
                    <img src="{{ $images[0] }}" alt="{{ $product->name }} Info" loading="lazy">
                    <div class="ptl-pdp-info-slide-overlay">
                        <div class="ptl-info-slide-icon">i</div>
                        <div class="ptl-info-slide-title">Product<br>Info</div>
                        <div class="ptl-info-slide-row">
                            <span>Brand</span>
                            <strong>{{ $product->brand?->name ?? 'Pantaloons' }}</strong>
                        </div>
                        <div class="ptl-info-slide-row">
                            <span>Material</span>
                            <strong>{{ $product->material ?: 'Cotton Blend' }}</strong>
                        </div>
                        <div class="ptl-info-slide-row">
                            <span>Fit</span>
                            <strong>{{ $product->fit ?: 'Regular Fit' }}</strong>
                        </div>
                        <button type="button"
                                class="ptl-info-slide-more"
                                onclick="document.getElementById('ptlPdpDetailsAnchor')?.scrollIntoView({behavior:'smooth'})">
                            + MORE DETAIL
                        </button>
                    </div>
                </div>
            </div>

            {{-- Interactive Mobile Thumbnail Strip + Slide Counter (Two-way synced with Gallery) --}}
            <div class="ptl-pdp-thumb-bar">
                <div class="ptl-pdp-thumbs" id="ptlPdpThumbs">
                    @foreach($images as $imgIdx => $img)
                        <button type="button"
                                class="ptl-pdp-thumb-btn {{ $imgIdx === 0 ? 'active' : '' }}"
                                data-pdp-thumb="{{ $imgIdx }}"
                                aria-label="View image {{ $imgIdx + 1 }}">
                            <img src="{{ $img }}" alt="{{ $product->name }} thumbnail {{ $imgIdx + 1 }}" loading="lazy">
                        </button>
                    @endforeach
                    <button type="button"
                            class="ptl-pdp-thumb-btn ptl-pdp-thumb-info"
                            data-pdp-thumb="{{ count($images) }}"
                            aria-label="Product Info">
                        <span>i</span>
                        <small>Info</small>
                    </button>
                </div>
                <span class="ptl-pdp-slide-counter" id="ptlPdpSlideCounter">1 / {{ count($images) + 1 }}</span>
            </div>
        </div>

        {{-- Right Column: Product Info & Actions --}}
        <div class="ptl-pdp-info">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;">
                <div>
                    <a href="{{ $product->brand ? route('brand.show', $product->brand->slug) : route('shop.index') }}"
                       style="font-size:15px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:#111;">
                        {{ $product->brand?->name ?? 'PANTALOONS' }}
                    </a>
                    <h1 style="font-family:var(--font-serif);font-size:24px;font-weight:500;margin:4px 0 0;line-height:1.3;color:#222;">
                        {{ $product->name }}
                    </h1>
                </div>
                <div style="display:flex;gap:8px;flex-shrink:0;">
                    <button type="button" class="ptl-card-wishlist {{ $isWished ? 'active' : '' }}" style="position:static;"
                            data-wishlist-toggle="{{ route('wishlist.toggle', $product) }}" title="Wishlist">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="{{ $isWished ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                    </button>
                    <button type="button" class="ptl-card-wishlist" style="position:static;"
                            onclick="navigator.clipboard?.writeText(window.location.href);ptlToast('Product link copied!');" title="Share">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
                    </button>
                </div>
            </div>

            {{-- Light Teal Attribute Pills --}}
            <div class="ptl-attr-pills">
                @if($product->material)
                    <span class="ptl-attr-pill">Material: <strong>{{ $product->material }}</strong></span>
                @endif
                @if($product->fit)
                    <span class="ptl-attr-pill">Fit: <strong>{{ $product->fit }}</strong></span>
                @endif
                @if($product->rating)
                    <span class="ptl-attr-pill">★ {{ number_format((float) $product->rating, 1) }} ({{ $product->reviews_count }} Reviews)</span>
                @endif
            </div>

            {{-- Price Block --}}
            <div style="margin:14px 0 4px;display:flex;align-items:baseline;gap:10px;flex-wrap:wrap;">
                <span style="font-size:26px;font-weight:700;color:#111;">{{ $currency }} {{ number_format((float) $product->price, 0) }}</span>
                @if((float) $product->mrp > (float) $product->price)
                    <span style="font-size:16px;color:#888;text-decoration:line-through;">{{ $currency }} {{ number_format((float) $product->mrp, 0) }}</span>
                @endif
                @if($product->effective_discount > 0)
                    <span style="font-size:15px;font-weight:700;color:var(--ptl-teal);">{{ $product->effective_discount }}% OFF</span>
                @endif
            </div>
            <div style="font-size:12px;color:#777;margin-bottom:16px;">Inclusive of all taxes • SKU: {{ $product->sku }}</div>

            {{-- Color Selector --}}
            <div style="margin-bottom:16px;">
                <div style="font-size:12.5px;font-weight:700;letter-spacing:0.6px;text-transform:uppercase;">
                    COLOR: <span style="color:#555;font-weight:500;">{{ strtoupper($product->color) }}</span>
                </div>
                <div style="margin-top:8px;display:flex;gap:10px;">
                    <div style="width:46px;height:58px;border:2px solid var(--ptl-teal);border-radius:6px;overflow:hidden;padding:2px;">
                        <img src="{{ $product->image_url }}" alt="{{ $product->color }}" style="width:100%;height:100%;object-fit:cover;border-radius:4px;">
                    </div>
                </div>
            </div>

            {{-- Size Selector + Add To Bag Form --}}
            <form action="{{ route('cart.add') }}" method="POST" id="ptlPdpForm">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="size" id="ptlSelectedSize" value="{{ $sizes[1] ?? $sizes[0] }}">
                <input type="hidden" name="buy_now" id="ptlBuyNowFlag" value="0">

                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span style="font-size:12.5px;font-weight:700;letter-spacing:0.6px;">SELECT SIZE</span>
                    <button type="button" data-open-modal="ptlSizeChartModal"
                            style="background:none;border:none;color:var(--ptl-teal);font-size:12.5px;font-weight:700;cursor:pointer;text-decoration:underline;">
                        SIZE CHART
                    </button>
                </div>

                <div class="ptl-size-box-row">
                    @foreach($sizes as $idx => $sz)
                        @php $isDefault = $sz === ($sizes[1] ?? $sizes[0]); @endphp
                        <button type="button" class="ptl-size-btn {{ $isDefault ? 'active' : '' }}"
                                data-size-val="{{ $sz }}"
                                onclick="
                                    document.querySelectorAll('.ptl-size-btn').forEach(b=>b.classList.remove('active'));
                                    this.classList.add('active');
                                    document.getElementById('ptlSelectedSize').value='{{ $sz }}';
                                    document.getElementById('ptlFitHelper').textContent='Body Measurement: Selected Size {{ $sz }} — Standard Pantaloons Fit';
                                ">
                            {{ $sz }}
                        </button>
                    @endforeach
                </div>
                <div id="ptlFitHelper" style="font-size:12px;color:#555;margin-top:8px;">
                    Body Measurement: Selected Size {{ $sizes[1] ?? $sizes[0] }} — Standard Pantaloons Fit
                </div>

                {{-- Sticky / Primary Action Buttons (Video 01:17-01:49 Dual Teal Pill Bar) --}}
                <div class="ptl-pdp-actions">
                    <button type="submit" class="ptl-btn-pill ptl-btn-outline"
                            onclick="document.getElementById('ptlBuyNowFlag').value='1'">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                        <span>BUY NOW</span>
                    </button>
                    <button type="submit" class="ptl-btn-pill"
                            onclick="document.getElementById('ptlBuyNowFlag').value='0'">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                        <span>ADD TO BAG</span>
                    </button>
                </div>
            </form>

            {{-- Express Delivery & Store Pickup Card (Video 01:17 & 01:21) --}}
            <div class="ptl-pdp-box ptl-pdp-delivery-card">
                <div class="ptl-delivery-row">
                    <div class="ptl-delivery-info">
                        <strong>Express Delivery Available</strong>
                        <span>Enter pincode to view actual delivery dates</span>
                    </div>
                    <button type="button" class="ptl-delivery-action" onclick="document.getElementById('ptlPincodeInput')?.focus()">
                        Enter Pincode
                    </button>
                </div>
                <form id="ptlPincodeForm" style="display:flex;gap:8px;margin-top:10px;">
                    <input type="text" id="ptlPincodeInput" maxlength="6" placeholder="Enter 6-digit Pincode"
                           style="flex:1;border:1px solid #d5d5d5;border-radius:999px;padding:8px 14px;font-size:13px;outline:none;">
                    <button type="submit" class="ptl-btn-pill ptl-btn-outline" style="padding:7px 18px;font-size:11.5px;">CHECK</button>
                </form>
                <div id="ptlPincodeResult" style="display:none;"></div>
                <div class="ptl-delivery-row ptl-delivery-row-sep">
                    <div class="ptl-delivery-info">
                        <strong>Need it faster? Store Pickup available</strong>
                        <span>Reserve online &amp; collect from nearest store</span>
                    </div>
                    <button type="button" class="ptl-delivery-action" data-open-modal="ptlInstoreModal">Check</button>
                </div>
            </div>

            {{-- Trust USPs Row --}}
            <div class="ptl-usp-row">
                <div>🚚 Free Shipping &gt;</div>
                <div>↺ Easy Returns &gt;</div>
                <div>💵 COD Available &gt;</div>
            </div>

            {{-- Special Offers Box (#eef9fa) --}}
            @if($coupons->isNotEmpty())
                @php $topCoupon = $coupons->first(); @endphp
                <div class="ptl-offers-box">
                    <div style="font-size:11.5px;font-weight:700;letter-spacing:1px;color:var(--ptl-teal-dark);text-transform:uppercase;">SPECIAL OFFERS</div>
                    <div style="font-size:16px;font-weight:700;margin-top:4px;">{{ $topCoupon->title }}</div>
                    <div style="font-size:12.5px;color:#555;margin-top:2px;">{{ $topCoupon->description }}</div>
                    <div class="ptl-coupon-pill">
                        <span class="ptl-coupon-code">{{ $topCoupon->code }}</span>
                        <button type="button" class="ptl-coupon-copy" data-copy-code="{{ $topCoupon->code }}">COPY</button>
                    </div>
                    @if($coupons->count() > 1)
                        <div style="margin-top:10px;font-size:12px;color:#444;">
                            +{{ $coupons->count() - 1 }} MORE OFFERS:
                            @foreach($coupons->skip(1) as $c)
                                <strong style="margin-left:6px;cursor:pointer;color:var(--ptl-teal-dark);" data-copy-code="{{ $c->code }}">{{ $c->code }}</strong>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif

            {{-- Product Info Tabs (Video 01:18 & 01:44) --}}
            <div class="ptl-tabs-header" id="ptlPdpDetailsAnchor">
                <button type="button" class="ptl-tab-btn active" onclick="ptlSwitchPdpTab('detail', this)">Product Detail</button>
                <button type="button" class="ptl-tab-btn" onclick="ptlSwitchPdpTab('know', this)">Know Your Product</button>
                <button type="button" class="ptl-tab-btn" onclick="ptlSwitchPdpTab('mfg', this)">Manufacturing Details</button>
            </div>

            <div id="ptlTab-detail" class="ptl-pdp-tab-panel">
                <div class="ptl-pdp-tab-subtitle">
                    {{ $product->name }} By <strong>{{ $product->brand?->name ?? 'Pantaloons' }}</strong>
                </div>
                <div class="ptl-spec-grid">
                    <div class="ptl-spec-item"><span class="ptl-spec-lbl">Fit</span><strong>{{ $product->fit ?: 'Regular Fit' }}</strong></div>
                    <div class="ptl-spec-item"><span class="ptl-spec-lbl">Product Material</span><strong>{{ $product->material ?: 'Cotton Blend' }}</strong></div>
                    <div class="ptl-spec-item"><span class="ptl-spec-lbl">Brand</span><strong>{{ $product->brand?->name ?? 'Pantaloons' }}</strong></div>
                    <div class="ptl-spec-item"><span class="ptl-spec-lbl">Color</span><strong>{{ $product->color ?: 'Standard' }}</strong></div>
                    <div class="ptl-spec-item"><span class="ptl-spec-lbl">Pattern</span><strong>{{ $product->pattern ?: 'Solid' }}</strong></div>
                    <div class="ptl-spec-item"><span class="ptl-spec-lbl">Occasion</span><strong>{{ $product->occasion ?: 'Casual' }}</strong></div>
                    <div class="ptl-spec-item"><span class="ptl-spec-lbl">Neck</span><strong>{{ $product->neck ?: 'Standard' }}</strong></div>
                    <div class="ptl-spec-item"><span class="ptl-spec-lbl">Sleeve</span><strong>{{ $product->sleeve ?: 'Regular' }}</strong></div>
                    <div class="ptl-spec-item"><span class="ptl-spec-lbl">Wash Care</span><strong>{{ $product->wash_care ?: 'Machine Wash' }}</strong></div>
                </div>
            </div>
            <div id="ptlTab-know" class="ptl-pdp-tab-panel" style="display:none;padding:16px 0;font-size:13.5px;color:#444;line-height:1.7;">
                {{ $product->description ?: $product->short_description }}
            </div>
            <div id="ptlTab-mfg" class="ptl-pdp-tab-panel" style="display:none;padding:16px 0;font-size:13px;color:#555;line-height:1.65;">
                {{ $product->manufacturing_details ?: 'Manufactured & Marketed by Aditya Birla Fashion and Retail Limited. Country of Origin: India.' }}
            </div>

            {{-- EAN / Delivery & Returns / Reviews Accordions (Video 01:18 & 01:44-01:47) --}}
            <details class="ptl-filter-group ptl-pdp-accordion">
                <summary><span>EAN / SKU</span><span class="ptl-acc-plus">+</span></summary>
                <p style="font-size:13px;color:#555;margin:0 0 12px;line-height:1.6;">
                    Style Code / SKU: <strong>{{ $product->sku }}</strong>
                </p>
            </details>

            <details class="ptl-filter-group ptl-pdp-accordion" open>
                <summary><span>DELIVERY &amp; RETURNS</span><span class="ptl-acc-plus">+</span></summary>
                <p style="font-size:13px;color:#555;margin:0 0 12px;line-height:1.6;">
                    Easy returns and exchanges within 30 days of delivery. Enjoy an extended 60-day return window exclusively for 7-Star Greencard Members. All India FREE Shipping on Orders above ₹{{ $siteSettings['free_shipping_threshold'] ?? '1000' }}*.
                </p>
            </details>

            <details class="ptl-filter-group ptl-pdp-accordion" open>
                <summary><span>RATINGS AND REVIEWS ({{ $product->reviews->count() }})</span><span class="ptl-acc-plus">+</span></summary>
                <div style="margin-top:12px;">
                    @forelse($product->reviews as $rev)
                        <div style="border-bottom:1px solid #f0f0f0;padding:10px 0;">
                            <div style="display:flex;justify-content:space-between;font-size:12.5px;">
                                <strong>{{ $rev->reviewer_name }}</strong>
                                <span style="color:#e69b00;">{{ str_repeat('★', $rev->rating) }}</span>
                            </div>
                            @if($rev->title)
                                <div style="font-weight:600;font-size:13px;margin-top:2px;">{{ $rev->title }}</div>
                            @endif
                            <p style="font-size:12.5px;color:#555;margin:4px 0 0;">{{ $rev->comment }}</p>
                        </div>
                    @empty
                        <p style="font-size:13px;color:#777;">No reviews yet. Be the first to review this style!</p>
                    @endforelse

                    <form action="{{ route('product.reviews.store', $product) }}" method="POST" style="margin-top:14px;background:#fafafa;padding:14px;border-radius:10px;">
                        @csrf
                        <div style="font-weight:700;font-size:13px;margin-bottom:8px;">Write a Review</div>
                        <div style="display:grid;grid-template-columns:1fr 110px;gap:8px;margin-bottom:8px;">
                            <input type="text" name="reviewer_name" required placeholder="Your Name" style="border:1px solid #ddd;border-radius:6px;padding:7px 10px;font-size:12.5px;">
                            <select name="rating" style="border:1px solid #ddd;border-radius:6px;padding:7px 10px;font-size:12.5px;">
                                <option value="5">5 ★</option>
                                <option value="4">4 ★</option>
                                <option value="3">3 ★</option>
                                <option value="2">2 ★</option>
                                <option value="1">1 ★</option>
                            </select>
                        </div>
                        <input type="text" name="title" placeholder="Review Headline" style="width:100%;border:1px solid #ddd;border-radius:6px;padding:7px 10px;font-size:12.5px;margin-bottom:8px;">
                        <textarea name="comment" rows="2" required placeholder="Share your fit & fabric experience..." style="width:100%;border:1px solid #ddd;border-radius:6px;padding:7px 10px;font-size:12.5px;margin-bottom:8px;"></textarea>
                        <button type="submit" class="ptl-btn-pill" style="padding:7px 18px;font-size:11.5px;">SUBMIT REVIEW</button>
                    </form>
                </div>
            </details>
        </div>
    </div>

    {{-- Similar Products Carousel --}}
    @if($similarProducts->isNotEmpty())
        <section class="ptl-section" id="ptlSimilarSection" style="margin-top:24px;">
            <div class="ptl-section-head">
                <h2 class="ptl-section-title">Similar Products</h2>
            </div>
            <div class="ptl-hscroll">
                @foreach($similarProducts as $sim)
                    @include('storefront.partials.product-card', ['product' => $sim])
                @endforeach
            </div>
        </section>
    @endif

    {{-- More From Brand Carousel --}}
    @if($moreFromBrand->isNotEmpty())
        <section class="ptl-section-sm">
            <div class="ptl-section-head">
                <h2 class="ptl-section-title">More from {{ $product->brand?->name ?? 'Pantaloons' }}</h2>
            </div>
            <div class="ptl-hscroll">
                @foreach($moreFromBrand as $more)
                    @include('storefront.partials.product-card', ['product' => $more])
                @endforeach
            </div>
        </section>
    @endif
</div>

{{-- Size Chart Modal --}}
<div class="ptl-modal-backdrop" id="ptlSizeChartModal">
    <div class="ptl-login-modal" style="max-width:520px;">
        <div class="ptl-login-arc"></div>
        <button type="button" class="ptl-modal-close" data-close-modal="ptlSizeChartModal">&times;</button>
        <div class="ptl-login-body">
            <h3 style="font-family:var(--font-serif);font-size:22px;margin:0 0 12px;">Pantaloons Standard Size Chart (Inches)</h3>
            <table style="width:100%;border-collapse:collapse;font-size:13px;text-align:center;">
                <thead>
                    <tr style="background:var(--ptl-teal-tint);">
                        <th style="padding:8px;border:1px solid #e5e5e5;">Size</th>
                        <th style="padding:8px;border:1px solid #e5e5e5;">Bust / Chest</th>
                        <th style="padding:8px;border:1px solid #e5e5e5;">Waist</th>
                        <th style="padding:8px;border:1px solid #e5e5e5;">Hip</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td style="padding:7px;border:1px solid #eee;">XS</td><td style="border:1px solid #eee;">32–33</td><td style="border:1px solid #eee;">26–27</td><td style="border:1px solid #eee;">35–36</td></tr>
                    <tr><td style="padding:7px;border:1px solid #eee;">S</td><td style="border:1px solid #eee;">34–35</td><td style="border:1px solid #eee;">28–29</td><td style="border:1px solid #eee;">37–38</td></tr>
                    <tr><td style="padding:7px;border:1px solid #eee;">M</td><td style="border:1px solid #eee;">36–37</td><td style="border:1px solid #eee;">30–31</td><td style="border:1px solid #eee;">39–40</td></tr>
                    <tr><td style="padding:7px;border:1px solid #eee;">L</td><td style="border:1px solid #eee;">38–40</td><td style="border:1px solid #eee;">32–34</td><td style="border:1px solid #eee;">41–43</td></tr>
                    <tr><td style="padding:7px;border:1px solid #eee;">XL</td><td style="border:1px solid #eee;">41–43</td><td style="border:1px solid #eee;">35–37</td><td style="border:1px solid #eee;">44–46</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function ptlSwitchPdpTab(tab, btn) {
    document.querySelectorAll('.ptl-pdp-tab-panel').forEach(p => p.style.display = 'none');
    document.querySelectorAll('.ptl-tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById('ptlTab-' + tab).style.display = 'block';
    btn.classList.add('active');
}
</script>
@endpush
