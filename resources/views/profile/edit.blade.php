<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <div class="h5 mb-0">Profile</div>
                <div class="text-muted small">Manage your account details and password.</div>
            </div>
            <a class="btn btn-sm btn-outline-secondary" href="{{ route('dashboard') }}">
                <i class="bi bi-arrow-left me-1"></i>Back
            </a>
        </div>
    </x-slot>

    <div class="py-4">
        <div class="container">
            <div class="card uvote-voter-hero uvote-dashboard-shell text-white mb-4">
                <div class="card-body p-4 p-lg-5">
                    <div class="d-flex align-items-start justify-content-between flex-wrap gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="uvote-voter-hero-icon">
                                <i class="bi bi-person-badge"></i>
                            </div>
                            <div>
                                <div class="uvote-voter-kicker mb-1">Account</div>
                                <div class="h3 mb-1">Keep your profile up to date</div>
                                <div class="opacity-75">Your name and email are locked for security. You can update your password anytime.</div>
                            </div>
                        </div>
                        <div class="uvote-profile-meta">
                            <span class="uvote-meta-chip">
                                <i class="bi bi-envelope"></i>
                                <span class="text-truncate" style="max-width: 260px;">{{ $user->email }}</span>
                            </span>
                            <span class="uvote-meta-chip">
                                <i class="bi bi-person-check"></i>
                                <span class="text-truncate" style="max-width: 220px;">{{ $user->name }}</span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="card shadow-sm uvote-profile-panel">
                        <div class="card-body p-4 p-lg-4">
                            @include('profile.partials.update-profile-information-form')
                        </div>
                    </div>

                    <div class="card shadow-sm mt-4 uvote-profile-panel">
                        <div class="card-body p-4 p-lg-4">
                            @include('profile.partials.update-password-form')
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="card shadow-sm uvote-profile-panel">
                        <div class="card-body p-4">
                            <div class="digivo-section-title mb-2">Quick info</div>
                            <div class="text-muted small mb-3">Reference details about your account.</div>

                            <div class="uvote-profile-highlight">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="uvote-voter-avatar uvote-voter-avatar-lg">
                                        <i class="bi bi-person"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="fw-semibold">{{ $user->name }}</div>
                                        <div class="text-muted small">{{ $user->role === 'admin' ? 'Administrator' : 'Voter' }}</div>
                                    </div>
                                </div>

                                <hr class="my-3">

                                <div class="uvote-profile-meta">
                                    <span class="uvote-meta-chip">
                                        <i class="bi bi-hash"></i>
                                        <span>User ID: {{ $user->id }}</span>
                                    </span>
                                    @if ($user->student_id)
                                        <span class="uvote-meta-chip">
                                            <i class="bi bi-card-text"></i>
                                            <span>Student ID: {{ $user->student_id }}</span>
                                        </span>
                                    @endif
                                    @if ($user->college?->name)
                                        <span class="uvote-meta-chip">
                                            <i class="bi bi-buildings"></i>
                                            <span class="text-truncate" style="max-width: 260px;">{{ $user->college->name }}</span>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="mt-3 text-muted small">
                                Need help? Contact your election administrator.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
