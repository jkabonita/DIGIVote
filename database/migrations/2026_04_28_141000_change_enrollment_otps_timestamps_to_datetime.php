<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('enrollment_otps')) {
            return;
        }

        // Use DATETIME to avoid MySQL TIMESTAMP timezone conversion issues.
        // This keeps expiry checks consistent with app timezone (Asia/Manila).
        DB::statement("ALTER TABLE `enrollment_otps` MODIFY `expires_at` DATETIME NOT NULL");
        DB::statement("ALTER TABLE `enrollment_otps` MODIFY `verified_at` DATETIME NULL");
    }

    public function down(): void
    {
        if (!Schema::hasTable('enrollment_otps')) {
            return;
        }

        DB::statement("ALTER TABLE `enrollment_otps` MODIFY `expires_at` TIMESTAMP NOT NULL");
        DB::statement("ALTER TABLE `enrollment_otps` MODIFY `verified_at` TIMESTAMP NULL");
    }
};

