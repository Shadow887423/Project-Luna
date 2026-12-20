<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    private const MAX_ATTEMPTS = 5;
    private const DECAY_SECONDS = 60;

    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        $rawLogin = trim($credentials['login']);
        $throttleKey = $this->throttleKey($rawLogin, $request);

        if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_ATTEMPTS)) {
            event(new Lockout($request));
            $seconds = RateLimiter::availableIn($throttleKey);

            Log::warning('Admin login rate limit triggered.', [
                'identifier_hash' => hash('sha256', Str::lower($rawLogin)),
                'retry_after_seconds' => $seconds,
            ]);

            throw ValidationException::withMessages([
                'login' => sprintf('Too many login attempts. Please try again in %d seconds.', $seconds),
            ])->status(429);
        }

        $isEmail = filter_var($rawLogin, FILTER_VALIDATE_EMAIL) !== false;
        $field = $isEmail ? 'email' : 'username';
        $identifier = $isEmail ? Str::lower($rawLogin) : $rawLogin;

        $authenticated = Auth::guard('admin')->attempt([
            $field => $identifier,
            'password' => $credentials['password'],
        ], false);

        if (! $authenticated) {
            RateLimiter::hit($throttleKey, self::DECAY_SECONDS);

            Log::warning('Failed admin login attempt.', [
                'method' => $field,
                'identifier_hash' => hash('sha256', Str::lower($rawLogin)),
            ]);

            throw ValidationException::withMessages([
                'login' => 'The provided administrator credentials are invalid.',
            ]);
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();

        Log::info('Administrator signed in.', [
            'admin_id' => Auth::guard('admin')->id(),
        ]);

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        $adminId = Auth::guard('admin')->id();

        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        Log::info('Administrator signed out.', [
            'admin_id' => $adminId,
        ]);

        return redirect()
            ->route('admin.login')
            ->with('status', 'You have been signed out safely.');
    }

    private function throttleKey(string $login, Request $request): string
    {
        return Str::transliterate(Str::lower($login).'|'.$request->ip());
    }
}
