<?php

namespace App\Http\Controllers;

use App\Http\Requests\Network\EditNetworkRequest;
use App\Http\Requests\Network\InsertNetworkRequest;
use App\Models\Network;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class NetworkController extends Controller
{
    public function index(){
        return view('dashboard.marketing.network.index');
    }

    public function getDataTable(){
        $network = Network::orderBy('created_at', 'desc');

        $data = new DataTables;

        return $data::of($network)
                ->addIndexColumn()
                ->make(true);
    }

    public function listData()
    {
        $network = Network::get();

        return response()->json(['data' => $network]);
    }

    public function create(InsertNetworkRequest $request)
    {
        Network::create([
            'network_name' => $request->input('network_name'),
             'phone_number' => $request->input('phone_number'),
             'email' => $request->input('email'),
             'created_by' => $request->user()->guid
         ]);
 
         return redirect()->route('network-list.view.data')->with('success', 'Created data successfully');
    }

    public function viewData($guid)
     {
         $data = Network::where('guid', $guid)->first();
 
         return response()->json(['data' => $data]);
     }
 
     public function update(EditNetworkRequest $request)
     {
         $data = Network::where('guid', $request->input('guid'))->first();

         if(!$data){
            return redirect()->route('network-list.view.data')->with('errors', 'data not found');
        }

         $data->network_name = $request->input('network_name_edit');
         $data->phone_number = $request->input('phone_number_edit');
         $data->email = $request->input('email_edit');
         $data->updated_by = $request->user()->guid;
         $data->save();
 
         return redirect()->route('network-list.view.data')->with('success', 'updated data successfully');
     }
 
     public function destroy($guid){
         $data = Network::where('guid', $guid)->first();
 
         if(!$data){
             return redirect()->route('network-list.view.data')->with('errors', 'data not found');
         }
 
         $data->delete();
 
         return redirect()->route('network-list.view.data')->with('success', 'Deleted data successfully');
     }
}
