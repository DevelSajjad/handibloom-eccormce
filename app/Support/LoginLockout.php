<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class LoginLockout
{
    /**
     * Failed attempts allowed before the account/IP is locked.
     */
    public const MAX_ATTEMPTS = 5;

    /**
     * How long the lock lasts, in seconds (5 minutes).
     */
    public const DECAY_SECONDS = 300;

    public static function key(Request $request, string $email): string
    {
        return 'login-lock:'.Str::lower(trim($email)).'|'.$request->ip();
    }

    public static function isLocked(string $key): bool
    {
        return RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS);
    }

    public static function secondsRemaining(string $key): int
    {
        return RateLimiter::availableIn($key);
    }

    public static function recordFailure(string $key): void
    {
        RateLimiter::hit($key, self::DECAY_SECONDS);
    }

    public static function clear(string $key): void
    {
        RateLimiter::clear($key);
    }

    public static function message(int $seconds): string
    {
        $minutes = max(1, (int) ceil($seconds / 60));

        return 'Too many login attempts. Please try again in '.$minutes.' '.
            ($minutes === 1 ? 'minute' : 'minutes').'.';
    }
}
