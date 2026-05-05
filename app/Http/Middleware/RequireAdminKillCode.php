<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;

class RequireAdminKillCode
{
    /**
     * Require admin password or killcode for destructive actions.
     *
     * This middleware is intended to be applied only on admin routes,
     * and will enforce checks on DELETE requests.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (strtoupper($request->method()) !== 'DELETE') {
            return $next($request);
        }

        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $provided = trim((string) $request->input('killcode', ''));
        if ($provided === '') {
            return back()->with('status', 'Delete blocked: admin password or killcode is required.');
        }

        $killcode = (string) env('ADMIN_KILLCODE', '');
        if ($killcode !== '' && hash_equals($killcode, $provided)) {
            return $next($request);
        }

        $user = Auth::user();
        if ($user && Hash::check($provided, (string) $user->password)) {
            return $next($request);
        }

        return back()->with('status', 'Delete blocked: invalid admin password/killcode.');
    }
}

