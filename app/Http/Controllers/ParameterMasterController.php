<?php

namespace App\Http\Controllers;

use App\Http\Requests\ParameterMaster\EditParameterMasterRequest;
use App\Http\Requests\ParameterMaster\InsertParameterMasterRequest;
use App\Http\Requests\ParameterMaster\SearchRequest;
use App\Models\ParameterDetail;
use App\Models\ParameterMaster;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ParameterMasterController extends Controller
{
    public function index(Request $request){
        $data = ParameterMaster::with('parameter_details')->get();
        $id = $request->query('id');

        $data_master = ParameterMaster::where('id', $id)->with('parameter_details')->first();
        
        return view('dashboard.configuration.masterdata.parameter.index', compact('data', 'data_master'));
    }

    public function getDataTableV2(SearchRequest $request)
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

     public function listData()
     {
         $parameter = ParameterMaster::all();
 
         return response()->json(['data' => $parameter]);
     }

     public function listDataDetail($id, SearchRequest $request)
     {
        $parameter = ParameterDetail::where('parameter_master_id', $id)->orderBy('order_number', 'asc')->get();

        return response()->json(['data' => $parameter]);
     }
 
     public function create(InsertParameterMasterRequest $request)
     {
        $data_master = ParameterMaster::where('id', $request->input('parameter_master_id'))->first();

        $data_master->parameter_master_name = $request->input('parameter_master_name');
        $data_master->updated_by = $request->user()->guid;
        $data_master->save();

        foreach($request->input('parameter_detail') as $detail){
            ParameterDetail::create([
                'parameter_master_id' => $data_master->id,
                'value1' => $detail['value1'],
                'value2' => $detail['value2'],
                'value3' => $detail['value3'],
                'icon' => $detail['icon'],
                'order_number' => $detail['order_number'],
                'created_by' => $request->user()->guid
            ]);
        }
 
        session()->flash('success', 'Created data successfully');

        return response()->json([
            'success' => true,
            'message' => 'Created data successfully',
            'id' => $data_master->id
        ], 200);
     }
 
     public function viewData($id)
     {
         $data = ParameterMaster::where('id', $id)->first();
 
         return response()->json(['data' => $data]);
     }
 
     public function destroy($id){
         $data = ParameterMaster::where('id', $id)->first();
 
         if(!$data){
             return redirect()->route('parameter-master.view.data')->with('errors', 'data not found');
         }
 
         $data->delete();
 
         return redirect()->route('parameter-master.view.data')->with('success', 'deleted data successfully');
     }
}
