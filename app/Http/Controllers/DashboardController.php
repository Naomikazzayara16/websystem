<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Session\Session;

use function Laravel\Prompts\select;

class DashboardController extends Controller
{
    public function index(){

        $user = Auth::user();
        $data = User::where('guid', $user->guid)
                ->with([
                    'roles.permissions' => function ($query){
                        $query->select('permissions.guid', 'permissions.name', 'permissions.url_path');
                    },
                    'office',
                    'department',
                    'division',
                    'position'
                ])->first();

        $role = $data->roles->first();

        $session = new Session();
        $session->set('guid', $data->guid);
        $session->set('role_guid', $role->guid);
        $session->set('role_name', $role->name);
        $session->set('office', $data->office);
        $session->set('department', $data->department);
        $session->set('division', $data->division);
        $session->set('position', $data->position);

        $permissionAccess = [];

        foreach($user->roles as $role){
            foreach($role->permissions as $permission){
                $pivotData = DB::table('role_has_permissions')
                ->where('role_guid', $role->guid)
                ->where('permission_guid', $permission->guid)
                ->first(['is_create', 'is_read', 'is_update', 'is_delete',
                'is_custom1', 'is_custom2', 'is_custom3',
                'is_custom4', 'is_custom5']);

                if($pivotData){
                    $permissionAccess[$permission->name] = [
                           'is_create' => $pivotData->is_create,
                            'is_read' => $pivotData->is_read,
                            'is_update' => $pivotData->is_update,
                            'is_delete' => $pivotData->is_delete,
                            'is_custom1' => $pivotData->is_custom1,
                            'is_custom2' => $pivotData->is_custom2,
                            'is_custom3' => $pivotData->is_custom3,
                            'is_custom4' => $pivotData->is_custom4,
                            'is_custom5' => $pivotData->is_custom5,
                            'url_path' =>  $permission->url_path
                    ];
                }
            }
        }
  
        $session->set('permission_access', $permissionAccess);

        $roleGuid = $user->roles->first()->guid;

        $data = Permission::whereNull('parent_id')
            ->with([
                'permission_access' => function ($query) use ($roleGuid) {
                    $query->leftJoin('role_has_permissions as rhp', function ($join) use ($roleGuid) {
                        $join->on('permissions.guid', '=', 'rhp.permission_guid')
                            ->where('rhp.role_guid', '=', $roleGuid);
                    })
                    ->select('permissions.guid', 'permissions.name', 'permissions.guard_name', 'permissions.url_path',
                            'rhp.is_create', 'rhp.is_read', 'rhp.is_update',
                            'rhp.is_delete', 'rhp.is_custom1', 'rhp.is_custom2',
                            'rhp.is_custom3', 'rhp.is_custom4', 'rhp.is_custom5');
                },
                'sub_menu' => function ($query) use ($roleGuid) {
                    $query->with([
                        'permission_access' => function ($query) use ($roleGuid) {
                            $query->leftJoin('role_has_permissions as rhp', function ($join) use ($roleGuid) {
                                $join->on('permissions.guid', '=', 'rhp.permission_guid')
                                    ->where('rhp.role_guid', '=', $roleGuid);
                            })
                            ->select('permissions.guid','permissions.name', 'permissions.guard_name', 'permissions.url_path',
                                    'rhp.is_create', 'rhp.is_read', 'rhp.is_update',
                                    'rhp.is_delete', 'rhp.is_custom1', 'rhp.is_custom2',
                                    'rhp.is_custom3', 'rhp.is_custom4', 'rhp.is_custom5');
                        },
                        'sub_menu' => function ($query) use ($roleGuid) {
                            $query->with([
                                'permission_access' => function ($query) use ($roleGuid) {
                                    $query->leftJoin('role_has_permissions as rhp', function ($join) use ($roleGuid) {
                                        $join->on('permissions.guid', '=', 'rhp.permission_guid')
                                            ->where('rhp.role_guid', '=', $roleGuid);
                                    })
                                    ->select('permissions.guid', 'permissions.name', 'permissions.guard_name', 'permissions.url_path',
                                            'rhp.is_create', 'rhp.is_read', 'rhp.is_update',
                                            'rhp.is_delete', 'rhp.is_custom1', 'rhp.is_custom2',
                                            'rhp.is_custom3', 'rhp.is_custom4', 'rhp.is_custom5');
                                }
                            ])
                            ->orderBy('order_number', 'asc'); // Urutkan sub-sub_menu (level 3) berdasarkan order_number
                        }
                    ])
                    ->orderBy('order_number', 'asc'); // Urutkan sub_menu (level 2) berdasarkan order_number
                }
            ])
            ->orderBy('order_number', 'asc') // Urutkan parent menu (level 1) berdasarkan order_number
            ->get();

        $session->set('sidebar_menu', $data->toArray());

        return view('dashboard.index', compact('session'));
    }
}