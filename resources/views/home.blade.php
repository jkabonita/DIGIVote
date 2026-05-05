<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name') }}</title>

        @if (file_exists(public_path('build/manifest.json')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        @else
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        @endif
    </head>
    <body class="bg-light">
        <style>
            .uvote-hero {
                background: radial-gradient(1200px 500px at 10% 10%, rgba(13,110,253,.18), transparent 60%),
                            radial-gradient(900px 420px at 90% 20%, rgba(25,135,84,.14), transparent 55%),
                            linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
                border: 1px solid rgba(0,0,0,.06);
            }
            .uvote-pill {
                display: inline-flex;
                align-items: center;
                gap: .5rem;
                padding: .4rem .75rem;
                border-radius: 999px;
                background: rgba(13,110,253,.08);
                border: 1px solid rgba(13,110,253,.15);
                color: #0d6efd;
                font-weight: 600;
                font-size: .85rem;
            }
            .uvote-feature {
                border: 1px solid rgba(0,0,0,.08);
                background: #fff;
                transition: transform .12s ease, box-shadow .12s ease;
            }
            .uvote-feature:hover {
                transform: translateY(-2px);
                box-shadow: 0 .5rem 1.25rem rgba(0,0,0,.08);
            }
            .uvote-icon {
                width: 44px;
                height: 44px;
                border-radius: 12px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                background: rgba(0,0,0,.04);
                border: 1px solid rgba(0,0,0,.06);
                font-size: 1.25rem;
            }
        </style>

        <div class="container py-5 py-lg-6">
            <div class="row justify-content-center">
                <div class="col-xl-10">
                    <div class="card shadow-sm uvote-hero overflow-hidden">
                        <div class="card-body p-4 p-md-5">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                                <div>
                                    <div class="uvote-pill mb-2">
                                        <i class="bi bi-shield-check" aria-hidden="true"></i> Secure campus elections
                                    </div>
                                    <h1 class="display-6 fw-semibold mb-2">{{ config('app.name') }}</h1>
                                    <div class="text-muted">
                                        A simple, audit-friendly voting system for creating elections, verifying students, and publishing results.
                                    </div>
                                </div>
                                <div>
                                    <div class="d-flex gap-2 flex-wrap">
                                        <a class="btn btn-outline-secondary" href="{{ route('login') }}">Log in</a>
                                        <a class="btn btn-primary" href="{{ route('register') }}">Register</a>
                                        <button type="button" id="googleSignInBtnHome" class="btn btn-outline-primary d-flex align-items-center gap-2">
                                            <svg width="18" height="18" viewBox="0 0 24 24">
                                                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                                                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                                            </svg>
                                            <span>Sign in with CSPC Email</span>
                                        </button>
                                    </div>
                                    <div id="secureContextWarning" class="alert alert-warning mt-2 mb-0 small" style="display: none;">
                                        <i class="bi bi-exclamation-triangle-fill"></i>
                                        <strong>Secure browser required:</strong> Please open this page in Chrome, Safari, or Edge to use Google Sign-In.
                                    </div>
                                </div>
                            </div>

                            @if($activeElection)
                                <!-- Active Election Information -->
                                <div class="row g-3 mt-4">
                                    <div class="col-12">
                                        <div class="card uvote-feature">
                                            <div class="card-body p-4">
                                                <div class="d-flex align-items-start gap-3 mb-3">
                                                    <div class="uvote-icon bg-success bg-opacity-10 border-success" aria-hidden="true">
                                                        <i class="bi bi-calendar-check text-success"></i>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                                                            <div>
                                                                <h3 class="h5 fw-semibold mb-1">{{ $activeElection->title }}</h3>
                                                                <span class="badge bg-success">
                                                                    <i class="bi bi-circle-fill" style="font-size: 0.5rem;"></i> Live Now
                                                                </span>
                                                            </div>
                                                        </div>
                                                        @if($activeElection->description)
                                                            <p class="text-muted mt-3 mb-0">{{ $activeElection->description }}</p>
                                                        @endif
                                                    </div>
                                                </div>
                                                
                                                <div class="row g-3 mt-2">
                                                    <div class="col-md-6">
                                                        <div class="d-flex align-items-center gap-2 text-muted small">
                                                            <i class="bi bi-calendar3"></i>
                                                            <div>
                                                                <div class="fw-semibold text-dark">Start Date</div>
                                                                <div>{{ \Carbon\Carbon::parse($activeElection->start_date)->format('M d, Y g:i A') }}</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="d-flex align-items-center gap-2 text-muted small">
                                                            <i class="bi bi-calendar-x"></i>
                                                            <div>
                                                                <div class="fw-semibold text-dark">End Date</div>
                                                                <div>{{ \Carbon\Carbon::parse($activeElection->end_date)->format('M d, Y g:i A') }}</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="alert alert-info mt-3 mb-0 d-flex align-items-center gap-2">
                                                    <i class="bi bi-info-circle-fill"></i>
                                                    <div class="small">
                                                        <strong>Ready to vote?</strong> Sign in with your CSPC email to cast your ballot.
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <!-- No Active Election -->
                                <div class="row g-3 mt-4">
                                    <div class="col-12">
                                        <div class="card uvote-feature">
                                            <div class="card-body p-4 text-center">
                                                <div class="uvote-icon bg-light mx-auto mb-3" aria-hidden="true">
                                                    <i class="bi bi-calendar-x text-muted"></i>
                                                </div>
                                                <h3 class="h5 fw-semibold mb-2">No Active Election</h3>
                                                <p class="text-muted mb-0">There are currently no live elections. Check back later or contact your administrator.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <div class="mt-4"></div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4 text-muted small">
                        <div>{{ config('app.name') }} • {{ now()->year }}</div>
                        <div>Built for fast, transparent student elections.</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Firebase Google Sign-In Script -->
        <script type="module">
            // Check if browser supports secure context (HTTPS or localhost)
            const isSecureContext = window.isSecureContext || window.location.protocol === 'https:' || window.location.hostname === 'localhost';
            const googleBtn = document.getElementById('googleSignInBtnHome');
            const warningDiv = document.getElementById('secureContextWarning');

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
            } else {
                // Import Firebase modules from CDN
                const { initializeApp } = await import('https://www.gstatic.com/firebasejs/10.8.0/firebase-app.js');
                const { getAuth, signInWithPopup, GoogleAuthProvider } = await import('https://www.gstatic.com/firebasejs/10.8.0/firebase-auth.js');

                // Firebase configuration
                const firebaseConfig = {
                    apiKey: "AIzaSyDrRadPWR2gkPVmkQxn8AtyIFyEPwtSpSs",
                    authDomain: "dejavote.firebaseapp.com",
                    projectId: "dejavote",
                    storageBucket: "dejavote.firebasestorage.app",
                    messagingSenderId: "269834131806",
                    appId: "1:269834131806:web:d4ede7f9c7377408e457cf",
                    measurementId: "G-VGVWPEEMED"
                };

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

