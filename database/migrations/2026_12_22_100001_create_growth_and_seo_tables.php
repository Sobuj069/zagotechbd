<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('products', 'meta_title')) {
            Schema::table('products', function (Blueprint $table) {
                $table->string('meta_title')->nullable()->after('is_active');
                $table->text('meta_description')->nullable()->after('meta_title');
                $table->text('meta_keywords')->nullable()->after('meta_description');
                $table->string('focus_keyword')->nullable()->after('meta_keywords');
            });
        }

        if (! Schema::hasColumn('categories', 'meta_title')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->string('meta_title')->nullable()->after('sort_order');
                $table->text('meta_description')->nullable()->after('meta_title');
                $table->text('meta_keywords')->nullable()->after('meta_description');
            });
        }

        if (! Schema::hasTable('analytics_sessions')) {
            Schema::create('analytics_sessions', function (Blueprint $table) {
                $table->id();
                $table->string('session_id', 120)->unique();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('customer_name', 120)->nullable();
                $table->string('customer_phone', 30)->nullable()->index();
                $table->string('customer_email', 150)->nullable();
                $table->text('delivery_address')->nullable();
                $table->string('landing_path', 500)->nullable();
                $table->text('referrer_url')->nullable();
                $table->string('traffic_source', 60)->default('Direct')->index();
                $table->string('utm_source', 120)->nullable();
                $table->string('utm_medium', 120)->nullable();
                $table->string('utm_campaign', 120)->nullable();
                $table->string('device_type', 20)->default('desktop');
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->json('cart_items_json')->nullable();
                $table->decimal('cart_subtotal', 12, 2)->default(0);
                $table->string('highest_stage', 30)->default('visit')->index();
                $table->timestamp('reached_checkout_at')->nullable()->index();
                $table->timestamp('purchased_at')->nullable()->index();
                $table->string('last_order_number', 60)->nullable();
                $table->string('last_page_url', 500)->nullable();
                $table->timestamp('last_activity_at')->nullable()->index();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('analytics_events')) {
            Schema::create('analytics_events', function (Blueprint $table) {
                $table->id();
                $table->string('session_id', 120)->index();
                $table->string('event_type', 40)->index();
                $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
                $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
                $table->string('search_query', 255)->nullable()->index();
                $table->string('page_path', 500)->nullable();
                $table->string('traffic_source', 60)->nullable();
                $table->json('meta_json')->nullable();
                $table->timestamp('created_at')->useCurrent()->index();
            });
        }

        if (! Schema::hasTable('product_reviews')) {
            Schema::create('product_reviews', function (Blueprint $table) {
                $table->id();
                $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('reviewer_name', 120);
                $table->string('reviewer_email', 150);
                $table->unsignedTinyInteger('rating');
                $table->string('title', 160)->nullable();
                $table->text('comment');
                $table->boolean('is_approved')->default(false)->index();
                $table->timestamp('approved_at')->nullable();
                $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('coupons')) {
            Schema::create('coupons', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->string('type', 20)->default('fixed');
                $table->decimal('value', 12, 2)->default(0);
                $table->decimal('min_order_amount', 12, 2)->default(0);
                $table->decimal('max_discount', 12, 2)->nullable();
                $table->unsignedInteger('usage_limit')->nullable();
                $table->unsignedInteger('used_count')->default(0);
                $table->timestamp('starts_at')->nullable();
                $table->timestamp('expires_at')->nullable();
                $table->boolean('is_active')->default(true)->index();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('blocked_customers')) {
            Schema::create('blocked_customers', function (Blueprint $table) {
                $table->id();
                $table->string('type', 20)->index();
                $table->string('value', 64)->index();
                $table->string('reason', 255)->nullable();
                $table->foreignId('blocked_by')->nullable()->constrained('users')->nullOnDelete();
                $table->unsignedInteger('hits_count')->default(0);
                $table->timestamp('last_blocked_at')->nullable();
                $table->timestamps();

                $table->unique(['type', 'value']);
            });
        }

        Schema::table('orders', function (Blueprint $table) {
            if (! Schema::hasColumn('orders', 'coupon_code')) {
                $table->string('coupon_code', 50)->nullable()->after('discount');
            }
            if (! Schema::hasColumn('orders', 'customer_ip')) {
                $table->string('customer_ip', 45)->nullable()->after('customer_email');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'coupon_code')) {
                $table->dropColumn('coupon_code');
            }
            if (Schema::hasColumn('orders', 'customer_ip')) {
                $table->dropColumn('customer_ip');
            }
        });

        Schema::dropIfExists('blocked_customers');
        Schema::dropIfExists('coupons');
        Schema::dropIfExists('product_reviews');
        Schema::dropIfExists('analytics_events');
        Schema::dropIfExists('analytics_sessions');

        if (Schema::hasColumn('categories', 'meta_title')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->dropColumn(['meta_title', 'meta_description', 'meta_keywords']);
            });
        }

        if (Schema::hasColumn('products', 'meta_title')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn(['meta_title', 'meta_description', 'meta_keywords', 'focus_keyword']);
            });
        }
    }
};
