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
        Schema::create('ratings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('booking_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('driver_id')->nullable();
            $table->unsignedBigInteger('car_id')->nullable();
            $table->unsignedBigInteger('tour_id')->nullable();
            $table->integer('rating'); // 1-5 stars
            $table->text('feedback')->nullable();
            $table->json('rating_details')->nullable(); // {'service': 5, 'cleanliness': 4, 'punctuality': 5}
            $table->boolean('is_public')->default(true);
            $table->timestamps();
            
            $table->foreign('booking_id')->references('id')->on('bookings')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('driver_id')->references('id')->on('drivers')->onDelete('set null');
            $table->foreign('car_id')->references('id')->on('cars')->onDelete('set null');
            $table->foreign('tour_id')->references('id')->on('tours')->onDelete('set null');
            
            $table->unique(['booking_id', 'user_id']); // One rating per booking per user
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ratings');
    }
};
