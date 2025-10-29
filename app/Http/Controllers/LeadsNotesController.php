<?php

namespace App\Http\Controllers;

use App\Http\Requests\LeadsNotes\EditLeadsNotesRequest;
use App\Http\Requests\LeadsNotes\InsertLeadsNotesRequest;
use App\Http\Requests\SearchDataTable\SearchRequest;
use App\Models\LeadsNote;
use Illuminate\Http\Request;

class LeadsNotesController extends Controller
{
    public function viewData($guid){

        $data = LeadsNote::where('guid', $guid)->with('leads', 'status')->first();
        return response()->json(['data' => $data]);
    }

    public function create(InsertLeadsNotesRequest $request)
    {
        $data = LeadsNote::create([
                'leads_guid' => $request->input('leads_guid_notes'),
                'status_notes_id' => $request->input('status_notes'),
                'notes' => $request->input('notes'),
                'created_by' => $request->user()->guid
            ]);
           
        session()->flash('section', 'notes');
        return redirect()->route('leads-view-page', ['guid' => $data->leads_guid])->with('success', 'Created data successfully');
    }

    public function update(EditLeadsNotesRequest $request){
        $data = LeadsNote::where('guid', $request->input('notes_guid'))->first();

        $data->notes = $request->input('notes_edit');
        $data->status_notes_id = $request->input('status_notes_edit');
        
        $data->updated_by = $request->user()->guid;
        $data->save();

        session()->flash('section', 'notes');
        return redirect()->route('leads-view-page', ['guid' => $data->leads_guid])->with('success', 'Updated data successfully');
    }

    public function destroy($guid){
        $data = LeadsNote::where('guid', $guid)->first();

        if(!$data){
            return redirect()->route('leads-view-page', ['guid' => $guid])->with('errors', 'data not found');
        }

        $data->delete();

        session()->flash('section', 'notes');
        session()->flash('success', 'Deleted data successfully');
        return response()->json([
            'success' => true,
            'message' => 'Deleted data successfully'
        ]); 
    }
}
