@php($title = 'Elections')

<x-admin.layout :title="$title">
    <x-slot name="actions">
        <a class="btn btn-sm btn-primary" href="{{ route('admin.elections.create') }}">
            <i class="bi bi-plus-lg me-1"></i>New
        </a>
    </x-slot>

    <x-slot name="subtitle">
        Manage election lifecycle, publishing, locking, and results.
    </x-slot>

    <x-slot name="toolbar">
        <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between">
            <div class="digivo-admin-search">
                <i class="bi bi-search"></i>
                <input class="form-control form-control-sm" type="search" placeholder="Search elections…" data-table-filter="#adminElectionsTable">
            </div>
            <div class="text-muted small">
                {{ $elections->total() }} total
            </div>
        </div>
    </x-slot>

    <div class="card digivo-admin-card">
        <div class="table-responsive">
            <table class="table table-hover mb-0 digivo-admin-table" id="adminElectionsTable">
                <thead>
                    <tr>
                        <th style="width: 84px;">ID</th>
                        <th>Election</th>
                        <th style="width: 120px;">Start</th>
                        <th style="width: 120px;">End</th>
                        <th style="width: 120px;">Status</th>
                        <th class="text-end" style="width: 280px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($elections as $election)
                        @php($st = $election->lifecycle_status)
                        <tr>
                            <td class="text-muted">{{ $election->id }}</td>
                            <td>
                                <div class="fw-semibold">{{ $election->title }}</div>
                                <div class="text-muted small">
                                    @if ($election->published_at)
                                        Published {{ optional($election->published_at)->diffForHumans() }}
                                    @else
                                        Not published yet
                                    @endif
                                </div>
                            </td>
                            <td>{{ optional($election->start_date)->format('Y-m-d') ?: '—' }}</td>
                            <td>{{ optional($election->end_date)->format('Y-m-d') ?: '—' }}</td>
                            <td>
                                @if ($st === \App\Models\Election::STATUS_DRAFT)
                                    <span class="badge text-bg-secondary">Draft</span>
                                @elseif ($st === \App\Models\Election::STATUS_SCHEDULED)
                                    <span class="badge text-bg-info">Scheduled</span>
                                @elseif ($st === \App\Models\Election::STATUS_LIVE)
                                    <span class="badge text-bg-success">Live</span>
                                @else
                                    <span class="badge text-bg-dark">Closed</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.elections.show', $election) }}">
                                    <i class="bi bi-sliders2 me-1"></i>Manage
                                </a>
                                @if ($election->isEditable())
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.elections.edit', $election) }}">
                                        <i class="bi bi-pencil-square me-1"></i>Edit
                                    </a>
                                    <form class="d-inline" method="POST" action="{{ route('admin.elections.destroy', $election) }}"
                                          data-secure-confirm
                                          data-secure-title="Delete election"
                                          data-secure-message="Enter your admin password or killcode to delete this election."
                                          data-secure-target="killcode">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="killcode" value="">
                                        <button class="btn btn-sm btn-outline-danger" type="submit">
                                            <i class="bi bi-trash3 me-1"></i>Delete
                                        </button>
                                    </form>
                                @else
                                    <span class="badge text-bg-light border">Locked</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="digivo-admin-empty">
                                    <div class="digivo-admin-empty-icon"><i class="bi bi-calendar2-week"></i></div>
                                    <div class="fw-semibold">No elections yet</div>
                                    <div class="text-muted small">Create an election to start configuring positions and candidates.</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $elections->links() }}
    </div>
</x-admin.layout>

