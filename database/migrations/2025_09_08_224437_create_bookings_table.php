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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            
            // Relasi dengan cars
            $table->foreignId('car_id')->constrained()->onDelete('cascade');
            
            // Data customer
            $table->string('customer_name');
            $table->string('customer_phone', 15);
            $table->string('customer_email')->nullable();
            
            // Lokasi
            $table->text('pickup_location');
            $table->text('destination_location');
            
            // Waktu booking
            $table->date('pickup_date');
            $table->time('pickup_time');
            $table->integer('duration_hours');
            
            // Catatan dan pembayaran
            $table->text('notes')->nullable();
            $table->enum('payment_method', ['cash', 'transfer', 'qris', 'ewallet'])->default('cash');
            
            // Harga
            $table->integer('total_price')->default(0);
            
            // Status booking
            $table->enum('status', ['pending', 'confirmed', 'in_progress', 'completed', 'cancelled'])->default('pending');
            
            // Timestamps
            $table->timestamps();
            
            // Index untuk query yang sering digunakan
            $table->index(['pickup_date', 'status']);
            $table->index(['customer_phone']);
            $table->index(['status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};