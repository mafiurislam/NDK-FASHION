@extends('layouts.admin')

@section('title', 'Dashboard Overview')
@section('page_title', 'Executive Dashboard')

@section('content')
{{-- Premium Command Center Hero Banner (No KPI Cards) --}}
<div class="adm-hero-banner">
    <div style="max-width:620px;position:relative;z-index:1;">
        <div style="font-size:12px;font-weight:800;letter-spacing:1.2px;text-transform:uppercase;color:#67e8f9;margin-bottom:6px;">
            {{ $settings['site_name'] ?? 'NDK Fashion' }} • Live E-Commerce Control Center
        </div>
        <h2 style="font-size:24px;font-weight:800;margin:0 0 8px;line-height:1.25;">
            Manage Your Entire Storefront from One Place
        </h2>
        <p style="margin:0 0 16px;font-size:13.5px;color:rgba(255,255,255,0.86);line-height:1.5;">
            Update products, categories, banners, Razorpay keys, PhonePe &amp; WhatsApp numbers, logo, and Shiprocket dispatches — all changes reflect immediately on your live website.
        </p>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <span class="adm-status-chip">
                <span class="adm-status-dot {{ $integrations['razorpay'] ? '' : 'off' }}"></span>
                Razorpay {{ $integrations['razorpay'] ? 'Active' : 'Not Configured' }}
            </span>
            <span class="adm-status-chip">
                <span class="adm-status-dot {{ $integrations['phonepe'] ? '' : 'off' }}"></span>
                PhonePe / UPI {{ $integrations['phonepe'] ? 'Active' : 'Off' }}
            </span>
            <span class="adm-status-chip">
                <span class="adm-status-dot {{ $integrations['shiprocket'] ? '' : 'off' }}"></span>
                Shiprocket {{ $integrations['shiprocket'] ? 'Connected' : 'Setup Pending' }}
            </span>
            <span class="adm-status-chip">
                <span class="adm-status-dot {{ $integrations['whatsapp'] ? '' : 'off' }}"></span>
                WhatsApp {{ $integrations['whatsapp'] ? 'Live' : 'Off' }}
            </span>
        </div>
    </div>

    <div style="display:flex;gap:10px;flex-wrap:wrap;position:relative;z-index:1;">
        <a href="{{ route('admin.products.create') }}" class="adm-btn" style="background:#ffffff;color:#0f172a;">+ Add Product</a>
        <a href="{{ route('admin.orders.index') }}" class="adm-btn adm-btn-rose">
            Orders
            @if($summary['unseen_orders'] > 0)
                <span style="background:#fff;color:#e11d48;padding:1px 7px;border-radius:999px;font-size:11px;font-weight:800;">{{ $summary['unseen_orders'] }} New</span>
            @endif
        </a>
        <a href="{{ route('admin.payments.index') }}" class="adm-btn" style="background:rgba(255,255,255,0.16);color:#fff;border:1px solid rgba(255,255,255,0.28);">💳 Razorpay Setup</a>
    </div>
</div>

{{-- Red Live Order Alert Box --}}
@if($newOrderAlerts->isNotEmpty())
    <div class="adm-alert adm-alert-order" style="display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;">
        <div>
            <div style="font-size:14.5px;font-weight:800;margin-bottom:4px;">
                🔴 {{ $summary['unseen_orders'] }} New Order Notification{{ $summary['unseen_orders'] > 1 ? 's' : '' }} Waiting!
            </div>
            <div style="font-size:12.5px;font-weight:500;">
                Latest:
                @foreach($newOrderAlerts->take(3) as $alertOrder)
                    <a href="{{ route('admin.orders.show', $alertOrder) }}" style="text-decoration:underline;font-weight:700;margin-right:10px;">
                        {{ $alertOrder->order_number }} ({{ $alertOrder->customer_name }} — ₹{{ number_format((float)$alertOrder->total_amount, 0) }})
                    </a>
                @endforeach
            </div>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <a href="{{ route('admin.orders.index', ['unseen' => 1]) }}" class="adm-btn adm-btn-rose adm-btn-sm">View New Orders</a>
            <form action="{{ route('admin.orders.mark-seen') }}" method="POST">
                @csrf
                <button type="submit" class="adm-btn adm-btn-light adm-btn-sm">Mark All Seen</button>
            </form>
        </div>
    </div>
@endif

{{-- Quick E-Commerce Management Modules --}}
<div class="adm-quick-grid">
    <a href="{{ route('admin.orders.index') }}" class="adm-quick-tile">
        <span class="adm-tile-icon grad-rose">🛍️</span>
        <div>
            <div style="font-weight:800;font-size:14px;">Orders ({{ $summary['orders_count'] }})</div>
            <div style="font-size:12px;color:#64748b;">{{ $summary['pending_orders'] }} active • Track &amp; dispatch</div>
        </div>
    </a>
    <a href="{{ route('admin.products.index') }}" class="adm-quick-tile">
        <span class="adm-tile-icon grad-violet">👗</span>
        <div>
            <div style="font-weight:800;font-size:14px;">Products ({{ $summary['products_count'] }})</div>
            <div style="font-size:12px;color:#64748b;">Create, edit &amp; stock</div>
        </div>
    </a>
    <a href="{{ route('admin.categories.index') }}" class="adm-quick-tile">
        <span class="adm-tile-icon grad-emerald">🗂️</span>
        <div>
            <div style="font-weight:800;font-size:14px;">Categories ({{ $summary['categories_count'] }})</div>
            <div style="font-size:12px;color:#64748b;">Full CRUD &amp; mega menu</div>
        </div>
    </a>
    <a href="{{ route('admin.payments.index') }}" class="adm-quick-tile">
        <span class="adm-tile-icon grad-amber">💳</span>
        <div>
            <div style="font-weight:800;font-size:14px;">Payments &amp; Razorpay</div>
            <div style="font-size:12px;color:#64748b;">API keys, PhonePe &amp; COD</div>
        </div>
    </a>
    <a href="{{ route('admin.shipping.index') }}" class="adm-quick-tile">
        <span class="adm-tile-icon grad-blue">🚀</span>
        <div>
            <div style="font-weight:800;font-size:14px;">Shiprocket &amp; Delivery</div>
            <div style="font-size:12px;color:#64748b;">Couriers &amp; shipping fees</div>
        </div>
    </a>
    <a href="{{ route('admin.settings.index') }}" class="adm-quick-tile">
        <span class="adm-tile-icon grad-cyan">⚙️</span>
        <div>
            <div style="font-weight:800;font-size:14px;">Logo &amp; WhatsApp</div>
            <div style="font-size:12px;color:#64748b;">Branding, contact &amp; SEO</div>
        </div>
    </a>
    <a href="{{ route('admin.banners.index') }}" class="adm-quick-tile">
        <span class="adm-tile-icon grad-pink">🎨</span>
        <div>
            <div style="font-weight:800;font-size:14px;">Banners ({{ $summary['banners_count'] }})</div>
            <div style="font-size:12px;color:#64748b;">Hero &amp; editorial grids</div>
        </div>
    </a>
    <a href="{{ route('admin.coupons.index') }}" class="adm-quick-tile">
        <span class="adm-tile-icon grad-teal">🎟️</span>
        <div>
            <div style="font-weight:800;font-size:14px;">Coupons ({{ $summary['coupons_count'] }})</div>
            <div style="font-size:12px;color:#64748b;">Promo codes &amp; offers</div>
        </div>
    </a>
</div>

<div class="adm-grid-2">
    {{-- 7-Day Sales Activity Chart --}}
    <div class="adm-card">
        <div class="adm-card-head">
            <h2 class="adm-card-title">7-Day Order Activity</h2>
            <span class="adm-badge badge-blue">Live Storefront</span>
        </div>
        <div class="adm-card-body">
            @php $maxVal = max(1, ...$chartValues); @endphp
            <div style="display:flex;align-items:flex-end;justify-content:space-between;height:185px;gap:12px;padding-top:16px;">
                @foreach($chartValues as $i => $val)
                    @php $pct = max(8, round(($val / $maxVal) * 100)); @endphp
                    <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:6px;height:100%;justify-content:flex-end;">
                        <div style="font-size:11px;font-weight:700;color:#475569;">₹{{ number_format($val, 0) }}</div>
                        <div style="width:100%;max-width:44px;height:{{ $pct }}%;background:linear-gradient(180deg,#06b6d4 0%,#6366f1 65%,#ec4899 100%);border-radius:10px 10px 4px 4px;transition:height 0.3s;"></div>
                        <div style="font-size:11.5px;color:#64748b;font-weight:600;">{{ $chartLabels[$i] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Live Integration Readiness Panel --}}
    <div class="adm-card">
        <div class="adm-card-head">
            <h2 class="adm-card-title">Store Integrations Status</h2>
            <a href="{{ route('admin.payments.index') }}" class="adm-btn adm-btn-light adm-btn-sm">Configure</a>
        </div>
        <div class="adm-card-body" style="padding:10px 20px;">
            <div style="display:flex;justify-content:space-between;align-items:center;padding:11px 0;border-bottom:1px solid #f1f5f9;">
                <div>
                    <div style="font-weight:700;">Razorpay Gateway</div>
                    <div style="font-size:12px;color:#64748b;">{{ $integrations['razorpay'] ? 'Live on checkout' : 'Add API Key to activate' }}</div>
                </div>
                <a href="{{ route('admin.payments.index') }}" class="adm-badge {{ $integrations['razorpay'] ? 'badge-green' : 'badge-amber' }}">
                    {{ $integrations['razorpay'] ? 'ON' : 'Setup' }}
                </a>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;padding:11px 0;border-bottom:1px solid #f1f5f9;">
                <div>
                    <div style="font-weight:700;">PhonePe / UPI</div>
                    <div style="font-size:12px;color:#64748b;">{{ $settings['phonepe_number'] ?: 'Not set' }} • {{ $settings['upi_id'] ?: '' }}</div>
                </div>
                <a href="{{ route('admin.payments.index') }}" class="adm-badge {{ $integrations['phonepe'] ? 'badge-green' : 'badge-slate' }}">
                    {{ $integrations['phonepe'] ? 'Active' : 'Off' }}
                </a>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;padding:11px 0;border-bottom:1px solid #f1f5f9;">
                <div>
                    <div style="font-weight:700;">Shiprocket Delivery</div>
                    <div style="font-size:12px;color:#64748b;">{{ $integrations['shiprocket'] ? 'Auto-sync ready' : 'Add API credentials' }}</div>
                </div>
                <a href="{{ route('admin.shipping.index') }}" class="adm-badge {{ $integrations['shiprocket'] ? 'badge-green' : 'badge-amber' }}">
                    {{ $integrations['shiprocket'] ? 'Connected' : 'Setup' }}
                </a>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;padding:11px 0;">
                <div>
                    <div style="font-weight:700;">WhatsApp Support</div>
                    <div style="font-size:12px;color:#64748b;">{{ $settings['whatsapp_number'] ?: 'No number added' }}</div>
                </div>
                <a href="{{ route('admin.settings.index') }}" class="adm-badge {{ $integrations['whatsapp'] ? 'badge-green' : 'badge-slate' }}">
                    {{ $integrations['whatsapp'] ? 'Live' : 'Off' }}
                </a>
            </div>
        </div>
    </div>
</div>

<div class="adm-grid-2">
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
                        <tr class="{{ !$order->is_seen_by_admin ? 'is-unseen' : '' }}">
                            <td>
                                <strong>{{ $order->order_number }}</strong>
                                @if(!$order->is_seen_by_admin)
                                    <span class="adm-badge badge-red" style="font-size:10px;padding:2px 6px;">NEW</span>
                                @endif
                            </td>
                            <td>{{ $order->customer_name }}<div style="font-size:11.5px;color:#64748b;">{{ $order->customer_phone }}</div></td>
                            <td><span class="adm-badge badge-slate">{{ strtoupper($order->payment_method) }}</span></td>
                            <td><span class="adm-badge {{ $badgeClass }}">{{ $order->status }}</span></td>
                            <td><strong>₹ {{ number_format((float) $order->total_amount, 0) }}</strong></td>
                            <td><a href="{{ route('admin.orders.show', $order) }}" class="adm-btn adm-btn-light adm-btn-sm">Manage</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" style="text-align:center;color:#64748b;">No orders yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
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
                        <img src="{{ $prod->image_url }}" alt="" style="width:38px;height:48px;border-radius:8px;object-fit:cover;">
                        <div style="min-width:0;">
                            <div style="font-weight:700;font-size:13px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:190px;">{{ $prod->name }}</div>
                            <div style="font-size:11.5px;color:#64748b;">{{ $prod->brand?->name }} • ₹{{ number_format((float)$prod->price,0) }}</div>
                        </div>
                    </div>
                    <a href="{{ route('admin.products.edit', $prod) }}" class="adm-badge {{ $prod->stock <= 10 ? 'badge-red' : 'badge-amber' }}">{{ $prod->stock }} left</a>
                </div>
            @empty
                <p style="color:#64748b;font-size:13px;">All products are well stocked!</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
