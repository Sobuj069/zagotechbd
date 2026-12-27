<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Filament\Pages\CourierSettings;
use App\Filament\Pages\TrafficAnalytics;
use App\Filament\Resources\Orders\Pages\ListOrders;
use App\Models\AnalyticsSession;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\CourierManager;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class CustomerCourierLeadTest extends TestCase
{
    use RefreshDatabase;

    public function test_abandoned_checkout_lead_is_captured_and_displayed_in_analytics(): void
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'RTX 5070 Graphics Card',
            'price' => 85000,
            'stock' => 5,
            'is_active' => true,
        ]);

        $this->withHeaders(['User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/130.0'])
            ->post('/cart/add', ['product_id' => $product->id, 'quantity' => 1]);

        $this->withHeaders(['User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/130.0'])
            ->get('/checkout')
            ->assertOk()
            ->assertSee('Have a Coupon Code?')
            ->assertSee('Confirm &amp; Place Order', escape: false);

        $this->withHeaders(['User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/130.0'])
            ->postJson('/checkout/lead', [
                'customer_name' => 'Rakib Ahmed',
                'customer_phone' => '01712345678',
                'customer_email' => 'rakib@example.com',
                'shipping_address' => 'Mirpur 10, Dhaka',
                'city' => 'Dhaka',
            ])
            ->assertOk()
            ->assertJson(['saved' => true]);

        $session = AnalyticsSession::query()->where('customer_phone', '01712345678')->first();
        $this->assertNotNull($session);
        $this->assertSame('Rakib Ahmed', $session->customer_name);
        $this->assertSame('Dhaka', $session->city);
        $this->assertSame(85000.0, (float) $session->cart_subtotal);

        $admin = User::factory()->create(['is_admin' => true]);
        Livewire::actingAs($admin)
            ->test(TrafficAnalytics::class)
            ->assertSee('Rakib Ahmed')
            ->assertSee('01712345678')
            ->assertSee('RTX 5070 Graphics Card')
            ->call('markLead', $session->id, 'contacted')
            ->assertSee('Contacted');

        $this->assertSame('contacted', $session->fresh()->lead_status);
    }

    public function test_customer_can_register_update_profile_and_view_orders_without_admin_access(): void
    {
        $this->post('/register', [
            'name' => 'Nusrat Jahan',
            'email' => 'nusrat@example.com',
            'phone' => '01811223344',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect(route('customer.account'));

        $customer = User::query()->where('email', 'nusrat@example.com')->firstOrFail();
        $this->assertFalse($customer->is_admin);

        Order::query()->create([
            'user_id' => $customer->id,
            'customer_name' => $customer->name,
            'customer_email' => $customer->email,
            'customer_phone' => $customer->phone,
            'shipping_address' => 'Banani, Dhaka',
            'city' => 'Dhaka',
            'payment_method' => PaymentMethod::Cod,
            'payment_status' => PaymentStatus::Unpaid,
            'status' => OrderStatus::Shipped,
            'courier_provider' => 'steadfast',
            'courier_consignment_id' => 'SF-998877',
            'courier_tracking_code' => 'TRK-556677',
            'subtotal' => 5000,
            'shipping_cost' => 60,
            'total' => 5060,
        ]);

        $this->actingAs($customer)
            ->get('/account')
            ->assertOk()
            ->assertSee('Hello, Nusrat Jahan')
            ->assertSee('SF-998877');

        $this->actingAs($customer)
            ->put('/account/profile', [
                'name' => 'Nusrat Jahan',
                'phone' => '01811223344',
                'city' => 'Chattogram',
                'address' => 'GEC Circle',
                'postal_code' => '4000',
            ])
            ->assertRedirect();

        $this->assertSame('Chattogram', $customer->fresh()->city);
        $this->actingAs($customer)->get('/admin')->assertForbidden();
    }

    public function test_steadfast_and_pathao_auto_enable_and_dispatch_orders(): void
    {
        Http::fake([
            'portal.packzy.com/api/v1/get_balance' => Http::response(['status' => 200, 'current_balance' => 1450.50]),
            'portal.packzy.com/api/v1/create_order' => Http::response([
                'status' => 200,
                'message' => 'Consignment has been created successfully.',
                'consignment' => [
                    'consignment_id' => 123456,
                    'tracking_code' => 'STF-ABC123',
                    'status' => 'in_review',
                ],
            ]),
            'portal.packzy.com/api/v1/status_by_cid/123456' => Http::response([
                'status' => 200,
                'delivery_status' => 'delivered',
            ]),
            'courier-api-sandbox.pathao.com/aladdin/api/v1/issue-token' => Http::response([
                'access_token' => 'fake-pathao-token',
                'expires_in' => 3600,
            ]),
            'courier-api-sandbox.pathao.com/aladdin/api/v1/stores' => Http::response([
                'data' => ['data' => [['store_id' => 77, 'store_name' => 'Zagotechbd Main']]],
            ]),
            'courier-api-sandbox.pathao.com/aladdin/api/v1/orders' => Http::response([
                'message' => 'Order Created Successfully',
                'data' => [
                    'consignment_id' => 'PTH-789012',
                    'order_status' => 'Pending',
                ],
            ]),
        ]);

        $admin = User::factory()->create(['is_admin' => true]);

        Livewire::actingAs($admin)
            ->test(CourierSettings::class)
            ->set('data.steadfast_api_key', 'sf-key-123')
            ->set('data.steadfast_secret_key', 'sf-secret-456')
            ->set('data.pathao_environment', 'sandbox')
            ->set('data.pathao_client_id', 'pt-id')
            ->set('data.pathao_client_secret', 'pt-secret')
            ->set('data.pathao_client_email', 'merchant@zagotechbd.com')
            ->set('data.pathao_client_password', 'secretpass')
            ->call('save');

        SiteSetting::flushCache();

        $manager = app(CourierManager::class);
        $this->assertSame(['steadfast' => 'Steadfast', 'pathao' => 'Pathao'], $manager->availableProviders());

        $order1 = Order::query()->create([
            'customer_name' => 'Kamrul Islam',
            'customer_email' => 'kamrul@example.com',
            'customer_phone' => '01911223344',
            'shipping_address' => 'Dhanmondi 27',
            'city' => 'Dhaka',
            'payment_method' => PaymentMethod::Cod,
            'payment_status' => PaymentStatus::Unpaid,
            'status' => OrderStatus::Pending,
            'subtotal' => 2500,
            'shipping_cost' => 60,
            'total' => 2560,
        ]);

        $resSf = $manager->send($order1, 'steadfast');
        $this->assertTrue($resSf['success']);
        $order1->refresh();
        $this->assertSame('steadfast', $order1->courier_provider);
        $this->assertSame('123456', $order1->courier_consignment_id);
        $this->assertSame('STF-ABC123', $order1->courier_tracking_code);
        $this->assertSame(OrderStatus::Shipped, $order1->status);

        // Customer can track by courier tracking code & refresh live status
        $this->get('/track-order?order_number=STF-ABC123&refresh=1')
            ->assertOk()
            ->assertSee($order1->order_number)
            ->assertSee('Steadfast Courier')
            ->assertSee('Delivered');

        $this->assertSame(OrderStatus::Delivered, $order1->fresh()->status);

        $order2 = Order::query()->create([
            'customer_name' => 'Farhana Yasmin',
            'customer_email' => 'farhana@example.com',
            'customer_phone' => '01611223344',
            'shipping_address' => 'Uttara Sector 7',
            'city' => 'Dhaka',
            'payment_method' => PaymentMethod::Cod,
            'payment_status' => PaymentStatus::Unpaid,
            'status' => OrderStatus::Processing,
            'subtotal' => 4200,
            'shipping_cost' => 60,
            'total' => 4260,
        ]);

        $resPt = $manager->send($order2, 'pathao');
        $this->assertTrue($resPt['success']);
        $this->assertSame('PTH-789012', $order2->fresh()->courier_consignment_id);
        $this->assertSame(OrderStatus::Shipped, $order2->fresh()->status);
    }

    public function test_bulk_courier_dispatch_and_label_printing_from_orders_list(): void
    {
        Http::fake([
            'portal.packzy.com/api/v1/create_order' => Http::response([
                'status' => 200,
                'message' => 'Consignment created.',
                'consignment' => [
                    'consignment_id' => 778899,
                    'tracking_code' => 'STF-BULK-1',
                    'status' => 'in_review',
                ],
            ]),
        ]);

        SiteSetting::setMany([
            'steadfast_enabled' => '1',
            'steadfast_api_key' => 'sf-key-bulk',
            'steadfast_secret_key' => 'sf-secret-bulk',
        ]);

        $admin = User::factory()->create(['is_admin' => true]);
        $customer = User::factory()->create(['is_admin' => false]);

        $orderA = Order::query()->create([
            'customer_name' => 'Tanvir Hossain',
            'customer_email' => 'tanvir@example.com',
            'customer_phone' => '01755667788',
            'shipping_address' => 'Uttara Sector 11',
            'city' => 'Dhaka',
            'payment_method' => PaymentMethod::Cod,
            'payment_status' => PaymentStatus::Unpaid,
            'status' => OrderStatus::Pending,
            'subtotal' => 3000,
            'shipping_cost' => 60,
            'total' => 3060,
        ]);

        $orderB = Order::query()->create([
            'customer_name' => 'Sadia Afrin',
            'customer_email' => 'sadia@example.com',
            'customer_phone' => '01855667788',
            'shipping_address' => 'Dhanmondi 8',
            'city' => 'Dhaka',
            'payment_method' => PaymentMethod::Cod,
            'payment_status' => PaymentStatus::Paid,
            'status' => OrderStatus::Processing,
            'subtotal' => 1500,
            'shipping_cost' => 60,
            'total' => 1560,
        ]);

        Livewire::actingAs($admin)
            ->test(ListOrders::class)
            ->callTableBulkAction('bulk_send_courier', [$orderA, $orderB], data: ['provider' => 'steadfast'])
            ->assertNotified();

        $this->assertSame('steadfast', $orderA->fresh()->courier_provider);
        $this->assertSame('778899', $orderA->fresh()->courier_consignment_id);

        // Label printing works for both thermal & A4 grids and blocks non-admins
        $this->actingAs($customer)
            ->get(route('admin.orders.labels', ['ids' => "{$orderA->id},{$orderB->id}"]))
            ->assertForbidden();

        $this->actingAs($admin)
            ->get(route('admin.orders.labels', ['ids' => "{$orderA->id},{$orderB->id}", 'layout' => 'thermal']))
            ->assertOk()
            ->assertSee('Tanvir Hossain')
            ->assertSee('Sadia Afrin')
            ->assertSee('STF-BULK-1')
            ->assertSee('PAID')
            ->assertSee('<svg', escape: false);

        $this->actingAs($admin)
            ->get(route('admin.orders.labels', ['ids' => $orderA->id, 'layout' => 'a4']))
            ->assertOk()
            ->assertSee('layout-a4');
    }

    public function test_order_confirmation_shows_thank_you_invoice_and_order_id_auto_syncs_courier_status(): void
    {
        Http::fake([
            'portal.packzy.com/api/v1/status_by_cid/991122' => Http::response([
                'status' => 200,
                'delivery_status' => 'in_transit',
            ]),
        ]);

        SiteSetting::setMany([
            'steadfast_enabled' => '1',
            'steadfast_api_key' => 'sf-track-key',
            'steadfast_secret_key' => 'sf-track-secret',
        ]);

        $order = Order::query()->create([
            'customer_name' => 'Arafat Rahman',
            'customer_email' => 'arafat@example.com',
            'customer_phone' => '01711220099',
            'shipping_address' => 'Road 9, Uttara',
            'city' => 'Dhaka',
            'postal_code' => '1230',
            'payment_method' => PaymentMethod::Cod,
            'payment_status' => PaymentStatus::Unpaid,
            'status' => OrderStatus::Shipped,
            'courier_provider' => 'steadfast',
            'courier_consignment_id' => '991122',
            'courier_tracking_code' => 'STF-LIVE-99',
            'courier_status' => 'in_review',
            'subtotal' => 5000,
            'shipping_cost' => 60,
            'discount' => 500,
            'coupon_code' => 'ZAGO500',
            'total' => 4560,
        ]);

        $order->items()->create([
            'product_name' => 'Logitech MX Master 3S',
            'product_sku' => 'LOG-MX3S',
            'unit_price' => 5000,
            'quantity' => 1,
            'line_total' => 5000,
        ]);

        $this->get(route('order.confirmation', $order))
            ->assertOk()
            ->assertSee('Thank You! Your Order is Confirmed')
            ->assertSee($order->order_number)
            ->assertSee('Arafat Rahman')
            ->assertSee('01711220099')
            ->assertSee('ZAGO500')
            ->assertSee('Print / Save Invoice PDF')
            ->assertSee('Track This Order');

        // Customer enters Order ID in lowercase with trailing dot — should still match & auto-sync!
        $this->get('/track-order?order_number='.urlencode(strtolower($order->order_number).'.'))
            ->assertOk()
            ->assertSee($order->order_number)
            ->assertSee('Steadfast Courier')
            ->assertSee('In Transit')
            ->assertSee('991122')
            ->assertSee('STF-LIVE-99');

        $this->assertSame('in_transit', $order->fresh()->courier_status);
    }
}
