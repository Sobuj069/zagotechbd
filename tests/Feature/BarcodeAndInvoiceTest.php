<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Filament\Pages\BarcodeStudio;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\BarcodeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class BarcodeAndInvoiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_barcode_studio_saves_custom_word_style_design_and_applies_to_product_barcodes(): void
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Keychron K2 Mechanical Keyboard',
            'sku' => 'KEY-K2-PRO',
            'price' => 9500,
            'stock' => 10,
            'is_active' => true,
        ]);

        $admin = User::factory()->create(['is_admin' => true]);
        $customer = User::factory()->create(['is_admin' => false]);

        Livewire::actingAs($admin)
            ->test(BarcodeStudio::class)
            ->set('design.brand_text', 'ZAGOTECH OFFICIAL')
            ->set('design.barcode_prefix', 'ZGT')
            ->set('design.font_family', 'serif')
            ->set('design.width_mm', 60)
            ->set('design.height_mm', 40)
            ->set('design.bar_color', '#112233')
            ->set('design.bg_color', '#fffdf5')
            ->set('design.border_style', 'dashed')
            ->set('design.custom_note', '1 Year Warranty')
            ->call('saveDesign')
            ->assertNotified();

        $saved = BarcodeService::getDesignConfig();
        $this->assertSame('ZAGOTECH OFFICIAL', $saved['brand_text']);
        $this->assertSame('ZGT', $saved['barcode_prefix']);
        $this->assertSame('serif', $saved['font_family']);
        $this->assertSame('#112233', $saved['bar_color']);
        $this->assertStringStartsWith('ZGT', $product->fresh()->barcodeValue());

        $this->actingAs($customer)
            ->get(route('admin.products.barcodes', ['ids' => $product->id, 'copies' => 2]))
            ->assertForbidden();

        $response = $this->actingAs($admin)
            ->get(route('admin.products.barcodes', ['ids' => $product->id, 'copies' => 3]))
            ->assertOk()
            ->assertSee('ZAGOTECH OFFICIAL')
            ->assertSee('Keychron K2 Mechanical Keyboard')
            ->assertSee('1 Year Warranty')
            ->assertSee('#112233')
            ->assertSee('dashed');

        $this->assertSame(3, substr_count($response->getContent(), '<article class="sticker">'));
    }

    public function test_order_invoice_prints_in_both_a4_and_a5_and_blocks_non_admins(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $customer = User::factory()->create(['is_admin' => false]);

        $order = Order::query()->create([
            'customer_name' => 'Mahmudul Hasan',
            'customer_email' => 'mahmud@example.com',
            'customer_phone' => '01711002233',
            'shipping_address' => 'House 12, Road 5, Dhanmondi',
            'city' => 'Dhaka',
            'postal_code' => '1205',
            'payment_method' => PaymentMethod::Cod,
            'payment_status' => PaymentStatus::Unpaid,
            'status' => OrderStatus::Processing,
            'subtotal' => 12000,
            'shipping_cost' => 60,
            'discount' => 500,
            'coupon_code' => 'ZAGO500',
            'total' => 11560,
        ]);

        $order->items()->create([
            'product_name' => 'ASUS TUF Gaming Monitor',
            'product_sku' => 'NT-MON-01',
            'unit_price' => 12000,
            'quantity' => 1,
            'line_total' => 12000,
        ]);

        $this->actingAs($customer)
            ->get(route('admin.orders.invoices', ['ids' => $order->id, 'paper' => 'a4']))
            ->assertForbidden();

        $this->actingAs($admin)
            ->get(route('admin.orders.invoices', ['ids' => $order->id, 'paper' => 'a4']))
            ->assertOk()
            ->assertSee('paper-a4')
            ->assertSee('INVOICE')
            ->assertSee('Mahmudul Hasan')
            ->assertSee('ASUS TUF Gaming Monitor')
            ->assertSee('ZAGO500')
            ->assertSee('11,560')
            ->assertSee('<svg', escape: false);

        $this->actingAs($admin)
            ->get(route('admin.orders.invoices', ['ids' => $order->id, 'paper' => 'a5']))
            ->assertOk()
            ->assertSee('paper-a5')
            ->assertSee('A5 portrait');
    }
}
