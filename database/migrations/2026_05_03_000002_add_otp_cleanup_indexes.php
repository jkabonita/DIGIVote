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
        Schema::table('enrollment_otps', function (Blueprint $table) {
            // Optimize cleanup queries
            $table->index('created_at', 'enrollment_otps_created_at_idx');
            
            // Optimize expired OTP cleanup
            $table->index(['expires_at', 'verified_at'], 'enrollment_otps_expires_verified_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('enrollment_otps', function (Blueprint $table) {
            $table->dropIndex('enrollment_otps_created_at_idx');
            $table->dropIndex('enrollment_otps_expires_verified_idx');
        });
    }
};
