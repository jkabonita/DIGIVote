<x-guest-layout>
    @push('styles')
    <link rel="stylesheet" href="{{ asset('css/google-auth.css') }}">
    <style>
        .login-container {
            max-width: 440px;
            margin: 0 auto;
        }
        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .login-header h1 {
            font-size: 1.75rem;
            font-weight: 700;
            color: #1a202c;
            margin-bottom: 0.5rem;
        }
        .login-header p {
            color: #718096;
            font-size: 0.95rem;
        }
        .google-signin-modern {
            width: 100%;
            padding: 0.875rem 1.25rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 0.75rem;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            font-weight: 600;
            font-size: 0.95rem;
            color: #2d3748;
            transition: all 0.2s ease;
            cursor: pointer;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .google-signin-modern:hover {
            background: #f7fafc;
            border-color: #cbd5e0;
            box-shadow: 0 4px 6px rgba(0,0,0,0.07);
            transform: translateY(-1px);
        }
        .google-signin-modern:active {
            transform: translateY(0);
        }
        .google-helper-modern {
            text-align: center;
            font-size: 0.85rem;
            color: #718096;
            margin-top: 0.75rem;
        }
        .google-helper-modern .domain {
            color: #0d6efd;
            font-weight: 600;
        }
        .divider-modern {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 2rem 0;
            color: #a0aec0;
            font-size: 0.875rem;
            font-weight: 500;
        }
        .divider-modern::before,
        .divider-modern::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #e2e8f0;
        }
        .divider-modern span {
            padding: 0 1rem;
        }
        .info-card-modern {
            background: #0d6efd;
            color: white;
            padding: 1rem 1.25rem;
            border-radius: 0.75rem;
            display: flex;
            align-items: start;
            gap: 0.875rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 6px rgba(13, 110, 253, 0.2);
        }
        .info-card-modern svg {
            flex-shrink: 0;
            margin-top: 0.125rem;
        }
        .info-card-modern-text {
            font-size: 0.9rem;
            line-height: 1.5;
        }
        .form-group-modern {
            margin-bottom: 1.25rem;
        }
        .form-label-modern {
            display: block;
            font-weight: 600;
            font-size: 0.875rem;
            color: #2d3748;
            margin-bottom: 0.5rem;
        }
        .form-input-modern {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 0.625rem;
            font-size: 0.95rem;
            transition: all 0.2s ease;
            background: white;
        }
        .form-input-modern:focus {
            outline: none;
            border-color: #0d6efd;
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
        }
        .checkbox-modern {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin: 1.25rem 0;
        }
        .checkbox-modern input {
            width: 1.125rem;
            height: 1.125rem;
            border-radius: 0.375rem;
            border: 1.5px solid #cbd5e0;
            cursor: pointer;
        }
        .checkbox-modern label {
            font-size: 0.9rem;
            color: #4a5568;
            cursor: pointer;
        }
        .btn-primary-modern {
            width: 100%;
            padding: 0.875rem 1.5rem;
            background: #0d6efd;
            color: white;
            border: none;
            border-radius: 0.75rem;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 4px 6px rgba(13, 110, 253, 0.3);
        }
        .btn-primary-modern:hover {
            background: #0b5ed7;
            box-shadow: 0 6px 12px rgba(13, 110, 253, 0.4);
            transform: translateY(-1px);
        }
        .btn-primary-modern:active {
            transform: translateY(0);
        }
        .forgot-link-modern {
            display: block;
            text-align: center;
            color: #0d6efd;
            font-size: 0.9rem;
            font-weight: 500;
            margin-top: 1rem;
            text-decoration: none;
            transition: color 0.2s ease;
        }
        .forgot-link-modern:hover {
            color: #0b5ed7;
            text-decoration: underline;
        }
        .alert-modern {
            padding: 0.875rem 1rem;
            border-radius: 0.625rem;
            font-size: 0.875rem;
            margin-top: 0.75rem;
            display: flex;
            align-items: start;
            gap: 0.625rem;
        }
        .alert-warning-modern {
            background: #fef3c7;
            border: 1px solid #fbbf24;
            color: #92400e;
        }
        .alert-success-modern {
            background: #d1fae5;
            border: 1px solid #34d399;
            color: #065f46;
        }
    </style>
    @endpush

    <div class="login-container">
        <!-- Header -->
        <div class="login-header">
            <h1>Welcome Back</h1>
            <p>Sign in to access your voting dashboard</p>
        </div>

        <!-- Session Status -->
        @if (session('status'))
            <div class="alert-modern alert-success-modern">
                <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        <!-- Google Sign-In Button -->
        <div class="mb-4">
            <button type="button" id="googleSignInBtn" class="google-signin-modern">
                @include('partials.google-logo-svg')
                <span id="googleBtnText">Continue with CSPC Email</span>
            </button>
            <p class="google-helper-modern">
                Use your <span class="domain">@my.cspc.edu.ph</span> or <span class="domain">@cspc.edu.ph</span> account
            </p>
            <div id="secureContextWarningLogin" class="alert-modern alert-warning-modern" style="display: none;">
                <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                <span><strong>Secure browser required:</strong> Please use Chrome, Safari, or Edge for Google Sign-In.</span>
            </div>
        </div>

        <div class="divider-modern">
            <span>Or continue with password</span>
        </div>

        <!-- Info Card -->
        <div class="info-card-modern">
            <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
            </svg>
            <div class="info-card-modern-text">
                <strong>First time here?</strong> Check your email for your temporary password.
            </div>
        </div>

        <!-- Login Form -->
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <div class="form-group-modern">
                <label for="email" class="form-label-modern">Email Address</label>
                <input 
                    id="email" 
                    class="form-input-modern" 
                    type="email" 
                    name="email" 
                    value="{{ old('email') }}" 
                    required 
                    autofocus 
                    autocomplete="username"
                    placeholder="your.email@cspc.edu.ph"
                />
                @error('email')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div class="form-group-modern">
                <label for="password" class="form-label-modern">Password</label>
                <input 
                    id="password" 
                    class="form-input-modern" 
                    type="password" 
                    name="password" 
                    required 
                    autocomplete="current-password"
                    placeholder="Enter your password"
                />
                @error('password')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Remember Me -->
            <div class="checkbox-modern">
                <input id="remember_me" type="checkbox" name="remember">
                <label for="remember_me">Remember me for 30 days</label>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn-primary-modern">
                Sign In
            </button>

            <!-- Forgot Password -->
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="forgot-link-modern">
                    Forgot your password?
                </a>
            @endif
        </form>
    </div>

    @push('scripts')
    <script type="module" src="{{ asset('js/google-auth.js') }}"></script>
    <script>
        window.googleAuthConfig = {
            callbackUrl: '{{ route('auth.google.callback') }}',
            csrfToken: '{{ csrf_token() }}'
        };
    </script>
    @endpush
</x-guest-layout>
