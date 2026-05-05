@php($title = 'Candidates')

<x-admin.layout :title="$title">
    <x-slot name="actions">
        <a class="btn btn-sm btn-primary" href="{{ route('admin.candidates.create') }}">
            <i class="bi bi-plus-lg me-1"></i>New
        </a>
    </x-slot>

    <x-slot name="subtitle">
        Create and manage candidates, photos, and placement per position.
    </x-slot>

    <x-slot name="toolbar">
        <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between">
            <div class="digivo-admin-search">
                <i class="bi bi-search"></i>
                <input class="form-control form-control-sm" type="search" placeholder="Search candidates…" data-table-filter="#adminCandidatesTable">
            </div>
            <div class="text-muted small">{{ $candidates->total() }} total</div>
        </div>
    </x-slot>

    <div class="card digivo-admin-card">
        <div class="table-responsive">
            <table class="table table-hover mb-0 digivo-admin-table" id="adminCandidatesTable">
                <thead>
                    <tr>
                        <th style="width: 84px;">ID</th>
                        <th>Candidate</th>
                        <th>Election</th>
                        <th>Position</th>
                        <th style="width: 180px;">Party List</th>
                        <th style="width: 180px;">College</th>
                        <th class="text-end" style="width: 260px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($candidates as $c)
                        <tr>
                            <td class="text-muted">{{ $c->id }}</td>
                            <td>
                                <div class="fw-semibold">{{ $c->name }}</div>
                                <div class="text-muted small">
                                    @if ($c->image_path)
                                        <i class="bi bi-image me-1"></i>Has photo
                                    @else
                                        <i class="bi bi-image-alt me-1"></i>No photo
                                    @endif
                                </div>
                            </td>
                            <td>{{ $c->position?->election?->title ?? '—' }}</td>
                            <td>{{ $c->position?->title ?? '—' }}</td>
                            <td>{{ $c->partyList?->name ?? 'Independent' }}</td>
                            <td>{{ $c->college?->name ?? '—' }}</td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.candidates.show', $c) }}">
                                    <i class="bi bi-eye me-1"></i>View
                                </a>
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.candidates.edit', $c) }}">
                                    <i class="bi bi-pencil-square me-1"></i>Edit
                                </a>
                                <form class="d-inline" method="POST" action="{{ route('admin.candidates.destroy', $c) }}"
                                      data-secure-confirm
                                      data-secure-title="Delete candidate"
                                      data-secure-message="Enter your admin password or killcode to delete this candidate."
                                      data-secure-target="killcode">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="killcode" value="">
                                    <button class="btn btn-sm btn-outline-danger" type="submit">
                                        <i class="bi bi-trash3 me-1"></i>Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="digivo-admin-empty">
                                    <div class="digivo-admin-empty-icon"><i class="bi bi-person-badge"></i></div>
                                    <div class="fw-semibold">No candidates yet</div>
                                    <div class="text-muted small">Create candidates after adding positions.</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $candidates->links() }}</div>
</x-admin.layout>

