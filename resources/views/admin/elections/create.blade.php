@php($title = 'Create Election')

<x-admin.layout :title="$title">
    <x-slot name="subtitle">
        Create a new election, define its timeline, and optionally publish it right away.
    </x-slot>

    <form method="POST" action="{{ route('admin.elections.store') }}">
        @csrf

        <div class="card digivo-admin-card">
            <div class="card-body p-4">
                <div class="digivo-admin-section-title mb-3">
                    <div class="fw-semibold">Election details</div>
                    <div class="text-muted small">This information appears on the ballot and results pages.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input class="form-control" name="title" value="{{ old('title') }}" maxlength="100" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="description" rows="3">{{ old('description') }}</textarea>
                </div>

                <div class="digivo-admin-section-title mt-4 mb-3">
                    <div class="fw-semibold">Schedule</div>
                    <div class="text-muted small">Voters can only vote when the election is live.</div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Start date</label>
                        <input class="form-control" type="date" name="start_date" value="{{ old('start_date') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">End date</label>
                        <input class="form-control" type="date" name="end_date" value="{{ old('end_date') }}" required>
                    </div>
                </div>

                <div class="form-check mt-4">
                    <input class="form-check-input" type="checkbox" name="publish" value="1" id="publish" {{ old('publish', false) ? 'checked' : '' }}>
                    <label class="form-check-label fw-semibold" for="publish">Publish immediately</label>
                    <div class="form-text">Draft elections are editable. Published elections follow schedule and can be opened/closed from the election page.</div>
                </div>
            </div>
        </div>

        <div class="digivo-admin-sticky-footer mt-3">
            <div class="d-flex flex-wrap gap-2 justify-content-end">
                <a class="btn btn-outline-secondary" href="{{ route('admin.elections.index') }}">Cancel</a>
                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-check2-circle me-1"></i>Create election
                </button>
            </div>
        </div>
    </form>
</x-admin.layout>

