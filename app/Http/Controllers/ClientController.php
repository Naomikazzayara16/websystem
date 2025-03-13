<?php

namespace App\Http\Controllers;

use App\Http\Requests\Client\EditClientRequest;
use App\Http\Requests\Client\InsertClientRequest;
use App\Models\Client;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ClientController extends Controller
{
    public function index(){
        return view('dashboard.project.client.index');
    }

    public function getDataTable()
     {
         $client = Client::with('company')->orderBy('created_at', 'desc');
 
         $data = new DataTables;
 
         return $data::of($client)
             ->addIndexColumn()
             ->make(true);
     }

     public function listData()
     {
         $client = Client::all();
 
         return response()->json(['data' => $client]);
     }

     public function listClient($guid)
     {
         $client = Client::where('company_guid', $guid)->get();
 
         return response()->json(['data' => $client]);
     }
 
     public function addData(InsertClientRequest $request)
     {
        $data = Client::create([
                    'code' => $request->input('code'),
                    'company_guid' => $request->input('company_guid'),
                    'client_name' => $request->input('client_name'),
                    'phone_number' => $request->input('phone_number'),
                    'email' => $request->input('email'),
                    'created_by' => $request->user()->guid,
                ]);
                
        return redirect()->route('client.view.data')->with('success', 'created data successfully');
     }
 
     public function viewData($guid)
     {
         $data = Client::with('company')->where('guid', $guid)->first();
 
         return response()->json(['data' => $data]);
     }
 
     public function editData(EditClientRequest $request)
     {
         $data = Client::where('guid', $request->input('guid'))->first();
 
         if (!$data) {
             return redirect()->route('client.view.data')->with('errors', 'data not found');
         }
 
         $data->code = $request->input('code_edit');
         $data->company_guid = $request->input('company_guid_edit');
         $data->client_name = $request->input('client_name_edit');
         $data->phone_number = $request->input('phone_number_edit');
         $data->email = $request->input('email_edit');

         $data->save();
 
         return redirect()->route('client.view.data')->with('success', 'updated data successfully');
     }
 
     public function deleteData($guid){
         $data = Client::where('guid', $guid)->first();
 
         if(!$data){
             return redirect()->route('client.view.data')->with('errors', 'data not found');
         }
 
         $data->delete();
 
         return redirect()->route('client.view.data')->with('success', 'deleted data successfully');
     }
}
