<?php

namespace App\Http\Controllers;

use App\Models\EnrollmentOtp;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class EnrollmentOtpController extends Controller
{
    public function send(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'string', 'email', 'regex:/@(?:my\\.)?cspc\\.edu\\.ph\\z/i'],
        ]);

        $email = Str::lower(trim((string)$data['email']));

        // Quick check if user already exists
        if (User::query()->where('email', $email)->exists()) {
            return response()->json([
                'sent' => false,
                'message' => 'This email is already registered. Please log in instead.',
            ], 422);
        }

        $nowLocal = now();
        $code = (string)random_int(100000, 999999);
        $appName = config('app.name');

        // Optimize: Delete old OTPs instead of updating (faster)
        EnrollmentOtp::query()
            ->where('email', $email)
            ->delete();

        // Optimize: Use lower bcrypt rounds for temporary OTP codes (faster hashing)
        EnrollmentOtp::query()->create([
            'email' => $email,
            'code_hash' => Hash::make($code, ['rounds' => 8]),
            'attempts' => 0,
            'expires_at' => $nowLocal->copy()->addMinutes(5),
            'verified_at' => null,
        ]);

        // Send email immediately (not queued) for instant delivery
        try {
            Mail::mailer('smtp')->raw(
                "Your {$appName} verification code is: {$code}\n\nThis code expires in 5 minutes.",
                fn ($m) => $m->to($email)->subject("{$appName} Registration OTP")
            );
        } catch (\Exception $e) {
            // Log error but don't fail the request
            \Log::error('OTP email failed', ['email' => $email, 'error' => $e->getMessage()]);
        }

        return response()->json(['sent' => true]);
    }

    public function verify(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'string', 'email', 'regex:/@(?:my\\.)?cspc\\.edu\\.ph\\z/i'],
            'code' => ['required', 'string', 'min:6', 'max:6'],
        ]);

        $email = Str::lower(trim((string)$data['email']));
        $code = trim((string)$data['code']);
        $nowLocal = now();

        $otp = EnrollmentOtp::query()
            ->where('email', $email)
            ->where('expires_at', '>=', $nowLocal)
            ->orderByDesc('id')
            ->first();

        if (!$otp) {
            return response()->json(['verified' => false, 'message' => 'OTP expired. Please request a new code.'], 422);
        }

        if ($otp->verified_at) {
            session()->put('enrollment_otp_verified_email', $email);
            return response()->json(['verified' => true]);
        }

        if ((int)$otp->attempts >= 5) {
            return response()->json(['verified' => false, 'message' => 'Too many attempts. Please request a new code.'], 429);
        }

        if (!Hash::check($code, (string)$otp->code_hash)) {
            $otp->increment('attempts');
            return response()->json(['verified' => false, 'message' => 'Invalid code.'], 422);
        }

        $otp->forceFill(['verified_at' => $nowLocal])->save();
        session()->put('enrollment_otp_verified_email', $email);

        return response()->json(['verified' => true]);
    }
}

