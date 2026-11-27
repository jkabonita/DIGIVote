<?php

namespace App\Http\Controllers;

use App\Http\Requests\CastVoteRequest;
use App\Http\Requests\ConfirmVoteRequest;
use App\Models\AuditLog;
use App\Models\Candidate;
use App\Models\Election;
use App\Models\Position;
use App\Models\Vote;
use App\Services\ElectionCacheService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class VotingController extends Controller
{
    protected ElectionCacheService $cacheService;

    public function __construct(ElectionCacheService $cacheService)
    {
        $this->cacheService = $cacheService;
    }
    public function index()
    {
        // Use cached elections
        $elections = $this->cacheService->getActiveElections();

        // Optimized: Single query to get voted election IDs
        $votedElectionIds = Cache::remember(
            'user:' . auth()->id() . ':voted_elections',
            300, // 5 minutes
            function () use ($elections) {
                return Vote::query()
                    ->where('user_id', auth()->id())
                    ->whereIn('election_id', $elections->pluck('id'))
                    ->distinct()
                    ->pluck('election_id')
                    ->map(fn ($id) => (int) $id)
                    ->all();
            }
        );

        // Get user's votes with candidate and position details for voted elections
        $userVotes = [];
        if (!empty($votedElectionIds)) {
            $userVotes = Cache::remember(
                'user:' . auth()->id() . ':votes_detail',
                300, // 5 minutes
                function () use ($votedElectionIds) {
                    return Vote::query()
                        ->where('user_id', auth()->id())
                        ->whereIn('election_id', $votedElectionIds)
                        ->with(['candidate', 'position'])
                        ->get()
                        ->groupBy('election_id')
                        ->map(function ($votes) {
                            return $votes->groupBy('position_id')->map(function ($positionVotes) {
                                $position = $positionVotes->first()->position;
                                $candidates = $positionVotes->filter(fn($v) => !$v->is_abstain)
                                    ->map(fn($v) => $v->candidate)
                                    ->filter()
                                    ->values();
                                
                                return [
                                    'position' => $position->title,
                                    'candidates' => $candidates,
                                    'is_abstain' => $positionVotes->first()->is_abstain,
                                ];
                            })->values();
                        })
                        ->all();
                }
            );
        }

        return view('elections.index', [
            'elections' => $elections,
            'votedElectionIds' => $votedElectionIds,
            'userVotes' => $userVotes,
        ]);
    }

    public function show(Election $election)
    {
        if (!$election->is_active || $election->lifecycle_status === Election::STATUS_CLOSED) {
            return redirect()->route('elections.index')->with('status', 'This election is not open for voting.');
        }

        $userCollegeId = auth()->user()?->college_id;

        // Optimized: Check vote status first (single query)
        $already = Vote::query()
            ->where('user_id', auth()->id())
            ->where('election_id', $election->id)
            ->exists();
        if ($already) {
            return redirect()->route('elections.index')->with('status', 'You have already voted in this election.');
        }

        // Use cached positions
        $positions = $this->cacheService->getPositions($election->id)
            ->when($userCollegeId !== null, function ($collection) use ($userCollegeId) {
                return $collection->filter(function (Position $p) use ($userCollegeId) {
                    $isRep = Str::contains(Str::upper(trim($p->title)), 'REPRESENTATIVE');
                    if (!$isRep) {
                        return true;
                    }
                    if ($p->college_id === null) {
                        return true;
                    }
                    return $userCollegeId !== null && (int) $p->college_id === (int) $userCollegeId;
                });
            }, function ($collection) {
                return $collection;
            })
            ->values();

        // Use cached candidates
        $candidates = $this->cacheService->getCandidatesForPositions($positions->pluck('id')->all());

        // Representative positions: show only candidates for the configured college (if set),
        // otherwise fall back to current user's college (if available).
        $candidatesByPosition = $positions->mapWithKeys(function (Position $p) use ($candidates, $userCollegeId) {
            $items = $candidates->get($p->id, collect());
            if (Str::contains(Str::upper(trim($p->title)), 'REPRESENTATIVE')) {
                $targetCollegeId = $p->college_id ?? $userCollegeId;
                if ($targetCollegeId !== null) {
                    $items = $items->where('college_id', (int) $targetCollegeId);
                }
            }
            return [$p->id => $items->values()];
        });

        return view('elections.show', compact('election', 'positions', 'candidatesByPosition'));
    }

    public function confirm(ConfirmVoteRequest $request, Election $election)
    {
        if (!$election->is_active || $election->lifecycle_status === Election::STATUS_CLOSED) {
            abort(403);
        }

        $userCollegeId = auth()->user()?->college_id;

        $already = Vote::query()->where('user_id', auth()->id())->where('election_id', $election->id)->exists();
        if ($already) {
            return redirect()->route('elections.index')->with('status', 'You have already voted in this election.');
        }

        $positions = Position::query()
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
            })
            ->keyBy('id');
        $votes = $request->validated()['votes'];

        // Normalize and validate selections.
        $normalized = [];

        foreach ($positions as $positionId => $position) {
            $maxSelections = $position->max_selections ?? 1;
            $allowMultiple = $maxSelections > 1;

            if (!array_key_exists($positionId, $votes)) {
                return back()->withErrors(['votes' => "Missing selection for {$position->title}"])->withInput();
            }

            $selection = $votes[$positionId];
            $selectedCandidateIds = [];
            $isAbstain = false;

            if ($allowMultiple) {
                $selection = is_array($selection) ? $selection : [$selection];
                $selection = array_values(array_filter($selection, fn ($v) => $v !== null && $v !== ''));
                if (count($selection) < 1 || count($selection) > $maxSelections) {
                    return back()->withErrors(['votes' => "Select 1–{$maxSelections} candidates for {$position->title}"])->withInput();
                }
            } else {
                if (is_array($selection)) {
                    return back()->withErrors(['votes' => "Invalid selection for {$position->title}"])->withInput();
                }
                $selection = trim((string)$selection);
                if ($selection === '') {
                    return back()->withErrors(['votes' => "Missing selection for {$position->title}"])->withInput();
                }
            }

            $normalized[$positionId] = $selection;
        }

        $summary = $this->buildConfirmationSummary($election, $normalized, $userCollegeId);
        $confirmationCode = (string)random_int(100000, 999999);
        session()->put("vote_selections_{$election->id}", $normalized);
        session()->put("vote_confirmation_code_{$election->id}", $confirmationCode);

        AuditLog::query()->create([
            'user_id' => auth()->id(),
            'election_id' => $election->id,
            'action' => 'VOTE_CONFIRMATION_STARTED',
            'details' => 'Vote confirmation process initiated',
            'ip_address' => request()->ip(),
            'timestamp' => now(),
        ]);

        return view('elections.confirm', [
            'election' => $election,
            'confirmationCode' => $confirmationCode,
            'summary' => $summary,
        ]);
    }

    public function confirmPage(Election $election): View|RedirectResponse
    {
        if (!$election->is_active || $election->lifecycle_status === Election::STATUS_CLOSED) {
            abort(403);
        }

        $already = Vote::query()->where('user_id', auth()->id())->where('election_id', $election->id)->exists();
        if ($already) {
            return redirect()->route('elections.index')->with('status', 'You have already voted in this election.');
        }

        $confirmationCode = session()->get("vote_confirmation_code_{$election->id}");
        $selections = session()->get("vote_selections_{$election->id}");

        if (!$confirmationCode || !is_string($confirmationCode) || !$selections || !is_array($selections)) {
            return redirect()->route('elections.show', $election)->with('status', 'Please confirm your selections first.');
        }

        $userCollegeId = auth()->user()?->college_id;
        $summary = $this->buildConfirmationSummary($election, $selections, $userCollegeId);

        return view('elections.confirm', [
            'election' => $election,
            'confirmationCode' => $confirmationCode,
            'summary' => $summary,
        ]);
    }

    private function buildConfirmationSummary(Election $election, array $selections, ?int $userCollegeId): array
    {
        $positions = Position::query()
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
            })
            ->keyBy('id');

        // Optimized: Collect all candidate IDs first, then load in single query
        $allCandidateIds = [];
        foreach ($positions as $positionId => $position) {
            $maxSelections = $position->max_selections ?? 1;
            $allowMultiple = $maxSelections > 1;
            $selection = $selections[$positionId] ?? null;

            if ($allowMultiple) {
                $raw = is_array($selection) ? $selection : [$selection];
                $raw = array_values(array_filter($raw, fn ($v) => $v !== null && $v !== '' && $v !== 'abstain'));
                $candidateIds = array_values(array_unique(array_filter(array_map(
                    fn ($v) => is_numeric($v) ? (int) $v : null,
                    $raw
                ))));
                $allCandidateIds = array_merge($allCandidateIds, $candidateIds);
            } else {
                $value = is_array($selection) ? '' : trim((string) $selection);
                if (ctype_digit($value)) {
                    $allCandidateIds[] = (int) $value;
                }
            }
        }

        // Single query to load all candidates
        $candidatesById = Candidate::query()
            ->whereIn('id', array_unique($allCandidateIds))
            ->get()
            ->keyBy('id');

        $summary = [];

        foreach ($positions as $positionId => $position) {
            $maxSelections = $position->max_selections ?? 1;
            $allowMultiple = $maxSelections > 1;
            $selection = $selections[$positionId] ?? null;

            $isAbstain = false;
            $selectedCandidateIds = [];

            if ($allowMultiple) {
                // Selection is already an array from the confirm method
                $raw = is_array($selection) ? $selection : [$selection];
                $raw = array_values(array_filter($raw, fn ($v) => $v !== null && $v !== ''));
                $isAbstain = in_array('abstain', $raw, true);
                $selectedCandidateIds = array_values(array_unique(array_filter(array_map(
                    fn ($v) => is_numeric($v) ? (int) $v : null,
                    $raw
                ))));
            } else {
                $value = is_array($selection) ? '' : trim((string) $selection);
                if ($value === 'abstain') {
                    $isAbstain = true;
                } elseif (ctype_digit($value)) {
                    $selectedCandidateIds = [(int) $value];
                } else {
                    $isAbstain = true;
                }
            }

            if (!$isAbstain && count($selectedCandidateIds) > 0) {
                $sorted = collect($selectedCandidateIds)
                    ->map(fn ($id) => $candidatesById->get($id))
                    ->filter()
                    ->values();

                $selectionLabel = $sorted->isEmpty()
                    ? 'Abstain'
                    : $sorted->map(fn ($c) => $c->name)->implode(', ');

                $selectionCandidates = $sorted->map(fn ($c) => [
                    'id' => (int) $c->id,
                    'name' => (string) $c->name,
                    'image_path' => $c->image_path ? (string) $c->image_path : null,
                ])->all();
            } else {
                $selectionLabel = 'Abstain';
                $selectionCandidates = [];
            }

            $summary[] = [
                'position' => $position->title,
                'selection' => $selectionLabel,
                'candidates' => $selectionCandidates,
            ];
        }

        return $summary;
    }

    public function cast(CastVoteRequest $request, Election $election)
    {
        if (!$election->is_active || $election->lifecycle_status === Election::STATUS_CLOSED) {
            abort(403);
        }

        $userCollegeId = auth()->user()?->college_id;

        $already = Vote::query()->where('user_id', auth()->id())->where('election_id', $election->id)->exists();
        if ($already) {
            return redirect()->route('elections.index')->with('status', 'You have already voted in this election.');
        }

        // Validate that user typed "CONFIRM"
        $confirmationText = $request->input('confirmation_text', '');
        if (strtoupper(trim($confirmationText)) !== 'CONFIRM') {
            return back()->withErrors(['confirmation_text' => 'You must type "CONFIRM" to proceed.'])->withInput();
        }

        $selections = session()->get("vote_selections_{$election->id}");
        if (!$selections || !is_array($selections)) {
            return redirect()->route('elections.show', $election)->with('status', 'No selections found to cast.');
        }

        $positions = Position::query()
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
            })
            ->keyBy('id');

        DB::transaction(function () use ($election, $positions, $selections, $userCollegeId) {
            $auditLines = [];

            foreach ($positions as $positionId => $position) {
                $maxSelections = $position->max_selections ?? 1;
                $allowMultiple = $maxSelections > 1;
                $selection = $selections[$positionId] ?? null;

                if ($allowMultiple) {
                    $selection = is_array($selection) ? $selection : [$selection];
                    if (count($selection) < 1 || count($selection) > $maxSelections) {
                        throw new \RuntimeException('Invalid selection count for ' . $position->title);
                    }

                    foreach ($selection as $value) {
                        if ($value === 'abstain') {
                            Vote::query()->create([
                                'user_id' => auth()->id(),
                                'election_id' => $election->id,
                                'position_id' => $positionId,
                                'candidate_id' => null,
                                'is_abstain' => true,
                                'timestamp' => now(),
                            ]);
                            $auditLines[] = "Abstained for {$position->title}";
                            continue;
                        }

                        $candidate = Candidate::query()->findOrFail((int)$value);
                        if ((int)$candidate->position_id !== (int)$positionId) {
                            throw new \RuntimeException('Candidate does not match position.');
                        }
                        $targetCollegeId = $position->college_id ?? $userCollegeId;
                        if ($targetCollegeId !== null && $candidate->college_id && (int)$candidate->college_id !== (int)$targetCollegeId) {
                            throw new \RuntimeException('Candidate must match configured college.');
                        }

                        Vote::query()->create([
                            'user_id' => auth()->id(),
                            'election_id' => $election->id,
                            'position_id' => $positionId,
                            'candidate_id' => $candidate->id,
                            'is_abstain' => false,
                            'timestamp' => now(),
                        ]);
                        $auditLines[] = "Voted {$candidate->name} for {$position->title}";
                    }
                } else {
                    if ($selection === 'abstain') {
                        Vote::query()->create([
                            'user_id' => auth()->id(),
                            'election_id' => $election->id,
                            'position_id' => $positionId,
                            'candidate_id' => null,
                            'is_abstain' => true,
                            'timestamp' => now(),
                        ]);
                        $auditLines[] = "Abstained for {$position->title}";
                    } else {
                        $candidate = Candidate::query()->findOrFail((int)$selection);
                        if ((int)$candidate->position_id !== (int)$positionId) {
                            throw new \RuntimeException('Candidate does not match position.');
                        }

                        Vote::query()->create([
                            'user_id' => auth()->id(),
                            'election_id' => $election->id,
                            'position_id' => $positionId,
                            'candidate_id' => $candidate->id,
                            'is_abstain' => false,
                            'timestamp' => now(),
                        ]);
                        $auditLines[] = "Voted {$candidate->name} for {$position->title}";
                    }
                }
            }

            AuditLog::query()->create([
                'user_id' => auth()->id(),
                'election_id' => $election->id,
                'action' => 'CAST_VOTE',
                'details' => implode("\n", $auditLines),
                'ip_address' => request()->ip(),
                'timestamp' => now(),
            ]);
        });

        session()->forget("vote_selections_{$election->id}");
        session()->forget("vote_confirmation_code_{$election->id}");

        // Store vote summary for the complete page
        $voteSummary = [];
        foreach ($positions as $positionId => $position) {
            $maxSelections = $position->max_selections ?? 1;
            $allowMultiple = $maxSelections > 1;
            $selection = $selections[$positionId] ?? null;

            if ($allowMultiple) {
                $raw = is_array($selection) ? $selection : [$selection];
                $raw = array_values(array_filter(array_map(fn ($v) => trim((string) $v), $raw), fn ($v) => $v !== ''));
                $isAbstain = in_array('abstain', $raw, true);
                
                if ($isAbstain) {
                    $voteSummary[] = [
                        'position' => $position->title,
                        'candidates' => [],
                        'is_abstain' => true,
                    ];
                } else {
                    $candidateIds = array_values(array_unique(array_filter(array_map(
                        fn ($v) => ctype_digit($v) ? (int) $v : null,
                        $raw
                    ))));
                    
                    $candidates = Candidate::query()
                        ->whereIn('id', $candidateIds)
                        ->get()
                        ->map(fn($c) => ['name' => $c->name])
                        ->all();
                    
                    $voteSummary[] = [
                        'position' => $position->title,
                        'candidates' => $candidates,
                        'is_abstain' => false,
                    ];
                }
            } else {
                $value = trim((string) $selection);
                if ($value === 'abstain') {
                    $voteSummary[] = [
                        'position' => $position->title,
                        'candidates' => [],
                        'is_abstain' => true,
                    ];
                } else {
                    $candidate = Candidate::query()->find((int)$value);
                    $voteSummary[] = [
                        'position' => $position->title,
                        'candidates' => $candidate ? [['name' => $candidate->name]] : [],
                        'is_abstain' => false,
                    ];
                }
            }
        }
        
        session()->put("vote_summary_{$election->id}", $voteSummary);

        // Clear user's voted elections cache
        Cache::forget('user:' . auth()->id() . ':voted_elections');
        Cache::forget('user:' . auth()->id() . ':votes_detail');
        
        // Clear results cache to ensure fresh data on results page
        Cache::forget("election:{$election->id}:results:data");

        return redirect()->route('elections.complete', ['election' => $election->id])->with('status', 'Vote recorded.');
    }

    public function complete(Election $election)
    {
        $voteSummary = session()->get("vote_summary_{$election->id}", []);
        session()->forget("vote_summary_{$election->id}");
        
        return view('elections.complete', [
            'election' => $election,
            'voteSummary' => $voteSummary,
        ]);
    }
}
