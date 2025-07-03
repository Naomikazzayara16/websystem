<?php

namespace App\Http\Controllers;

use App\Http\Requests\Department\EditDepartmentRequest;
use App\Http\Requests\Department\InsertDepartmentRequest;
use App\Http\Requests\SearchDataTable\SearchRequest;
use App\Models\Department;
use App\Models\ParameterMaster;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class DepartmentController extends Controller
{
    public function index()
    {
        $data = ParameterMaster::all();
        $users = User::where('status_user_id', config('constant.employee_status_active'))->select('name', 'guid')->orderBy('name', 'asc')->get();
        return view('dashboard.configuration.masterdata.department.index', compact('data', 'users'));
    }

    public function getDataTable(SearchRequest $request)
     {
        $search = $request->input('search');

        $department = Department::with('user', 'user.position')
                    ->orderByRaw('CAST(SUBSTRING(code, 5) AS UNSIGNED)');

        if ($search) {
            $department = $department->whereRaw('LOWER(department_name) LIKE ?', ['%' . strtolower($search) . '%']);
        }

         $data = new DataTables;
 
         return $data::of($department)
             ->addIndexColumn()
             ->make(true);
     }

     public function dropDownData()
     {
         $department = Department::with('user')->get();
 
         return response()->json(['data' => $department]);
     }
 
     public function create(InsertDepartmentRequest $request)
     {
        Department::create([
             'code' => $request->input('code'),
             'department_name' => $request->input('department_name'),
             'head_department_guid' => $request->input('head_department_guid'),
             'description' => $request->input('description'),
             'created_by' => $request->user()->guid
        ]);
 
        session()->flash('success', 'created data successfully');
         return redirect()->route('department-view-data')->with('success', 'created data successfully');
     }
 
     public function viewData($guid)
     {
         $data = Department::where('guid', $guid)->with('user')->first();
 
         return response()->json(['data' => $data]);
     }
 
     public function update(EditDepartmentRequest $request)
     {
         $data = Department::where('guid', $request->input('guid'))->first();
 
         if (!$data) {
             return redirect()->route('department-view-data')->with('errors', 'data not found');
         }
 
         $data->code = $request->input('code_edit');
         $data->department_name = $request->input('department_name_edit');
         $data->head_department_guid = $request->input('head_department_guid_edit');
         $data->description = $request->input('description_edit');
 
         $data->save();
 
         return redirect()->route('department-view-data')->with('success', 'updated data successfully');
     }
 
     public function destroy($guid){
         $data = Department::where('guid', $guid)->first();
 
         if(!$data){
             return redirect()->route('department-view-data')->with('errors', 'data not found');
         }
 
         $data->delete();
 
         return redirect()->route('department-view-data')->with('success', 'deleted data successfully');
     }
}
