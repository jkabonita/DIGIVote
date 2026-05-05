@php($title = 'Create Candidate')

<x-admin.layout :title="$title">
    <x-slot name="subtitle">
        Add a candidate under a position. Representative positions enforce college matching.
    </x-slot>

    <form method="POST" action="{{ route('admin.candidates.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="card digivo-admin-card">
            <div class="card-body p-4">
                <div class="digivo-admin-section-title mb-3">
                    <div class="fw-semibold">Candidate details</div>
                    <div class="text-muted small">Name, description, and photo shown on ballots and results.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input class="form-control" name="name" value="{{ old('name') }}" maxlength="100" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="description" rows="3">{{ old('description') }}</textarea>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Position</label>
                        <select class="form-select" name="position_id" required>
                            <option value="">Select a position</option>
                            @foreach ($positions as $p)
                                <option value="{{ $p->id }}" {{ (string)old('position_id') === (string)$p->id ? 'selected' : '' }}>
                                    {{ $p->title }} ({{ $p->election?->title }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Party List (optional)</label>
                        <select class="form-select" name="party_list_id">
                            <option value="">Independent</option>
                            @foreach ($partyLists as $pl)
                                <option value="{{ $pl->id }}" {{ (string)old('party_list_id') === (string)$pl->id ? 'selected' : '' }}>
                                    {{ $pl->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mt-3">
                    <label class="form-label">College (optional; required for representative positions)</label>
                    <select class="form-select" name="college_id">
                        <option value="">—</option>
                        @foreach ($colleges as $c)
                            <option value="{{ $c->id }}" {{ (string)old('college_id') === (string)$c->id ? 'selected' : '' }}>
                                {{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="digivo-admin-section-title mt-4 mb-3">
                    <div class="fw-semibold">Media</div>
                    <div class="text-muted small">Optional candidate photo.</div>
                </div>

                <div class="mb-0">
                    <label class="form-label">Image (optional)</label>
                    <input class="form-control" type="file" name="image" accept=".png,.jpg,.jpeg,.gif">
                </div>
            </div>
        </div>

        <div class="digivo-admin-sticky-footer mt-3">
            <div class="d-flex flex-wrap gap-2 justify-content-end">
                <a class="btn btn-outline-secondary" href="{{ route('admin.candidates.index') }}">Cancel</a>
                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-check2-circle me-1"></i>Create candidate
                </button>
            </div>
        </div>
    </form>
</x-admin.layout>

