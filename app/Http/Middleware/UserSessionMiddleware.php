<?php

namespace App\Http\Middleware;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class UserSessionMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        $user->load('roles');

        // 1) Prefer role already stored in session if still valid for user
        $sessionRoleGuid = session('role_guid');
        $role = null;
        if (!empty($sessionRoleGuid)) {
            $role = $user->roles->firstWhere('guid', $sessionRoleGuid);
        }

        // 2) Else prefer user's persisted role_guid (stable across requests)
        if (!$role && !empty($user->role_guid)) {
            $role = Role::where('guid', $user->role_guid)->first();
        }

        // 3) Else fall back deterministically to the first role sorted by name (stable)
        if (!$role) {
            $role = $user->roles->sortBy('name')->first();
        }

        // Set user data in session (only update role if missing or changed)
        session()->put('guid', $user->guid);
        session()->put('office', $user->office);
        session()->put('department', $user->department);
        session()->put('division', $user->division);
        session()->put('position', $user->position);
        if (empty($sessionRoleGuid) || $sessionRoleGuid !== $role->guid) {
            session()->put('role_guid', $role->guid);
            session()->put('role_name', $role->name);
        }

        // Build permission access ONLY for the selected role to avoid union/flip across requests
        $permissionAccess = [];
        $effectiveRoleGuid = session('role_guid');
        if ($effectiveRoleGuid) {
            $roleGuid = $effectiveRoleGuid;
            $permissionRows = Permission::leftJoin('role_has_permissions as rhp', function ($join) use ($roleGuid) {
                    $join->on('permissions.id', '=', 'rhp.permission_id')
                        ->where('rhp.role_guid', '=', $roleGuid);
                })
                ->select(
                    'permissions.name',
                    'permissions.url_path',
                    'rhp.is_create',
                    'rhp.is_read',
                    'rhp.is_update',
                    'rhp.is_delete',
                    'rhp.is_custom1',
                    'rhp.is_custom2',
                    'rhp.is_custom3',
                    'rhp.is_custom4',
                    'rhp.is_custom5'
                )
                ->get();

            foreach ($permissionRows as $row) {
                $permissionAccess[$row->name] = [
                    'url_path' => $row->url_path,
                    'is_create' => (int) ($row->is_create ?? 0),
                    'is_read' => (int) ($row->is_read ?? 0),
                    'is_update' => (int) ($row->is_update ?? 0),
                    'is_delete' => (int) ($row->is_delete ?? 0),
                    'is_custom1' => (int) ($row->is_custom1 ?? 0),
                    'is_custom2' => (int) ($row->is_custom2 ?? 0),
                    'is_custom3' => (int) ($row->is_custom3 ?? 0),
                    'is_custom4' => (int) ($row->is_custom4 ?? 0),
                    'is_custom5' => (int) ($row->is_custom5 ?? 0),
                ];
            }
        }

        // Set permission access in session
        session()->put('permission_access', $permissionAccess);

        // Cache sidebar menu for 1 hour to reduce database queries
        $roleGuid = $role->guid;
        // Bump cache key version to force refresh of previously cached menus
        $cacheKey = "sidebar_menu_v7_{$roleGuid}";

        $sidebarMenu = Cache::remember($cacheKey, now()->addHour(), function () use ($roleGuid) {
            $menu = Permission::whereNull('parent_id')
                ->with([
                    'permission_access' => fn($query) => $query->leftJoin('role_has_permissions as rhp', fn($join) => $join
                        ->on('permissions.id', '=', 'rhp.permission_id')
                        ->where('rhp.role_guid', '=', $roleGuid))
                        ->select(
                            'permissions.id',
                            'permissions.name',
                            'permissions.guard_name',
                            'permissions.url_path',
                            'permissions.icon',
                            'permissions.text_sidebar',
                            'permissions.order_number',
                            'permissions.is_label',
                            'rhp.is_create',
                            'rhp.is_read',
                            'rhp.is_update',
                            'rhp.is_delete',
                            'rhp.is_custom1',
                            'rhp.is_custom2',
                            'rhp.is_custom3',
                            'rhp.is_custom4',
                            'rhp.is_custom5'
                        ),
                    'sub_menu' => fn($query) => $query->with([
                        'permission_access' => fn($query) => $query->leftJoin('role_has_permissions as rhp', fn($join) => $join
                            ->on('permissions.id', '=', 'rhp.permission_id')
                            ->where('rhp.role_guid', '=', $roleGuid))
                            ->select(
                                'permissions.id',
                                'permissions.name',
                                'permissions.guard_name',
                                'permissions.url_path',
                                'permissions.icon',
                                'permissions.text_sidebar',
                                'permissions.order_number',
                                'permissions.is_label',
                                'rhp.is_create',
                                'rhp.is_read',
                                'rhp.is_update',
                                'rhp.is_delete',
                                'rhp.is_custom1',
                                'rhp.is_custom2',
                                'rhp.is_custom3',
                                'rhp.is_custom4',
                                'rhp.is_custom5'
                            ),
                        'sub_menu' => fn($query) => $query->with([
                            'permission_access' => fn($query) => $query->leftJoin('role_has_permissions as rhp', fn($join) => $join
                                ->on('permissions.id', '=', 'rhp.permission_id')
                                ->where('rhp.role_guid', '=', $roleGuid))
                                ->select(
                                    'permissions.id',
                                    'permissions.name',
                                    'permissions.guard_name',
                                    'permissions.url_path',
                                    'permissions.icon',
                                    'permissions.text_sidebar',
                                    'permissions.order_number',
                                    'permissions.is_label',
                                    'rhp.is_create',
                                    'rhp.is_read',
                                    'rhp.is_update',
                                    'rhp.is_delete',
                                    'rhp.is_custom1',
                                    'rhp.is_custom2',
                                    'rhp.is_custom3',
                                    'rhp.is_custom4',
                                    'rhp.is_custom5'
                                )
                        ])->orderBy('order_number', 'asc')
                    ])->orderBy('order_number', 'asc')
                ])->orderBy('order_number', 'asc')
                ->get()
                ->toArray();

            // Normalize: any entry with children should behave like a dropdown (no direct URL)
            $normalize = function (array &$items) use (&$normalize) {
                foreach ($items as &$item) {
                    if (!empty($item['sub_menu'])) {
                        $item['url_path'] = null;
                        $item['has_page'] = false;
                        $normalize($item['sub_menu']);
                    }
                }
            };
            $normalize($menu);

            return $menu;
        });

        // Set sidebar menu in session
        session()->put('sidebar_menu', $sidebarMenu);

        return $next($request);
    }
}