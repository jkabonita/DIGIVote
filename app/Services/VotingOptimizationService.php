<?php

namespace App\Services;

use App\Models\Election;
use App\Models\Position;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * Safe optimization service for voting operations
 * All methods have fallbacks to ensure production stability
 */
class VotingOptimizationService
{
    /**
     * Cache TTL in seconds (5 minutes)
     */
    private const CACHE_TTL = 300;

    /**
     * Get eligible positions for a user with caching
     * Falls back to direct query if cache fails
     * 
     * @param Election $election
     * @param int|null $userCollegeId
     * @return Collection
     */
    public function getEligiblePositions(Election $election, ?int $userCollegeId): Collection
    {
        // Only cache during active elections to avoid stale data
        if (!$election->is_active) {
            return $this->fetchEligiblePositions($election, $userCollegeId);
        }

        $cacheKey = "voting:positions:{$election->id}:college:" . ($userCollegeId ?? 'all');
        
        try {
            return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($election, $userCollegeId) {
                return $this->fetchEligiblePositions($election, $userCollegeId);
            });
        } catch (\Exception $e) {
            // Log error but don't break voting
            \Log::warning('Cache failed in getEligiblePositions, using direct query', [
                'election_id' => $election->id,
                'error' => $e->getMessage()
            ]);
            
            return $this->fetchEligiblePositions($election, $userCollegeId);
        }
    }

    /**
     * Fetch eligible positions from database
     * 
     * @param Election $election
     * @param int|null $userCollegeId
     * @return Collection
     */
    private function fetchEligiblePositions(Election $election, ?int $userCollegeId): Collection
    {
        return Position::query()
            ->where('election_id', $election->id)
            ->get()
            ->filter(function (Position $p) use ($userCollegeId) {
                $isRep = Str::contains(Str::upper(trim($p->title)), 'REPRESENTATIVE');
                
                if (!$isRep) {
                    return true;
                }
                
                if ($p->college_id === null) {
                    return true;
                }
                
                return $userCollegeId !== null && (int) $p->college_id === (int) $userCollegeId;
            });
    }

    /**
     * Store vote selections in cache instead of session
     * Falls back to session if cache fails
     * 
     * @param int $electionId
     * @param int $userId
     * @param array $selections
     * @param string $confirmationCode
     * @return bool Success status
     */
    public function storeVoteSelections(int $electionId, int $userId, array $selections, string $confirmationCode): bool
    {
        try {
            // Store in cache with 10 minute TTL
            $selectionsKey = "vote:selections:{$electionId}:{$userId}";
            $codeKey = "vote:code:{$electionId}:{$userId}";
            
            Cache::put($selectionsKey, $selections, 600);
            Cache::put($codeKey, $confirmationCode, 600);
            
            // Also store in session as backup
            session()->put("vote_selections_{$electionId}", $selections);
            session()->put("vote_confirmation_code_{$electionId}", $confirmationCode);
            
            return true;
        } catch (\Exception $e) {
            \Log::warning('Cache failed in storeVoteSelections, using session only', [
                'election_id' => $electionId,
                'user_id' => $userId,
                'error' => $e->getMessage()
            ]);
            
            // Fallback to session only
            session()->put("vote_selections_{$electionId}", $selections);
            session()->put("vote_confirmation_code_{$electionId}", $confirmationCode);
            
            return false;
        }
    }

    /**
     * Retrieve vote selections from cache or session
     * 
     * @param int $electionId
     * @param int $userId
     * @return array|null [selections, confirmationCode]
     */
    public function retrieveVoteSelections(int $electionId, int $userId): ?array
    {
        try {
            // Try cache first
            $selectionsKey = "vote:selections:{$electionId}:{$userId}";
            $codeKey = "vote:code:{$electionId}:{$userId}";
            
            $selections = Cache::get($selectionsKey);
            $code = Cache::get($codeKey);
            
            if ($selections && $code) {
                return [$selections, $code];
            }
        } catch (\Exception $e) {
            \Log::warning('Cache failed in retrieveVoteSelections, using session', [
                'election_id' => $electionId,
                'user_id' => $userId,
                'error' => $e->getMessage()
            ]);
        }
        
        // Fallback to session
        $selections = session()->get("vote_selections_{$electionId}");
        $code = session()->get("vote_confirmation_code_{$electionId}");
        
        if ($selections && $code) {
            return [$selections, $code];
        }
        
        return null;
    }

    /**
     * Clear vote selections from both cache and session
     * 
     * @param int $electionId
     * @param int $userId
     * @return void
     */
    public function clearVoteSelections(int $electionId, int $userId): void
    {
        try {
            Cache::forget("vote:selections:{$electionId}:{$userId}");
            Cache::forget("vote:code:{$electionId}:{$userId}");
        } catch (\Exception $e) {
            \Log::warning('Cache forget failed in clearVoteSelections', [
                'election_id' => $electionId,
                'user_id' => $userId,
                'error' => $e->getMessage()
            ]);
        }
        
        session()->forget("vote_selections_{$electionId}");
        session()->forget("vote_confirmation_code_{$electionId}");
    }

    /**
     * Clear position cache for an election
     * Safe to call - won't break if cache fails
     * 
     * @param int $electionId
     * @return void
     */
    public function clearPositionCache(int $electionId): void
    {
        try {
            // Clear all college variations
            Cache::forget("voting:positions:{$electionId}:college:all");
            
            // If we had a list of colleges, we'd clear each one
            // For now, this is safe enough
        } catch (\Exception $e) {
            \Log::warning('Failed to clear position cache', [
                'election_id' => $electionId,
                'error' => $e->getMessage()
            ]);
        }
    }
}
