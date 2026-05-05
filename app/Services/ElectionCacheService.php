<?php

namespace App\Services;

use App\Models\Candidate;
use App\Models\Election;
use App\Models\Position;
use Illuminate\Support\Facades\Cache;

class ElectionCacheService
{
    /**
     * Cache duration in seconds (5 minutes for active elections)
     */
    private const CACHE_TTL = 300;

    /**
     * Get active elections with caching
     */
    public function getActiveElections()
    {
        return Cache::remember('elections:active', self::CACHE_TTL, function () {
            return Election::query()
                ->where(function ($q) {
                    $q->where('is_active', true)
                        ->orWhere('status', Election::STATUS_CLOSED);
                })
                ->orderByDesc('start_date')
                ->get();
        });
    }

    /**
     * Get election by ID with caching
     */
    public function getElection(int $electionId)
    {
        return Cache::remember("election:{$electionId}", self::CACHE_TTL, function () use ($electionId) {
            return Election::find($electionId);
        });
    }

    /**
     * Get positions for an election with caching
     */
    public function getPositions(int $electionId)
    {
        return Cache::remember("election:{$electionId}:positions", self::CACHE_TTL, function () use ($electionId) {
            return Position::query()
                ->where('election_id', $electionId)
                ->orderBy('id')
                ->get();
        });
    }

    /**
     * Get candidates for positions with caching
     */
    public function getCandidatesForPositions(array $positionIds)
    {
        $cacheKey = 'candidates:positions:' . md5(implode(',', $positionIds));
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($positionIds) {
            return Candidate::query()
                ->with(['partyList', 'college'])
                ->whereIn('position_id', $positionIds)
                ->get()
                ->groupBy('position_id');
        });
    }

    /**
     * Clear all election-related caches
     * SAFE: No longer uses Cache::flush() to avoid clearing unrelated caches
     */
    public function clearElectionCache(int $electionId)
    {
        try {
            Cache::forget('elections:active');
            Cache::forget("election:{$electionId}");
            Cache::forget("election:{$electionId}:positions");
            Cache::forget("election:{$electionId}:results:data");
            
            // Clear voting-specific caches
            Cache::forget("voting:positions:{$electionId}:college:all");
            
            // Clear candidate caches for this election's positions
            $positionIds = \App\Models\Position::where('election_id', $electionId)->pluck('id');
            foreach ($positionIds as $posId) {
                $cacheKey = 'candidates:positions:' . md5((string)$posId);
                Cache::forget($cacheKey);
            }
            
            // If using Redis, clear user vote caches with pattern matching
            if (config('cache.default') === 'redis') {
                try {
                    $redis = Cache::getStore()->connection();
                    $pattern = "*:voted_elections";
                    $keys = $redis->keys($pattern);
                    foreach ($keys as $key) {
                        // Remove prefix if exists
                        $cleanKey = str_replace(config('cache.prefix') . ':', '', $key);
                        Cache::forget($cleanKey);
                    }
                } catch (\Exception $e) {
                    \Log::warning('Failed to clear Redis pattern keys', ['error' => $e->getMessage()]);
                }
            }
            
            // REMOVED: Cache::flush() - too aggressive, clears ALL caches including sessions
        } catch (\Exception $e) {
            \Log::error('Failed to clear election cache', [
                'election_id' => $electionId,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Clear all election-related caches (not ALL application caches)
     * SAFE: Only clears election-specific cache keys
     */
    public function clearAllCaches()
    {
        try {
            // Clear main election caches
            Cache::forget('elections:active');
            
            // Clear all election-specific caches
            $elections = \App\Models\Election::pluck('id');
            foreach ($elections as $electionId) {
                $this->clearElectionCache($electionId);
            }
            
            \Log::info('Cleared all election caches', ['count' => $elections->count()]);
        } catch (\Exception $e) {
            \Log::error('Failed to clear all election caches', ['error' => $e->getMessage()]);
        }
    }
}
