<?php

namespace Tests\Feature;

use App\Filament\Resources\Branches\Pages\CreateBranch;
use App\Models\Branch;
use App\Models\Category;
use App\Models\Driver;
use App\Models\Order;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class BugfixAndDriversTest extends TestCase
{
    use RefreshDatabase;

    public function test_branch_create_and_delete_reflected_on_homepage_without_hardcoded_fallbacks(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        Livewire::actingAs($admin)
            ->test(CreateBranch::class)
            ->fillForm([
                'name' => 'Banani Showroom',
                'phone' => '01700112233',
                'address' => 'Road 11, Banani, Dhaka',
                'map_url' => 'https://maps.app.goo.gl/example123',
                'sort_order' => 1,
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $branch = Branch::query()->where('name', 'Banani Showroom')->firstOrFail();
        $this->get('/')->assertOk()->assertSee('Banani Showroom');

        $branch->delete();

        $this->get('/')
            ->assertOk()
            ->assertDontSee('Banani Showroom')
            ->assertDontSee('Multiplan Center, Dhaka');
    }

    public function test_order_checkout_works_without_email(): void
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'price' => 3500,
            'stock' => 10,
            'is_active' => true,
        ]);

        $this->post('/cart/add', ['product_id' => $product->id, 'quantity' => 1]);

        $this->post('/checkout', [
            'customer_name' => 'No Email Customer',
            'customer_email' => '',
            'customer_phone' => '01799887766',
            'shipping_address' => 'Mirpur 12, Dhaka',
            'city' => 'Dhaka',
            'payment_method' => 'cod',
        ])->assertRedirect();

        $order = Order::query()->where('customer_phone', '01799887766')->firstOrFail();
        $this->assertNull($order->customer_email);
    }

    public function test_whatsapp_chat_link_theme_color_logo_and_category_image_render_dynamically(): void
    {
        SiteSetting::setMany([
            'whatsapp' => '01812345678',
            'theme_primary_color' => '#1d4ed8',
            'site_logo' => 'images/brands/amd.svg',
        ]);

        $category = Category::factory()->create([
            'name' => 'Printers',
            'slug' => 'printers',
            'image' => 'images/products/nt-lap-01.jpg',
            'is_active' => true,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('https://wa.me/8801812345678', escape: false)
            ->assertSee('--color-brand: #1d4ed8', escape: false)
            ->assertSee('images/brands/amd.svg', escape: false)
            ->assertSee('images/products/nt-lap-01.jpg', escape: false);

        $this->assertNotNull($category->imageUrl());
    }

    public function test_printer_driver_page_lists_and_redirects_to_download(): void
    {
        $driver = Driver::query()->create([
            'title' => 'Xprinter XP-365B Thermal Driver',
            'model_number' => 'XP-365B',
            'os_support' => 'Windows 10/11',
            'version' => 'v8.2',
            'external_url' => 'https://example.com/drivers/xp365b.zip',
            'is_active' => true,
        ]);

        $this->get('/drivers')
            ->assertOk()
            ->assertSee('Xprinter XP-365B Thermal Driver')
            ->assertSee('XP-365B');

        $this->get(route('drivers.download', $driver))
            ->assertRedirect('https://example.com/drivers/xp365b.zip');

        $this->assertSame(1, $driver->fresh()->download_count);
    }
}
