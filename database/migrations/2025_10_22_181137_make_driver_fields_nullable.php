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
        Schema::table('drivers', function (Blueprint $table) {
            // Make license_number nullable
            $table->string('license_number')->nullable()->change();
            
            // Make license_expiry nullable
            $table->date('license_expiry')->nullable()->change();
            
            // Make status nullable and set default
            $table->string('status')->nullable()->default('available')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('drivers', function (Blueprint $table) {
            // Revert license_number to not nullable
            $table->string('license_number')->nullable(false)->change();
            
            // Revert license_expiry to not nullable
            $table->date('license_expiry')->nullable(false)->change();
            
            // Revert status to not nullable
            $table->string('status')->nullable(false)->change();
        });
    }
};
