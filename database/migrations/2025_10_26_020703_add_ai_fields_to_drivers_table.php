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
            // AI Status fields
            $table->enum('ai_status', ['inactive', 'activating', 'active', 'deactivating', 'error'])->default('inactive')->after('status');
            $table->timestamp('ai_activated_at')->nullable()->after('ai_status');
            $table->timestamp('ai_deactivated_at')->nullable()->after('ai_activated_at');
            $table->timestamp('ai_last_activity')->nullable()->after('ai_deactivated_at');
            $table->text('ai_error_message')->nullable()->after('ai_last_activity');
            
            // AI Work Schedule (JSON)
            $table->json('ai_work_schedule')->nullable()->after('ai_error_message');
            
            // Phone number for WhatsApp (if not exists)
            if (!Schema::hasColumn('drivers', 'phone')) {
                $table->string('phone')->nullable()->after('email');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('drivers', function (Blueprint $table) {
            $table->dropColumn([
                'ai_status',
                'ai_activated_at',
                'ai_deactivated_at',
                'ai_last_activity',
                'ai_error_message',
                'ai_work_schedule'
            ]);
        });
    }
};