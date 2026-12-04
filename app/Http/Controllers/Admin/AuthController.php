<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Middleware\EnsureAdmin;
use App\Support\LoginLockout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check() && Auth::user()->hasAnyRole(EnsureAdmin::ROLES)) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $request->merge([
            'email' => strtolower((string) $request->input('email')),
        ]);

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $lockKey = LoginLockout::key($request, $credentials['email']);

        if (LoginLockout::isLocked($lockKey)) {
            return $this->lockoutResponse($request, $lockKey);
        }

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            LoginLockout::recordFailure($lockKey);

            if (LoginLockout::isLocked($lockKey)) {
                return $this->lockoutResponse($request, $lockKey);
            }

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Those details do not match an account.']);
        }

        if (! $request->user()->hasAnyRole(EnsureAdmin::ROLES)) {
            LoginLockout::recordFailure($lockKey);
            Auth::logout();
            $request->session()->regenerateToken();

            if (LoginLockout::isLocked($lockKey)) {
                return $this->lockoutResponse($request, $lockKey);
            }

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'This account does not have admin access.']);
        }

        LoginLockout::clear($lockKey);
        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    protected function lockoutResponse(Request $request, string $key)
    {
        $seconds = LoginLockout::secondsRemaining($key);

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => LoginLockout::message($seconds)])
            ->with('lockout', ['seconds' => $seconds]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
