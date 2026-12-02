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
}
