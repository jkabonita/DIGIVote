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
        Schema::table('student_numbers', function (Blueprint $table) {
            $table
                ->foreign('user_list_id')
                ->references('id')
                ->on('user_lists')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('student_numbers', function (Blueprint $table) {
            $table->dropForeign(['user_list_id']);
        });
    }
};
