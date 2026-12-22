<?php

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Banner;
use App\Models\Branch;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::query()->firstOrCreate(
            ['email' => 'admin@newtech.test'],
            [
                'name' => 'New Tech Admin',
                'phone' => '01700000001',
                'password' => Hash::make('password'),
                'is_admin' => true,
                'email_verified_at' => now(),
            ],
        );

        $customer = User::query()->firstOrCreate(
            ['email' => 'customer@newtech.test'],
            [
                'name' => 'Rahim Ahmed',
                'phone' => '01711223344',
                'password' => Hash::make('password'),
                'is_admin' => false,
                'email_verified_at' => now(),
            ],
        );

        $categoriesData = [
            ['name' => 'Laptops', 'description' => 'Ultrabooks, gaming laptops, and creator workstations.', 'sort_order' => 1],
            ['name' => 'Smartphones', 'description' => 'Flagship 5G phones and everyday essentials.', 'sort_order' => 2],
            ['name' => 'Monitors', 'description' => 'High-refresh gaming displays and 4K color-accurate panels.', 'sort_order' => 3],
            ['name' => 'Audio', 'description' => 'Wireless headphones, earbuds, and studio speakers.', 'sort_order' => 4],
            ['name' => 'Peripherals', 'description' => 'Mechanical keyboards, precision mice, and desk gear.', 'sort_order' => 5],
            ['name' => 'Components', 'description' => 'CPUs, GPUs, SSDs, and custom PC build parts.', 'sort_order' => 6],
        ];

        $categories = [];
        foreach ($categoriesData as $item) {
            $slug = Str::slug($item['name']);
            $categories[$slug] = Category::query()->firstOrCreate(
                ['slug' => $slug],
                [...$item, 'slug' => $slug, 'is_active' => true],
            );
        }

        $brandsData = [
            ['name' => 'Apple', 'website' => 'https://www.apple.com'],
            ['name' => 'ASUS', 'website' => 'https://www.asus.com'],
            ['name' => 'Samsung', 'website' => 'https://www.samsung.com'],
            ['name' => 'Sony', 'website' => 'https://www.sony.com'],
            ['name' => 'Logitech', 'website' => 'https://www.logitech.com'],
            ['name' => 'AMD', 'website' => 'https://www.amd.com'],
        ];

        $brands = [];
        foreach ($brandsData as $item) {
            $slug = Str::slug($item['name']);
            $defaultLogo = "images/brands/{$slug}.svg";
            $brand = Brand::query()->firstOrCreate(
                ['slug' => $slug],
                [...$item, 'slug' => $slug, 'logo' => $defaultLogo, 'is_active' => true],
            );

            if (! $brand->logo && is_file(public_path($defaultLogo))) {
                $brand->update(['logo' => $defaultLogo]);
            }

            $brands[$slug] = $brand;
        }

        $productsData = [
            [
                'category' => 'laptops',
                'brand' => 'apple',
                'name' => 'MacBook Air 13" M4 (16GB / 512GB)',
                'sku' => 'NT-AP-MBA13M4',
                'short_description' => 'Thin, silent Apple Silicon laptop built for all-day coding and design.',
                'description' => 'Powered by the Apple M4 chip with a 10-core CPU and 10-core GPU, the MacBook Air 13-inch delivers effortless performance with up to 18 hours of battery life in a fanless aluminum unibody.',
                'specs' => [
                    'Processor' => 'Apple M4 (10-Core CPU)',
                    'Memory' => '16GB Unified RAM',
                    'Storage' => '512GB NVMe SSD',
                    'Display' => '13.6" Liquid Retina (2560x1664)',
                    'Battery' => 'Up to 18 Hours',
                    'Weight' => '1.24 kg',
                ],
                'price' => 149500,
                'compare_price' => 159000,
                'stock' => 12,
                'warranty' => '1 Year Apple Official Warranty',
                'is_featured' => true,
            ],
            [
                'category' => 'laptops',
                'brand' => 'asus',
                'name' => 'ASUS ROG Zephyrus G14 OLED',
                'sku' => 'NT-AS-ZG14OLED',
                'short_description' => 'Compact gaming powerhouse with Ryzen 9 and 120Hz OLED display.',
                'description' => 'Precision CNC aluminum chassis packed with AMD Ryzen 9 performance, GeForce RTX graphics, and a factory-calibrated 3K OLED display tailored for both competitive gaming and creative work.',
                'specs' => [
                    'Processor' => 'AMD Ryzen 9 8945HS',
                    'Graphics' => 'NVIDIA RTX 4070 8GB',
                    'Memory' => '32GB LPDDR5X',
                    'Storage' => '1TB PCIe 4.0 SSD',
                    'Display' => '14" 3K OLED 120Hz',
                ],
                'price' => 218000,
                'compare_price' => 235000,
                'stock' => 6,
                'warranty' => '2 Years Official Warranty',
                'is_featured' => true,
            ],
            [
                'category' => 'smartphones',
                'brand' => 'samsung',
                'name' => 'Samsung Galaxy S25 Ultra 5G (512GB)',
                'sku' => 'NT-SM-S25U512',
                'short_description' => 'Titanium flagship with S Pen, 200MP camera system, and Galaxy AI.',
                'description' => 'Designed with a durable titanium frame, flat Dynamic AMOLED 2X display, pro-grade quad telephoto cameras, and multi-day adaptive battery optimized for heavy workflows.',
                'specs' => [
                    'Display' => '6.9" QHD+ Dynamic AMOLED 2X 120Hz',
                    'Processor' => 'Snapdragon 8 Elite',
                    'RAM / Storage' => '12GB / 512GB',
                    'Main Camera' => '200MP Wide + 50MP Periscope',
                    'Battery' => '5000mAh, 45W Fast Charge',
                ],
                'price' => 142000,
                'compare_price' => 152000,
                'stock' => 18,
                'warranty' => '1 Year Official Warranty',
                'is_featured' => true,
            ],
            [
                'category' => 'smartphones',
                'brand' => 'apple',
                'name' => 'iPhone 16 Pro (256GB)',
                'sku' => 'NT-AP-IP16P256',
                'short_description' => 'Grade 5 titanium design with A18 Pro chip and Camera Control.',
                'description' => 'Capture 4K 120fps Dolby Vision video with the 48MP Fusion camera, edit on the go with A18 Pro efficiency, and enjoy super-thin borders around the 6.3-inch Super Retina XDR display.',
                'specs' => [
                    'Display' => '6.3" Super Retina XDR ProMotion',
                    'Chip' => 'Apple A18 Pro',
                    'Storage' => '256GB',
                    'Camera' => '48MP Fusion + 5x Telephoto',
                    'Connector' => 'USB-C (USB 3)',
                ],
                'price' => 148000,
                'compare_price' => null,
                'stock' => 14,
                'warranty' => '1 Year Official Warranty',
                'is_featured' => true,
            ],
            [
                'category' => 'monitors',
                'brand' => 'asus',
                'name' => 'ASUS ProArt Display PA279CRV 27" 4K',
                'sku' => 'NT-AS-PA279CRV',
                'short_description' => 'Calman Verified 4K HDR IPS monitor with 96W USB-C power delivery.',
                'description' => 'Built for photographers, video editors, and developers needing crisp text and accurate colors with 99% DCI-P3 coverage and single-cable USB-C docking.',
                'specs' => [
                    'Panel' => '27" IPS 4K UHD (3840x2160)',
                    'Color Gamut' => '99% DCI-P3 / 99% Adobe RGB',
                    'Refresh Rate' => '60Hz',
                    'Ports' => 'USB-C (96W PD), HDMI 2.0, DisplayPort',
                ],
                'price' => 58500,
                'compare_price' => 64000,
                'stock' => 9,
                'warranty' => '3 Years Warranty',
                'is_featured' => true,
            ],
            [
                'category' => 'monitors',
                'brand' => 'samsung',
                'name' => 'Samsung Odyssey G6 27" 240Hz QHD',
                'sku' => 'NT-SM-ODG627',
                'short_description' => '1ms curved gaming monitor with HDR600 and ultra-smooth 240Hz motion.',
                'description' => 'Experience tear-free esports gameplay with FreeSync Premium Pro, deep contrast, and ergonomic height/tilt adjustment for marathon sessions.',
                'specs' => [
                    'Panel' => '27" VA Curved QHD (2560x1440)',
                    'Refresh Rate' => '240Hz',
                    'Response Time' => '1ms (GtG)',
                    'Sync' => 'AMD FreeSync Premium Pro',
                ],
                'price' => 46500,
                'compare_price' => 51000,
                'stock' => 11,
                'warranty' => '3 Years Warranty',
                'is_featured' => false,
            ],
            [
                'category' => 'audio',
                'brand' => 'sony',
                'name' => 'Sony WH-1000XM5 Wireless Headphones',
                'sku' => 'NT-SN-XM5BLK',
                'short_description' => 'Industry-leading active noise cancellation with 30-hour battery life.',
                'description' => 'Dual processors and eight microphones silence city traffic and office chatter while delivering rich LDAC hi-res audio and crystal-clear multipoint calls.',
                'specs' => [
                    'Driver' => '30mm Precision Carbon Fiber',
                    'ANC' => 'Dual Processor Multi-Mic',
                    'Battery' => '30 Hours (ANC On)',
                    'Codec' => 'LDAC / AAC / SBC',
                ],
                'price' => 36500,
                'compare_price' => 41000,
                'stock' => 22,
                'warranty' => '1 Year Service Warranty',
                'is_featured' => true,
            ],
            [
                'category' => 'audio',
                'brand' => 'apple',
                'name' => 'AirPods Pro (2nd Gen, USB-C)',
                'sku' => 'NT-AP-APP2USBC',
                'short_description' => 'Adaptive Audio, personalized spatial sound, and MagSafe USB-C case.',
                'description' => 'Powered by the H2 chip for twice the noise cancellation, crisp transparency mode, dust/water resistance, and precision Find My speaker case.',
                'specs' => [
                    'Chip' => 'Apple H2',
                    'Charging' => 'USB-C / MagSafe / Qi',
                    'Battery' => 'Up to 30 Hours with Case',
                    'Resistance' => 'IP54 Dust & Water',
                ],
                'price' => 27900,
                'compare_price' => 30500,
                'stock' => 25,
                'warranty' => '1 Year Official Warranty',
                'is_featured' => false,
            ],
            [
                'category' => 'peripherals',
                'brand' => 'logitech',
                'name' => 'Logitech MX Master 3S Wireless Mouse',
                'sku' => 'NT-LG-MXM3S',
                'short_description' => 'Quiet clicks, 8K DPI glass tracking, and electromagnetic MagSpeed wheel.',
                'description' => 'Ergonomically sculpted for productivity with multi-device Flow switching, USB-C quick charging, and customizable app-specific shortcuts.',
                'specs' => [
                    'Sensor' => '8000 DPI Darkfield',
                    'Connectivity' => 'Bluetooth + Logi Bolt USB',
                    'Battery' => 'Up to 70 Days',
                    'Buttons' => '7 Quiet-Click Buttons',
                ],
                'price' => 11800,
                'compare_price' => 13200,
                'stock' => 30,
                'warranty' => '1 Year Warranty',
                'is_featured' => true,
            ],
            [
                'category' => 'peripherals',
                'brand' => 'logitech',
                'name' => 'Logitech MX Mechanical Wireless Keyboard',
                'sku' => 'NT-LG-MXMECH',
                'short_description' => 'Low-profile tactile mechanical switches with smart backlighting.',
                'description' => 'Pair with up to three devices across Windows, macOS, and Linux. Features proximity-activated white LED backlighting and solid aluminum top plate.',
                'specs' => [
                    'Switches' => 'Low-Profile Tactile Quiet',
                    'Layout' => 'Full Size',
                    'Connectivity' => 'Bluetooth + Logi Bolt',
                    'Battery' => 'Up to 15 Days Backlit',
                ],
                'price' => 17900,
                'compare_price' => 19500,
                'stock' => 15,
                'warranty' => '1 Year Warranty',
                'is_featured' => false,
            ],
            [
                'category' => 'components',
                'brand' => 'amd',
                'name' => 'AMD Ryzen 7 9800X3D Processor',
                'sku' => 'NT-AMD-9800X3D',
                'short_description' => 'Next-gen 3D V-Cache AM5 desktop CPU engineered for peak frame rates.',
                'description' => 'Built on Zen 5 architecture with 104MB total cache, PCIe 5.0 support, and unlocked overclocking headroom for enthusiasts and streamers.',
                'specs' => [
                    'Cores / Threads' => '8 Cores / 16 Threads',
                    'Socket' => 'AM5',
                    'Boost Clock' => 'Up to 5.2 GHz',
                    'Total Cache' => '104MB',
                    'TDP' => '120W',
                ],
                'price' => 56500,
                'compare_price' => 61000,
                'stock' => 10,
                'warranty' => '3 Years Warranty',
                'is_featured' => true,
            ],
            [
                'category' => 'components',
                'brand' => 'samsung',
                'name' => 'Samsung 990 PRO 2TB PCIe 4.0 NVMe SSD',
                'sku' => 'NT-SM-990P2T',
                'short_description' => 'Flagship NVMe drive reaching up to 7450 MB/s sequential reads.',
                'description' => 'Blazing-fast storage for heavy game libraries, 4K editing timelines, and Docker workloads with intelligent thermal control and Magician software.',
                'specs' => [
                    'Capacity' => '2TB M.2 2280',
                    'Interface' => 'PCIe Gen 4.0 x4 NVMe 2.0',
                    'Seq. Read' => 'Up to 7,450 MB/s',
                    'Seq. Write' => 'Up to 6,900 MB/s',
                ],
                'price' => 23500,
                'compare_price' => 26000,
                'stock' => 24,
                'warranty' => '5 Years Warranty',
                'is_featured' => false,
            ],
        ];

        $products = [];
        foreach ($productsData as $item) {
            $slug = Str::slug($item['name']);
            $defaultThumbnail = 'images/products/'.strtolower($item['sku']).'.jpg';
            $product = Product::query()->firstOrCreate(
                ['sku' => $item['sku']],
                [
                    'category_id' => $categories[$item['category']]->id,
                    'brand_id' => $brands[$item['brand']]->id,
                    'name' => $item['name'],
                    'slug' => $slug,
                    'sku' => $item['sku'],
                    'short_description' => $item['short_description'],
                    'description' => $item['description'],
                    'specs' => $item['specs'],
                    'price' => $item['price'],
                    'compare_price' => $item['compare_price'],
                    'stock' => $item['stock'],
                    'thumbnail' => $defaultThumbnail,
                    'warranty' => $item['warranty'],
                    'is_featured' => $item['is_featured'],
                    'is_active' => true,
                ],
            );

            if (! $product->thumbnail && is_file(public_path($defaultThumbnail))) {
                $product->update(['thumbnail' => $defaultThumbnail]);
            }

            $products[$item['sku']] = $product;
        }

        if (Order::query()->count() === 0) {
            $orderOne = Order::query()->create([
                'user_id' => $customer->id,
                'customer_name' => $customer->name,
                'customer_email' => $customer->email,
                'customer_phone' => $customer->phone ?? '01711223344',
                'shipping_address' => 'House 14, Road 7, Banani',
                'city' => 'Dhaka',
                'postal_code' => '1213',
                'payment_method' => PaymentMethod::Bkash,
                'payment_status' => PaymentStatus::Paid,
                'status' => OrderStatus::Delivered,
                'subtotal' => 48300,
                'shipping_cost' => 60,
                'discount' => 0,
                'total' => 48360,
            ]);

            $xm5 = $products['NT-SN-XM5BLK'];
            $mouse = $products['NT-LG-MXM3S'];

            $orderOne->items()->createMany([
                [
                    'product_id' => $xm5->id,
                    'product_name' => $xm5->name,
                    'product_sku' => $xm5->sku,
                    'unit_price' => $xm5->price,
                    'quantity' => 1,
                    'line_total' => $xm5->price,
                ],
                [
                    'product_id' => $mouse->id,
                    'product_name' => $mouse->name,
                    'product_sku' => $mouse->sku,
                    'unit_price' => $mouse->price,
                    'quantity' => 1,
                    'line_total' => $mouse->price,
                ],
            ]);

            $orderTwo = Order::query()->create([
                'customer_name' => 'Tanvir Hasan',
                'customer_email' => 'tanvir@example.com',
                'customer_phone' => '01812345678',
                'shipping_address' => 'Flat 4B, Nasirabad Housing',
                'city' => 'Chattogram',
                'postal_code' => '4225',
                'payment_method' => PaymentMethod::Cod,
                'payment_status' => PaymentStatus::Unpaid,
                'status' => OrderStatus::Processing,
                'subtotal' => 56500,
                'shipping_cost' => 120,
                'discount' => 0,
                'total' => 56620,
            ]);

            $cpu = $products['NT-AMD-9800X3D'];
            $orderTwo->items()->create([
                'product_id' => $cpu->id,
                'product_name' => $cpu->name,
                'product_sku' => $cpu->sku,
                'unit_price' => $cpu->price,
                'quantity' => 1,
                'line_total' => $cpu->price,
            ]);

            $orderThree = Order::query()->create([
                'customer_name' => 'Nusrat Jahan',
                'customer_email' => 'nusrat@example.com',
                'customer_phone' => '01955667788',
                'shipping_address' => 'Mirpur DOHS, Avenue 3',
                'city' => 'Dhaka',
                'postal_code' => '1216',
                'payment_method' => PaymentMethod::Card,
                'payment_status' => PaymentStatus::Paid,
                'status' => OrderStatus::Pending,
                'subtotal' => 149500,
                'shipping_cost' => 0,
                'discount' => 0,
                'total' => 149500,
            ]);

            $mac = $products['NT-AP-MBA13M4'];
            $orderThree->items()->create([
                'product_id' => $mac->id,
                'product_name' => $mac->name,
                'product_sku' => $mac->sku,
                'unit_price' => $mac->price,
                'quantity' => 1,
                'line_total' => $mac->price,
            ]);
        }

        if (Banner::query()->count() === 0) {
            Banner::query()->insert([
                [
                    'placement' => 'hero_slider',
                    'badge' => 'Winter Tech Fest',
                    'badge_color' => 'green',
                    'title' => 'Up to 20% Off',
                    'cta_label' => 'Shop Now',
                    'cta_url' => '/shop',
                    'image' => 'images/banners/hero-gaming.jpg',
                    'sort_order' => 1,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'placement' => 'hero_slider',
                    'badge' => '12.12 Tech Sale',
                    'badge_color' => 'gold',
                    'title' => 'Free Dhaka Delivery',
                    'cta_label' => 'Shop Deals',
                    'cta_url' => '/shop?sort=featured',
                    'image' => 'images/banners/promo-sale.jpg',
                    'sort_order' => 2,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'placement' => 'hero_slider',
                    'badge' => 'Spotlight',
                    'badge_color' => 'green',
                    'title' => '4K & 240Hz Monitors',
                    'cta_label' => 'Explore',
                    'cta_url' => '/shop?category=monitors',
                    'image' => 'images/banners/promo-monitor.jpg',
                    'sort_order' => 3,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'placement' => 'promo_right',
                    'badge' => '12.12 Sale',
                    'badge_color' => 'gold',
                    'title' => 'Free Dhaka Delivery',
                    'cta_label' => 'Shop',
                    'cta_url' => '/shop?sort=featured',
                    'image' => 'images/banners/promo-sale.jpg',
                    'sort_order' => 1,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'placement' => 'promo_right',
                    'badge' => 'Spotlight',
                    'badge_color' => 'green',
                    'title' => '4K Gaming Monitors',
                    'cta_label' => 'View',
                    'cta_url' => '/shop?category=monitors',
                    'image' => 'images/banners/promo-monitor.jpg',
                    'sort_order' => 2,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        if (Branch::query()->count() === 0) {
            Branch::query()->insert([
                [
                    'name' => 'Multiplan Center, Dhaka',
                    'address' => 'Shop 412, Level 4, Elephant Road, Dhaka 1205',
                    'phone' => '09612-000811',
                    'map_url' => null,
                    'sort_order' => 1,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'name' => 'IDB Bhaban, Agargaon',
                    'address' => 'BCS Computer City, Shop 204, Agargaon, Dhaka',
                    'phone' => '09612-000812',
                    'map_url' => null,
                    'sort_order' => 2,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'name' => 'Uttara Sector 7',
                    'address' => 'House 18, Road 12, Sector 7, Uttara, Dhaka',
                    'phone' => '09612-000813',
                    'map_url' => null,
                    'sort_order' => 3,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'name' => 'Chattogram GEC Circle',
                    'address' => 'Yunusco City Centre, Level 3, GEC Circle, Chattogram',
                    'phone' => '09612-000814',
                    'map_url' => null,
                    'sort_order' => 4,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        foreach (SiteSetting::defaults() as $key => $value) {
            SiteSetting::query()->firstOrCreate(
                ['key' => $key],
                ['value' => (string) $value],
            );
        }

        Coupon::query()->firstOrCreate(
            ['code' => 'ZAGO500'],
            [
                'type' => 'fixed',
                'value' => 500,
                'min_order_amount' => 5000,
                'usage_limit' => 100,
                'is_active' => true,
            ],
        );

        if (ProductReview::query()->count() === 0 && isset($products['NT-AP-MBA13M4'])) {
            ProductReview::query()->create([
                'product_id' => $products['NT-AP-MBA13M4']->id,
                'reviewer_name' => 'Tanvir Ahmed',
                'reviewer_email' => 'tanvir@example.com',
                'rating' => 5,
                'title' => 'Blazing fast & silent!',
                'comment' => 'Original Apple warranty, fast Dhaka delivery, and unbeatable battery life for coding.',
                'is_approved' => true,
                'approved_at' => now(),
            ]);
        }

        SiteSetting::flushCache();
    }
}
