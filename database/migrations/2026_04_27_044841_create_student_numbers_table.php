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
        Schema::create('student_numbers', function (Blueprint $table) {
            $table->id();
            $table->string('student_id', 20);
            // Added as FK in a later migration because `user_lists` is created after this file.
            $table->unsignedBigInteger('user_list_id');
            $table->timestamps();

            $table->index(['user_list_id', 'student_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_numbers');
    }
};
