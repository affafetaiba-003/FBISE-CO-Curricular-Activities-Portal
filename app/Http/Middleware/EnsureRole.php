<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Usage: ->middleware('role:admin') or 'role:institute' or 'role:super_admin'.
 * 'admin' also allows super admins. Deactivated users are signed out.
 */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();

            return redirect()->route('login')->withErrors(['login' => 'Your account has been deactivated. Please contact FBISE.']);
        }

        $allowed = collect($roles)->contains(fn ($role) => match ($role) {
            'admin' => $user->isAdmin(),
            'super_admin' => $user->isSuperAdmin(),
            'institute' => $user->isInstitute() && $user->institute?->isApproved(),
            default => false,
        });

        abort_unless($allowed, 403, 'You do not have permission to access this page.');

        return $next($request);
    }
}
