<?php

namespace Tests\Feature;

use App\Http\Controllers\CompareController;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontEnhancementsTest extends TestCase
{
    use RefreshDatabase;

    private function createProduct(array $overrides = []): Product
    {
        $category = $overrides['category'] ?? Category::first() ?? Category::create([
            'name' => 'Laptops',
            'slug' => 'laptops',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $brand = $overrides['brand'] ?? Brand::first() ?? Brand::create([
            'name' => 'Apple',
            'slug' => 'apple',
            'is_active' => true,
        ]);

        unset($overrides['category'], $overrides['brand']);

        static $counter = 0;
        $counter++;

        return Product::create(array_merge([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => "Test Product {$counter}",
            'slug' => "test-product-{$counter}",
            'sku' => "SKU-{$counter}",
            'price' => 50000,
            'compare_price' => null,
            'stock' => 10,
            'is_active' => true,
            'is_featured' => false,
            'specs' => ['RAM' => '16GB', 'Storage' => '512GB'],
            'colors' => [
                ['name' => 'Midnight', 'hex' => '#111827'],
                ['name' => 'Sky Blue', 'hex' => '#0E94C4'],
            ],
        ], $overrides));
    }

    public function test_compare_toggle_limits_to_four_and_renders_comparison_page(): void
    {
        $products = collect(range(1, 5))->map(fn (int $i) => $this->createProduct([
            'name' => "Compare Item {$i}",
            'slug' => "compare-item-{$i}",
            'sku' => "CMP-{$i}",
        ]));

        foreach ($products as $product) {
            $this->postJson(route('compare.toggle'), ['product_id' => $product->id])
                ->assertOk()
                ->assertJson(['added' => true]);
        }

        $ids = session(CompareController::SESSION_KEY);
        $this->assertCount(CompareController::MAX_ITEMS, $ids);
        $this->assertNotContains($products->first()->id, $ids);
        $this->assertContains($products->last()->id, $ids);

        // Verify order preserved (first item stays first, not sorted to 999)
        $response = $this->get(route('compare.index'))->assertOk();
        $response->assertSee('Compare Item 2');
        $response->assertSee('Compare Item 5');
        $response->assertSee('Midnight');
        $response->assertSee('#0E94C4');

        // Toggle off removes item
        $this->postJson(route('compare.toggle'), ['product_id' => $products->last()->id])
            ->assertOk()
            ->assertJson(['added' => false, 'count' => 3]);

        // Clear removes all
        $this->deleteJson(route('compare.clear'))
            ->assertOk()
            ->assertJson(['count' => 0]);
    }

    public function test_wishlist_toggle_and_favorites_page(): void
    {
        $product = $this->createProduct(['name' => 'Fav Gaming Mouse', 'slug' => 'fav-gaming-mouse']);

        $this->postJson(route('wishlist.toggle'), ['product_id' => $product->id])
            ->assertOk()
            ->assertJson(['added' => true, 'count' => 1]);

        $this->get(route('wishlist.index'))
            ->assertOk()
            ->assertSee('Fav Gaming Mouse');

        $this->postJson(route('wishlist.toggle'), ['product_id' => $product->id])
            ->assertOk()
            ->assertJson(['added' => false, 'count' => 0]);

        $this->get(route('wishlist.index'))
            ->assertOk()
            ->assertDontSee('Fav Gaming Mouse');
    }

    public function test_three_level_category_subcategory_brand_megamenu_renders(): void
    {
        $parent = Category::create([
            'name' => 'Computers',
            'slug' => 'computers',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $sub = Category::create([
            'parent_id' => $parent->id,
            'name' => 'Ultrabooks',
            'slug' => 'ultrabooks',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $brand = Brand::create([
            'name' => 'ASUS',
            'slug' => 'asus',
            'is_active' => true,
        ]);

        $this->createProduct([
            'category' => $sub,
            'brand' => $brand,
            'name' => 'Zenbook 14',
            'slug' => 'zenbook-14',
        ]);

        $response = $this->get(route('home'))->assertOk();
        $response->assertSee('Computers');
        $response->assertSee('Ultrabooks');
        $response->assertSee(route('shop.index', ['category' => 'ultrabooks', 'brand' => 'asus']));
    }

    public function test_dynamic_homepage_rows_and_best_selling_section(): void
    {
        $best = $this->createProduct(['name' => 'Top Seller SSD', 'slug' => 'top-seller-ssd']);
        $deal = $this->createProduct([
            'name' => 'Discounted Monitor',
            'slug' => 'discounted-monitor',
            'price' => 20000,
            'compare_price' => 28000,
        ]);

        $order = Order::create([
            'order_number' => 'NT-20261227-BS01',
            'customer_name' => 'Buyer One',
            'customer_phone' => '01711111111',
            'shipping_address' => 'Mirpur 10',
            'city' => 'Dhaka',
            'payment_method' => 'cod',
            'payment_status' => 'paid',
            'status' => 'delivered',
            'subtotal' => 150000,
            'shipping_cost' => 0,
            'total' => 150000,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $best->id,
            'product_name' => $best->name,
            'product_sku' => $best->sku,
            'unit_price' => 50000,
            'quantity' => 3,
            'line_total' => 150000,
        ]);

        SiteSetting::setMany([
            'home_sections' => json_encode([
                ['title' => 'Best Selling', 'type' => 'best_selling', 'limit' => 6, 'is_active' => true],
                ['title' => 'Flash Discounts', 'type' => 'discounted', 'limit' => 6, 'is_active' => true],
                ['title' => 'Hidden Row', 'type' => 'latest', 'limit' => 6, 'is_active' => false],
            ]),
        ]);

        $response = $this->get(route('home'))->assertOk();
        $response->assertSee('Best Selling');
        $response->assertSee('Top Seller SSD');
        $response->assertSee('Flash Discounts');
        $response->assertSee('Discounted Monitor');
        $response->assertDontSee('Hidden Row');
    }

    public function test_product_colors_and_cookie_banner_toggle(): void
    {
        $product = $this->createProduct([
            'name' => 'Color Mechanical Keyboard',
            'slug' => 'color-mechanical-keyboard',
            'colors' => [
                ['name' => 'Space Gray', 'hex' => '#374151'],
                ['name' => 'Ocean Cyan', 'hex' => '#0E94C4'],
            ],
        ]);

        SiteSetting::setMany(['show_cookie_banner' => '1']);

        $this->get(route('product.show', $product->slug))
            ->assertOk()
            ->assertSee('Available Colors')
            ->assertSee('Space Gray')
            ->assertSee('#0E94C4')
            ->assertSee('Accept All Cookies');

        SiteSetting::setMany(['show_cookie_banner' => '0']);

        $this->get(route('product.show', $product->slug))
            ->assertOk()
            ->assertDontSee('Accept All Cookies');
    }

    public function test_color_size_and_combination_images_render_on_product_page(): void
    {
        $product = $this->createProduct([
            'name' => 'Thermal Printer Pro',
            'slug' => 'thermal-printer-pro',
            'thumbnail' => 'images/products/default-printer.jpg',
            'colors' => [
                ['name' => 'Black', 'hex' => '#111827', 'image' => 'images/products/printer-black.jpg'],
                ['name' => 'White', 'hex' => '#f8fafc', 'image' => 'images/products/printer-white.jpg'],
            ],
            'sizes' => [
                ['name' => '58mm', 'image' => 'images/products/printer-58mm.jpg'],
                ['name' => '80mm', 'image' => 'images/products/printer-80mm.jpg'],
            ],
            'variants' => [
                ['color' => 'White', 'size' => '80mm', 'image' => 'images/products/printer-white-80mm.jpg'],
            ],
        ]);

        $gallery = $product->galleryUrls();
        $this->assertCount(6, $gallery);
        $this->assertContains(asset('images/products/printer-black.jpg'), $gallery);
        $this->assertContains(asset('images/products/printer-80mm.jpg'), $gallery);
        $this->assertContains(asset('images/products/printer-white-80mm.jpg'), $gallery);

        $response = $this->get(route('product.show', $product->slug))->assertOk();
        $response->assertSee('Available Colors');
        $response->assertSee('Available Sizes');
        $response->assertSee('58mm');
        $response->assertSee('80mm');
        $response->assertSee('printer-black.jpg', false);
        $response->assertSee('printer-white.jpg', false);
        $response->assertSee('printer-58mm.jpg', false);
        $response->assertSee('printer-80mm.jpg', false);
        $response->assertSee('printer-white-80mm.jpg', false);
        $response->assertSee('selectColor', false);
        $response->assertSee('selectSize', false);
    }
}
