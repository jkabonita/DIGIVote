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
        Schema::table('votes', function (Blueprint $table) {
            // Was created as unique(user_id, election_id, position_id) but representative positions
            // need up to 2 selections. We'll enforce max=2 in application logic instead.
            // MySQL requires an index for FK columns; ensure single-column indexes exist before dropping the unique.
            $table->index('user_id');
            $table->index('election_id');
            $table->index('position_id');

            $table->dropUnique(['user_id', 'election_id', 'position_id']);
            $table->index(['user_id', 'election_id', 'position_id'], 'votes_user_election_position_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('votes', function (Blueprint $table) {
            $table->dropIndex('votes_user_election_position_idx');
            $table->unique(['user_id', 'election_id', 'position_id']);
        });
    }
};
