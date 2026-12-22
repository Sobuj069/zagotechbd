<?php

namespace Tests\Feature;

use App\Enums\PaymentMethod;
use App\Models\AnalyticsEvent;
use App\Models\AnalyticsSession;
use App\Models\BlockedCustomer;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\User;
use App\Services\BlocklistService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GrowthAndSeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_traffic_and_funnel_tracks_storefront_visit_and_product_view(): void
    {
        $product = Product::factory()->create(['is_active' => true, 'stock' => 10]);

        $this->withHeader('User-Agent', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/131.0')
            ->get(route('home'))
            ->assertOk();

        $this->withHeader('User-Agent', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/131.0')
            ->get(route('product.show', $product))
            ->assertOk();

        $this->assertGreaterThanOrEqual(1, AnalyticsSession::query()->count());
        $this->assertTrue(AnalyticsEvent::query()->where('event_type', 'product_view')->exists());

        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->get('/admin/traffic-analytics')->assertOk()->assertSee('Conversion Funnel');
    }

    public function test_product_review_submission_and_display_after_approval(): void
    {
        $product = Product::factory()->create(['is_active' => true]);

        $this->post(route('product.review', $product), [
            'reviewer_name' => 'Mahmudul Hasan',
            'reviewer_email' => 'mahmud@example.com',
            'rating' => 5,
            'title' => 'Awesome build quality',
            'comment' => 'Works super smoothly and arrived safely in Dhaka.',
        ])->assertRedirect();

        $review = ProductReview::query()->firstOrFail();
        $this->assertFalse($review->is_approved);

        $this->get(route('product.show', $product))
            ->assertOk()
            ->assertDontSee('Awesome build quality');

        $review->update(['is_approved' => true, 'approved_at' => now()]);

        $this->get(route('product.show', $product))
            ->assertOk()
            ->assertSee('Awesome build quality')
            ->assertSee('aggregateRating');

        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->get('/admin/product-reviews')->assertOk();
    }

    public function test_coupon_applies_discount_during_checkout_and_increments_usage(): void
    {
        $product = Product::factory()->create(['price' => 10000, 'stock' => 5, 'is_active' => true]);
        $coupon = Coupon::query()->create([
            'code' => 'TECH10',
            'type' => 'percent',
            'value' => 10,
            'min_order_amount' => 5000,
            'usage_limit' => 5,
            'is_active' => true,
        ]);

        $this->post(route('cart.add'), ['product_id' => $product->id, 'quantity' => 1]);
        $this->post(route('checkout.coupon.apply'), ['coupon_code' => 'tech10'])
            ->assertRedirect()
            ->assertSessionHas('checkout.coupon_code', 'TECH10');

        $this->post(route('checkout.store'), [
            'customer_name' => 'Ayesha Rahman',
            'customer_email' => 'ayesha@example.com',
            'customer_phone' => '01711009988',
            'shipping_address' => 'Banani Road 11',
            'city' => 'Dhaka',
            'payment_method' => PaymentMethod::Cod->value,
        ])->assertRedirect();

        $order = Order::query()->firstOrFail();
        $this->assertSame('TECH10', $order->coupon_code);
        $this->assertSame(1000.0, (float) $order->discount);
        $this->assertSame(9060.0, (float) $order->total);
        $this->assertSame(1, $coupon->fresh()->used_count);

        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->get('/admin/coupons')->assertOk();
    }

    public function test_blocklist_blocks_fake_orders_by_normalized_bd_phone(): void
    {
        app(BlocklistService::class)->block('phone', '+8801711223344', 'Prank COD return');

        $product = Product::factory()->create(['price' => 5000, 'stock' => 5, 'is_active' => true]);
        $this->post(route('cart.add'), ['product_id' => $product->id, 'quantity' => 1]);

        $this->post(route('checkout.store'), [
            'customer_name' => 'Fake Buyer',
            'customer_email' => 'fake@example.com',
            'customer_phone' => '01711-223344',
            'shipping_address' => 'Anywhere',
            'city' => 'Dhaka',
            'payment_method' => PaymentMethod::Cod->value,
        ])->assertRedirect()->assertSessionHas('error');

        $this->assertSame(0, Order::query()->count());
        $this->assertSame(1, BlockedCustomer::query()->firstOrFail()->hits_count);

        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->get('/admin/blocked-customers')->assertOk();
    }

    public function test_seo_sitemap_robots_and_manager_work(): void
    {
        $product = Product::factory()->create(['is_active' => true, 'meta_title' => 'Custom SEO Title BD']);

        $this->get(route('seo.sitemap'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee(route('product.show', $product), escape: false);

        $this->get(route('seo.robots'))
            ->assertOk()
            ->assertSee('Sitemap:');

        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->get('/admin/seo-manager')->assertOk()->assertSee('SEO Manager');
    }
}
