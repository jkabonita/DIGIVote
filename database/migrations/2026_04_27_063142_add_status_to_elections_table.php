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
        Schema::table('elections', function (Blueprint $table) {
            $table->string('status', 20)->default('draft')->after('is_active');
            $table->timestamp('published_at')->nullable()->after('status');
            $table->timestamp('closed_at')->nullable()->after('published_at');
            $table->index(['status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('elections', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropColumn(['status', 'published_at', 'closed_at']);
        });
    }
};
