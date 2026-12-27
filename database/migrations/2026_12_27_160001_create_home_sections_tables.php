<?php

use App\Models\SiteSetting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('home_sections')) {
            Schema::create('home_sections', function (Blueprint $table): void {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->string('type')->default('manual');
                $table->string('category_slug')->nullable();
                $table->unsignedSmallInteger('limit')->default(6);
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('home_section_product')) {
            Schema::create('home_section_product', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('home_section_id')->constrained('home_sections')->cascadeOnDelete();
                $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
                $table->integer('sort_order')->default(0);
                $table->unique(['home_section_id', 'product_id']);
            });
        }

        if (Schema::hasTable('home_sections') && DB::table('home_sections')->count() === 0) {
            $seedRows = SiteSetting::homeSections();
            if ($seedRows === []) {
                $seedRows = [
                    ['title' => 'Best Selling', 'type' => 'best_selling', 'category_slug' => '', 'limit' => 6, 'is_active' => true],
                    ['title' => 'Discounted Deals', 'type' => 'discounted', 'category_slug' => '', 'limit' => 6, 'is_active' => true],
                    ['title' => 'Suggested Items', 'type' => 'featured', 'category_slug' => '', 'limit' => 6, 'is_active' => true],
                    ['title' => 'Customer Favorites', 'type' => 'top_rated', 'category_slug' => '', 'limit' => 6, 'is_active' => true],
                ];
            }

            $now = now();
            $usedSlugs = [];
            foreach (array_values($seedRows) as $index => $row) {
                $title = trim((string) ($row['title'] ?? ''));
                if ($title === '') {
                    continue;
                }

                $baseSlug = Str::slug($title) ?: 'section-'.($index + 1);
                $slug = $baseSlug;
                $suffix = 2;
                while (in_array($slug, $usedSlugs, true)) {
                    $slug = $baseSlug.'-'.$suffix;
                    $suffix++;
                }
                $usedSlugs[] = $slug;

                DB::table('home_sections')->insert([
                    'title' => $title,
                    'slug' => $slug,
                    'type' => (string) ($row['type'] ?? 'featured'),
                    'category_slug' => ($row['category_slug'] ?? '') !== '' ? (string) $row['category_slug'] : null,
                    'limit' => max(2, min(24, (int) ($row['limit'] ?? 6))),
                    'sort_order' => $index,
                    'is_active' => in_array($row['is_active'] ?? true, [true, 1, '1', 'true'], true),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('home_section_product');
        Schema::dropIfExists('home_sections');
    }
};
