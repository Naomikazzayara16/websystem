<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleScopedSession
{
    public function handle(Request $request, Closure $next)
    {
        // Force a distinct session cookie for admin area so it doesn't overwrite user session
        // You can also scope by path if preferred: config(['session.path' => '/admin']);
        config(['session.cookie' => config('session.cookie').'_admin']);

        return $next($request);
    }
}



