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
            $table->foreignId('driver_id')->nullable()->after('car_id')->constrained('drivers')->onDelete('set null');
            $table->string('order_id')->nullable()->after('total_price');
            $table->string('snap_token')->nullable()->after('order_id');
            $table->string('payment_status')->default('unpaid')->after('snap_token');
            $table->timestamp('paid_at')->nullable()->after('payment_status');
            $table->string('payment_type')->nullable()->after('paid_at');
            $table->string('bank')->nullable()->after('payment_type');
            $table->string('va_number')->nullable()->after('bank');
            $table->json('payment_details')->nullable()->after('va_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeign(['driver_id']);
            $table->dropColumn(['driver_id', 'order_id', 'snap_token', 'payment_status', 'paid_at', 'payment_type', 'bank', 'va_number', 'payment_details']);
        });
    }
};
