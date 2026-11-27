<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Election;
use App\Models\Position;
use App\Models\StudentListEntry;
use App\Models\UserList;
use App\Models\Vote;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ResultController extends Controller
{
    public function show(Election $election)
    {
        // Cache the data, not the view
        $cacheKey = "election:{$election->id}:results:data";
        $cacheTTL = $election->is_active ? 120 : 3600; // 2 min active, 1 hour closed

        $data = Cache::remember($cacheKey, $cacheTTL, function () use ($election) {
            return $this->calculateResultsData($election);
        });

        return view('results.show', $data);
    }

    private function calculateResultsData(Election $election)
    {
        $positions = Position::query()->where('election_id', $election->id)->orderBy('id')->get();
        
        // Use uploaded enrollment lists as the source of truth for eligible voters.
        $latestUserListIds = UserList::query()
            ->selectRaw('MAX(id) as id')
            ->groupBy('college_id')
            ->pluck('id')
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->values()
            ->all();

        $totalUploadedVoters = empty($latestUserListIds)
            ? 0
            : (int) StudentListEntry::query()
                ->whereIn('user_list_id', $latestUserListIds)
                ->distinct('email')
                ->count('email');

        $positionIds = $positions->pluck('id')->map(fn ($id) => (int) $id)->all();

        // Get total actual voters for this election (for percentage calculation)
        $totalActualVoters = (int) Vote::query()
            ->where('election_id', $election->id)
            ->distinct('user_id')
            ->count('user_id');

        // Get actual voters per college for this election (for representative percentage calculation)
        $votersPerCollege = DB::table('votes as v')
            ->join('users as u', 'v.user_id', '=', 'u.id')
            ->join('colleges as c', 'u.college_id', '=', 'c.id')
            ->where('v.election_id', $election->id)
            ->select('c.id as college_id', 'c.name as college_name', DB::raw('COUNT(DISTINCT v.user_id) as voter_count'))
            ->groupBy('c.id', 'c.name')
            ->get()
            ->keyBy('college_name');

        // Optimized: Load all candidates with relationships in single query
        $candidatesByPosition = Candidate::query()
            ->with(['partyList', 'college'])
            ->whereIn('position_id', $positionIds)
            ->orderBy('id')
            ->get()
            ->groupBy('position_id');

        // Optimized: Combined query for all vote statistics
        $voteStats = DB::table('votes')
            ->select([
                'position_id',
                'candidate_id',
                'is_abstain',
                DB::raw('COUNT(*) as vote_count'),
                DB::raw('COUNT(DISTINCT user_id) as unique_voters')
            ])
            ->where('election_id', $election->id)
            ->whereIn('position_id', $positionIds)
            ->groupBy('position_id', 'candidate_id', 'is_abstain')
            ->get();

        // NEW: Get college-wise breakdown for each candidate
        $collegeBreakdown = DB::table('votes as v')
            ->join('users as u', 'v.user_id', '=', 'u.id')
            ->join('colleges as c', 'u.college_id', '=', 'c.id')
            ->select([
                'v.candidate_id',
                'c.id as college_id',
                'c.name as college_name',
                DB::raw('COUNT(*) as votes_from_college')
            ])
            ->where('v.election_id', $election->id)
            ->whereIn('v.position_id', $positionIds)
            ->where('v.is_abstain', 0)
            ->whereNotNull('v.candidate_id')
            ->groupBy('v.candidate_id', 'c.id', 'c.name')
            ->get()
            ->groupBy('candidate_id');

        // Get total students per college for percentage calculation
        $collegeStudentCounts = DB::table('colleges as c')
            ->leftJoin('users as u', function($join) {
                $join->on('c.id', '=', 'u.college_id')
                     ->where('u.role', '=', 'voter');
            })
            ->select('c.id', 'c.name', DB::raw('COUNT(DISTINCT u.id) as total_students'))
            ->groupBy('c.id', 'c.name')
            ->get()
            ->keyBy('id');

        // Process vote statistics
        $voteCounts = collect();
        $abstainCounts = collect();

        foreach ($voteStats as $stat) {
            $posId = (int) $stat->position_id;
            
            if ($stat->is_abstain) {
                $abstainCounts[$posId] = ($abstainCounts[$posId] ?? 0) + (int) $stat->vote_count;
            } else {
                if (!$voteCounts->has($posId)) {
                    $voteCounts[$posId] = collect();
                }
                $voteCounts[$posId]->put((int) $stat->candidate_id, (object)[
                    'votes' => (int) $stat->vote_count
                ]);
            }
        }

        // Calculate unique voters per position (not summed from grouped stats)
        $votersPerPosition = Vote::query()
            ->select('position_id', DB::raw('COUNT(DISTINCT user_id) as voters'))
            ->where('election_id', $election->id)
            ->whereIn('position_id', $positionIds)
            ->groupBy('position_id')
            ->pluck('voters', 'position_id')
            ->map(fn ($v) => (int) $v);

        // Calculate total selections per position (using DISTINCT to match voters count)
        $selectionsPerPosition = Vote::query()
            ->select('position_id', DB::raw('COUNT(DISTINCT user_id) as selections'))
            ->where('election_id', $election->id)
            ->whereIn('position_id', $positionIds)
            ->groupBy('position_id')
            ->pluck('selections', 'position_id')
            ->map(fn ($v) => (int) $v);

        $results = [];
        foreach ($positions as $position) {
            $posId = (int) $position->id;
            $isRep = Str::contains(Str::upper(trim((string) $position->title)), 'REPRESENTATIVE');
            $candidates = $candidatesByPosition->get($posId, collect());
            $countsForPos = $voteCounts->get($posId, collect());

            // Get voters count for this position first
            $voters = (int) ($votersPerPosition->get($posId, 0));

            // Determine the denominator for percentage calculation
            // For college representatives, use the actual voters from that college
            // For executive positions (President to Public Relations Officer), use voters count for that position
            $percentageDenominator = $voters > 0 ? $voters : $totalActualVoters;
            $isCollegeSpecific = false;
            $collegeVoterCount = null;
            
            if ($isRep && $position->college_id) {
                $collegeName = $position->college?->name ?? '';
                $collegeVoterData = $votersPerCollege->get($collegeName);
                if ($collegeVoterData) {
                    $percentageDenominator = (int) $collegeVoterData->voter_count;
                    $collegeVoterCount = $percentageDenominator;
                    $isCollegeSpecific = true;
                }
            }

            $rows = [];
            foreach ($candidates as $candidate) {
                $votes = (int) optional($countsForPos->get((int) $candidate->id))->votes ?? 0;
                $denom = max(1, (int) $percentageDenominator);
                $percentage = $denom > 0 ? ($votes / $denom) * 100 : 0;
                
                // Get college breakdown for this candidate
                $candidateCollegeBreakdown = $collegeBreakdown->get((int) $candidate->id, collect());
                $collegeData = [];
                foreach ($candidateCollegeBreakdown as $cb) {
                    $collegeInfo = $collegeStudentCounts->get((int) $cb->college_id);
                    $collegeTotal = $collegeInfo ? (int) $collegeInfo->total_students : 1;
                    $collegeVotes = (int) $cb->votes_from_college;
                    $collegePercentage = $collegeTotal > 0 ? ($collegeVotes / $collegeTotal) * 100 : 0;
                    
                    $collegeData[] = [
                        'college_id' => (int) $cb->college_id,
                        'college_name' => $cb->college_name,
                        'votes' => $collegeVotes,
                        'percentage' => $collegePercentage,
                        'total_students' => $collegeTotal,
                    ];
                }
                
                // Sort by votes descending
                usort($collegeData, fn ($a, $b) => $b['votes'] <=> $a['votes']);
                
                $rows[] = [
                    'candidate' => $candidate,
                    'votes' => $votes,
                    'percentage' => $percentage,
                    'college_breakdown' => $collegeData,
                ];
            }

            $abstainVotes = (int) ($abstainCounts->get($posId, 0));
            if ($abstainVotes > 0) {
                $rows[] = [
                    'candidate' => null,
                    'votes' => $abstainVotes,
                    'percentage' => (max(1, (int) $percentageDenominator) > 0)
                        ? ($abstainVotes / max(1, (int) $percentageDenominator)) * 100
                        : 0,
                    'is_abstain' => true,
                    'college_breakdown' => [],
                ];
            }

            usort($rows, fn ($a, $b) => $b['votes'] <=> $a['votes']);

            $selections = (int) ($selectionsPerPosition->get($posId, 0));
            $turnoutPct = $percentageDenominator > 0 ? round(($voters / $percentageDenominator) * 100, 1) : 0.0;
            $avgSelections = $voters > 0 ? round($selections / $voters, 2) : 0.0;

            $results[] = [
                'position' => $position,
                'rows' => $rows,
                'stats' => [
                    'is_rep' => $isRep,
                    'is_college_specific' => $isCollegeSpecific,
                    'uploaded_voters' => $isCollegeSpecific ? $collegeVoterCount : $totalActualVoters,
                    'college_voter_count' => $collegeVoterCount,
                    'total_actual_voters' => $totalActualVoters,
                    'voters' => $voters,
                    'turnout_pct' => $turnoutPct,
                    'selections' => $selections,
                    'avg_selections_per_voter' => $avgSelections,
                    'abstains' => $abstainVotes,
                ],
            ];
        }

        return [
            'election' => $election,
            'results' => $results,
            'totalUploadedVoters' => $totalUploadedVoters,
            'totalActualVoters' => $totalActualVoters,
            'collegeStudentCounts' => $collegeStudentCounts,
            'votersPerCollege' => $votersPerCollege,
        ];
    }

    public function export(Election $election)
    {
        $positions = Position::query()->where('election_id', $election->id)->orderBy('id')->get();

        $latestUserListIds = UserList::query()
            ->selectRaw('MAX(id) as id')
            ->groupBy('college_id')
            ->pluck('id')
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->values()
            ->all();

        $totalUploadedVoters = empty($latestUserListIds)
            ? 0
            : (int) StudentListEntry::query()
                ->whereIn('user_list_id', $latestUserListIds)
                ->distinct('email')
                ->count('email');

        $positionIds = $positions->pluck('id')->map(fn ($id) => (int) $id)->all();

        $candidatesById = Candidate::query()
            ->with(['partyList', 'college', 'position'])
            ->whereIn('position_id', $positionIds)
            ->get()
            ->keyBy('id');

        $voteCounts = Vote::query()
            ->select('position_id', 'candidate_id', DB::raw('COUNT(*) as votes'))
            ->where('election_id', $election->id)
            ->whereIn('position_id', $positionIds)
            ->whereNotNull('candidate_id')
            ->groupBy('position_id', 'candidate_id')
            ->get()
            ->groupBy('position_id');

        $abstainCounts = Vote::query()
            ->select('position_id', DB::raw('COUNT(*) as abstains'))
            ->where('election_id', $election->id)
            ->whereIn('position_id', $positionIds)
            ->where('is_abstain', true)
            ->groupBy('position_id')
            ->pluck('abstains', 'position_id')
            ->map(fn ($v) => (int) $v);

        $votersPerPosition = Vote::query()
            ->select('position_id', DB::raw('COUNT(DISTINCT user_id) as voters'))
            ->where('election_id', $election->id)
            ->whereIn('position_id', $positionIds)
            ->groupBy('position_id')
            ->pluck('voters', 'position_id')
            ->map(fn ($v) => (int) $v);

        $selectionsPerPosition = Vote::query()
            ->select('position_id', DB::raw('COUNT(DISTINCT user_id) as selections'))
            ->where('election_id', $election->id)
            ->whereIn('position_id', $positionIds)
            ->groupBy('position_id')
            ->pluck('selections', 'position_id')
            ->map(fn ($v) => (int) $v);

        $filename = 'results-election-' . $election->id . '-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use (
            $positions,
            $voteCounts,
            $abstainCounts,
            $votersPerPosition,
            $selectionsPerPosition,
            $candidatesById,
            $totalUploadedVoters
        ) {
            $out = fopen('php://output', 'w');

            fputcsv($out, [
                'position_id',
                'position_title',
                'candidate_id',
                'candidate_name',
                'party',
                'college',
                'votes',
                'pct_of_uploaded_voters',
                'is_abstain',
                'distinct_voters_for_position',
                'turnout_pct_of_uploaded',
                'total_selections_for_position',
                'abstains_for_position',
            ]);

            foreach ($positions as $position) {
                $posId = (int) $position->id;
                $countsForPos = $voteCounts->get($posId, collect())->keyBy('candidate_id');
                $voters = (int) ($votersPerPosition->get($posId, 0));
                $selections = (int) ($selectionsPerPosition->get($posId, 0));
                $abstains = (int) ($abstainCounts->get($posId, 0));
                $turnoutPct = $totalUploadedVoters > 0 ? round(($voters / $totalUploadedVoters) * 100, 1) : 0.0;
                $denom = max(1, (int) $totalUploadedVoters);

                foreach ($countsForPos as $candidateId => $row) {
                    $cand = $candidatesById->get((int) $candidateId);
                    $votes = (int) ($row->votes ?? 0);
                    $pct = $denom > 0 ? round(($votes / $denom) * 100, 1) : 0.0;
                    fputcsv($out, [
                        $posId,
                        (string) $position->title,
                        (int) $candidateId,
                        $cand?->name ?? '',
                        $cand?->partyList?->name ?? '',
                        $cand?->college?->name ?? '',
                        $votes,
                        $pct,
                        0,
                        $voters,
                        $turnoutPct,
                        $selections,
                        $abstains,
                    ]);
                }

                if ($abstains > 0) {
                    $pct = $denom > 0 ? round(($abstains / $denom) * 100, 1) : 0.0;
                    fputcsv($out, [
                        $posId,
                        (string) $position->title,
                        '',
                        'ABSTAIN',
                        '',
                        '',
                        $abstains,
                        $pct,
                        1,
                        $voters,
                        $turnoutPct,
                        $selections,
                        $abstains,
                    ]);
                }
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportPdf(Election $election)
    {
        // Get custom total from query parameter if provided
        $customTotal = request()->query('custom_total');
        $anonymousMode = request()->query('anonymous', false);
        
        // Always calculate fresh data for PDF export to avoid cache mismatches
        $data = $this->calculateResultsData($election);
        
        // Get college turnout data (excluding Administration)
        $turnoutData = DB::table('colleges as c')
            ->leftJoin('users as u', function($join) {
                $join->on('c.id', '=', 'u.college_id')
                     ->where('u.role', '=', 'voter');
            })
            ->leftJoin('votes as v', function($join) use ($election) {
                $join->on('u.id', '=', 'v.user_id')
                     ->where('v.election_id', '=', $election->id);
            })
            ->select([
                'c.name as college_name',
                DB::raw('COUNT(DISTINCT v.user_id) as voted_students')
            ])
            ->where('c.name', '!=', 'Administration')
            ->groupBy('c.name')
            ->orderBy('c.name')
            ->get();
        
        $data['turnoutData'] = $turnoutData;
        $data['totalVoted'] = $turnoutData->sum('voted_students');
        $data['anonymousMode'] = $anonymousMode;
        
        // If anonymous mode, check which positions have multiple parties
        if ($anonymousMode) {
            foreach ($data['results'] as &$block) {
                $parties = collect($block['rows'])
                    ->filter(fn($row) => !empty($row['candidate']))
                    ->pluck('candidate.partyList.name')
                    ->filter()
                    ->unique();
                
                $block['has_multiple_parties'] = $parties->count() > 1;
            }
        }
        
        // If custom total is provided, recalculate percentages
        if ($customTotal && is_numeric($customTotal) && $customTotal > 0) {
            $customTotal = (int) $customTotal;
            $data['totalUploadedVoters'] = $customTotal;
            $data['customTotalUsed'] = true;
            
            // Recalculate percentages based on position type
            foreach ($data['results'] as &$block) {
                $st = &$block['stats'];
                $voters = (int) ($st['voters'] ?? 0);
                $isRep = !empty($st['is_rep']);
                $isCollegeSpecific = !empty($st['is_college_specific']);
                $collegeVoterCount = (int) ($st['college_voter_count'] ?? 0);
                
                // Determine the denominator for percentage calculation
                $denominator = $customTotal; // Default for representative positions
                if ($isCollegeSpecific) {
                    // College representatives use their college's voter count
                    $denominator = $collegeVoterCount;
                } elseif (!$isRep) {
                    // Executive positions use the voters count for that position
                    $denominator = $voters;
                }
                
                // Recalculate turnout percentage
                $st['turnout_pct'] = $customTotal > 0 ? round(($voters / $customTotal) * 100, 1) : 0.0;
                
                // Recalculate candidate percentages
                foreach ($block['rows'] as &$row) {
                    $votes = (int) ($row['votes'] ?? 0);
                    $row['percentage'] = $denominator > 0 ? ($votes / $denominator) * 100 : 0;
                }
            }
        } else {
            $data['customTotalUsed'] = false;
        }

        $pdf = Pdf::loadView('results.pdf', $data)->setPaper('a4', 'portrait');

        $filename = 'results-election-' . $election->id . '-' . now()->format('Ymd-His') . '.pdf';
        return $pdf->download($filename);
    }

    /**
     * Show voter turnout by college for an election
     * Hidden page - not linked in UI
     */
    public function turnout(Election $election)
    {
        // Get turnout statistics per college (excluding Administration)
        $turnoutData = DB::table('colleges as c')
            ->leftJoin('users as u', function($join) {
                $join->on('c.id', '=', 'u.college_id')
                     ->where('u.role', '=', 'voter');
            })
            ->leftJoin('votes as v', function($join) use ($election) {
                $join->on('u.id', '=', 'v.user_id')
                     ->where('v.election_id', '=', $election->id);
            })
            ->select([
                'c.id as college_id',
                'c.name as college_name',
                DB::raw('COUNT(DISTINCT u.id) as total_students'),
                DB::raw('COUNT(DISTINCT v.user_id) as voted_students'),
                DB::raw('ROUND(COUNT(DISTINCT v.user_id) * 100.0 / NULLIF(COUNT(DISTINCT u.id), 0), 2) as turnout_percentage')
            ])
            ->where('c.name', '!=', 'Administration')
            ->whereNotIn('c.name', ['Administration', 'ADMINISTRATION', 'administration', 'Admin', 'ADMIN', 'admin'])
            ->groupBy('c.id', 'c.name')
            ->orderBy('c.name')
            ->get();

        // Calculate overall statistics (excluding Administration)
        $totalStudents = $turnoutData->sum('total_students');
        $totalVoted = $turnoutData->sum('voted_students');
        $overallTurnout = $totalStudents > 0 
            ? round(($totalVoted / $totalStudents) * 100, 2) 
            : 0;

        return view('results.turnout', [
            'election' => $election,
            'turnoutData' => $turnoutData,
            'totalStudents' => $totalStudents,
            'totalVoted' => $totalVoted,
            'overallTurnout' => $overallTurnout,
        ]);
    }

    /**
     * Export detailed student voting information
     * Shows: Name, Email, College, Student ID, and who they voted for each position
     * Note: No header row to ensure accurate Excel Find counts
     */
    public function exportVoterDetails(Election $election)
    {
        // Get all positions for this election
        $positions = Position::query()
            ->where('election_id', $election->id)
            ->orderBy('id')
            ->get();

        // Get all voters who participated in this election with their votes
        $voters = DB::table('users as u')
            ->join('colleges as c', 'u.college_id', '=', 'c.id')
            ->join('votes as v', 'u.id', '=', 'v.user_id')
            ->where('v.election_id', $election->id)
            ->select('u.id', 'u.name', 'u.email', 'u.student_id', 'c.name as college_name')
            ->distinct()
            ->orderBy('c.name')
            ->orderBy('u.name')
            ->get();

        // Get all votes for this election with candidate details
        $votes = DB::table('votes as v')
            ->leftJoin('candidates as cand', 'v.candidate_id', '=', 'cand.id')
            ->leftJoin('positions as pos', 'v.position_id', '=', 'pos.id')
            ->where('v.election_id', $election->id)
            ->select([
                'v.user_id',
                'v.position_id',
                'v.candidate_id',
                'v.is_abstain',
                'cand.name as candidate_name',
                'pos.title as position_title'
            ])
            ->get()
            ->groupBy('user_id');

        $filename = 'voter-details-election-' . $election->id . '-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($voters, $votes, $positions) {
            $out = fopen('php://output', 'w');

            // NO HEADER ROW - Data only for accurate Excel Find counts
            // Column order: Name, Email, College, Student ID, then each position

            // Build data rows
            foreach ($voters as $voter) {
                $row = [
                    $voter->name ?? 'N/A',
                    $voter->email ?? 'N/A',
                    $voter->college_name ?? 'N/A',
                    $voter->student_id ?? 'N/A',
                ];

                $voterVotes = $votes->get($voter->id, collect());
                
                foreach ($positions as $position) {
                    // Find votes for this position
                    $positionVotes = $voterVotes->where('position_id', $position->id);
                    
                    if ($positionVotes->isEmpty()) {
                        $row[] = 'No Vote';
                    } else {
                        // Check if abstained
                        $abstained = $positionVotes->where('is_abstain', 1)->first();
                        if ($abstained) {
                            $row[] = 'ABSTAIN';
                        } else {
                            // Get all candidates voted for this position (for representative positions)
                            $candidateNames = $positionVotes
                                ->where('is_abstain', 0)
                                ->pluck('candidate_name')
                                ->filter()
                                ->implode('; ');
                            
                            $row[] = $candidateNames ?: 'No Vote';
                        }
                    }
                }

                fputcsv($out, $row);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
