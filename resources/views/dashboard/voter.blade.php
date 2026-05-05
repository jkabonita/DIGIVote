@php
    $title = 'Voter Dashboard';
@endphp
<x-app-layout>
    @php
        $user = Auth::user();
        $activeCount = $elections->count();
        $votedCount = is_array($votedElectionIds ?? null) ? count($votedElectionIds) : 0;
        $nextDeadline = $elections->filter(fn ($e) => !empty($e->end_date))->sortBy('end_date')->first();
        $nextDeadlineDiff = $nextDeadline?->end_date?->diffForHumans();
    @endphp

    <div class="container py-4">
        <div class="card text-white uvote-voter-hero uvote-dashboard-shell mb-4">
            <div class="card-body p-4 p-lg-5">
                <div class="row g-4 align-items-center">
                    <div class="col-xl-8">
                        <div class="d-flex justify-content-between align-items-start gap-3">
                            <div>
                                <div class="uvote-voter-kicker">Voter workspace</div>
                                <h1 class="display-6 fw-semibold mb-2">Ready to cast your vote?</h1>
                                <p class="uvote-dashboard-intro mb-3">
                                    Welcome back, <span class="fw-semibold">{{ $user->username ?? $user->email }}</span>.
                                    @if ($activeCount > 0)
                                        You currently have {{ $activeCount }} active election{{ $activeCount === 1 ? '' : 's' }} available to review and complete.
                                    @else
                                        There are no active elections right now, but your dashboard will update as soon as voting opens.
                                    @endif
                                </p>
                            </div>
                            <div class="uvote-voter-hero-icon">
                                <i class="bi bi-stars"></i>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2 uvote-hero-actions">
                            <a class="btn btn-light text-primary fw-semibold" href="{{ route('elections.index') }}">
                                <i class="bi bi-check2-square me-2"></i>Open Voting Center
                            </a>
                            <a class="btn btn-outline-light fw-semibold" href="{{ route('profile.edit') }}">
                                <i class="bi bi-person-gear me-2"></i>Manage Profile
                            </a>
                        </div>
                    </div>

                    <div class="col-xl-4">
                        <div class="card shadow-sm h-100 uvote-profile-panel">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center gap-3 mb-4">
                                    <div class="uvote-voter-avatar uvote-voter-avatar-lg">
                                        <i class="bi bi-person-fill"></i>
                                    </div>
                                    <div>
                                        <div class="small text-uppercase text-muted fw-semibold">Account</div>
                                        <div class="fw-semibold fs-5">{{ $user->username ?? $user->email }}</div>
                                        <div class="text-muted small">{{ $user->college?->name ?? 'College not set' }}</div>
                                    </div>
                                </div>

                                <div class="uvote-profile-meta">
                                    <div class="uvote-meta-chip">
                                        <i class="bi bi-patch-check"></i>
                                        <span>Verified voter</span>
                                    </div>
                                    @if ($user->student_id)
                                        <div class="uvote-meta-chip">
                                            <i class="bi bi-person-vcard"></i>
                                            <span>{{ $user->student_id }}</span>
                                        </div>
                                    @endif
                                    <div class="uvote-meta-chip">
                                        <i class="bi bi-envelope"></i>
                                        <span>{{ $user->email }}</span>
                                    </div>
                                </div>

                                <div class="uvote-profile-highlight mt-4">
                                    <div class="small text-muted text-uppercase fw-semibold mb-1">Upcoming focus</div>
                                    @if ($nextDeadline)
                                        <div class="fw-semibold">{{ $nextDeadline->title }}</div>
                                        <div class="text-muted small">
                                            Closes {{ optional($nextDeadline->end_date)->format('M d, Y') }}{{ $nextDeadlineDiff ? ' • ' . $nextDeadlineDiff : '' }}
                                        </div>
                                    @else
                                        <div class="fw-semibold">No pending deadlines</div>
                                        <div class="text-muted small">You are caught up for now.</div>
                                    @endif
                                </div>

                                <div class="d-grid gap-2 mt-4">
                                    <a class="btn btn-primary" href="{{ route('elections.index') }}">
                                        <i class="bi bi-check2-square me-2"></i>Go to Voting
                                    </a>
                                    <a class="btn btn-outline-secondary" href="{{ route('profile.edit') }}">
                                        <i class="bi bi-gear me-2"></i>Update Profile
                                    </a>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button class="btn btn-outline-danger w-100" type="submit">
                                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-12">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
                    <div>
                        <div class="h5 mb-0 fw-semibold">Active elections</div>
                        <div class="text-muted small">Open ballots you can participate in right now.</div>
                    </div>
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('elections.index') }}">
                        View all <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>

                <div class="card shadow-sm">
                    <div class="card-body p-3 p-md-4">
                        @if ($elections->count())
                            <div class="row g-3">
                                @foreach ($elections as $election)
                                    @php($alreadyVoted = in_array($election->id, $votedElectionIds ?? [], true))
                                    @php($closingSoon = $election->end_date && now()->diffInDays($election->end_date, false) <= 2)
                                    <div class="col-md-6 col-xl-4">
                                        <div class="card uvote-election-card uvote-election-card--interactive h-100">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                                                    <div>
                                                        <div class="fw-semibold">{{ $election->title }}</div>
                                                        <div class="small text-muted mt-1">Voting window is currently active.</div>
                                                    </div>
                                                    <div class="d-flex flex-column align-items-end gap-2">
                                                        @if ($alreadyVoted)
                                                            <span class="badge text-bg-success">Voted</span>
                                                        @else
                                                            <span class="badge text-bg-primary">Open</span>
                                                        @endif
                                                        @if (!$alreadyVoted && $closingSoon)
                                                            <span class="badge text-bg-warning">Closing soon</span>
                                                        @endif
                                                    </div>
                                                </div>

                                                @if ($election->description)
                                                    <div class="text-muted small mt-2">
                                                        {{ \Illuminate\Support\Str::limit($election->description, 120) }}
                                                    </div>
                                                @endif

                                                <div class="uvote-election-meta mt-3">
                                                    <div class="uvote-election-meta-item">
                                                        <i class="bi bi-calendar2-event"></i>
                                                        <span>Ends {{ optional($election->end_date)->format('M d, Y') ?? '—' }}</span>
                                                    </div>
                                                    <div class="uvote-election-meta-item">
                                                        <i class="bi bi-hourglass-split"></i>
                                                        <span>{{ $election->end_date ? $election->end_date->diffForHumans() : 'Schedule pending' }}</span>
                                                    </div>
                                                </div>

                                                <div class="d-grid mt-4">
                                                    @if ($alreadyVoted)
                                                        <button class="btn btn-outline-secondary" type="button" disabled>Already voted</button>
                                                    @else
                                                        <a class="btn btn-primary" href="{{ route('elections.show', $election) }}">Vote now</a>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-5">
                                <div class="mb-3 uvote-empty-icon"><i class="bi bi-inboxes"></i></div>
                                <div class="fw-semibold">No active elections</div>
                                <div class="text-muted">Check back later—new elections will appear here when voting opens.</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

