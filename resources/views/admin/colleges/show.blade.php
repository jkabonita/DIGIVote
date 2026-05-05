@php($title = 'College')

<x-admin.layout :title="$title">
    <x-slot name="subtitle">
        College details used across enrollment lists and representative filtering.
    </x-slot>

    <x-slot name="toolbar">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <span class="digivo-admin-chip">
                <i class="bi bi-hash"></i>
                <span>ID {{ $college->id }}</span>
                <button class="btn btn-sm btn-outline-secondary ms-2" type="button" data-copy="{{ $college->id }}">Copy</button>
            </span>
        </div>
    </x-slot>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card digivo-admin-card">
                <div class="card-body p-4">
                    <div class="digivo-admin-section-title mb-3">
                        <div class="fw-semibold">College</div>
                        <div class="text-muted small">Name displayed in admin and voter filtering.</div>
                    </div>

                    <div class="text-muted small">Name</div>
                    <div class="fw-semibold fs-5">{{ $college->name }}</div>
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
                        <a class="btn btn-outline-primary" href="{{ route('admin.colleges.edit', $college) }}">
                            <i class="bi bi-pencil-square me-1"></i>Edit
                        </a>
                        <a class="btn btn-outline-secondary" href="{{ route('admin.colleges.index') }}">
                            <i class="bi bi-arrow-left me-1"></i>Back
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin.layout>

