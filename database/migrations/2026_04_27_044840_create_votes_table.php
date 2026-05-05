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
        Schema::create('votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('candidate_id')->nullable()->constrained('candidates')->nullOnDelete();
            $table->foreignId('election_id')->constrained('elections')->cascadeOnDelete();
            $table->foreignId('position_id')->constrained('positions')->cascadeOnDelete();
            $table->boolean('is_abstain')->default(false);
            $table->timestamp('timestamp')->useCurrent();
            $table->timestamps();
            
            // Indexes for performance
            $table->index('user_id');
            $table->index('election_id');
            $table->index('position_id');
            $table->index(['user_id', 'election_id', 'position_id'], 'votes_user_election_position_idx');
            $table->index(['election_id', 'position_id', 'candidate_id'], 'votes_election_position_candidate_idx');
            $table->index(['election_id', 'position_id', 'is_abstain'], 'votes_election_position_abstain_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('votes');
    }
};
