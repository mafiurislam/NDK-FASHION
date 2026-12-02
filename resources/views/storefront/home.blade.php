@extends('layouts.storefront')

@section('content')
<div class="ptl-home-flow">
    {{-- 1. FULL-WIDTH CLEAN HERO CAROUSEL --}}
    @if($heroBanners->isNotEmpty())
        <section class="ptl-hero ptl-sec-hero">
            <div class="ptl-hero-track" id="ptlHeroTrack">
                @foreach($heroBanners as $banner)
                    <a href="{{ url($banner->link_url) }}" class="ptl-hero-slide" aria-label="{{ $banner->title }}">
                        <picture>
                            <source media="(max-width: 768px)" srcset="{{ $banner->mobile_image_url }}">
                            <img src="{{ $banner->desktop_image_url }}" alt="{{ $banner->title }}">
                        </picture>
                    </a>
                @endforeach
            </div>

            @if($heroBanners->count() > 1)
                <button type="button" class="ptl-hero-arrow ptl-hero-prev" id="ptlHeroPrev" aria-label="Previous">&#10094;</button>
                <button type="button" class="ptl-hero-arrow ptl-hero-next" id="ptlHeroNext" aria-label="Next">&#10095;</button>
                <div class="ptl-hero-dots">
                    @foreach($heroBanners as $idx => $banner)
                        <button type="button" class="ptl-hero-dot {{ $idx === 0 ? 'active' : '' }}" aria-label="Slide {{ $idx + 1 }}"></button>
                    @endforeach
                </div>
            @endif
        </section>
    @endif

    {{-- 2. CATEGORY STORY STRIP (Desktop: 185x185 Circles | Mobile: 2-Row 4-Col Grid + Progress Pill ABOVE Hero) --}}
    @if($storyBanners->isNotEmpty())
        <section class="ptl-story-section ptl-slider-shell ptl-sec-story">
            <button type="button" class="ptl-side-arrow ptl-side-prev" data-scroll-target="ptlStoryTrack" data-scroll-dir="-1" aria-label="Scroll Left">&#10094;</button>
            <div class="ptl-story-strip" id="ptlStoryTrack">
                @foreach($storyBanners as $story)
                    <a href="{{ url($story->link_url) }}" class="ptl-story-card">
                        <div class="ptl-story-thumb">
                            <img src="{{ $story->desktop_image_url }}" alt="{{ $story->title }}" loading="lazy">
                        </div>
                        <div class="ptl-story-label">{{ $story->title }}</div>
                    </a>
                @endforeach
            </div>
            <button type="button" class="ptl-side-arrow ptl-side-next" data-scroll-target="ptlStoryTrack" data-scroll-dir="1" aria-label="Scroll Right">&#10095;</button>
            <div class="ptl-mobile-story-progress" aria-hidden="true">
                <div class="ptl-mobile-story-thumb" id="ptlStoryProgressThumb"></div>
            </div>
        </section>
    @endif

    {{-- 3. 2x2 EDITORIAL LOOKBOOK GRID (Desktop Only — Hidden on Mobile per Screenshots) --}}
    @if($lookbookBanners->isNotEmpty())
        <section class="ptl-lookbook-section ptl-desktop-only">
            <div class="ptl-lookbook-grid">
                @foreach($lookbookBanners as $look)
                    <a href="{{ url($look->link_url) }}" class="ptl-lookbook-card">
                        <div class="ptl-lookbook-img-wrap">
                            <img src="{{ $look->desktop_image_url }}" alt="{{ $look->title }}" loading="lazy">
                        </div>
                        <div class="ptl-lookbook-caption-box">
                            <h3>{{ $look->title }}</h3>
                            @if($look->subtitle)
                                <p>{{ $look->subtitle }}</p>
                            @endif
                            <span class="ptl-lookbook-cta">{{ $look->cta_text ?: 'SHOP NOW' }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- 4. SEASON'S STANDOUT LOOKS (Desktop: 5-Card Coverflow | Mobile: Peeking Portrait Slider) --}}
    @if($standoutBanners->isNotEmpty())
        @php
            $standoutJson = $standoutBanners->map(fn ($b) => [
                'title' => $b->title,
                'cta' => $b->cta_text ?: 'Shop All',
                'url' => url($b->link_url),
                'image' => $b->desktop_image_url,
            ])->values();
        @endphp
        <section class="ptl-standout-section ptl-sec-standout">
            <h2 class="ptl-center-heading">Season’s Standout Looks</h2>
            <button type="button" class="ptl-side-arrow ptl-side-prev ptl-desktop-only" id="ptlStandoutPrev" style="left:-20px;" aria-label="Previous Look">&#10094;</button>
            <div class="ptl-standout-stage ptl-desktop-only" id="ptlStandoutStage"></div>
            <button type="button" class="ptl-side-arrow ptl-side-next ptl-desktop-only" id="ptlStandoutNext" style="right:-20px;" aria-label="Next Look">&#10095;</button>
            <script type="application/json" id="ptlStandoutData">{!! $standoutJson->toJson() !!}</script>

            {{-- Mobile Peeking Standout Lookbook Slider (Video 00:05-00:15) --}}
            <div class="ptl-mobile-standout-scroll">
                @foreach($standoutBanners as $look)
                    <a href="{{ url($look->link_url) }}" class="ptl-mobile-standout-card">
                        <img src="{{ $look->desktop_image_url }}" alt="{{ $look->title }}" loading="lazy">
                        <span class="ptl-mobile-standout-pill">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                            <span>{{ $look->cta_text ?: 'Shop All' }}</span>
                        </span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- 5. JUST IN (Mobile: Above Standout Looks with Giant Bold Count + Teal SHOP NOW ▶) --}}
    <section class="ptl-justin-section ptl-sec-justin">
        <div class="ptl-justin-head-band">
            <h2 class="ptl-center-heading">Just In</h2>
        </div>

        <div class="ptl-filter-pills">
            @foreach(['All', 'Men', 'Women', 'Boys', 'Girls', 'Unisex', 'Baby', 'Beauty'] as $idx => $tab)
                <button type="button" class="ptl-pill-tab {{ $idx === 0 ? 'active' : '' }}" data-justin-tab="{{ $tab }}">
                    {{ $tab }}
                </button>
            @endforeach
        </div>

        <div class="ptl-justin-track-box">
            <button type="button" class="ptl-rail-arrow ptl-rail-prev" data-scroll-target="ptlJustInTrack" data-scroll-dir="-1" aria-label="Previous">&#10094;</button>
            <div class="ptl-justin-scroll" id="ptlJustInTrack">
                <a href="{{ route('shop.index', ['sort' => 'latest']) }}" class="ptl-justin-lead">
                    <div class="ptl-justin-lead-num">{{ $siteSettings['just_in_promo_count'] ?? '3359' }}</div>
                    <div class="ptl-justin-lead-sub">{{ $siteSettings['just_in_promo_text'] ?? 'NEW STYLES JUST LANDED' }}</div>
                    <span class="ptl-justin-lead-cta">SHOP NOW <span>▶</span></span>
                </a>

                @foreach($justInProducts as $product)
                    @include('storefront.partials.product-card', ['product' => $product, 'justInAttr' => true])
                @endforeach
            </div>
            <button type="button" class="ptl-rail-arrow ptl-rail-next" data-scroll-target="ptlJustInTrack" data-scroll-dir="1" aria-label="Next">&#10095;</button>
        </div>
    </section>

    {{-- 6. TRENDING STYLES (Desktop: 4-Col | Mobile: 2x2 Grid — Screenshot 3) --}}
    @if($trendingBanners->isNotEmpty())
        <section class="ptl-trending-section ptl-sec-trending">
            <h2 class="ptl-lined-heading">Trending Styles</h2>
            <div class="ptl-trending-grid">
                @foreach($trendingBanners as $trend)
                    <a href="{{ url($trend->link_url) }}" class="ptl-trend-card" title="{{ $trend->title }}">
                        <img src="{{ $trend->desktop_image_url }}" alt="{{ $trend->title }}" loading="lazy">
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- 7. BRANDS YOU LOVE (Desktop: 3-Col | Mobile: 80vw Peeking Slider — Screenshot 3 & 4) --}}
    @if($featuredBrands->isNotEmpty())
        <section class="ptl-brands-section ptl-sec-brands">
            <h2 class="ptl-lined-heading" style="padding:0 16px;">Brands You Love</h2>
            <div class="ptl-slider-shell" style="margin-top:8px;">
                <button type="button" class="ptl-rail-arrow ptl-rail-prev" data-scroll-target="ptlBrandsTrack" data-scroll-dir="-1" aria-label="Previous Brands">&#10094;</button>
                <div class="ptl-brands-scroll" id="ptlBrandsTrack">
                    @foreach($featuredBrands as $brand)
                        <a href="{{ route('brand.show', $brand->slug) }}" class="ptl-brand-slide" title="{{ $brand->name }}">
                            <img src="{{ $brand->banner_url }}" alt="{{ $brand->name }}" loading="lazy">
                        </a>
                    @endforeach
                </div>
                <button type="button" class="ptl-rail-arrow ptl-rail-next" data-scroll-target="ptlBrandsTrack" data-scroll-dir="1" aria-label="Next Brands">&#10095;</button>
            </div>
        </section>
    @endif

    {{-- 8. FULL-BLEED VIDEO BANNER (Desktop Only) --}}
    @if($videoBanner)
        <section class="ptl-video-banner ptl-desktop-only">
            <video id="ptlCampaignVideo" muted loop playsinline preload="none" poster="{{ $videoBanner->desktop_image_url }}">
                @if($videoBanner->meta)
                    <source src="{{ $videoBanner->meta }}" type="video/mp4">
                @endif
            </video>
            <button type="button" class="ptl-video-center-play" id="ptlVideoPlayToggle" title="Play / Pause" style="opacity:0.45;">❚❚</button>
            <button type="button" class="ptl-video-mute-btn" id="ptlVideoMuteToggle" title="Mute / Unmute">🔇</button>
        </section>
    @endif

    {{-- 9. WINTER EDIT / FRESH FINDS (Screenshot 4) --}}
    @if($freshFinds->isNotEmpty())
        <section class="ptl-rec-section ptl-sec-fresh">
            <h2 class="ptl-center-heading">Winter Edit</h2>
            <p class="ptl-center-sub ptl-desktop-only">Fresh Finds — Based On Your Recent Activity</p>
            <div class="ptl-slider-shell">
                <button type="button" class="ptl-rail-arrow ptl-rail-prev" data-scroll-target="ptlFreshTrack" data-scroll-dir="-1" aria-label="Previous">&#10094;</button>
                <div class="ptl-rec-scroll" id="ptlFreshTrack">
                    @foreach($freshFinds as $product)
                        @include('storefront.partials.product-card', ['product' => $product])
                    @endforeach
                </div>
                <button type="button" class="ptl-rail-arrow ptl-rail-next" data-scroll-target="ptlFreshTrack" data-scroll-dir="1" aria-label="Next">&#10095;</button>
            </div>
        </section>
    @endif

    {{-- 10. BEST SELLERS (Screenshot 5) --}}
    @if($bestSellers->isNotEmpty())
        <section class="ptl-rec-section ptl-sec-best">
            <h2 class="ptl-center-heading">Best Sellers</h2>
            <p class="ptl-center-sub ptl-desktop-only">Based On Your Recent Activity</p>
            <div class="ptl-slider-shell">
                <button type="button" class="ptl-rail-arrow ptl-rail-prev" data-scroll-target="ptlBestTrack" data-scroll-dir="-1" aria-label="Previous">&#10094;</button>
                <div class="ptl-rec-scroll" id="ptlBestTrack">
                    @foreach($bestSellers as $product)
                        @include('storefront.partials.product-card', ['product' => $product])
                    @endforeach
                </div>
                <button type="button" class="ptl-rail-arrow ptl-rail-next" data-scroll-target="ptlBestTrack" data-scroll-dir="1" aria-label="Next">&#10095;</button>
            </div>
        </section>
    @endif

    {{-- 11. INSPIRATIONS FROM THE GRAM! (Desktop Only) --}}
    @if($instagramBanners->isNotEmpty())
        <section class="ptl-gram-section ptl-desktop-only">
            <h2 class="ptl-center-heading">Inspirations from the gram!</h2>
            <p class="ptl-center-sub" style="font-size:13.5px;margin-bottom:22px;">
                Click, Tag {{ $siteSettings['instagram_handle'] ?? '@PantaloonsFashion' }}, Share with #SparkYourImagination
            </p>
            <div class="ptl-gram-grid">
                @foreach($instagramBanners as $gram)
                    <a href="{{ url($gram->link_url) }}" class="ptl-gram-card">
                        <div class="ptl-gram-img">
                            <img src="{{ $gram->desktop_image_url }}" alt="{{ $gram->title }}" loading="lazy">
                        </div>
                        <span class="ptl-gram-handle">{{ $gram->meta ?: $gram->title }}</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- 12. GREENCARD & GIFT CARD (Desktop Only) --}}
    <section class="ptl-loyalty-stack ptl-desktop-only">
        <div class="ptl-pedestal-banner">
            <h3 class="ptl-pedestal-banner-title">Pantaloons Greencard</h3>
            <img src="{{ \App\Support\MediaUrl::resolve($siteSettings['greencard_image'] ?? 'https://imagescdn.pantaloons.com/img/app/brands/pantaloons/greencard/greencard.png?q=75&auto=format&width=283&height=158') }}"
                 alt="Pantaloons Greencard" class="ptl-pedestal-artwork">
            <div class="ptl-pedestal-bar">
                <h4>Welcome to a REWARDING experience</h4>
                <p>As a Greencard member, there’s always something extra for you. Enjoy reward points, exclusive event access, and more — Pantaloons Greencard makes every visit extra rewarding.</p>
                <a href="{{ route('pages.greencard') }}" class="ptl-pedestal-link">Read more</a>
            </div>
        </div>

        <div class="ptl-pedestal-banner">
            <h3 class="ptl-pedestal-banner-title">Pantaloons Gift Card</h3>
            <img src="{{ \App\Support\MediaUrl::resolve($siteSettings['giftcard_image'] ?? 'https://imagescdn.pantaloons.com/img/app/brands/pantaloons/giftcard-v3.png?q=75&auto=format&width=348&height=226') }}"
                 alt="Pantaloons Gift Card" class="ptl-pedestal-artwork">
            <div class="ptl-pedestal-bar">
                <h4>Give your loved ones the joy to choose</h4>
                <p>Redeemable online &amp; across 400+ Pantaloons stores across India — instant digital gifting made effortless.</p>
                <a href="{{ route('pages.giftcard') }}" class="ptl-pedestal-link">EXPLORE NOW</a>
            </div>
        </div>
    </section>
</div>
@endsection
