<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Session\Session;
use Illuminate\Support\Facades\Http;

class CheckPermissions
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, $permission, $action = 'is_read')
    {
        $session = new Session();
        $permissions = $session->get('permission_access');
    
        // Pastikan permissions dari session tersedia dan tidak kosong
        if (!$permissions || !is_array($permissions)) {
            abort(403, 'Unauthorized action.');
        }
    
        // Pastikan permission parameter selalu dalam bentuk array
        $permission = is_array($permission) ? $permission : [$permission];
    

    
        $hasPermission = false;
    
        // Loop melalui setiap permission yang diberikan
        foreach ($permission as $perm) {
            // Cek apakah permission ada di dalam session dan apakah flag yang diminta aktif
            if (isset($permissions[$perm]) && isset($permissions[$perm][$action]) && $permissions[$perm][$action] == 1) {
                $hasPermission = true;
                break;
            }
        }
    
        // Jika permission ditemukan, lanjutkan request
        if ($hasPermission) {
            return $next($request);
        }
    
        // Jika tidak ada permission yang cocok, return 403 Unauthorized
        abort(403, 'Unauthorized action.');
    }
}
