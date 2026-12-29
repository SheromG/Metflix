<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginController extends Controller
{
    private const MAX_ATTEMPTS = 5;

    public function create(Request $request): View
    {
        if ($request->routeIs('admin.*')) {
            $request->session()->forget('url.intended');

            return view('admin.login');
        }

        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $isAdmin = $request->routeIs('admin.*');
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);
        $credentials['email'] = Str::lower($credentials['email']);
        $key = 'login:'.$credentials['email'].'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            throw ValidationException::withMessages(['email' => 'Too many attempts. Try again in '.RateLimiter::availableIn($key).' seconds.']);
        }

        if (! Auth::attempt([...$credentials, 'is_admin' => $isAdmin])) {
            RateLimiter::hit($key);

            throw ValidationException::withMessages(['email' => 'The email or password is wrong.']);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();

        return $isAdmin ? to_route('admin.movies') : redirect()->intended(route('movies'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('home');
    }
}
