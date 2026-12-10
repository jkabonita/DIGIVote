<x-guest-layout>
    @push('styles')
    <link rel="stylesheet" href="{{ asset('css/google-auth.css') }}">
    <style>
        body:has(.auth-shell-login) {
            margin: 0;
            background: #f5f7f8 !important;
            color: #263b37;
            font-family: 'Figtree', 'Segoe UI', sans-serif;
        }
        .auth-shell-login {
            min-height: 100vh;
            min-height: 100svh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 1.25rem;
            padding: 2rem 1.25rem;
        }
        .auth-brand-lockup {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            color: #173f38;
            font-size: 0.95rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-decoration: none;
        }
        .auth-brand-lockup img { width: 2.5rem; height: 2.5rem; object-fit: contain; }
        .auth-form-panel {
            width: 100%;
            max-width: 440px;
            padding: 2rem;
            border: 1px solid #e1e8e5;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 8px 28px rgba(25, 58, 49, 0.05);
        }
        .login-header { margin-bottom: 1.5rem; }
        .login-header h1 { margin: 0 0 0.4rem; font-size: 1.6rem; font-weight: 700; color: #173f38; }
        .login-header p { margin: 0; color: #61736d; font-size: 0.9rem; line-height: 1.5; }
        .login-container #googleSignInBtn {
            min-height: 44px;
            gap: 0.5rem;
            padding: 0.65rem 0.75rem;
            border: 1px solid #ccdaf0;
            border-radius: 5px;
            background: #fff;
            color: #3265af;
            font-family: inherit;
            font-size: 0.875rem;
            font-weight: 500;
            line-height: 1.3;
            box-shadow: 0 1px 3px rgba(29, 53, 87, 0.1);
            transition: border-color 150ms ease, background-color 150ms ease;
        }
        .login-container #googleSignInBtn .google-logo { width: 18px; height: 18px; margin-right: 0; }
        .login-container #googleSignInBtn:hover:not(:disabled) {
            border-color: #8fabd7;
            background: #f7faff;
            box-shadow: 0 1px 3px rgba(29, 53, 87, 0.1);
        }
        .login-container #googleSignInBtn:disabled { cursor: wait; }
        .divider-modern {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin: 1.4rem 0;
            color: #6a7873;
            font-size: 0.8rem;
            text-align: center;
        }
        .divider-modern::before, .divider-modern::after { content: ''; flex: 1; border-top: 1px solid #e0e6e3; }
        .form-group-modern { margin-bottom: 1rem; }
        .form-label-modern { display: block; margin-bottom: 0.45rem; color: #344c44; font-size: 0.875rem; font-weight: 600; }
        .form-input-modern {
            box-sizing: border-box;
            width: 100%;
            min-height: 44px;
            padding: 0.65rem 0.75rem;
            border: 1px solid #bccbc5;
            border-radius: 5px;
            background: #fff;
            color: #243d34;
            font: inherit;
            font-size: 0.95rem;
            transition: border-color 150ms ease, box-shadow 150ms ease;
        }
        .form-input-modern::placeholder { color: #7b8983; }
        .form-input-modern:focus { outline: none; border-color: #277d67; box-shadow: 0 0 0 3px rgba(39, 125, 103, 0.12); }
        .form-input-modern[aria-invalid="true"] { border-color: #b42318; }
        .password-label-row { display: flex; align-items: baseline; justify-content: space-between; gap: 1rem; }
        .password-toggle {
            padding: 0 0.15rem;
            border: 0;
            background: transparent;
            color: #176f5f;
            font: inherit;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
        }
        .login-options { display: flex; align-items: center; flex-wrap: wrap; justify-content: space-between; gap: 0.75rem; margin: 0.25rem 0 1.25rem; }
        .checkbox-modern { display: inline-flex; align-items: center; gap: 0.5rem; color: #53675e; font-size: 0.8rem; }
        .checkbox-modern input { width: 16px; height: 16px; margin: 0; accent-color: #176f5f; }
        .checkbox-modern label { cursor: pointer; }
        .forgot-link-modern { color: #176f5f; font-size: 0.8rem; text-underline-offset: 3px; }
        .btn-primary-modern {
            width: 100%;
            min-height: 46px;
            padding: 0.7rem 1rem;
            border: 1px solid #176f5f;
            border-radius: 5px;
            background: #176f5f;
            color: #fff;
            font: inherit;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 150ms ease;
        }
        .btn-primary-modern:hover { background: #125849; }
        .login-footnote { margin: 1.25rem 0 0; padding-top: 1rem; border-top: 1px solid #edf0ee; color: #61736d; font-size: 0.78rem; line-height: 1.6; }
        .auth-home-link { color: #61736d; font-size: 0.8rem; text-decoration: none; }
        .auth-home-link:hover { color: #176f5f; text-decoration: underline; }
        .login-error { margin: 0.4rem 0 0; color: #b42318; font-size: 0.8rem; }
        .alert-modern { display: flex; align-items: start; gap: 0.5rem; margin-bottom: 1rem; padding: 0.75rem; border-radius: 5px; font-size: 0.85rem; line-height: 1.5; }
        .alert-warning-modern { margin-top: 0.75rem; background: #fff7df; color: #785819; }
        .alert-success-modern { background: #eaf7ef; color: #225e42; }
        .alert-modern svg { flex: 0 0 auto; margin-top: 0.1rem; }
        .login-container :is(button, a, input):focus-visible,
        .auth-brand-lockup:focus-visible, .auth-home-link:focus-visible { outline: 3px solid #80b8a9; outline-offset: 3px; }
        @media (max-width: 480px) {
            .auth-shell-login { justify-content: flex-start; gap: 1rem; padding: 1.5rem 1rem; }
            .auth-form-panel { padding: 1.5rem 1.25rem; }
            .form-input-modern { font-size: 1rem; }
        }
        @media (prefers-reduced-motion: reduce) {
            .login-container #googleSignInBtn, .form-input-modern, .btn-primary-modern { transition: none; }
        }
    </style>
    @endpush

    <div class="login-container">
        <div class="login-header">
            <h1>Sign in</h1>
            <p>Access your DEJAVOTE dashboard.</p>
        </div>

        @if (session('status'))
            <div class="alert-modern alert-success-modern" role="status">{{ session('status') }}</div>
        @endif

        <button type="button" id="googleSignInBtn" class="google-signin-modern">
            @include('partials.google-logo-svg')
            <span id="googleBtnText">Continue with CSPC Email</span>
        </button>
        <div id="secureContextWarningLogin" class="alert-modern alert-warning-modern" style="display: none;">
            <span><strong>Secure browser required:</strong> Please use Chrome, Safari, or Edge for Google Sign-In.</span>
        </div>

        <div class="divider-modern"><span>Or continue with email</span></div>

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group-modern">
                <label for="email" class="form-label-modern">Email address</label>
                <input id="email" class="form-input-modern" type="email" name="email"
                    value="{{ old('email') }}" required autocomplete="username"
                    placeholder="your.email@cspc.edu.ph"
                    @error('email') aria-invalid="true" aria-describedby="email-error" @enderror />
                @error('email')
                    <p id="email-error" class="login-error" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group-modern">
                <div class="password-label-row">
                    <label for="password" class="form-label-modern">Password</label>
                    <button type="button" id="passwordToggle" class="password-toggle" aria-controls="password" aria-pressed="false" aria-label="Show password">Show</button>
                </div>
                <input id="password" class="form-input-modern" type="password" name="password"
                    required autocomplete="current-password" placeholder="Enter your password"
                    @error('password') aria-invalid="true" aria-describedby="password-error" @enderror />
                @error('password')
                    <p id="password-error" class="login-error" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div class="login-options">
                <div class="checkbox-modern">
                    <input id="remember_me" type="checkbox" name="remember">
                    <label for="remember_me">Remember me</label>
                </div>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="forgot-link-modern">Forgot your password?</a>
                @endif
            </div>

            <button type="submit" class="btn-primary-modern">Sign in</button>
        </form>

        <p class="login-footnote"><strong>First time here?</strong> Check your email for your temporary password. Use your @my.cspc.edu.ph or @cspc.edu.ph account.</p>
    </div>

    @push('scripts')
    <script type="module" src="{{ asset('js/google-auth.js') }}"></script>
    <script>
        window.googleAuthConfig = {
            firebase: {{ Illuminate\Support\Js::from(config('firebase')) }},
            callbackUrl: '{{ route('auth.google.callback') }}',
            csrfToken: '{{ csrf_token() }}'
        };
        document.getElementById('passwordToggle').addEventListener('click', function () {
            const password = document.getElementById('password');
            const visible = password.type === 'password';
            password.type = visible ? 'text' : 'password';
            this.textContent = visible ? 'Hide' : 'Show';
            this.setAttribute('aria-pressed', String(visible));
            this.setAttribute('aria-label', visible ? 'Hide password' : 'Show password');
        });
    </script>
    @endpush
</x-guest-layout>
