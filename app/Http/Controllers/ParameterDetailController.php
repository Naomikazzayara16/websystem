<?php

namespace App\Http\Controllers;

use App\Http\Requests\ParameterDetail\EditParameterDetailRequest;
use App\Http\Requests\ParameterDetail\InsertParameterDetailRequest;
use App\Http\Requests\ParameterMaster\SearchRequest;
use App\Http\Requests\ParameterDetail\EditOrderNumberRequest;
use App\Models\ParameterDetail;
use App\Models\ParameterMaster;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ParameterDetailController extends Controller
{
    public function index($id){
        $data = ParameterMaster::with('parameter_details')->get();

        $data_master = ParameterMaster::where('id', $id)->with('parameter_details')->first();

        return view('dashboard.configuration.masterdata.parameter.index', compact('data', 'data_master'));
    }

    public function getDataTable(SearchRequest $request)
    {
        $search = $request->input('search');

        $parameter = ParameterDetail::where('parameter_master_id', $request->input('id'))->orderBy('order_number', 'asc');

        if ($search) {
            $parameter = $parameter->whereRaw('LOWER(value1) LIKE ?', ['%' . strtolower($search) . '%']);
        }

         $data = new DataTables;
 
         return $data::of($parameter)
             ->addIndexColumn()
             ->make(true);
     }

     public function dropDownData($id)
     {
        $parameter = ParameterDetail::where('parameter_master_id', $id)->orderBy('order_number', 'asc')->get();

        return response()->json(['data' => $parameter]);
     }

     public function create(InsertParameterDetailRequest $request)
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
 
         return redirect()->back()->with('success', 'Created data successfully');
     }
 
     public function viewData($id)
     {
         $data = ParameterDetail::where('id', $id)->with('parameter_master')->first();
 
         return response()->json(['data' => $data]);
     }
 
     public function update(EditParameterDetailRequest $request)
     {
         $data = ParameterDetail::where('id', $request->input('id'))->first();

         if(!$data){
            return redirect()->route('parameter-detail-view-data', ['id' => $data->parameter_master_id])->with('errors', 'data not found');
        }

         $data->value1 = $request->input('value1_edit');
         $data->value2 = $request->input('value2_edit');
         $data->value3 = $request->input('value3_edit');
         $data->icon = $request->input('icon_edit');
         $data->order_number = $request->input('order_number_edit');
         $data->save();
 
         return redirect()->route('parameter-detail-view-data', ['id' => $data->parameter_master_id])->with('success', 'updated data successfully');
     }
 
     public function destroy($id){
         $data = ParameterDetail::where('id', $id)->first();
 
         if(!$data){
             return redirect()->route('parameter-detail-view-data')->with('errors', 'data not found');
         }
 
         $data->delete();
 
         return redirect()->route('parameter-detail-view-data', ['id' => $data->parameter_master_id])->with('success', 'deleted data successfully');
     }

     public function editOrderNumber(EditOrderNumberRequest $request)
     {
         $data = ParameterDetail::where('id', $request->input('id'))->first();
         $dataPast = ParameterDetail::where('parameter_master_id', $data->parameter_master_id)->where('order_number', $request->input('order_number'))->first();
         
         $orderNew = $data->order_number;

        if(!$data){
            return redirect()->route('parameter-detail-view-data', ['id' => $data->parameter_master_id])->with('errors', 'data not found');
        }

        $data->order_number = $request->input('order_number');
        $data->save();

        if($dataPast){
            $dataPast->order_number = $orderNew;
            $dataPast->save();
        }
 
         return response()->json([
            'success' => true,
            'message' => 'Updated data successfully'
        ], 200);
     }
}
