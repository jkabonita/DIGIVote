@php($title = 'Edit User')

<x-admin.layout :title="$title">
    <x-slot name="subtitle">
        Update user profile, role, and credentials.
    </x-slot>

    <form method="POST" action="{{ route('admin.users.update', $user) }}">
        @csrf
        @method('PUT')

        <div class="card digivo-admin-card">
            <div class="card-body p-4">
                <div class="digivo-admin-section-title mb-3">
                    <div class="fw-semibold">Account info</div>
                    <div class="text-muted small">Update login identifiers and role.</div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Username</label>
                        <input class="form-control" name="username" value="{{ old('username', $user->username) }}" maxlength="80" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input class="form-control" type="email" name="email" value="{{ old('email', $user->email) }}" required>
                    </div>
                </div>

                <div class="row g-3 mt-0">
                    <div class="col-md-6">
                        <label class="form-label">Student ID</label>
                        <input class="form-control" name="student_id" value="{{ old('student_id', $user->student_id) }}" maxlength="20" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Role</label>
                        <select class="form-select" name="role" required {{ $user->is_default_admin ? 'disabled' : '' }}>
                            <option value="voter" {{ old('role', $user->role) === 'voter' ? 'selected' : '' }}>voter</option>
                            <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>admin</option>
                        </select>
                        @if ($user->is_default_admin)
                            <div class="form-text">Default admin role cannot be changed.</div>
                            <input type="hidden" name="role" value="admin">
                        @endif
                    </div>
                </div>

                <div class="mt-3">
                    <label class="form-label">College</label>
                    <select class="form-select" name="college_id" required>
                        @foreach ($colleges as $college)
                            <option value="{{ $college->id }}" {{ (string)old('college_id', $user->college_id) === (string)$college->id ? 'selected' : '' }}>{{ $college->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="digivo-admin-section-title mt-4 mb-3">
                    <div class="fw-semibold">Security</div>
                    <div class="text-muted small">Optionally set a new password.</div>
                </div>

                <div class="mb-0">
                    <label class="form-label">New password (optional)</label>
                    <input class="form-control" type="password" name="password">
                </div>
            </div>
        </div>

        <div class="digivo-admin-sticky-footer mt-3">
            <div class="d-flex flex-wrap gap-2 justify-content-end">
                <a class="btn btn-outline-secondary" href="{{ route('admin.users.index') }}">Cancel</a>
                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-check2-circle me-1"></i>Save changes
                </button>
            </div>
        </div>
    </form>
</x-admin.layout>

