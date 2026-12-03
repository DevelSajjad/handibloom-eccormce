<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    /**
     * Roles that are allowed into the admin console.
     */
    public const ROLES = ['Super Admin', 'Store Manager', 'Content Editor', 'Support Agent'];

    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->guest(route('admin.login'));
        }

        if (! $request->user()->hasAnyRole(self::ROLES)) {
            return redirect()->route('admin.login')
                ->withErrors(['email' => 'This account does not have admin access.']);
        }

        return $next($request);
    }
}
