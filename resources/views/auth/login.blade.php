<x-guest-layout>
    @push('styles')
    <link rel="stylesheet" href="{{ asset('css/google-auth.css') }}">
    @endpush

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- Google Sign-In Button -->
    <div class="mb-4">
        <button type="button" id="googleSignInBtn">
            @include('partials.google-logo-svg')
            <span id="googleBtnText">Sign in with your CSPC Email</span>
        </button>
        <p class="google-helper-text">
            Use your <span class="domain">@my.cspc.edu.ph</span> or <span class="domain">@cspc.edu.ph</span> account
        </p>
        <div id="secureContextWarningLogin" class="alert alert-warning mt-2 mb-0 small" style="display: none;">
            <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20" style="vertical-align: text-bottom;">
                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
            <strong>Secure browser required:</strong> Please open this page in Chrome, Safari, or Edge to use Google Sign-In.
        </div>
    </div>

    <div class="login-divider">
        <span>Or use temporary password</span>
    </div>

    <div class="info-box">
        <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
        </svg>
        <div class="info-box-text">
            First time logging in? Check your email for the temporary password.
        </div>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>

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
