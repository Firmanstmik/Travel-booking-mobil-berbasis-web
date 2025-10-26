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
        Schema::table('payments', function (Blueprint $table) {
            // Add new fields for travel booking payment system
            $table->decimal('amount', 10, 2)->after('booking_id');
            $table->enum('payment_method', ['bank', 'dana', 'ovo', 'gopay'])->after('amount');
            $table->string('payment_proof')->nullable()->after('payment_method');
            $table->enum('payment_status', ['pending', 'success', 'failed'])->default('pending')->change();
            
            // Add index for better performance
            $table->index(['payment_status']);
            $table->index(['payment_method']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['amount', 'payment_method', 'payment_proof']);
            $table->string('payment_status')->default('pending')->change();
            $table->dropIndex(['payment_status']);
            $table->dropIndex(['payment_method']);
        });
    }
};

