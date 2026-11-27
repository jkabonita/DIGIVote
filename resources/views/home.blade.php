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
            body {
                background: #0d6efd;
                min-height: 100vh;
                font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            }
            .hero-container {
                min-height: 100vh;
                display: flex;
                align-items: center;
                padding: 2rem 0;
            }
            .hero-card {
                background: white;
                border-radius: 1.5rem;
                box-shadow: 0 20px 60px rgba(0,0,0,0.15);
                overflow: hidden;
                border: none;
            }
            .hero-badge {
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
                padding: 0.5rem 1rem;
                border-radius: 999px;
                background: rgba(13, 110, 253, 0.15);
                border: 1.5px solid rgba(13, 110, 253, 0.3);
                color: #0d6efd;
                font-weight: 700;
                font-size: 0.875rem;
                letter-spacing: 0.025em;
            }
            .hero-title {
                font-size: 2.5rem;
                font-weight: 800;
                color: #0d6efd;
                margin-bottom: 0.75rem;
                line-height: 1.2;
            }
            .hero-subtitle {
                color: #64748b;
                font-size: 1.05rem;
                line-height: 1.6;
            }
            .btn-modern {
                padding: 0.875rem 1.75rem;
                border-radius: 0.75rem;
                font-weight: 600;
                font-size: 0.95rem;
                transition: all 0.2s ease;
                border: none;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 0.5rem;
            }
            .btn-primary-gradient {
                background: #0d6efd;
                color: white;
                box-shadow: 0 4px 12px rgba(13, 110, 253, 0.4);
            }
            .btn-primary-gradient:hover {
                background: #0b5ed7;
                box-shadow: 0 6px 20px rgba(13, 110, 253, 0.5);
                transform: translateY(-2px);
                color: white;
            }
            .btn-outline-modern {
                background: white;
                color: #0d6efd;
                border: 2px solid #0d6efd;
            }
            .btn-outline-modern:hover {
                background: #0d6efd;
                color: white;
                transform: translateY(-2px);
                box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3);
            }
            .btn-google-modern {
                background: white;
                color: #2d3748;
                border: 2px solid #e2e8f0;
                box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            }
            .btn-google-modern:hover {
                border-color: #cbd5e0;
                box-shadow: 0 4px 12px rgba(0,0,0,0.12);
                transform: translateY(-2px);
                color: #2d3748;
            }
            .election-card-modern {
                background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
                border: 2px solid #e2e8f0;
                border-radius: 1.25rem;
                padding: 2rem;
                transition: all 0.3s ease;
            }
            .election-card-modern:hover {
                border-color: #0d6efd;
                box-shadow: 0 8px 24px rgba(13, 110, 253, 0.15);
                transform: translateY(-4px);
            }
            .status-badge-live {
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
                padding: 0.5rem 1rem;
                background: #198754;
                color: white;
                border-radius: 999px;
                font-weight: 700;
                font-size: 0.875rem;
                box-shadow: 0 4px 12px rgba(25, 135, 84, 0.3);
            }
            .status-badge-live .pulse {
                width: 8px;
                height: 8px;
                background: white;
                border-radius: 50%;
                animation: pulse 2s infinite;
            }
            @keyframes pulse {
                0%, 100% { opacity: 1; }
                50% { opacity: 0.5; }
            }
            .info-row-modern {
                display: flex;
                align-items: center;
                gap: 0.75rem;
                padding: 1rem;
                background: white;
                border-radius: 0.75rem;
                border: 1px solid #e2e8f0;
            }
            .info-icon-modern {
                width: 40px;
                height: 40px;
                border-radius: 0.625rem;
                display: flex;
                align-items: center;
                justify-content: center;
                background: rgba(13, 110, 253, 0.1);
                color: #0d6efd;
                font-size: 1.25rem;
            }
            .alert-info-modern {
                background: #cfe2ff;
                border: 2px solid #0d6efd;
                border-radius: 0.875rem;
                padding: 1rem 1.25rem;
                display: flex;
                align-items: center;
                gap: 0.875rem;
                color: #084298;
            }
            .alert-info-modern i {
                font-size: 1.5rem;
            }
            .no-election-card {
                text-align: center;
                padding: 3rem 2rem;
                background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
                border: 2px dashed #cbd5e0;
                border-radius: 1.25rem;
            }
            .no-election-icon {
                width: 80px;
                height: 80px;
                margin: 0 auto 1.5rem;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                background: #f1f5f9;
                color: #94a3b8;
                font-size: 2.5rem;
            }
            .footer-modern {
                margin-top: 2rem;
                padding-top: 1.5rem;
                border-top: 2px solid rgba(255,255,255,0.2);
                display: flex;
                justify-content: space-between;
                align-items: center;
                flex-wrap: wrap;
                gap: 1rem;
                color: rgba(255,255,255,0.9);
                font-size: 0.9rem;
            }
            .secure-warning-modern {
                background: #fef3c7;
                border: 2px solid #fbbf24;
                border-radius: 0.75rem;
                padding: 0.875rem 1rem;
                display: flex;
                align-items: center;
                gap: 0.75rem;
                color: #92400e;
                font-size: 0.875rem;
                margin-top: 0.75rem;
            }
        </style>

        <div class="hero-container">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-10 col-lg-11">
                        <div class="card hero-card">
                            <div class="card-body p-4 p-md-5">
                                <!-- Header Section -->
                                <div class="row align-items-center g-4 mb-5">
                                    <div class="col-lg-7">
                                        <div class="hero-badge mb-3">
                                            <i class="bi bi-shield-check"></i>
                                            <span>SECURE CAMPUS ELECTIONS</span>
                                        </div>
                                        <h1 class="hero-title">{{ config('app.name') }}</h1>
                                        <p class="hero-subtitle">
                                            A modern, secure, and transparent voting platform designed for creating elections, verifying students, and publishing real-time results.
                                        </p>
                                    </div>
                                    <div class="col-lg-5">
                                        <div class="d-flex flex-column gap-3">
                                            <a href="{{ route('login') }}" class="btn btn-modern btn-outline-modern">
                                                <i class="bi bi-box-arrow-in-right"></i>
                                                Sign In to Dashboard
                                            </a>
                                            <a href="{{ route('register') }}" class="btn btn-modern btn-primary-gradient">
                                                <i class="bi bi-person-plus"></i>
                                                Create New Account
                                            </a>
                                            <button type="button" id="googleSignInBtnHome" class="btn btn-modern btn-google-modern">
                                                <svg width="20" height="20" viewBox="0 0 24 24">
                                                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                                                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                                                </svg>
                                                <span>Continue with CSPC Email</span>
                                            </button>
                                            <div id="secureContextWarning" class="secure-warning-modern" style="display: none;">
                                                <i class="bi bi-exclamation-triangle-fill"></i>
                                                <span><strong>Secure browser required:</strong> Please use Chrome, Safari, or Edge for Google Sign-In.</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                @if($activeElection)
                                    <!-- Active Election -->
                                    <div class="election-card-modern">
                                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
                                            <div>
                                                <h2 class="h3 fw-bold mb-2" style="color: #1e293b;">{{ $activeElection->title }}</h2>
                                                <div class="status-badge-live">
                                                    <span class="pulse"></span>
                                                    <span>LIVE NOW</span>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        @if($activeElection->description)
                                            <p class="text-muted mb-4" style="font-size: 1rem; line-height: 1.6;">{{ $activeElection->description }}</p>
                                        @endif
                                        
                                        <div class="row g-3 mb-4">
                                            <div class="col-md-6">
                                                <div class="info-row-modern">
                                                    <div class="info-icon-modern">
                                                        <i class="bi bi-calendar-check"></i>
                                                    </div>
                                                    <div>
                                                        <div class="fw-semibold text-dark" style="font-size: 0.875rem;">Start Date</div>
                                                        <div class="text-muted" style="font-size: 0.9rem;">{{ \Carbon\Carbon::parse($activeElection->start_date)->format('M d, Y g:i A') }}</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="info-row-modern">
                                                    <div class="info-icon-modern">
                                                        <i class="bi bi-calendar-x"></i>
                                                    </div>
                                                    <div>
                                                        <div class="fw-semibold text-dark" style="font-size: 0.875rem;">End Date</div>
                                                        <div class="text-muted" style="font-size: 0.9rem;">{{ \Carbon\Carbon::parse($activeElection->end_date)->format('M d, Y g:i A') }}</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="alert-info-modern">
                                            <i class="bi bi-info-circle-fill"></i>
                                            <div>
                                                <strong>Ready to vote?</strong> Sign in with your CSPC email to cast your ballot securely.
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <!-- No Active Election -->
                                    <div class="no-election-card">
                                        <div class="no-election-icon">
                                            <i class="bi bi-calendar-x"></i>
                                        </div>
                                        <h3 class="h4 fw-bold mb-2" style="color: #475569;">No Active Election</h3>
                                        <p class="text-muted mb-0" style="font-size: 1rem;">There are currently no live elections. Check back later or contact your administrator for more information.</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="footer-modern">
                            <div>
                                <strong>{{ config('app.name') }}</strong> • {{ now()->year }}
                            </div>
                            <div>
                                Built for fast, transparent, and secure student elections
                            </div>
                        </div>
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

