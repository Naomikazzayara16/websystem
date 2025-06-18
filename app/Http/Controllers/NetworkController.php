<?php

namespace App\Http\Controllers;

use App\Http\Requests\Network\EditNetworkRequest;
use App\Http\Requests\Network\InsertNetworkRequest;
use App\Http\Requests\SearchDataTable\SearchRequest;
use App\Models\Network;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Yajra\DataTables\Facades\DataTables;

class NetworkController extends Controller
{
    public function index(){
        $total = Network::count();

        $newThisMonth = Network::whereMonth('created_at', Carbon::now()->month)
                            ->whereYear('created_at', Carbon::now()->year)
                            ->count();

        $lastMonth = Network::whereMonth('created_at', Carbon::now()->subMonth()->month)
                            ->whereYear('created_at', Carbon::now()->subMonth()->year)
                            ->count();

        $thisYear = Network::whereYear('created_at', Carbon::now()->year)
                            ->count();

        $lastYear = Network::whereYear('created_at', Carbon::now()->subYear()->year)
                            ->count();

        return view('dashboard.marketing.network.index', compact('total', 'newThisMonth', 'lastMonth', 'thisYear', 'lastYear'));
    }

    public function getDataTable(SearchRequest $request){
        $network = Network::orderBy('created_at', 'desc');

        if($request->input('search')){
            $network = $network->whereRaw('LOWER(network_name) LIKE ?', ['%' . strtolower($request->input('search')) . '%']);
        }

        $data = new DataTables;

        return $data::of($network)
                ->addIndexColumn()
                ->make(true);
    }

    public function dropDownData()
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
 
         return redirect()->route('network-view-data')->with('success', 'Created data successfully');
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
            return redirect()->route('network-view-data')->with('errors', 'data not found');
        }

         $data->network_name = $request->input('network_name_edit');
         $data->phone_number = $request->input('phone_number_edit');
         $data->email = $request->input('email_edit');
         $data->updated_by = $request->user()->guid;
         $data->save();
 
         return redirect()->route('network-view-data')->with('success', 'updated data successfully');
     }
 
     public function destroy($guid){
         $data = Network::where('guid', $guid)->first();
 
         if(!$data){
             return redirect()->route('network-view-data')->with('errors', 'data not found');
         }
 
         $data->delete();
 
         return redirect()->route('network-view-data')->with('success', 'Deleted data successfully');
     }
}
