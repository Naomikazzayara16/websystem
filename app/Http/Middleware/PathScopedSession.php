<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Ensure session cookie name is scoped by URL path BEFORE the session starts.
 * This allows running separate sessions under /admin/* vs the rest.
 */
class PathScopedSession
{
    public function handle(Request $request, Closure $next)
    {
        $baseCookie = config('session.cookie');

        if ($request->is('admin/*')) {
            config(['session.cookie' => $baseCookie.'_admin']);
        } else {
            // Keep default for non-admin paths
            config(['session.cookie' => $baseCookie]);
        }

        return $next($request);
    }
}



