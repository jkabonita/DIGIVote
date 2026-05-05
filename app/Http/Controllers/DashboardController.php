<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Candidate;
use App\Models\Election;
use App\Models\PartyList;
use App\Models\StudentListEntry;
use App\Models\User;
use App\Models\UserList;
use App\Models\Vote;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $elections = Election::query()->orderByDesc('start_date')->limit(10)->get();
            $totalElections = Election::query()->count();
            $liveElections = Election::query()->where('is_active', true)->count();
            $closedElections = Election::query()->where('status', Election::STATUS_CLOSED)->count();
            $scheduledElections = Election::query()
                ->whereNot('status', Election::STATUS_DRAFT)
                ->whereNot('status', Election::STATUS_CLOSED)
                ->where('is_active', false)
                ->count();
            $upcomingElections = Election::query()
                ->whereNot('status', Election::STATUS_DRAFT)
                ->whereNot('status', Election::STATUS_CLOSED)
                ->where('is_active', false)
                ->whereNotNull('start_date')
                ->where('start_date', '>', now())
                ->count();
            $totalCandidates = Candidate::query()->count();
            $totalUsers = User::query()->count();
            // Use uploaded enrollment lists as the source of truth for "eligible voters".
            // Count distinct emails from the latest uploaded list per college.
            $latestUserListIds = UserList::query()
                ->selectRaw('MAX(id) as id')
                ->groupBy('college_id')
                ->pluck('id')
                ->filter()
                ->map(fn ($id) => (int) $id)
                ->values()
                ->all();

            $totalVoters = empty($latestUserListIds)
                ? 0
                : (int) StudentListEntry::query()
                    ->whereIn('user_list_id', $latestUserListIds)
                    ->distinct('email')
                    ->count('email');
            $totalAdmins = User::query()->where('role', 'admin')->count();
            $totalPartyLists = PartyList::query()->count();

            $votersWhoVoted = (int)Vote::query()->distinct('user_id')->count('user_id');
            $turnout = $totalVoters > 0 ? round(($votersWhoVoted / $totalVoters) * 100, 1) : 0.0;

            $recentActivity = AuditLog::query()
                ->with(['user', 'election'])
                ->orderByDesc('timestamp')
                ->limit(12)
                ->get();

            $stats = [
                'total_elections' => $totalElections,
                'scheduled_elections' => $scheduledElections,
                'upcoming_elections' => $upcomingElections,
                'live_elections' => $liveElections,
                'closed_elections' => $closedElections,
                'total_candidates' => $totalCandidates,
                'total_users' => $totalUsers,
                'total_voters' => $totalVoters,
                'total_admins' => $totalAdmins,
                'total_party_lists' => $totalPartyLists,
                'voters_who_voted' => $votersWhoVoted,
                'turnout' => $turnout,
            ];

            return view('dashboard.admin', compact('elections', 'stats', 'recentActivity'));
        }

        $elections = Election::query()
            ->where('is_active', true)
            ->orderByDesc('start_date')
            ->get();

        $votedElectionIds = Vote::query()
            ->where('user_id', $user->id)
            ->distinct()
            ->pluck('election_id')
            ->all();

        return view('dashboard.voter', compact('elections', 'votedElectionIds'));
    }
}
