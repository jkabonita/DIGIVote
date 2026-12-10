// Import Firebase modules from CDN
import { initializeApp } from 'https://www.gstatic.com/firebasejs/10.8.0/firebase-app.js';
import { getAuth, signInWithPopup, GoogleAuthProvider } from 'https://www.gstatic.com/firebasejs/10.8.0/firebase-auth.js';

// Firebase configuration
const firebaseConfig = window.googleAuthConfig?.firebase;
const firebaseConfigured = Boolean(firebaseConfig?.apiKey && firebaseConfig?.authDomain && firebaseConfig?.projectId);

// Initialize Firebase
const app = firebaseConfigured ? initializeApp(firebaseConfig) : null;
const auth = app ? getAuth(app) : null;
const provider = new GoogleAuthProvider();

// Restrict to CSPC email domains
provider.setCustomParameters({
    hd: 'my.cspc.edu.ph' // Hosted domain restriction
});

// Button state management
const googleBtn = document.getElementById('googleSignInBtn');
const googleBtnText = document.getElementById('googleBtnText');

const ButtonState = {
    setLoading() {
        googleBtn.disabled = true;
        googleBtn.innerHTML = `
            <svg class="animate-spin spinner-svg" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span>Signing in...</span>
        `;
    },
    
    setDefault() {
        googleBtn.disabled = false;
        // Re-fetch the original button content
        fetch(window.location.href)
            .then(response => response.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const originalBtn = doc.getElementById('googleSignInBtn');
                if (originalBtn) {
                    googleBtn.innerHTML = originalBtn.innerHTML;
                }
            })
            .catch(() => {
                // Fallback if fetch fails
                googleBtn.innerHTML = `
                    <svg class="google-logo" width="18" height="18" viewBox="0 0 24 24">
                        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                        <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                    </svg>
                    <span id="googleBtnText">Sign in with your CSPC Email</span>
                `;
            });
    }
};

// Email validation
function isValidCSPCEmail(email) {
    const lowerEmail = email.toLowerCase();
    return lowerEmail.endsWith('@my.cspc.edu.ph') || lowerEmail.endsWith('@cspc.edu.ph');
}

// Backend authentication
async function authenticateWithBackend(user) {
    const payload = {
        google_id: user.uid,
        email: user.email,
        name: user.displayName,
        avatar: user.photoURL
    };
    
    console.log('Sending user data to backend:', payload);

    const response = await fetch(window.googleAuthConfig.callbackUrl, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': window.googleAuthConfig.csrfToken,
            'Accept': 'application/json'
        },
        body: JSON.stringify(payload)
    });

    console.log('Backend response status:', response.status);
    
    let data;
    try {
        data = await response.json();
        console.log('Backend response data:', data);
    } catch (parseError) {
        console.error('Failed to parse backend response:', parseError);
        const text = await response.text();
        console.error('Raw response:', text);
        throw new Error('Invalid response from server');
    }

    if (response.ok && data.redirect) {
        console.log('Redirecting to:', data.redirect);
        window.location.href = data.redirect;
        return;
    }

    // Handle error response
    console.error('Backend authentication failed:', { status: response.status, data });
    
    let errorMessage = 'Authentication failed. Please try again.';
    
    if (data.message) {
        errorMessage = data.message;
    }
    
    if (data.errors) {
        console.error('Validation errors:', data.errors);
        errorMessage += '\n\nErrors:\n' + Object.entries(data.errors)
            .map(([field, messages]) => `${field}: ${messages.join(', ')}`)
            .join('\n');
    }
    
    if (data.error && data.error !== data.message) {
        console.error('Additional error info:', data.error);
        errorMessage += '\n\nDetails: ' + data.error;
    }
    
    throw new Error(errorMessage);
}

// Main sign-in handler
async function handleGoogleSignIn() {
    console.log('Google Sign-In button clicked');
    ButtonState.setLoading();

    try {
        console.log('Initiating Firebase sign-in popup...');
        const result = await signInWithPopup(auth, provider);
        const user = result.user;
        
        console.log('Firebase sign-in successful:', {
            uid: user.uid,
            email: user.email,
            displayName: user.displayName
        });

        // Validate email domain
        if (!isValidCSPCEmail(user.email)) {
            console.error('Invalid email domain:', user.email);
            alert('Only @my.cspc.edu.ph or @cspc.edu.ph emails are allowed.');
            await auth.signOut();
            ButtonState.setDefault();
            return;
        }

        // Authenticate with backend
        await authenticateWithBackend(user);
        
    } catch (error) {
        console.error('Google Sign-In Error:', {
            code: error.code,
            message: error.message,
            stack: error.stack
        });
        
        // Handle specific error codes
        if (error.code === 'auth/popup-closed-by-user') {
            console.log('User closed the popup');
        } else if (error.code === 'auth/cancelled-popup-request') {
            console.log('Multiple popup requests cancelled');
        } else {
            const errorMsg = 'Sign-in failed: ' + (error.message || 'Unknown error');
            console.error(errorMsg);
            alert(errorMsg);
        }
        
        ButtonState.setDefault();
    }
}

// Attach event listener
if (googleBtn && auth) {
    googleBtn.addEventListener('click', handleGoogleSignIn);
} else if (googleBtn) {
    googleBtn.disabled = true;
    googleBtn.title = 'Google sign-in is not configured.';
}
