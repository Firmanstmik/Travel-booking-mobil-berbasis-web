<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('cars', function (Blueprint $table) {
            // Add missing fields if they don't exist
            if (!Schema::hasColumn('cars', 'price_per_day')) {
                $table->decimal('price_per_day', 10, 2)->nullable()->after('price_per_hour');
            }
            if (!Schema::hasColumn('cars', 'price_per_week')) {
                $table->decimal('price_per_week', 10, 2)->nullable()->after('price_per_day');
            }
            if (!Schema::hasColumn('cars', 'price_per_month')) {
                $table->decimal('price_per_month', 10, 2)->nullable()->after('price_per_week');
            }
            if (!Schema::hasColumn('cars', 'total_units')) {
                $table->integer('total_units')->default(1)->after('price_per_month');
            }
            if (!Schema::hasColumn('cars', 'available_units')) {
                $table->integer('available_units')->default(1)->after('total_units');
            }
            if (!Schema::hasColumn('cars', 'used_units')) {
                $table->integer('used_units')->default(0)->after('available_units');
            }
            if (!Schema::hasColumn('cars', 'driver_id')) {
                $table->foreignId('driver_id')->nullable()->after('used_units')->constrained('drivers')->onDelete('set null');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cars', function (Blueprint $table) {
            $table->dropColumn([
                'price_per_day',
                'price_per_week',
                'price_per_month',
                'total_units',
                'available_units',
                'used_units',
                'driver_id'
            ]);
        });
    }
};
