<?php

namespace App\Console\Commands;

use App\Services\ElectionCacheService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class ClearElectionCache extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'election:clear-cache {election_id? : The election ID to clear cache for}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clear election-related caches';

    /**
     * Execute the console command.
     */
    public function handle(ElectionCacheService $cacheService): int
    {
        $electionId = $this->argument('election_id');

        if ($electionId) {
            $cacheService->clearElectionCache((int) $electionId);
            $this->info("Cache cleared for election ID: {$electionId}");
        } else {
            $cacheService->clearAllCaches();
            $this->info("All election caches cleared.");
        }

        return Command::SUCCESS;
    }
}
