<?php

namespace Tests\Feature;

use App\Enums\PaymentMethod;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TechShopTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays_categories_and_featured_products(): void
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
        $response->assertSee('New Tech');
        $response->assertSee('Laptops');
        $response->assertSee($product->name);
    }

    public function test_shop_page_filters_by_category_and_search(): void
    {
        $laptops = Category::factory()->create(['name' => 'Laptops', 'slug' => 'laptops']);
        $audio = Category::factory()->create(['name' => 'Audio', 'slug' => 'audio']);

        Product::factory()->create(['category_id' => $laptops->id, 'name' => 'ThinkPad X1 Carbon']);
        Product::factory()->create(['category_id' => $audio->id, 'name' => 'Sony WH-1000XM5']);

        $this->get(route('shop.index', ['category' => 'laptops']))
            ->assertOk()
            ->assertSee('ThinkPad X1 Carbon')
            ->assertDontSee('Sony WH-1000XM5');

        $this->get(route('shop.index', ['q' => 'Sony']))
            ->assertOk()
            ->assertSee('Sony WH-1000XM5')
            ->assertDontSee('ThinkPad X1 Carbon');
    }

    public function test_product_detail_page_displays_specs_and_warranty(): void
    {
        $product = Product::factory()->create([
            'name' => 'AMD Ryzen 7 9800X3D',
            'warranty' => '3 Years Official Warranty',
            'specs' => ['Socket' => 'AM5', 'Cores' => '8'],
        ]);

        $this->get(route('product.show', $product))
            ->assertOk()
            ->assertSee('AMD Ryzen 7 9800X3D')
            ->assertSee('3 Years Official Warranty')
            ->assertSee('AM5');
    }

    public function test_cart_and_checkout_create_order_and_decrement_stock(): void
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
    }

    public function test_filament_admin_access_is_restricted_to_admins(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');

        $customer = User::factory()->create(['is_admin' => false]);
        $this->actingAs($customer)->get('/admin')->assertForbidden();

        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get('/admin/products')->assertOk();
        $this->actingAs($admin)->get('/admin/categories')->assertOk();
        $this->actingAs($admin)->get('/admin/brands')->assertOk();
        $this->actingAs($admin)->get('/admin/orders')->assertOk();
    }
}
