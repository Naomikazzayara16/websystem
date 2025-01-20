<?php

namespace App\Http\Controllers;

use App\Http\Requests\Role\EditRoleRequest;
use App\Http\Requests\Role\InsertRoleRequest;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class RoleController extends Controller
{
    public function index()
    {
        return view('dashboard.role.index');
    }

    public function listData(){
        $data = Role::select('guid', 'name')->where('status', 'active')->get();

        return response()->json(['data' => $data]);
    }

    public function getDataTable()
    {
        $role = Role::select('guid', 'name');

        $data = new DataTables;

        return $data::of($role)
                ->addIndexColumn()
                ->make(true);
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

        return redirect()->route('role.view.data')->with('success', 'deleted data successfully');
    }

    public function viewAdd()
    {
        $data = Permission::orderBy('created_at', 'asc')->get();

        return response()->json(['data' => $data]);
    }

    public function viewEdit($guid)
    {
        $data = Role::where('guid', '=', $guid)->with('permissions')->first();

        $access =  Permission::all()->mapWithKeys(function ($permission) use ($data) {
            $pivotData = DB::table('role_has_permissions')
            ->where('role_guid', $data->guid)
            ->where('permission_guid', $permission->guid)
            ->first(['is_create', 'is_read', 'is_update', 'is_delete', 'is_custom1', 'is_custom2', 'is_custom3', 'is_custom4', 'is_custom5']);
                
            if($pivotData){
                return [

                    $permission->name => array_merge((array) 
                    ['name' => $permission->name],
                    ['has_create' => $permission->has_create], 
                    ['has_read' => $permission->has_read],
                    ['has_update' => $permission->has_update],
                    ['has_delete' => $permission->has_delete],
                    ['has_custom1' => $permission->has_custom1],
                    ['has_custom2' => $permission->has_custom2],
                    ['has_custom3' => $permission->has_custom3],
                    ['has_custom4' => $permission->has_custom4],
                    ['has_custom5' => $permission->has_custom5],
                    (array)$pivotData)
                    
                ];
            }
            else{
                return [
                    $permission->name => array_merge((array) 
                        ['name' => $permission->name],
                        ['has_create' => $permission->has_create], 
                        ['has_read' => $permission->has_read],
                        ['has_update' => $permission->has_update],
                        ['has_delete' => $permission->has_delete],
                        ['has_custom1' => $permission->has_custom1],
                        ['has_custom2' => $permission->has_custom2],
                        ['has_custom3' => $permission->has_custom3],
                        ['has_custom4' => $permission->has_custom4],
                        ['has_custom5' => $permission->has_custom5])
                ];
            }
        })->toArray();

        return response()->json(['data' => $data, 'access' => $access]);
    }

    public function addData(InsertRoleRequest $request)
    {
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
        
        return redirect()->route('role.view.data')->with('success', 'Role created and permissions assigned successfully');
    }

    public function editData(EditRoleRequest $request)
    {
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

        return redirect()->route('role.view.data')->with('success', 'Role name and permissions updated successfully');
    }
}
