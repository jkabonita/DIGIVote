@php($title = 'Edit Position')

<x-admin.layout :title="$title">
    <x-slot name="subtitle">
        Update the position and (optionally) its college restriction.
    </x-slot>

    <form method="POST" action="{{ route('admin.positions.update', $position) }}">
        @csrf
        @method('PUT')

        <div class="card digivo-admin-card">
            <div class="card-body p-4">
                <div class="digivo-admin-section-title mb-3">
                    <div class="fw-semibold">Position details</div>
                    <div class="text-muted small">Changes affect what appears on the ballot.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Election</label>
                    <select class="form-select" name="election_id" required>
                        <option value="">Select an election</option>
                        @foreach ($elections as $election)
                            <option value="{{ $election->id }}" {{ (string)old('election_id', $position->election_id) === (string)$election->id ? 'selected' : '' }}>
                                {{ $election->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input class="form-control" name="title" value="{{ old('title', $position->title) }}" maxlength="100" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="description" rows="3">{{ old('description', $position->description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Maximum Selections</label>
                    <input type="number" class="form-control" name="max_selections" value="{{ old('max_selections', $position->max_selections ?? 1) }}" min="1" max="10" required>
                    <div class="form-text">Number of candidates voters can select for this position (e.g., 2 for P.R.O., 1 for President).</div>
                </div>

                <div class="digivo-admin-section-title mt-4 mb-3">
                    <div class="fw-semibold">Representative filtering</div>
                    <div class="text-muted small">Optional college restriction for representative roles.</div>
                </div>

                <div class="mb-0">
                    <label class="form-label">College (for Representative positions)</label>
                    <select class="form-select" name="college_id">
                        <option value="">All colleges (no restriction)</option>
                        @foreach ($colleges as $college)
                            <option value="{{ $college->id }}" {{ (string)old('college_id', $position->college_id) === (string)$college->id ? 'selected' : '' }}>
                                {{ $college->name }}
                            </option>
                        @endforeach
                    </select>
                    <div class="form-text">If this position is a representative role, set a college to show it only to voters from that college.</div>
                </div>
            </div>
        </div>

        <div class="digivo-admin-sticky-footer mt-3">
            <div class="d-flex flex-wrap gap-2 justify-content-end">
                <a class="btn btn-outline-secondary" href="{{ route('admin.positions.index') }}">Cancel</a>
                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-check2-circle me-1"></i>Save changes
                </button>
            </div>
        </div>
    </form>
</x-admin.layout>

