<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\TemporaryPasswordMail;
use App\Models\College;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class GoogleAuthController extends Controller
{
    /**
     * Handle Google Sign-In callback from Firebase
     */
    public function callback(Request $request)
    {
        try {
            \Log::info('Google Sign-In callback received', [
                'request_data' => $request->all()
            ]);

            // Validate Firebase ID token data sent from frontend
            $request->validate([
                'google_id' => ['required', 'string'],
                'email' => ['required', 'string', 'email', 'regex:/@(?:my\\.)?cspc\\.edu\\.ph\\z/i'],
                'name' => ['required', 'string', 'max:255'],
                'avatar' => ['nullable', 'string', 'url'],
            ]);

            $googleId = $request->input('google_id');
            $email = Str::lower(trim($request->input('email')));
            $name = trim($request->input('name'));
            $avatar = $request->input('avatar');

            \Log::info('Google Sign-In validation passed', [
                'google_id' => $googleId,
                'email' => $email,
                'name' => $name
            ]);

            // Check if user already exists by Google ID
            $user = User::query()->where('google_id', $googleId)->first();

            if ($user) {
                // User exists with this Google ID - log them in
                \Log::info('Existing user found by Google ID', ['user_id' => $user->id]);
                Auth::login($user, true);
                return response()->json(['redirect' => route('elections.index')]);
            }

            // Check if user exists by email (existing account without Google)
            $user = User::query()->where('email', $email)->first();

            if ($user) {
                // Link Google account to existing user
                \Log::info('Existing user found by email, linking Google account', ['user_id' => $user->id]);
                $user->update([
                    'google_id' => $googleId,
                    'avatar' => $avatar,
                    'email_verified_at' => now(),
                ]);

                Auth::login($user, true);
                return response()->json(['redirect' => route('elections.index')]);
            }

            // New user - store Google data in session and redirect to profile completion
            \Log::info('New user, storing data in session for profile completion');
            session()->put('google_auth_data', [
                'google_id' => $googleId,
                'email' => $email,
                'name' => $name,
                'avatar' => $avatar,
            ]);

            return response()->json(['redirect' => route('auth.google.complete-profile')]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Google Sign-In validation failed', [
                'errors' => $e->errors(),
                'request_data' => $request->all()
            ]);
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Google Sign-In error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);
            return response()->json([
                'message' => 'An error occurred during sign-in. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Show profile completion form for new Google users
     */
    public function showCompleteProfile(): View|RedirectResponse
    {
        $googleData = session()->get('google_auth_data');

        if (!$googleData) {
            return redirect()->route('login')->with('status', 'Session expired. Please sign in again.');
        }

        // Exclude "Administration" college from profile completion for CCS voting system
        $colleges = College::query()
            ->where('name', '!=', 'Administration')
            ->orderBy('name')
            ->get();

        return view('auth.google-complete-profile', [
            'googleData' => $googleData,
            'colleges' => $colleges,
        ]);
    }

    /**
     * Complete profile and create user account
     */
    public function storeCompleteProfile(Request $request): RedirectResponse
    {
        $googleData = session()->get('google_auth_data');

        if (!$googleData) {
            return redirect()->route('login')->with('status', 'Session expired. Please sign in again.');
        }

        $request->validate([
            'college_id' => ['required', 'integer', 'exists:colleges,id'],
            'student_id' => ['required', 'string', 'max:20', 'unique:users,student_id'],
        ]);

        $studentId = trim($request->input('student_id'));
        $collegeId = (int)$request->input('college_id');

        // Generate temporary password for backup login
        $tempPassword = Str::random(12);
        $appName = config('app.name', 'DejaVote');

        // Create user account
        $user = User::create([
            'name' => $googleData['name'],
            'username' => $studentId,
            'email' => $googleData['email'],
            'student_id' => $studentId,
            'college_id' => $collegeId,
            'role' => 'voter',
            'is_default_admin' => false,
            'google_id' => $googleData['google_id'],
            'avatar' => $googleData['avatar'],
            'email_verified_at' => now(),
            'password' => Hash::make($tempPassword), // Set temporary password for backup login
        ]);

        event(new Registered($user));

        // Send temporary password email immediately (not queued)
        try {
            Mail::mailer('smtp')->send(new TemporaryPasswordMail(
                userName: $googleData['name'],
                userEmail: $googleData['email'],
                password: $tempPassword,
                isGoogleUser: true
            ));
        } catch (\Exception $e) {
            \Log::error('Failed to send temporary password email after Google sign-in', [
                'user_id' => $user->id,
                'email' => $googleData['email'],
                'error' => $e->getMessage()
            ]);
            // Don't fail the registration if email fails
        }

        // Clear session data
        session()->forget('google_auth_data');

        // Log the user in
        Auth::login($user, true);

        return redirect()->route('elections.index')->with('status', 'Welcome! Your account has been created. Check your email for a temporary password.');
    }

    /**
     * Cancel Google sign-in process
     */
    public function cancel(): RedirectResponse
    {
        session()->forget('google_auth_data');
        return redirect()->route('login');
    }
}
