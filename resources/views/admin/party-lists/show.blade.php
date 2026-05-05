@php($title = 'Party List')

<x-admin.layout :title="$title">
    <x-slot name="subtitle">
        Party list profile, logo, and related platform entries.
    </x-slot>

    <x-slot name="toolbar">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <span class="digivo-admin-chip">
                <i class="bi bi-hash"></i>
                <span>ID {{ $partyList->id }}</span>
                <button class="btn btn-sm btn-outline-secondary ms-2" type="button" data-copy="{{ $partyList->id }}">Copy</button>
            </span>
            <span class="digivo-admin-chip">
                <i class="bi bi-list-check"></i>
                <span>{{ $partyList->platforms->count() }} platform{{ $partyList->platforms->count() === 1 ? '' : 's' }}</span>
            </span>
        </div>
    </x-slot>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card digivo-admin-card mb-4">
                <div class="card-body p-4">
                    <div class="digivo-admin-section-title mb-3">
                        <div class="fw-semibold">Party list details</div>
                        <div class="text-muted small">Displayed alongside candidates and platforms.</div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-7">
                            <div class="text-muted small">Name</div>
                            <div class="fw-semibold fs-5">{{ $partyList->name }}</div>

                            <div class="text-muted small mt-3">Description</div>
                            <div>{{ $partyList->description ?: '—' }}</div>
                        </div>
                        <div class="col-md-5">
                            <div class="text-muted small mb-2">Logo</div>
                            @if ($partyList->image_path)
                                <div class="d-flex align-items-center gap-3 flex-wrap">
                                    <img src="{{ asset('storage/' . $partyList->image_path) }}" alt="{{ $partyList->name }}" class="rounded-3 border" style="width: 84px; height: 84px; object-fit: cover;">
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ asset('storage/' . $partyList->image_path) }}" target="_blank" rel="noopener">
                                        <i class="bi bi-box-arrow-up-right me-1"></i>Open
                                    </a>
                                </div>
                            @else
                                <div class="text-muted">—</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="card digivo-admin-card">
                <div class="card-body p-4">
                    <div class="digivo-admin-section-title mb-3">
                        <div class="fw-semibold">Platforms</div>
                        <div class="text-muted small">Objectives currently attached to this party list.</div>
                    </div>

                    @if ($partyList->platforms->isEmpty())
                        <div class="text-muted">None</div>
                    @else
                        <ul class="list-group list-group-flush">
                            @foreach ($partyList->platforms as $pl)
                                <li class="list-group-item px-0">
                                    <div class="fw-semibold">{{ $pl->title }}</div>
                                    <div class="text-muted small">{{ $pl->description ?: 'No description' }}</div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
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
                        <a class="btn btn-outline-primary" href="{{ route('admin.party-lists.edit', $partyList) }}">
                            <i class="bi bi-pencil-square me-1"></i>Edit
                        </a>
                        <a class="btn btn-outline-secondary" href="{{ route('admin.party-lists.index') }}">
                            <i class="bi bi-arrow-left me-1"></i>Back
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin.layout>

