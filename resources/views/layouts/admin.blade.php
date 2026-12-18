<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ $adminSiteSettings['site_name'] ?? 'NDK Fashion' }} Admin</title>
    <link rel="icon" type="image/png" href="{{ \App\Support\MediaUrl::resolve($adminSiteSettings['logo_url'] ?? 'uploads/branding/ndk-fashion-logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v=5">
</head>
<body>
@php
    $brandName = $adminSiteSettings['site_name'] ?? 'NDK Fashion';
    $brandLogo = \App\Support\MediaUrl::resolve($adminSiteSettings['logo_url'] ?? 'uploads/branding/ndk-fashion-logo.png');
    $unseenCount = $unseenOrdersCount ?? 0;
    $unseenList = $unseenOrdersPreview ?? collect();
    $unreadMsgs = $unreadMessagesCount ?? 0;
@endphp

<div class="adm-shell">
    <div class="adm-backdrop" id="admBackdrop" onclick="admToggleSidebar(false)"></div>

    {{-- Colorful Left Slide Sidebar --}}
    <aside class="adm-sidebar" id="admSidebar">
        <div class="adm-brand">
            <a href="{{ route('admin.dashboard') }}" class="adm-brand-badge">
                <img src="{{ $brandLogo }}" alt="{{ $brandName }}" class="adm-brand-logo">
                <div style="min-width:0;">
                    <div style="font-size:15px;font-weight:800;letter-spacing:0.4px;color:#fff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ strtoupper($brandName) }}</div>
                    <div style="font-size:11px;color:#67e8f9;font-weight:700;">Store Control Panel</div>
                </div>
            </a>
            <button type="button" onclick="admToggleSidebar(false)" class="adm-mobile-btn" style="background:rgba(255,255,255,0.12);color:#fff;border:none;" aria-label="Close Menu">&times;</button>
        </div>

        <nav class="adm-nav-scroll">
            <div class="adm-nav-label">Command Center</div>
            <a href="{{ route('admin.dashboard') }}" class="adm-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="adm-nav-link-main"><span class="adm-ico ico-cyan">🏠</span> <span>Dashboard</span></span>
            </a>
            <a href="{{ route('admin.orders.index') }}" class="adm-nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" id="admSidebarOrdersLink">
                <span class="adm-nav-link-main"><span class="adm-ico ico-rose">🛍️</span> <span>Orders</span></span>
                <span class="adm-notif-pill" id="admSidebarOrderBadge" style="{{ $unseenCount > 0 ? '' : 'display:none;' }}">{{ $unseenCount }}</span>
            </a>

            <div class="adm-nav-label">Catalog &amp; Storefront</div>
            <a href="{{ route('admin.products.index') }}" class="adm-nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                <span class="adm-nav-link-main"><span class="adm-ico ico-violet">👗</span> <span>Products</span></span>
            </a>
            <a href="{{ route('admin.categories.index') }}" class="adm-nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <span class="adm-nav-link-main"><span class="adm-ico ico-emerald">🗂️</span> <span>Categories &amp; Menu</span></span>
            </a>
            <a href="{{ route('admin.brands.index') }}" class="adm-nav-link {{ request()->routeIs('admin.brands.*') ? 'active' : '' }}">
                <span class="adm-nav-link-main"><span class="adm-ico ico-amber">🏷️</span> <span>Brands</span></span>
            </a>
            <a href="{{ route('admin.banners.index') }}" class="adm-nav-link {{ request()->routeIs('admin.banners.*') ? 'active' : '' }}">
                <span class="adm-nav-link-main"><span class="adm-ico ico-pink">🎨</span> <span>Banners &amp; Sections</span></span>
            </a>
            <a href="{{ route('admin.coupons.index') }}" class="adm-nav-link {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}">
                <span class="adm-nav-link-main"><span class="adm-ico ico-orange">🎟️</span> <span>Coupons &amp; Offers</span></span>
            </a>

            <div class="adm-nav-label">Payments &amp; Delivery</div>
            <a href="{{ route('admin.payments.index') }}" class="adm-nav-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                <span class="adm-nav-link-main"><span class="adm-ico ico-lime">💳</span> <span>Payments &amp; Razorpay</span></span>
            </a>
            <a href="{{ route('admin.shipping.index') }}" class="adm-nav-link {{ request()->routeIs('admin.shipping.*') ? 'active' : '' }}">
                <span class="adm-nav-link-main"><span class="adm-ico ico-blue">🚀</span> <span>Delivery &amp; Shiprocket</span></span>
            </a>
            <a href="{{ route('admin.stores.index') }}" class="adm-nav-link {{ request()->routeIs('admin.stores.*') ? 'active' : '' }}">
                <span class="adm-nav-link-main"><span class="adm-ico ico-teal">📍</span> <span>Stores &amp; Pickup</span></span>
            </a>

            <div class="adm-nav-label">Customers &amp; Support</div>
            <a href="{{ route('admin.customers.index') }}" class="adm-nav-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
                <span class="adm-nav-link-main"><span class="adm-ico ico-indigo">👥</span> <span>Customers</span></span>
            </a>
            <a href="{{ route('admin.reviews.index') }}" class="adm-nav-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                <span class="adm-nav-link-main"><span class="adm-ico ico-amber">⭐</span> <span>Reviews</span></span>
            </a>
            <a href="{{ route('admin.messages.index') }}" class="adm-nav-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
                <span class="adm-nav-link-main"><span class="adm-ico ico-rose">💬</span> <span>Support Inbox</span></span>
                @if($unreadMsgs > 0)
                    <span class="adm-notif-pill is-amber">{{ $unreadMsgs }}</span>
                @endif
            </a>
            <a href="{{ route('admin.subscribers.index') }}" class="adm-nav-link {{ request()->routeIs('admin.subscribers.*') ? 'active' : '' }}">
                <span class="adm-nav-link-main"><span class="adm-ico ico-cyan">✉️</span> <span>Newsletter List</span></span>
            </a>

            <div class="adm-nav-label">Website &amp; Account</div>
            <a href="{{ route('admin.settings.index') }}" class="adm-nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <span class="adm-nav-link-main"><span class="adm-ico ico-purple">⚙️</span> <span>Logo, WhatsApp &amp; Settings</span></span>
            </a>
        </nav>

        <div style="padding:14px 16px;border-top:1px solid rgba(255,255,255,0.1);display:flex;align-items:center;justify-content:space-between;gap:10px;background:rgba(0,0,0,0.18);">
            <div style="min-width:0;">
                <div style="font-size:13px;font-weight:700;color:#fff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ auth()->user()->name }}</div>
                <div style="font-size:11px;color:#94a3b8;">@{{ auth()->user()->username }}</div>
            </div>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="adm-btn adm-btn-sm" style="background:rgba(244,63,94,0.24);color:#fda4af;">Logout</button>
            </form>
        </div>
    </aside>

    {{-- Right Workspace --}}
    <div class="adm-main">
        <header class="adm-topbar">
            <div class="adm-topbar-left">
                <button type="button" class="adm-mobile-btn" onclick="admToggleSidebar(true)" aria-label="Open Menu">☰</button>
                <h1 class="adm-topbar-title">@yield('page_title', 'Dashboard')</h1>
            </div>

            <div class="adm-topbar-actions">
                {{-- Live Order Notification Bell --}}
                <div style="position:relative;">
                    <button type="button"
                            id="admBellBtn"
                            class="adm-bell-btn {{ $unseenCount > 0 ? 'has-alerts' : '' }}"
                            onclick="admToggleNotifDropdown()"
                            title="Incoming Order Notifications">
                        🔔
                        <span class="adm-bell-count" id="admTopbarBellCount" style="{{ $unseenCount > 0 ? '' : 'display:none;' }}">{{ $unseenCount }}</span>
                    </button>

                    <div class="adm-notif-dropdown" id="admNotifDropdown">
                        <div style="padding:14px 16px;background:linear-gradient(135deg,#0f172a,#312e81);color:#fff;display:flex;align-items:center;justify-content:space-between;">
                            <div>
                                <div style="font-weight:800;font-size:13.5px;">Order Notifications</div>
                                <div style="font-size:11px;color:#cbd5e1;" id="admNotifSubtitle">{{ $unseenCount > 0 ? $unseenCount.' new confirmed/pending order(s)' : 'All caught up!' }}</div>
                            </div>
                            <form action="{{ route('admin.orders.mark-seen') }}" method="POST">
                                @csrf
                                <button type="submit" style="background:rgba(255,255,255,0.16);color:#fff;border:none;border-radius:8px;padding:5px 9px;font-size:11px;font-weight:700;cursor:pointer;">Mark All Seen</button>
                            </form>
                        </div>
                        <div id="admNotifList" style="max-height:300px;overflow-y:auto;">
                            @forelse($unseenList as $newOrder)
                                <a href="{{ route('admin.orders.show', $newOrder) }}" style="display:flex;justify-content:space-between;align-items:center;gap:10px;padding:12px 16px;border-bottom:1px solid #f1f5f9;">
                                    <div style="min-width:0;">
                                        <div style="font-weight:800;font-size:13px;color:#dc2626;">🔴 {{ $newOrder->order_number }}</div>
                                        <div style="font-size:12px;color:#334155;">{{ $newOrder->customer_name }} • {{ strtoupper($newOrder->payment_method) }}</div>
                                        <div style="font-size:11px;color:#64748b;">{{ $newOrder->created_at?->diffForHumans() }}</div>
                                    </div>
                                    <div style="text-align:right;flex-shrink:0;">
                                        <div style="font-weight:800;font-size:13px;">₹{{ number_format((float)$newOrder->total_amount, 0) }}</div>
                                        <span class="adm-badge badge-red" style="font-size:10px;">{{ $newOrder->status }}</span>
                                    </div>
                                </a>
                            @empty
                                <div style="padding:24px 16px;text-align:center;color:#64748b;font-size:13px;">No unread order alerts right now.</div>
                            @endforelse
                        </div>
                        <a href="{{ route('admin.orders.index') }}" style="display:block;text-align:center;padding:11px;background:#f8fafc;font-weight:700;font-size:12.5px;color:#4f46e5;border-top:1px solid #e2e8f0;">
                            Open Orders Management &rarr;
                        </a>
                    </div>
                </div>

                <a href="{{ route('admin.products.create') }}" class="adm-btn adm-btn-primary adm-btn-sm adm-hide-mobile">+ Add Product</a>
                <a href="{{ route('home') }}" target="_blank" class="adm-btn adm-btn-light adm-btn-sm">Storefront ↗</a>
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

{{-- Mobile Bottom Quick Navigation Dock --}}
<nav class="adm-mobile-dock" aria-label="Mobile Quick Navigation">
    <button type="button" class="adm-dock-item" onclick="admToggleSidebar(true)">
        <span style="font-size:17px;">☰</span><span>Menu</span>
    </button>
    <a href="{{ route('admin.dashboard') }}" class="adm-dock-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <span style="font-size:17px;">🏠</span><span>Home</span>
    </a>
    <a href="{{ route('admin.orders.index') }}" class="adm-dock-item {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
        <span style="font-size:17px;">🛍️</span><span>Orders</span>
        <span class="adm-bell-count" id="admMobileDockBadge" style="top:2px;right:2px;{{ $unseenCount > 0 ? '' : 'display:none;' }}">{{ $unseenCount }}</span>
    </a>
    <a href="{{ route('admin.products.index') }}" class="adm-dock-item {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
        <span style="font-size:17px;">👗</span><span>Products</span>
    </a>
    <a href="{{ route('admin.payments.index') }}" class="adm-dock-item {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
        <span style="font-size:17px;">💳</span><span>Pay</span>
    </a>
</nav>

<script>
function admToggleSidebar(open) {
    document.getElementById('admSidebar')?.classList.toggle('open', open);
    document.getElementById('admBackdrop')?.classList.toggle('open', open);
}

function admToggleNotifDropdown() {
    document.getElementById('admNotifDropdown')?.classList.toggle('open');
}

document.addEventListener('click', function (e) {
    const dd = document.getElementById('admNotifDropdown');
    const btn = document.getElementById('admBellBtn');
    if (dd && btn && !dd.contains(e.target) && !btn.contains(e.target)) {
        dd.classList.remove('open');
    }
});

// Live Order Notification Polling
setInterval(function () {
    fetch('{{ route('admin.notifications.orders') }}', { headers: { 'Accept': 'application/json' } })
        .then(r => r.ok ? r.json() : null)
        .then(data => {
            if (!data) return;
            const c = Number(data.unseen_count || 0);
            ['admSidebarOrderBadge', 'admTopbarBellCount', 'admMobileDockBadge'].forEach(id => {
                const el = document.getElementById(id);
                if (!el) return;
                el.textContent = c;
                el.style.display = c > 0 ? 'inline-flex' : 'none';
            });
            const bell = document.getElementById('admBellBtn');
            if (bell) bell.classList.toggle('has-alerts', c > 0);
            const sub = document.getElementById('admNotifSubtitle');
            if (sub) sub.textContent = c > 0 ? `${c} new confirmed/pending order(s)` : 'All caught up!';
            const list = document.getElementById('admNotifList');
            if (list && Array.isArray(data.orders)) {
                if (data.orders.length === 0) {
                    list.innerHTML = '<div style="padding:24px 16px;text-align:center;color:#64748b;font-size:13px;">No unread order alerts right now.</div>';
                } else {
                    list.innerHTML = data.orders.map(o => `
                        <a href="${o.url}" style="display:flex;justify-content:space-between;align-items:center;gap:10px;padding:12px 16px;border-bottom:1px solid #f1f5f9;">
                            <div style="min-width:0;">
                                <div style="font-weight:800;font-size:13px;color:#dc2626;">🔴 ${o.order_number}</div>
                                <div style="font-size:12px;color:#334155;">${o.customer_name} • ${o.payment_method}</div>
                                <div style="font-size:11px;color:#64748b;">${o.time}</div>
                            </div>
                            <div style="text-align:right;flex-shrink:0;">
                                <div style="font-weight:800;font-size:13px;">₹${o.total_amount}</div>
                                <span class="adm-badge badge-red" style="font-size:10px;">${o.status}</span>
                            </div>
                        </a>
                    `).join('');
                }
            }
        }).catch(() => {});
}, 15000);
</script>
@stack('scripts')
</body>
</html>
