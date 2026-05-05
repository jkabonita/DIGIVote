@php
    $title = 'Election';
@endphp

<x-admin.layout :title="$title">
    @php($st = $election->lifecycle_status)

    <x-slot name="subtitle">
        Configure publishing, voting state, and management actions for this election.
    </x-slot>

    <x-slot name="toolbar">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <span class="digivo-admin-chip">
                <i class="bi bi-hash"></i>
                <span>ID {{ $election->id }}</span>
                <button class="btn btn-sm btn-outline-secondary ms-2" type="button" data-copy="{{ $election->id }}">Copy</button>
            </span>

            @if ($st === \App\Models\Election::STATUS_DRAFT)
                <span class="badge text-bg-secondary">Draft</span>
            @elseif ($st === \App\Models\Election::STATUS_SCHEDULED)
                <span class="badge text-bg-info">Scheduled</span>
            @elseif ($st === \App\Models\Election::STATUS_LIVE)
                <span class="badge text-bg-success">Live</span>
            @else
                <span class="badge text-bg-dark">Closed</span>
            @endif

            @if ($election->published_at)
                <span class="digivo-admin-chip">
                    <i class="bi bi-megaphone"></i>
                    <span>Published {{ $election->published_at->diffForHumans() }}</span>
                </span>
            @else
                <span class="digivo-admin-chip">
                    <i class="bi bi-megaphone"></i>
                    <span>Not published</span>
                </span>
            @endif

            @if (!$election->isEditable())
                <span class="digivo-admin-chip">
                    <i class="bi bi-lock"></i>
                    <span>Editing locked</span>
                </span>
            @endif
        </div>
    </x-slot>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card digivo-admin-card">
                <div class="card-body p-4">
                    <div class="digivo-admin-section-title mb-3">
                        <div class="fw-semibold">Election details</div>
                        <div class="text-muted small">Displayed to voters on the ballot page.</div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="text-muted small">Title</div>
                            <div class="fw-semibold">{{ $election->title }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-muted small">Voting</div>
                            <div class="fw-semibold">{{ $election->is_active ? 'Active (open)' : 'Inactive (closed)' }}</div>
                        </div>
                        <div class="col-12">
                            <div class="text-muted small">Description</div>
                            <div>{{ $election->description ?: '—' }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-muted small">Start</div>
                            <div class="fw-semibold">{{ optional($election->start_date)->toDayDateTimeString() ?: '—' }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-muted small">End</div>
                            <div class="fw-semibold">{{ optional($election->end_date)->toDayDateTimeString() ?: '—' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            @if ($election->lifecycle_status === \App\Models\Election::STATUS_CLOSED)
                <div class="card digivo-admin-card mt-4">
                    <div class="card-body p-4">
                        <div class="digivo-admin-section-title mb-3">
                            <div class="fw-semibold">Extend voting duration</div>
                            <div class="text-muted small">This moves the election out of Closed once extended.</div>
                        </div>

                        <form method="POST" action="{{ route('admin.elections.extend', $election) }}" class="row g-3 align-items-end">
                            @csrf
                            <div class="col-md-4">
                                <label class="form-label">New end date</label>
                                <input class="form-control" type="date" name="end_date" value="{{ old('end_date', now()->format('Y-m-d')) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Reason (required)</label>
                                <input class="form-control" name="reason" value="{{ old('reason') }}" maxlength="500" required>
                            </div>
                            <div class="col-md-2 d-grid">
                                <button class="btn btn-warning" type="submit" onclick="return confirm('Extend this election end date? This will move it out of Closed state.');">
                                    Extend
                                </button>
                            </div>
                            <div class="text-muted small">After extending, you can click <span class="fw-semibold">Open now</span> to resume voting.</div>
                        </form>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="card digivo-admin-card">
                <div class="card-body p-4">
                    <div class="digivo-admin-section-title mb-3">
                        <div class="fw-semibold">Actions</div>
                        <div class="text-muted small">Sensitive actions may require killcode.</div>
                    </div>

                    <div class="d-grid gap-2">
                        @if ($election->lifecycle_status === \App\Models\Election::STATUS_DRAFT)
                            <form method="POST" action="{{ route('admin.elections.publish', $election) }}">
                                @csrf
                                <button class="btn btn-primary w-100" type="submit" onclick="return confirm('Publish this election? It will become locked for editing.');">
                                    <i class="bi bi-megaphone me-1"></i>Publish
                                </button>
                            </form>
                        @elseif ($election->published_at)
                            <form method="POST" action="{{ route('admin.elections.unlock', $election) }}"
                                  data-secure-confirm
                                  data-secure-title="Unlock election"
                                  data-secure-message="Enter your admin password or killcode to unlock this election."
                                  data-secure-target="killcode">
                                @csrf
                                <input type="hidden" name="killcode" value="">
                                <button class="btn btn-outline-warning w-100" type="submit">
                                    <i class="bi bi-unlock me-1"></i>Unlock
                                </button>
                            </form>
                        @endif

                        @if ($election->lifecycle_status !== \App\Models\Election::STATUS_CLOSED)
                            @if ($election->is_active)
                                <form method="POST" action="{{ route('admin.elections.close', $election) }}">
                                    @csrf
                                    <button class="btn btn-outline-danger w-100" type="submit" onclick="return confirm('Close this election now? Voting will stop immediately.');">
                                        <i class="bi bi-stop-circle me-1"></i>Close
                                    </button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('admin.elections.open', $election) }}">
                                    @csrf
                                    <button class="btn btn-outline-success w-100" type="submit" onclick="return confirm('Open this election now? Voting will start immediately.');">
                                        <i class="bi bi-broadcast me-1"></i>Open now
                                    </button>
                                </form>
                            @endif
                        @else
                            <button class="btn btn-outline-dark w-100" type="button" disabled>
                                <i class="bi bi-check2-circle me-1"></i>Closed
                            </button>
                        @endif

                        @if ($election->isEditable())
                            <a class="btn btn-outline-primary w-100" href="{{ route('admin.elections.edit', $election) }}">
                                <i class="bi bi-pencil-square me-1"></i>Edit election
                            </a>
                        @else
                            <button class="btn btn-outline-secondary w-100" type="button" disabled>
                                <i class="bi bi-lock me-1"></i>Editing locked
                            </button>
                        @endif

                        <a class="btn btn-outline-secondary w-100" href="{{ route('admin.elections.index') }}">
                            <i class="bi bi-arrow-left me-1"></i>Back
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin.layout>

