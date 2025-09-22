<?php

namespace App\Http\Controllers;

use App\Http\Requests\LeadsMember\EditMemberRequest;
use App\Http\Requests\LeadsMember\InsertMemberRequest;
use App\Http\Requests\SearchDataTable\SearchRequest;
use App\Models\LeadsRelationMember;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class LeadsMemberController extends Controller
{
    public function getDataTable(SearchRequest $request)
    {
        $member = LeadsRelationMember::where('leads_guid', $request->input('guid'))->with('leads', 'leads_member')->orderBy('created_at', 'desc');

        if ($request->input('search')) {
            $search = strtolower($request->input('search'));

            $member = $member->whereHas('leads_member', function ($q) use ($search) {
                $q->whereRaw('LOWER(name) LIKE ?', ["%{$search}%"]);
            });
        }

        $data = new DataTables;

        return $data::of($member)
            ->addIndexColumn()
            ->make(true);
    }

    public function viewData($leads_guid, $pic_guid)
    {
        $data = LeadsRelationMember::with('leads', 'leads_member')
            ->where('leads_guid', $leads_guid)
            ->where('pic_guid', $pic_guid)->first();

        return response()->json(["data" => $data]);
    }

    public function create(InsertMemberRequest $request)
    {
        LeadsRelationMember::create([
            'leads_guid' => $request->input('leads_guid_member'),
            'pic_guid' => $request->input('pic_member'),
            'created_by' => $request->user()->guid
        ]);

        session()->flash('section', 'member');
        return redirect()->route('leads-view-page', ['guid' => $request->input('leads_guid_member')])->with('success', 'Created data successfully');
    }

    public function update(EditMemberRequest $request)
    {
        $updated = LeadsRelationMember::where('leads_guid', $request->input('leads_guid_member_edit'))
            ->where('pic_guid', $request->input('pic_member_past'))
            ->update([
                'pic_guid' => $request->input('pic_member_edit')
            ]);

        session()->flash('section', 'member');
        return redirect()->route('leads-view-page', ['guid' => $request->input('leads_guid_member_edit')])->with('success', 'Updated data successfully');
    }

    public function destroy($leads_guid, $pic_guid)
    {
        $data = LeadsRelationMember::where('leads_guid', $leads_guid)
            ->where('pic_guid', $pic_guid)
            ->delete();

        session()->flash('section', 'member');
        session()->flash('success', 'Deleted data successfully');

        return response()->json([
            'success' => true,
            'message' => 'Deleted data successfully'
        ]);
    }
}
