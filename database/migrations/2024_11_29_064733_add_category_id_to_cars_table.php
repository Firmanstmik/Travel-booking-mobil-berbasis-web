<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        // Check if cars table exists and if category_id column doesn't exist
        if (Schema::hasTable('cars') && !Schema::hasColumn('cars', 'category_id')) {
            Schema::table('cars', function (Blueprint $table) {
                $table->unsignedBigInteger('category_id')->nullable()->after('id'); // Tambahkan kolom category_id
                $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade'); // Tambahkan relasi ke tabel categories
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cars', function (Blueprint $table) {
            //
        });
    }
};
