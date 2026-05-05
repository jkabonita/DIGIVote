@php($title = 'Admin Dashboard')
<x-admin.layout :title="$title" :hideHeader="true">
    <div class="container-fluid py-4">
        <div class="row mb-4">
            <div class="col-12">
                <div class="card text-white digivo-hero">
                    <div class="card-body py-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h1 class="h3 mb-2 digivo-hero-title">Admin Dashboard</h1>
                                <p class="mb-0 opacity-75">Welcome back, {{ Auth::user()->username ?? Auth::user()->email }}! Here's what's happening in your system.</p>
                            </div>
                            <i class="bi bi-graph-up opacity-50" style="font-size: 2.5rem; line-height: 1;"></i>
                        </div>
                    </div>
                </div>
            </div>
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
