@extends('layouts.storefront')

@section('title', 'Doomsday Mode — Marvel Special Drop | Pantaloons')

@section('content')
{{-- Exact Pantaloons Doomsday Mode (/special/marvel) Teaser Microsite --}}
<div style="background:#0c0f12;">
    <img src="https://imagescdn.pantaloons.com/uploads/micrositmedia/production/marvel_Header1-float0_17960197830030.jpg"
         alt="The Doomsday Mode Coming Soon" style="width:100%;display:block;">
    <img src="https://imagescdn.pantaloons.com/uploads/micrositmedia/production/marvel_main-banner-float4_1796030563631.gif"
         alt="It's Built Different Stay Tuned" style="width:100%;display:block;">
    <img src="https://imagescdn.pantaloons.com/uploads/micrositmedia/production/marvel_Header2-float0_17960197830041.jpg"
         alt="Stay Tuned" style="width:100%;display:block;">
</div>

@if($characterProducts->isNotEmpty())
    <section class="ptl-rec-section" style="padding:36px 0 48px;">
        <h2 class="ptl-center-heading">Meanwhile, Explore Character Shop</h2>
        <p class="ptl-center-sub">Official Graphic Tees, Hoodies &amp; Streetwear</p>
        <div class="ptl-slider-shell">
            <button type="button" class="ptl-rail-arrow ptl-rail-prev" data-scroll-target="ptlMarvelTrack" data-scroll-dir="-1">&#10094;</button>
            <div class="ptl-rec-scroll" id="ptlMarvelTrack">
                @foreach($characterProducts as $prod)
                    @include('storefront.partials.product-card', ['product' => $prod, 'showQuickView' => true])
                @endforeach
            </div>
            <button type="button" class="ptl-rail-arrow ptl-rail-next" data-scroll-target="ptlMarvelTrack" data-scroll-dir="1">&#10095;</button>
        </div>
    </section>
@endif
@endsection
