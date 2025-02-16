<?php

namespace App\Http\Controllers;

use App\Http\Requests\ParameterMaster\EditParameterMasterRequest;
use App\Http\Requests\ParameterMaster\InsertParameterMasterRequest;
use App\Models\ParameterMaster;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ParameterMasterController extends Controller
{
    public function index(){
        return view('dashboard.parameter.parameter-master');
    }

    public function getDataTable()
     {
         $parameter = ParameterMaster::select(
            'id',
            'parameter_master_name'
         )->orderBy('created_at', 'desc');
 
         $data = new DataTables;
 
         return $data::of($parameter)
             ->addIndexColumn()
             ->make(true);
     }

     public function listData()
     {
         $parameter = ParameterMaster::all();
 
         return response()->json(['data' => $parameter]);
     }
 
     public function addData(InsertParameterMasterRequest $request)
     {
        ParameterMaster::create([
             'parameter_master_name' => $request->input('parameter_master_name'),
             'created_by' => $request->user()->guid
         ]);
 
         return redirect()->route('parameter-master.view.data')->with('success', 'created data successfully');
     }
 
     public function viewData($id)
     {
         $data = ParameterMaster::where('id', $id)->first();
 
         return response()->json(['data' => $data]);
     }
 
     public function editData(EditParameterMasterRequest $request)
     {
         $data = ParameterMaster::where('id', $request->input('id'))->first();
 
         if (!$data) {
             return redirect()->route('parameter-master.view.data')->with('errors', 'data not found');
         }
 
         $data->parameter_master_name = $request->input('parameter_master_name_edit');
         $data->save();
 
         return redirect()->route('parameter-master.view.data')->with('success', 'updated data successfully');
     }
 
     public function deleteData($id){
         $data = ParameterMaster::where('id', $id)->first();
 
         if(!$data){
             return redirect()->route('parameter-master.view.data')->with('errors', 'data not found');
         }
 
         $data->delete();
 
         return redirect()->route('parameter-master.view.data')->with('success', 'deleted data successfully');
     }
}
