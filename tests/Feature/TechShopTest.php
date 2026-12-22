<?php

namespace Tests\Feature;

use App\Enums\PaymentMethod;
use App\Filament\Widgets\OrdersByStatusChart;
use App\Filament\Widgets\RecentOrdersWidget;
use App\Filament\Widgets\RevenueTrendChart;
use App\Filament\Widgets\SalesByCategoryChart;
use App\Filament\Widgets\ShopStatsOverview;
use App\Models\Banner;
use App\Models\Branch;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class TechShopTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays_zagotechbd_categories_and_collections(): void
    {
        $category = Category::factory()->create(['name' => 'Laptops', 'slug' => 'laptops']);
        $brand = Brand::factory()->create(['name' => 'Apple', 'slug' => 'apple']);
        $product = Product::factory()->featured()->create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'MacBook Pro M4',
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('ZAGOTECHBD');
        $response->assertSee('System Builder');
        $response->assertSee('Laptops');
        $response->assertSee($product->name);
    }

    public function test_shop_page_filters_by_category_search_and_price_range(): void
    {
        $laptops = Category::factory()->create(['name' => 'Laptops', 'slug' => 'laptops']);
        $audio = Category::factory()->create(['name' => 'Audio', 'slug' => 'audio']);

        Product::factory()->create(['category_id' => $laptops->id, 'name' => 'ThinkPad X1 Carbon', 'price' => 185000]);
        Product::factory()->create(['category_id' => $audio->id, 'name' => 'Sony WH-1000XM5', 'price' => 36500]);

        $this->get(route('shop.index', ['category' => 'laptops']))
            ->assertOk()
            ->assertSee('ThinkPad X1 Carbon')
            ->assertDontSee('Sony WH-1000XM5');

        $this->get(route('shop.index', ['q' => 'Sony']))
            ->assertOk()
            ->assertSee('Sony WH-1000XM5')
            ->assertDontSee('ThinkPad X1 Carbon');

        $this->get(route('shop.index', ['min_price' => 100000, 'max_price' => 200000]))
            ->assertOk()
            ->assertSee('ThinkPad X1 Carbon')
            ->assertDontSee('Sony WH-1000XM5');
    }

    public function test_product_detail_page_displays_specs_emi_and_warranty(): void
    {
        $product = Product::factory()->create([
            'name' => 'AMD Ryzen 7 9800X3D',
            'price' => 56500,
            'warranty' => '3 Years Official Warranty',
            'specs' => ['Socket' => 'AM5', 'Cores' => '8'],
        ]);

        $this->get(route('product.show', $product))
            ->assertOk()
            ->assertSee('AMD Ryzen 7 9800X3D')
            ->assertSee('Special Cash Price')
            ->assertSee('3 Years Official Warranty')
            ->assertSee('AM5');
    }

    public function test_buy_now_adds_item_and_redirects_to_checkout(): void
    {
        $product = Product::factory()->create(['price' => 35000, 'stock' => 5]);

        $this->post(route('cart.add'), [
            'product_id' => $product->id,
            'quantity' => 1,
            'buy_now' => 1,
        ])->assertRedirect(route('checkout.index'));
    }

    public function test_cart_checkout_and_order_tracking_work_end_to_end(): void
    {
        $product = Product::factory()->create([
            'price' => 25000,
            'stock' => 5,
        ]);

        $this->post(route('cart.add'), [
            'product_id' => $product->id,
            'quantity' => 2,
        ])->assertRedirect();

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee($product->name);

        $response = $this->post(route('checkout.store'), [
            'customer_name' => 'Karim Uddin',
            'customer_email' => 'karim@example.com',
            'customer_phone' => '01711223344',
            'shipping_address' => 'Road 12, Dhanmondi',
            'city' => 'Dhaka',
            'postal_code' => '1209',
            'payment_method' => PaymentMethod::Bkash->value,
        ]);

        $order = Order::query()->firstOrFail();
        $response->assertRedirect(route('order.confirmation', $order));

        $this->assertSame(50000.0, (float) $order->subtotal);
        $this->assertSame(0.0, (float) $order->shipping_cost);
        $this->assertSame(50000.0, (float) $order->total);
        $this->assertCount(1, $order->items);
        $this->assertSame(3, $product->fresh()->stock);

        $this->get(route('order.confirmation', $order))
            ->assertOk()
            ->assertSee($order->order_number)
            ->assertSee('Karim Uddin');

        $this->get(route('order.track', ['order_number' => $order->order_number]))
            ->assertOk()
            ->assertSee($order->order_number)
            ->assertSee($product->name);
    }

    public function test_pc_builder_adds_selected_products_to_cart(): void
    {
        $cpu = Product::factory()->create(['name' => 'Ryzen 7 9800X3D', 'stock' => 4]);
        $ssd = Product::factory()->create(['name' => 'Samsung 990 PRO 2TB', 'stock' => 6]);

        $this->get(route('pc-builder.index'))
            ->assertOk()
            ->assertSee('System Builder');

        $this->post(route('pc-builder.add'), [
            'products' => [
                $cpu->category_id => $cpu->id,
                $ssd->category_id => $ssd->id,
            ],
        ])->assertRedirect(route('cart.index'));

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Ryzen 7 9800X3D')
            ->assertSee('Samsung 990 PRO 2TB');
    }

    public function test_cart_drawer_json_endpoints_add_update_and_remove_items(): void
    {
        $product = Product::factory()->create(['price' => 15000, 'stock' => 4]);

        $this->postJson(route('cart.add'), [
            'product_id' => $product->id,
            'quantity' => 1,
        ])
            ->assertOk()
            ->assertJsonPath('cart.count', 1)
            ->assertJsonPath('cart.subtotal', 15000);

        $this->patchJson(route('cart.update', $product), ['quantity' => 2])
            ->assertOk()
            ->assertJsonPath('cart.count', 2)
            ->assertJsonPath('cart.subtotal', 30000);

        $this->getJson(route('cart.summary'))
            ->assertOk()
            ->assertJsonPath('cart.count', 2);

        $this->deleteJson(route('cart.remove', $product))
            ->assertOk()
            ->assertJsonPath('cart.count', 0);
    }

    public function test_filament_admin_access_is_restricted_to_admins(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');

        $customer = User::factory()->create(['is_admin' => false]);
        $this->actingAs($customer)->get('/admin')->assertForbidden();

        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->get('/admin')->assertOk();

        Livewire::actingAs($admin)->test(ShopStatsOverview::class)->assertOk();
        Livewire::actingAs($admin)->test(RevenueTrendChart::class)->assertOk()->assertSee('Sales Revenue Trend');
        Livewire::actingAs($admin)->test(OrdersByStatusChart::class)->assertOk()->assertSee('Orders by Status');
        Livewire::actingAs($admin)->test(SalesByCategoryChart::class)->assertOk()->assertSee('Catalog');
        Livewire::actingAs($admin)->test(RecentOrdersWidget::class)->assertOk()->assertSee('Recent Orders');
        $this->actingAs($admin)->get('/admin/products')->assertOk();
        $this->actingAs($admin)->get('/admin/products/create')->assertOk();
        $this->actingAs($admin)->get('/admin/categories')->assertOk();
        $this->actingAs($admin)->get('/admin/brands')->assertOk();
        $this->actingAs($admin)->get('/admin/orders')->assertOk();
        $this->actingAs($admin)->get('/admin/banners')->assertOk();
        $this->actingAs($admin)->get('/admin/branches')->assertOk();
        $this->actingAs($admin)->get('/admin/site-settings')->assertOk();
    }

    public function test_dynamic_site_settings_banners_and_product_gallery_work(): void
    {
        SiteSetting::setMany([
            'hotline' => '01999-888777',
            'section_collections_title' => 'Hot Tech Drops',
            'show_showrooms' => false,
        ]);

        Banner::factory()->create([
            'placement' => 'hero_slider',
            'title' => 'Mega Eid Laptop Sale',
            'badge' => 'Limited',
            'is_active' => true,
        ]);

        Branch::factory()->create([
            'name' => 'Secret Hidden Branch',
            'is_active' => true,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('01999-888777')
            ->assertSee('Hot Tech Drops')
            ->assertSee('Mega Eid Laptop Sale')
            ->assertDontSee('Secret Hidden Branch');

        $product = Product::factory()->create([
            'thumbnail' => 'images/products/nt-ap-mba13m4.jpg',
            'gallery' => [
                'images/products/nt-as-zg14oled.jpg',
                'images/products/nt-ap-ip16p256.jpg',
            ],
        ]);

        $this->assertCount(3, $product->galleryUrls());
        $this->get(route('product.show', $product))
            ->assertOk()
            ->assertSee('images/products/nt-as-zg14oled.jpg')
            ->assertSee('images/products/nt-ap-ip16p256.jpg');
    }
}
