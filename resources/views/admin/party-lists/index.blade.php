@php($title = 'Party Lists')

<x-admin.layout :title="$title">
    <x-slot name="actions">
        <a class="btn btn-sm btn-primary" href="{{ route('admin.party-lists.create') }}">
            <i class="bi bi-plus-lg me-1"></i>New
        </a>
    </x-slot>

    <x-slot name="subtitle">
        Maintain party list profiles and logos.
    </x-slot>

    <x-slot name="toolbar">
        <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between">
            <div class="digivo-admin-search">
                <i class="bi bi-search"></i>
                <input class="form-control form-control-sm" type="search" placeholder="Search party lists…" data-table-filter="#adminPartyListsTable">
            </div>
            <div class="text-muted small">{{ $partyLists->total() }} total</div>
        </div>
    </x-slot>

    <div class="card digivo-admin-card">
        <div class="table-responsive">
            <table class="table table-hover mb-0 digivo-admin-table" id="adminPartyListsTable">
                <thead>
                    <tr>
                        <th style="width: 84px;">ID</th>
                        <th>Party list</th>
                        <th style="width: 160px;">Logo</th>
                        <th class="text-end" style="width: 260px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($partyLists as $p)
                        <tr>
                            <td class="text-muted">{{ $p->id }}</td>
                            <td class="fw-semibold">{{ $p->name }}</td>
                            <td>
                                @if ($p->image_path)
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ asset('storage/' . $p->image_path) }}" target="_blank">
                                        <i class="bi bi-image me-1"></i>View
                                    </a>
                                @else
                                    —
                                @endif
                            </td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.party-lists.show', $p) }}">
                                    <i class="bi bi-eye me-1"></i>View
                                </a>
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.party-lists.edit', $p) }}">
                                    <i class="bi bi-pencil-square me-1"></i>Edit
                                </a>
                                <form class="d-inline" method="POST" action="{{ route('admin.party-lists.destroy', $p) }}"
                                      data-secure-confirm
                                      data-secure-title="Delete party list"
                                      data-secure-message="Enter your admin password or killcode to delete this party list."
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
                                    <div class="digivo-admin-empty-icon"><i class="bi bi-flag"></i></div>
                                    <div class="fw-semibold">No party lists yet</div>
                                    <div class="text-muted small">Create a party list to group candidates and platforms.</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $partyLists->links() }}</div>
</x-admin.layout>

