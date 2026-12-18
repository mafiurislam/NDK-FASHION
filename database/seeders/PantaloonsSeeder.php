<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\SiteSetting;
use App\Models\Store;
use App\Models\Subscriber;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PantaloonsSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin & Sample Customers
        User::query()->updateOrCreate(
            ['username' => 'admin12345'],
            [
                'name' => 'Pantaloons Super Admin',
                'email' => 'admin@pantaloons.com',
                'phone' => '18001037527',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        $customers = [
            ['name' => 'Ananya Chatterjee', 'username' => 'ananya_c', 'email' => 'ananya@example.com', 'phone' => '9830123456'],
            ['name' => 'Rohan Sharma', 'username' => 'rohan_s', 'email' => 'rohan@example.com', 'phone' => '9820456789'],
            ['name' => 'Priya Nair', 'username' => 'priya_n', 'email' => 'priya@example.com', 'phone' => '9845789123'],
            ['name' => 'Siddharth Verma', 'username' => 'siddharth_v', 'email' => 'siddharth@example.com', 'phone' => '9811234567'],
        ];

        $customerModels = [];
        foreach ($customers as $c) {
            $customerModels[] = User::query()->updateOrCreate(
                ['email' => $c['email']],
                [
                    'name' => $c['name'],
                    'username' => $c['username'],
                    'phone' => $c['phone'],
                    'password' => Hash::make('customer123'),
                    'role' => 'customer',
                    'is_active' => true,
                ]
            );
        }

        // 2. Top-Level & Mega-Menu + Dedicated Story Strip Categories
        $topCategories = [
            ['name' => 'WOMEN', 'slug' => 'women', 'sort_order' => 1, 'show_in_nav' => true, 'description' => 'Explore trendy Women Westernwear, Ethnicwear, Footwear, Handbags & Accessories at Pantaloons.'],
            ['name' => 'MEN', 'slug' => 'men', 'sort_order' => 2, 'show_in_nav' => true, 'description' => 'Shop stylish Men Casualwear, Formalwear, Ethnicwear, Denims & Activewear.'],
            ['name' => 'KIDS', 'slug' => 'kids', 'sort_order' => 3, 'show_in_nav' => true, 'description' => 'Playful fashion for Boys, Girls & Babies by Pantaloons Junior & Chirpie Pie.'],
            ['name' => 'HOME & LIVING', 'slug' => 'home-living', 'sort_order' => 4, 'show_in_nav' => true, 'description' => 'Elevate your space with Pantaloons Living cushions, bedsheets, decor & dining.'],
            ['name' => 'BRANDS', 'slug' => 'brands', 'sort_order' => 5, 'show_in_nav' => true, 'description' => 'Discover iconic house & partner brands curated by Pantaloons.'],
            ['name' => 'SALE', 'slug' => 'sale', 'sort_order' => 6, 'show_in_nav' => true, 'description' => 'Up to 70% OFF on bestsellers, winter essentials, festive edits & more.'],
            ['name' => 'GROCERY & OILS', 'slug' => 'grocery-essentials', 'sort_order' => 7, 'show_in_nav' => true, 'image' => 'uploads/categories/grocery-essentials.jpg', 'description' => 'Pure Cold-Pressed Cooking Oils, Desi Ghee, Aged Basmati Rice, Spices & Everyday Grocery Essentials.'],
        ];

        $catMap = [];
        foreach ($topCategories as $cat) {
            $catMap[$cat['slug']] = Category::query()->updateOrCreate(['slug' => $cat['slug']], $cat + ['is_active' => true]);
        }

        $subCategories = [
            ['parent' => 'women', 'group' => 'WESTERNWEAR', 'name' => 'Women Westernwear', 'slug' => 'women-westernwear'],
            ['parent' => 'women', 'group' => 'WESTERNWEAR', 'name' => 'Dresses & Jumpsuits', 'slug' => 'women-dresses'],
            ['parent' => 'women', 'group' => 'WESTERNWEAR', 'name' => 'Tops & T-Shirts', 'slug' => 'women-tops'],
            ['parent' => 'women', 'group' => 'WESTERNWEAR', 'name' => 'Jeans & Jeggings', 'slug' => 'women-jeans'],
            ['parent' => 'women', 'group' => 'WESTERNWEAR', 'name' => 'Winterwear & Coats', 'slug' => 'women-winterwear'],
            ['parent' => 'women', 'group' => 'ETHNICWEAR', 'name' => 'Kurtas & Kurtis', 'slug' => 'women-kurtas'],
            ['parent' => 'women', 'group' => 'ETHNICWEAR', 'name' => 'Kurta Sets & Fusion', 'slug' => 'women-ethnic-sets'],
            ['parent' => 'women', 'group' => 'ETHNICWEAR', 'name' => 'Sarees & Dupattas', 'slug' => 'women-sarees'],
            ['parent' => 'women', 'group' => 'SPORTS & ACTIVEWEAR', 'name' => 'Active Tops & Trackpants', 'slug' => 'women-activewear'],
            ['parent' => 'women', 'group' => 'BAGS, WALLETS & CLUTCHES', 'name' => 'Bags, Handbags & Slings', 'slug' => 'bags'],
            ['parent' => 'women', 'group' => 'FOOTWEAR', 'name' => 'Footwear', 'slug' => 'footwear'],
            ['parent' => 'women', 'group' => 'ACCESSORIES', 'name' => 'Beauty & Fragrances', 'slug' => 'beauty'],
            ['parent' => 'women', 'group' => 'ACCESSORIES', 'name' => 'Jewellery', 'slug' => 'jewellery'],
            ['parent' => 'women', 'group' => 'SLEEPWEAR & LINGERIE', 'name' => 'Innerwear', 'slug' => 'innerwear'],
            // Dedicated Curated Collection PLPs matching Pantaloons Story Strip
            ['parent' => 'women', 'group' => 'COLLECTIONS', 'name' => 'Autumn Winter Collection', 'slug' => 'autumn-winter-collection'],
            ['parent' => 'women', 'group' => 'COLLECTIONS', 'name' => 'Gifting Edit', 'slug' => 'gifting-edit'],
            ['parent' => 'kids', 'group' => 'COLLECTIONS', 'name' => 'Character Shop', 'slug' => 'character-shop'],
            ['parent' => 'men', 'group' => 'COLLECTIONS', 'name' => 'Denim Fit Check', 'slug' => 'denim-fit-check'],
            // MEN
            ['parent' => 'men', 'group' => 'TOPWEAR', 'name' => 'Men Casualwear', 'slug' => 'men-casualwear'],
            ['parent' => 'men', 'group' => 'TOPWEAR', 'name' => 'Shirts & Polos', 'slug' => 'men-shirts'],
            ['parent' => 'men', 'group' => 'TOPWEAR', 'name' => 'Sweatshirts & Hoodies', 'slug' => 'men-sweatshirts'],
            ['parent' => 'men', 'group' => 'TOPWEAR', 'name' => 'Jackets & Blazers', 'slug' => 'men-jackets'],
            ['parent' => 'men', 'group' => 'BOTTOMWEAR', 'name' => 'Jeans & Chinos', 'slug' => 'men-jeans'],
            ['parent' => 'men', 'group' => 'BOTTOMWEAR', 'name' => 'Joggers & Trackpants', 'slug' => 'men-joggers'],
            ['parent' => 'men', 'group' => 'ETHNICWEAR', 'name' => 'Men Kurtas & Festive', 'slug' => 'men-ethnicwear'],
            ['parent' => 'men', 'group' => 'FOOTWEAR', 'name' => 'Men Sneakers & Loafers', 'slug' => 'men-footwear'],
            // KIDS
            ['parent' => 'kids', 'group' => 'BOYS', 'name' => 'Boys T-Shirts & Shirts', 'slug' => 'boys-wear'],
            ['parent' => 'kids', 'group' => 'BOYS', 'name' => 'Boys Denim & Winterwear', 'slug' => 'boys-winterwear'],
            ['parent' => 'kids', 'group' => 'GIRLS', 'name' => 'Girls Dresses & Frocks', 'slug' => 'girls-wear'],
            ['parent' => 'kids', 'group' => 'GIRLS', 'name' => 'Girls Ethnic & Partywear', 'slug' => 'girls-partywear'],
            ['parent' => 'kids', 'group' => 'INFANTS & BABY', 'name' => 'Baby Clothing Sets', 'slug' => 'baby-wear'],
            // HOME & LIVING
            ['parent' => 'home-living', 'group' => 'LIVING & DECOR', 'name' => 'Cushions & Throws', 'slug' => 'home-decor'],
            ['parent' => 'home-living', 'group' => 'BED & BATH', 'name' => 'Bedsheets & Towels', 'slug' => 'bed-bath'],
            ['parent' => 'home-living', 'group' => 'DINING', 'name' => 'Tableware & Drinkware', 'slug' => 'dining-living'],
            // GROCERY & COOKING OILS
            ['parent' => 'grocery-essentials', 'group' => 'OILS & GHEE', 'name' => 'Cooking Oils & Ghee', 'slug' => 'cooking-oils-ghee', 'image' => 'uploads/categories/cooking-oils.jpg'],
            ['parent' => 'grocery-essentials', 'group' => 'OILS & GHEE', 'name' => 'Cold-Pressed Mustard & Olive Oil', 'slug' => 'mustard-cold-pressed-oils', 'image' => 'uploads/categories/cooking-oils.jpg'],
            ['parent' => 'grocery-essentials', 'group' => 'STAPLES & GRAINS', 'name' => 'Basmati Rice, Atta & Pulses', 'slug' => 'rice-atta-pulses', 'image' => 'uploads/categories/rice-pulses.jpg'],
            ['parent' => 'grocery-essentials', 'group' => 'SPICES & PANTRY', 'name' => 'Spices, Masala & Dry Fruits', 'slug' => 'spices-masala-dry-fruits', 'image' => 'uploads/categories/spices-dryfruits.jpg'],
            ['parent' => 'grocery-essentials', 'group' => 'BEVERAGES', 'name' => 'Tea, Coffee & Beverages', 'slug' => 'tea-coffee-beverages', 'image' => 'uploads/categories/tea-beverages.jpg'],
        ];

        $sort = 1;
        foreach ($subCategories as $sub) {
            $catMap[$sub['slug']] = Category::query()->updateOrCreate(
                ['slug' => $sub['slug']],
                [
                    'parent_id' => $catMap[$sub['parent']]->id,
                    'section_group' => $sub['group'],
                    'name' => $sub['name'],
                    'image' => $sub['image'] ?? null,
                    'sort_order' => $sort++,
                    'show_in_nav' => false,
                    'is_active' => true,
                ]
            );
        }

        // 3. Official Brands
        $brandsData = [
            ['name' => 'People', 'slug' => 'people', 'tagline' => 'Effortless Everyday Fashion', 'banner_image' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage_-_Brands_1796030966009.png?w=398&format=auto', 'is_featured' => true, 'sort_order' => 1],
            ['name' => 'Peter England & Van Heusen', 'slug' => 'peter-england', 'tagline' => 'Smart Formals & Smart Casuals', 'banner_image' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage_-_Brands_1796031016256.png?w=398&format=auto', 'is_featured' => true, 'sort_order' => 2],
            ['name' => 'Peregrine', 'slug' => 'peregrine', 'tagline' => 'Modern Menswear Essentials', 'banner_image' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage_-_Brands_1796031073753.png?w=398&format=auto', 'is_featured' => true, 'sort_order' => 3],
            ['name' => 'Kraus', 'slug' => 'kraus', 'tagline' => 'Iconic Women Denim & Casuals', 'banner_image' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage_-_Brands_1796031113513.png?w=398&format=auto', 'is_featured' => true, 'sort_order' => 4],
            ['name' => 'SF Jeans', 'slug' => 'sf-jeans', 'tagline' => 'Street Denim & Graphic Tees', 'banner_image' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage_-_Brands_1796031183204.png?w=398&format=auto', 'is_featured' => true, 'sort_order' => 5],
            ['name' => 'Spykar', 'slug' => 'spykar', 'tagline' => 'Young & Restless Denim', 'banner_image' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage_-_Brands_1796031244697.png?w=398&format=auto', 'is_featured' => true, 'sort_order' => 6],
            ['name' => 'Pantaloons Junior', 'slug' => 'pantaloons-junior', 'tagline' => 'Fun Styles For Mini Explorers', 'banner_image' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage_-_Brands_1796031294217.png?w=398&format=auto', 'is_featured' => true, 'sort_order' => 7],
            ['name' => 'US Polo Assn', 'slug' => 'us-polo', 'tagline' => 'Classic American Polos & Denim', 'banner_image' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage_-_Brands_1796031343986.png?w=398&format=auto', 'is_featured' => true, 'sort_order' => 8],
            ['name' => 'Honey', 'slug' => 'honey', 'tagline' => 'Chic Youthful Westernwear', 'banner_image' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage_-_Brands_1796031518161.png?w=398&format=auto', 'is_featured' => true, 'sort_order' => 9],
            ['name' => 'Zink London', 'slug' => 'zink-london', 'tagline' => 'Runway Inspired Eveningwear', 'banner_image' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage_-_Brands_1796031628051.png?w=398&format=auto', 'is_featured' => true, 'sort_order' => 10],
            ['name' => 'Akkriti', 'slug' => 'akkriti', 'tagline' => 'Contemporary Indian Craft', 'banner_image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1280470-33001857.jpg?auto=format&w=450', 'is_featured' => false, 'sort_order' => 11],
            ['name' => 'Rangmanch', 'slug' => 'rangmanch', 'tagline' => 'Festive & Ethnic Elegance', 'banner_image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1284260-33016919.jpg?auto=format&w=450', 'is_featured' => false, 'sort_order' => 12],
            ['name' => 'Annabelle', 'slug' => 'annabelle', 'tagline' => 'Refined Work & Evening Edit', 'banner_image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1276177-33054188.jpg?auto=format&w=450', 'is_featured' => false, 'sort_order' => 13],
            ['name' => 'Urban Ranger', 'slug' => 'urban-ranger', 'tagline' => 'Rugged Everyday Menswear', 'banner_image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1052207-15275590.jpg?auto=format&w=450', 'is_featured' => false, 'sort_order' => 14],
            ['name' => 'Byford', 'slug' => 'byford', 'tagline' => 'British Heritage Knitwear', 'banner_image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1050433-15258215.jpg?auto=format&w=450', 'is_featured' => false, 'sort_order' => 15],
            ['name' => 'Ajile', 'slug' => 'ajile', 'tagline' => 'Athleisure & Activewear', 'banner_image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1250457-31936350.jpg?auto=format&w=450', 'is_featured' => false, 'sort_order' => 16],
            ['name' => 'Forever Glam', 'slug' => 'forever-glam', 'tagline' => 'Footwear, Beauty & Jewellery', 'banner_image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1285267-33050805.jpg?auto=format&w=450', 'is_featured' => false, 'sort_order' => 17],
            ['name' => 'Allen Solly', 'slug' => 'allen-solly', 'tagline' => 'Premium Handbags & Smart Style', 'banner_image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1285915-33052261.jpg?auto=format&w=450', 'is_featured' => false, 'sort_order' => 18],
            ['name' => 'Van Heusen', 'slug' => 'van-heusen', 'tagline' => 'Innerwear & Power Dressing', 'banner_image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1287926-33127363.jpg?auto=format&w=450', 'is_featured' => false, 'sort_order' => 19],
            ['name' => 'Ajmal', 'slug' => 'ajmal', 'tagline' => 'Signature Luxury Fragrances', 'banner_image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1289297-33167964.jpg?auto=format&w=450', 'is_featured' => false, 'sort_order' => 20],
            ['name' => 'PureHarvest Organics', 'slug' => 'pureharvest', 'tagline' => '100% Cold-Pressed Oils & Pantry Staples', 'banner_image' => 'uploads/categories/cooking-oils.jpg', 'is_featured' => false, 'sort_order' => 21],
            ['name' => 'Shahi Pantry', 'slug' => 'shahi-pantry', 'tagline' => 'Premium Aged Grains, Spices & Tea', 'banner_image' => 'uploads/categories/grocery-essentials.jpg', 'is_featured' => false, 'sort_order' => 22],
        ];

        $brandMap = [];
        foreach ($brandsData as $b) {
            $brandMap[$b['slug']] = Brand::query()->updateOrCreate(['slug' => $b['slug']], $b + ['is_active' => true]);
        }

        // 4. Comprehensive Authentic Products Across ALL 12 Story Strip Categories
        $productsData = [
            // EXACT TOP 12 PRODUCTS FROM COLLECTIONS (SHIRTS / T-SHIRTS / TOPS)
            ['name' => 'Off-White Sequinned Off-Shoulder Top', 'slug' => 'off-white-sequinned-off-shoulder-top', 'sku' => 'PTL-1285551', 'category' => 'women-tops', 'brand' => 'sf-jeans', 'gender' => 'Women', 'badge' => 'Just In', 'price' => 1399, 'mrp' => 1399, 'discount_percent' => 0, 'color' => 'White', 'color_hex' => '#f5f2eb', 'sizes' => ['XS', 'S', 'M', 'L', 'XL'], 'material' => 'Cotton Polyester Blend', 'fit' => 'Regular Fit', 'occasion' => 'Party', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1285551-33050931.jpg?auto=format&w=450', 'gallery' => ['https://imagescdn.pantaloons.com/img/app/product/1/1285551-33050931.jpg?auto=format&w=450', 'https://imagescdn.pantaloons.com/img/app/product/1/1285551-33050932.jpg?auto=format&w=450'], 'is_just_in' => true, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => true],
            ['name' => 'Off White Printed Slim Fit T-Shirt', 'slug' => 'off-white-printed-slim-fit-t-shirt', 'sku' => 'PTL-1286591', 'category' => 'women-tops', 'brand' => 'kraus', 'gender' => 'Women', 'badge' => 'Just In', 'price' => 899, 'mrp' => 999, 'discount_percent' => 10, 'color' => 'White', 'color_hex' => '#f8f7f3', 'sizes' => ['XS', 'S', 'M', 'L', 'XL'], 'material' => '100% Cotton', 'fit' => 'Slim Fit', 'occasion' => 'Casual', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1286591-33069169.jpg?auto=format&w=450', 'gallery' => ['https://imagescdn.pantaloons.com/img/app/product/1/1286591-33069169.jpg?auto=format&w=450', 'https://imagescdn.pantaloons.com/img/app/product/1/1286591-33069170.jpg?auto=format&w=450'], 'is_just_in' => true, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => true],
            ['name' => 'Pink Striped Regular Fit Shirt', 'slug' => 'pink-striped-regular-fit-shirt', 'sku' => 'PTL-1286541', 'category' => 'women-tops', 'brand' => 'kraus', 'gender' => 'Women', 'badge' => 'Just In', 'price' => 1259, 'mrp' => 1399, 'discount_percent' => 10, 'color' => 'Pink', 'color_hex' => '#e88b9a', 'sizes' => ['XS', 'S', 'M', 'L', 'XL'], 'material' => 'Pure Cotton Poplin', 'fit' => 'Regular Fit', 'occasion' => 'Work Wear', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1286541-33069120.jpg?auto=format&w=450', 'is_just_in' => true, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => true],
            ['name' => 'Maroon Faux Leather Sleeveless Top', 'slug' => 'maroon-faux-leather-sleeveless-top', 'sku' => 'PTL-1285451', 'category' => 'women-tops', 'brand' => 'people', 'gender' => 'Women', 'badge' => 'Just In', 'price' => 1499, 'mrp' => 1499, 'discount_percent' => 0, 'color' => 'Maroon', 'color_hex' => '#6b2232', 'sizes' => ['XS', 'S', 'M', 'L', 'XL'], 'material' => 'Premium Faux Leather', 'fit' => 'Slim Fit', 'occasion' => 'Party', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1285451-33050892.jpg?auto=format&w=450', 'is_just_in' => true, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => true],
            ['name' => 'Cream Floral Embroidered Sleeveless Top', 'slug' => 'cream-floral-embroidered-sleeveless-top', 'sku' => 'PTL-1285559', 'category' => 'women-tops', 'brand' => 'akkriti', 'gender' => 'Women', 'badge' => 'Just In', 'price' => 999, 'mrp' => 999, 'discount_percent' => 0, 'color' => 'White', 'color_hex' => '#f5f0e6', 'sizes' => ['XS', 'S', 'M', 'L', 'XL'], 'material' => 'Viscose Rayon', 'fit' => 'Regular Fit', 'occasion' => 'Casual', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1285559-33050947.jpg?auto=format&w=450', 'gallery' => ['https://imagescdn.pantaloons.com/img/app/product/1/1285559-33050947.jpg?auto=format&w=450', 'https://imagescdn.pantaloons.com/img/app/product/1/1285559-33050951.jpg?auto=format&w=450', 'https://imagescdn.pantaloons.com/img/app/product/1/1285559-33050952.jpg?auto=format&w=450'], 'is_just_in' => true, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => true],
            ['name' => 'White Printed Oversized T-Shirt', 'slug' => 'white-printed-oversized-t-shirt', 'sku' => 'PTL-1286592', 'category' => 'women-tops', 'brand' => 'kraus', 'gender' => 'Women', 'badge' => 'Just In', 'price' => 899, 'mrp' => 999, 'discount_percent' => 10, 'color' => 'White', 'color_hex' => '#ffffff', 'sizes' => ['XS', 'S', 'M', 'L', 'XL'], 'material' => '100% Cotton', 'fit' => 'Oversized Fit', 'occasion' => 'Casual', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1286592-33069176.jpg?auto=format&w=450', 'is_just_in' => true, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => true],
            ['name' => 'Off White Printed Graphic Slim Fit T-Shirt', 'slug' => 'off-white-printed-graphic-slim-fit-t-shirt', 'sku' => 'PTL-1286593', 'category' => 'women-tops', 'brand' => 'kraus', 'gender' => 'Women', 'badge' => 'Just In', 'price' => 719, 'mrp' => 799, 'discount_percent' => 10, 'color' => 'White', 'color_hex' => '#f7f5f0', 'sizes' => ['XS', 'S', 'M', 'L', 'XL'], 'material' => '100% Cotton', 'fit' => 'Slim Fit', 'occasion' => 'Casual', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1286593-33069183.jpg?auto=format&w=450', 'gallery' => ['https://imagescdn.pantaloons.com/img/app/product/1/1286593-33069183.jpg?auto=format&w=450', 'https://imagescdn.pantaloons.com/img/app/product/1/1286593-33069184.jpg?auto=format&w=450', 'https://imagescdn.pantaloons.com/img/app/product/1/1286593-33069185.jpg?auto=format&w=450'], 'is_just_in' => true, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => true],
            ['name' => 'Black Striped Regular Fit Shirt', 'slug' => 'black-striped-regular-fit-shirt', 'sku' => 'PTL-1286539', 'category' => 'men-shirts', 'brand' => 'kraus', 'gender' => 'Women', 'badge' => 'Just In', 'price' => 1259, 'mrp' => 1399, 'discount_percent' => 10, 'color' => 'Black', 'color_hex' => '#181818', 'sizes' => ['XS', 'S', 'M', 'L', 'XL'], 'material' => 'Cotton Blend', 'fit' => 'Regular Fit', 'occasion' => 'Work Wear', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1286539-33069106.jpg?auto=format&w=450', 'is_just_in' => true, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => true],
            ['name' => 'Black Striped Drape Detail Top', 'slug' => 'black-striped-drape-detail-top', 'sku' => 'PTL-1285299', 'category' => 'women-tops', 'brand' => 'honey', 'gender' => 'Women', 'badge' => 'Just In', 'price' => 999, 'mrp' => 999, 'discount_percent' => 0, 'color' => 'Black', 'color_hex' => '#141414', 'sizes' => ['XS', 'S', 'M', 'L', 'XL'], 'material' => 'Polyester Crepe', 'fit' => 'Relaxed Fit', 'occasion' => 'Party', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1285299-33050868.jpg?auto=format&w=450', 'is_just_in' => true, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => false],
            ['name' => 'Red Printed Oversized T-Shirt', 'slug' => 'red-printed-oversized-t-shirt', 'sku' => 'PTL-1286543', 'category' => 'women-tops', 'brand' => 'kraus', 'gender' => 'Women', 'badge' => 'Just In', 'price' => 899, 'mrp' => 999, 'discount_percent' => 10, 'color' => 'Red', 'color_hex' => '#b01e2b', 'sizes' => ['XS', 'S', 'M', 'L', 'XL'], 'material' => '100% Cotton', 'fit' => 'Oversized Fit', 'occasion' => 'Casual', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1286543-33069134.jpg?auto=format&w=450', 'is_just_in' => true, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => false],
            ['name' => 'Red Halter-Neck Top with Draped Fringed Back', 'slug' => 'red-halter-neck-top-draped-fringed-back', 'sku' => 'PTL-1286342', 'category' => 'women-tops', 'brand' => 'annabelle', 'gender' => 'Women', 'badge' => 'Just In', 'price' => 1599, 'mrp' => 1599, 'discount_percent' => 0, 'color' => 'Red', 'color_hex' => '#a81c29', 'sizes' => ['XS', 'S', 'M', 'L'], 'material' => 'Georgette', 'fit' => 'Regular Fit', 'occasion' => 'Party', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1286342-33057636.jpg?auto=format&w=450', 'is_just_in' => true, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => false],
            ['name' => 'Black Women Printed Regular Fit Shirt', 'slug' => 'black-women-printed-regular-fit-shirt', 'sku' => 'PTL-1285927', 'category' => 'men-shirts', 'brand' => 'allen-solly', 'gender' => 'Women', 'badge' => 'Just In', 'price' => 2100, 'mrp' => 2625, 'discount_percent' => 20, 'color' => 'Black', 'color_hex' => '#141414', 'sizes' => ['XS', 'S', 'M', 'L', 'XL'], 'material' => 'Polyester Satin', 'fit' => 'Regular Fit', 'occasion' => 'Work Wear', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1285927-33052536.jpg?auto=format&w=450', 'is_just_in' => true, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => false],

            // AW26 / JUST IN / WOMEN
            ['name' => 'Ecru Embroidered Sleeveless A-Line Dress', 'slug' => 'ecru-embroidered-sleeveless-a-line-dress', 'sku' => 'PTL-1280470', 'category' => 'autumn-winter-collection', 'brand' => 'akkriti', 'gender' => 'Women', 'badge' => 'Just In', 'price' => 1999, 'mrp' => 2499, 'discount_percent' => 20, 'color' => 'White', 'color_hex' => '#f4efe6', 'sizes' => ['XS', 'S', 'M', 'L', 'XL'], 'material' => 'Viscose Rayon', 'fit' => 'Regular Fit', 'occasion' => 'Casual', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1280470-33001857.jpg?auto=format&w=640', 'is_just_in' => true, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => true],
            ['name' => 'Ecru Floral Embroidered Midi Shirt Dress with Side Tie-ups', 'slug' => 'ecru-floral-embroidered-midi-shirt-dress', 'sku' => 'PTL-1280472', 'category' => 'autumn-winter-collection', 'brand' => 'akkriti', 'gender' => 'Women', 'badge' => 'Just In', 'price' => 1899, 'mrp' => 1899, 'discount_percent' => 0, 'color' => 'White', 'color_hex' => '#f5f1e8', 'sizes' => ['XS', 'S', 'M', 'L', 'XL'], 'material' => '100% Cotton', 'fit' => 'Regular Fit', 'occasion' => 'Casual', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1280472-32925562.jpg?auto=format&w=640', 'is_just_in' => true, 'is_fresh_find' => true, 'is_best_seller' => false, 'is_featured' => true],
            ['name' => 'Pink Floral Print Sweater', 'slug' => 'pink-floral-print-sweater', 'sku' => 'PTL-1280374', 'category' => 'women-winterwear', 'brand' => 'akkriti', 'gender' => 'Women', 'badge' => 'Just In', 'price' => 1499, 'mrp' => 1499, 'discount_percent' => 0, 'color' => 'Pink', 'color_hex' => '#e89eb0', 'sizes' => ['XS', 'S', 'M', 'L', 'XL'], 'material' => 'Soft Acrylic Blend', 'fit' => 'Regular Fit', 'occasion' => 'Winterwear', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1280374-32921551.jpg?auto=format&w=640', 'is_just_in' => true, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => false],
            ['name' => 'Black Floral Embroidered Tunic', 'slug' => 'black-floral-embroidered-tunic', 'sku' => 'PTL-1280476', 'category' => 'women-kurtas', 'brand' => 'akkriti', 'gender' => 'Women', 'badge' => 'Just In', 'price' => 899, 'mrp' => 899, 'discount_percent' => 0, 'color' => 'Black', 'color_hex' => '#141414', 'sizes' => ['XS', 'S', 'M', 'L', 'XL'], 'material' => 'Viscose Rayon', 'fit' => 'Relaxed Fit', 'occasion' => 'Work Wear', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1280476-32917813.jpg?auto=format&w=640', 'is_just_in' => true, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => false],
            ['name' => 'Green Floral Intarsia Knit Cardigan', 'slug' => 'green-floral-intarsia-knit-cardigan', 'sku' => 'PTL-1280372', 'category' => 'women-winterwear', 'brand' => 'akkriti', 'gender' => 'Women', 'badge' => 'Just In', 'price' => 1499, 'mrp' => 1499, 'discount_percent' => 0, 'color' => 'Green', 'color_hex' => '#265c42', 'sizes' => ['S', 'M', 'L', 'XL'], 'material' => 'Cotton Acrylic Knit', 'fit' => 'Regular Fit', 'occasion' => 'Winterwear', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1280372-33001313.jpg?auto=format&w=640', 'is_just_in' => true, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => false],
            ['name' => 'Olive Loose Fit Embroidered Shirt', 'slug' => 'olive-loose-fit-embroidered-shirt', 'sku' => 'PTL-1280477', 'category' => 'women-tops', 'brand' => 'akkriti', 'gender' => 'Women', 'badge' => 'Just In', 'price' => 999, 'mrp' => 999, 'discount_percent' => 0, 'color' => 'Olive', 'color_hex' => '#59633d', 'sizes' => ['XS', 'S', 'M', 'L', 'XL'], 'material' => 'Cotton Linen', 'fit' => 'Loose Fit', 'occasion' => 'Casual', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1280477-32917785.jpg?auto=format&w=640', 'is_just_in' => true, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => false],
            ['name' => 'Ecru Floral Cardigan', 'slug' => 'ecru-floral-cardigan', 'sku' => 'PTL-1285555', 'category' => 'women-winterwear', 'brand' => 'akkriti', 'gender' => 'Women', 'badge' => 'Just In', 'price' => 1499, 'mrp' => 1499, 'discount_percent' => 0, 'color' => 'Beige', 'color_hex' => '#e8dfd2', 'sizes' => ['XS', 'S', 'M', 'L', 'XL'], 'material' => 'Soft Knit', 'fit' => 'Regular Fit', 'occasion' => 'Winterwear', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1285555-33050609.jpg?auto=format&w=640', 'is_just_in' => true, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => false],
            ['name' => 'Maroon Geometric Cardigan', 'slug' => 'maroon-geometric-cardigan', 'sku' => 'PTL-1285557', 'category' => 'women-winterwear', 'brand' => 'akkriti', 'gender' => 'Women', 'badge' => 'Just In', 'price' => 1499, 'mrp' => 1499, 'discount_percent' => 0, 'color' => 'Maroon', 'color_hex' => '#6b1c29', 'sizes' => ['S', 'M', 'L', 'XL'], 'material' => 'Acrylic Wool Blend', 'fit' => 'Regular Fit', 'occasion' => 'Winterwear', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1285557-33050623.jpg?auto=format&w=640', 'is_just_in' => true, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => false],
            ['name' => 'Red Floral Long Cardigan', 'slug' => 'red-floral-long-cardigan', 'sku' => 'PTL-1286753', 'category' => 'women-winterwear', 'brand' => 'akkriti', 'gender' => 'Women', 'badge' => 'Just In', 'price' => 1499, 'mrp' => 1999, 'discount_percent' => 25, 'color' => 'Red', 'color_hex' => '#b01e2b', 'sizes' => ['S', 'M', 'L', 'XL'], 'material' => 'Acrylic Knit', 'fit' => 'Regular Fit', 'occasion' => 'Winterwear', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1286753-33106667.jpg?auto=format&w=640', 'is_just_in' => false, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => true],
            ['name' => 'Black Floral Applique Cardigan', 'slug' => 'black-floral-applique-cardigan', 'sku' => 'PTL-1286339', 'category' => 'women-winterwear', 'brand' => 'akkriti', 'gender' => 'Women', 'badge' => 'Just In', 'price' => 1499, 'mrp' => 1999, 'discount_percent' => 25, 'color' => 'Black', 'color_hex' => '#141414', 'sizes' => ['XS', 'S', 'M', 'L', 'XL'], 'material' => 'Wool Blend Knit', 'fit' => 'Regular Fit', 'occasion' => 'Winterwear', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1286339-33057580.jpg?auto=format&w=640', 'is_just_in' => false, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => false],
            ['name' => 'Wine Faux Leather Tailored Coat with Faux Fur Lapel', 'slug' => 'wine-faux-leather-tailored-coat', 'sku' => 'PTL-1285617', 'category' => 'women-winterwear', 'brand' => 'honey', 'gender' => 'Women', 'badge' => 'Just In', 'price' => 3999, 'mrp' => 5499, 'discount_percent' => 27, 'color' => 'Wine', 'color_hex' => '#5a1b2d', 'sizes' => ['XS', 'S', 'M', 'L'], 'material' => 'Faux Leather', 'fit' => 'Tailored Fit', 'occasion' => 'Winterwear', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1285617-33051024.jpg?auto=format&w=640', 'is_just_in' => false, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => true],

            // FRESH FINDS
            ['name' => 'Mustard Abstract Print Sleeveless Fit & Flare Midi Dress', 'slug' => 'mustard-abstract-print-sleeveless-fit-flare-midi-dress', 'sku' => 'PTL-1284231', 'category' => 'women-westernwear', 'brand' => 'akkriti', 'gender' => 'Women', 'badge' => 'Just In', 'price' => 1899, 'mrp' => 2499, 'discount_percent' => 24, 'color' => 'Mustard', 'color_hex' => '#c79325', 'sizes' => ['XS', 'S', 'M', 'L', 'XL'], 'material' => 'Viscose Rayon', 'fit' => 'Fit & Flare', 'occasion' => 'Casual', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1284231-33016961.jpg?auto=format&w=640', 'is_just_in' => false, 'is_fresh_find' => true, 'is_best_seller' => false, 'is_featured' => true],
            ['name' => 'Olive Embroidered Sleeveless A-Line Dress', 'slug' => 'olive-embroidered-sleeveless-a-line-dress', 'sku' => 'PTL-1280471', 'category' => 'women-westernwear', 'brand' => 'akkriti', 'gender' => 'Women', 'badge' => 'Just In', 'price' => 1999, 'mrp' => 2599, 'discount_percent' => 23, 'color' => 'Olive', 'color_hex' => '#556338', 'sizes' => ['XS', 'S', 'M', 'L', 'XL'], 'material' => 'Viscose Rayon', 'fit' => 'A-Line Fit', 'occasion' => 'Casual', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1280471-33001851.jpg?auto=format&w=640', 'is_just_in' => false, 'is_fresh_find' => true, 'is_best_seller' => false, 'is_featured' => true],
            ['name' => 'Ecru Floral Print Sleeveless Top', 'slug' => 'ecru-floral-print-sleeveless-top', 'sku' => 'PTL-1280478', 'category' => 'women-westernwear', 'brand' => 'akkriti', 'gender' => 'Women', 'badge' => 'Just In', 'price' => 899, 'mrp' => 1199, 'discount_percent' => 25, 'color' => 'White', 'color_hex' => '#f4f0e8', 'sizes' => ['XS', 'S', 'M', 'L', 'XL'], 'material' => 'Cotton Viscose', 'fit' => 'Regular Fit', 'occasion' => 'Casual', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1280478-33001327.jpg?auto=format&w=640', 'is_just_in' => false, 'is_fresh_find' => true, 'is_best_seller' => false, 'is_featured' => false],
            ['name' => 'Black Floral Print Shirt', 'slug' => 'black-floral-print-shirt', 'sku' => 'PTL-1284240', 'category' => 'women-westernwear', 'brand' => 'honey', 'gender' => 'Women', 'badge' => 'Just In', 'price' => 1199, 'mrp' => 1599, 'discount_percent' => 25, 'color' => 'Black', 'color_hex' => '#1a1a1a', 'sizes' => ['XS', 'S', 'M', 'L', 'XL'], 'material' => 'Polyester Crepe', 'fit' => 'Regular Fit', 'occasion' => 'Work Wear', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1284240-33016798.jpg?auto=format&w=640', 'is_just_in' => false, 'is_fresh_find' => true, 'is_best_seller' => false, 'is_featured' => false],
            ['name' => 'Navy Fit & Flare Sleeveless Midi Dress', 'slug' => 'navy-fit-flare-sleeveless-midi-dress', 'sku' => 'PTL-1286758', 'category' => 'women-dresses', 'brand' => 'honey', 'gender' => 'Women', 'badge' => 'Just In', 'price' => 1999, 'mrp' => 2699, 'discount_percent' => 26, 'color' => 'Navy Blue', 'color_hex' => '#1c2b4a', 'sizes' => ['XS', 'S', 'M', 'L'], 'material' => 'Georgette', 'fit' => 'Fit & Flare', 'occasion' => 'Party', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1286758-33107282.jpg?auto=format&w=640', 'is_just_in' => false, 'is_fresh_find' => true, 'is_best_seller' => false, 'is_featured' => true],
            ['name' => 'Red Pleated Tie-Front Midi Dress', 'slug' => 'red-pleated-tie-front-midi-dress', 'sku' => 'PTL-1276177', 'category' => 'women-dresses', 'brand' => 'annabelle', 'gender' => 'Women', 'badge' => 'Just In', 'price' => 2999, 'mrp' => 3999, 'discount_percent' => 25, 'color' => 'Red', 'color_hex' => '#b01e2b', 'sizes' => ['XS', 'S', 'M', 'L', 'XL'], 'material' => 'Georgette', 'fit' => 'A-Line Fit', 'occasion' => 'Party', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1276177-33054188.jpg?auto=format&w=640', 'is_just_in' => false, 'is_fresh_find' => true, 'is_best_seller' => false, 'is_featured' => true],
            ['name' => 'Black Lace Detail Cowl Neck Bodycon Maxi Dress', 'slug' => 'black-lace-detail-cowl-neck-bodycon-maxi-dress', 'sku' => 'PTL-1285613', 'category' => 'autumn-winter-collection', 'brand' => 'honey', 'gender' => 'Women', 'badge' => 'Just In', 'price' => 2599, 'mrp' => 3299, 'discount_percent' => 21, 'color' => 'Black', 'color_hex' => '#141414', 'sizes' => ['XS', 'S', 'M', 'L', 'XL'], 'material' => 'Polyester Blend', 'fit' => 'Bodycon Fit', 'occasion' => 'Party', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1285613-33051090.jpg?auto=format&w=640', 'is_just_in' => false, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => true],

            // BEST SELLERS
            ['name' => 'Turquoise Stately Silhouette Regular Fit Sweatshirt', 'slug' => 'turquoise-stately-silhouette-regular-fit-sweatshirt', 'sku' => 'PTL-1052207', 'category' => 'men-sweatshirts', 'brand' => 'urban-ranger', 'gender' => 'Men', 'badge' => 'Best Seller', 'price' => 639, 'mrp' => 1599, 'discount_percent' => 60, 'color' => 'Teal', 'color_hex' => '#008c95', 'sizes' => ['S', 'M', 'L', 'XL', '2XL'], 'material' => 'Cotton Fleece', 'fit' => 'Regular Fit', 'occasion' => 'Winterwear', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1052207-15275590.jpg?auto=format&w=640', 'is_just_in' => true, 'is_fresh_find' => false, 'is_best_seller' => true, 'is_featured' => true],
            ['name' => 'Light Grey Signature Contour Regular Fit Sweatshirt', 'slug' => 'light-grey-signature-contour-regular-fit-sweatshirt', 'sku' => 'PTL-1036085', 'category' => 'men-sweatshirts', 'brand' => 'urban-ranger', 'gender' => 'Men', 'badge' => 'Best Seller', 'price' => 539, 'mrp' => 1199, 'discount_percent' => 55, 'color' => 'Grey', 'color_hex' => '#b0b3b8', 'sizes' => ['S', 'M', 'L', 'XL', '2XL'], 'material' => 'Cotton Poly Fleece', 'fit' => 'Regular Fit', 'occasion' => 'Winterwear', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1036085-15180861.jpg?auto=format&w=640', 'is_just_in' => true, 'is_fresh_find' => false, 'is_best_seller' => true, 'is_featured' => false],
            ['name' => 'Wine Padded Jacket', 'slug' => 'wine-padded-jacket', 'sku' => 'PTL-1272966', 'category' => 'women-winterwear', 'brand' => 'honey', 'gender' => 'Women', 'badge' => 'Best Seller', 'price' => 2599, 'mrp' => 3499, 'discount_percent' => 26, 'color' => 'Wine', 'color_hex' => '#5a1b2d', 'sizes' => ['XS', 'S', 'M', 'L', 'XL'], 'material' => 'Quilted Nylon', 'fit' => 'Regular Fit', 'occasion' => 'Winterwear', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1272966-32738774.jpg?auto=format&w=640', 'is_just_in' => false, 'is_fresh_find' => false, 'is_best_seller' => true, 'is_featured' => true],
            ['name' => 'Maroon Printed Winterwear Regular Fit Sweatshirt', 'slug' => 'maroon-printed-winterwear-regular-fit-sweatshirt', 'sku' => 'PTL-1050433', 'category' => 'men-sweatshirts', 'brand' => 'byford', 'gender' => 'Men', 'badge' => 'Best Seller', 'price' => 584, 'mrp' => 1299, 'discount_percent' => 55, 'color' => 'Maroon', 'color_hex' => '#6b1c29', 'sizes' => ['S', 'M', 'L', 'XL', '2XL'], 'material' => 'Cotton Blend Fleece', 'fit' => 'Regular Fit', 'occasion' => 'Winterwear', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1050433-15258215.jpg?auto=format&w=640', 'is_just_in' => true, 'is_fresh_find' => false, 'is_best_seller' => true, 'is_featured' => false],
            ['name' => 'Beige Essential Regular Fit Hoodie Sweatshirt', 'slug' => 'beige-essential-regular-fit-hoodie-sweatshirt', 'sku' => 'PTL-1250457', 'category' => 'men-sweatshirts', 'brand' => 'ajile', 'gender' => 'Unisex', 'badge' => 'Best Seller', 'price' => 999, 'mrp' => 1499, 'discount_percent' => 33, 'color' => 'Beige', 'color_hex' => '#e3d7c6', 'sizes' => ['S', 'M', 'L', 'XL'], 'material' => 'Cotton Terry', 'fit' => 'Regular Fit', 'occasion' => 'Winterwear', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1250457-31936350.jpg?auto=format&w=640', 'is_just_in' => true, 'is_fresh_find' => false, 'is_best_seller' => true, 'is_featured' => false],
            ['name' => 'Tan Distinctive Flair Regular Fit Jacket', 'slug' => 'tan-distinctive-flair-regular-fit-jacket', 'sku' => 'PTL-1035903', 'category' => 'men-jackets', 'brand' => 'people', 'gender' => 'Men', 'badge' => 'Best Seller', 'price' => 664, 'mrp' => 1899, 'discount_percent' => 65, 'color' => 'Brown', 'color_hex' => '#a46f46', 'sizes' => ['S', 'M', 'L', 'XL'], 'material' => 'Polyester Blend', 'fit' => 'Regular Fit', 'occasion' => 'Winterwear', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1035903-14641606.jpg?auto=format&w=640', 'is_just_in' => false, 'is_fresh_find' => false, 'is_best_seller' => true, 'is_featured' => false],

            // GIFT STORE (/c/gifting-edit)
            ['name' => 'Blue Check Casual Shirt', 'slug' => 'blue-check-casual-shirt', 'sku' => 'PTL-1267408', 'category' => 'gifting-edit', 'brand' => 'pantaloons-junior', 'gender' => 'Boys', 'badge' => 'Just In', 'price' => 999, 'mrp' => 1299, 'discount_percent' => 23, 'color' => 'Blue', 'color_hex' => '#335c81', 'sizes' => ['4-5Y', '6-7Y', '8-9Y', '10-11Y'], 'material' => '100% Cotton', 'fit' => 'Regular Fit', 'occasion' => 'Festive', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1267408-32973904.jpg?auto=format&w=640', 'is_just_in' => true, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => false],
            ['name' => 'Mustard Embroidered Crop Top Flared Skirt & Overlay Set', 'slug' => 'mustard-embroidered-crop-top-flared-skirt-set', 'sku' => 'PTL-1251635', 'category' => 'gifting-edit', 'brand' => 'akkriti', 'gender' => 'Women', 'badge' => 'Online Exclusive', 'price' => 2999, 'mrp' => 3999, 'discount_percent' => 25, 'color' => 'Mustard', 'color_hex' => '#d19a22', 'sizes' => ['XS', 'S', 'M', 'L', 'XL'], 'material' => 'Poly Georgette', 'fit' => 'Flared Fit', 'occasion' => 'Festive', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1251635-31982942.jpg?auto=format&w=640', 'is_just_in' => false, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => true],
            ['name' => '3-in-1 Brightening Eyeshadow Stack - Jewel', 'slug' => '3-in-1-brightening-eyeshadow-stack-jewel', 'sku' => 'PTL-1093152', 'category' => 'gifting-edit', 'brand' => 'forever-glam', 'gender' => 'Beauty', 'badge' => 'Best Seller', 'price' => 549, 'mrp' => 699, 'discount_percent' => 21, 'color' => 'Multi', 'color_hex' => '#b05677', 'sizes' => ['Onesize'], 'material' => 'Vegan Pigments', 'fit' => 'Compact Stack', 'occasion' => 'Party', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1093152-17502825.jpg?auto=format&w=640', 'is_just_in' => false, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => false],
            ['name' => 'Tan Textured PU Women Belt', 'slug' => 'tan-textured-pu-women-belt', 'sku' => 'PTL-1010921', 'category' => 'gifting-edit', 'brand' => 'forever-glam', 'gender' => 'Women', 'badge' => 'Online Special Price', 'price' => 449, 'mrp' => 499, 'discount_percent' => 10, 'color' => 'Brown', 'color_hex' => '#9c6644', 'sizes' => ['S', 'M', 'L'], 'material' => 'Textured PU', 'fit' => 'Adjustable', 'occasion' => 'Casual', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1010921-13799400.jpg?auto=format&w=640', 'is_just_in' => false, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => false],

            // CHARACTER SHOP (/c/character-shop)
            ['name' => 'White Jennie Graphic T-Shirt', 'slug' => 'white-jennie-graphic-t-shirt', 'sku' => 'PTL-1276911', 'category' => 'character-shop', 'brand' => 'sf-jeans', 'gender' => 'Women', 'badge' => 'Just In', 'price' => 699, 'mrp' => 999, 'discount_percent' => 30, 'color' => 'White', 'color_hex' => '#ffffff', 'sizes' => ['XS', 'S', 'M', 'L', 'XL'], 'material' => '100% Cotton', 'fit' => 'Relaxed Fit', 'occasion' => 'Casual', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1276911-33001166.jpg?auto=format&w=640', 'is_just_in' => false, 'is_fresh_find' => true, 'is_best_seller' => false, 'is_featured' => true],
            ['name' => 'Off-White Batman Graphic Hoodie Sweatshirt with Crossbody Bag', 'slug' => 'off-white-batman-graphic-hoodie-sweatshirt', 'sku' => 'PTL-1280419', 'category' => 'character-shop', 'brand' => 'pantaloons-junior', 'gender' => 'Boys', 'badge' => 'Just In', 'price' => 899, 'mrp' => 1199, 'discount_percent' => 25, 'color' => 'White', 'color_hex' => '#f5f5f0', 'sizes' => ['4-5Y', '6-7Y', '8-9Y', '10-11Y'], 'material' => 'Cotton Fleece', 'fit' => 'Regular Fit', 'occasion' => 'Casual', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1280419-33001320.jpg?auto=format&w=640', 'is_just_in' => true, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => false],
            ['name' => 'Black Mickey Mouse Graphic Hoodie Sweatshirt', 'slug' => 'black-mickey-mouse-graphic-hoodie-sweatshirt', 'sku' => 'PTL-1283860', 'category' => 'character-shop', 'brand' => 'sf-jeans', 'gender' => 'Women', 'badge' => 'Just In', 'price' => 1499, 'mrp' => 1899, 'discount_percent' => 21, 'color' => 'Black', 'color_hex' => '#141414', 'sizes' => ['XS', 'S', 'M', 'L', 'XL'], 'material' => 'Cotton Terry', 'fit' => 'Relaxed Fit', 'occasion' => 'Casual', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1283860-33001670.jpg?auto=format&w=640', 'is_just_in' => false, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => false],
            ['name' => 'White & Blue Colour Block Denim Mini Dress', 'slug' => 'white-blue-colour-block-denim-mini-dress', 'sku' => 'PTL-1230964', 'category' => 'character-shop', 'brand' => 'sf-jeans', 'gender' => 'Women', 'badge' => 'Online Special Price', 'price' => 1234, 'mrp' => 1299, 'discount_percent' => 5, 'color' => 'Blue', 'color_hex' => '#3b679e', 'sizes' => ['XS', 'S', 'M', 'L'], 'material' => 'Cotton Denim', 'fit' => 'A-Line Fit', 'occasion' => 'Casual', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1230964-31283702.jpg?auto=format&w=640', 'is_just_in' => false, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => false],

            // DENIM STORE (/c/denim-fit-check)
            ['name' => 'Blue Carrot Fit Jeans', 'slug' => 'blue-carrot-fit-jeans', 'sku' => 'PTL-1225703', 'category' => 'denim-fit-check', 'brand' => 'sf-jeans', 'gender' => 'Men', 'badge' => 'Online Special Price', 'price' => 1010, 'mrp' => 1499, 'discount_percent' => 33, 'color' => 'Blue', 'color_hex' => '#3a5f8a', 'sizes' => ['28', '30', '32', '34', '36'], 'material' => 'Stretch Cotton Denim', 'fit' => 'Carrot Fit', 'occasion' => 'Casual', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1225703-31118424.jpg?auto=format&w=640', 'is_just_in' => false, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => true],
            ['name' => 'Light Blue Solid Full Length Casual Men Loose Fit Jeans', 'slug' => 'light-blue-loose-fit-jeans', 'sku' => 'PTL-1074453', 'category' => 'denim-fit-check', 'brand' => 'people', 'gender' => 'Men', 'badge' => 'Best Seller', 'price' => 1010, 'mrp' => 1899, 'discount_percent' => 47, 'color' => 'Light Blue', 'color_hex' => '#7fa4c9', 'sizes' => ['28', '30', '32', '34', '36'], 'material' => '100% Cotton Denim', 'fit' => 'Loose Fit', 'occasion' => 'Casual', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1074453-16676343.jpg?auto=format&w=640', 'is_just_in' => false, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => false],
            ['name' => 'Blue Denim Cargo Jeans', 'slug' => 'blue-denim-cargo-jeans', 'sku' => 'PTL-1136800', 'category' => 'denim-fit-check', 'brand' => 'people', 'gender' => 'Men', 'badge' => 'Online Special Price', 'price' => 949, 'mrp' => 1899, 'discount_percent' => 50, 'color' => 'Blue', 'color_hex' => '#35547a', 'sizes' => ['28', '30', '32', '34', '36'], 'material' => 'Cotton Denim', 'fit' => 'Relaxed Fit', 'occasion' => 'Casual', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1136800-20426974.jpg?auto=format&w=640', 'is_just_in' => false, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => false],
            ['name' => 'Blue Panelled Wide Leg Jeans', 'slug' => 'blue-panelled-wide-leg-jeans', 'sku' => 'PTL-1225704', 'category' => 'denim-fit-check', 'brand' => 'sf-jeans', 'gender' => 'Women', 'badge' => 'Just In', 'price' => 1010, 'mrp' => 1699, 'discount_percent' => 41, 'color' => 'Blue', 'color_hex' => '#4973a6', 'sizes' => ['26', '28', '30', '32', '34'], 'material' => 'Cotton Denim', 'fit' => 'Wide Leg', 'occasion' => 'Casual', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1225704-31118431.jpg?auto=format&w=640', 'is_just_in' => false, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => false],
            ['name' => 'Light Blue Denim Shirt', 'slug' => 'light-blue-denim-shirt', 'sku' => 'PTL-1220349', 'category' => 'denim-fit-check', 'brand' => 'people', 'gender' => 'Men', 'badge' => 'Online Special Price', 'price' => 909, 'mrp' => 1299, 'discount_percent' => 30, 'color' => 'Light Blue', 'color_hex' => '#89b0d9', 'sizes' => ['S', 'M', 'L', 'XL'], 'material' => 'Lightweight Chambray Denim', 'fit' => 'Regular Fit', 'occasion' => 'Casual', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1220349-30997992.jpg?auto=format&w=640', 'is_just_in' => false, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => false],

            // FOOTWEAR (/c/footwear)
            ['name' => 'Gold Multi-Strap Slip-on Comfort Sandals', 'slug' => 'gold-multi-strap-slip-on-comfort-sandals', 'sku' => 'PTL-1285267', 'category' => 'footwear', 'brand' => 'forever-glam', 'gender' => 'Women', 'badge' => 'Just In', 'price' => 999, 'mrp' => 1199, 'discount_percent' => 17, 'color' => 'Gold', 'color_hex' => '#d4af37', 'sizes' => ['36', '37', '38', '39', '40'], 'material' => 'Cushioned Synthetic PU', 'fit' => 'Comfort Fit', 'occasion' => 'Festive', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1285267-33050805.jpg?auto=format&w=640', 'is_just_in' => false, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => true],
            ['name' => 'Tan Hardware Detail Slip-on Flat Sandals', 'slug' => 'tan-hardware-detail-slip-on-flat-sandals', 'sku' => 'PTL-1285268', 'category' => 'footwear', 'brand' => 'forever-glam', 'gender' => 'Women', 'badge' => 'Online Special Price', 'price' => 849, 'mrp' => 999, 'discount_percent' => 15, 'color' => 'Brown', 'color_hex' => '#a46f46', 'sizes' => ['36', '37', '38', '39', '40'], 'material' => 'Premium PU', 'fit' => 'Regular Fit', 'occasion' => 'Casual', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1285268-33050743.jpg?auto=format&w=640', 'is_just_in' => false, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => false],
            ['name' => 'Blush Big Buckle Slip-on Patent Comfort Sandals', 'slug' => 'blush-big-buckle-patent-comfort-sandals', 'sku' => 'PTL-1285266', 'category' => 'footwear', 'brand' => 'forever-glam', 'gender' => 'Women', 'badge' => 'Just In', 'price' => 999, 'mrp' => 1299, 'discount_percent' => 23, 'color' => 'Pink', 'color_hex' => '#e8c4c4', 'sizes' => ['36', '37', '38', '39', '40'], 'material' => 'Patent Synthetic', 'fit' => 'Comfort Fit', 'occasion' => 'Casual', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1285266-33050798.jpg?auto=format&w=640', 'is_just_in' => false, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => false],
            ['name' => 'Brown Toe-Cap Detail Slingback Heel Shoes', 'slug' => 'brown-toe-cap-slingback-heel-shoes', 'sku' => 'PTL-1285294', 'category' => 'footwear', 'brand' => 'forever-glam', 'gender' => 'Women', 'badge' => 'Just In', 'price' => 1699, 'mrp' => 1999, 'discount_percent' => 15, 'color' => 'Brown', 'color_hex' => '#6b4226', 'sizes' => ['36', '37', '38', '39', '40'], 'material' => 'Faux Leather', 'fit' => 'Regular Fit', 'occasion' => 'Work Wear', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1285294-33050751.jpg?auto=format&w=640', 'is_just_in' => false, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => false],
            ['name' => 'Nude Velvet Ballerinas', 'slug' => 'nude-velvet-ballerinas', 'sku' => 'PTL-1285265', 'category' => 'footwear', 'brand' => 'forever-glam', 'gender' => 'Women', 'badge' => 'Best Seller', 'price' => 999, 'mrp' => 1299, 'discount_percent' => 23, 'color' => 'Beige', 'color_hex' => '#dfcbb9', 'sizes' => ['36', '37', '38', '39', '40'], 'material' => 'Soft Velvet', 'fit' => 'Regular Fit', 'occasion' => 'Party', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1285265-33050790.jpg?auto=format&w=640', 'is_just_in' => false, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => false],

            // BAGS (/c/bags)
            ['name' => 'Brown Women Solid Handbag', 'slug' => 'brown-women-solid-handbag', 'sku' => 'PTL-1285915', 'category' => 'bags', 'brand' => 'allen-solly', 'gender' => 'Women', 'badge' => 'Online Special Price', 'price' => 5399, 'mrp' => 5999, 'discount_percent' => 10, 'color' => 'Brown', 'color_hex' => '#6b4423', 'sizes' => ['Onesize'], 'material' => 'Structured PU Leather', 'fit' => 'Spacious Tote', 'occasion' => 'Work Wear', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1285915-33052261.jpg?auto=format&w=640', 'is_just_in' => false, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => true],
            ['name' => 'Off White Women Solid Handbag', 'slug' => 'off-white-women-solid-handbag', 'sku' => 'PTL-1285895', 'category' => 'bags', 'brand' => 'allen-solly', 'gender' => 'Women', 'badge' => 'Online Special Price', 'price' => 4499, 'mrp' => 4999, 'discount_percent' => 10, 'color' => 'White', 'color_hex' => '#f2efe9', 'sizes' => ['Onesize'], 'material' => 'Faux Leather', 'fit' => 'Medium Satchel', 'occasion' => 'Work Wear', 'image' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage_-_Thumbnails_1795685681250.jpg?w=640&format=auto', 'is_just_in' => false, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => false],
            ['name' => 'Black Women Solid Sling Bag', 'slug' => 'black-women-solid-sling-bag', 'sku' => 'PTL-1285923', 'category' => 'bags', 'brand' => 'allen-solly', 'gender' => 'Women', 'badge' => 'Just In', 'price' => 4139, 'mrp' => 4599, 'discount_percent' => 10, 'color' => 'Black', 'color_hex' => '#141414', 'sizes' => ['Onesize'], 'material' => 'Premium PU', 'fit' => 'Crossbody Sling', 'occasion' => 'Party', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1285915-33052261.jpg?auto=format&w=640', 'is_just_in' => false, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => false],

            // BEAUTY (/c/beauty)
            ['name' => 'Leather Noir EDP Men 100ml', 'slug' => 'leather-noir-edp-men-100ml', 'sku' => 'PTL-1289297', 'category' => 'beauty', 'brand' => 'ajmal', 'gender' => 'Beauty', 'badge' => 'Just In', 'price' => 899, 'mrp' => 1199, 'discount_percent' => 25, 'color' => 'Black', 'color_hex' => '#1a1a1a', 'sizes' => ['100ml'], 'material' => 'Eau De Parfum', 'fit' => 'Long-Lasting', 'occasion' => 'Party', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1289297-33167964.jpg?auto=format&w=640', 'is_just_in' => true, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => true],
            ['name' => 'Oudh Smear EDP Men 100ml', 'slug' => 'oudh-smear-edp-men-100ml', 'sku' => 'PTL-1289298', 'category' => 'beauty', 'brand' => 'ajmal', 'gender' => 'Beauty', 'badge' => 'Best Seller', 'price' => 899, 'mrp' => 1199, 'discount_percent' => 25, 'color' => 'Brown', 'color_hex' => '#5c3a21', 'sizes' => ['100ml'], 'material' => 'Eau De Parfum', 'fit' => 'Woody Oud', 'occasion' => 'Festive', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1289298-33167957.jpg?auto=format&w=640', 'is_just_in' => false, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => false],
            ['name' => 'Urban Ranger Stride Men Perfume 100ml', 'slug' => 'urban-ranger-stride-men-perfume', 'sku' => 'PTL-1288927', 'category' => 'beauty', 'brand' => 'urban-ranger', 'gender' => 'Beauty', 'badge' => 'Just In', 'price' => 549, 'mrp' => 699, 'discount_percent' => 21, 'color' => 'Blue', 'color_hex' => '#2b547e', 'sizes' => ['100ml'], 'material' => 'Eau De Parfum', 'fit' => 'Fresh Citrus', 'occasion' => 'Casual', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1288927-33148120.jpg?auto=format&w=640', 'is_just_in' => false, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => false],
            ['name' => 'Pink Nourishing Lip Oil Therapy', 'slug' => 'pink-nourishing-lip-oil-therapy', 'sku' => 'PTL-1280712', 'category' => 'beauty', 'brand' => 'forever-glam', 'gender' => 'Beauty', 'badge' => 'Just In', 'price' => 299, 'mrp' => 399, 'discount_percent' => 25, 'color' => 'Pink', 'color_hex' => '#e88da3', 'sizes' => ['Onesize'], 'material' => 'Vitamin E & Jojoba', 'fit' => 'Gloss Finish', 'occasion' => 'Casual', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1280712-32921716.jpg?auto=format&w=640', 'is_just_in' => true, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => false],
            ['name' => 'Cream Skin Protect 4D Compact Foundation NC35', 'slug' => 'cream-skin-protect-4d-compact-foundation', 'sku' => 'PTL-1280501', 'category' => 'beauty', 'brand' => 'forever-glam', 'gender' => 'Beauty', 'badge' => 'Best Seller', 'price' => 449, 'mrp' => 549, 'discount_percent' => 18, 'color' => 'Beige', 'color_hex' => '#dfb995', 'sizes' => ['NC35'], 'material' => 'SPF 25 Matte Formula', 'fit' => 'Full Coverage', 'occasion' => 'Work Wear', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1280501-32921525.jpg?auto=format&w=640', 'is_just_in' => false, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => false],

            // INNERWEAR (/c/innerwear)
            ['name' => 'Medium Grey Men Printed Regular Fit Trunk', 'slug' => 'medium-grey-men-printed-trunk', 'sku' => 'PTL-1287926', 'category' => 'innerwear', 'brand' => 'van-heusen', 'gender' => 'Men', 'badge' => 'Just In', 'price' => 749, 'mrp' => 899, 'discount_percent' => 17, 'color' => 'Grey', 'color_hex' => '#888b90', 'sizes' => ['S', 'M', 'L', 'XL', '2XL'], 'material' => 'Antibacterial Cotton Stretch', 'fit' => 'Regular Fit', 'occasion' => 'Casual', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1287926-33127363.jpg?auto=format&w=640', 'is_just_in' => false, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => false],
            ['name' => 'Green Men Solid Regular Fit Trunk', 'slug' => 'green-men-solid-trunk', 'sku' => 'PTL-1287929', 'category' => 'innerwear', 'brand' => 'van-heusen', 'gender' => 'Men', 'badge' => 'Just In', 'price' => 999, 'mrp' => 1199, 'discount_percent' => 17, 'color' => 'Green', 'color_hex' => '#2d5a3c', 'sizes' => ['S', 'M', 'L', 'XL'], 'material' => 'Combed Cotton Elastane', 'fit' => 'Regular Fit', 'occasion' => 'Casual', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1287929-33127387.jpg?auto=format&w=640', 'is_just_in' => false, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => false],
            ['name' => 'Khaki Women Solid Regular Fit Panty Pack', 'slug' => 'khaki-women-solid-panty-pack', 'sku' => 'PTL-1287930', 'category' => 'innerwear', 'brand' => 'van-heusen', 'gender' => 'Women', 'badge' => 'Best Seller', 'price' => 1499, 'mrp' => 1699, 'discount_percent' => 12, 'color' => 'Beige', 'color_hex' => '#c3b091', 'sizes' => ['XS', 'S', 'M', 'L', 'XL'], 'material' => 'Soft Modal Cotton', 'fit' => 'Regular Fit', 'occasion' => 'Casual', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1287930-33125684.jpg?auto=format&w=640', 'is_just_in' => false, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => false],
            ['name' => 'Beige Women Solid Regular Fit Panty Pack', 'slug' => 'beige-women-solid-panty-pack', 'sku' => 'PTL-1287931', 'category' => 'innerwear', 'brand' => 'van-heusen', 'gender' => 'Women', 'badge' => 'Just In', 'price' => 1299, 'mrp' => 1499, 'discount_percent' => 13, 'color' => 'Beige', 'color_hex' => '#dfd3c3', 'sizes' => ['XS', 'S', 'M', 'L', 'XL'], 'material' => 'Cotton Stretch', 'fit' => 'Regular Fit', 'occasion' => 'Casual', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1287931-33125691.jpg?auto=format&w=640', 'is_just_in' => false, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => false],

            // JEWELLERY (/c/jewellery)
            ['name' => 'Black Multi-Strand Bracelet', 'slug' => 'black-multi-strand-bracelet', 'sku' => 'PTL-1281135', 'category' => 'jewellery', 'brand' => 'urban-ranger', 'gender' => 'Men', 'badge' => 'Just In', 'price' => 499, 'mrp' => 599, 'discount_percent' => 17, 'color' => 'Black', 'color_hex' => '#141414', 'sizes' => ['Onesize'], 'material' => 'Braided Faux Leather & Alloy', 'fit' => 'Adjustable', 'occasion' => 'Casual', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1281135-33051124.jpg?auto=format&w=640', 'is_just_in' => false, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => false],
            ['name' => 'Black & Brown Multi-Strand Bracelet', 'slug' => 'black-brown-multi-strand-bracelet', 'sku' => 'PTL-1281134', 'category' => 'jewellery', 'brand' => 'urban-ranger', 'gender' => 'Men', 'badge' => 'Just In', 'price' => 399, 'mrp' => 499, 'discount_percent' => 20, 'color' => 'Brown', 'color_hex' => '#5c3c24', 'sizes' => ['Onesize'], 'material' => 'Braided PU & Metal', 'fit' => 'Adjustable', 'occasion' => 'Casual', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1281134-33051119.jpg?auto=format&w=640', 'is_just_in' => false, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => false],
            ['name' => 'Gold Assorted Bangle Set - Pack of 9', 'slug' => 'gold-assorted-bangle-set-pack-of-9', 'sku' => 'PTL-1207551', 'category' => 'jewellery', 'brand' => 'forever-glam', 'gender' => 'Women', 'badge' => 'Online Special Price', 'price' => 449, 'mrp' => 499, 'discount_percent' => 10, 'color' => 'Gold', 'color_hex' => '#d4af37', 'sizes' => ['Onesize'], 'material' => 'Gold-Plated Alloy', 'fit' => 'Standard', 'occasion' => 'Festive', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1207551-27191707.jpg?auto=format&w=640', 'is_just_in' => false, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => false],
            ['name' => 'Gold Solid Alloy Women Necklace', 'slug' => 'gold-solid-alloy-women-necklace', 'sku' => 'PTL-1083831', 'category' => 'jewellery', 'brand' => 'forever-glam', 'gender' => 'Women', 'badge' => 'Online Special Price', 'price' => 454, 'mrp' => 699, 'discount_percent' => 35, 'color' => 'Gold', 'color_hex' => '#d4af37', 'sizes' => ['Onesize'], 'material' => 'Brass Alloy', 'fit' => 'Adjustable Clasp', 'occasion' => 'Party', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1083831-16783349.jpg?auto=format&w=640', 'is_just_in' => false, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => false],
            ['name' => 'White Solid Alloy Women Necklace', 'slug' => 'white-solid-alloy-women-necklace', 'sku' => 'PTL-1068303', 'category' => 'jewellery', 'brand' => 'forever-glam', 'gender' => 'Women', 'badge' => 'Online Special Price', 'price' => 389, 'mrp' => 599, 'discount_percent' => 35, 'color' => 'White', 'color_hex' => '#f8f8f5', 'sizes' => ['Onesize'], 'material' => 'Pearl & Alloy', 'fit' => 'Adjustable Clasp', 'occasion' => 'Party', 'image' => 'https://imagescdn.pantaloons.com/img/app/product/1/1068303-17052680.jpg?auto=format&w=640', 'is_just_in' => false, 'is_fresh_find' => false, 'is_best_seller' => false, 'is_featured' => false],

            // GROCERY & COOKING OILS
            ['name' => 'Cold-Pressed Kachi Ghani Mustard Oil (1 Litre)', 'slug' => 'cold-pressed-kachi-ghani-mustard-oil-1l', 'sku' => 'GRC-OIL-1001', 'category' => 'mustard-cold-pressed-oils', 'brand' => 'pureharvest', 'gender' => 'Oils & Ghee', 'badge' => 'Best Seller', 'price' => 245, 'mrp' => 295, 'discount_percent' => 17, 'color' => 'Golden Amber', 'color_hex' => '#d97706', 'sizes' => ['500ml', '1L', '2L', '5L'], 'material' => '100% Pure Cold-Pressed Mustard Seeds', 'fit' => 'Wood-Pressed Grade A', 'occasion' => 'Daily Cooking', 'image' => 'uploads/products/mustard-oil.jpg', 'is_just_in' => true, 'is_fresh_find' => true, 'is_best_seller' => true, 'is_featured' => true],
            ['name' => 'Extra Virgin Olive Oil — Cold Extracted (500 ml)', 'slug' => 'extra-virgin-olive-oil-500ml', 'sku' => 'GRC-OIL-1002', 'category' => 'cooking-oils-ghee', 'brand' => 'pureharvest', 'gender' => 'Oils & Ghee', 'badge' => 'Just In', 'price' => 649, 'mrp' => 850, 'discount_percent' => 24, 'color' => 'Emerald Green', 'color_hex' => '#3f6212', 'sizes' => ['250ml', '500ml', '1L'], 'material' => 'First Cold-Pressed Mediterranean Olives', 'fit' => 'Extra Virgin', 'occasion' => 'Salads & Healthy Cooking', 'image' => 'uploads/products/olive-oil.jpg', 'is_just_in' => true, 'is_fresh_find' => true, 'is_best_seller' => false, 'is_featured' => true],
            ['name' => 'Pure A2 Cow Desi Ghee — Bilona Glass Jar (500 ml)', 'slug' => 'pure-a2-cow-desi-ghee-500ml', 'sku' => 'GRC-OIL-1003', 'category' => 'cooking-oils-ghee', 'brand' => 'pureharvest', 'gender' => 'Oils & Ghee', 'badge' => 'Best Seller', 'price' => 699, 'mrp' => 849, 'discount_percent' => 18, 'color' => 'Golden', 'color_hex' => '#eab308', 'sizes' => ['250ml', '500ml', '1L'], 'material' => '100% Cultured A2 Cow Milk Fat', 'fit' => 'Traditional Bilona', 'occasion' => 'Daily & Festive Cooking', 'image' => 'uploads/products/desi-ghee.jpg', 'is_just_in' => false, 'is_fresh_find' => true, 'is_best_seller' => true, 'is_featured' => true],
            ['name' => 'Refined Lite Sunflower Cooking Oil (1 Litre)', 'slug' => 'refined-lite-sunflower-cooking-oil-1l', 'sku' => 'GRC-OIL-1004', 'category' => 'cooking-oils-ghee', 'brand' => 'pureharvest', 'gender' => 'Oils & Ghee', 'badge' => 'Online Special Price', 'price' => 165, 'mrp' => 199, 'discount_percent' => 17, 'color' => 'Light Gold', 'color_hex' => '#facc15', 'sizes' => ['1L', '2L', '5L'], 'material' => 'Vitamin A & D Fortified Sunflower Oil', 'fit' => 'Low Absorb Lite', 'occasion' => 'Everyday Frying & Cooking', 'image' => 'uploads/products/sunflower-oil.jpg', 'is_just_in' => false, 'is_fresh_find' => false, 'is_best_seller' => true, 'is_featured' => false],
            ['name' => 'Royal Aged Basmati Rice & Dal Combo Pack (5 Kg)', 'slug' => 'royal-aged-basmati-rice-combo-5kg', 'sku' => 'GRC-STP-2001', 'category' => 'rice-atta-pulses', 'brand' => 'shahi-pantry', 'gender' => 'Grocery', 'badge' => 'Best Seller', 'price' => 620, 'mrp' => 799, 'discount_percent' => 22, 'color' => 'Ivory White', 'color_hex' => '#f5f5f4', 'sizes' => ['1Kg', '5Kg', '10Kg'], 'material' => '2-Year Aged Extra-Long Grain Basmati & Pulses', 'fit' => 'Export Quality', 'occasion' => 'Biryani & Daily Meals', 'image' => 'uploads/products/basmati-staples.jpg', 'is_just_in' => true, 'is_fresh_find' => false, 'is_best_seller' => true, 'is_featured' => true],
            ['name' => 'Whole Spices, Saffron & California Almonds Pack (500g)', 'slug' => 'whole-spices-saffron-almonds-pack', 'sku' => 'GRC-SPC-3001', 'category' => 'spices-masala-dry-fruits', 'brand' => 'shahi-pantry', 'gender' => 'Pantry', 'badge' => 'Just In', 'price' => 480, 'mrp' => 599, 'discount_percent' => 20, 'color' => 'Multi Spice', 'color_hex' => '#b45309', 'sizes' => ['250g', '500g', '1Kg'], 'material' => 'Handpicked Green Cardamom, Cinnamon, Cloves & Almonds', 'fit' => 'Aromatic Whole Grade', 'occasion' => 'Gifting & Kitchen Pantry', 'image' => 'uploads/products/spices-dryfruits.jpg', 'is_just_in' => true, 'is_fresh_find' => true, 'is_best_seller' => false, 'is_featured' => false],
            ['name' => 'Assam Orthodox Gold Leaf Tea Tin (250g)', 'slug' => 'assam-orthodox-gold-leaf-tea-250g', 'sku' => 'GRC-TEA-4001', 'category' => 'tea-coffee-beverages', 'brand' => 'shahi-pantry', 'gender' => 'Grocery', 'badge' => 'Online Special Price', 'price' => 325, 'mrp' => 399, 'discount_percent' => 19, 'color' => 'Emerald Tin', 'color_hex' => '#065f46', 'sizes' => ['250g', '500g'], 'material' => 'Single-Origin Upper Assam Long Leaf Tea', 'fit' => 'Second Flush Gold Tips', 'occasion' => 'Morning & Evening Tea', 'image' => 'uploads/products/assam-tea.jpg', 'is_just_in' => false, 'is_fresh_find' => true, 'is_best_seller' => false, 'is_featured' => true],
        ];

        $productModels = [];
        foreach ($productsData as $p) {
            $categoryId = $catMap[$p['category']]->id ?? $catMap['women-westernwear']->id;
            $brandId = $brandMap[$p['brand']]->id ?? null;

            $productModels[] = Product::query()->updateOrCreate(
                ['slug' => $p['slug']],
                [
                    'category_id' => $categoryId,
                    'brand_id' => $brandId,
                    'name' => $p['name'],
                    'sku' => $p['sku'],
                    'gender' => $p['gender'],
                    'badge' => $p['badge'],
                    'price' => $p['price'],
                    'mrp' => $p['mrp'],
                    'discount_percent' => $p['discount_percent'],
                    'color' => $p['color'],
                    'color_hex' => $p['color_hex'],
                    'sizes' => $p['sizes'],
                    'stock' => rand(18, 65),
                    'material' => $p['material'],
                    'fit' => $p['fit'],
                    'occasion' => $p['occasion'],
                    'pattern' => 'Signature Edition',
                    'neck' => 'Standard',
                    'sleeve' => 'Regular',
                    'wash_care' => 'Gentle Care',
                    'short_description' => 'Crafted for effortless Pantaloons style with breathable fabric, tailored finishing, and all-day comfort.',
                    'description' => 'Elevate your wardrobe with this signature piece from Pantaloons. Designed with modern silhouettes, refined fabric drape, and thoughtful detailing that transitions seamlessly from day to evening.',
                    'manufacturing_details' => 'Manufactured & Marketed by Aditya Birla Fashion and Retail Limited, Piramal Agastya Corporate Park, Kurla West, Mumbai - 400070. Country of Origin: India.',
                    'image' => $p['image'],
                    'gallery' => $p['gallery'] ?? [$p['image']],
                    'rating' => 4.6,
                    'reviews_count' => 2,
                    'is_just_in' => $p['is_just_in'],
                    'is_fresh_find' => $p['is_fresh_find'],
                    'is_best_seller' => $p['is_best_seller'],
                    'is_featured' => $p['is_featured'],
                    'is_active' => true,
                ]
            );
        }

        // 5. ALL OFFICIAL BANNERS & EXACT 12 CATEGORY STORY STRIP ROUTES
        Banner::query()->delete();
        $banners = [
            // 5 Hero Carousel Slides (Main Hero -> Exact Pantaloons Collections Filtered Page!)
            ['placement' => 'hero', 'title' => 'On The Move', 'link_url' => '/c/collections?page=1&orderway=asc&orderby=popular&fp[]=Gender__fq%3AMen%7CGender__fq%3AWomen%7CCategory__fq%3AShirts%7CCategory__fq%3AT-Shirts%7CCategory__fq%3ATops%7CCategory__fq%3ASports%20T-Shirts%7CCategory__fq%3ASports%20Tops', 'image_desktop' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage_-_Hero_Banner_1795171737527.jpg?w=1920&format=auto', 'sort_order' => 1],
            ['placement' => 'hero', 'title' => 'AW26 Collection', 'link_url' => '/c/autumn-winter-collection', 'image_desktop' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage_-_Hero_Banner_1796006722672.jpg?w=1920&format=auto', 'sort_order' => 2],
            ['placement' => 'hero', 'title' => 'Winter Edit', 'link_url' => '/special/winter-shop', 'image_desktop' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage_-_Hero_Banner_17957700862182.jpg?w=1920&format=auto', 'sort_order' => 3],
            ['placement' => 'hero', 'title' => 'Spark Your Imagination', 'link_url' => '/shop?sort=discount', 'image_desktop' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage_-_Hero_Banner_17957700862181.jpg?w=1920&format=auto', 'sort_order' => 4],
            ['placement' => 'hero', 'title' => 'Festive & Soirée Dressing', 'link_url' => '/c/gifting-edit', 'image_desktop' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage_-_Hero_Banner_1795765136002.jpg?w=1920&format=auto', 'sort_order' => 5],

            // ALL 12 Official Category Story Strip Items -> EXACT Matching Destinations!
            ['placement' => 'story_strip', 'title' => 'AW26', 'link_url' => '/c/autumn-winter-collection', 'image_desktop' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage_-_Thumbnails_1795685040774.jpg?w=640&format=auto', 'sort_order' => 1],
            ['placement' => 'story_strip', 'title' => 'Winter Store', 'link_url' => '/special/winter-shop', 'image_desktop' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage_-_Thumbnails_1795685061287.jpg?w=640&format=auto', 'sort_order' => 2],
            ['placement' => 'story_strip', 'title' => 'Gift Store', 'link_url' => '/c/gifting-edit', 'image_desktop' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage_-_Thumbnails_1795685450932.jpg?w=640&format=auto', 'sort_order' => 3],
            ['placement' => 'story_strip', 'title' => 'Doomsday Mode', 'link_url' => '/special/marvel', 'image_desktop' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage_-_Thumbnails_17960348736300.gif?w=640&format=auto', 'sort_order' => 4],
            ['placement' => 'story_strip', 'title' => 'Character Shop', 'link_url' => '/c/character-shop', 'image_desktop' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage_-_Thumbnails_1795685128010.jpg?w=640&format=auto', 'sort_order' => 5],
            ['placement' => 'story_strip', 'title' => 'Denim Store', 'link_url' => '/special/denim-shop', 'image_desktop' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage_-_Thumbnails_1795685103163.jpg?w=640&format=auto', 'sort_order' => 6],
            ['placement' => 'story_strip', 'title' => 'Footwear', 'link_url' => '/c/footwear', 'image_desktop' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage_-_Thumbnails_1795685528017.jpg?w=640&format=auto', 'sort_order' => 7],
            ['placement' => 'story_strip', 'title' => 'Bags', 'link_url' => '/c/bags', 'image_desktop' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage_-_Thumbnails_1795685681250.jpg?w=640&format=auto', 'sort_order' => 8],
            ['placement' => 'story_strip', 'title' => 'Beauty', 'link_url' => '/c/beauty', 'image_desktop' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage_-_Thumbnails_1795685711849.jpg?w=640&format=auto', 'sort_order' => 9],
            ['placement' => 'story_strip', 'title' => 'Innerwear', 'link_url' => '/c/innerwear', 'image_desktop' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage_-_Thumbnails_1795684929944.jpg?w=640&format=auto', 'sort_order' => 10],
            ['placement' => 'story_strip', 'title' => 'Jewellery', 'link_url' => '/c/jewellery', 'image_desktop' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage_-_Thumbnails_1795692482564.jpg?w=640&format=auto', 'sort_order' => 11],
            ['placement' => 'story_strip', 'title' => 'Gift Card', 'link_url' => '/gift-card', 'image_desktop' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage_-_Thumbnails_1795692506069.jpg?w=640&format=auto', 'sort_order' => 12],

            // 2x2 Editorial Lookbook Grid
            ['placement' => 'lookbook_grid', 'title' => 'Midnight Muse', 'subtitle' => 'Statement Dressing For Winter Soirées', 'cta_text' => 'SHOP NOW', 'link_url' => '/shop?occasion=Party', 'image_desktop' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage-Overlay_1795186308910.jpg', 'sort_order' => 1],
            ['placement' => 'lookbook_grid', 'title' => 'Western Echo', 'subtitle' => 'Rugged & Vintage-Inspired Details', 'cta_text' => 'SHOP NOW', 'link_url' => '/special/denim-shop', 'image_desktop' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage-Overlay_17951864748690.jpg', 'sort_order' => 2],
            ['placement' => 'lookbook_grid', 'title' => 'Winter Whimsy', 'subtitle' => 'Warm Styles For Playful Adventures', 'cta_text' => 'SHOP NOW', 'link_url' => '/special/winter-shop', 'image_desktop' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage-Overlay_17951868784120.jpg', 'sort_order' => 3],
            ['placement' => 'lookbook_grid', 'title' => 'Polished Pastels', 'subtitle' => 'Workday Looks In Softer Hues', 'cta_text' => 'SHOP NOW', 'link_url' => '/shop?occasion=Work+Wear', 'image_desktop' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage-Overlay_1793964405848.jpg', 'sort_order' => 4],

            // Season's Standout Looks
            ['placement' => 'standout_looks', 'title' => 'Look 1', 'cta_text' => 'Shop All', 'link_url' => '/c/women-dresses', 'image_desktop' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage-_STL_1795255486277.png?w=400&format=auto', 'sort_order' => 1],
            ['placement' => 'standout_looks', 'title' => 'Look 2', 'cta_text' => 'Shop All', 'link_url' => '/c/men-jackets', 'image_desktop' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage-_STL_1795254502349.jpg?w=400&format=auto', 'sort_order' => 2],
            ['placement' => 'standout_looks', 'title' => 'Look 3', 'cta_text' => 'Shop All', 'link_url' => '/c/women-westernwear', 'image_desktop' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage-_STL_1795254609882.jpg?w=400&format=auto', 'sort_order' => 3],
            ['placement' => 'standout_looks', 'title' => 'Look 4', 'cta_text' => 'Shop All', 'link_url' => '/special/denim-shop', 'image_desktop' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage-_STL_1795254654328.jpg?w=400&format=auto', 'sort_order' => 4],
            ['placement' => 'standout_looks', 'title' => 'Look 5', 'cta_text' => 'Shop All', 'link_url' => '/special/winter-shop', 'image_desktop' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage-_STL_1795254709557.jpg?w=400&format=auto', 'sort_order' => 5],
            ['placement' => 'standout_looks', 'title' => 'Look 6', 'cta_text' => 'Shop All', 'link_url' => '/shop?occasion=Party', 'image_desktop' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage-_STL_1795254740465.jpg?w=400&format=auto', 'sort_order' => 6],
            ['placement' => 'standout_looks', 'title' => 'Look 7', 'cta_text' => 'Shop All', 'link_url' => '/c/women-kurtas', 'image_desktop' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage-_STL_1795254766031.jpg?w=400&format=auto', 'sort_order' => 7],
            ['placement' => 'standout_looks', 'title' => 'Look 8', 'cta_text' => 'Shop All', 'link_url' => '/c/men-sweatshirts', 'image_desktop' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage-_STL_1795254801010.jpg?w=400&format=auto', 'sort_order' => 8],
            ['placement' => 'standout_looks', 'title' => 'Look 9', 'cta_text' => 'Shop All', 'link_url' => '/c/character-shop', 'image_desktop' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage-_STL_1795254846012.jpg?w=400&format=auto', 'sort_order' => 9],
            ['placement' => 'standout_looks', 'title' => 'Look 10', 'cta_text' => 'Shop All', 'link_url' => '/c/autumn-winter-collection', 'image_desktop' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage-_STL_1795254896699.jpg?w=400&format=auto', 'sort_order' => 10],

            // Trending Styles
            ['placement' => 'trending_styles', 'title' => 'Boho Mood', 'link_url' => '/c/women-westernwear', 'image_desktop' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage-_Trending_Now_1795764195610.png?w=326&format=auto', 'sort_order' => 1],
            ['placement' => 'trending_styles', 'title' => 'Baggy Cool', 'link_url' => '/special/denim-shop', 'image_desktop' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage-_Trending_Now_1795764235943.png?w=326&format=auto', 'sort_order' => 2],
            ['placement' => 'trending_styles', 'title' => 'Mini Explorers', 'link_url' => '/c/character-shop', 'image_desktop' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage-_Trending_Now_1795764263135.png?w=326&format=auto', 'sort_order' => 3],
            ['placement' => 'trending_styles', 'title' => 'After Hours', 'link_url' => '/c/women-dresses', 'image_desktop' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage-_Trending_Now_1795764311199.png?w=326&format=auto', 'sort_order' => 4],

            // Instagram Lookbook
            ['placement' => 'instagram_gram', 'title' => '@moshw_wave', 'meta' => '@moshw_wave', 'link_url' => '/c/autumn-winter-collection', 'image_desktop' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage_-_Instagram_1772460782912.jpg?w=456&format=auto', 'sort_order' => 1],
            ['placement' => 'instagram_gram', 'title' => '@divainprogress', 'meta' => '@divainprogress', 'link_url' => '/c/women-dresses', 'image_desktop' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage_-_Instagram_1772460868155.jpg?w=456&format=auto', 'sort_order' => 2],
            ['placement' => 'instagram_gram', 'title' => '@richikabose', 'meta' => '@richikabose', 'link_url' => '/special/winter-shop', 'image_desktop' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage_-_Instagram_1772460937879.jpg?w=456&format=auto', 'sort_order' => 3],
            ['placement' => 'instagram_gram', 'title' => '@shivya_jhaa', 'meta' => '@shivya_jhaa', 'link_url' => '/brand/annabelle', 'image_desktop' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage_-_Instagram_1772658812782.jpg?w=456&format=auto', 'sort_order' => 4],
            ['placement' => 'instagram_gram', 'title' => '@misscalcutta_._', 'meta' => '@misscalcutta_._', 'link_url' => '/brand/akkriti', 'image_desktop' => 'https://imagescdn.pantaloons.com/uploads/micrositmedia/production/home_Homepage_-_Instagram_1772658908732.jpg?w=456&format=auto', 'sort_order' => 5],

            // Video Campaign
            ['placement' => 'video_campaign', 'title' => 'See who you can be', 'subtitle' => 'Spark Your Imagination', 'cta_text' => 'SHOP NOW', 'link_url' => '/shop', 'image_desktop' => 'https://imagescdn.pantaloons.com/micrositmedia/production/20261210_Spark_HP_Video_Thumbnail_Web_3797_1791797595665.jpg', 'meta' => 'https://assets.trendin.com/uploads/images/pantaloons/cms/Men/PANTALOONS_15SEC_111026_WITH+SUB_WO_TOP_LOGO.mp4', 'sort_order' => 1],

            // Official PLP Inline Promo Banner (Grid Index 15 / Row 4)
            ['placement' => 'plp_promo', 'title' => 'A HOT TAKE ON COLD', 'subtitle' => 'Explore the Winter Store Collection', 'cta_text' => 'SHOP WINTER', 'link_url' => '/special/winter-shop', 'image_desktop' => 'https://imagescdn.pantaloons.com/img/app/categorymedia/production/1/177--1-23582.jpg?w=1800', 'sort_order' => 1],
        ];

        foreach ($banners as $banner) {
            Banner::query()->create($banner + ['is_active' => true]);
        }

        // 6. Coupons, Stores, Reviews, Orders, Subscribers, Settings
        $coupons = [
            ['code' => 'PTEXTRA1000', 'title' => 'Flat ₹ 1000 OFF', 'description' => 'On orders above ₹ 3999 across all collections', 'discount_type' => 'fixed', 'discount_value' => 1000, 'min_order_amount' => 3999, 'max_discount' => 1000, 'expires_at' => now()->addMonths(6)],
            ['code' => 'WELCOME500', 'title' => 'Flat ₹ 500 OFF', 'description' => 'Welcome offer on your first Pantaloons order above ₹ 1999', 'discount_type' => 'fixed', 'discount_value' => 500, 'min_order_amount' => 1999, 'max_discount' => 500, 'expires_at' => now()->addMonths(6)],
            ['code' => 'PANTALOONS15', 'title' => 'Extra 15% OFF', 'description' => 'Extra 15% off up to ₹ 750 on orders above ₹ 1499', 'discount_type' => 'percent', 'discount_value' => 15, 'min_order_amount' => 1499, 'max_discount' => 750, 'expires_at' => now()->addMonths(6)],
            ['code' => 'SPARK10', 'title' => 'Flat 10% OFF', 'description' => 'Applicable on all Just In & Best Seller items', 'discount_type' => 'percent', 'discount_value' => 10, 'min_order_amount' => 999, 'max_discount' => 500, 'expires_at' => now()->addMonths(6)],
        ];
        foreach ($coupons as $c) {
            Coupon::query()->updateOrCreate(['code' => $c['code']], $c + ['is_active' => true]);
        }

        $stores = [
            ['name' => 'Pantaloons — Phoenix Marketcity', 'city' => 'Mumbai', 'state' => 'Maharashtra', 'address' => 'LBS Marg, Kurla West, Phoenix Marketcity Mall, Ground & 1st Floor', 'pincode' => '400070', 'phone' => '022-61801400', 'timings' => '11:00 AM - 9:30 PM'],
            ['name' => 'Pantaloons — South City Mall', 'city' => 'Kolkata', 'state' => 'West Bengal', 'address' => '375 Prince Anwar Shah Road, South City Mall, Level 1 & 2', 'pincode' => '700068', 'phone' => '033-40072211', 'timings' => '10:30 AM - 9:30 PM'],
            ['name' => 'Pantaloons — Select CITYWALK', 'city' => 'New Delhi', 'state' => 'Delhi', 'address' => 'A-3 District Centre, Saket, Select CITYWALK', 'pincode' => '110017', 'phone' => '011-42114200', 'timings' => '10:30 AM - 9:30 PM'],
            ['name' => 'Pantaloons — Orion Mall', 'city' => 'Bengaluru', 'state' => 'Karnataka', 'address' => 'Brigade Gateway, Dr Rajkumar Road, Malleshwaram West', 'pincode' => '560055', 'phone' => '080-22682055', 'timings' => '10:30 AM - 10:00 PM'],
            ['name' => 'Pantaloons — Inorbit Mall', 'city' => 'Hyderabad', 'state' => 'Telangana', 'address' => 'Mindspace Madhapur, HITEC City, Inorbit Mall', 'pincode' => '500081', 'phone' => '040-44880100', 'timings' => '11:00 AM - 9:30 PM'],
            ['name' => 'Pantaloons — Pavilion Mall', 'city' => 'Pune', 'state' => 'Maharashtra', 'address' => 'Senapati Bapat Road, Shivajinagar, Pavilion Mall', 'pincode' => '411016', 'phone' => '020-66421200', 'timings' => '11:00 AM - 9:30 PM'],
        ];
        foreach ($stores as $s) {
            Store::query()->updateOrCreate(['name' => $s['name']], $s + ['is_active' => true]);
        }

        if (Review::query()->count() === 0 && count($productModels) >= 3) {
            Review::query()->create(['product_id' => $productModels[0]->id, 'reviewer_name' => 'Meera Sen', 'rating' => 5, 'title' => 'Gorgeous embroidery & fit', 'comment' => 'True to size and super soft viscose rayon fabric. Looks exactly like the Pantaloons store piece!', 'is_verified' => true, 'is_approved' => true]);
            Review::query()->create(['product_id' => $productModels[0]->id, 'reviewer_name' => 'Ritika Kapoor', 'rating' => 4, 'title' => 'Elegant everyday dress', 'comment' => 'Loved the ecru tone and comfortable flare. Express delivery arrived in 2 days.', 'is_verified' => true, 'is_approved' => true]);
        }

        if (Order::query()->count() === 0 && count($productModels) >= 6) {
            $sampleOrders = [
                ['num' => 'PTL-2026-1001', 'customer' => $customerModels[0], 'city' => 'Kolkata', 'state' => 'West Bengal', 'pin' => '700068', 'status' => 'delivered', 'pay_method' => 'upi', 'pay_status' => 'paid', 'items' => [$productModels[0], $productModels[3]], 'coupon' => 'WELCOME500', 'discount' => 500],
                ['num' => 'PTL-2026-1002', 'customer' => $customerModels[1], 'city' => 'Mumbai', 'state' => 'Maharashtra', 'pin' => '400070', 'status' => 'shipped', 'pay_method' => 'card', 'pay_status' => 'paid', 'items' => [$productModels[1], $productModels[10]], 'coupon' => 'PTEXTRA1000', 'discount' => 1000],
                ['num' => 'PTL-2026-1003', 'customer' => $customerModels[2], 'city' => 'Bengaluru', 'state' => 'Karnataka', 'pin' => '560055', 'status' => 'confirmed', 'pay_method' => 'cod', 'pay_status' => 'pending', 'items' => [$productModels[18]], 'coupon' => null, 'discount' => 0],
                ['num' => 'PTL-2026-1004', 'customer' => $customerModels[3], 'city' => 'New Delhi', 'state' => 'Delhi', 'pin' => '110017', 'status' => 'pending', 'pay_method' => 'cod', 'pay_status' => 'pending', 'items' => [$productModels[20], $productModels[21]], 'coupon' => 'SPARK10', 'discount' => 318],
            ];
            foreach ($sampleOrders as $idx => $o) {
                $subtotal = collect($o['items'])->sum('price');
                $shipping = $subtotal >= 1000 ? 0 : 99;
                $total = max(0, $subtotal - $o['discount'] + $shipping);

                $order = Order::query()->create([
                    'order_number' => $o['num'], 'user_id' => $o['customer']->id,
                    'customer_name' => $o['customer']->name, 'customer_email' => $o['customer']->email, 'customer_phone' => $o['customer']->phone,
                    'shipping_address' => 'Flat 402, Skyline Residency, Main Boulevard',
                    'city' => $o['city'], 'state' => $o['state'], 'pincode' => $o['pin'],
                    'payment_method' => $o['pay_method'], 'payment_status' => $o['pay_status'], 'status' => $o['status'],
                    'is_seen_by_admin' => in_array($o['status'], ['delivered', 'shipped'], true),
                    'delivery_method' => 'standard',
                    'subtotal' => $subtotal, 'discount_amount' => $o['discount'], 'shipping_amount' => $shipping, 'total_amount' => $total,
                    'coupon_code' => $o['coupon'], 'created_at' => now()->subDays(4 - $idx),
                ]);

                foreach ($o['items'] as $prod) {
                    OrderItem::query()->create([
                        'order_id' => $order->id, 'product_id' => $prod->id, 'product_name' => $prod->name,
                        'brand_name' => $prod->brand?->name ?? 'Pantaloons', 'product_image' => $prod->image,
                        'size' => $prod->sizes[0] ?? 'M', 'color' => $prod->color, 'quantity' => 1,
                        'unit_price' => $prod->price, 'mrp' => $prod->mrp, 'line_total' => $prod->price,
                    ]);
                }
            }
        }

        Subscriber::query()->firstOrCreate(['email' => 'fashionista@example.com']);
        Subscriber::query()->firstOrCreate(['email' => 'styleclub@example.com']);
        if (ContactMessage::query()->count() === 0) {
            ContactMessage::query()->create(['name' => 'Aditi Roy', 'email' => 'aditi.roy@example.com', 'phone' => '9831001122', 'subject' => 'Greencard 7-Star Membership Query', 'message' => 'Hello Pantaloons team, how do I link my store Greencard points with my online account?', 'status' => 'new']);
        }

        $settings = [
            ['key' => 'site_name', 'value' => 'Pantaloons', 'group' => 'general', 'label' => 'Store Name', 'type' => 'text'],
            ['key' => 'site_tagline', 'value' => 'Spark Your Imagination', 'group' => 'general', 'label' => 'Store Tagline', 'type' => 'text'],
            ['key' => 'logo_url', 'value' => 'uploads/branding/ndk-fashion-logo.png', 'group' => 'general', 'label' => 'Logo URL', 'type' => 'image'],
            ['key' => 'primary_color', 'value' => '#00b0b5', 'group' => 'general', 'label' => 'Brand Primary Color', 'type' => 'color'],
            ['key' => 'accent_color', 'value' => '#f9c922', 'group' => 'general', 'label' => 'Brand Accent Yellow', 'type' => 'color'],
            ['key' => 'currency_symbol', 'value' => '₹', 'group' => 'general', 'label' => 'Currency Symbol', 'type' => 'text'],
            ['key' => 'free_shipping_threshold', 'value' => '1000', 'group' => 'general', 'label' => 'Free Shipping Above (₹)', 'type' => 'text'],
            ['key' => 'instore_tooltip', 'value' => 'Discover the convenience of shopping from any Pantaloons store of your choice with our new feature! Click now to explore.', 'group' => 'header', 'label' => 'Instore Tooltip Text', 'type' => 'text'],
            ['key' => 'just_in_promo_count', 'value' => '3359', 'group' => 'homepage', 'label' => 'Just In New Styles Count', 'type' => 'text'],
            ['key' => 'just_in_promo_text', 'value' => 'NEW STYLES JUST LANDED', 'group' => 'homepage', 'label' => 'Just In Lead Card Text', 'type' => 'text'],
            ['key' => 'support_phone', 'value' => '1800-103-7527', 'group' => 'footer', 'label' => 'Toll-Free Support Phone', 'type' => 'text'],
            ['key' => 'support_hours', 'value' => '10am to 10pm', 'group' => 'footer', 'label' => 'Support Timings', 'type' => 'text'],
            ['key' => 'support_email', 'value' => 'customercare@abfrl.adityabirla.com', 'group' => 'footer', 'label' => 'Support Email', 'type' => 'text'],
            ['key' => 'greencard_image', 'value' => 'https://imagescdn.pantaloons.com/img/app/brands/pantaloons/greencard/greencard.png?q=75&auto=format&width=283&height=158', 'group' => 'greencard', 'label' => 'Greencard Artwork URL', 'type' => 'image'],
            ['key' => 'giftcard_image', 'value' => 'https://imagescdn.pantaloons.com/img/app/brands/pantaloons/giftcard-v3.png?q=75&auto=format&width=348&height=226', 'group' => 'greencard', 'label' => 'Gift Card Artwork URL', 'type' => 'image'],
            ['key' => 'instagram_handle', 'value' => '@PantaloonsFashion', 'group' => 'footer', 'label' => 'Instagram Handle', 'type' => 'text'],
            ['key' => 'copyright_text', 'value' => 'Copyright Aditya Birla Fashion & Retail Limited. All Rights Reserved.', 'group' => 'footer', 'label' => 'Copyright Footer Text', 'type' => 'text'],
            ['key' => 'seo_title', 'value' => 'Pantaloons Online Store – Spark Your Imagination', 'group' => 'seo', 'label' => 'SEO Block Heading', 'type' => 'text'],
            ['key' => 'seo_description', 'value' => 'Discover the latest in Women Westernwear, Ethnicwear, Men Casual & Formalwear, Kids Fashion, Beauty & Home Living at Pantaloons Online. Enjoy Free Shipping on orders above ₹1000, Easy 30-day Returns, Cash on Delivery, and exclusive Greencard loyalty rewards across 400+ stores in India.', 'group' => 'seo', 'label' => 'SEO Block Description', 'type' => 'textarea'],
        ];
        foreach ($settings as $set) {
            SiteSetting::query()->updateOrCreate(['key' => $set['key']], $set);
        }
        SiteSetting::ensureDefaults();
        SiteSetting::clearCache();
    }
}
