<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('orders') && Schema::hasColumn('orders', 'customer_email')) {
            Schema::table('orders', function (Blueprint $table): void {
                $table->string('customer_email')->nullable()->change();
            });
        }

        if (Schema::hasTable('branches') && Schema::hasColumn('branches', 'map_url')) {
            Schema::table('branches', function (Blueprint $table): void {
                $table->text('map_url')->nullable()->change();
            });
        }

        if (! Schema::hasTable('drivers')) {
            Schema::create('drivers', function (Blueprint $table): void {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->foreignId('brand_id')->nullable()->constrained('brands')->nullOnDelete();
                $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
                $table->string('model_number', 120)->nullable()->index();
                $table->string('version', 60)->nullable();
                $table->string('os_support', 180)->nullable();
                $table->string('file_path', 500)->nullable();
                $table->text('external_url')->nullable();
                $table->string('file_size', 60)->nullable();
                $table->text('description')->nullable();
                $table->unsignedInteger('download_count')->default(0);
                $table->boolean('is_active')->default(true)->index();
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};
