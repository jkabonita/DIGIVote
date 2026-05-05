@php($title = 'User')

<x-admin.layout :title="$title">
    <x-slot name="subtitle">
        User profile, role assignment, and uploaded validated ID images.
    </x-slot>

    <x-slot name="toolbar">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <span class="digivo-admin-chip">
                <i class="bi bi-hash"></i>
                <span>ID {{ $user->id }}</span>
                <button class="btn btn-sm btn-outline-secondary ms-2" type="button" data-copy="{{ $user->id }}">Copy</button>
            </span>
            <span class="digivo-admin-chip">
                <i class="bi bi-envelope"></i>
                <span>{{ $user->email }}</span>
                <button class="btn btn-sm btn-outline-secondary ms-2" type="button" data-copy="{{ $user->email }}">Copy</button>
            </span>
            <span class="badge {{ $user->role === 'admin' ? 'text-bg-primary' : 'text-bg-secondary' }}">{{ $user->role }}</span>
            @if ($user->is_default_admin)
                <span class="digivo-admin-chip">
                    <i class="bi bi-shield-check"></i>
                    <span>Default admin</span>
                </span>
            @endif
        </div>
    </x-slot>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card digivo-admin-card">
                <div class="card-body p-4">
                    <div class="digivo-admin-section-title mb-3">
                        <div class="fw-semibold">Profile</div>
                        <div class="text-muted small">Account identifiers and eligibility metadata.</div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="text-muted small">Username</div>
                            <div class="fw-semibold">{{ $user->username }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-muted small">Full name</div>
                            <div class="fw-semibold">{{ $user->name ?? '—' }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-muted small">Student ID</div>
                            <div class="fw-semibold">{{ $user->student_id ?? '—' }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-muted small">College</div>
                            <div class="fw-semibold">{{ $user->college?->name ?? '—' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card digivo-admin-card mt-4">
                <div class="card-body p-4">
                    <div class="digivo-admin-section-title mb-3">
                        <div class="fw-semibold">Validated ID uploads</div>
                        <div class="text-muted small">Submitted by the student during registration.</div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="text-muted small mb-2">Front</div>
                            @if ($user->validated_id_front_path)
                                <div class="d-flex align-items-center gap-3 flex-wrap">
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ asset('storage/' . $user->validated_id_front_path) }}" target="_blank" rel="noopener">
                                        <i class="bi bi-box-arrow-up-right me-1"></i>View / Download
                                    </a>
                                </div>
                            @else
                                <div class="text-muted">—</div>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <div class="text-muted small mb-2">Back</div>
                            @if ($user->validated_id_back_path)
                                <div class="d-flex align-items-center gap-3 flex-wrap">
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ asset('storage/' . $user->validated_id_back_path) }}" target="_blank" rel="noopener">
                                        <i class="bi bi-box-arrow-up-right me-1"></i>View / Download
                                    </a>
                                </div>
                            @else
                                <div class="text-muted">—</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            @if ($votes->isNotEmpty())
                <div class="card digivo-admin-card mt-4">
                    <div class="card-body p-4">
                        <div class="digivo-admin-section-title mb-3">
                            <div class="fw-semibold">Voting History</div>
                            <div class="text-muted small">All votes cast by this user across elections.</div>
                        </div>

                        @foreach ($votes as $electionId => $electionVotes)
                            @php($election = $electionVotes->first()->election)
                            <div class="mb-4 @if(!$loop->last) pb-4 border-bottom @endif">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <div class="fw-semibold text-primary">{{ $election->title }}</div>
                                        <div class="text-muted small">
                                            <i class="bi bi-calendar3"></i>
                                            Voted on {{ $electionVotes->first()->timestamp->format('M d, Y g:i A') }}
                                        </div>
                                    </div>
                                    <span class="badge text-bg-success">{{ $electionVotes->count() }} votes</span>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-sm table-hover mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Position</th>
                                                <th>Candidate</th>
                                                <th>Party</th>
                                                <th>College</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($electionVotes->sortBy('position.id') as $vote)
                                                <tr>
                                                    <td class="fw-semibold">{{ $vote->position->title }}</td>
                                                    <td>
                                                        @if ($vote->is_abstain)
                                                            <span class="text-muted fst-italic">
                                                                <i class="bi bi-dash-circle"></i> Abstained
                                                            </span>
                                                        @else
                                                            <div class="d-flex align-items-center gap-2">
                                                                @if ($vote->candidate->image_path)
                                                                    <img 
                                                                        src="{{ asset('storage/' . $vote->candidate->image_path) }}" 
                                                                        alt="{{ $vote->candidate->name }}"
                                                                        class="rounded"
                                                                        style="width: 32px; height: 32px; object-fit: cover;"
                                                                        onerror="this.style.display='none'"
                                                                    >
                                                                @endif
                                                                <span>{{ $vote->candidate->name }}</span>
                                                            </div>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if (!$vote->is_abstain && $vote->candidate->partyList)
                                                            {{ $vote->candidate->partyList->name }}
                                                        @else
                                                            <span class="text-muted">—</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if (!$vote->is_abstain && $vote->candidate->college)
                                                            {{ $vote->candidate->college->name }}
                                                        @else
                                                            <span class="text-muted">—</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="card digivo-admin-card">
                <div class="card-body p-4">
                    <div class="digivo-admin-section-title mb-3">
                        <div class="fw-semibold">Actions</div>
                        <div class="text-muted small">Edit or return to the list.</div>
                    </div>

                    <div class="d-grid gap-2">
                        <a class="btn btn-outline-primary" href="{{ route('admin.users.edit', $user) }}">
                            <i class="bi bi-pencil-square me-1"></i>Edit
                        </a>
                        <a class="btn btn-outline-secondary" href="{{ route('admin.users.index') }}">
                            <i class="bi bi-arrow-left me-1"></i>Back
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin.layout>

