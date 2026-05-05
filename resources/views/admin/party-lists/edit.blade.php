@php($title = 'Edit Party List')

<x-admin.layout :title="$title">
    <x-slot name="subtitle">
        Update party list information and logo.
    </x-slot>

    <form method="POST" action="{{ route('admin.party-lists.update', $partyList) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="card digivo-admin-card">
            <div class="card-body p-4">
                <div class="digivo-admin-section-title mb-3">
                    <div class="fw-semibold">Party list details</div>
                    <div class="text-muted small">Used for grouping candidates and platforms.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input class="form-control" name="name" value="{{ old('name', $partyList->name) }}" maxlength="100" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="description" rows="3">{{ old('description', $partyList->description) }}</textarea>
                </div>

                <div class="digivo-admin-section-title mt-4 mb-3">
                    <div class="fw-semibold">Media</div>
                    <div class="text-muted small">Upload a new logo to replace the current one.</div>
                </div>

                <div class="mb-0">
                    <label class="form-label">Image (optional)</label>
                    <input class="form-control" type="file" name="image" accept=".png,.jpg,.jpeg,.gif">
                    @if ($partyList->image_path)
                        <div class="form-text">
                            Current: <a href="{{ asset('storage/' . $partyList->image_path) }}" target="_blank">view</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="digivo-admin-sticky-footer mt-3">
            <div class="d-flex flex-wrap gap-2 justify-content-end">
                <a class="btn btn-outline-secondary" href="{{ route('admin.party-lists.index') }}">Cancel</a>
                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-check2-circle me-1"></i>Save changes
                </button>
            </div>
        </div>
    </form>
</x-admin.layout>

