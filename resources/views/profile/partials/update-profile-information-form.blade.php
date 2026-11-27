<section>
    <div class="d-flex align-items-start justify-content-between flex-wrap gap-2 mb-3">
        <div>
            <div class="h6 mb-1 d-flex align-items-center gap-2">
                <span class="digivo-mini-icon is-primary"><i class="bi bi-person-lines-fill"></i></span>
                <span>Profile information</span>
            </div>
            <div class="text-muted small">Your name and email address are locked for account security.</div>
        </div>
        @if (session('status') === 'profile-updated')
            <span class="badge text-bg-success">Saved</span>
        @endif
    </div>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}">
        @csrf
        @method('patch')

        <div class="mb-3">
            <label class="form-label" for="name">Name</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input id="name" type="text" class="form-control" value="{{ $user->name }}" readonly disabled aria-describedby="name-lock-note">
            </div>
            <input type="hidden" name="name" value="{{ $user->name }}">
            <div id="name-lock-note" class="text-muted small mt-2">
                Name changes are disabled. Contact an admin if you need to update it.
            </div>
            @error('name')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="email">Email</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input id="email" name="email" type="email" class="form-control" value="{{ old('email', $user->email) }}" readonly disabled>
            </div>
            <div class="text-muted small mt-2">
                Email changes are disabled. Contact an admin if you need to update it.
            </div>
        </div>

        <div class="d-flex gap-2">
            <button class="btn btn-primary" type="submit">Save changes</button>
            <a class="btn btn-outline-secondary" href="{{ route('dashboard') }}">Cancel</a>
        </div>
    </form>
</section>
