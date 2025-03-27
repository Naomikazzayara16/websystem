<?php

namespace App\Http\Controllers;

use App\Http\Requests\Attendance\EditAttendanceRequest;
use App\Http\Requests\Attendance\FilterAttendanceRequest;
use App\Http\Requests\Attendance\InsertAttendanceRequest;
use App\Models\Attendance;
use App\Models\AttendanceActivitie;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class AttendanceController extends Controller
{
    public function index()
    {

        return view('dashboard.humanresources.attendance.index');
    }

    public function getDataTable()
    {

        $attendance = Attendance::with('user', 'user.position', 'office')->orderBy('created_at', 'desc');

        $data = new DataTables();

        return $data::of($attendance)
            ->addIndexColumn()
            ->make(true);
    }

    public function viewData($guid){
        $data = Attendance::where('guid', $guid)->with('user', 'office')->first();

        return response()->json(['data' => $data]);
    }

    public function create(InsertAttendanceRequest $request)
    {

        $existingData = Attendance::where('user_guid', $request->input('user_guid'))->whereDate('check_in', Carbon::today())->first();

        if ($existingData) {
            return redirect()->route('hr.attendance.view.data')->with('errors', 'User already check in');
        }

        $data = Attendance::create([
            'user_guid' => $request->input('user_guid'),
            'office_guid' => $request->input('office_guid'),
            'latitude' => $request->input('latitude'),
            'longitude' => $request->input('longitude'),
            'check_in' => Carbon::now(),
            'url_selfie' => $request->input('url_selfie'),
            'reason' => $request->input('reason'),
            'created_by' => $request->user()->guid,
        ]);

        AttendanceActivitie::create([
            'attendance_guid' => $data->guid,
            'user_guid' => $request->input('user_guid'),
            'activity_type' => 'check in',
            'activity_time' => Carbon::now(),
            'created_by' => $request->user()->guid
        ]);

        return redirect()->route('hr.attendance.view.data')->with('success', 'User check in succsessfully');
    }

    public function update(EditAttendanceRequest $request, $guid)
    {

        $data = Attendance::where('guid', $guid)->where('user_guid', $request->input('user_guid'))->first();

        $data->check_out = Carbon::now();
        $data->updated_by = $request->user()->guid;

        AttendanceActivitie::create([
            'attendance_guid' => $data->guid,
            'user_guid' => $request->input('user_guid'),
            'activity_type' => 'check out',
            'activity_time' => Carbon::now(),
            'created_by' => $request->user()->guid
        ]);

        $data->save();

        session()->flash('success', 'User check out succsessfully');

        return response()->json(['success' => 'User check out succsessfully']);
    }

    public function filterData(FilterAttendanceRequest $request)
    {
        $isFilter = $request->input('isFilter');

        $data = Attendance::with(['office', 'user', 'user.position']);

        //COUNT FILTER DATA
        $countFilter = 0;
        $data->when($request->filled('user'), function ($query) use ($request, &$countFilter) {
            $query->where('user_guid', $request->input('user'));
            $countFilter += 1;
        });

        $data->when($request->filled('office'), function ($query) use ($request, &$countFilter) {
            $query->where('office_guid', $request->input('office'));
            $countFilter += 1;
        });

        $data->orderBy('created_at', 'desc');

        return response()->json([
            'data' => DataTables::of($data)->addIndexColumn()->make(true)->getData(),
            'isFilter' => $isFilter,
            'countFilter' => $countFilter,
        ]);
    }
}
