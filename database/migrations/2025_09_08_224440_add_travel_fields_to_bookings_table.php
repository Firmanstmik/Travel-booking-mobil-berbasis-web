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
        Schema::table('bookings', function (Blueprint $table) {
            // Add travel-specific fields
            $table->string('departure_city')->nullable()->after('destination_location');
            $table->string('destination_city')->nullable()->after('departure_city');
            $table->date('departure_date')->nullable()->after('destination_city');
            
            // Add index for better performance
            $table->index(['departure_city', 'destination_city']);
            $table->index(['departure_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['departure_city', 'destination_city', 'departure_date']);
            $table->dropIndex(['departure_city', 'destination_city']);
            $table->dropIndex(['departure_date']);
        });
    }
};

