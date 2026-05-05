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
        // Add composite index for result aggregation queries
        Schema::table('votes', function (Blueprint $table) {
            // This index optimizes the combined query in ResultController
            $table->index(['election_id', 'position_id', 'candidate_id'], 'votes_election_position_candidate_idx');
            
            // This index optimizes abstain counting
            $table->index(['election_id', 'position_id', 'is_abstain'], 'votes_election_position_abstain_idx');
        });

        // Add index for candidate lookups by position and college
        Schema::table('candidates', function (Blueprint $table) {
            $table->index(['position_id', 'college_id'], 'candidates_position_college_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('votes', function (Blueprint $table) {
            $table->dropIndex('votes_election_position_candidate_idx');
            $table->dropIndex('votes_election_position_abstain_idx');
        });

        Schema::table('candidates', function (Blueprint $table) {
            $table->dropIndex('candidates_position_college_idx');
        });
    }
};
