<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function show()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'login' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ], [], ['login' => 'email or username']);

        // Throttle by IP + login to slow down password guessing.
        $throttleKey = Str::lower($data['login']).'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 20)) {
            throw ValidationException::withMessages([
                'login' => 'Too many login attempts. Please try again in '.RateLimiter::availableIn($throttleKey).' seconds.',
            ]);
        }

        $field = filter_var($data['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $user = User::where($field, $data['login'])->first();

        if ($user && $user->isLocked()) {
            throw ValidationException::withMessages([
                'login' => 'This account is temporarily locked after repeated failed attempts. Try again after '.$user->locked_until->format('h:i A').' or reset your password.',
            ]);
        }

        if (! $user || ! Auth::attempt([$field => $data['login'], 'password' => $data['password']], $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, 300);
            $this->registerFailure($user);
            throw ValidationException::withMessages(['login' => 'The email/username or password is incorrect.']);
        }

        RateLimiter::clear($throttleKey);

        if (! $user->is_active) {
            return $this->reject($request, 'Your account has been deactivated. Please contact FBISE.');
        }

        if ($user->isInstitute()) {
            $status = $user->institute?->status;
            if ($status === 'pending') {
                return $this->reject($request, 'Your institute registration is awaiting verification by FBISE. You will be notified by email once it is approved.');
            }
            if ($status !== 'approved') {
                return $this->reject($request, 'Your institute registration was not approved. Please contact the FBISE Sports Directorate.');
            }
        }

        $user->forceFill(['failed_login_attempts' => 0, 'locked_until' => null, 'last_login_at' => now()])->save();
        $request->session()->regenerate();

        return redirect()->intended(route($user->dashboardRoute()));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'You have been signed out.');
    }

    protected function registerFailure(?User $user): void
    {
        if (! $user) {
            return;
        }
        $attempts = $user->failed_login_attempts + 1;
        $max = (int) config('portal.security.max_login_attempts', 7);
        $update = ['failed_login_attempts' => $attempts];

        if ($attempts >= $max) {
            $update['locked_until'] = now()->addMinutes((int) config('portal.security.lockout_minutes', 15));
            $update['failed_login_attempts'] = 0;
            Audit::log('account_locked', "Account {$user->email} locked after {$max} failed attempts", $user);
        }
        $user->forceFill($update)->save();
    }

    protected function reject(Request $request, string $message)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->withErrors(['login' => $message])->withInput($request->only('login'));
    }
}
