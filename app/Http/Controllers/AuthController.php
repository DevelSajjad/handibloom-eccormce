<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\LoginLockout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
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

        LoginLockout::clear($lockKey);
        $request->session()->regenerate();

        $name = str($request->user()->name)->before(' ')->toString();

        return redirect()->intended(route('account'))
            ->with('status', 'Welcome back, '.$name.'.');
    }

    protected function lockoutResponse(Request $request, string $key)
    {
        $seconds = LoginLockout::secondsRemaining($key);

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => LoginLockout::message($seconds)])
            ->with('lockout', ['seconds' => $seconds]);
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->merge([
            'email' => strtolower((string) $request->input('email')),
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:80'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        \App\Models\AdminNotification::record(
            \App\Models\AdminNotification::TYPE_CUSTOMER,
            'New customer · '.$user->name,
            $user->email.' just created an account.',
            route('admin.customers', ['q' => $user->email], false),
            $user
        );

        $name = str($user->name)->before(' ')->toString();

        return redirect()->route('account')
            ->with('status', 'Account created. Welcome, '.$name.'.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('status', 'You have signed out.');
    }
}
