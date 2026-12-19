<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name') }}</title>
        @if (file_exists(public_path('build/manifest.json')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="{{ asset('css/digivo.css') }}" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    </head>
    <body>
        <style>
            :root {
                color-scheme: light;
                --home-ink: #172b3a;
                --home-muted: #5d6b78;
                --home-line: #dce4e9;
                --home-blue: #1769aa;
                --home-blue-dark: #105485;
                --home-green: #16745b;
            }
            * { box-sizing: border-box; }
            body {
                min-height: 100vh;
                margin: 0;
                background: #f4f7f8;
                color: var(--home-ink);
                font-family: 'Instrument Sans', 'Segoe UI', Arial, sans-serif;
                -webkit-font-smoothing: antialiased;
            }
            .home-shell { min-height: 100vh; display: flex; flex-direction: column; }
            .site-header { border-bottom: 1px solid var(--home-line); background: #fff; }
            .site-header-inner, .home-main, .footer-inner { width: min(100% - 48px, 1180px); margin: 0 auto; }
            .site-header-inner { min-height: 72px; display: flex; align-items: center; justify-content: space-between; gap: 24px; }
            .brand-lockup { display: inline-flex; align-items: center; gap: 12px; color: var(--home-ink); text-decoration: none; min-width: 0; }
            .brand-lockup img { width: 48px; height: 42px; object-fit: contain; }
            .brand-name { display: block; font-weight: 800; font-size: 1rem; line-height: 1.2; }
            .brand-description { display: block; color: var(--home-muted); font-size: 0.78rem; margin-top: 3px; }
            .header-actions { display: flex; align-items: center; gap: 22px; }
            .header-link { color: var(--home-blue-dark); font-weight: 650; text-decoration: none; white-space: nowrap; }
            .header-link:hover { color: var(--home-blue); text-decoration: underline; text-underline-offset: 4px; }
            .home-main { flex: 1; padding: 68px 0 52px; }
            .intro-grid { display: grid; grid-template-columns: minmax(0, 1.35fr) minmax(280px, 0.65fr); gap: 64px; align-items: center; }
            .eyebrow { display: inline-flex; align-items: center; gap: 9px; color: var(--home-green); font-size: 0.78rem; font-weight: 750; text-transform: uppercase; }
            .eyebrow-mark { width: 28px; height: 28px; display: inline-grid; place-items: center; border-radius: 7px; background: #e5f3ee; }
            .hero-title { max-width: 680px; margin: 20px 0; color: var(--home-ink); font-size: 3.25rem; line-height: 1.08; font-weight: 800; }
            .hero-accent { display: block; color: var(--home-blue); }
            .hero-subtitle { max-width: 620px; margin: 0; color: var(--home-muted); font-size: 1.08rem; line-height: 1.7; }
            .access-panel { display: grid; gap: 11px; padding: 26px; background: #fff; border: 1px solid var(--home-line); border-radius: 16px; box-shadow: 0 8px 24px rgba(23, 43, 58, 0.04); }
            .access-label { margin: 0; color: var(--home-ink); font-size: 1.15rem; font-weight: 750; }
            .access-helper { margin: -4px 0 7px; color: var(--home-muted); font-size: 0.87rem; line-height: 1.6; }
            .campus-email-note { margin: 1px 0 0; color: var(--home-muted); font-size: 0.75rem; text-align: center; }
            .btn-modern {
                min-height: 50px; width: 100%; padding: 12px 18px; border: 1px solid transparent; border-radius: 7px;
                font: inherit; font-size: 0.94rem; font-weight: 700; text-decoration: none; cursor: pointer;
                display: inline-flex; align-items: center; justify-content: center; gap: 10px;
                transition: background-color 150ms ease, border-color 150ms ease, color 150ms ease, box-shadow 150ms ease;
            }
            .btn-primary-gradient { background: var(--home-blue); color: #fff; }
            .btn-primary-gradient:hover { background: var(--home-blue-dark); color: #fff; }
            .btn-outline-modern, .btn-google-modern { background: #fff; border-color: #bccbd4; color: var(--home-ink); }
            .btn-outline-modern:hover, .btn-google-modern:hover { background: #f1f6f8; border-color: #718896; color: var(--home-ink); }
            .btn-modern:focus-visible, .header-link:focus-visible, .brand-lockup:focus-visible { outline: 3px solid #edaa44; outline-offset: 3px; }
            .election-section { margin-top: 48px; padding: 24px 28px; border: 1px solid var(--home-line); border-radius: 14px; background: #fff; }
            .section-heading { display: flex; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 18px; }
            .section-heading h2 { margin: 0; color: var(--home-ink); font-size: 1.1rem; font-weight: 750; }
            .section-caption { margin: 5px 0 0; color: var(--home-muted); font-size: 0.9rem; }
            .status-badge-live { display: inline-flex; align-items: center; gap: 8px; padding: 6px 10px; border-radius: 5px; background: #e5f3ee; color: #126149; font-size: 0.75rem; font-weight: 750; }
            .status-badge-live .pulse { width: 7px; height: 7px; border-radius: 50%; background: currentColor; }
            .election-content { padding: 20px 0 0; border-top: 1px solid #e7edf0; }
            .election-title { margin: 0 0 8px; color: var(--home-ink); font-size: 1.35rem; font-weight: 750; }
            .election-description { max-width: 760px; margin: 0 0 20px; color: var(--home-muted); line-height: 1.65; }
            .info-list { display: flex; flex-wrap: wrap; gap: 12px 32px; margin: 0 0 20px; }
            .info-row-modern { display: flex; align-items: center; gap: 10px; color: var(--home-muted); font-size: 0.9rem; }
            .info-icon-modern { color: var(--home-green); font-size: 1rem; }
            .alert-info-modern { display: flex; align-items: center; gap: 10px; color: #315e75; font-size: 0.92rem; }
            .no-election-state { display: flex; align-items: center; gap: 18px; padding: 20px 0 0; border-top: 1px solid #e7edf0; }
            .no-election-icon { width: 46px; height: 46px; flex: 0 0 46px; display: grid; place-items: center; border-radius: 8px; background: #e9f0f3; color: #486878; font-size: 1.25rem; }
            .no-election-state h3 { margin: 0 0 4px; color: var(--home-ink); font-size: 1rem; font-weight: 750; }
            .no-election-state p { margin: 0; color: var(--home-muted); font-size: 0.92rem; line-height: 1.55; }
            .secure-warning-modern { margin-top: 4px; padding: 11px 12px; display: flex; align-items: flex-start; gap: 9px; border: 1px solid #e8c981; border-radius: 6px; background: #fff8e8; color: #75520c; font-size: 0.83rem; line-height: 1.45; }
            .voting-guide { margin-top: 38px; }
            .guide-title { margin: 0 0 18px; font-size: 0.78rem; color: var(--home-muted); font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; }
            .guide-steps { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 32px; padding: 0; margin: 0; list-style: none; }
            .guide-step { display: flex; align-items: flex-start; gap: 13px; }
            .step-number { flex: 0 0 30px; width: 30px; height: 30px; display: grid; place-items: center; color: var(--home-blue-dark); background: #e5edf3; border-radius: 50%; font-size: 0.8rem; font-weight: 750; }
            .step-title { margin: 2px 0 5px; color: var(--home-ink); font-size: 0.93rem; font-weight: 700; }
            .step-description { margin: 0; color: var(--home-muted); font-size: 0.85rem; line-height: 1.6; }
            .site-footer { border-top: 1px solid var(--home-line); background: #fff; }
            .footer-inner { min-height: 64px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px 24px; color: var(--home-muted); font-size: 0.82rem; }
            .footer-inner strong { color: var(--home-ink); }
            @media (max-width: 760px) {
                .site-header-inner, .home-main, .footer-inner { width: min(100% - 32px, 1180px); }
                .site-header-inner { min-height: 64px; }
                .brand-lockup img { width: 36px; height: 36px; }
                .brand-description { display: none; }
                .header-actions { gap: 14px; }
                .home-main { padding: 42px 0 36px; }
                .intro-grid { grid-template-columns: 1fr; gap: 30px; }
                .hero-title { margin-top: 16px; font-size: 2.35rem; }
                .hero-subtitle { font-size: 1rem; }
                .access-panel { max-width: none; padding: 22px; }
                .election-section { margin-top: 28px; padding: 22px; }
                .no-election-state { align-items: flex-start; gap: 12px; }
                .guide-steps { grid-template-columns: 1fr; gap: 20px; }
                .footer-inner { min-height: 70px; padding: 13px 0; }
            }
            @media (prefers-reduced-motion: reduce) {
                *, *::before, *::after { scroll-behavior: auto !important; transition-duration: 0.01ms !important; }
            }
        </style>
        <div class="home-shell">
            <header class="site-header">
                <div class="site-header-inner">
                    <a class="brand-lockup" href="{{ url('/') }}" aria-label="{{ config('app.name') }} home">
                        <img src="{{ asset('logo/image_345de637.png') }}" alt="">
                        <span>
                            <span class="brand-name">DEJAVOTE</span>
                            <span class="brand-description">Campus elections, made clear</span>
                        </span>
                    </a>
                    <nav class="header-actions" aria-label="Main navigation">
                        <a class="header-link" href="{{ route('about') }}">About</a>
                        <a class="header-link" href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right me-1"></i> Sign in</a>
                    </nav>
                </div>
            </header>
            <main class="home-main">
                <section class="intro-grid" aria-labelledby="home-title">
                    <div>
                        <div class="eyebrow"><span class="eyebrow-mark"><i class="bi bi-shield-check"></i></span>Secure campus elections</div>
                        <h1 id="home-title" class="hero-title">
                            Your campus. Your voice.
                            <span class="hero-accent">Make your vote count.</span>
                        </h1>

                    </div>

                    <div class="access-panel" aria-label="Account access">
                        <h2 class="access-label">Your next step starts here</h2>
                        <p class="access-helper">Sign in to your account or join your campus voting community.</p>
                        <a href="{{ route('login') }}" class="btn-modern btn-primary-gradient">
                            <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Sign in to vote
                        </a>
                        <a href="{{ route('register') }}" class="btn-modern btn-outline-modern">
                            <i class="bi bi-person-plus" aria-hidden="true"></i> Create an account
                        </a>
                        <button type="button" id="googleSignInBtnHome" class="btn-modern btn-google-modern">
                            <svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                            </svg>
                            <span>Continue with CSPC email</span>
                        </button>
                        <p class="campus-email-note">Use your @my.cspc.edu.ph or @cspc.edu.ph email</p>
                        <div id="secureContextWarning" class="secure-warning-modern" style="display: none;" role="alert">
                            <i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i>
                            <span><strong>Secure browser required:</strong> Use Chrome, Safari, or Edge for Google Sign-In.</span>
                        </div>
                    </div>
                </section>

                <section class="election-section" aria-labelledby="election-section-title">
                    <div class="section-heading">
                        <div>
                            <h2 id="election-section-title">Election status</h2>
                            <p class="section-caption">Current campus voting information</p>
                        </div>
                        @if ($activeElection)
                            <span class="status-badge-live"><span class="pulse" aria-hidden="true"></span>Live now</span>
                        @endif
                    </div>

                    @if($activeElection)
                        <div class="election-content">
                            <h3 class="election-title">{{ $activeElection->title }}</h3>
                            @if($activeElection->description)
                                <p class="election-description">{{ $activeElection->description }}</p>
                            @endif
                            <div class="info-list">
                                <div class="info-row-modern">
                                    <i class="bi bi-calendar-check info-icon-modern" aria-hidden="true"></i>
                                    <span><strong>Starts</strong> {{ \Carbon\Carbon::parse($activeElection->start_date)->format('M d, Y g:i A') }}</span>
                                </div>
                                <div class="info-row-modern">
                                    <i class="bi bi-calendar-x info-icon-modern" aria-hidden="true"></i>
                                    <span><strong>Ends</strong> {{ \Carbon\Carbon::parse($activeElection->end_date)->format('M d, Y g:i A') }}</span>
                                </div>
                            </div>
                            <div class="alert-info-modern">
                                <i class="bi bi-info-circle-fill" aria-hidden="true"></i>
                                <span><strong>Ready to vote?</strong> Sign in with your CSPC email to cast your ballot securely.</span>
                            </div>
                        </div>
                    @else
                        <div class="no-election-state">
                            <div class="no-election-icon" aria-hidden="true"><i class="bi bi-calendar2-check"></i></div>
                            <div>
                                <h3>No election is live right now</h3>
                                <p>There are no open ballots at the moment. Check back when the next campus election is announced.</p>
                            </div>
                        </div>
                    @endif
                </section>

                <section class="voting-guide" aria-labelledby="guide-heading">
                    <h2 id="guide-heading" class="guide-title">A simple path to your ballot</h2>
                    <ol class="guide-steps">
                        <li class="guide-step">
                            <span class="step-number" aria-hidden="true">1</span>
                            <div><h3 class="step-title">Sign in</h3><p class="step-description">Access your account and find available campus elections.</p></div>
                        </li>
                        <li class="guide-step">
                            <span class="step-number" aria-hidden="true">2</span>
                            <div><h3 class="step-title">Choose your candidates</h3><p class="step-description">Review each position and make your selections.</p></div>
                        </li>
                        <li class="guide-step">
                            <span class="step-number" aria-hidden="true">3</span>
                            <div><h3 class="step-title">Review and submit</h3><p class="step-description">Check your choices before confirming your ballot.</p></div>
                        </li>
                    </ol>
                </section>
            </main>

            <footer class="site-footer">
                <div class="footer-inner">
                    <span><strong>DEJAVOTE</strong> &copy; {{ now()->year }}</span>
                    <span>Secure and transparent student elections</span>
                </div>
            </footer>
        </div>

        <!-- Firebase Google Sign-In Script -->
        <script type="module">
            // Check if browser supports secure context (HTTPS or localhost)
            const isSecureContext = window.isSecureContext || window.location.protocol === 'https:' || window.location.hostname === 'localhost';
            const googleBtn = document.getElementById('googleSignInBtnHome');
            const warningDiv = document.getElementById('secureContextWarning');
            const firebaseConfig = {{ Illuminate\Support\Js::from(config('firebase')) }};

            if (!isSecureContext) {
                // Disable button and show warning
                if (googleBtn) {
                    googleBtn.disabled = true;
                    googleBtn.classList.add('opacity-50');
                    googleBtn.style.cursor = 'not-allowed';
                }
                if (warningDiv) {
                    warningDiv.style.display = 'block';
                }
                console.warn('Google Sign-In disabled: Not in a secure context (HTTPS required)');
            } else if (!firebaseConfig.apiKey || !firebaseConfig.authDomain || !firebaseConfig.projectId) {
                if (googleBtn) {
                    googleBtn.disabled = true;
                    googleBtn.title = 'Google sign-in is not configured.';
                }
            } else {
                // Import Firebase modules from CDN
                const { initializeApp } = await import('https://www.gstatic.com/firebasejs/10.8.0/firebase-app.js');
                const { getAuth, signInWithPopup, GoogleAuthProvider } = await import('https://www.gstatic.com/firebasejs/10.8.0/firebase-auth.js');


                // Initialize Firebase
                const app = initializeApp(firebaseConfig);
                const auth = getAuth(app);
                const provider = new GoogleAuthProvider();

                // Restrict to CSPC email domains
                provider.setCustomParameters({
                    hd: 'my.cspc.edu.ph'
                });

                // Handle Google Sign-In button click
                if (googleBtn) {
                    googleBtn.addEventListener('click', async function() {
                    googleBtn.disabled = true;
                    googleBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Signing in...';

                    try {
                        const result = await signInWithPopup(auth, provider);
                        const user = result.user;

                        // Validate email domain
                        const email = user.email.toLowerCase();
                        if (!email.endsWith('@my.cspc.edu.ph') && !email.endsWith('@cspc.edu.ph')) {
                            alert('Only @my.cspc.edu.ph or @cspc.edu.ph emails are allowed.');
                            await auth.signOut();
                            location.reload();
                            return;
                        }

                        // Send to backend
                        const response = await fetch('{{ route('auth.google.callback') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                google_id: user.uid,
                                email: user.email,
                                name: user.displayName,
                                avatar: user.photoURL
                            })
                        });

                        const data = await response.json();

                        if (response.ok && data.redirect) {
                            window.location.href = data.redirect;
                        } else {
                            alert(data.message || 'Authentication failed. Please try again.');
                            location.reload();
                        }
                    } catch (error) {
                        if (error.code !== 'auth/popup-closed-by-user' && error.code !== 'auth/cancelled-popup-request') {
                            alert('Sign-in failed: ' + (error.message || 'Unknown error'));
                        }
                        location.reload();
                    }
                    });
                }
            }
        </script>
    </body>
</html>

