<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Pantaloons Admin</title>
    <link rel="icon" type="image/png" href="{{ asset('uploads/branding/ndk-fashion-logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v=2">
</head>
<body>
<div class="adm-shell">
    <div class="adm-backdrop" id="admBackdrop" onclick="admToggleSidebar(false)"></div>

    {{-- Colorful Left Slide Sidebar --}}
    <aside class="adm-sidebar" id="admSidebar">
        <div class="adm-brand">
            <a href="{{ route('admin.dashboard') }}" class="adm-brand-badge">
                <img src="{{ asset('uploads/branding/ndk-fashion-logo.png') }}" alt="NDK Fashion" class="adm-brand-logo">
                <div>
                    <div style="font-size:15px;font-weight:800;letter-spacing:0.6px;color:#fff;">PANTALOONS</div>
                    <div style="font-size:11px;color:#67e8f9;font-weight:600;">Dynamic Admin CMS</div>
                </div>
            </a>
            <button type="button" onclick="admToggleSidebar(false)" class="adm-mobile-btn" style="background:rgba(255,255,255,0.1);color:#fff;border:none;">&times;</button>
        </div>

        <nav class="adm-nav-scroll">
            <div class="adm-nav-label">Overview</div>
            <a href="{{ route('admin.dashboard') }}" class="adm-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="adm-ico ico-cyan">📊</span> <span>Dashboard</span>
            </a>

            <div class="adm-nav-label">Catalog &amp; Merchandising</div>
            <a href="{{ route('admin.products.index') }}" class="adm-nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                <span class="adm-ico ico-violet">👗</span> <span>Products</span>
            </a>
            <a href="{{ route('admin.categories.index') }}" class="adm-nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <span class="adm-ico ico-emerald">🗂️</span> <span>Categories &amp; Menu</span>
            </a>
            <a href="{{ route('admin.brands.index') }}" class="adm-nav-link {{ request()->routeIs('admin.brands.*') ? 'active' : '' }}">
                <span class="adm-ico ico-amber">🏷️</span> <span>Brands You Love</span>
            </a>
            <a href="{{ route('admin.banners.index') }}" class="adm-nav-link {{ request()->routeIs('admin.banners.*') ? 'active' : '' }}">
                <span class="adm-ico ico-pink">🎨</span> <span>Banners &amp; Sections</span>
            </a>

            <div class="adm-nav-label">Sales &amp; Promotions</div>
            <a href="{{ route('admin.orders.index') }}" class="adm-nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                <span class="adm-ico ico-blue">🛍️</span> <span>Orders</span>
            </a>
            <a href="{{ route('admin.coupons.index') }}" class="adm-nav-link {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}">
                <span class="adm-ico ico-orange">🎟️</span> <span>Coupons &amp; Offers</span>
            </a>
            <a href="{{ route('admin.stores.index') }}" class="adm-nav-link {{ request()->routeIs('admin.stores.*') ? 'active' : '' }}">
                <span class="adm-ico ico-teal">📍</span> <span>Stores &amp; Pickup</span>
            </a>

            <div class="adm-nav-label">Customers &amp; Engagement</div>
            <a href="{{ route('admin.customers.index') }}" class="adm-nav-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
                <span class="adm-ico ico-indigo">👥</span> <span>Customers</span>
            </a>
            <a href="{{ route('admin.subscribers.index') }}" class="adm-nav-link {{ request()->routeIs('admin.subscribers.*') ? 'active' : '' }}">
                <span class="adm-ico ico-cyan">✉️</span> <span>Newsletter List</span>
            </a>
            <a href="{{ route('admin.reviews.index') }}" class="adm-nav-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                <span class="adm-ico ico-amber">⭐</span> <span>Product Reviews</span>
            </a>
            <a href="{{ route('admin.messages.index') }}" class="adm-nav-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
                <span class="adm-ico ico-rose">💬</span> <span>Support Inbox</span>
            </a>

            <div class="adm-nav-label">Configuration</div>
            <a href="{{ route('admin.settings.index') }}" class="adm-nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <span class="adm-ico ico-purple">⚙️</span> <span>Site Settings</span>
            </a>
        </nav>

        <div style="padding:14px 16px;border-top:1px solid rgba(255,255,255,0.1);display:flex;align-items:center;justify-content:space-between;gap:10px;">
            <div>
                <div style="font-size:13px;font-weight:700;color:#fff;">{{ auth()->user()->name }}</div>
                <div style="font-size:11px;color:#94a3b8;">{{ auth()->user()->username }}</div>
            </div>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="adm-btn adm-btn-sm" style="background:rgba(244,63,94,0.22);color:#fda4af;">Logout</button>
            </form>
        </div>
    </aside>

    {{-- Right Content Area --}}
    <div class="adm-main">
        <header class="adm-topbar">
            <div style="display:flex;align-items:center;gap:12px;">
                <button type="button" class="adm-mobile-btn" onclick="admToggleSidebar(true)" aria-label="Menu">☰</button>
                <h1 style="font-size:18px;font-weight:800;margin:0;color:#0f172a;">@yield('page_title', 'Dashboard')</h1>
            </div>
            <div style="display:flex;align-items:center;gap:10px;">
                <a href="{{ route('admin.products.create') }}" class="adm-btn adm-btn-primary adm-btn-sm">+ Add Product</a>
                <a href="{{ route('home') }}" target="_blank" class="adm-btn adm-btn-light adm-btn-sm">View Storefront ↗</a>
            </div>
        </header>

        <div class="adm-content">
            @if(session('success'))
                <div class="adm-alert adm-alert-success">✓ {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="adm-alert adm-alert-error">⚠ {{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="adm-alert adm-alert-error">
                    @foreach($errors->all() as $err)
                        <div>• {{ $err }}</div>
                    @endforeach
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</div>

<script>
function admToggleSidebar(open) {
    document.getElementById('admSidebar')?.classList.toggle('open', open);
    document.getElementById('admBackdrop')?.classList.toggle('open', open);
}
</script>
</body>
</html>
