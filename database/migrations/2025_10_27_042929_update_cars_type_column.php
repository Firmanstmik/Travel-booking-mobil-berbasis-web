<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('cars', function (Blueprint $table) {
            // Update kolom type dari enum atau varchar pendek ke varchar(20)
            $table->string('type', 20)->change();
        });
        
        // Update data lama ke format baru
        DB::statement("UPDATE cars SET type = 'van' WHERE type IN ('sedan', 'hatchback', 'pickup')");
        DB::statement("UPDATE cars SET type = LOWER(type)"); // Pastikan semua lowercase
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cars', function (Blueprint $table) {
            // Kembalikan ke varchar(10) jika rollback
            $table->string('type', 10)->change();
        });
    }
};
