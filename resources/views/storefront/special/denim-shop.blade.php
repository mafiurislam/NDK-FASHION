@extends('layouts.storefront')

@section('title', 'Denim Store — Live in DENIM | Pantaloons')

@section('content')
{{-- 1. Top Gender Filter Tabs (Women / Men / Kids — Official Denim Store Feature) --}}
<div style="background:#ffffff;border-bottom:1px solid #ececec;padding:12px 16px;">
    <div style="display:flex;justify-content:center;gap:14px;flex-wrap:wrap;">
        <a href="{{ route('category.show', 'denim-fit-check') }}" class="ptl-pill-tab active" style="display:inline-flex;align-items:center;">All Denim</a>
        <a href="{{ route('category.show', ['categorySlug' => 'denim-fit-check', 'gender' => ['Women']]) }}" class="ptl-pill-tab" style="display:inline-flex;align-items:center;">Women</a>
        <a href="{{ route('category.show', ['categorySlug' => 'denim-fit-check', 'gender' => ['Men']]) }}" class="ptl-pill-tab" style="display:inline-flex;align-items:center;">Men</a>
        <a href="{{ route('category.show', 'character-shop') }}" class="ptl-pill-tab" style="display:inline-flex;align-items:center;">Kids</a>
    </div>
</div>

{{-- 2. Official Full-Bleed Live in DENIM Hero Banner --}}
<a href="{{ route('category.show', 'denim-fit-check') }}" class="ptl-clp-full-banner">
    <img src="https://imagescdn.pantaloons.com/uploads/micrositmedia/production/denim-shop_Banner1-float4_17811604671580.jpg"
         alt="Live in DENIM — For every mood you own">
</a>

{{-- 3. Official Split Banners (Men & Women Jeans) --}}
<div class="ptl-clp-split-grid">
    <a href="{{ route('category.show', ['categorySlug' => 'denim-fit-check', 'gender' => ['Men']]) }}">
        <img src="https://imagescdn.pantaloons.com/uploads/micrositmedia/production/denim-shop_SplitBanner_17811606370560.jpg" alt="Men Jeans">
    </a>
    <a href="{{ route('category.show', ['categorySlug' => 'denim-fit-check', 'gender' => ['Women']]) }}">
        <img src="https://imagescdn.pantaloons.com/uploads/micrositmedia/production/denim-shop_SplitBanner_17811606370571.jpg" alt="Women Jeans">
    </a>
</div>

{{-- 4. Find Your Shade & Your Perfect Fit --}}
<section class="ptl-container" style="padding:44px 24px 20px;">
    <h2 class="ptl-lined-heading" style="margin-bottom:26px;">Find Your Shade &amp; Perfect Fit</h2>
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:18px;" class="ptl-denim-shades">
        @foreach([
            ['Black Denim', '#181818', 'Black'],
            ['Classic Indigo', '#2b4a78', 'Blue'],
            ['Light Wash Blue', '#7ca1cc', 'Light Blue'],
            ['Wide Leg & Cargo', '#3b5875', 'Blue'],
        ] as [$title, $bg, $color])
            <a href="{{ route('category.show', ['categorySlug' => 'denim-fit-check', 'color' => [$color]]) }}"
               style="background:{{ $bg }};color:#fff;border-radius:14px;padding:34px 20px;text-align:center;display:block;">
                <div style="font-family:var(--font-serif);font-size:21px;margin-bottom:6px;">{{ $title }}</div>
                <span style="font-size:12px;letter-spacing:1.4px;text-transform:uppercase;text-decoration:underline;">SHOP NOW</span>
            </a>
        @endforeach
    </div>
</section>

{{-- 5. Featured Denim Fit Check Products --}}
@if($denimProducts->isNotEmpty())
    <section class="ptl-rec-section" style="padding:28px 0 44px;">
        <h2 class="ptl-center-heading">Denim Fit Check</h2>
        <p class="ptl-center-sub">Carrot Fit, Loose Fit, Cargo &amp; Wide-Leg Denims</p>
        <div class="ptl-slider-shell">
            <button type="button" class="ptl-rail-arrow ptl-rail-prev" data-scroll-target="ptlDenimTrack" data-scroll-dir="-1">&#10094;</button>
            <div class="ptl-rec-scroll" id="ptlDenimTrack">
                @foreach($denimProducts as $prod)
                    @include('storefront.partials.product-card', ['product' => $prod, 'showQuickView' => true])
                @endforeach
            </div>
            <button type="button" class="ptl-rail-arrow ptl-rail-next" data-scroll-target="ptlDenimTrack" data-scroll-dir="1">&#10095;</button>
        </div>
    </section>
@endif
@endsection

@push('styles')
<style>
@media (max-width: 768px) {
    .ptl-denim-shades { grid-template-columns: repeat(2, 1fr) !important; }
}
</style>
@endpush
