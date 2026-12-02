@php
    $isWished = in_array($product->id, $wishlistIds ?? [], true);
    $currency = $siteSettings['currency_symbol'] ?? '₹';
    $discount = $product->effective_discount;
    $showWishlist = $showWishlist ?? true;
    $showQuickView = $showQuickView ?? false;
    $galleryCount = count($product->all_images);
@endphp

<div class="ptl-product-card {{ $showQuickView ? 'plp-card-mode' : '' }}" @if(!empty($justInAttr)) data-justin-card="{{ $product->gender }}" @endif>
    <div class="ptl-product-media">
        <a href="{{ route('product.show', $product->slug) }}" class="ptl-product-media-link">
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
        </a>

        @if($product->badge)
            <span class="ptl-card-badge {{ strtolower($product->badge) === 'best seller' ? 'bestseller' : '' }}">
                {{ $product->badge }}
            </span>
        @endif

        @if($showWishlist)
            <div class="ptl-card-float-icons">
                <button type="button"
                        class="ptl-card-quickbag"
                        data-quick-bag="{{ route('cart.add') }}"
                        data-product-id="{{ $product->id }}"
                        aria-label="Quick Add to Bag"
                        title="Add to Bag">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/>
                    </svg>
                </button>
                <button type="button"
                        class="ptl-card-wishlist {{ $isWished ? 'active' : '' }}"
                        data-wishlist-toggle="{{ route('wishlist.toggle', $product) }}"
                        aria-label="Save to Wishlist">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="{{ $isWished ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2">
                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                    </svg>
                </button>
            </div>
        @endif

        @if($showQuickView && $galleryCount > 1)
            <div class="ptl-card-gallery-dots" aria-hidden="true">
                @for($d = 0; $d < min($galleryCount, 4); $d++)
                    <span class="{{ $d === 0 ? 'active' : '' }}"></span>
                @endfor
            </div>
        @endif

        @if($showQuickView)
            <button type="button"
                    class="ptl-quickview-bar"
                    data-quickview-url="{{ route('api.quickview', $product) }}">
                QUICK VIEW
            </button>
        @endif
    </div>

    <a href="{{ route('product.show', $product->slug) }}" class="ptl-product-body-link">
        <div class="ptl-card-brand">{{ $product->brand?->name ?? 'PANTALOONS' }}</div>
        <div class="ptl-card-name" title="{{ $product->name }}">{{ $product->name }}</div>
        <div class="ptl-card-price-row">
            <span class="ptl-price-now">{{ $currency }} {{ number_format((float) $product->price, 0) }}</span>
            @if((float) $product->mrp > (float) $product->price)
                <span class="ptl-price-mrp">{{ $currency }} {{ number_format((float) $product->mrp, 0) }}</span>
            @endif
            @if($discount > 0)
                <span class="ptl-price-off">{{ $discount }}% OFF</span>
            @endif
        </div>
    </a>
</div>
