@php($title = 'Create College')

<x-admin.layout :title="$title">
    <x-slot name="subtitle">
        Add a college for enrollment list grouping and representative filtering.
    </x-slot>

    <form method="POST" action="{{ route('admin.colleges.store') }}">
        @csrf

        <div class="card digivo-admin-card">
            <div class="card-body p-4">
                <div class="digivo-admin-section-title mb-3">
                    <div class="fw-semibold">College details</div>
                    <div class="text-muted small">Used throughout elections and enrollment lists.</div>
                </div>

                <div class="mb-0">
                    <label class="form-label">Name</label>
                    <input class="form-control" name="name" value="{{ old('name') }}" maxlength="100" required>
                </div>
            </div>
        </div>

        <div class="digivo-admin-sticky-footer mt-3">
            <div class="d-flex flex-wrap gap-2 justify-content-end">
                <a class="btn btn-outline-secondary" href="{{ route('admin.colleges.index') }}">Cancel</a>
                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-check2-circle me-1"></i>Create college
                </button>
            </div>
        </div>
    </form>
</x-admin.layout>

