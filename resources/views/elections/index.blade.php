@php
    $title = 'Elections';
@endphp

<x-app-layout>
    <style>
        .elections-page {
            --elections-ink: #173f38;
            --elections-muted: #6a7b75;
            --elections-line: #dfe8e4;
            --elections-soft: #f4f8f6;
            --elections-teal: #176f5f;
            --elections-teal-dark: #125849;
            min-height: calc(100vh - 72px);
            padding: 2.5rem 0 4rem;
            background: #f5f7f8;
        }
        .elections-page .elections-container { max-width: 1080px; }
        .elections-heading {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 2rem;
            margin-bottom: 2rem;
        }
        .elections-kicker {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            margin-bottom: 0.75rem;
            color: var(--elections-teal);
            font-size: 0.74rem;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }
        .elections-heading h1 {
            margin: 0;
            color: var(--elections-ink);
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 800;
            letter-spacing: -0.04em;
        }
        .elections-heading p {
            max-width: 34rem;
            margin: 0.65rem 0 0;
            color: var(--elections-muted);
            font-size: 0.98rem;
        }
        .elections-summary {
            display: grid;
            grid-template-columns: repeat(3, minmax(86px, 1fr));
            min-width: 310px;
            border: 1px solid var(--elections-line);
            border-radius: 10px;
            background: #fff;
        }
        .elections-summary-item {
            padding: 0.9rem 1rem;
            border-left: 1px solid var(--elections-line);
        }
        .elections-summary-item:first-child { border-left: 0; }
        .elections-summary-value { color: var(--elections-ink); font-size: 1.45rem; font-weight: 800; line-height: 1; }
        .elections-summary-label { margin-top: 0.35rem; color: var(--elections-muted); font-size: 0.7rem; font-weight: 700; }
        .elections-list { display: grid; gap: 1rem; }
        .election-item {
            border: 1px solid var(--elections-line);
            border-radius: 10px;
            background: #fff;
            box-shadow: 0 5px 18px rgba(25, 58, 49, 0.04);
            transition: border-color 150ms ease, box-shadow 150ms ease, transform 150ms ease;
        }
        .election-item:hover { border-color: #b7d0c8; box-shadow: 0 10px 24px rgba(25, 58, 49, 0.08); transform: translateY(-1px); }
        .election-item-inner { display: grid; grid-template-columns: minmax(0, 1fr) minmax(250px, 0.38fr); gap: 2rem; padding: 1.5rem; }
        .election-title-row { display: flex; flex-wrap: wrap; align-items: center; gap: 0.6rem; margin-bottom: 0.65rem; }
        .election-title { margin: 0; color: var(--elections-ink); font-size: 1.25rem; font-weight: 750; }
        .election-description { max-width: 45rem; margin: 0 0 1.15rem; color: var(--elections-muted); font-size: 0.9rem; line-height: 1.6; }
        .election-badge {
            display: inline-flex;
            align-items: center;
            min-height: 1.55rem;
            padding: 0.2rem 0.55rem;
            border-radius: 999px;
            font-size: 0.68rem;
            font-weight: 800;
            letter-spacing: 0.02em;
        }
        .election-badge-live { background: #e4f5ee; color: #17684f; }
        .election-badge-closed { background: #edf0ef; color: #566560; }
        .election-badge-voted { background: #e9eef8; color: #3f5e91; }
        .election-badge-urgent { background: #fff2d6; color: #855b13; }
        .election-meta { display: flex; flex-wrap: wrap; gap: 0.7rem 1.25rem; }
        .election-meta-item { display: inline-flex; align-items: center; gap: 0.45rem; color: var(--elections-muted); font-size: 0.82rem; }
        .election-meta-item i { color: var(--elections-teal); }
        .election-action {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 1rem;
            padding-left: 1.5rem;
            border-left: 1px solid var(--elections-line);
        }
        .election-state-label { margin-bottom: 0.35rem; color: var(--elections-muted); font-size: 0.68rem; font-weight: 800; letter-spacing: 0.1em; text-transform: uppercase; }
        .election-state-title { color: var(--elections-ink); font-size: 0.95rem; font-weight: 750; }
        .election-state-copy { margin-top: 0.3rem; color: var(--elections-muted); font-size: 0.8rem; line-height: 1.45; }
        .election-action .btn { min-height: 42px; border-radius: 5px; font-size: 0.86rem; font-weight: 700; }
        .election-action .btn-primary { border-color: var(--elections-teal); background: var(--elections-teal); }
        .election-action .btn-primary:hover { border-color: var(--elections-teal-dark); background: var(--elections-teal-dark); }
        .election-action .btn-outline-primary { border-color: #a9c6bc; color: var(--elections-teal); }
        .election-action .btn-outline-primary:hover { border-color: var(--elections-teal); background: #eff8f4; color: var(--elections-teal-dark); }
        .election-action .btn-outline-secondary:disabled { border-color: #d7e0dc; color: #7b8984; opacity: 1; }
        .election-votes-panel { margin-top: 0.8rem; border: 1px solid var(--elections-line); border-radius: 7px; background: var(--elections-soft); }
        .election-votes-panel .vote-row { padding: 0.7rem 0.8rem; color: var(--elections-muted); font-size: 0.78rem; line-height: 1.45; }
        .election-votes-panel .vote-row + .vote-row { border-top: 1px solid var(--elections-line); }
        .election-votes-panel .vote-position { color: var(--elections-ink); font-weight: 750; }
        .elections-empty { padding: 4rem 1.5rem; border: 1px dashed #c7d8d1; border-radius: 10px; background: #fff; text-align: center; }
        .elections-empty-icon { display: grid; width: 3.25rem; height: 3.25rem; margin: 0 auto 1rem; place-items: center; border-radius: 50%; background: #e8f4ef; color: var(--elections-teal); font-size: 1.35rem; }
        .elections-empty h2 { margin: 0; color: var(--elections-ink); font-size: 1.1rem; }
        .elections-empty p { max-width: 28rem; margin: 0.5rem auto 0; color: var(--elections-muted); font-size: 0.86rem; line-height: 1.55; }
        @media (max-width: 760px) {
            .elections-page { padding-top: 1.5rem; }
            .elections-heading { align-items: stretch; flex-direction: column; gap: 1.25rem; }
            .elections-summary { min-width: 0; }
            .election-item-inner { grid-template-columns: 1fr; gap: 1.25rem; padding: 1.15rem; }
            .election-action { padding-left: 0; border-top: 1px solid var(--elections-line); border-left: 0; padding-top: 1.15rem; }
            .election-action .btn { width: 100%; }
        }
        @media (prefers-reduced-motion: reduce) { .election-item { transition: none; } }
    </style>

    <main class="elections-page">
        <div class="container elections-container">
            @php
                $openCount = $elections->filter(fn ($election) => $election->lifecycle_status !== \App\Models\Election::STATUS_CLOSED)->count();
                $closedCount = $elections->filter(fn ($election) => $election->lifecycle_status === \App\Models\Election::STATUS_CLOSED)->count();
                $completedCount = $elections->filter(fn ($election) => in_array((int) $election->id, $votedElectionIds ?? [], true))->count();
            @endphp

            <section class="elections-heading" aria-labelledby="elections-heading">
                <div>
                    <div class="elections-kicker"><i class="bi bi-ballot-check" aria-hidden="true"></i> Voter center</div>
                    <h1 id="elections-heading">Elections</h1>
                    <p>Review available ballots, see your voting status, and make your choice before the voting period ends.</p>
                </div>
                <div class="elections-summary" aria-label="Election summary">
                    <div class="elections-summary-item"><div class="elections-summary-value">{{ $openCount }}</div><div class="elections-summary-label">Open</div></div>
                    <div class="elections-summary-item"><div class="elections-summary-value">{{ $completedCount }}</div><div class="elections-summary-label">Completed</div></div>
                    <div class="elections-summary-item"><div class="elections-summary-value">{{ $closedCount }}</div><div class="elections-summary-label">Closed</div></div>
                </div>
            </section>

            @if ($elections->count())
                <div class="elections-list">
                    @foreach ($elections as $election)
                        @php($isClosed = $election->lifecycle_status === \App\Models\Election::STATUS_CLOSED)
                        @php($alreadyVoted = in_array((int) $election->id, $votedElectionIds ?? [], true))
                        @php($isUrgent = !$isClosed && $election->end_date && now()->diffInDays($election->end_date, false) <= 2)
                        <article class="election-item">
                            <div class="election-item-inner">
                                <div>
                                    <div class="election-title-row">
                                        <h2 class="election-title">{{ $election->title }}</h2>
                                        @if ($isClosed)
                                            <span class="election-badge election-badge-closed">Closed</span>
                                        @else
                                            <span class="election-badge election-badge-live">Live</span>
                                        @endif
                                        @if ($alreadyVoted)<span class="election-badge election-badge-voted">Voted</span>@endif
                                        @if ($isUrgent && !$alreadyVoted)<span class="election-badge election-badge-urgent">Closing soon</span>@endif
                                    </div>
                                    @if ($election->description)
                                        <p class="election-description">{{ \Illuminate\Support\Str::limit($election->description, 160) }}</p>
                                    @endif
                                    <div class="election-meta">
                                        <span class="election-meta-item"><i class="bi bi-calendar3" aria-hidden="true"></i>{{ $election->start_date?->format('M d, Y') ?? '—' }} to {{ $election->end_date?->format('M d, Y') ?? '—' }}</span>
                                        <span class="election-meta-item"><i class="bi bi-clock" aria-hidden="true"></i>{{ $isClosed ? 'Voting period has ended' : ($election->end_date ? 'Closes ' . $election->end_date->diffForHumans() : 'End date not set') }}</span>
                                    </div>
                                </div>

                                <div class="election-action">
                                    <div>
                                        <div class="election-state-label">Current state</div>
                                        <div class="election-state-title">{{ $isClosed ? 'Election closed' : ($alreadyVoted ? 'Vote submitted' : 'Ready to vote') }}</div>
                                        <div class="election-state-copy">{{ $isClosed ? 'This election is no longer accepting votes.' : ($alreadyVoted ? 'Your vote is already submitted for this election.' : 'Open the ballot and complete each position to continue.') }}</div>
                                    </div>

                                    @if ($alreadyVoted && isset($userVotes[$election->id]))
                                        <div>
                                            <button class="btn btn-sm btn-outline-primary w-100" type="button" data-bs-toggle="collapse" data-bs-target="#votes-{{ $election->id }}" aria-expanded="false"><i class="bi bi-eye me-1" aria-hidden="true"></i> View your votes</button>
                                            <div class="collapse" id="votes-{{ $election->id }}">
                                                <div class="election-votes-panel">
                                                    @foreach ($userVotes[$election->id] as $vote)
                                                        <div class="vote-row"><div class="vote-position">{{ $vote['position'] }}</div>@if ($vote['is_abstain']) Abstained @else {{ $vote['candidates']->pluck('name')->join(', ') }} @endif</div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    @if ($isClosed)
                                        <button class="btn btn-outline-secondary" type="button" disabled>Closed</button>
                                    @elseif ($alreadyVoted)
                                        <button class="btn btn-outline-secondary" type="button" disabled>Already voted</button>
                                    @else
                                        <a class="btn btn-primary" href="{{ route('elections.show', $election) }}">Vote now <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i></a>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <section class="elections-empty" aria-live="polite">
                    <div class="elections-empty-icon"><i class="bi bi-inboxes" aria-hidden="true"></i></div>
                    <h2>No elections available</h2>
                    <p>Once an election is published and opened for voters, it will appear here.</p>
                </section>
            @endif
        </div>
    </main>
</x-app-layout>
