<?php

namespace App\Http\Controllers;

use App\Http\Requests\LeadsDocument\EditLeadsDocumentRequest;
use App\Http\Requests\LeadsDocument\InsertLeadsDocumentRequest;
use App\Http\Requests\SearchDataTable\SearchRequest;
use App\Models\LeadsDocument;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class LeadsDocumentController extends Controller
{
    public function getDataTable(SearchRequest $request)
    {
        $document = LeadsDocument::where('leads_guid', $request->input('guid'))->with('leads')->orderBy('created_at', 'desc');

        if ($request->input('search')) {
            if ($request->input('search')) {
                $document = $document->whereRaw('LOWER(document_name) LIKE ?', ['%' . strtolower($request->input('search')) . '%']);
            }
        }

        $data = new DataTables;

        return $data::of($document)
            ->addIndexColumn()
            ->make(true);
    }

    public function viewData($guid)
    {
        $data = LeadsDocument::where('guid', $guid)->with('leads')->first();
        return response()->json(['data' => $data]);
    }

    public function create(InsertLeadsDocumentRequest $request)
    {
        $data = LeadsDocument::create([
            'leads_guid' => $request->input('leads_guid_document'),
            'document_name' => $request->input('document_name'),
            'url_document' => $request->input('url_document'),
            'created_by' => $request->user()->guid
        ]);

        session()->flash('section', 'document');

        return redirect()->route('leads-view-page', ['guid' => $data->leads_guid])->with('success', 'Created data successfully');
    }

    public function update(EditLeadsDocumentRequest $request)
    {
        $data = LeadsDocument::where('guid', $request->input('document_guid'))->first();

        $data->document_name = $request->input('document_name_edit');
        $data->url_document = $request->input('url_document_edit');

        $data->updated_by = $request->user()->guid;
        $data->save();

        session()->flash('section', 'document');

        return redirect()->route('leads-view-page', ['guid' => $data->leads_guid])->with('success', 'Updated data successfully');
    }

    public function destroy($guid)
    {
        $data = LeadsDocument::where('guid', $guid)->first();

        if (!$data) {
            return redirect()->route('leads-view-page', ['guid' => $guid])->with('errors', 'data not found');
        }

        $data->delete();

        session()->flash('success', 'Deleted data successfully');
        session()->flash('section', 'document');

        return response()->json([
            'success' => true,
            'message' => 'Deleted data successfully'
        ]);
    }
}
