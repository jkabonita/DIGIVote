@php($title = 'Create Party List')

<x-admin.layout :title="$title">
    <x-slot name="subtitle">
        Create a party list and optionally upload a logo.
    </x-slot>

    <form method="POST" action="{{ route('admin.party-lists.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="card digivo-admin-card">
            <div class="card-body p-4">
                <div class="digivo-admin-section-title mb-3">
                    <div class="fw-semibold">Party list details</div>
                    <div class="text-muted small">Used for grouping candidates and platforms.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input class="form-control" name="name" value="{{ old('name') }}" maxlength="100" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="description" rows="3">{{ old('description') }}</textarea>
                </div>

                <div class="digivo-admin-section-title mt-4 mb-3">
                    <div class="fw-semibold">Media</div>
                    <div class="text-muted small">Optional logo shown in admin and exports.</div>
                </div>

                <div class="mb-0">
                    <label class="form-label">Image (optional)</label>
                    <input class="form-control" type="file" name="image" accept=".png,.jpg,.jpeg,.gif">
                </div>
            </div>
        </div>

        <div class="digivo-admin-sticky-footer mt-3">
            <div class="d-flex flex-wrap gap-2 justify-content-end">
                <a class="btn btn-outline-secondary" href="{{ route('admin.party-lists.index') }}">Cancel</a>
                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-check2-circle me-1"></i>Create party list
                </button>
            </div>
        </div>
    </form>
</x-admin.layout>

