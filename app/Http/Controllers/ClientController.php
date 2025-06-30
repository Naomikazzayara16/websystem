<?php

namespace App\Http\Controllers;

use App\Http\Requests\Client\EditClientRequest;
use App\Http\Requests\Client\InsertClientRequest;
use App\Http\Requests\SearchDataTable\SearchRequest;
use App\Models\Client;
use App\Models\Company;
use App\Models\File;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class ClientController extends Controller
{
    public function index(){
        $total = Client::count();

        $newThisMonth = Client::whereMonth('created_at', Carbon::now()->month)
                            ->whereYear('created_at', Carbon::now()->year)
                            ->count();

        $lastMonth = Client::whereMonth('created_at', Carbon::now()->subMonth()->month)
                            ->whereYear('created_at', Carbon::now()->subMonth()->year)
                            ->count();

        $thisYear = Client::whereYear('created_at', Carbon::now()->year)
                            ->count();

        $lastYear = Client::whereYear('created_at', Carbon::now()->subYear()->year)
                            ->count();

        $companies = Company::select('company_name', 'guid')->get();

        return view('dashboard.marketing.client.index', compact('total', 'newThisMonth', 'lastMonth', 'thisYear', 'lastYear', 'companies'));
    }

    public function getDataTable(SearchRequest $request)
     {
         $client = Client::with('company')->orderBy('created_at', 'desc');

         if($request->input('search')){
            $client = $client->whereRaw('LOWER(client_name) LIKE ?', ['%' . strtolower($request->input('search')) . '%']);
        }
 
         $data = new DataTables;
 
         return $data::of($client)
             ->addIndexColumn()
             ->make(true);
     }

     public function dropDownData()
     {
         $client = Client::with('company')->get();
 
         return response()->json(['data' => $client]);
     }

     public function listClient($guid)
     {
         $client = Client::where('company_guid', $guid)->with('company')->get();
 
         return response()->json(['data' => $client]);
     }
 
     public function create(InsertClientRequest $request)
     {
        $data = Client::create([
                    'code' => $request->input('code'),
                    'company_guid' => $request->input('company'),
                    'client_name' => $request->input('client_name'),
                    'phone_number' => $request->input('phone_number'),
                    'email' => $request->input('email'),
                    'npwp' => $request->input('npwp'),
                    'id_card' => $request->input('id_card'),
                    'url_legal' => $request->input('url_legal'),
                    'created_by' => $request->user()->guid,
                ]);

        //SAVE DOCUMENT
        $document = $request->file('url_legal');
        if ($document) {
            $fileSize = $document->getSize();

            $path = 'files/client/document legal/';
            $source_name = $document->hashName();
            $save_name = 'Document ' . '-' . $request->input('client_name') . '.' . $document->extension();
            $url = asset('storage/' . $path . $save_name);

            File::create([
                'type' => 'client-legal',
                'source_name' => $source_name,
                'save_name' => $save_name,
                'path' => $path,
                'size' => $fileSize,
                'extension' => $document->extension(),
                'references_guid' => $data->guid,
                'url' => $url,
                'created_by' => $request->user()->guid
            ]);

            $document->storeAs($path, $save_name, 'public');

            $data->url_legal = $url;
       }
       $data->save();
                
        return redirect()->route('client-view-data')->with('success', 'created data successfully');
     }
 
     public function viewData($guid)
     {
         $data = Client::with('company')->where('guid', $guid)->first();
 
         return response()->json(['data' => $data]);
     }
 
     public function update(EditClientRequest $request)
     {
         $data = Client::where('guid', $request->input('guid'))->first();
 
         if (!$data) {
             return redirect()->route('client-view-data')->with('errors', 'data not found');
         }
 
         $data->code = $request->input('code_edit');
         $data->company_guid = $request->input('company_edit');
         $data->client_name = $request->input('client_name_edit');
         $data->phone_number = $request->input('phone_number_edit');
         $data->email = $request->input('email_edit');
         $data->npwp = $request->input('npwp_edit');
         $data->id_card = $request->input('id_card_edit');
         
          //SAVE DOCUMENT
        $document = $request->file('url_legal_edit');
        if ($document) {
            $fileSize = $document->getSize();

            $path = 'files/client/document legal/';
            $source_name = $document->hashName();
            $save_name = 'Document Legal ' . '- ' . $request->input('client_name_edit') . '.' . $document->extension();
            $url = asset('storage/' . $path . $save_name);

            $file = File::where('references_guid', $request->input('guid'))->where('type', 'client-legal')->first();

            if(isset($file)){
                $file->source_name = $source_name;
                $file->save_name = $save_name;
                $file->size = $fileSize;
                $file->path = $path;
                $file->url = $url;
                $file->updated_by = $request->user()->guid;

                if (Storage::disk('public')->exists($path . $save_name)) {
                    Storage::disk('public')->delete($path . $save_name);
                }

                $document->storeAs($path, $save_name, 'public');
                $file->save();
                $data->url_legal = $url;
            }
            else{
                File::create([
                    'type' => 'client-legal',
                    'source_name' => $source_name,
                    'save_name' => $save_name,
                    'path' => $path,
                    'size' => $fileSize,
                    'extension' => $document->extension(),
                    'references_guid' => $data->guid,
                    'url' => $url,
                    'created_by' => $request->user()->guid
                ]);

                $document->storeAs($path, $save_name, 'public');

                $data->url_legal = $url;
            }
       }

         $data->save();
 
         return redirect()->route('client-view-data')->with('success', 'updated data successfully');
     }
 
     public function destroy($guid){
         $data = Client::where('guid', $guid)->first();
 
         if(!$data){
             return redirect()->route('client-view-data')->with('errors', 'data not found');
         }
 
         $data->delete();
 
         return redirect()->route('client-view-data')->with('success', 'deleted data successfully');
     }
}
