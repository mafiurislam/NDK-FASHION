<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Database\Seeders\PantaloonsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PantaloonsApplicationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PantaloonsSeeder::class);
    }

    public function test_homepage_and_storefront_pages_load_successfully(): void
    {
        $this->get('/')->assertOk()->assertSee('Pantaloons')->assertSee('Just In')->assertSee('Best Sellers');
        $this->get('/shop')->assertOk()->assertSee('Collections');
        $this->get('/c/women-westernwear')->assertOk()->assertSee('Women Westernwear');
        $this->get('/brand/akkriti')->assertOk()->assertSee('Akkriti');
        $this->get('/stores')->assertOk()->assertSee('Pantaloons Store Locator');
        $this->get('/track-order')->assertOk()->assertSee('Track Your Pantaloons Order');
        $this->get('/greencard')->assertOk()->assertSee('Pantaloons Greencard');
        $this->get('/gift-card')->assertOk()->assertSee('Pantaloons E-Gift Card');
        $this->get('/contact')->assertOk()->assertSee('Customer Support');

        // All 12 Category Story Strip Destinations
        $this->get('/c/autumn-winter-collection')->assertOk()->assertSee('Autumn Winter Collection');
        $this->get('/special/winter-shop')->assertOk()->assertSee('Shop The Winter Edit');
        $this->get('/c/gifting-edit')->assertOk()->assertSee('Gifting Edit');
        $this->get('/special/marvel')->assertOk()->assertSee('Character Shop');
        $this->get('/c/character-shop')->assertOk()->assertSee('Character Shop');
        $this->get('/special/denim-shop')->assertOk()->assertSee('Denim Fit Check');
        $this->get('/c/footwear')->assertOk()->assertSee('Footwear');
        $this->get('/c/bags')->assertOk()->assertSee('Bags');
        $this->get('/c/beauty')->assertOk()->assertSee('Beauty');
        $this->get('/c/innerwear')->assertOk()->assertSee('Innerwear');
        $this->get('/c/jewellery')->assertOk()->assertSee('Jewellery');

        // Exact Hero Banner -> Collections Filtered URL with fp[]
        $this->get('/c/collections?page=1&orderway=asc&orderby=popular&fp[]=Gender__fq%3AMen%7CGender__fq%3AWomen%7CCategory__fq%3AShirts%7CCategory__fq%3AT-Shirts%7CCategory__fq%3ATops%7CCategory__fq%3ASports%20T-Shirts%7CCategory__fq%3ASports%20Tops')
            ->assertOk()
            ->assertSee('Active Filters (7)')
            ->assertSee('Gender - Men')
            ->assertSee('Category - Sports Tops')
            ->assertSee('Off-White Sequinned Off-Shoulder Top');

        // Quick View JSON API
        $product = Product::query()->firstOrFail();
        $this->getJson(route('api.quickview', $product))->assertOk()->assertJsonPath('id', $product->id);
    }

    public function test_product_detail_cart_coupon_and_checkout_flow(): void
    {
        $product = Product::query()->firstOrFail();

        $this->get(route('product.show', $product->slug))
            ->assertOk()
            ->assertSee($product->name);

        $this->post(route('cart.add'), [
            'product_id' => $product->id,
            'size' => 'M',
            'quantity' => 2,
        ])->assertRedirect(route('cart.index'));

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee($product->name);

        $this->post(route('cart.coupon'), ['code' => 'WELCOME500'])
            ->assertRedirect();

        $this->post(route('checkout.store'), [
            'customer_name' => 'Test Shopper',
            'customer_email' => 'shopper@example.com',
            'customer_phone' => '9876543210',
            'shipping_address' => '12 Park Street',
            'city' => 'Kolkata',
            'state' => 'West Bengal',
            'pincode' => '700016',
            'payment_method' => 'cod',
        ])->assertRedirect();

        $order = Order::query()->where('customer_email', 'shopper@example.com')->first();
        $this->assertNotNull($order);
        $this->get(route('checkout.success', $order->order_number))->assertOk()->assertSee($order->order_number);
    }

    public function test_pincode_api_and_wishlist_toggle(): void
    {
        $product = Product::query()->firstOrFail();

        $this->getJson('/api/check-pincode?pincode=400070')
            ->assertOk()
            ->assertJson(['ok' => true, 'cod_available' => true]);

        $this->postJson(route('wishlist.toggle', $product))
            ->assertOk()
            ->assertJson(['ok' => true, 'added' => true, 'wishlist_count' => 1]);
    }

    public function test_admin_login_with_requested_credentials_and_full_crud(): void
    {
        // Guest redirected to login
        $this->get('/admin')->assertRedirect(route('admin.login'));

        // Wrong password fails
        $this->post(route('admin.login.submit'), [
            'username' => 'admin12345',
            'password' => 'wrongpass',
        ])->assertSessionHasErrors('username');

        // Exact requested credentials succeed: admin12345 / admin123
        $this->post(route('admin.login.submit'), [
            'username' => 'admin12345',
            'password' => 'admin123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Executive Dashboard');
        $this->get(route('admin.products.index'))->assertOk();
        $this->get(route('admin.categories.index'))->assertOk();
        $this->get(route('admin.brands.index'))->assertOk();
        $this->get(route('admin.banners.index'))->assertOk();
        $this->get(route('admin.orders.index'))->assertOk();
        $this->get(route('admin.coupons.index'))->assertOk();
        $this->get(route('admin.stores.index'))->assertOk();
        $this->get(route('admin.customers.index'))->assertOk();
        $this->get(route('admin.settings.index'))->assertOk();

        // Create, update & delete product via Admin CRUD
        $category = Category::query()->where('slug', 'women-westernwear')->firstOrFail();

        $this->post(route('admin.products.store'), [
            'name' => 'Teal Embroidered Kurta Set',
            'category_id' => $category->id,
            'gender' => 'Women',
            'price' => 1899,
            'mrp' => 2999,
            'color' => 'Teal',
            'stock' => 30,
            'is_active' => 1,
        ])->assertRedirect(route('admin.products.index'));

        $created = Product::query()->where('name', 'Teal Embroidered Kurta Set')->firstOrFail();
        $this->assertEquals(37, $created->discount_percent);

        $this->put(route('admin.products.update', $created), [
            'name' => 'Teal Embroidered Kurta Set Updated',
            'category_id' => $category->id,
            'gender' => 'Women',
            'price' => 1599,
            'mrp' => 2999,
            'color' => 'Teal',
            'stock' => 20,
            'is_active' => 1,
        ])->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', ['id' => $created->id, 'name' => 'Teal Embroidered Kurta Set Updated']);

        $this->delete(route('admin.products.destroy', $created))
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseMissing('products', ['id' => $created->id]);
    }

    public function test_dashboard_has_no_kpi_cards_and_order_notifications_work(): void
    {
        $this->post(route('admin.login.submit'), [
            'username' => 'admin12345',
            'password' => 'admin123',
        ])->assertRedirect(route('admin.dashboard'));

        // Dashboard renders without KPI cards
        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('adm-kpi-grid')
            ->assertDontSee('TOTAL REVENUE');

        // Seeded pending/confirmed orders are unseen, so notification endpoint reports them
        $this->getJson(route('admin.notifications.orders'))
            ->assertOk()
            ->assertJsonPath('unseen_count', 2);

        $unseenOrder = Order::query()->where('is_seen_by_admin', false)->firstOrFail();

        // Viewing an order marks it as seen
        $this->get(route('admin.orders.show', $unseenOrder))->assertOk();
        $this->assertTrue($unseenOrder->fresh()->is_seen_by_admin);

        // Marking all seen clears remaining unseen count
        $this->post(route('admin.orders.mark-seen'))->assertRedirect();
        $this->getJson(route('admin.notifications.orders'))
            ->assertOk()
            ->assertJsonPath('unseen_count', 0);
    }

    public function test_admin_payments_razorpay_phonepe_shiprocket_whatsapp_and_categories_crud(): void
    {
        $this->post(route('admin.login.submit'), [
            'username' => 'admin12345',
            'password' => 'admin123',
        ])->assertRedirect(route('admin.dashboard'));

        // Configure Razorpay & PhonePe number
        $this->post(route('admin.payments.update'), [
            'razorpay_enabled' => '1',
            'razorpay_mode' => 'test',
            'razorpay_key_id' => 'rzp_test_1234567890',
            'razorpay_key_secret' => 'secret_demo_key',
            'phonepe_enabled' => '1',
            'phonepe_number' => '9988776655',
            'upi_id' => 'ndk@ybl',
            'upi_merchant_name' => 'NDK Fashion',
            'cod_enabled' => '1',
        ])->assertRedirect();

        // Configure Shiprocket & shipping rates
        $this->post(route('admin.shipping.update'), [
            'shiprocket_enabled' => '1',
            'shiprocket_email' => 'ops@ndkfashion.com',
            'shiprocket_pickup_location' => 'MainWarehouse',
            'free_shipping_threshold' => '1500',
            'standard_shipping_fee' => '79',
            'express_shipping_enabled' => '1',
            'express_shipping_fee' => '149',
            'store_pickup_enabled' => '1',
        ])->assertRedirect();

        // Update WhatsApp number & site name
        $this->post(route('admin.settings.update'), [
            'whatsapp_enabled_present' => '1',
            'whatsapp_enabled' => '1',
            'settings' => [
                'whatsapp_number' => '919988776655',
                'whatsapp_message' => 'Hello NDK!',
            ],
        ])->assertRedirect();

        // Verify storefront reflects WhatsApp & Checkout reflects Razorpay + PhonePe number
        $this->get('/')->assertOk()->assertSee('https://wa.me/919988776655');

        $product = Product::query()->firstOrFail();
        $this->post(route('cart.add'), [
            'product_id' => $product->id,
            'size' => 'M',
            'quantity' => 1,
        ])->assertRedirect(route('cart.index'));

        $this->get(route('checkout.index'))
            ->assertOk()
            ->assertSee('Razorpay Secure Pay')
            ->assertSee('9988776655');

        // Category CRUD
        $this->post(route('admin.categories.store'), [
            'name' => 'Festive Kurta Edit',
            'sort_order' => 5,
            'show_in_nav' => '1',
            'is_active' => '1',
        ])->assertRedirect(route('admin.categories.index'));

        $cat = Category::query()->where('slug', 'festive-kurta-edit')->firstOrFail();

        $this->put(route('admin.categories.update', $cat), [
            'name' => 'Festive Kurta Edit Updated',
            'slug' => 'festive-kurta-edit',
            'sort_order' => 6,
            'is_active' => '1',
        ])->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', ['id' => $cat->id, 'name' => 'Festive Kurta Edit Updated']);

        $this->delete(route('admin.categories.destroy', $cat))
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseMissing('categories', ['id' => $cat->id]);
    }

    public function test_razorpay_checkout_verification_and_order_shipping_tracking(): void
    {
        $this->post(route('admin.login.submit'), [
            'username' => 'admin12345',
            'password' => 'admin123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.payments.index'))->assertOk()->assertSee('Razorpay');
        $this->get(route('admin.shipping.index'))->assertOk()->assertSee('Shiprocket');

        // Configure Razorpay with empty key_secret (standard key-only mode) or known secret
        $this->post(route('admin.payments.update'), [
            'razorpay_enabled' => '1',
            'razorpay_mode' => 'test',
            'razorpay_key_id' => 'rzp_test_verify123',
            'razorpay_key_secret' => '',
            'phonepe_enabled' => '1',
            'cod_enabled' => '1',
        ])->assertRedirect();

        // Logout admin before testing customer checkout or test directly
        $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));

        $product = Product::query()->firstOrFail();
        $this->post(route('cart.add'), [
            'product_id' => $product->id,
            'size' => 'M',
            'quantity' => 1,
        ])->assertRedirect(route('cart.index'));

        $response = $this->postJson(route('checkout.store'), [
            'customer_name' => 'Riya Sen',
            'customer_email' => 'riya@example.com',
            'customer_phone' => '9876501234',
            'shipping_address' => '45 Salt Lake',
            'city' => 'Kolkata',
            'state' => 'West Bengal',
            'pincode' => '700091',
            'payment_method' => 'razorpay',
            'delivery_method' => 'express',
        ]);

        $response->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('razorpay', true)
            ->assertJsonPath('key_id', 'rzp_test_verify123');

        $orderNumber = $response->json('order_number');
        $this->postJson(route('checkout.razorpay.verify'), [
            'order_number' => $orderNumber,
            'razorpay_payment_id' => 'pay_demo_999888',
        ])->assertOk()->assertJsonPath('ok', true);

        $order = Order::query()->where('order_number', $orderNumber)->firstOrFail();
        $this->assertEquals('paid', $order->payment_status);
        $this->assertEquals('confirmed', $order->status);
        $this->assertFalse($order->is_seen_by_admin);

        // Login as admin and assign Shiprocket / AWB tracking
        $this->post(route('admin.login.submit'), [
            'username' => 'admin12345',
            'password' => 'admin123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->patch(route('admin.orders.shipping', $order), [
            'delivery_method' => 'express',
            'courier_provider' => 'Shiprocket',
            'awb_code' => 'SR-AWB-778899',
            'tracking_url' => 'https://shiprocket.co/tracking/SR-AWB-778899',
        ])->assertRedirect();

        $this->get(route('pages.track', ['order_number' => $orderNumber]))
            ->assertOk()
            ->assertSee('SR-AWB-778899')
            ->assertSee('Shiprocket');
    }

    public function test_grocery_oil_catalog_and_full_admin_crud_flows(): void
    {
        // Storefront Grocery & Oil categories & products load cleanly
        $this->get('/c/grocery-essentials')
            ->assertOk()
            ->assertSee('Cold-Pressed Kachi Ghani Mustard Oil (1 Litre)')
            ->assertSee('Royal Aged Basmati Rice');

        $this->get('/c/cooking-oils-ghee')
            ->assertOk()
            ->assertSee('Extra Virgin Olive Oil')
            ->assertSee('Pure A2 Cow Desi Ghee');

        // Admin Login
        $this->post(route('admin.login.submit'), [
            'username' => 'admin12345',
            'password' => 'admin123',
        ])->assertRedirect(route('admin.dashboard'));

        // Category Create with real Image Upload + Edit + Delete
        $tmpImg = sys_get_temp_dir().DIRECTORY_SEPARATOR.'oil-cat-test.jpg';
        copy(public_path('uploads/products/mustard-oil.jpg'), $tmpImg);
        $fakeImg = new \Illuminate\Http\UploadedFile($tmpImg, 'oil-cat.jpg', 'image/jpeg', null, true);
        $this->post(route('admin.categories.store'), [
            'name' => 'Cold Pressed Organic Oils',
            'image_file' => $fakeImg,
            'is_active' => '1',
            'show_in_nav' => '1',
        ])->assertRedirect(route('admin.categories.index'));

        $cat = Category::query()->where('name', 'Cold Pressed Organic Oils')->firstOrFail();
        $this->assertNotEmpty($cat->image);
        $this->assertStringStartsWith('uploads/categories/', $cat->image);
        @unlink(public_path($cat->image));

        // Brand Create -> Edit -> Delete
        $this->post(route('admin.brands.store'), [
            'name' => 'NaturePure Oils',
            'tagline' => 'Pure & Natural',
            'is_active' => '1',
        ])->assertRedirect(route('admin.brands.index'));
        $brand = \App\Models\Brand::query()->where('name', 'NaturePure Oils')->firstOrFail();
        $this->put(route('admin.brands.update', $brand), [
            'name' => 'NaturePure Oils Updated',
            'is_active' => '1',
        ])->assertRedirect(route('admin.brands.index'));
        $this->delete(route('admin.brands.destroy', $brand))->assertRedirect(route('admin.brands.index'));

        // Coupon Create -> Edit -> Delete
        $this->post(route('admin.coupons.store'), [
            'code' => 'OIL50',
            'title' => 'Flat ₹50 Off Oils',
            'discount_type' => 'fixed',
            'discount_value' => 50,
            'min_order_amount' => 499,
            'is_active' => '1',
        ])->assertRedirect(route('admin.coupons.index'));
        $coupon = \App\Models\Coupon::query()->where('code', 'OIL50')->firstOrFail();
        $this->put(route('admin.coupons.update', $coupon), [
            'code' => 'OIL50',
            'title' => 'Flat ₹75 Off Oils',
            'discount_type' => 'fixed',
            'discount_value' => 75,
            'min_order_amount' => 499,
            'is_active' => '1',
        ])->assertRedirect(route('admin.coupons.index'));
        $this->delete(route('admin.coupons.destroy', $coupon))->assertRedirect(route('admin.coupons.index'));
    }
}
