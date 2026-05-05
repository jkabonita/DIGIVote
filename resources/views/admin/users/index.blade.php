@php($title = 'Users')

<x-admin.layout :title="$title">
    <x-slot name="actions">
        <a class="btn btn-sm btn-primary" href="{{ route('admin.users.create') }}">
            <i class="bi bi-person-plus me-1"></i>New
        </a>
    </x-slot>

    <x-slot name="subtitle">
        Manage accounts, roles, and uploaded ID details.
    </x-slot>

    <x-slot name="toolbar">
        <form method="GET" action="{{ route('admin.users.index') }}" class="w-100">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small text-muted mb-1">Search</label>
                    <div class="digivo-admin-search">
                        <i class="bi bi-search"></i>
                        <input 
                            class="form-control form-control-sm" 
                            type="search" 
                            name="search" 
                            placeholder="Name, email, student ID..." 
                            value="{{ request('search') }}"
                        >
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted mb-1">Role</label>
                    <select class="form-select form-select-sm" name="role">
                        <option value="">All roles</option>
                        <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="voter" {{ request('role') === 'voter' ? 'selected' : '' }}>Voter</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted mb-1">College</label>
                    <select class="form-select form-select-sm" name="college">
                        <option value="">All colleges</option>
                        @foreach($colleges as $college)
                            <option value="{{ $college->id }}" {{ request('college') == $college->id ? 'selected' : '' }}>
                                {{ $college->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted mb-1">Voted</label>
                    <select class="form-select form-select-sm" name="voted">
                        <option value="">All users</option>
                        <option value="1" {{ request('voted') === '1' ? 'selected' : '' }}>Has voted</option>
                        <option value="0" {{ request('voted') === '0' ? 'selected' : '' }}>Not voted</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-sm btn-primary flex-grow-1">
                            <i class="bi bi-funnel me-1"></i>Filter
                        </button>
                        @if(request()->hasAny(['search', 'role', 'college', 'voted']))
                            <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary" title="Clear filters">
                                <i class="bi bi-x-lg"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
            <div class="mt-2 d-flex justify-content-between align-items-center">
                <div class="text-muted small">
                    Showing {{ $users->firstItem() ?? 0 }} to {{ $users->lastItem() ?? 0 }} of {{ $users->total() }} users
                    @if(request()->hasAny(['search', 'role', 'college', 'voted']))
                        <span class="text-primary">(filtered)</span>
                    @endif
                </div>
                <div class="text-muted small">
                    Sort by: 
                    <a href="{{ route('admin.users.index', array_merge(request()->except(['sort_by', 'sort_order']), ['sort_by' => 'id', 'sort_order' => request('sort_order') === 'asc' ? 'desc' : 'asc'])) }}" 
                       class="text-decoration-none {{ request('sort_by', 'id') === 'id' ? 'fw-semibold text-primary' : '' }}">
                        ID {{ request('sort_by', 'id') === 'id' ? (request('sort_order', 'desc') === 'asc' ? '↑' : '↓') : '' }}
                    </a> |
                    <a href="{{ route('admin.users.index', array_merge(request()->except(['sort_by', 'sort_order']), ['sort_by' => 'name', 'sort_order' => request('sort_order') === 'asc' ? 'desc' : 'asc'])) }}" 
                       class="text-decoration-none {{ request('sort_by') === 'name' ? 'fw-semibold text-primary' : '' }}">
                        Name {{ request('sort_by') === 'name' ? (request('sort_order') === 'asc' ? '↑' : '↓') : '' }}
                    </a> |
                    <a href="{{ route('admin.users.index', array_merge(request()->except(['sort_by', 'sort_order']), ['sort_by' => 'email', 'sort_order' => request('sort_order') === 'asc' ? 'desc' : 'asc'])) }}" 
                       class="text-decoration-none {{ request('sort_by') === 'email' ? 'fw-semibold text-primary' : '' }}">
                        Email {{ request('sort_by') === 'email' ? (request('sort_order') === 'asc' ? '↑' : '↓') : '' }}
                    </a>
                </div>
            </div>
        </form>
    </x-slot>

    <div class="card digivo-admin-card">
        <div class="table-responsive">
            <table class="table table-hover mb-0 digivo-admin-table" id="adminUsersTable">
                <thead>
                    <tr>
                        <th style="width: 84px;">ID</th>
                        <th>User</th>
                        <th style="width: 200px;">Email</th>
                        <th style="width: 140px;">Student ID</th>
                        <th style="width: 110px;">Role</th>
                        <th style="width: 200px;">College</th>
                        <th class="text-end" style="width: 220px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td class="text-muted">{{ $user->id }}</td>
                            <td>
                                <div class="fw-semibold">{{ $user->username }}</div>
                                <div class="text-muted small">{{ $user->name ?? '—' }}</div>
                            </td>
                            <td class="text-truncate" style="max-width: 200px;">{{ $user->email }}</td>
                            <td>{{ $user->student_id ?? '—' }}</td>
                            <td>
                                <span class="badge {{ $user->role === 'admin' ? 'text-bg-primary' : 'text-bg-secondary' }}">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td>{{ $user->college?->name ?? '—' }}</td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.users.show', $user) }}">
                                    <i class="bi bi-person-lines-fill me-1"></i>View
                                </a>
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.users.edit', $user) }}">
                                    <i class="bi bi-pencil-square me-1"></i>Edit
                                </a>
                                @if (!$user->is_default_admin && $user->id !== auth()->id())
                                    <form class="d-inline" method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                          data-secure-confirm
                                          data-secure-title="Delete user"
                                          data-secure-message="Enter your admin password or killcode to delete this user."
                                          data-secure-target="killcode">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="killcode" value="">
                                        <button class="btn btn-sm btn-outline-danger" type="submit">
                                            <i class="bi bi-trash3 me-1"></i>Delete
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="digivo-admin-empty">
                                    <div class="digivo-admin-empty-icon"><i class="bi bi-people"></i></div>
                                    <div class="fw-semibold">No users found</div>
                                    <div class="text-muted small">Create the first user or adjust your filters.</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $users->links() }}</div>
</x-admin.layout>

