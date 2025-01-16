<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class RoleController extends Controller
{
    public function index()
    {
        $role = Role::select('guid', 'name')
            ->paginate(10);

        return view('dashboard.role.index', compact('role'));
    }

    public function deleteData($guid)
    {
        $role = Role::where('guid', '=', $guid)->first();

        if (!$role) {
            return back()->with('errors', 'Data not found');
        }

        // GUID role 'user'
        $userRoleGuid = '2c2ce088-92f3-4ffa-b81d-9a1dd17a9076';

        User::whereHas('role', function ($query) use ($guid) {
            $query->where('guid', '=', $guid);
        })->each(function ($user) use ($userRoleGuid) {
            $user->syncRoles([$userRoleGuid]);
        });


        $role->delete();

        return redirect()->route('role.get.data')->with('success', 'Deleted data successfully');
    }

    public function viewAdd()
    {
        $data = Permission::orderBy('created_at', 'asc')->get();

        return view('dashboard.role.insert', compact('data'));
    }

    public function viewEdit($guid)
    {
        $data = Role::where('guid', '=', $guid)->with('permissions')->first();

        $access =  $data->permissions->mapWithKeys(function ($permission) use ($data) {
            $pivotData = DB::table('role_has_permissions')
                ->where('role_guid', $data->guid)
                ->where('permission_guid', $permission->guid)
                ->first(['is_create', 'is_read', 'is_update', 'is_delete', 'is_custom1', 'is_custom2', 'is_custom3', 'is_custom4', 'is_custom5']);

            if ($pivotData) {
                return [
                    $permission->name => array_merge((array) $pivotData, ['url_path' => $permission->url_path])
                ];
            }
            return [];
        })->toArray();

        return view('dashboard.role.edit', compact('data', 'access'));
    }

    public function addData(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'role' => 'required|string|max:255',
            'permissions' => 'required|array',
            'permissions.*' => 'array'
        ], MessagesController::messages());


        if ($validator->fails()) {
            return back()->with('errors', $validator->errors()->first())->withInput();
        }


        $role = Role::create([
            'name' => $request->input('role'),
            'guard_name' => 'web'
        ]);

        $permissions = $request->input('permissions');

        foreach ($permissions as $permissionName => $crudFlags) {
            $permission = Permission::where('name', $permissionName)->first();
            if ($permission) {
                $role->permissions()->attach($permission->guid, [
                    'is_create' => isset($crudFlags['is_create']) ? filter_var($crudFlags['is_create'], FILTER_VALIDATE_BOOLEAN) : false,
                    'is_read' => isset($crudFlags['is_read']) ? filter_var($crudFlags['is_read'], FILTER_VALIDATE_BOOLEAN) : false,
                    'is_update' => isset($crudFlags['is_update']) ? filter_var($crudFlags['is_update'], FILTER_VALIDATE_BOOLEAN) : false,
                    'is_delete' => isset($crudFlags['is_delete']) ? filter_var($crudFlags['is_delete'], FILTER_VALIDATE_BOOLEAN) : false,
                    'is_custom1' => isset($crudFlags['is_custom1']) ? filter_var($crudFlags['is_custom1'], FILTER_VALIDATE_BOOLEAN) : false,
                    'is_custom2' => isset($crudFlags['is_custom2']) ? filter_var($crudFlags['is_custom2'], FILTER_VALIDATE_BOOLEAN) : false,
                    'is_custom3' => isset($crudFlags['is_custom3']) ? filter_var($crudFlags['is_custom3'], FILTER_VALIDATE_BOOLEAN) : false,
                    'is_custom4' => isset($crudFlags['is_custom4']) ? filter_var($crudFlags['is_custom4'], FILTER_VALIDATE_BOOLEAN) : false,
                    'is_custom5' => isset($crudFlags['is_custom5']) ? filter_var($crudFlags['is_custom5'], FILTER_VALIDATE_BOOLEAN) : false,
                ]);
            }
        }
        
        return redirect()->route('role.get.data')->with('success', 'Role created and permissions assigned successfully');
    }

    public function editData(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'guid' => 'required|string|max:36',
            'role' => 'required|string|max:255',
            'permissions' => 'required|array'
        ], MessagesController::messages());

        if ($validator->fails()) {
            return back()->with('errors', $validator->errors()->first())->withInput();
        }

        $role = Role::where('guid', '=', $request['guid'])->first();

        if (!$role) {
            return back()->with('errors', 'Data not found')->withInput();
        }

        $role->name = $request->input('role');
        $role->save();

        $newPermissions = [];

        foreach ($request->input('permissions') as $permissionName => $crudFlags) {
            $permission = Permission::where('name', $permissionName)->first();

            if ($permission) {
                $newPermissions[$permission->guid] = [
                    'is_create' => isset($crudFlags['is_create']) ? filter_var($crudFlags['is_create'], FILTER_VALIDATE_BOOLEAN) : false,
                    'is_read' => isset($crudFlags['is_read']) ? filter_var($crudFlags['is_read'], FILTER_VALIDATE_BOOLEAN) : false,
                    'is_update' => isset($crudFlags['is_update']) ? filter_var($crudFlags['is_update'], FILTER_VALIDATE_BOOLEAN) : false,
                    'is_delete' => isset($crudFlags['is_delete']) ? filter_var($crudFlags['is_delete'], FILTER_VALIDATE_BOOLEAN) : false,
                    'is_custom1' => isset($crudFlags['is_custom1']) ? filter_var($crudFlags['is_custom1'], FILTER_VALIDATE_BOOLEAN) : false,
                    'is_custom2' => isset($crudFlags['is_custom2']) ? filter_var($crudFlags['is_custom2'], FILTER_VALIDATE_BOOLEAN) : false,
                    'is_custom3' => isset($crudFlags['is_custom3']) ? filter_var($crudFlags['is_custom3'], FILTER_VALIDATE_BOOLEAN) : false,
                    'is_custom4' => isset($crudFlags['is_custom4']) ? filter_var($crudFlags['is_custom4'], FILTER_VALIDATE_BOOLEAN) : false,
                    'is_custom5' => isset($crudFlags['is_custom5']) ? filter_var($crudFlags['is_custom5'], FILTER_VALIDATE_BOOLEAN) : false,
                ];
            }
        }

        // Lakukan sinkronisasi permissions, dan ganti dengan data baru
        $role->permissions()->sync($newPermissions);

        return redirect()->route('role.get.data')->with('success', 'Role name and permissions updated successfully');
    }
}
