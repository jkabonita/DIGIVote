@php($title = 'Platforms')

<x-admin.layout :title="$title">
    <x-slot name="actions">
        <a class="btn btn-sm btn-primary" href="{{ route('admin.platforms.create') }}">
            <i class="bi bi-plus-lg me-1"></i>New
        </a>
    </x-slot>

    <x-slot name="subtitle">
        Maintain party list platforms and key points.
    </x-slot>

    <x-slot name="toolbar">
        <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between">
            <div class="digivo-admin-search">
                <i class="bi bi-search"></i>
                <input class="form-control form-control-sm" type="search" placeholder="Search platforms…" data-table-filter="#adminPlatformsTable">
            </div>
            <div class="text-muted small">{{ $platforms->total() }} total</div>
        </div>
    </x-slot>

    <div class="card digivo-admin-card">
        <div class="table-responsive">
            <table class="table table-hover mb-0 digivo-admin-table" id="adminPlatformsTable">
                <thead>
                    <tr>
                        <th style="width: 84px;">ID</th>
                        <th style="width: 220px;">Party List</th>
                        <th>Title</th>
                        <th class="text-end" style="width: 260px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($platforms as $platform)
                        <tr>
                            <td class="text-muted">{{ $platform->id }}</td>
                            <td>{{ $platform->partyList?->name ?? '—' }}</td>
                            <td class="fw-semibold">{{ $platform->title }}</td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.platforms.show', $platform) }}">
                                    <i class="bi bi-eye me-1"></i>View
                                </a>
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.platforms.edit', $platform) }}">
                                    <i class="bi bi-pencil-square me-1"></i>Edit
                                </a>
                                <form class="d-inline" method="POST" action="{{ route('admin.platforms.destroy', $platform) }}"
                                      data-secure-confirm
                                      data-secure-title="Delete platform"
                                      data-secure-message="Enter your admin password or killcode to delete this platform."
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
                                    <div class="digivo-admin-empty-icon"><i class="bi bi-card-text"></i></div>
                                    <div class="fw-semibold">No platforms yet</div>
                                    <div class="text-muted small">Create platforms to show party list objectives.</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $platforms->links() }}</div>
</x-admin.layout>

