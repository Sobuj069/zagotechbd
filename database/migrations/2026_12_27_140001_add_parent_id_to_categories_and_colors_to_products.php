<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('categories') && ! Schema::hasColumn('categories', 'parent_id')) {
            Schema::table('categories', function (Blueprint $table): void {
                $table->foreignId('parent_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('categories')
                    ->nullOnDelete();
            });
        }

        if (Schema::hasTable('products') && ! Schema::hasColumn('products', 'colors')) {
            Schema::table('products', function (Blueprint $table): void {
                $table->json('colors')->nullable()->after('specs');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('products') && Schema::hasColumn('products', 'colors')) {
            Schema::table('products', function (Blueprint $table): void {
                $table->dropColumn('colors');
            });
        }

        if (Schema::hasTable('categories') && Schema::hasColumn('categories', 'parent_id')) {
            Schema::table('categories', function (Blueprint $table): void {
                $table->dropConstrainedForeignId('parent_id');
            });
        }
    }
};
