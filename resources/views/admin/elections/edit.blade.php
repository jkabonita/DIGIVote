@php($title = 'Edit Election')

<x-admin.layout :title="$title">
    <x-slot name="subtitle">
        Update election details and schedule. Published/locked elections may be restricted.
    </x-slot>

    <form method="POST" action="{{ route('admin.elections.update', $election) }}">
        @csrf
        @method('PUT')

        <div class="card digivo-admin-card">
            <div class="card-body p-4">
                <div class="digivo-admin-section-title mb-3">
                    <div class="fw-semibold">Election details</div>
                    <div class="text-muted small">Changes may be limited if the election is locked.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input class="form-control" name="title" value="{{ old('title', $election->title) }}" maxlength="100" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="description" rows="3">{{ old('description', $election->description) }}</textarea>
                </div>

                <div class="digivo-admin-section-title mt-4 mb-3">
                    <div class="fw-semibold">Schedule</div>
                    <div class="text-muted small">Defines the voting window for voters.</div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Start date</label>
                        <input class="form-control" type="date" name="start_date" value="{{ old('start_date', optional($election->start_date)->format('Y-m-d')) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">End date</label>
                        <input class="form-control" type="date" name="end_date" value="{{ old('end_date', optional($election->end_date)->format('Y-m-d')) }}" required>
                    </div>
                </div>
            </div>
        </div>

        <div class="digivo-admin-sticky-footer mt-3">
            <div class="d-flex flex-wrap gap-2 justify-content-end">
                <a class="btn btn-outline-secondary" href="{{ route('admin.elections.index') }}">Cancel</a>
                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-check2-circle me-1"></i>Save changes
                </button>
            </div>
        </div>
    </form>
</x-admin.layout>

