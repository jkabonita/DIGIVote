@php($title = 'Edit College')

<x-admin.layout :title="$title">
    <x-slot name="subtitle">
        Update the college name used across the system.
    </x-slot>

    <form method="POST" action="{{ route('admin.colleges.update', $college) }}">
        @csrf
        @method('PUT')

        <div class="card digivo-admin-card">
            <div class="card-body p-4">
                <div class="digivo-admin-section-title mb-3">
                    <div class="fw-semibold">College details</div>
                    <div class="text-muted small">Changes reflect in enrollment lists and representative filtering.</div>
                </div>

                <div class="mb-0">
                    <label class="form-label">Name</label>
                    <input class="form-control" name="name" value="{{ old('name', $college->name) }}" maxlength="100" required>
                </div>
            </div>
        </div>

        <div class="digivo-admin-sticky-footer mt-3">
            <div class="d-flex flex-wrap gap-2 justify-content-end">
                <a class="btn btn-outline-secondary" href="{{ route('admin.colleges.index') }}">Cancel</a>
                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-check2-circle me-1"></i>Save changes
                </button>
            </div>
        </div>
    </form>
</x-admin.layout>

