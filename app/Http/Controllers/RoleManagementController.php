<?php

namespace App\Http\Controllers;

use App\Http\Requests\RoleManagement\EditRoleManagementRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class RoleManagementController extends Controller
{
    public function index(){
        return view('dashboard.humanresources.role_management.index');
    }

    public function getDataTable(){
        $role = Role::withCount('user');

        $data = new DataTables;

        return $data::of($role)
                ->addIndexColumn()
                ->make(true);
    }

    public function viewData($guid){
        $data = Role::where('guid', $guid)->with('user')->first();

        return response()->json(['data' => $data]);
    }

    public function edit($guid){
        $otherRole = User::where('role_guid', '!=', $guid)->with('role')->get();
        $data = User::where('role_guid', $guid)->with('role')->get();
        
        return view('dashboard.humanresources.role_management.edit', compact('otherRole', 'data', 'guid'));
    }

    public function update($guid, EditRoleManagementRequest $request){

        //DEFAULT ROLE
        $roleUser = Role::where('guid', '2c2ce088-92f3-4ffa-b81d-9a1dd17a9076')->first();

        //ROLE UPDATE
        $role = Role::where('guid', $guid)->first();

        $existingUser = User::where('role_guid', $role->guid)->pluck('guid')->toArray();

        $userUpdate = array_diff($request->input('employee_guid'), $existingUser);

        $userRemove = array_diff($existingUser, $request->input('employee_guid'));

        foreach($userUpdate as $item){
            $userData = User::where('guid', $item)->first();
            if(isset($userData)){
                $userData->syncRoles([]);

                $userData->role_guid = $role->guid;
                $userData->save();

                $userData->assignRole($role->name);
            }
        }

        foreach($userRemove as $item){
            $userData = User::where('guid', $item)->first();
            if(isset($userData)){
                $userData->syncRoles([]);

                $userData->role_guid = $roleUser->guid;
                $userData->save();

                $userData->assignRole($roleUser->name);
            }
        }

        return redirect()->route('hr.role-management.view.data')->with('success', 'Updated data successfully');
    }
}
