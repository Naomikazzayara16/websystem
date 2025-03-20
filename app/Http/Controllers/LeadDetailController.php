<?php

namespace App\Http\Controllers;

use App\Http\Requests\LeadsDetail\EditLeadsDetailRequest;
use App\Http\Requests\LeadsDetail\InsertLeadsDetailRequest;
use App\Models\File;
use App\Models\LeadsDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class LeadDetailController extends Controller
{
    public function index($leads_guid){
        return view('dashboard.marketing.leads.leads_detail.index', compact('leads_guid'));
    }

    public function getDataTable(){
        $leads = LeadsDetail::with('leads', 'type_detail')->orderBy('created_at', 'desc');

        $data = new DataTables;

        return $data::of($leads)
            ->addIndexColumn()
            ->make(true);
    }

    public function create(InsertLeadsDetailRequest $request, $leads_guid)
    {
        $data = LeadsDetail::create([
                'leads_guid' => $request->input('leads_guid'),
                'type_leads_detail_id' => $request->input('type_leads_detail_id'),
                'notes' => $request->input('notes'),
                'created_by' => $request->user()->guid
            ]);

        //SAVE DOCUMENT
        $document = $request->file('url_document');
        if ($document) {
            $fileSize = $document->getSize();

            $path = 'files/leads/document/';
            $source_name = $document->hashName();
            $url = asset('storage/' . $path . $source_name);

            File::create([
                'type' => 'leads-document',
                'source_name' => $source_name,
                'save_name' => $source_name,
                'path' => $path,
                'size' => $fileSize,
                'extension' => $document->extension(),
                'references_guid' => $data->guid,
                'url' => $url,
                'created_by' => $request->user()->guid
            ]);

            $document->storeAs($path, $source_name, 'public');

            $data->url_document = $url;
            $data->save();
        }

        return redirect()->route('leads-detail-list.view.data', ['leads_guid' => $leads_guid])->with('success', 'created data successfully');
    }

    public function viewData($leads_guid, $leads_detail_guid){

        $data = LeadsDetail::where('guid', $leads_detail_guid)->with('leads', 'type_detail')->first();
       
        return response()->json(['data' => $data]);
    }

    public function update(EditLeadsDetailRequest $request, $leads_guid){

        $data = LeadsDetail::where('guid', $request->input('guid'))->first();

        $data->leads_guid = $request->input('leads_guid_edit');
        $data->type_leads_detail_id = $request->input('type_leads_detail_id_edit');
        $data->notes = $request->input('notes_edit');
        $data->updated_by = $request->user()->guid;

        //SAVE DOCUMENT
        $document = $request->file('url_document_edit');
        if ($document) {
            $fileSize = $document->getSize();

            $path = 'files/leads/document/';
            $source_name = $document->hashName();
            $url = asset('storage/' . $path . $source_name);

            $fileDocument = File::where('references_guid', $request->input('guid'))->where('type', 'leads-document')->first();

            if(isset($fileDocument)){

                $fileDocument->source_name = $source_name;
                $fileDocument->save_name = $source_name;
                $fileDocument->size = $fileSize;
                $fileDocument->path = $path;
                $fileDocument->url = $url;
                $fileDocument->updated_by = $request->user()->guid;

                if (Storage::disk('public')->exists($path . $source_name)) {
                    Storage::disk('public')->delete($path . $source_name);
                }

                $fileDocument->storeAs($path, $source_name, 'public');
                $fileDocument->save();
            }
            else{
                File::create([
                    'type' => 'leads-document',
                    'source_name' => $source_name,
                    'save_name' => $source_name,
                    'path' => $path,
                    'size' => $fileSize,
                    'extension' => $document->extension(),
                    'references_guid' => $data->guid,
                    'url' => $url,
                    'created_by' => $request->user()->guid
                ]);
    
                $document->storeAs($path, $source_name, 'public');
            }

            $data->url_document = $url;
        }
        
        $data->save();

        return redirect()->route('leads-detail-list.view.data', ['leads_guid' => $leads_guid])->with('success', 'Updated data successfully');
    }

    public function destroy($leads_guid, $leads_detail_guid){
        $data = LeadsDetail::where('guid', $leads_detail_guid)->first();

        if(!$data){
            return redirect()->route('leads-detail-list.view.data', ['leads_guid' => $leads_guid])->with('errors', 'data not found');
        }

        $data->delete();

        return redirect()->route('leads-detail-list.view.data', ['leads_guid' => $leads_guid])->with('success', 'deleted data successfully');
    }
}
