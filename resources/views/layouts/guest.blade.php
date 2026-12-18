<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @if (file_exists(public_path('build/manifest.json')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="{{ asset('css/digivo.css') }}" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        @stack('styles')
        <style>
            body.guest-body {
                min-height: 100vh;
                background: #f5f7f8;
                color: #173f38;
                font-family: 'Figtree', 'Segoe UI', sans-serif;
            }
            .guest-page-shell { min-height: 100vh; display: flex; align-items: center; justify-content: center; }
            .guest-page-column { width: 100%; max-width: 520px; }
            .guest-page-brand { display: flex; justify-content: center; margin-bottom: 1rem; }
            .guest-page-brand img { width: 3.2rem; height: 3.2rem; object-fit: contain; }
            .guest-page-card { border: 1px solid #dfe8e4; border-radius: 10px; background: #fff; box-shadow: 0 8px 24px rgba(25, 58, 49, 0.06); }
            .guest-page-card > .card-body { padding: 2rem; }
            .guest-body:not(:has(.auth-shell-login)) form > div { margin-top: 1rem; }
            .guest-body:not(:has(.auth-shell-login)) form > div:first-child { margin-top: 0; }
            .guest-body:not(:has(.auth-shell-login)) label, .guest-body:not(:has(.auth-shell-login)) .form-label { display: block; margin-bottom: 0.4rem; color: #3d564d; font-size: 0.82rem; font-weight: 700; }
            .guest-body:not(:has(.auth-shell-login)) input:not([type="checkbox"]), .guest-body:not(:has(.auth-shell-login)) select, .guest-body:not(:has(.auth-shell-login)) textarea,
            .guest-body:not(:has(.auth-shell-login)) input.block.w-full {
                box-sizing: border-box;
                width: 100%;
                min-height: 42px;
                padding: 0.65rem 0.75rem;
                border: 1px solid #cbd8d3;
                border-radius: 5px;
                background: #fff;
                color: #173f38;
                font: inherit;
                font-size: 0.9rem;
            }
            .guest-body:not(:has(.auth-shell-login)) input:focus, .guest-body:not(:has(.auth-shell-login)) select:focus, .guest-body:not(:has(.auth-shell-login)) textarea:focus { outline: none; border-color: #176f5f; box-shadow: 0 0 0 3px rgba(23, 111, 95, 0.12); }
            .guest-body:not(:has(.auth-shell-login)) input[readonly], .guest-body:not(:has(.auth-shell-login)) input:disabled { background: #eef2f0; color: #667770; }
            .guest-body:not(:has(.auth-shell-login)) .text-gray-600, .guest-body:not(:has(.auth-shell-login)) .text-gray-700 { color: #6a7b75 !important; }
            .guest-body:not(:has(.auth-shell-login)) .text-red-600 { color: #a63c32 !important; }
            .guest-body:not(:has(.auth-shell-login)) .text-green-600 { color: #2f8063 !important; }
            .guest-body:not(:has(.auth-shell-login)) button[type="submit"], .guest-body:not(:has(.auth-shell-login)) button.btn-primary, .guest-body:not(:has(.auth-shell-login)) .btn-primary {
                min-height: 42px;
                border: 1px solid #176f5f;
                border-radius: 5px;
                background: #176f5f;
                color: #fff;
                font-weight: 700;
            }
            .guest-body:not(:has(.auth-shell-login)) button[type="submit"]:hover, .guest-body:not(:has(.auth-shell-login)) button.btn-primary:hover, .guest-body:not(:has(.auth-shell-login)) .btn-primary:hover { border-color: #125849; background: #125849; }
            .guest-body:not(:has(.auth-shell-login)) a { color: #176f5f; }
            .guest-body:not(:has(.auth-shell-login)) .btn-outline-secondary { border-radius: 5px; }
            .guest-body:not(:has(.auth-shell-login)) .alert { border-radius: 7px; font-size: 0.86rem; }
            .guest-body:not(:has(.auth-shell-login)) :is(button, a, input, select, textarea):focus-visible { outline: 3px solid rgba(23, 111, 95, 0.28); outline-offset: 2px; }
            @media (max-width: 575.98px) {
                .guest-page-shell { padding: 1.25rem 0; }
                .guest-page-card > .card-body { padding: 1.25rem; }
            }
        </style>
    </head>
    <body class="guest-body">
        @if (request()->routeIs('login'))
            <main class="auth-shell-login">
                <a href="{{ url('/') }}" class="auth-brand-lockup" aria-label="{{ config('app.name') }} home">
                    <img src="{{ asset('logo/image_345de637.png') }}" alt="">
                    <span>DEJAVOTE</span>
                </a>
                @include('components.cspc-branding', ['compact' => true])
                <section class="auth-form-panel" aria-label="Sign in">
                    {{ $slot }}
                </section>
                <a class="auth-home-link" href="{{ url('/') }}"><i class="bi bi-arrow-left" aria-hidden="true"></i> Back to DEJAVOTE</a>
            </main>
        @else
            <div class="guest-page-shell container py-5">
                <div class="row justify-content-center">
                    <div class="guest-page-column col-md-6 col-lg-5">
                <div class="guest-page-brand">
                            <a href="/" class="text-decoration-none fw-semibold d-inline-flex align-items-center gap-2">
                                <img src="{{ asset('logo/image_345de637.png') }}" alt="{{ config('app.name') }} logo" style="height: 64px; width: auto;">
                            </a>
                        </div>
                @include('components.cspc-branding')
                        <div class="guest-page-card card shadow-sm">
                            <div class="card-body p-4">
                                {{ $slot }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        @stack('scripts')
    </body>
</html>
