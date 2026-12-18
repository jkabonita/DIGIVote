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
        <style>
            :root {
                --digivo-accent: #176f5f;
                --digivo-accent-2: #208a73;
                --digivo-success: #2f8063;
                --digivo-info: #4f7f9b;
                --digivo-warning: #a8741a;
                --digivo-bg: #f5f7f8;
                --digivo-card: #ffffff;
                --digivo-text: #173f38;
                --digivo-muted: #6a7b75;
                --digivo-border: #dfe8e4;
                --digivo-shadow: 0 10px 28px rgba(25, 58, 49, 0.08);
                --digivo-shadow-sm: 0 5px 18px rgba(25, 58, 49, 0.05);
                --digivo-radius: 10px;
            }
            body.app-body {
                background: var(--digivo-bg);
                color: var(--digivo-text);
                font-family: 'Figtree', 'Segoe UI', sans-serif;
            }
            .app-body .navbar {
                min-height: 66px;
                border-color: var(--digivo-border) !important;
                background: rgba(255, 255, 255, 0.96) !important;
                box-shadow: 0 1px 0 rgba(23, 63, 56, 0.02);
            }
            .app-body .navbar-brand { color: var(--digivo-text); letter-spacing: 0.08em; }
            .app-body .navbar-brand img { object-fit: contain; }
            .app-body .navbar .nav-link {
                margin: 0 0.1rem;
                padding: 0.5rem 0.8rem;
                border-radius: 5px;
                color: #587069;
                font-size: 0.84rem;
                font-weight: 650;
            }
            .app-body .navbar .nav-link:hover { color: var(--digivo-accent); background: #f0f7f4; }
            .app-body .navbar .nav-link.active { color: var(--digivo-accent); background: #eaf5f1; }
            .app-body .navbar .navbar-toggler { border-color: #cbdad4; border-radius: 5px; }
            .app-body .navbar .dropdown-menu { border: 1px solid var(--digivo-border); border-radius: 8px; box-shadow: var(--digivo-shadow-sm); }
            .app-body .navbar .dropdown-item { color: #526860; font-size: 0.84rem; }
            .app-body .navbar .dropdown-item:hover, .app-body .navbar .dropdown-item.active { background: #eaf5f1; color: var(--digivo-accent); }
            .app-body .btn { border-radius: 5px; font-weight: 650; }
            .app-body .btn-primary { border-color: var(--digivo-accent); background: var(--digivo-accent); }
            .app-body .btn-primary:hover { border-color: #125849; background: #125849; }
            .app-body .btn-success { border-color: var(--digivo-success); background: var(--digivo-success); }
            .app-body .btn-outline-primary { border-color: #a9c6bc; color: var(--digivo-accent); }
            .app-body .btn-outline-primary:hover { border-color: var(--digivo-accent); background: #eaf5f1; color: #125849; }
            .app-body .btn-outline-secondary { border-color: #cbd8d3; color: #60736c; }
            .app-body .btn-outline-secondary:hover { border-color: #9fb8ae; background: #f0f5f3; color: var(--digivo-text); }
            .app-body .card { border: 1px solid var(--digivo-border); border-radius: var(--digivo-radius); box-shadow: var(--digivo-shadow-sm); }
            .app-body .card-header { border-bottom-color: var(--digivo-border); background: #fff; color: var(--digivo-text); }
            .app-body .form-control, .app-body .form-select {
                min-height: 42px;
                border-color: #cbd8d3;
                border-radius: 5px;
                color: var(--digivo-text);
                font-size: 0.9rem;
            }
            .app-body textarea.form-control { min-height: auto; }
            .app-body .form-control:focus, .app-body .form-select:focus {
                border-color: var(--digivo-accent);
                box-shadow: 0 0 0 3px rgba(23, 111, 95, 0.12);
            }
            .app-body .form-label { color: #3d564d; font-size: 0.82rem; font-weight: 700; }
            .app-body .table { --bs-table-bg: transparent; margin-bottom: 0; color: var(--digivo-text); }
            .app-body .table thead th { padding: 0.85rem 1rem; border-bottom-color: var(--digivo-border); color: #6a7b75; font-size: 0.68rem; letter-spacing: 0.1em; }
            .app-body .table tbody td { padding: 0.9rem 1rem; border-color: #edf2ef; font-size: 0.86rem; }
            .app-body .table-hover > tbody > tr:hover > * { --bs-table-accent-bg: #f5faf8; }
            .app-body .badge { border-radius: 999px; padding: 0.4em 0.7em; font-size: 0.68rem; font-weight: 750; }
            .app-body .alert { border: 1px solid var(--digivo-border); border-radius: 7px; font-size: 0.86rem; }
            .app-body .alert-success { border-color: #c6e2d4; background: #eff9f3; color: #256047; }
            .app-body .alert-danger { border-color: #f0c9c5; background: #fff4f2; color: #8f3028; }
            .app-body .digivo-hero, .app-body .uvote-voter-hero {
                border: 0;
                border-radius: 12px;
                background: #1b554b;
                box-shadow: var(--digivo-shadow);
            }
            .app-body .digivo-hero .btn-light, .app-body .uvote-voter-hero .btn-light { color: var(--digivo-accent) !important; }
            .app-body .digivo-stat { border: 1px solid rgba(255,255,255,0.2); border-radius: 10px; box-shadow: none; }
            .app-body .digivo-stat.is-primary, .app-body .digivo-stat.is-info, .app-body .digivo-stat.is-success, .app-body .digivo-stat.is-warning { background: #1b554b; }
            .app-body .digivo-card-header { background: #1b554b; border: 0; border-radius: 10px 10px 0 0; }
            .app-body .digivo-admin-header { padding: 0.25rem 0 1rem; border-bottom: 1px solid var(--digivo-border); }
            .app-body .digivo-admin-header h1, .app-body .digivo-admin-header .h4 { color: var(--digivo-text); font-weight: 800; }
            .app-body .digivo-admin-breadcrumbs { margin-bottom: 0.7rem; color: var(--digivo-muted); font-size: 0.75rem; }
            .app-body .digivo-admin-toolbar { padding: 0.75rem; border: 1px solid var(--digivo-border); border-radius: 7px; background: #fff; }
            .app-body .digivo-admin-card { overflow: hidden; border-radius: 10px; }
            .app-body .digivo-admin-card .card-header { padding: 0.95rem 1.1rem; }
            .app-body .uvote-profile-panel, .app-body .uvote-status-panel { background: #fff; }
            .app-body .uvote-meta-chip { border: 1px solid #d8e7e1; border-radius: 999px; background: #f1f8f5; color: #416258; }
            .app-body .uvote-meta-chip i, .app-body .uvote-election-meta-item i { color: var(--digivo-accent); }
            .app-body .uvote-profile-highlight, .app-body .uvote-summary-tile { border-color: var(--digivo-border); border-radius: 8px; background: #f5faf8; }
            .app-body .uvote-election-card, .app-body .uvote-voting-hub-card { border-radius: 10px; background: #fff; }
            .app-body .uvote-position-card__header { background: #f5faf8; }
            .app-body .uvote-choice-card:hover { border-color: #9fc6b9; box-shadow: 0 7px 18px rgba(25, 58, 49, 0.08); }
            .app-body .uvote-choice-card.is-selected { border-color: var(--digivo-accent) !important; background: #eff8f4 !important; box-shadow: 0 7px 18px rgba(23, 111, 95, 0.12); }
            .app-body :is(button, a, input, select, textarea):focus-visible { outline: 3px solid rgba(23, 111, 95, 0.28); outline-offset: 2px; }
            @media (max-width: 767.98px) {
                .app-body .navbar { min-height: 62px; }
                .app-body .container { --bs-gutter-x: 1.5rem; }
                .app-body .digivo-admin-header { padding-bottom: 0.8rem; }
                .app-body .table-responsive { border: 1px solid var(--digivo-border); border-radius: 8px; }
            }
        </style>
    </head>
    <body class="app-body">
        <div class="min-vh-100">
            @include('layouts.navigation')
            <div class="container pt-3">
                @include('components.cspc-branding', ['compact' => true])
            </div>

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white border-bottom">
                    <div class="container py-3">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
