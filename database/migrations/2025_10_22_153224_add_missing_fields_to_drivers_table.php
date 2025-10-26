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
            // Add missing fields if they don't exist
            if (!Schema::hasColumn('drivers', 'photo')) {
                $table->string('photo')->nullable()->after('bio');
            }
            if (!Schema::hasColumn('drivers', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('photo')->constrained('users')->onDelete('set null');
            }
            
            // Make address nullable
            $table->string('address')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('drivers', function (Blueprint $table) {
            $table->dropColumn(['photo', 'user_id']);
        });
    }
};
