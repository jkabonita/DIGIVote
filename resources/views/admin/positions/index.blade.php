@php($title = 'Positions')

<x-admin.layout :title="$title">
    <x-slot name="actions">
        <a class="btn btn-sm btn-primary" href="{{ route('admin.positions.create') }}">
            <i class="bi bi-plus-lg me-1"></i>New
        </a>
    </x-slot>

    <x-slot name="subtitle">
        Maintain positions per election (including college-specific representative roles).
    </x-slot>

    <x-slot name="toolbar">
        <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between">
            <div class="digivo-admin-search">
                <i class="bi bi-search"></i>
                <input class="form-control form-control-sm" type="search" placeholder="Search positions…" data-table-filter="#adminPositionsTable">
            </div>
            <div class="text-muted small">{{ $positions->total() }} total</div>
        </div>
    </x-slot>

    <div class="card digivo-admin-card">
        <div class="table-responsive">
            <table class="table table-hover mb-0 digivo-admin-table" id="adminPositionsTable">
                <thead>
                    <tr>
                        <th style="width: 84px;">ID</th>
                        <th>Position</th>
                        <th>Election</th>
                        <th class="text-end" style="width: 260px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($positions as $position)
                        <tr>
                            <td class="text-muted">{{ $position->id }}</td>
                            <td>
                                <div class="fw-semibold">{{ $position->title }}</div>
                                @if ($position->college?->name)
                                    <div class="text-muted small">College: {{ $position->college?->name }}</div>
                                @endif
                            </td>
                            <td>{{ $position->election?->title ?? '—' }}</td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.positions.show', $position) }}">
                                    <i class="bi bi-eye me-1"></i>View
                                </a>
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.positions.edit', $position) }}">
                                    <i class="bi bi-pencil-square me-1"></i>Edit
                                </a>
                                <form class="d-inline" method="POST" action="{{ route('admin.positions.destroy', $position) }}"
                                      data-secure-confirm
                                      data-secure-title="Delete position"
                                      data-secure-message="Enter your admin password or killcode to delete this position."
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
                            <td colspan="4">
                                <div class="digivo-admin-empty">
                                    <div class="digivo-admin-empty-icon"><i class="bi bi-diagram-3"></i></div>
                                    <div class="fw-semibold">No positions yet</div>
                                    <div class="text-muted small">Create positions under an election to start adding candidates.</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $positions->links() }}
    </div>
</x-admin.layout>

