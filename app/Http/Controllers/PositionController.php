<?php

namespace App\Http\Controllers;

use App\Http\Requests\Position\EditPositionRequest;
use App\Http\Requests\Position\InsertPositionRequest;
use App\Http\Requests\SearchDataTable\SearchRequest;
use App\Models\ParameterMaster;
use App\Models\Position;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class PositionController extends Controller
{
    public function index()
    {
        $data = ParameterMaster::all();
        return view('dashboard.configuration.masterdata.position.index', compact('data'));
    }

     public function getDataTable(SearchRequest $request)
     {
        $search = $request->input('search');
        
         $position = Position::select(
            'code',
            'guid',
            'position_name',
            'description'
         )->orderByRaw('CAST(SUBSTRING(code, 5) AS UNSIGNED)');;
 
         if ($search) {
            $position = $position->whereRaw('LOWER(position_name) LIKE ?', ['%' . strtolower($search) . '%']);
        }

         $data = new DataTables;
 
         return $data::of($position)
             ->addIndexColumn()
             ->make(true);
     }

     public function listData()
     {
         $position = Position::all();
 
         return response()->json(['data' => $position]);
     }
 
     public function create(InsertPositionRequest $request)
     {
        Position::create([
            'code' => $request->input('code'),
             'position_name' => $request->input('position_name'),
             'description' => $request->input('description'),
             'created_by' => $request->user()->guid
         ]);
 
         return redirect()->route('masterdata.position.view')->with('success', 'created data successfully');
     }
 
     public function viewEdit($guid)
     {
         $data = Position::where('guid', $guid)->first();
 
         return response()->json(['data' => $data]);
     }
 
     public function update(EditPositionRequest $request)
     {
         $data = Position::where('guid', $request->input('guid_position'))->first();
 
         if (!$data) {
             return redirect()->route('masterdata.position.view')->with('errors', 'data not found');
         }
 
         $data->code = $request->input('code_edit');
         $data->position_name = $request->input('position_name_edit');
         $data->description = $request->input('description_edit');
         $data->save();
 
         return redirect()->route('masterdata.position.view')->with('success', 'updated data successfully');
     }
 
     public function destroy($guid){
         $data = Position::where('guid', $guid)->first();
 
         if(!$data){
             return redirect()->route('masterdata.position.view')->with('errors', 'data not found');
         }
 
         $data->delete();
 
         return redirect()->route('masterdata.position.view')->with('success', 'deleted data successfully');
     }
}
