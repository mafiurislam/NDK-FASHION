<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', ($siteSettings['site_name'] ?? 'Pantaloons') . ' Online Store – ' . ($siteSettings['site_tagline'] ?? 'Spark Your Imagination'))</title>
    <link rel="icon" type="image/png" href="{{ \App\Support\MediaUrl::resolve($siteSettings['logo_url'] ?? 'uploads/branding/ndk-fashion-logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@300;400;500;600;700&family=Trirong:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/pantaloons.css') }}?v=9">
    <style>
        :root {
            --ptl-teal: {{ $siteSettings['primary_color'] ?? '#00b0b5' }};
            --ptl-yellow: {{ $siteSettings['accent_color'] ?? '#f9c922' }};
        }
    </style>
    @stack('styles')
</head>
<body>
    {{-- Mobile Announcement Strip --}}
    <div class="ptl-mobile-marquee">
        FREE SHIPPING ABOVE ₹{{ $siteSettings['free_shipping_threshold'] ?? '1000' }} | USE CODE <strong>PTEXTRA1000</strong>
    </div>

    {{-- Fixed / Sticky Exact Pantaloons Header (24px Top Bar + 90px Main Header) --}}
    <div class="ptl-sticky-wrap {{ request()->routeIs('home') ? 'is-home' : 'is-inner' }}">
        @if(!request()->routeIs('home'))
            <button type="button" class="ptl-mobile-deliver-bar" data-open-modal="ptlLocationModal">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                <span>Deliver to</span>
                <strong id="ptlMobileLocationLabel">location</strong>
                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
        @endif
        <div class="ptl-utility-bar">
            <div class="ptl-utility-inner">
                <div class="ptl-utility-links">
                    <a href="{{ route('pages.greencard') }}">GREENCARD</a>
                    <span class="ptl-utility-sep">|</span>
                    <a href="{{ route('pages.giftcard') }}">GIFT CARD</a>
                    <span class="ptl-utility-sep">|</span>
                    <a href="{{ route('pages.stores') }}">STORE LOCATOR</a>
                    <span class="ptl-utility-sep">|</span>
                    <a href="{{ route('pages.track') }}">TRACK ORDER</a>
                    <span class="ptl-utility-sep">|</span>
                    <a href="{{ route('pages.contact') }}">CONTACT</a>
                </div>
                <div class="ptl-utility-actions">
                    <button type="button" class="ptl-util-pill" data-open-modal="ptlLocationModal">
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="#00b0b5" stroke-width="2.4"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        <span id="ptlSelectedLocation">Deliver to location</span>
                        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <button type="button" class="ptl-util-pill" data-open-modal="ptlInstoreModal">
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="#00b0b5" stroke-width="2.4"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                        <span>Instore</span>
                        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    @if(!empty($siteSettings['instore_tooltip']))
                        <div class="ptl-instore-tooltip" id="ptlInstoreTooltip">
                            <button type="button" class="ptl-tooltip-close" aria-label="Close">&times;</button>
                            {{ $siteSettings['instore_tooltip'] }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <header class="ptl-header">
            <div class="ptl-header-inner">
                <div class="ptl-header-left">
                    @if(!request()->routeIs('home'))
                        <a href="{{ route('home') }}"
                           class="ptl-mobile-back-btn"
                           onclick="if (window.history.length > 1) { event.preventDefault(); window.history.back(); }"
                           aria-label="Go Back">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                        </a>
                    @endif
                    <button type="button" class="ptl-mobile-toggle" id="ptlMobileMenuOpen" aria-label="Menu">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                    </button>

                    <a href="{{ route('home') }}" class="ptl-logo-link" aria-label="{{ $siteSettings['site_name'] ?? 'NDK Fashion' }} Home">
                        <img src="{{ \App\Support\MediaUrl::resolve($siteSettings['logo_url'] ?? 'uploads/branding/ndk-fashion-logo.png') }}"
                             alt="{{ $siteSettings['site_name'] ?? 'NDK Fashion' }}"
                             class="ptl-logo-img">
                        <span class="ptl-mobile-brand-text">{{ $siteSettings['site_name'] ?? 'NDK Fashion' }}</span>
                    </a>

                    <ul class="ptl-nav">
                        @foreach($navCategories ?? [] as $navCat)
                            @php
                                $groups = $navCat->activeChildren->groupBy(fn ($c) => $c->section_group ?: 'FEATURED');
                                $isSale = strtolower($navCat->slug) === 'sale';
                            @endphp
                            <li class="ptl-nav-item">
                                <a href="{{ route('category.show', $navCat->slug) }}"
                                   class="ptl-nav-link {{ $isSale ? 'sale-link' : '' }} {{ request()->is('c/'.$navCat->slug) ? 'active' : '' }}">
                                    {{ $navCat->name }}
                                </a>

                                @if($navCat->activeChildren->isNotEmpty())
                                    <div class="ptl-mega-menu">
                                        <div class="ptl-container ptl-mega-grid">
                                            <div class="ptl-mega-cols">
                                                @foreach($groups->take(4) as $groupName => $children)
                                                    <div>
                                                        <h4 class="ptl-mega-group-title">{{ $groupName }}</h4>
                                                        <ul class="ptl-mega-links">
                                                            @foreach($children as $child)
                                                                <li><a href="{{ route('category.show', $child->slug) }}">{{ $child->name }}</a></li>
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                @endforeach
                                            </div>
                                            <div class="ptl-mega-side">
                                                <h4 class="ptl-mega-group-title">SHOP BY OCCASION</h4>
                                                <div class="ptl-occasion-chips">
                                                    @foreach(['Casual', 'Work Wear', 'Festive', 'Party'] as $occ)
                                                        <a href="{{ route('shop.index', ['occasion' => [$occ]]) }}" class="ptl-occasion-chip">{{ $occ }}</a>
                                                    @endforeach
                                                </div>
                                                <div style="margin-top:22px;padding-top:16px;border-top:1px solid #e4e4e4;">
                                                    <a href="{{ route('category.show', $navCat->slug) }}" class="ptl-view-all-link">
                                                        EXPLORE ALL {{ $navCat->name }} &rarr;
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="ptl-header-right">
                    <form action="{{ route('shop.index') }}" method="GET" class="ptl-search-form">
                        <button type="submit" class="ptl-search-btn" aria-label="Search">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        </button>
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search" class="ptl-search-input">
                    </form>

                    {{-- Mobile Top-Bar Search Trigger (Matches Video Header) --}}
                    <button type="button" class="ptl-icon-btn ptl-mobile-search-trigger" id="ptlMobileSearchTrigger" title="Search" aria-label="Search">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    </button>

                    {{-- Wishlist --}}
                    <a href="{{ route('wishlist.index') }}" class="ptl-icon-btn" title="Wishlist">
                        <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                        <span class="ptl-icon-badge js-wishlist-count" style="{{ ($wishlistCount ?? 0) > 0 ? '' : 'display:none;' }}">{{ $wishlistCount ?? 0 }}</span>
                    </a>

                    {{-- My Account (Desktop Top Bar — Mobile accesses via Drawer) --}}
                    @auth
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('customer.account') }}"
                           class="ptl-icon-btn ptl-desktop-account-icon" title="{{ auth()->user()->name }}">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        </a>
                    @else
                        <button type="button" class="ptl-icon-btn ptl-desktop-account-icon" data-open-modal="ptlLoginModal" title="Login / Register">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        </button>
                    @endauth

                    {{-- Cart --}}
                    <a href="{{ route('cart.index') }}" class="ptl-icon-btn" title="My Bag">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                        <span class="ptl-icon-badge js-cart-count" style="{{ ($cartCount ?? 0) > 0 ? '' : 'display:none;' }}">{{ $cartCount ?? 0 }}</span>
                    </a>
                </div>
            </div>

            {{-- Mobile Search Bar directly below Teal Header (Video 00:00 & 00:35-00:42) --}}
            <div class="ptl-mobile-search-bar {{ request()->routeIs('home') ? 'is-visible-home' : '' }}" id="ptlMobileSearchBar">
                <form action="{{ route('shop.index') }}" method="GET" id="ptlMobileSearchForm">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#666666" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="text" name="q" id="ptlMobileSearchInput" value="{{ request('q') }}" placeholder="Search in {{ $siteSettings['site_name'] ?? 'Store' }}" autocomplete="off">
                    <button type="button" class="ptl-mobile-search-clear" id="ptlMobileSearchClose" aria-label="Close Search">&times;</button>
                </form>
            </div>
        </header>
    </div>
    <div class="ptl-mobile-search-backdrop" id="ptlMobileSearchBackdrop"></div>

    {{-- Mobile Slide-Out Drawer --}}
    <div class="ptl-drawer-overlay" id="ptlDrawerOverlay"></div>
    <aside class="ptl-mobile-drawer" id="ptlMobileDrawer">
        <div class="ptl-drawer-head">
            <div>
                <div style="font-size:15px;font-weight:700;">{{ auth()->check() ? 'Hi, '.auth()->user()->name : 'Welcome to Pantaloons' }}</div>
                <div style="font-size:11.5px;opacity:0.9;">
                    @auth
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('customer.account') }}" style="text-decoration:underline;">View Account</a>
                    @else
                        <a href="#" data-open-modal="ptlLoginModal" style="text-decoration:underline;">Login / Register</a>
                    @endauth
                </div>
            </div>
            <button type="button" id="ptlMobileMenuClose" style="background:none;border:none;color:#fff;font-size:26px;cursor:pointer;">&times;</button>
        </div>
        <div>
            @foreach($navCategories ?? [] as $navCat)
                <div class="ptl-drawer-cat">
                    <button type="button" class="ptl-drawer-cat-btn">
                        <span>{{ $navCat->name }}</span>
                        <span>+</span>
                    </button>
                    <div class="ptl-drawer-sub">
                        <a href="{{ route('category.show', $navCat->slug) }}" style="font-weight:700;color:var(--ptl-teal);">Shop All {{ $navCat->name }}</a>
                        @foreach($navCat->activeChildren as $child)
                            <a href="{{ route('category.show', $child->slug) }}">{{ $child->name }}</a>
                        @endforeach
                    </div>
                </div>
            @endforeach
            <div style="padding:16px 18px;display:flex;flex-direction:column;gap:12px;font-size:13px;font-weight:600;color:#444;">
                <a href="{{ route('pages.greencard') }}">Pantaloons Greencard</a>
                <a href="{{ route('pages.giftcard') }}">E-Gift Card</a>
                <a href="{{ route('pages.stores') }}">Store Locator</a>
                <a href="{{ route('pages.track') }}">Track Order</a>
                <a href="{{ route('pages.contact') }}">Customer Support</a>
                <a href="{{ route('admin.login') }}" style="color:var(--ptl-teal);">Admin Dashboard</a>
            </div>
        </div>
    </aside>

    {{-- Global Flash Alerts --}}
    @if(session('success') || session('error'))
        <div class="ptl-container">
            @if(session('success'))
                <div class="ptl-alert ptl-alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="ptl-alert ptl-alert-error">{{ session('error') }}</div>
            @endif
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    {{-- EXACT OFFICIAL PANTALOONS FOOTER --}}
    <footer class="ptl-footer">
        <div class="ptl-footer-cards">
            <div class="ptl-footer-card">
                <h4>Experience Pantaloons App</h4>
                <div class="ptl-app-links">
                    <a href="{{ route('shop.index') }}">
                        <img src="https://imagescdn.pantaloons.com/img/app/brands/pantaloons/downloadapp/apple.svg" alt="App Store">
                    </a>
                    <a href="{{ route('shop.index') }}">
                        <img src="https://imagescdn.pantaloons.com/img/app/brands/pantaloons/downloadapp/google-play.svg" alt="Google Play">
                    </a>
                </div>
            </div>

            <div class="ptl-footer-card">
                <h4>Stay In Touch</h4>
                <div class="ptl-social-grid">
                    <a href="#instagram" class="ptl-social-item">
                        <span class="ptl-social-icon-circle">IG</span>
                        <span>INSTAGRAM</span>
                    </a>
                    <a href="#x" class="ptl-social-item">
                        <span class="ptl-social-icon-circle">X</span>
                        <span>X</span>
                    </a>
                    <a href="#facebook" class="ptl-social-item">
                        <span class="ptl-social-icon-circle">f</span>
                        <span>FACEBOOK</span>
                    </a>
                    <a href="#youtube" class="ptl-social-item">
                        <span class="ptl-social-icon-circle">▶</span>
                        <span>YOUTUBE</span>
                    </a>
                </div>
            </div>

            <div class="ptl-footer-card ptl-footer-talk-card">
                <h4 class="ptl-talk-heading">Talk to us</h4>
                <div class="ptl-talk-list">
                    <a href="tel:{{ $siteSettings['support_phone'] ?? '1800-103-7527' }}" class="ptl-talk-item">
                        <span class="ptl-talk-badge">📞 CALL</span>
                        <span class="ptl-talk-text">{{ $siteSettings['support_phone'] ?? '1800-103-7527' }} ({{ $siteSettings['support_hours'] ?? '10am to 10pm' }})</span>
                    </a>
                    <button type="button" class="ptl-talk-item" onclick="document.getElementById('ptlChatBox').classList.add('open')">
                        <span class="ptl-talk-badge">💬 Chat with Us</span>
                        <span class="ptl-talk-text">24/7 Instant Chatbot Support</span>
                    </button>
                    <a href="mailto:{{ $siteSettings['support_email'] ?? 'customercare@abfrl.adityabirla.com' }}" class="ptl-talk-item">
                        <span class="ptl-talk-badge">✉ Email Us</span>
                        <span class="ptl-talk-text">{{ $siteSettings['support_email'] ?? 'customercare@abfrl.adityabirla.com' }}</span>
                    </a>
                    @if(($siteSettings['whatsapp_enabled'] ?? '1') === '1' && !empty($siteSettings['whatsapp_number']))
                        @php
                            $waDigits = preg_replace('/[^0-9]/', '', $siteSettings['whatsapp_number']);
                            $waMsg = urlencode($siteSettings['whatsapp_message'] ?? 'Hi! I have a question.');
                        @endphp
                        <a href="https://wa.me/{{ $waDigits }}?text={{ $waMsg }}" target="_blank" rel="noopener" class="ptl-talk-item">
                            <span class="ptl-talk-badge" style="background:#dcfce7;color:#15803d;">🟢 WhatsApp</span>
                            <span class="ptl-talk-text">+{{ $waDigits }}</span>
                        </a>
                    @endif
                </div>
                <h4 class="ptl-news-heading">Subscribe to our newsletter</h4>
                <form action="{{ route('newsletter.subscribe') }}" method="POST" class="ptl-newsletter-pill-form">
                    @csrf
                    <span class="ptl-news-mail-ico">✉</span>
                    <input type="email" name="email" required placeholder="YOUR EMAIL ADDRESS">
                    <button type="submit">SUBSCRIBE</button>
                </form>
            </div>
        </div>

        {{-- Full-Width Official Solid Teal MORE FROM PANTALOONS Bar --}}
        <button type="button" class="ptl-teal-expand-bar" id="ptlSitemapToggle">
            <span>MORE FROM PANTALOONS</span>
            <span>−</span>
        </button>

        <div id="ptlSitemapBody">
            {{-- Payment Options White Pill --}}
            <div class="ptl-payment-pill-wrap">
                <div class="ptl-payment-pill">
                    <span style="color:#1a1f71;font-style:italic;font-size:14px;">VISA</span>
                    <span style="color:#eb001b;">Mastercard</span>
                    <span style="color:#00796b;">UPI</span>
                    <span style="color:#004c97;">RuPay</span>
                    <span style="color:#333;">Cash on Delivery</span>
                </div>
            </div>

            <div class="ptl-sitemap-grid">
                <div class="ptl-sitemap-col">
                    <h5>WOMEN</h5>
                    <ul>
                        <li><a href="{{ route('category.show', 'women-westernwear') }}">Westernwear</a></li>
                        <li><a href="{{ route('category.show', 'women-dresses') }}">Dresses &amp; Jumpsuits</a></li>
                        <li><a href="{{ route('category.show', 'women-tops') }}">Tops &amp; T-Shirts</a></li>
                        <li><a href="{{ route('category.show', 'women-winterwear') }}">Winterwear &amp; Coats</a></li>
                        <li><a href="{{ route('category.show', 'women-kurtas') }}">Ethnicwear &amp; Kurtas</a></li>
                    </ul>
                </div>
                <div class="ptl-sitemap-col">
                    <h5>MEN</h5>
                    <ul>
                        <li><a href="{{ route('category.show', 'men-casualwear') }}">Casualwear</a></li>
                        <li><a href="{{ route('category.show', 'men-sweatshirts') }}">Sweatshirts &amp; Hoodies</a></li>
                        <li><a href="{{ route('category.show', 'men-jackets') }}">Jackets &amp; Blazers</a></li>
                        <li><a href="{{ route('category.show', 'men-jeans') }}">Jeans &amp; Chinos</a></li>
                        <li><a href="{{ route('category.show', 'men-ethnicwear') }}">Ethnicwear</a></li>
                    </ul>
                </div>
                <div class="ptl-sitemap-col">
                    <h5>KIDS</h5>
                    <ul>
                        <li><a href="{{ route('category.show', 'boys-wear') }}">Boys Wear</a></li>
                        <li><a href="{{ route('category.show', 'girls-wear') }}">Girls Wear</a></li>
                        <li><a href="{{ route('category.show', 'baby-wear') }}">Infants &amp; Baby</a></li>
                        <li><a href="{{ route('category.show', 'kids') }}">All Kids Styles</a></li>
                    </ul>
                </div>
                <div class="ptl-sitemap-col">
                    <h5>HOME &amp; BRANDS</h5>
                    <ul>
                        <li><a href="{{ route('category.show', 'home-living') }}">Home &amp; Living</a></li>
                        <li><a href="{{ route('brand.show', 'akkriti') }}">Akkriti</a></li>
                        <li><a href="{{ route('brand.show', 'honey') }}">Honey</a></li>
                        <li><a href="{{ route('brand.show', 'people') }}">People</a></li>
                        <li><a href="{{ route('brand.show', 'annabelle') }}">Annabelle</a></li>
                    </ul>
                </div>
                <div class="ptl-sitemap-col">
                    <h5>ABOUT</h5>
                    <ul>
                        <li><a href="{{ route('pages.greencard') }}">Pantaloons Greencard</a></li>
                        <li><a href="{{ route('pages.giftcard') }}">Pantaloons Gift Card</a></li>
                        <li><a href="{{ route('pages.stores') }}">Store Locator</a></li>
                        <li><a href="{{ route('category.show', 'sale') }}">Sale &amp; Offers</a></li>
                    </ul>
                </div>
                <div class="ptl-sitemap-col">
                    <h5>CUSTOMER</h5>
                    <ul>
                        <li><a href="{{ route('pages.track') }}">Track Order</a></li>
                        <li><a href="{{ route('pages.contact') }}">Customer Support</a></li>
                        <li><a href="{{ route('cart.index') }}">My Shopping Bag</a></li>
                        <li><a href="{{ route('wishlist.index') }}">My Wishlist</a></li>
                        <li><a href="{{ route('admin.login') }}" style="color:var(--ptl-teal);font-weight:700;">Admin Dashboard</a></li>
                    </ul>
                </div>
            </div>

            <div class="ptl-seo-block">
                <h5>{{ $siteSettings['seo_title'] ?? 'Pantaloons Online Store – Spark Your Imagination' }}</h5>
                <p style="margin:0;">{{ $siteSettings['seo_description'] ?? '' }}</p>
            </div>
        </div>

        <div class="ptl-legal-bar">
            <div style="display:flex;gap:18px;">
                <a href="{{ route('pages.contact') }}">Privacy Policy</a>
                <a href="{{ route('pages.contact') }}">Terms &amp; Conditions</a>
                <a href="{{ route('admin.login') }}" style="color:var(--ptl-teal);font-weight:600;">Admin Panel</a>
            </div>
            <div>{{ $siteSettings['copyright_text'] ?? 'Copyright Aditya Birla Fashion & Retail Limited. All Rights Reserved.' }}</div>
        </div>
    </footer>

    {{-- Login / Register Modal --}}
    <div class="ptl-modal-backdrop {{ session('open_login_modal') ? 'open' : '' }}" id="ptlLoginModal">
        <div class="ptl-login-modal">
            <div class="ptl-login-arc"></div>
            <button type="button" class="ptl-modal-close" data-close-modal="ptlLoginModal">&times;</button>
            <div class="ptl-login-body">
                <h2 style="font-family:var(--font-serif);font-size:26px;font-weight:500;margin:0 0 6px;">Login/Register</h2>
                <p style="font-size:13px;color:#666;margin:0 0 18px;">Unlock Greencard points, express checkout &amp; order tracking.</p>
                <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:20px;font-size:12.5px;color:#333;">
                    <div><span style="color:var(--ptl-teal);font-weight:700;">✓</span> Easy Returns: 30 Days Standard, 90 Days with Greencard</div>
                    <div><span style="color:var(--ptl-teal);font-weight:700;">✓</span> Exclusive deals and additional member benefits</div>
                    <div><span style="color:var(--ptl-teal);font-weight:700;">✓</span> Easy order tracking &amp; instant Instore pickup</div>
                </div>
                <form action="{{ route('customer.login') }}" method="POST">
                    @csrf
                    <div style="margin-bottom:12px;">
                        <input type="text" name="name" placeholder="Your Full Name (Optional)"
                               style="width:100%;border:1px solid #d5d5d5;border-radius:999px;padding:11px 18px;font-size:13.5px;outline:none;">
                    </div>
                    <div style="margin-bottom:16px;">
                        <input type="tel" name="phone" required minlength="10" maxlength="15" placeholder="Enter Mobile Number*"
                               style="width:100%;border:1px solid #d5d5d5;border-radius:999px;padding:11px 18px;font-size:13.5px;outline:none;">
                    </div>
                    <button type="submit" class="ptl-btn-pill" style="width:100%;padding:12px;">GET OTP &amp; LOGIN</button>
                </form>
                <div style="text-align:center;margin-top:16px;font-size:12px;color:#777;">
                    Store administrator? <a href="{{ route('admin.login') }}" style="color:var(--ptl-teal);font-weight:600;">Login to Admin Dashboard</a>
                </div>
            </div>
        </div>
    </div>

    {{-- Location Modal --}}
    <div class="ptl-modal-backdrop" id="ptlLocationModal">
        <div class="ptl-login-modal">
            <div class="ptl-login-arc"></div>
            <button type="button" class="ptl-modal-close" data-close-modal="ptlLocationModal">&times;</button>
            <div class="ptl-login-body">
                <h3 style="font-family:var(--font-serif);font-size:22px;margin:0 0 8px;">Deliver to Location</h3>
                <p style="font-size:13px;color:#666;margin:0 0 16px;">Enter your 6-digit Indian pincode to check express delivery &amp; nearby store pickup.</p>
                <div style="display:flex;gap:8px;">
                    <input type="text" id="ptlModalPin" maxlength="6" placeholder="e.g. 400070"
                           style="flex:1;border:1px solid #d5d5d5;border-radius:999px;padding:10px 16px;font-size:13.5px;outline:none;">
                    <button type="button" class="ptl-btn-pill" onclick="
                        const p = document.getElementById('ptlModalPin').value.trim();
                        if(p.length===6){
                            document.getElementById('ptlSelectedLocation').textContent = 'Deliver to ' + p;
                            const ml = document.getElementById('ptlMobileLocationLabel');
                            if (ml) ml.textContent = p;
                            ptlCloseModal('ptlLocationModal');
                            ptlToast('Delivery pincode set to ' + p + ' (Express Delivery Available!)');
                        } else { ptlToast('Please enter a valid 6-digit pincode'); }
                    ">APPLY</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Instore Modal --}}
    <div class="ptl-modal-backdrop" id="ptlInstoreModal">
        <div class="ptl-login-modal" style="max-width:520px;">
            <div class="ptl-login-arc"></div>
            <button type="button" class="ptl-modal-close" data-close-modal="ptlInstoreModal">&times;</button>
            <div class="ptl-login-body">
                <h3 style="font-family:var(--font-serif);font-size:22px;margin:0 0 6px;">Shop Instore — Select Store</h3>
                <p style="font-size:13px;color:#666;margin:0 0 14px;">Reserve online and pick up from your nearest Pantaloons flagship store.</p>
                <div style="display:flex;flex-direction:column;gap:10px;max-height:280px;overflow-y:auto;">
                    @foreach($headerStores ?? [] as $store)
                        <div style="border:1px solid #e6e6e6;border-radius:10px;padding:12px 14px;display:flex;justify-content:space-between;align-items:center;gap:10px;">
                            <div>
                                <div style="font-weight:700;font-size:13.5px;">{{ $store->name }}</div>
                                <div style="font-size:12px;color:#666;">{{ $store->city }} - {{ $store->pincode }} | {{ $store->timings }}</div>
                            </div>
                            <button type="button" class="ptl-btn-pill ptl-btn-outline" style="padding:6px 14px;font-size:11px;"
                                    onclick="ptlCloseModal('ptlInstoreModal');ptlToast('Selected {{ addslashes($store->name) }} for Instore Pickup!');">
                                SELECT
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Floating WhatsApp Quick Chat (when enabled) --}}
    @if(($siteSettings['whatsapp_enabled'] ?? '1') === '1' && !empty($siteSettings['whatsapp_number']))
        @php
            $waDigitsFloat = preg_replace('/[^0-9]/', '', $siteSettings['whatsapp_number']);
            $waMsgFloat = urlencode($siteSettings['whatsapp_message'] ?? 'Hi! I would like to know more.');
        @endphp
        <a href="https://wa.me/{{ $waDigitsFloat }}?text={{ $waMsgFloat }}"
           target="_blank"
           rel="noopener"
           aria-label="Chat on WhatsApp"
           title="Chat on WhatsApp"
           style="position:fixed;right:22px;bottom:86px;width:52px;height:52px;border-radius:50%;background:#25D366;color:#fff;display:inline-flex;align-items:center;justify-content:center;box-shadow:0 8px 24px rgba(37,211,102,0.4);z-index:950;transition:transform 0.2s;">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor"><path d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.46 0 .1 5.36.1 11.96c0 2.11.55 4.17 1.6 5.98L0 24l6.23-1.63a11.93 11.93 0 0 0 5.83 1.49h.01c6.6 0 11.96-5.36 11.96-11.96 0-3.19-1.24-6.19-3.51-8.42zm-8.46 18.36h-.01a9.9 9.9 0 0 1-5.05-1.38l-.36-.22-3.7.97.99-3.61-.24-.37a9.89 9.89 0 0 1-1.52-5.27c0-5.47 4.45-9.92 9.93-9.92 2.65 0 5.14 1.03 7.01 2.91a9.86 9.86 0 0 1 2.91 7.01c0 5.47-4.45 9.9-9.96 9.9zm5.44-7.43c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.49 0 1.46 1.07 2.88 1.22 3.08.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.22 1.35.19 1.86.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35z"/></svg>
        </a>
    @endif

    {{-- Floating Teal Chat FAB --}}
    <button type="button" class="ptl-chat-fab" id="ptlChatFab" aria-label="Chat with Pantaloons">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2z"/></svg>
    </button>
    <div class="ptl-chat-box" id="ptlChatBox">
        <div style="background:var(--ptl-teal);color:#fff;padding:14px 16px;display:flex;justify-content:space-between;align-items:center;">
            <div>
                <div style="font-weight:700;font-size:14px;">Pantaloons Style Care</div>
                <div style="font-size:11px;opacity:0.9;">24/7 Instant Assistant</div>
            </div>
            <button type="button" id="ptlChatClose" style="background:none;border:none;color:#fff;font-size:22px;cursor:pointer;">&times;</button>
        </div>
        <div style="padding:14px;font-size:13px;background:#fafafa;min-height:170px;">
            <div style="background:#fff;border:1px solid #ececec;border-radius:10px;padding:10px 12px;margin-bottom:10px;">
                Hi! Welcome to Pantaloons. How can we help you today?
            </div>
            <div style="display:flex;flex-direction:column;gap:7px;">
                <a href="{{ route('pages.track') }}" class="ptl-occasion-chip" style="text-align:center;">Track My Order</a>
                <a href="{{ route('category.show', 'sale') }}" class="ptl-occasion-chip" style="text-align:center;">Today's Best Deals &amp; Coupons</a>
                <a href="{{ route('pages.stores') }}" class="ptl-occasion-chip" style="text-align:center;">Find Nearest Pantaloons Store</a>
                <a href="{{ route('pages.contact') }}" class="ptl-occasion-chip" style="text-align:center;">Contact Support Team</a>
            </div>
        </div>
    </div>

    {{-- Global Quick View Modal (EXACT Pantaloons 960px Layout) --}}
    <div class="ptl-modal-backdrop" id="ptlQuickViewModal">
        <div class="ptl-login-modal" style="max-width:960px;border-radius:12px;">
            <button type="button" class="ptl-modal-close" data-close-modal="ptlQuickViewModal" style="top:12px;right:14px;z-index:10;">&times;</button>
            <div class="ptl-login-body" id="ptlQuickViewBody" style="padding:26px 28px;"></div>
        </div>
    </div>

    <script src="{{ asset('js/pantaloons.js') }}?v=8"></script>
    @stack('scripts')
</body>
</html>
