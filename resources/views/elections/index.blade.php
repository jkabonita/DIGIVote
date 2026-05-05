@php
    $title = 'Elections';
@endphp

<x-app-layout>
    <div class="py-4">
        <div class="container">
            @php
                $openCount = $elections->filter(fn ($election) => $election->lifecycle_status !== \App\Models\Election::STATUS_CLOSED)->count();
                $closedCount = $elections->filter(fn ($election) => $election->lifecycle_status === \App\Models\Election::STATUS_CLOSED)->count();
                $completedCount = $elections->filter(fn ($election) => in_array((int) $election->id, $votedElectionIds ?? [], true))->count();
            @endphp

            @if ($elections->count())
                <div class="row g-3">
                    @foreach ($elections as $election)
                        @php($isClosed = $election->lifecycle_status === \App\Models\Election::STATUS_CLOSED)
                        @php($alreadyVoted = in_array((int)$election->id, $votedElectionIds ?? [], true))
                        @php($isUrgent = !$isClosed && $election->end_date && now()->diffInDays($election->end_date, false) <= 2)
                        <div class="col-12">
                            <div class="card uvote-voting-hub-card shadow-sm">
                                <div class="card-body p-4">
                                    <div class="row g-3 align-items-center">
                                        <div class="col-lg-7">
                                            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                                <div class="fw-semibold fs-5">{{ $election->title }}</div>
                                                @if ($isClosed)
                                                    <span class="badge text-bg-dark">Closed</span>
                                                @else
                                                    <span class="badge text-bg-success">Live</span>
                                                @endif
                                                @if ($alreadyVoted)
                                                    <span class="badge text-bg-secondary">Voted</span>
                                                @endif
                                                @if ($isUrgent && !$alreadyVoted)
                                                    <span class="badge text-bg-warning">Closing soon</span>
                                                @endif
                                            </div>

                                            @if ($election->description)
                                                <div class="text-muted small mb-3">
                                                    {{ \Illuminate\Support\Str::limit($election->description, 160) }}
                                                </div>
                                            @endif

                                            <div class="uvote-election-meta">
                                                <div class="uvote-election-meta-item">
                                                    <i class="bi bi-calendar-range"></i>
                                                    <span>{{ $election->start_date?->format('M d, Y') ?? '—' }} to {{ $election->end_date?->format('M d, Y') ?? '—' }}</span>
                                                </div>
                                                <div class="uvote-election-meta-item">
                                                    <i class="bi bi-clock-history"></i>
                                                    <span>{{ $isClosed ? 'Voting period has ended' : ($election->end_date ? 'Closes ' . $election->end_date->diffForHumans() : 'End date not set') }}</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-5">
                                            <div class="uvote-voting-hub-actions">
                                                <div class="uvote-status-panel">
                                                    <div class="small text-muted text-uppercase fw-semibold mb-1">Current state</div>
                                                    <div class="fw-semibold">
                                                        @if ($isClosed)
                                                            Election closed
                                                        @elseif ($alreadyVoted)
                                                            Vote submitted
                                                        @else
                                                            Ready to vote
                                                        @endif
                                                    </div>
                                                    <div class="text-muted small">
                                                        @if ($isClosed)
                                                            This election is no longer accepting votes.
                                                        @elseif ($alreadyVoted)
                                                            Your vote is already submitted for this election.
                                                        @else
                                                            Open the ballot and complete each position to continue.
                                                        @endif
                                                    </div>
                                                </div>

                                                @if ($alreadyVoted && isset($userVotes[$election->id]))
                                                    <div class="mt-3">
                                                        <button class="btn btn-sm btn-outline-primary w-100" type="button" data-bs-toggle="collapse" data-bs-target="#votes-{{ $election->id }}" aria-expanded="false">
                                                            <i class="bi bi-eye"></i> View your votes
                                                        </button>
                                                        <div class="collapse mt-2" id="votes-{{ $election->id }}">
                                                            <div class="card card-body small">
                                                                @foreach ($userVotes[$election->id] as $vote)
                                                                    <div class="mb-2 pb-2 @if(!$loop->last) border-bottom @endif">
                                                                        <div class="fw-semibold text-primary">{{ $vote['position'] }}</div>
                                                                        @if ($vote['is_abstain'])
                                                                            <div class="text-muted">Abstained</div>
                                                                        @else
                                                                            @foreach ($vote['candidates'] as $candidate)
                                                                                <div class="text-dark">{{ $candidate->name }}</div>
                                                                            @endforeach
                                                                        @endif
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif

                                                <div class="d-grid gap-2 @if($alreadyVoted && isset($userVotes[$election->id])) mt-2 @endif">
                                                    @if ($isClosed)
                                                        <button class="btn btn-outline-secondary" type="button" disabled>Closed</button>
                                                    @elseif ($alreadyVoted)
                                                        <button class="btn btn-outline-secondary" type="button" disabled>Already voted</button>
                                                    @else
                                                        <a class="btn btn-primary" href="{{ route('elections.show', $election) }}">Vote now</a>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="card shadow-sm">
                    <div class="card-body text-center py-5">
                        <div class="mb-3 uvote-empty-icon"><i class="bi bi-inboxes"></i></div>
                        <div class="fw-semibold">No elections available</div>
                        <div class="text-muted">Once an election is published and opened for voters, it will appear here.</div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

