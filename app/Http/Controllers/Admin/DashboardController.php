<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\SiteSetting;
use App\Models\Subscriber;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        SiteSetting::ensureDefaults();
        $settings = SiteSetting::allKeyed();

        $summary = [
            'orders_count' => Order::query()->count(),
            'pending_orders' => Order::query()->whereIn('status', ['pending', 'confirmed'])->count(),
            'unseen_orders' => Order::query()->where('is_seen_by_admin', false)->count(),
            'products_count' => Product::query()->count(),
            'categories_count' => Category::query()->count(),
            'brands_count' => Brand::query()->count(),
            'customers_count' => User::query()->where('role', 'customer')->count(),
            'banners_count' => Banner::query()->count(),
            'coupons_count' => Coupon::query()->where('is_active', true)->count(),
            'subscribers_count' => Subscriber::query()->count(),
            'unread_messages' => ContactMessage::query()->where('status', 'new')->count(),
        ];

        $recentOrders = Order::query()->with('items')->latest()->take(7)->get();
        $newOrderAlerts = Order::query()->where('is_seen_by_admin', false)->latest()->take(5)->get();
        $lowStockProducts = Product::query()->with('brand')->where('stock', '<=', 25)->orderBy('stock')->take(5)->get();
        $recentReviews = Review::query()->with('product')->latest()->take(4)->get();

        // 7-day sales trend
        $chartLabels = [];
        $chartValues = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = now()->subDays($i);
            $chartLabels[] = $day->format('d M');
            $chartValues[] = (float) Order::query()
                ->whereDate('created_at', $day->toDateString())
                ->where('status', '!=', 'cancelled')
                ->sum('total_amount');
        }

        $integrations = [
            'razorpay' => ($settings['razorpay_enabled'] ?? '0') === '1' && trim((string) ($settings['razorpay_key_id'] ?? '')) !== '',
            'phonepe' => ($settings['phonepe_enabled'] ?? '1') === '1' && trim((string) ($settings['phonepe_number'] ?? '')) !== '',
            'cod' => ($settings['cod_enabled'] ?? '1') === '1',
            'shiprocket' => ($settings['shiprocket_enabled'] ?? '0') === '1' && trim((string) ($settings['shiprocket_email'] ?? '')) !== '',
            'whatsapp' => ($settings['whatsapp_enabled'] ?? '1') === '1' && trim((string) ($settings['whatsapp_number'] ?? '')) !== '',
        ];

        return view('admin.dashboard', [
            'summary' => $summary,
            'settings' => $settings,
            'integrations' => $integrations,
            'recentOrders' => $recentOrders,
            'newOrderAlerts' => $newOrderAlerts,
            'lowStockProducts' => $lowStockProducts,
            'recentReviews' => $recentReviews,
            'chartLabels' => $chartLabels,
            'chartValues' => $chartValues,
        ]);
    }
}
