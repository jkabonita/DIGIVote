@php($title = 'Create Platform')

<x-admin.layout :title="$title">
    <x-slot name="subtitle">
        Add a platform entry under a party list.
    </x-slot>

    <form method="POST" action="{{ route('admin.platforms.store') }}">
        @csrf

        <div class="card digivo-admin-card">
            <div class="card-body p-4">
                <div class="digivo-admin-section-title mb-3">
                    <div class="fw-semibold">Platform details</div>
                    <div class="text-muted small">Shown under the party list platform section.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Party List</label>
                    <select class="form-select" name="party_list_id" required>
                        <option value="">Select a party list</option>
                        @foreach ($partyLists as $p)
                            <option value="{{ $p->id }}" {{ (string)old('party_list_id') === (string)$p->id ? 'selected' : '' }}>
                                {{ $p->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input class="form-control" name="title" value="{{ old('title') }}" maxlength="200" required>
                </div>

                <div class="mb-0">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="description" rows="3">{{ old('description') }}</textarea>
                </div>
            </div>
        </div>

        <div class="digivo-admin-sticky-footer mt-3">
            <div class="d-flex flex-wrap gap-2 justify-content-end">
                <a class="btn btn-outline-secondary" href="{{ route('admin.platforms.index') }}">Cancel</a>
                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-check2-circle me-1"></i>Create platform
                </button>
            </div>
        </div>
    </form>
</x-admin.layout>

