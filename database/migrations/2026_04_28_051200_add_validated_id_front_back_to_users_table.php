<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('validated_id_front_path', 255)->nullable()->after('validated_id_path');
            $table->string('validated_id_back_path', 255)->nullable()->after('validated_id_front_path');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['validated_id_front_path', 'validated_id_back_path']);
        });
    }
};

