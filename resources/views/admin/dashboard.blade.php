@extends('layouts.admin')

@section('title', 'Dashboard Overview')
@section('page_title', 'Executive Dashboard')

@section('content')
{{-- 4 Colorful Gradient KPI Cards --}}
<div class="adm-kpi-grid">
    <div class="adm-kpi kpi-teal">
        <div class="adm-kpi-label">TOTAL REVENUE</div>
        <div class="adm-kpi-val">₹ {{ number_format($stats['revenue'], 0) }}</div>
        <div class="adm-kpi-sub">{{ $stats['orders_count'] }} total orders ({{ $stats['pending_orders'] }} active)</div>
    </div>
    <div class="adm-kpi kpi-violet">
        <div class="adm-kpi-label">CATALOG PRODUCTS</div>
        <div class="adm-kpi-val">{{ $stats['products_count'] }}</div>
        <div class="adm-kpi-sub">{{ $stats['categories_count'] }} categories • {{ $stats['brands_count'] }} brands</div>
    </div>
    <div class="adm-kpi kpi-rose">
        <div class="adm-kpi-label">HOMEPAGE BANNERS</div>
        <div class="adm-kpi-val">{{ $stats['banners_count'] }}</div>
        <div class="adm-kpi-sub">{{ $stats['coupons_count'] }} active promo coupons</div>
    </div>
    <div class="adm-kpi kpi-amber">
        <div class="adm-kpi-label">CUSTOMERS &amp; LEADS</div>
        <div class="adm-kpi-val">{{ $stats['customers_count'] }}</div>
        <div class="adm-kpi-sub">{{ $stats['subscribers_count'] }} subscribers • {{ $stats['unread_messages'] }} new inbox</div>
    </div>
</div>

{{-- Quick Actions Bar --}}
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:12px;margin-bottom:24px;">
    <a href="{{ route('admin.products.create') }}" class="adm-card" style="margin:0;padding:14px 16px;display:flex;align-items:center;gap:12px;">
        <span style="width:38px;height:38px;border-radius:11px;background:#ede9fe;color:#6d28d9;display:inline-flex;align-items:center;justify-content:center;font-size:18px;">➕</span>
        <div><div style="font-weight:700;">New Product</div><div style="font-size:11.5px;color:#64748b;">Add to storefront</div></div>
    </a>
    <a href="{{ route('admin.banners.index') }}" class="adm-card" style="margin:0;padding:14px 16px;display:flex;align-items:center;gap:12px;">
        <span style="width:38px;height:38px;border-radius:11px;background:#fce7f3;color:#be185d;display:inline-flex;align-items:center;justify-content:center;font-size:18px;">🖼️</span>
        <div><div style="font-weight:700;">Edit Banners</div><div style="font-size:11.5px;color:#64748b;">Hero &amp; lookbooks</div></div>
    </a>
    <a href="{{ route('admin.orders.index') }}" class="adm-card" style="margin:0;padding:14px 16px;display:flex;align-items:center;gap:12px;">
        <span style="width:38px;height:38px;border-radius:11px;background:#dbeafe;color:#1d4ed8;display:inline-flex;align-items:center;justify-content:center;font-size:18px;">📦</span>
        <div><div style="font-weight:700;">Manage Orders</div><div style="font-size:11.5px;color:#64748b;">Update statuses</div></div>
    </a>
    <a href="{{ route('admin.coupons.create') }}" class="adm-card" style="margin:0;padding:14px 16px;display:flex;align-items:center;gap:12px;">
        <span style="width:38px;height:38px;border-radius:11px;background:#ffedd5;color:#c2410c;display:inline-flex;align-items:center;justify-content:center;font-size:18px;">🎟️</span>
        <div><div style="font-weight:700;">Create Coupon</div><div style="font-size:11.5px;color:#64748b;">Boost conversion</div></div>
    </a>
    <a href="{{ route('admin.settings.index') }}" class="adm-card" style="margin:0;padding:14px 16px;display:flex;align-items:center;gap:12px;">
        <span style="width:38px;height:38px;border-radius:11px;background:#ccfbf1;color:#0f766e;display:inline-flex;align-items:center;justify-content:center;font-size:18px;">⚙️</span>
        <div><div style="font-weight:700;">Site Settings</div><div style="font-size:11.5px;color:#64748b;">Logo, colors &amp; SEO</div></div>
    </a>
</div>

<div style="display:grid;grid-template-columns:1.5fr 1fr;gap:22px;align-items:start;" class="adm-dash-split">
    {{-- 7-Day Revenue Bar Chart --}}
    <div class="adm-card">
        <div class="adm-card-head">
            <h2 class="adm-card-title">7-Day Sales Revenue Trend</h2>
            <span class="adm-badge badge-blue">Live SQLite Analytics</span>
        </div>
        <div class="adm-card-body">
            @php $maxVal = max(1, ...$chartValues); @endphp
            <div style="display:flex;align-items:flex-end;justify-content:space-between;height:185px;gap:12px;padding-top:16px;">
                @foreach($chartValues as $i => $val)
                    @php $pct = max(8, round(($val / $maxVal) * 100)); @endphp
                    <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:6px;height:100%;justify-content:flex-end;">
                        <div style="font-size:11px;font-weight:700;color:#475569;">₹{{ number_format($val, 0) }}</div>
                        <div style="width:100%;max-width:44px;height:{{ $pct }}%;background:linear-gradient(180deg,#00b0b5 0%,#6366f1 100%);border-radius:10px 10px 4px 4px;transition:height 0.3s;"></div>
                        <div style="font-size:11.5px;color:#64748b;font-weight:600;">{{ $chartLabels[$i] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Low Stock Watch --}}
    <div class="adm-card">
        <div class="adm-card-head">
            <h2 class="adm-card-title">Inventory Stock Watch</h2>
            <a href="{{ route('admin.products.index') }}" class="adm-btn adm-btn-light adm-btn-sm">All Products</a>
        </div>
        <div class="adm-card-body" style="padding:12px 18px;">
            @forelse($lowStockProducts as $prod)
                <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;padding:9px 0;border-bottom:1px solid #f1f5f9;">
                    <div style="display:flex;align-items:center;gap:10px;min-width:0;">
                        <img src="{{ $prod->image_url }}" alt="" style="width:36px;height:46px;border-radius:6px;object-fit:cover;">
                        <div style="min-width:0;">
                            <div style="font-weight:700;font-size:13px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:190px;">{{ $prod->name }}</div>
                            <div style="font-size:11.5px;color:#64748b;">{{ $prod->brand?->name }} • ₹{{ number_format((float)$prod->price,0) }}</div>
                        </div>
                    </div>
                    <span class="adm-badge {{ $prod->stock <= 10 ? 'badge-red' : 'badge-amber' }}">{{ $prod->stock }} left</span>
                </div>
            @empty
                <p style="color:#64748b;font-size:13px;">All products are well stocked!</p>
            @endforelse
        </div>
    </div>
</div>

{{-- Recent Orders Table --}}
<div class="adm-card">
    <div class="adm-card-head">
        <h2 class="adm-card-title">Recent Storefront Orders</h2>
        <a href="{{ route('admin.orders.index') }}" class="adm-btn adm-btn-primary adm-btn-sm">View All Orders</a>
    </div>
    <div class="adm-table-wrap">
        <table class="adm-table">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>City</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $order)
                    @php
                        $badgeClass = match($order->status) {
                            'delivered' => 'badge-green',
                            'shipped', 'packed' => 'badge-blue',
                            'confirmed' => 'badge-purple',
                            'cancelled' => 'badge-red',
                            default => 'badge-amber',
                        };
                    @endphp
                    <tr>
                        <td><strong>{{ $order->order_number }}</strong></td>
                        <td>{{ $order->customer_name }}<div style="font-size:11.5px;color:#64748b;">{{ $order->customer_phone }}</div></td>
                        <td>{{ $order->city }}</td>
                        <td><span class="adm-badge badge-slate">{{ strtoupper($order->payment_method) }}</span></td>
                        <td><span class="adm-badge {{ $badgeClass }}">{{ $order->status }}</span></td>
                        <td><strong>₹ {{ number_format((float) $order->total_amount, 0) }}</strong></td>
                        <td><a href="{{ route('admin.orders.show', $order) }}" class="adm-btn adm-btn-light adm-btn-sm">Manage</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align:center;color:#64748b;">No orders yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

<style>
@media (max-width: 960px) {
    .adm-dash-split { grid-template-columns: 1fr !important; }
}
</style>
