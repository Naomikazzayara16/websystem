<?php

namespace App\Http\Controllers;

use App\Http\Requests\Department\EditDepartmentRequest;
use App\Http\Requests\Department\InsertDepartmentRequest;
use App\Http\Requests\Division\EditDivisionRequest;
use App\Http\Requests\Division\InsertDivisionRequest;
use App\Http\Requests\Office\DeleteImageRequest;
use App\Http\Requests\Office\EditOfficeRequest;
use App\Http\Requests\Office\InsertOfficeRequest;
use App\Http\Requests\Position\EditPositionRequest;
use App\Http\Requests\Position\InsertPositionRequest;
use App\Http\Requests\UploadFile\UploadImageRequest;
use App\Models\Department;
use App\Models\Division;
use App\Models\Office;
use App\Models\ParameterDetail;
use App\Models\ParameterMaster;
use App\Models\Position;
use Yajra\DataTables\Facades\DataTables;

class MasterDataController extends Controller
{
    public function indexOffice()
    {
        return view('dashboard.masterdata.office.index');
    }

    public function indexDepartment()
    {
        return view('dashboard.masterdata.department.index');
    }

    public function indexDivision()
    {
        return view('dashboard.masterdata.division.index');
    }

    public function indexPosition()
    {
        return view('dashboard.masterdata.position.index');
    }

    /********************
     ** OFFICE DATA **
     ********************/

    public function listDataOffice(){
        $data = Office::select(
            'guid', 'office_name', 'city', 'district',
            'address', 'village', 'country', 'phone')->get();

        return response()->json(['data' => $data]);
    }

    public function getDataTableOffice()
    {
        $office = Office::select(
            'guid',
            'office_name',
            'address',
            'district',
            'province',
            'city',
            'country',
            'phone'
        )->orderBy('created_at', 'desc');

        $data = new DataTables;

        return $data::of($office)
            ->addIndexColumn()
            ->make(true);
    }

    public function addDataOffice(InsertOfficeRequest $request)
    {
        Office::create([
            'office_name' => $request['office_name'],
            'city' => $request['city'],
            'district' => $request['district'],
            'address' => $request['address'],
            'phone' => $request['phone'],
            'village' => $request['village'],
            'province' => $request['province'],
            'country' => $request['country'],
            'website' => $request['website'],
            'socmed1' => $request['socmed1'],
            'socmed2' => $request['socmed2'],
            'socmed3' => $request['socmed3'],
            'latitude' => $request['latitude'],
            'longitude' => $request['longitude'],
            'url_image' => $request['url_image'],
            'created_by' => $request->user()->guid
        ]);

        return redirect()->route('masterdata.office.view')->with('success', 'created data successfully');
    }

    public function uploadImage(UploadImageRequest $request)
    {

        $path = 'files/office';

        $file = $request->file('file');

        $name = $file->getClientOriginalName();
        $file->storeAs($path, $name, 'public');

        $url = asset('storage/' . $path . '/' . $name);

        return $url;
    }

    public function imageDelete(DeleteImageRequest $request)
    {

        $filePath = $request->input('file');

        $fullFilePath = storage_path('app/public/' . $filePath);

        unlink($fullFilePath);
    }

    public function viewEditOffice($guid)
    {
        $data = Office::where('guid', $guid)->first();

        return response()->json(['data' => $data]);
    }

    public function editDataOffice(EditOfficeRequest $request)
    {
        $data = Office::where('guid', $request->input('guid_edit'))->first();

        if (!$data) {
            return redirect()->route('masterdata.office.view')->with('errors', 'data not found');
        }

        $data->office_name = $request->input('office_name_edit');
        $data->address = $request->input('address_edit');
        $data->city = $request->input('city_edit');
        $data->village = $request->input('village_edit');
        $data->district = $request->input('district_edit');
        $data->province = $request->input('province_edit');
        $data->country = $request->input('country_edit');
        $data->phone = $request->input('phone_edit');
        $data->website = $request->input('website_edit');
        $data->socmed1 = $request->input('socmed1_edit');
        $data->socmed2 = $request->input('socmed2_edit');
        $data->socmed3 = $request->input('socmed3_edit');
        $data->url_image = $request->input('url_image');

        $data->save();

        return redirect()->route('masterdata.office.view')->with('success', 'updated data successfully');
    }

    public function deleteDataOffice($guid){
        $data = Office::where('guid', $guid)->first();

        if(!$data){
            return redirect()->route('masterdata.office.view')->with('errors', 'data not found');
        }

        $data->delete();

        return redirect()->route('masterdata.office.view')->with('success', 'deleted data successfully');
    }

    /********************
     ** DEPARTMENT DATA **
     ********************/

     public function getDataTableDepartment()
     {
        $department = Department::with('user')
                    ->orderBy('created_at', 'desc');

         $data = new DataTables;
 
         return $data::of($department)
             ->addIndexColumn()
             ->make(true);
     }

     public function listDataDepartment()
     {
         $department = Department::with('user')->get();
 
         return response()->json(['data' => $department]);
     }
 
     public function addDataDepartment(InsertDepartmentRequest $request)
     {
         Department::create([
             'department_name' => $request->input('department_name'),
             'head_department_guid' => $request->input('head_department_guid'),
             'description' => $request->input('description'),
             'created_by' => $request->user()->guid
         ]);
 
         return redirect()->route('masterdata.department.view')->with('success', 'created data successfully');
     }
 
     public function viewEditDepartment($guid)
     {
         $data = Department::where('guid', $guid)->with('user')->first();
 
         return response()->json(['data' => $data]);
     }
 
     public function editDataDepartment(EditDepartmentRequest $request)
     {
         $data = Department::where('guid', $request->input('guid'))->first();
 
         if (!$data) {
             return redirect()->route('masterdata.department.view')->with('errors', 'data not found');
         }
 
         $data->department_name = $request->input('department_name_edit');
         $data->head_department_guid = $request->input('head_department_guid_edit');
         $data->description = $request->input('description_edit');
 
         $data->save();
 
         return redirect()->route('masterdata.department.view')->with('success', 'updated data successfully');
     }
 
     public function deleteDataDepartment($guid){
         $data = Department::where('guid', $guid)->first();
 
         if(!$data){
             return redirect()->route('masterdata.department.view')->with('errors', 'data not found');
         }
 
         $data->delete();
 
         return redirect()->route('masterdata.department.view')->with('success', 'deleted data successfully');
     }

     /********************
     ** DIVISION DATA **
     ********************/

     public function getDataTableDivision()
     {
         $division = Division::with(['department', 'user'])->orderBy('created_at', 'desc');
 
         $data = new DataTables;
 
         return $data::of($division)
             ->addIndexColumn()
             ->make(true);
     }

     public function listDataDivision($guid)
     {
         $division = Division::where('department_guid', $guid)->with(['department', 'user'])->get();
 
         return response()->json(['data' => $division]);
     }
 
     public function addDataDivision(InsertDivisionRequest $request)
     {
         Division::create([
             'division_name' => $request->input('division_name'),
             'department_guid' => $request->input('department_guid'),
             'head_division_guid' => $request->input('head_division_guid'),
             'description' => $request->input('description'),
             'created_by' => $request->user()->guid
         ]);
 
         return redirect()->route('masterdata.division.view')->with('success', 'created data successfully');
     }
 
     public function viewEditDivision($guid)
     {
         $data = Division::where('guid', $guid)->with(['department', 'user'])->first();
 
         return response()->json(['data' => $data]);
     }
 
     public function editDataDivision(EditDivisionRequest $request)
     {
         $data = Division::where('guid', $request->input('guid_division'))->first();
 
         if (!$data) {
             return redirect()->route('masterdata.division.view')->with('errors', 'data not found');
         }
 
         $data->division_name = $request->input('division_name_edit');
         $data->head_division_guid = $request->input('head_division_guid_edit');
         $data->description = $request->input('description_edit');
         $data->department_guid = $request->input('department_guid_edit');
 
         $data->save();
 
         return redirect()->route('masterdata.division.view')->with('success', 'updated data successfully');
     }
 
     public function deleteDataDivision($guid){
         $data = Division::where('guid', $guid)->first();
 
         if(!$data){
             return redirect()->route('masterdata.division.view')->with('errors', 'data not found');
         }
 
         $data->delete();
 
         return redirect()->route('masterdata.division.view')->with('success', 'deleted data successfully');
     }

     /********************
     ** POSITION DATA **
     ********************/

     public function getDataTablePosition()
     {
         $position = Position::select(
            'guid',
            'position_name',
            'description'
         )->orderBy('created_at', 'desc');
 
         $data = new DataTables;
 
         return $data::of($position)
             ->addIndexColumn()
             ->make(true);
     }

     public function listDataPosition()
     {
         $position = Position::all();
 
         return response()->json(['data' => $position]);
     }
 
     public function addDataPosition(InsertPositionRequest $request)
     {
        Position::create([
             'position_name' => $request->input('position_name'),
             'description' => $request->input('description'),
             'created_by' => $request->user()->guid
         ]);
 
         return redirect()->route('masterdata.position.view')->with('success', 'created data successfully');
     }
 
     public function viewEditPosition($guid)
     {
         $data = Position::where('guid', $guid)->first();
 
         return response()->json(['data' => $data]);
     }
 
     public function editDataPosition(EditPositionRequest $request)
     {
         $data = Position::where('guid', $request->input('guid_position'))->first();
 
         if (!$data) {
             return redirect()->route('masterdata.position.view')->with('errors', 'data not found');
         }
 
         $data->position_name = $request->input('position_name_edit');
         $data->description = $request->input('description_edit');
         $data->save();
 
         return redirect()->route('masterdata.position.view')->with('success', 'updated data successfully');
     }
 
     public function deleteDataPosition($guid){
         $data = Position::where('guid', $guid)->first();
 
         if(!$data){
             return redirect()->route('masterdata.position.view')->with('errors', 'data not found');
         }
 
         $data->delete();
 
         return redirect()->route('masterdata.position.view')->with('success', 'deleted data successfully');
     }

     public function listDataStatusUser()
     {
         $param_parent = ParameterMaster::where('parameter_master_name', 'Employee Status')->first();
         
         if(isset($param_parent)){
            $param_detail = ParameterDetail::where('parameter_master_id', $param_parent->id)->get();
            return response()->json(['data' => $param_detail]);
         }
         else{
            return [];
         }
     }

     public function listDataStatusTypeUser()
     {
        $param_parent = ParameterMaster::where('parameter_master_name', 'Employee Type')->first();
         
        if(isset($param_parent)){
           $param_detail = ParameterDetail::where('parameter_master_id', $param_parent->id)->get();
           return response()->json(['data' => $param_detail]);
        }
        else{
           return [];
        }
     }
}
