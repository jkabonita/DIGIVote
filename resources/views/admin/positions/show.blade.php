@php($title = 'Position')

<x-admin.layout :title="$title">
    <x-slot name="subtitle">
        View position details and its election assignment.
    </x-slot>

    <x-slot name="toolbar">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <span class="digivo-admin-chip">
                <i class="bi bi-hash"></i>
                <span>ID {{ $position->id }}</span>
                <button class="btn btn-sm btn-outline-secondary ms-2" type="button" data-copy="{{ $position->id }}">Copy</button>
            </span>
            @if ($position->college?->name)
                <span class="digivo-admin-chip">
                    <i class="bi bi-building"></i>
                    <span>{{ $position->college?->name }}</span>
                </span>
            @endif
        </div>
    </x-slot>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card digivo-admin-card">
                <div class="card-body p-4">
                    <div class="digivo-admin-section-title mb-3">
                        <div class="fw-semibold">Position details</div>
                        <div class="text-muted small">Displayed on the ballot page.</div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="text-muted small">Title</div>
                            <div class="fw-semibold">{{ $position->title }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-muted small">Election</div>
                            <div class="fw-semibold">{{ $position->election?->title ?? '—' }}</div>
                        </div>
                        <div class="col-12">
                            <div class="text-muted small">Description</div>
                            <div>{{ $position->description ?: '—' }}</div>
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
                        <a class="btn btn-outline-primary" href="{{ route('admin.positions.edit', $position) }}">
                            <i class="bi bi-pencil-square me-1"></i>Edit
                        </a>
                        <a class="btn btn-outline-secondary" href="{{ route('admin.positions.index') }}">
                            <i class="bi bi-arrow-left me-1"></i>Back
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin.layout>

