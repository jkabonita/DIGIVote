<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\TemporaryPasswordMail;
use App\Models\College;
use App\Models\EnrollmentOtp;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        // Exclude "Administration" college from registration for CCS voting system
        $colleges = College::query()
            ->where('name', '!=', 'Administration')
            ->orderBy('name')
            ->get();

        return view('auth.register', compact('colleges'));
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'college_id' => ['required', 'integer', 'exists:colleges,id'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                'unique:'.User::class,
                'regex:/@(?:my\\.)?cspc\\.edu\\.ph\\z/i',
            ],
            'student_id' => ['required', 'string', 'max:20', 'unique:'.User::class],
            'otp_code' => ['required', 'string', 'size:6'],
        ]);

        $email = Str::lower(trim((string)$request->email));
        $otpCode = trim((string)$request->otp_code);
        $nowLocal = now();

        if (!preg_match('/^\d{6}$/', $otpCode)) {
            throw ValidationException::withMessages([
                'otp_code' => 'Please enter a valid 6-digit OTP code.',
            ]);
        }

        // Verify OTP server-side (do not rely on JS/session).
        $otp = EnrollmentOtp::query()
            ->where('email', $email)
            ->where('expires_at', '>=', $nowLocal)
            ->orderByDesc('id')
            ->first();

        if (!$otp) {
            throw ValidationException::withMessages([
                'email' => 'OTP verification expired. Please request a new OTP.',
            ]);
        }

        if ((int)$otp->attempts >= 5) {
            // Delete OTP after too many failed attempts (security measure)
            $otp->delete();
            
            throw ValidationException::withMessages([
                'otp_code' => 'Too many attempts. Please request a new OTP.',
            ]);
        }

        if (!Hash::check($otpCode, (string)$otp->code_hash)) {
            $otp->increment('attempts');
            throw ValidationException::withMessages([
                'otp_code' => 'Invalid OTP. Please try again.',
            ]);
        }

        if (!$otp->verified_at) {
            $otp->forceFill(['verified_at' => $nowLocal])->save();
        }

        $collegeId = (int)$request->college_id;
        $fullName = trim((string)$request->name);

        $tempPassword = Str::random(8);
        $appName = config('app.name');

        $user = User::create([
            'name' => $fullName,
            'username' => $request->student_id,
            'email' => $email,
            'student_id' => $request->student_id,
            'college_id' => $collegeId,
            'role' => 'voter',
            'is_default_admin' => false,
            'password' => Hash::make($tempPassword),
        ]);

        event(new Registered($user));

        // Send temporary password email immediately (not queued)
        try {
            Mail::mailer('smtp')->send(new TemporaryPasswordMail(
                userName: $fullName,
                userEmail: $email,
                password: $tempPassword,
                isGoogleUser: false
            ));
        } catch (\Exception $e) {
            // Log error but don't fail registration
            \Log::error('Temp password email failed', ['email' => $email, 'error' => $e->getMessage()]);
        }

        // Clean up: Delete OTP record after successful registration
        // This improves security, performance, and privacy
        EnrollmentOtp::query()->where('email', $email)->delete();

        session()->forget('enrollment_otp_verified_email');

        return redirect()->route('login')->with('status', 'Registration complete. We emailed you a temporary password.');
    }
}
