<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            if (! Schema::hasColumn('orders', 'courier_provider')) {
                $table->string('courier_provider', 30)->nullable()->index()->after('status');
            }
            if (! Schema::hasColumn('orders', 'courier_consignment_id')) {
                $table->string('courier_consignment_id', 100)->nullable()->index()->after('courier_provider');
            }
            if (! Schema::hasColumn('orders', 'courier_tracking_code')) {
                $table->string('courier_tracking_code', 100)->nullable()->index()->after('courier_consignment_id');
            }
            if (! Schema::hasColumn('orders', 'courier_status')) {
                $table->string('courier_status', 60)->nullable()->after('courier_tracking_code');
            }
            if (! Schema::hasColumn('orders', 'courier_sent_at')) {
                $table->timestamp('courier_sent_at')->nullable()->after('courier_status');
            }
            if (! Schema::hasColumn('orders', 'courier_response_json')) {
                $table->json('courier_response_json')->nullable()->after('courier_sent_at');
            }
        });

        Schema::table('analytics_sessions', function (Blueprint $table): void {
            if (! Schema::hasColumn('analytics_sessions', 'city')) {
                $table->string('city', 80)->nullable()->after('delivery_address');
            }
            if (! Schema::hasColumn('analytics_sessions', 'lead_status')) {
                $table->string('lead_status', 30)->default('new')->index()->after('last_order_number');
            }
            if (! Schema::hasColumn('analytics_sessions', 'lead_notes')) {
                $table->string('lead_notes', 500)->nullable()->after('lead_status');
            }
        });

        Schema::table('users', function (Blueprint $table): void {
            if (! Schema::hasColumn('users', 'address')) {
                $table->text('address')->nullable()->after('phone');
            }
            if (! Schema::hasColumn('users', 'city')) {
                $table->string('city', 80)->nullable()->after('address');
            }
            if (! Schema::hasColumn('users', 'postal_code')) {
                $table->string('postal_code', 20)->nullable()->after('city');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $columns = array_filter([
                'courier_provider',
                'courier_consignment_id',
                'courier_tracking_code',
                'courier_status',
                'courier_sent_at',
                'courier_response_json',
            ], fn (string $col): bool => Schema::hasColumn('orders', $col));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });

        Schema::table('analytics_sessions', function (Blueprint $table): void {
            $columns = array_filter([
                'city',
                'lead_status',
                'lead_notes',
            ], fn (string $col): bool => Schema::hasColumn('analytics_sessions', $col));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });

        Schema::table('users', function (Blueprint $table): void {
            $columns = array_filter([
                'address',
                'city',
                'postal_code',
            ], fn (string $col): bool => Schema::hasColumn('users', $col));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
