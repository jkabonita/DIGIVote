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
        Schema::table('users', function (Blueprint $table) {
            // Add Google authentication columns
            $table->string('google_id')->nullable()->unique()->after('email');
            $table->string('avatar')->nullable()->after('validated_id_back_path');
            
            // Make password nullable for Google-only users
            $table->string('password')->nullable()->change();
            
            // Add index for performance
            $table->index('google_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Remove Google authentication columns
            $table->dropIndex(['google_id']);
            $table->dropColumn(['google_id', 'avatar']);
            
            // Make password required again
            $table->string('password')->nullable(false)->change();
        });
    }
};
