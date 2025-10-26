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
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id')->nullable(); // Category relationship
            $table->string('brand'); // Toyota, Honda, etc
            $table->string('model'); // Camry, CR-V, etc
            $table->enum('type', ['sedan', 'suv', 'mpv', 'luxury']); // Car type
            $table->string('status')->default('Tersedia'); // Status mobil
            $table->decimal('rating', 2, 1)->default(5.0); // Rating 0.0 - 5.0
            $table->integer('seats'); // Number of seats
            $table->integer('price_per_hour'); // Price per hour in rupiah
            $table->string('slug')->unique(); // URL slug
            $table->string('image')->nullable(); // Car image path
            $table->text('description')->nullable(); // Car description
            $table->integer('year')->nullable(); // Manufacturing year
            $table->enum('fuel_type', ['petrol', 'diesel', 'hybrid', 'electric'])->default('petrol');
            $table->enum('transmission', ['manual', 'automatic', 'cvt'])->default('automatic');
            $table->json('features')->nullable(); // Additional features as JSON
            $table->boolean('is_available')->default(true); // Availability status
            $table->string('whatsapp_number')->nullable(); // WhatsApp number for booking
            $table->timestamps();
            $table->softDeletes(); // For soft deleting cars
            
            // Foreign key constraint
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
            
            // Indexes for better performance
            $table->index(['type', 'is_available']);
            $table->index(['brand', 'model']);
            $table->index('slug');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};