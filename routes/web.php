<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\BannerController as AdminBannerController;
use App\Http\Controllers\Admin\BrandController as AdminBrandController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CouponController as AdminCouponController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PaymentSettingController as AdminPaymentSettingController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\ShippingSettingController as AdminShippingSettingController;
use App\Http\Controllers\Admin\StoreController as AdminStoreController;
use App\Http\Controllers\Storefront\CartController;
use App\Http\Controllers\Storefront\CatalogController;
use App\Http\Controllers\Storefront\CheckoutController;
use App\Http\Controllers\Storefront\CustomerAuthController;
use App\Http\Controllers\Storefront\HomeController;
use App\Http\Controllers\Storefront\PageController;
use App\Http\Controllers\Storefront\ProductController;
use App\Http\Controllers\Storefront\SpecialPageController;
use App\Http\Controllers\Storefront\WishlistController;
use Illuminate\Support\Facades\Route;

// ==========================================
// PANTALOONS STOREFRONT ROUTES
// ==========================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/shop', [CatalogController::class, 'index'])->name('shop.index');
Route::get('/c/{categorySlug}', [CatalogController::class, 'index'])->name('category.show');
Route::get('/brand/{brandSlug}', [CatalogController::class, 'brand'])->name('brand.show');
Route::get('/p/{slug}', [ProductController::class, 'show'])->name('product.show');
Route::post('/p/{product}/reviews', [ProductController::class, 'storeReview'])->name('product.reviews.store');
Route::get('/api/quick-view/{product}', [CatalogController::class, 'quickView'])->name('api.quickview');

// Curated Storefront Microsites (/special/* matching Pantaloons.com)
Route::get('/special/winter-shop', [SpecialPageController::class, 'winterShop'])->name('special.winter');
Route::get('/special/denim-shop', [SpecialPageController::class, 'denimShop'])->name('special.denim');
Route::get('/special/marvel', [SpecialPageController::class, 'marvel'])->name('special.marvel');

// Cart & Checkout
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/coupon', [CartController::class, 'applyCoupon'])->name('cart.coupon');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::post('/checkout/razorpay/verify', [CheckoutController::class, 'verifyRazorpay'])->name('checkout.razorpay.verify');
Route::get('/order-success/{orderNumber}', [CheckoutController::class, 'success'])->name('checkout.success');

// Wishlist
Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
Route::post('/wishlist/toggle/{product}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

// Customer Auth & Account
Route::post('/customer/login', [CustomerAuthController::class, 'mobileLogin'])->name('customer.login');
Route::get('/account', [CustomerAuthController::class, 'account'])->name('customer.account');
Route::post('/customer/logout', [CustomerAuthController::class, 'logout'])->name('customer.logout');

// Content & Utility Pages
Route::get('/stores', [PageController::class, 'stores'])->name('pages.stores');
Route::get('/track-order', [PageController::class, 'trackOrder'])->name('pages.track');
Route::get('/greencard', [PageController::class, 'greencard'])->name('pages.greencard');
Route::get('/gift-card', [PageController::class, 'giftCard'])->name('pages.giftcard');
Route::get('/contact', [PageController::class, 'contact'])->name('pages.contact');
Route::post('/contact', [PageController::class, 'submitContact'])->name('pages.contact.submit');
Route::post('/newsletter', [PageController::class, 'subscribe'])->name('newsletter.subscribe');
Route::get('/api/check-pincode', [PageController::class, 'checkPincode'])->name('api.pincode');

// ==========================================
// ADMIN AUTH & DASHBOARD ROUTES
// ==========================================
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');

    Route::middleware('admin')->group(function (): void {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('products', AdminProductController::class)->except(['show']);
        Route::resource('categories', AdminCategoryController::class)->except(['show']);
        Route::resource('brands', AdminBrandController::class)->except(['show']);
        Route::resource('banners', AdminBannerController::class)->except(['show']);
        Route::resource('coupons', AdminCouponController::class)->except(['show']);
        Route::resource('stores', AdminStoreController::class)->except(['show']);

        Route::get('/notifications/orders', [AdminOrderController::class, 'notifications'])->name('notifications.orders');

        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::post('/orders/mark-seen', [AdminOrderController::class, 'markAllSeen'])->name('orders.mark-seen');
        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
        Route::patch('/orders/{order}/shipping', [AdminOrderController::class, 'updateShipping'])->name('orders.shipping');
        Route::post('/orders/{order}/shiprocket', [AdminOrderController::class, 'pushToShiprocket'])->name('orders.shiprocket');
        Route::delete('/orders/{order}', [AdminOrderController::class, 'destroy'])->name('orders.destroy');

        Route::get('/customers', [AdminCustomerController::class, 'index'])->name('customers.index');
        Route::patch('/customers/{user}/toggle', [AdminCustomerController::class, 'toggleCustomer'])->name('customers.toggle');
        Route::delete('/customers/{user}', [AdminCustomerController::class, 'destroyCustomer'])->name('customers.destroy');

        Route::get('/subscribers', [AdminCustomerController::class, 'subscribers'])->name('subscribers.index');
        Route::delete('/subscribers/{subscriber}', [AdminCustomerController::class, 'destroySubscriber'])->name('subscribers.destroy');

        Route::get('/reviews', [AdminCustomerController::class, 'reviews'])->name('reviews.index');
        Route::patch('/reviews/{review}/toggle', [AdminCustomerController::class, 'toggleReview'])->name('reviews.toggle');
        Route::delete('/reviews/{review}', [AdminCustomerController::class, 'destroyReview'])->name('reviews.destroy');

        Route::get('/messages', [AdminCustomerController::class, 'messages'])->name('messages.index');
        Route::patch('/messages/{message}/replied', [AdminCustomerController::class, 'markMessageReplied'])->name('messages.replied');
        Route::delete('/messages/{message}', [AdminCustomerController::class, 'destroyMessage'])->name('messages.destroy');

        Route::get('/payments', [AdminPaymentSettingController::class, 'index'])->name('payments.index');
        Route::post('/payments', [AdminPaymentSettingController::class, 'update'])->name('payments.update');

        Route::get('/shipping', [AdminShippingSettingController::class, 'index'])->name('shipping.index');
        Route::post('/shipping', [AdminShippingSettingController::class, 'update'])->name('shipping.update');
        Route::post('/shipping/test-shiprocket', [AdminShippingSettingController::class, 'testShiprocket'])->name('shipping.test-shiprocket');

        Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [AdminSettingController::class, 'update'])->name('settings.update');
        Route::post('/settings/password', [AdminSettingController::class, 'updatePassword'])->name('settings.password');
    });
});
