<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('positions', function (Blueprint $table) {
            $table->foreignId('college_id')->nullable()->after('election_id')->constrained('colleges')->nullOnDelete();
            $table->index(['election_id', 'college_id']);
        });
    }

    public function down(): void
    {
        Schema::table('positions', function (Blueprint $table) {
            $table->dropIndex(['election_id', 'college_id']);
            $table->dropConstrainedForeignId('college_id');
        });
    }
};

