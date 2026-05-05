@php($title = 'Candidate')

<x-admin.layout :title="$title">
    <x-slot name="subtitle">
        Candidate profile and placement information.
    </x-slot>

    <x-slot name="toolbar">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <span class="digivo-admin-chip">
                <i class="bi bi-hash"></i>
                <span>ID {{ $candidate->id }}</span>
                <button class="btn btn-sm btn-outline-secondary ms-2" type="button" data-copy="{{ $candidate->id }}">Copy</button>
            </span>
            @if ($candidate->partyList?->name)
                <span class="digivo-admin-chip">
                    <i class="bi bi-flag"></i>
                    <span>{{ $candidate->partyList?->name }}</span>
                </span>
            @endif
            @if ($candidate->college?->name)
                <span class="digivo-admin-chip">
                    <i class="bi bi-building"></i>
                    <span>{{ $candidate->college?->name }}</span>
                </span>
            @endif
        </div>
    </x-slot>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card digivo-admin-card">
                <div class="card-body p-4">
                    <div class="digivo-admin-section-title mb-3">
                        <div class="fw-semibold">Candidate details</div>
                        <div class="text-muted small">Displayed to voters on ballots and results.</div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="text-muted small">Name</div>
                            <div class="fw-semibold">{{ $candidate->name }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-muted small">Party List</div>
                            <div class="fw-semibold">{{ $candidate->partyList?->name ?? 'Independent' }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-muted small">Election</div>
                            <div class="fw-semibold">{{ $candidate->position?->election?->title ?? '—' }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-muted small">Position</div>
                            <div class="fw-semibold">{{ $candidate->position?->title ?? '—' }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-muted small">College</div>
                            <div class="fw-semibold">{{ $candidate->college?->name ?? '—' }}</div>
                        </div>
                        <div class="col-12">
                            <div class="text-muted small">Image</div>
                            @if ($candidate->image_path)
                                <div class="d-flex align-items-center gap-3 flex-wrap">
                                    <img src="{{ asset('storage/' . $candidate->image_path) }}" alt="{{ $candidate->name }}" class="rounded-3 border" style="width: 84px; height: 84px; object-fit: cover;">
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ asset('storage/' . $candidate->image_path) }}" target="_blank" rel="noopener">
                                        <i class="bi bi-box-arrow-up-right me-1"></i>Open image
                                    </a>
                                </div>
                            @else
                                <div class="text-muted">—</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card digivo-admin-card">
                <div class="card-body p-4">
                    <div class="digivo-admin-section-title mb-3">
                        <div class="fw-semibold">Actions</div>
                        <div class="text-muted small">Edit or return to the list.</div>
                    </div>

                    <div class="d-grid gap-2">
                        <a class="btn btn-outline-primary" href="{{ route('admin.candidates.edit', $candidate) }}">
                            <i class="bi bi-pencil-square me-1"></i>Edit
                        </a>
                        <a class="btn btn-outline-secondary" href="{{ route('admin.candidates.index') }}">
                            <i class="bi bi-arrow-left me-1"></i>Back
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin.layout>

