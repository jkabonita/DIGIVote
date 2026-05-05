<section>
    <div class="d-flex align-items-start justify-content-between flex-wrap gap-2 mb-3">
        <div>
            <div class="h6 mb-1 d-flex align-items-center gap-2">
                <span class="digivo-mini-icon is-success"><i class="bi bi-shield-lock"></i></span>
                <span>Update password</span>
            </div>
            <div class="text-muted small">Use a strong password to keep your account secure.</div>
        </div>
        @if (session('status') === 'password-updated')
            <span class="badge text-bg-success">Saved</span>
        @endif
    </div>

    <form method="post" action="{{ route('password.update') }}">
        @csrf
        @method('put')

        <div class="mb-3">
            <label class="form-label" for="update_password_current_password">Current password</label>
            <input id="update_password_current_password" name="current_password" type="password" class="form-control" autocomplete="current-password">
            @foreach ($errors->updatePassword->get('current_password') as $message)
                <div class="text-danger small mt-1">{{ $message }}</div>
            @endforeach
        </div>

        <div class="mb-3">
            <label class="form-label" for="update_password_password">New password</label>
            <input id="update_password_password" name="password" type="password" class="form-control" autocomplete="new-password">
            @foreach ($errors->updatePassword->get('password') as $message)
                <div class="text-danger small mt-1">{{ $message }}</div>
            @endforeach
        </div>

        <div class="mb-3">
            <label class="form-label" for="update_password_password_confirmation">Confirm new password</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-control" autocomplete="new-password">
            @foreach ($errors->updatePassword->get('password_confirmation') as $message)
                <div class="text-danger small mt-1">{{ $message }}</div>
            @endforeach
        </div>

        <div class="d-flex gap-2">
            <button class="btn btn-primary" type="submit">Update password</button>
        </div>
    </form>
</section>
