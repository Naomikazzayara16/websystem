<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectActivity\EditProjectActivityRequest;
use App\Http\Requests\ProjectActivity\InsertProjectActivityRequest;
use App\Models\File;
use App\Models\ProjectActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectActivityController extends Controller
{
    public function viewData($guid){

        $data = ProjectActivity::where('guid', $guid)->with('project', 'type', 'pic')->first();
        return response()->json(['data' => $data]);
    }

    public function create(InsertProjectActivityRequest $request)
    {
        $data = ProjectActivity::create([
                'project_guid' => $request->input('project_guid_activity'),
                'title' => $request->input('title'),
                'start_date' => $request->input('start_date_activity'),
                'end_date' => $request->input('end_date_activity'),
                'type_activity_id' => $request->input('type_activity'),
                'description' => $request->input('description_activity'),
                'pic_guid' => $request->input('pic_activity'),
                'created_by' => $request->user()->guid
            ]);

            //SAVE DOCUMENT
            $document = $request->file('url_document_activity');
            if ($document) {
                $fileSize = $document->getSize();

                $path = 'files/project/document/';
                $source_name = $document->hashName();
                $save_name = 'Document-' . $data->title . '.' . $document->extension();
                $url = asset('storage/' . $path . $save_name);

                File::create([
                    'type' => 'project-document',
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

                $data->url_document = $url;
                $data->save();
            }


        return redirect()->route('project-view-page', ['guid' => $data->project_guid])->with('success', 'Created data successfully');
    }

    public function update(EditProjectActivityRequest $request){

        $data = ProjectActivity::where('guid', $request->input('activity_guid'))->first();

        $data->title = $request->input('title_edit');
        $data->type_activity_id = $request->input('type_activity_edit');
        $data->pic_guid = $request->input('pic_activity_edit');
        $data->start_date = $request->input('start_date_activity_edit');
        $data->end_date = $request->input('end_date_activity_edit');
        $data->description = $request->input('description_activity_edit');

        $document = $request->file('url_document_activity_edit');
        if ($document) {
            $fileSize = $document->getSize();

            $path = 'files/project/document/';
            $source_name = $document->hashName();
            $save_name = 'Document-' . $data->title . '.' . $document->extension();
            $url = asset('storage/' . $path . $save_name);

            $fileDocument = File::where('references_guid', $request->input('activity_guid'))->where('type', 'project-document')->first();

            if(isset($fileDocument)){

                $fileDocument->source_name = $source_name;
                $fileDocument->save_name = $save_name;
                $fileDocument->size = $fileSize;
                $fileDocument->path = $path;
                $fileDocument->url = $url;
                $fileDocument->updated_by = $request->user()->guid;

                if (Storage::disk('public')->exists($path . $save_name)) {
                    Storage::disk('public')->delete($path . $save_name);
                }

                $fileDocument->storeAs($path, $save_name, 'public');
                $fileDocument->save();
            }
            else{
                File::create([
                    'type' => 'project-document',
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
            }

            $data->url_document = $url;
        }

        $data->updated_by = $request->user()->guid;
        $data->save();

        return redirect()->route('project-view-page', ['guid' => $data->project_guid])->with('success', 'Updated data successfully');
    }

    public function destroy($guid){
        $data = ProjectActivity::where('guid', $guid)->first();

        if(!$data){
            return redirect()->route('project-view-page', ['guid' => $guid])->with('errors', 'data not found');
        }

        $data->delete();

        session()->flash('success', 'Deleted data successfully');

        return response()->json([
            'success' => true,
            'message' => 'Deleted data successfully'
        ]); 
    }
}
