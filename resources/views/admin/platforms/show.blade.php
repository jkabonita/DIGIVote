@php($title = 'Platform')

<x-admin.layout :title="$title">
    <x-slot name="subtitle">
        View platform title, description, and linked party list.
    </x-slot>

    <x-slot name="toolbar">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <span class="digivo-admin-chip">
                <i class="bi bi-hash"></i>
                <span>ID {{ $platform->id }}</span>
                <button class="btn btn-sm btn-outline-secondary ms-2" type="button" data-copy="{{ $platform->id }}">Copy</button>
            </span>
            @if ($platform->partyList?->name)
                <span class="digivo-admin-chip">
                    <i class="bi bi-flag"></i>
                    <span>{{ $platform->partyList?->name }}</span>
                </span>
            @endif
        </div>
    </x-slot>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card digivo-admin-card">
                <div class="card-body p-4">
                    <div class="digivo-admin-section-title mb-3">
                        <div class="fw-semibold">Platform details</div>
                        <div class="text-muted small">Shown under the associated party list.</div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="text-muted small">Party List</div>
                            <div class="fw-semibold">{{ $platform->partyList?->name ?? '—' }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-muted small">Title</div>
                            <div class="fw-semibold">{{ $platform->title }}</div>
                        </div>
                        <div class="col-12">
                            <div class="text-muted small">Description</div>
                            <div>{{ $platform->description ?: '—' }}</div>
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
                        <a class="btn btn-outline-primary" href="{{ route('admin.platforms.edit', $platform) }}">
                            <i class="bi bi-pencil-square me-1"></i>Edit
                        </a>
                        <a class="btn btn-outline-secondary" href="{{ route('admin.platforms.index') }}">
                            <i class="bi bi-arrow-left me-1"></i>Back
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin.layout>

