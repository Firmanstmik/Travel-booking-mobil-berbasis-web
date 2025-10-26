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
        Schema::create('tours', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->string('location');
            $table->string('category'); // 'nature', 'cultural', 'adventure', 'religious'
            $table->integer('duration_hours');
            $table->integer('max_participants');
            $table->decimal('price', 10, 2);
            $table->json('images')->nullable();
            $table->json('highlights')->nullable(); // ['Sunset View', 'Local Food', 'Historical Sites']
            $table->json('included')->nullable(); // ['Transport', 'Guide', 'Meals']
            $table->json('excluded')->nullable(); // ['Personal Expenses', 'Tips']
            $table->decimal('rating', 3, 2)->default(0);
            $table->integer('total_reviews')->default(0);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tours');
    }
};
