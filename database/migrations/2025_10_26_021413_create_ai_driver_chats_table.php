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
        Schema::create('ai_driver_chats', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('driver_id');
            $table->string('customer_phone', 20);
            $table->text('message')->nullable();
            $table->text('response')->nullable();
            $table->enum('type', ['incoming', 'outgoing', 'error'])->default('incoming');
            $table->json('metadata')->nullable(); // Store additional data like message_id, timestamp, etc.
            $table->timestamps();
            
            $table->foreign('driver_id')->references('id')->on('drivers')->onDelete('cascade');
            $table->index(['driver_id', 'created_at']);
            $table->index(['customer_phone', 'created_at']);
            $table->index('type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_driver_chats');
    }
};