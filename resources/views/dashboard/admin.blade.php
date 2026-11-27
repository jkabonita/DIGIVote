<x-admin.layout title="Admin Dashboard" :hideHeader="true">
    @php
        $dashboardElectionTotal = (int) ($stats['total_elections'] ?? 0);
        $dashboardLive = (int) ($stats['live_elections'] ?? 0);
        $dashboardScheduled = (int) ($stats['scheduled_elections'] ?? 0);
        $dashboardClosed = (int) ($stats['closed_elections'] ?? 0);
        $dashboardDraft = max(0, $dashboardElectionTotal - $dashboardLive - $dashboardScheduled - $dashboardClosed);
        $dashboardVoters = (int) ($stats['total_voters'] ?? 0);
        $dashboardVoted = (int) ($stats['voters_who_voted'] ?? 0);
        $dashboardNotVoted = max(0, $dashboardVoters - $dashboardVoted);
        $dashboardTurnout = min(100, max(0, (float) ($stats['turnout'] ?? 0)));
        $dashboardMaxElectionCount = max(1, $dashboardDraft, $dashboardScheduled, $dashboardLive, $dashboardClosed);
    @endphp

    <style>
        .admin-analytics {
            --analytics-ink: #173f38;
            --analytics-muted: #6a7b75;
            --analytics-border: #dfe8e4;
            --analytics-soft: #f5faf8;
            color: var(--analytics-ink);
        }
        .admin-analytics .admin-dashboard-heading {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.25rem;
        }
        .admin-analytics .admin-dashboard-heading h1 {
            margin: 0;
            font-size: 1.65rem;
            font-weight: 800;
        }
        .admin-analytics .admin-dashboard-heading p {
            margin: 0.35rem 0 0;
            color: var(--analytics-muted);
            font-size: 0.9rem;
        }
        .admin-analytics .admin-dashboard-updated {
            color: var(--analytics-muted);
            font-size: 0.78rem;
            white-space: nowrap;
        }
        .admin-analytics .digivo-stat {
            position: relative;
            overflow: hidden;
            border: 1px solid var(--analytics-border);
            border-radius: 10px;
            color: var(--analytics-ink) !important;
            background: #fff !important;
            box-shadow: 0 5px 18px rgba(25, 58, 49, 0.05);
        }
        .admin-analytics .digivo-stat::before {
            position: absolute;
            inset: 0 auto 0 0;
            width: 4px;
            background: #208a73;
            content: '';
        }
        .admin-analytics .digivo-stat.is-info::before { background: #4f7f9b; }
        .admin-analytics .digivo-stat.is-success::before { background: #208a73; }
        .admin-analytics .digivo-stat.is-warning::before { background: #a8741a; }
        .admin-analytics .digivo-stat .opacity-75 {
            color: var(--analytics-muted);
            opacity: 1 !important;
        }
        .admin-analytics .digivo-stat .digivo-icon-circle {
            color: #176f5f;
            background: #eaf5f1;
        }
        .admin-analytics .digivo-stat.is-info .digivo-icon-circle { color: #4f7f9b; background: #eef5f8; }
        .admin-analytics .digivo-stat.is-warning .digivo-icon-circle { color: #a8741a; background: #fff5df; }
        .admin-analytics .admin-analytics-panel {
            height: 100%;
            border: 1px solid var(--analytics-border);
            border-radius: 10px;
            background: #fff;
            box-shadow: 0 5px 18px rgba(25, 58, 49, 0.05);
        }
        .admin-analytics .admin-analytics-panel__header {
            padding: 1rem 1.15rem;
            border-bottom: 1px solid var(--analytics-border);
        }
        .admin-analytics .admin-analytics-panel__body {
            padding: 1.2rem;
        }
        .admin-analytics .admin-analytics-title {
            margin: 0;
            font-size: 0.98rem;
            font-weight: 750;
        }
        .admin-analytics .admin-analytics-subtitle {
            margin-top: 0.25rem;
            color: var(--analytics-muted);
            font-size: 0.78rem;
        }
        .admin-analytics .admin-status-chart {
            display: grid;
            gap: 1rem;
        }
        .admin-analytics .admin-status-row__meta {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 0.4rem;
            font-size: 0.81rem;
        }
        .admin-analytics .admin-status-name {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 650;
        }
        .admin-analytics .admin-status-dot {
            width: 0.58rem;
            height: 0.58rem;
            flex: 0 0 auto;
            border-radius: 50%;
        }
        .admin-analytics .admin-status-track {
            height: 0.52rem;
            overflow: hidden;
            border-radius: 999px;
            background: #edf2ef;
        }
        .admin-analytics .admin-status-fill {
            height: 100%;
            min-width: 0;
            border-radius: inherit;
        }
        .admin-analytics .admin-status-draft { background: #8c9c96; }
        .admin-analytics .admin-status-scheduled { background: #4f7f9b; }
        .admin-analytics .admin-status-live { background: #208a73; }
        .admin-analytics .admin-status-closed { background: #a8741a; }
        .admin-analytics .admin-turnout-layout {
            display: grid;
            grid-template-columns: minmax(130px, 0.8fr) minmax(0, 1fr);
            align-items: center;
            gap: 1.25rem;
        }
        .admin-analytics .admin-turnout-ring {
            position: relative;
            display: grid;
            width: min(100%, 176px);
            aspect-ratio: 1;
            place-items: center;
            margin-inline: auto;
            border-radius: 50%;
            background: conic-gradient(#208a73 {{ $dashboardTurnout }}%, #e9efec 0);
        }
        .admin-analytics .admin-turnout-ring::before {
            position: absolute;
            width: 72%;
            aspect-ratio: 1;
            border-radius: 50%;
            background: #fff;
            content: '';
        }
        .admin-analytics .admin-turnout-ring__label {
            position: relative;
            text-align: center;
        }
        .admin-analytics .admin-turnout-ring__value {
            display: block;
            font-size: 1.8rem;
            font-weight: 800;
            line-height: 1.1;
        }
        .admin-analytics .admin-turnout-ring__caption {
            display: block;
            margin-top: 0.25rem;
            color: var(--analytics-muted);
            font-size: 0.7rem;
            font-weight: 650;
        }
        .admin-analytics .admin-turnout-legend {
            display: grid;
            gap: 0.85rem;
        }
        .admin-analytics .admin-turnout-stat {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 0.75rem;
            padding-bottom: 0.7rem;
            border-bottom: 1px solid #edf2ef;
        }
        .admin-analytics .admin-turnout-stat:last-child {
            padding-bottom: 0;
            border-bottom: 0;
        }
        .admin-analytics .admin-turnout-stat__label {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--analytics-muted);
            font-size: 0.78rem;
        }
        .admin-analytics .admin-turnout-stat__value {
            font-size: 0.9rem;
            font-weight: 750;
            white-space: nowrap;
        }
        .admin-analytics .admin-turnout-key {
            width: 0.58rem;
            height: 0.58rem;
            flex: 0 0 auto;
            border-radius: 50%;
            background: #208a73;
        }
        .admin-analytics .admin-turnout-key.is-pending { background: #dce6e1; }
        .admin-analytics .admin-turnout-note {
            margin-top: 1.1rem;
            padding: 0.7rem 0.8rem;
            border-radius: 6px;
            color: var(--analytics-muted);
            background: var(--analytics-soft);
            font-size: 0.74rem;
        }
        @media (max-width: 767.98px) {
            .admin-analytics .admin-dashboard-heading {
                align-items: flex-start;
                flex-direction: column;
            }
            .admin-analytics .admin-turnout-layout {
                grid-template-columns: 1fr;
            }
            .admin-analytics .admin-turnout-ring {
                width: 150px;
            }
        }
    </style>

    <div class="container-fluid py-4 admin-analytics">
        <div class="admin-dashboard-heading">
            <div>
                <h1>Admin Dashboard</h1>
                <p>Welcome back, {{ Auth::user()->username ?? Auth::user()->email }}. Election operations and voter participation at a glance.</p>
            </div>
            <div class="admin-dashboard-updated"><i class="bi bi-arrow-repeat me-1" aria-hidden="true"></i>Live system totals</div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card text-white digivo-stat is-primary h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="small opacity-75">Upcoming</div>
                                <div class="h2 mt-2 mb-0">{{ $stats['upcoming_elections'] ?? 0 }}</div>
                            </div>
                            <div class="digivo-icon-circle">
                                <i class="bi bi-calendar2-week"></i>
                            </div>
                        </div>
                        <div class="small opacity-75 mt-2">Future elections (published)</div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-white digivo-stat is-info h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="small opacity-75">Scheduled</div>
                                <div class="h2 mt-2 mb-0">{{ $stats['scheduled_elections'] }}</div>
                            </div>
                            <div class="digivo-icon-circle">
                                <i class="bi bi-calendar-event"></i>
                            </div>
                        </div>
                        <div class="small opacity-75 mt-2">Published (not live yet)</div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-white digivo-stat is-success h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="small opacity-75">Live</div>
                                <div class="h2 mt-2 mb-0">{{ $stats['live_elections'] }}</div>
                            </div>
                            <div class="digivo-icon-circle">
                                <i class="bi bi-broadcast"></i>
                            </div>
                        </div>
                        <div class="small opacity-75 mt-2">Voting open now</div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-white digivo-stat is-warning h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="small opacity-75">Turnout</div>
                                <div class="h2 mt-2 mb-0">{{ $stats['turnout'] }}%</div>
                            </div>
                            <div class="digivo-icon-circle">
                                <i class="bi bi-people-fill"></i>
                            </div>
                        </div>
                        <div class="small opacity-75 mt-2">{{ $stats['voters_who_voted'] }} / {{ $stats['total_voters'] }} uploaded voters</div>
                    </div>
                </div>
            </div>
        </div>

        <section class="row g-4 mb-4" aria-label="Election and turnout analytics">
            <div class="col-lg-7">
                <div class="admin-analytics-panel">
                    <div class="admin-analytics-panel__header">
                        <h2 class="admin-analytics-title">Election lifecycle</h2>
                        <div class="admin-analytics-subtitle">Current distribution across {{ $dashboardElectionTotal }} elections</div>
                    </div>
                    <div class="admin-analytics-panel__body">
                        <div class="admin-status-chart" role="img" aria-label="Election lifecycle: {{ $dashboardDraft }} draft, {{ $dashboardScheduled }} scheduled, {{ $dashboardLive }} live, {{ $dashboardClosed }} closed">
                            @foreach ([
                                ['label' => 'Draft', 'value' => $dashboardDraft, 'class' => 'draft'],
                                ['label' => 'Scheduled', 'value' => $dashboardScheduled, 'class' => 'scheduled'],
                                ['label' => 'Live', 'value' => $dashboardLive, 'class' => 'live'],
                                ['label' => 'Closed', 'value' => $dashboardClosed, 'class' => 'closed'],
                            ] as $statusRow)
                                <div class="admin-status-row">
                                    <div class="admin-status-row__meta">
                                        <span class="admin-status-name"><span class="admin-status-dot admin-status-{{ $statusRow['class'] }}" aria-hidden="true"></span>{{ $statusRow['label'] }}</span>
                                        <span class="fw-semibold">{{ $statusRow['value'] }}</span>
                                    </div>
                                    <div class="admin-status-track" aria-hidden="true">
                                        <div class="admin-status-fill admin-status-{{ $statusRow['class'] }}" style="width: {{ min(100, ($statusRow['value'] / $dashboardMaxElectionCount) * 100) }}%;"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="admin-analytics-panel">
                    <div class="admin-analytics-panel__header">
                        <h2 class="admin-analytics-title">Voter turnout</h2>
                        <div class="admin-analytics-subtitle">Participation across uploaded eligible voters</div>
                    </div>
                    <div class="admin-analytics-panel__body">
                        <div class="admin-turnout-layout">
                            <div class="admin-turnout-ring" role="img" aria-label="{{ $dashboardTurnout }} percent voter turnout">
                                <div class="admin-turnout-ring__label">
                                    <span class="admin-turnout-ring__value">{{ number_format($dashboardTurnout, 1) }}%</span>
                                    <span class="admin-turnout-ring__caption">Turnout</span>
                                </div>
                            </div>
                            <div class="admin-turnout-legend">
                                <div class="admin-turnout-stat">
                                    <span class="admin-turnout-stat__label"><span class="admin-turnout-key" aria-hidden="true"></span>Voted</span>
                                    <span class="admin-turnout-stat__value">{{ number_format($dashboardVoted) }}</span>
                                </div>
                                <div class="admin-turnout-stat">
                                    <span class="admin-turnout-stat__label"><span class="admin-turnout-key is-pending" aria-hidden="true"></span>Not yet voted</span>
                                    <span class="admin-turnout-stat__value">{{ number_format($dashboardNotVoted) }}</span>
                                </div>
                                <div class="admin-turnout-stat">
                                    <span class="admin-turnout-stat__label">Eligible voters</span>
                                    <span class="admin-turnout-stat__value">{{ number_format($dashboardVoters) }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="admin-turnout-note">Participation counts use uploaded eligible voters as the denominator.</div>
                    </div>
                </div>
            </div>
        </section>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header text-white digivo-card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="fw-semibold">Recent Elections</div>
                            <a href="{{ route('admin.elections.create') }}" class="btn btn-light btn-sm">Create</a>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        @if ($elections->count())
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="px-4">Title</th>
                                            <th>Status</th>
                                            <th>Start</th>
                                            <th>End</th>
                                            <th class="text-end px-4">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($elections as $election)
                                            @php($st = $election->lifecycle_status)
                                            <tr>
                                                <td class="px-4">{{ $election->title }}</td>
                                                <td>
                                                    @if ($st === \App\Models\Election::STATUS_DRAFT)
                                                        <span class="badge text-bg-secondary">Draft</span>
                                                    @elseif ($st === \App\Models\Election::STATUS_SCHEDULED)
                                                        <span class="badge text-bg-info">Scheduled</span>
                                                    @elseif ($st === \App\Models\Election::STATUS_LIVE)
                                                        <span class="badge text-bg-success">Live</span>
                                                    @else
                                                        <span class="badge text-bg-dark">Closed</span>
                                                    @endif
                                                </td>
                                                <td>{{ optional($election->start_date)->format('Y-m-d') }}</td>
                                                <td>{{ optional($election->end_date)->format('Y-m-d') }}</td>
                                                <td class="text-end px-4">
                                                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.elections.show', $election) }}">Manage</a>
                                                    <a class="btn btn-sm btn-outline-info" href="{{ route('results.show', $election) }}">Results</a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <div class="mb-3" style="font-size: 3rem; opacity: .5;"><i class="bi bi-bar-chart-line"></i></div>
                                <div class="fw-semibold text-primary">No Elections Found</div>
                                <div class="text-muted">Create your first election to get started.</div>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="card shadow-sm mt-4">
                    <div class="card-header text-white digivo-card-header">
                        <div class="fw-semibold">Recent Activity</div>
                    </div>
                    <div class="card-body p-0">
                        @if (!empty($recentActivity) && $recentActivity->count())
                            <div class="list-group list-group-flush">
                                @foreach ($recentActivity as $log)
                                    <div class="list-group-item">
                                        <div class="d-flex justify-content-between gap-3">
                                            <div>
                                                <div class="fw-semibold">{{ $log->action }}</div>
                                                <div class="text-muted small">
                                                    {{ $log->user?->username ?? $log->user?->email ?? '—' }}
                                                    @if ($log->election)
                                                        • {{ $log->election->title }}
                                                    @endif
                                                </div>
                                                @if ($log->details)
                                                    <div class="text-muted small mt-1">{{ \Illuminate\Support\Str::limit($log->details, 120) }}</div>
                                                @endif
                                            </div>
                                            <div class="text-muted small text-nowrap">{{ optional($log->timestamp)->diffForHumans() }}</div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="p-4 text-muted">No recent activity.</div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-header text-white digivo-card-header">
                        <div class="fw-semibold">Quick Actions</div>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ route('elections.index') }}" class="btn btn-success">Go to Voting</a>
                            <a href="{{ route('admin.elections.create') }}" class="btn btn-primary">New Election</a>
                            <a href="{{ route('admin.candidates.index') }}" class="btn btn-outline-primary">Candidates</a>
                            <a href="{{ route('admin.positions.index') }}" class="btn btn-outline-success">Positions</a>
                            <a href="{{ route('admin.party-lists.index') }}" class="btn btn-outline-info">Party Lists</a>
                            <a href="{{ route('admin.colleges.index') }}" class="btn btn-outline-warning">Colleges</a>
                            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Users</a>
                            <a href="{{ route('admin.user-lists.index') }}" class="btn btn-outline-dark">Enrollment Lists</a>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm mt-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div class="text-muted small">Candidates</div>
                            <div class="fw-semibold">{{ $stats['total_candidates'] }}</div>
                        </div>
                        <div class="d-flex justify-content-between mt-2">
                            <div class="text-muted small">Party Lists</div>
                            <div class="fw-semibold">{{ $stats['total_party_lists'] }}</div>
                        </div>
                        <div class="d-flex justify-content-between mt-2">
                            <div class="text-muted small">Admins</div>
                            <div class="fw-semibold">{{ $stats['total_admins'] }}</div>
                        </div>
                        <div class="d-flex justify-content-between mt-2">
                            <div class="text-muted small">All Users</div>
                            <div class="fw-semibold">{{ $stats['total_users'] }}</div>
                        </div>
                        <div class="d-flex justify-content-between mt-2">
                            <div class="text-muted small">Closed Elections</div>
                            <div class="fw-semibold">{{ $stats['closed_elections'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin.layout>
