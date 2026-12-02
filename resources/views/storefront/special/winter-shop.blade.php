@extends('layouts.storefront')

@section('title', 'Winter Store — A Hot Take On Cold | Pantaloons')

@section('content')
{{-- 1. Full-Bleed Official Winter Store Hero Banner --}}
<a href="{{ route('category.show', 'women-winterwear') }}" class="ptl-clp-full-banner">
    <img src="https://imagescdn.pantaloons.com/uploads/micrositmedia/production/winter-shop_Banner1-float4_1795437826910.jpg"
         alt="A Hot Take On Cold — Winter Store">
</a>

{{-- 2. Section 1: Winter Must-Haves (Official Header + 4x2 Subcategory Grid) --}}
<div style="margin-top:26px;">
    <img src="https://imagescdn.pantaloons.com/uploads/micrositmedia/production/winter-shop_Header1-float0_1795673463795.png"
         alt="Winter Must-Haves" style="width:100%;max-height:110px;object-fit:contain;margin:0 auto;">
</div>

<div class="ptl-clp-musthave-grid">
    @foreach($mustHaves as $item)
        <a href="{{ $item['url'] }}" class="ptl-clp-musthave-card">
            <div class="ptl-clp-musthave-thumb">
                <img src="{{ $item['image'] }}" alt="{{ $item['label'] }}" loading="lazy">
            </div>
            <div style="font-size:15.5px;font-weight:600;color:#111111;">{{ $item['label'] }}</div>
        </a>
    @endforeach
</div>

{{-- 3. Section 2: Women Winter Editorial Banner --}}
<div style="margin:20px 0;">
    <img src="https://imagescdn.pantaloons.com/uploads/micrositmedia/production/winter-shop_Header2-float0_1795673388969.png"
         alt="Women Winter Edit" style="width:100%;max-height:110px;object-fit:contain;margin:0 auto 14px;">
    <div style="max-width:1280px;margin:0 auto;padding:0 24px;display:grid;grid-template-columns:repeat(3,1fr);gap:18px;" class="ptl-winter-trio">
        <a href="{{ route('category.show', 'women-winterwear') }}" class="ptl-clp-musthave-card">
            <div class="ptl-clp-musthave-thumb" style="aspect-ratio:3/4;">
                <img src="https://imagescdn.pantaloons.com/img/app/product/1/1285617-33051024.jpg?auto=format&w=640" alt="Tailored Coats">
            </div>
            <strong>Statement Coats</strong>
        </a>
        <a href="{{ route('category.show', 'women-winterwear') }}" class="ptl-clp-musthave-card">
            <div class="ptl-clp-musthave-thumb" style="aspect-ratio:3/4;">
                <img src="https://imagescdn.pantaloons.com/img/app/product/1/1286753-33106667.jpg?auto=format&w=640" alt="Cosy Cardigans">
            </div>
            <strong>Floral Cardigans</strong>
        </a>
        <a href="{{ route('category.show', 'women-winterwear') }}" class="ptl-clp-musthave-card">
            <div class="ptl-clp-musthave-thumb" style="aspect-ratio:3/4;">
                <img src="https://imagescdn.pantaloons.com/img/app/product/1/1272966-32738774.jpg?auto=format&w=640" alt="Padded Jackets">
            </div>
            <strong>Padded Jackets</strong>
        </a>
    </div>
</div>

{{-- 4. Curated Winter Products Slider --}}
@if($winterProducts->isNotEmpty())
    <section class="ptl-rec-section" style="background:#f9f9f9;margin-top:34px;padding:34px 0;">
        <h2 class="ptl-center-heading">Shop The Winter Edit</h2>
        <p class="ptl-center-sub">Cardigans, Sweatshirts, Hoodies &amp; Tailored Coats</p>
        <div class="ptl-slider-shell">
            <button type="button" class="ptl-rail-arrow ptl-rail-prev" data-scroll-target="ptlWinterTrack" data-scroll-dir="-1">&#10094;</button>
            <div class="ptl-rec-scroll" id="ptlWinterTrack">
                @foreach($winterProducts as $prod)
                    @include('storefront.partials.product-card', ['product' => $prod, 'showQuickView' => true])
                @endforeach
            </div>
            <button type="button" class="ptl-rail-arrow ptl-rail-next" data-scroll-target="ptlWinterTrack" data-scroll-dir="1">&#10095;</button>
        </div>
        <div style="text-align:center;margin-top:24px;">
            <a href="{{ route('shop.index', ['occasion' => ['Winterwear']]) }}" class="ptl-btn-pill">SHOP ALL WINTERWEAR</a>
        </div>
    </section>
@endif
@endsection

@push('styles')
<style>
@media (max-width: 768px) {
    .ptl-winter-trio { grid-template-columns: 1fr !important; }
}
</style>
@endpush
