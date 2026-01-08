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
        Schema::table('reviews', function (Blueprint $table) {
            // Change status from tinyint(1) to varchar(20) untuk support 'pending', 'approved', 'rejected'
            $table->string('status', 20)->default('pending')->change();
        });
        
        // Update existing data: convert 1/0 to 'approved'/'pending'
        DB::statement("UPDATE reviews SET status = CASE WHEN status = '1' THEN 'approved' WHEN status = '0' THEN 'pending' ELSE 'pending' END");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            // Rollback to tinyint(1)
            $table->tinyInteger('status')->default(1)->change();
        });
    }
};
