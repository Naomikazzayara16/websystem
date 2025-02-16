<?php

namespace App\Http\Controllers;

use App\Http\Requests\ParameterDetail\EditParameterDetailRequest;
use App\Http\Requests\ParameterDetail\InsertParameterDetailRequest;
use App\Models\ParameterDetail;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ParameterDetailController extends Controller
{
    public function index(){
        return view('dashboard.parameter.parameter-detail');
    }

    public function getDataTable()
     {
         $parameter = ParameterDetail::with('parameter_master')->orderBy('created_at', 'desc');

         $data = new DataTables;
 
         return $data::of($parameter)
             ->addIndexColumn()
             ->make(true);
     }

     public function listData()
     {
         $parameter = ParameterDetail ::all();
 
         return response()->json(['data' => $parameter]);
     }
 
     public function addData(InsertParameterDetailRequest $request)
     {
        ParameterDetail::create([
            'parameter_master_id' => $request->input('parameter_master_id'),
             'value1' => $request->input('value1'),
             'value2' => $request->input('value2'),
             'value3' => $request->input('value3'),
             'icon' => $request->input('icon'),
             'order_number' => $request->input('order_number'),
             'created_by' => $request->user()->guid
         ]);
 
         return redirect()->route('parameter-detail.view.data')->with('success', 'created data successfully');
     }
 
     public function viewData($id)
     {
         $data = ParameterDetail::where('id', $id)->with('parameter_master')->first();
 
         return response()->json(['data' => $data]);
     }
 
     public function editData(EditParameterDetailRequest $request)
     {
         $data = ParameterDetail::where('id', $request->input('id'))->first();
 
         if (!$data) {
             return redirect()->route('parameter-detail.view.data')->with('errors', 'data not found');
         }
 
         $data->parameter_master_id = $request->input('parameter_master_id_edit');
         $data->value1 = $request->input('value1_edit');
         $data->value2 = $request->input('value2_edit');
         $data->value3 = $request->input('value3_edit');
         $data->icon = $request->input('icon_edit');
         $data->order_number = $request->input('order_number_edit');
         $data->save();
 
         return redirect()->route('parameter-detail.view.data')->with('success', 'updated data successfully');
     }
 
     public function deleteData($id){
         $data = ParameterDetail::where('id', $id)->first();
 
         if(!$data){
             return redirect()->route('parameter-detail.view.data')->with('errors', 'data not found');
         }
 
         $data->delete();
 
         return redirect()->route('parameter-detail.view.data')->with('success', 'deleted data successfully');
     }
}
