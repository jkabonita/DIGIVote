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
        Schema::create('voter_lists', function (Blueprint $table) {
            $table->id();
            $table->string('filename', 255);
            $table->binary('data');
            $table->timestamp('upload_date')->useCurrent();
            $table->foreignId('college_id')->constrained('colleges');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('voter_lists');
    }
};
