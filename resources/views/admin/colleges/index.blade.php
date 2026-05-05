@php($title = 'Colleges')

<x-admin.layout :title="$title">
    <x-slot name="actions">
        <a class="btn btn-sm btn-primary" href="{{ route('admin.colleges.create') }}">
            <i class="bi bi-plus-lg me-1"></i>New
        </a>
    </x-slot>

    <x-slot name="subtitle">
        Manage colleges used for representative filtering and enrollment lists.
    </x-slot>

    <x-slot name="toolbar">
        <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between">
            <div class="digivo-admin-search">
                <i class="bi bi-search"></i>
                <input class="form-control form-control-sm" type="search" placeholder="Search colleges…" data-table-filter="#adminCollegesTable">
            </div>
            <div class="text-muted small">{{ $colleges->total() }} total</div>
        </div>
    </x-slot>

    <div class="card digivo-admin-card">
        <div class="table-responsive">
            <table class="table table-hover mb-0 digivo-admin-table" id="adminCollegesTable">
                <thead>
                    <tr>
                        <th style="width: 84px;">ID</th>
                        <th>College</th>
                        <th class="text-end" style="width: 260px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($colleges as $college)
                        <tr>
                            <td class="text-muted">{{ $college->id }}</td>
                            <td class="fw-semibold">{{ $college->name }}</td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.colleges.show', $college) }}">
                                    <i class="bi bi-eye me-1"></i>View
                                </a>
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.colleges.edit', $college) }}">
                                    <i class="bi bi-pencil-square me-1"></i>Edit
                                </a>
                                <form class="d-inline" method="POST" action="{{ route('admin.colleges.destroy', $college) }}"
                                      data-secure-confirm
                                      data-secure-title="Delete college"
                                      data-secure-message="Enter your admin password or killcode to delete this college."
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
                            <td colspan="3">
                                <div class="digivo-admin-empty">
                                    <div class="digivo-admin-empty-icon"><i class="bi bi-building"></i></div>
                                    <div class="fw-semibold">No colleges yet</div>
                                    <div class="text-muted small">Add colleges to enable college-specific representative positions.</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $colleges->links() }}</div>
</x-admin.layout>

