<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * These indexes are SAFE to add and will significantly improve voting performance:
     * - Faster "already voted" checks
     * - Faster audit log queries
     * - Better cache efficiency
     * 
     * NO BREAKING CHANGES - Only adds indexes
     */
    public function up(): void
    {
        // 1. Optimize "already voted" check (used in VotingController)
        // Current query: WHERE user_id = ? AND election_id = ?
        // This is more efficient than the 3-column index for this specific query
        if (!$this->indexExists('votes', 'votes_user_election_idx')) {
            Schema::table('votes', function (Blueprint $table) {
                $table->index(['user_id', 'election_id'], 'votes_user_election_idx');
            });
        }

        // 2. Optimize audit log queries by timestamp
        // Used for admin dashboard and compliance reporting
        if (!$this->indexExists('audit_logs', 'audit_logs_timestamp_idx')) {
            Schema::table('audit_logs', function (Blueprint $table) {
                $table->index('timestamp', 'audit_logs_timestamp_idx');
            });
        }

        // 3. Optimize audit log queries by election and timestamp
        // Used for election-specific audit reports
        if (!$this->indexExists('audit_logs', 'audit_logs_election_timestamp_idx')) {
            Schema::table('audit_logs', function (Blueprint $table) {
                $table->index(['election_id', 'timestamp'], 'audit_logs_election_timestamp_idx');
            });
        }

        // 4. Optimize user lookup by election (for voted elections cache)
        // Used in elections.index to show which elections user has voted in
        if (!$this->indexExists('votes', 'votes_election_user_idx')) {
            Schema::table('votes', function (Blueprint $table) {
                $table->index(['election_id', 'user_id'], 'votes_election_user_idx');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('votes', function (Blueprint $table) {
            $table->dropIndex('votes_user_election_idx');
            $table->dropIndex('votes_election_user_idx');
        });

        Schema::table('audit_logs', function (Blueprint $table) {
            $table->dropIndex('audit_logs_timestamp_idx');
            $table->dropIndex('audit_logs_election_timestamp_idx');
        });
    }

    /**
     * Check if an index exists on a table
     * 
     * @param string $table
     * @param string $indexName
     * @return bool
     */
    private function indexExists(string $table, string $indexName): bool
    {
        $indexes = DB::select("SHOW INDEX FROM {$table} WHERE Key_name = ?", [$indexName]);
        return !empty($indexes);
    }
};
