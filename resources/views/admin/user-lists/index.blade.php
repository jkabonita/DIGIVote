@php
    $title = 'Enrollment Lists';
@endphp

<x-admin.layout :title="$title">
    <x-slot name="subtitle">
        Upload and manage eligible voter lists per college.
    </x-slot>

    <x-slot name="toolbar">
        <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between">
            <div class="digivo-admin-search">
                <i class="bi bi-search"></i>
                <input class="form-control form-control-sm" type="search" placeholder="Search lists…" data-table-filter="#adminEnrollmentListsTable">
            </div>
            <div class="text-muted small">{{ $userLists->total() }} total</div>
        </div>
    </x-slot>

    <div class="card digivo-admin-card mb-3">
        <div class="card-body p-4">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                <div class="fw-semibold">Upload new list</div>
                <span class="badge text-bg-light border">PDF or XLSX</span>
            </div>
        <form method="POST" action="{{ route('admin.user-lists.store') }}" enctype="multipart/form-data" class="row g-3 align-items-end">
            @csrf
            <div class="col-md-4">
                <label class="form-label">College</label>
                <select class="form-select" name="college_id" required>
                    <option value="">Select a college</option>
                    @foreach ($colleges as $c)
                        <option value="{{ $c->id }}" {{ (string)old('college_id') === (string)$c->id ? 'selected' : '' }}>
                            {{ $c->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Enrollment file</label>
                <input class="form-control" type="file" name="file" accept=".pdf,.xlsx" required>
            </div>
            <div class="col-md-2 d-grid">
                <button class="btn btn-primary" type="submit">Upload</button>
            </div>
        </form>
        <div class="form-text mt-2">
            Upload either:
            <div>- A text-based PDF containing student IDs (system extracts IDs), or</div>
            <div>- An XLSX file in one of two formats:</div>
            <div class="ms-3">
                <div>① Columns: <span class="fw-semibold">Firstname</span>, <span class="fw-semibold">Middlename</span> (optional), <span class="fw-semibold">Lastname</span>, <span class="fw-semibold">Email</span></div>
                <div>② Columns: <span class="fw-semibold">NO</span>, <span class="fw-semibold">Name</span>, <span class="fw-semibold">Email</span> — where Name is formatted as <span class="fw-semibold">LASTNAME, Firstname Middlename</span></div>
            </div>
        </div>
        </div>
    </div>

    <div class="card digivo-admin-card">
        <div class="table-responsive">
            <table class="table table-hover mb-0 digivo-admin-table" id="adminEnrollmentListsTable">
                <thead>
                    <tr>
                        <th style="width: 84px;">ID</th>
                        <th style="width: 220px;">College</th>
                        <th>Filename</th>
                        <th style="width: 190px;">Created</th>
                        <th class="text-end" style="width: 160px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($userLists as $ul)
                        <tr>
                            <td class="text-muted">{{ $ul->id }}</td>
                            <td>{{ $ul->college?->name ?? '—' }}</td>
                            <td class="fw-semibold">{{ $ul->filename }}</td>
                            <td>{{ $ul->created_at?->format('Y-m-d H:i') }}</td>
                            <td class="text-end">
                                <form class="d-inline" method="POST" action="{{ route('admin.user-lists.destroy', $ul) }}"
                                      data-secure-confirm
                                      data-secure-title="Delete enrollment list"
                                      data-secure-message="Enter your admin password or killcode to delete this enrollment list."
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
                            <td colspan="5">
                                <div class="digivo-admin-empty">
                                    <div class="digivo-admin-empty-icon"><i class="bi bi-upload"></i></div>
                                    <div class="fw-semibold">No lists uploaded</div>
                                    <div class="text-muted small">Upload a PDF or XLSX to populate eligible voters.</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $userLists->links() }}</div>
</x-admin.layout>

