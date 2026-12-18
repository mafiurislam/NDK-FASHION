<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\SiteSetting;
use App\Models\Store;
use App\Models\Wishlist;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        View::composer(['layouts.storefront', 'layouts.checkout', 'storefront.*'], function ($view): void {
            if (! Schema::hasTable('categories')) {
                return;
            }

            SiteSetting::ensureDefaults();

            $navCategories = Category::query()
                ->whereNull('parent_id')
                ->where('show_in_nav', true)
                ->where('is_active', true)
                ->with(['activeChildren' => fn ($q) => $q->orderBy('sort_order')])
                ->orderBy('sort_order')
                ->get();

            $siteSettings = SiteSetting::allKeyed();
            $cart = session('cart', []);
            $cartCount = collect($cart)->sum('quantity');

            $wishlistQuery = Wishlist::query();
            if (Auth::check()) {
                $wishlistQuery->where('user_id', Auth::id());
            } else {
                $wishlistQuery->where('session_id', session()->getId());
            }
            $wishlistIds = $wishlistQuery->pluck('product_id')->all();

            $headerStores = Store::query()->where('is_active', true)->orderBy('city')->get();

            $view->with([
                'navCategories' => $navCategories,
                'siteSettings' => $siteSettings,
                'cartCount' => $cartCount,
                'wishlistIds' => $wishlistIds,
                'wishlistCount' => count($wishlistIds),
                'headerStores' => $headerStores,
            ]);
        });

        View::composer(['layouts.admin', 'admin.*'], function ($view): void {
            if (! Schema::hasTable('orders') || ! Schema::hasTable('site_settings')) {
                return;
            }

            SiteSetting::ensureDefaults();

            $unseenOrdersQuery = Order::query()->where('is_seen_by_admin', false);
            $unseenOrdersCount = (clone $unseenOrdersQuery)->count();
            $unseenOrdersPreview = (clone $unseenOrdersQuery)->latest()->take(6)->get();
            $unreadMessagesCount = Schema::hasTable('contact_messages')
                ? ContactMessage::query()->where('status', 'new')->count()
                : 0;

            $view->with([
                'adminSiteSettings' => SiteSetting::allKeyed(),
                'unseenOrdersCount' => $unseenOrdersCount,
                'unseenOrdersPreview' => $unseenOrdersPreview,
                'unreadMessagesCount' => $unreadMessagesCount,
            ]);
        });
    }
}
