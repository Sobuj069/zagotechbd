<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('pages')) {
            Schema::create('pages', function (Blueprint $table): void {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->string('section', 30)->default('policies')->index();
                $table->longText('content')->nullable();
                $table->string('meta_title')->nullable();
                $table->text('meta_description')->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('show_in_footer')->default(true)->index();
                $table->boolean('is_active')->default(true)->index();
                $table->timestamps();
            });
        }

        $now = now();
        $defaults = [
            [
                'title' => 'About Us',
                'slug' => 'about-us',
                'section' => 'company',
                'sort_order' => 1,
                'meta_title' => 'About Zagotechbd — Trusted Computer & Tech Shop in Bangladesh',
                'meta_description' => 'Learn more about Zagotechbd, our mission, authentic product commitment, and nationwide delivery across Bangladesh.',
                'content' => '<h2>Welcome to Zagotechbd</h2><p><strong>Zagotechbd</strong> is a trusted destination for authentic laptops, desktop PCs, gaming components, monitors, printers, smartphones, and office accessories across Bangladesh.</p><h3>Why Shop With Us?</h3><ul><li><strong>100% Authentic Products</strong> sourced through authorized distributors with official brand warranties.</li><li><strong>Nationwide Delivery</strong> across all 64 districts with Cash on Delivery support.</li><li><strong>Expert Technical Support</strong> for custom PC builds, upgrades, and after-sales service.</li><li><strong>Transparent Pricing</strong> with exclusive online offers and regular discounts.</li></ul><p>Need help choosing the right product? Reach out to our hotline or WhatsApp support team anytime.</p>',
            ],
            [
                'title' => 'Warranty Policy',
                'slug' => 'warranty-policy',
                'section' => 'company',
                'sort_order' => 3,
                'meta_title' => 'Warranty Policy — Zagotechbd',
                'meta_description' => 'Official warranty coverage, claim process, and exclusions for products purchased from Zagotechbd.',
                'content' => '<h2>Official Warranty Policy</h2><p>Every eligible product purchased from Zagotechbd carries its respective official brand or importer warranty as mentioned on the product page and invoice.</p><h3>How to Claim Warranty</h3><ol><li>Keep your original <strong>Zagotechbd Invoice</strong> and product box/serial sticker safe.</li><li>Contact our support hotline or WhatsApp with your <strong>Order ID</strong> and a short description of the issue.</li><li>Send or bring the item to our service point for inspection and authorized service center processing.</li></ol><h3>Not Covered Under Warranty</h3><ul><li>Physical damage, liquid spills, burnt components, or power surge damage.</li><li>Removed, tampered, or unreadable serial/warranty stickers.</li><li>Software, OS, virus, or driver configuration issues.</li><li>Unauthorized repair attempts by third parties.</li></ul>',
            ],
            [
                'title' => '0% EMI Deals',
                'slug' => 'emi-deals',
                'section' => 'company',
                'sort_order' => 5,
                'meta_title' => '0% EMI Deals — Zagotechbd',
                'meta_description' => 'Flexible monthly installment (EMI) options available on eligible tech products at Zagotechbd.',
                'content' => '<h2>0% EMI Facility</h2><p>Upgrade your laptop, monitor, desktop PC, or gadget easily with flexible monthly installment (EMI) plans on eligible orders.</p><h3>Key Highlights</h3><ul><li>Available on selected credit cards from leading Bangladeshi banks.</li><li>Tenure options: <strong>3, 6, 9, or 12 months</strong> depending on the bank.</li><li>Minimum purchase amount applies — contact support before ordering to confirm your card eligibility.</li></ul><p>Message us on WhatsApp with your product link and bank name to check current EMI availability.</p>',
            ],
            [
                'title' => 'Order Procedure',
                'slug' => 'order-procedure',
                'section' => 'policies',
                'sort_order' => 1,
                'meta_title' => 'How to Order — Order Procedure | Zagotechbd',
                'meta_description' => 'Step-by-step guide to placing an order, confirming delivery, and tracking your parcel at Zagotechbd.',
                'content' => '<h2>How to Place an Order</h2><ol><li><strong>Browse &amp; Choose:</strong> Explore categories or use the search bar to find your product.</li><li><strong>Add to Cart:</strong> Click <em>Add to Cart</em> or <em>Buy Now</em> on any product page.</li><li><strong>Checkout:</strong> Enter your full name, mobile number, delivery address, and district (email is optional).</li><li><strong>Choose Payment:</strong> Select Cash on Delivery, bKash, Nagad, or card payment.</li><li><strong>Confirmation:</strong> After confirming, you will receive your <strong>Order ID (NT-...)</strong> and printable invoice immediately.</li><li><strong>Live Tracking:</strong> Track your order status and courier updates anytime from our <em>Track Order</em> page.</li></ol>',
            ],
            [
                'title' => 'Return, Refund & Cancellation',
                'slug' => 'return-refund-policy',
                'section' => 'policies',
                'sort_order' => 3,
                'meta_title' => 'Return, Refund & Cancellation Policy — Zagotechbd',
                'meta_description' => 'Understand Zagotechbd return window, replacement criteria, refund timelines, and order cancellation terms.',
                'content' => '<h2>Return, Refund &amp; Cancellation Policy</h2><h3>Inspect Upon Delivery</h3><p>Please check the parcel seal, product model, and physical condition in front of the delivery agent before accepting the delivery.</p><h3>Eligible Return / Replacement Cases</h3><ul><li>Wrong product or wrong model delivered.</li><li>Damaged or dead-on-arrival (DOA) item reported within <strong>24–48 hours</strong> of delivery with unboxing proof.</li><li>Manufacturing defect verified by our technical team.</li></ul><h3>Order Cancellation</h3><p>Orders can be cancelled before courier dispatch by calling our hotline or sending your Order ID via WhatsApp.</p><h3>Refund Processing</h3><p>Approved refunds are processed within <strong>3–7 business days</strong> via bKash, Nagad, or bank transfer depending on the original payment method.</p>',
            ],
            [
                'title' => 'Payment Methods',
                'slug' => 'payment-methods',
                'section' => 'policies',
                'sort_order' => 4,
                'meta_title' => 'Payment Methods — Zagotechbd',
                'meta_description' => 'Accepted payment methods at Zagotechbd including Cash on Delivery, bKash, Nagad, Rocket, Upay, and cards.',
                'content' => '<h2>Accepted Payment Methods</h2><p>We offer secure and convenient payment options across Bangladesh:</p><ul><li><strong>Cash on Delivery (COD):</strong> Pay in cash when your parcel arrives at your doorstep (available in 64 districts).</li><li><strong>Mobile Banking:</strong> bKash, Nagad, Rocket, and Upay.</li><li><strong>Cards &amp; Bank Transfer:</strong> Visa, Mastercard, American Express, and Bangla QR.</li></ul><p><em>Note:</em> For high-value orders outside Dhaka, a small advance confirmation charge may apply to verify the shipment.</p>',
            ],
            [
                'title' => 'Terms & Conditions',
                'slug' => 'terms-and-conditions',
                'section' => 'policies',
                'sort_order' => 5,
                'meta_title' => 'Terms & Conditions — Zagotechbd',
                'meta_description' => 'Terms and conditions governing orders, pricing, warranties, and website use at Zagotechbd.',
                'content' => '<h2>Terms &amp; Conditions</h2><p>By accessing and ordering from Zagotechbd, you agree to the following terms:</p><ul><li><strong>Pricing &amp; Availability:</strong> Product prices and stock availability may change without prior notice due to market fluctuations.</li><li><strong>Order Verification:</strong> Zagotechbd reserves the right to verify orders by phone or cancel orders with incorrect pricing, unavailable stock, or suspected fraud.</li><li><strong>Product Images:</strong> Photos are for illustration purposes; actual packaging or minor cosmetic details may vary by batch.</li><li><strong>Delivery Timelines:</strong> Inside Dhaka typically takes 24–48 hours; outside Dhaka takes 2–5 business days via courier.</li></ul>',
            ],
            [
                'title' => 'Privacy Policy',
                'slug' => 'privacy-policy',
                'section' => 'policies',
                'sort_order' => 6,
                'meta_title' => 'Privacy Policy — Zagotechbd',
                'meta_description' => 'How Zagotechbd collects, uses, and protects customer personal information.',
                'content' => '<h2>Privacy Policy</h2><p>Your privacy matters to Zagotechbd. We only collect information necessary to process, deliver, and support your orders.</p><h3>Information We Collect</h3><ul><li>Name, mobile number, delivery address, district, and optional email address.</li><li>Order history, warranty records, and customer support messages.</li></ul><h3>How We Use Your Information</h3><ul><li>To process, confirm, dispatch, and deliver your orders via courier partners (Steadfast / Pathao).</li><li>To provide customer support, order tracking updates, and warranty service.</li><li>We <strong>never sell or rent</strong> your personal information to third parties.</li></ul><p>If you wish to update or delete your account information, contact our support email or WhatsApp anytime.</p>',
            ],
        ];

        foreach ($defaults as $page) {
            $exists = DB::table('pages')->where('slug', $page['slug'])->exists();
            if (! $exists) {
                DB::table('pages')->insert(array_merge($page, [
                    'show_in_footer' => true,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]));
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
