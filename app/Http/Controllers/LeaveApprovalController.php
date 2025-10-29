<?php

namespace App\Http\Controllers;

use App\Http\Requests\LeaveApproval\InsertLeaveApproval;
use App\Http\Requests\LeaveApproval\EditLeaveApproval;
use App\Http\Requests\SearchDataTable\SearchRequest;
use App\Models\LeaveRequest;
use App\Models\ParameterDetail;
use App\Models\PublicHoliday;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;


class LeaveApprovalController extends Controller
{

public function index()
{
    $user = Auth::user();
    $userGuid   = $user->guid;
    $roleAdmin  = config('constant.admin_role_guid');
    $roleUser   = config('constant.user_role_guid');

        $draft = ParameterDetail::where('value1', 'like', '%Draft%')->first();
        $waiting = ParameterDetail::where('value1', 'like', '%Waiting%')->first();

        $leaveQuery = LeaveRequest::where('status_leave_id','!=', $draft->id)->where('user_request_guid', '!=', $userGuid);
        $users      = User::select('guid', 'name')->get();


    // TOTAL
    $total = $leaveQuery
        ->whereYear('start_date', Carbon::now()->year)
        ->count();

    // NEW THIS MONTH
    $newThisMonth = (clone $leaveQuery)
        ->whereMonth('start_date', Carbon::now()->month)
        ->whereYear('start_date', Carbon::now()->year)
        ->count();

    // NEXT MONTH
    $nextMonth = (clone $leaveQuery)
        ->whereMonth('start_date', Carbon::now()->addMonth()->month)
        ->whereYear('start_date', Carbon::now()->addMonth()->year)
        ->count();

    // DATA CHART LEAVE TYPE
    $leaveTypes = (clone $leaveQuery)
        ->with('type_leave')
        ->select('type_leave_id', DB::raw('count(*) as total'))
        ->whereMonth('start_date', Carbon::now()->month)
        ->whereYear('start_date', Carbon::now()->year)   
        ->groupBy('type_leave_id')
        ->get()
        ->map(fn($item) => [
            'label' => $item->type_leave->value1 ?? '-',
            'total' => $item->total,
        ]);

    $leaveTypeLabels = $leaveTypes->pluck('label');
    $leaveTypeData   = $leaveTypes->pluck('total');

    // DATA CHART LEAVE STATUS
    $leaveStatuses = (clone $leaveQuery)
        ->with('status_leave')
        ->select('status_leave_id', DB::raw('count(*) as total'))
        ->whereMonth('start_date', Carbon::now()->month)
        ->whereYear('start_date', Carbon::now()->year)
        ->groupBy('status_leave_id')
        ->get()
        ->map(fn($item) => [
            'label' => $item->status_leave->value1 ?? '-',
            'total' => $item->total,
        ]);

    $leaveStatusLabels = $leaveStatuses->pluck('label');
    $leaveStatusData   = $leaveStatuses->pluck('total');

    // PARAMETER TYPES & STATUSES
    $types = ParameterDetail::where('parameter_master_id', config('constant.leave_request_type'))
        ->select('id', 'value1')
        ->orderBy('order_number', 'asc')
        ->get();

    $statuses = ParameterDetail::where('parameter_master_id', config('constant.leave_request_status'))
        ->where('value1', 'not like', '%Draft%')
        ->select('id', 'value1')
        ->orderBy('order_number', 'asc')
        ->get();


    $publicHolidays = PublicHoliday::pluck('date')->toArray();

    $leaveRequests = LeaveRequest::select('start_date', 'end_date')
                     ->whereNotIn('status_leave_id', [
                        $draft->id,
                        $waiting->id
                    ])
        ->where('user_request_guid', $userGuid)
        ->get();

    $blockedDates = [];
    foreach ($leaveRequests as $leave) {
        $start = Carbon::parse($leave->start_date);
        $end   = Carbon::parse($leave->end_date);

        while ($start->lte($end)) {
            $blockedDates[] = $start->format('Y-m-d');
            $start->addDay();
        }
    }

    $statusDraft   = $draft->id;
    $statusWaiting = $waiting->id;

    

    return view('dashboard.humanresources.leave.approval.index', compact(
        'roleUser',
        'roleAdmin',
        'total',
        'users',
        'newThisMonth',
        'nextMonth',
        'leaveTypeLabels',
        'leaveTypeData',
        'leaveStatusLabels',
        'leaveStatusData',
        'types',
        'statuses',
        'publicHolidays',
        'blockedDates',
        'statusDraft',
        'statusWaiting'
    ));
}

public function getDataTable(SearchRequest $request)
{
    $user = $request->user();
    $user->load('role');

    $draft = ParameterDetail::where('value1', 'like', '%Draft%')->first();
    $waiting = ParameterDetail::where('value1', 'like', '%Waiting%')->first();

    // Base query LeaveRequest
    $leave = LeaveRequest::with('user_request', 'user_request.position','type_leave', 'status_leave')
            ->where('status_leave_id', '!=', $draft->id)            
            ->where('user_request_guid', '!=', Auth::user()->guid) 
            ->orderBy('created_at', 'desc');


    // Filter search by user name
    if ($request->input('search')) {
        $leave = $leave->whereHas('user_request', function ($query) use ($request) {
            $query->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($request->input('search')) . '%']);
        });
    }
    
    if ($request->input('name')) {
        $leave = $leave->where('user_request_guid', $request->input('name'));
    }

    // Filter type leave
    if ($request->input('type')) {
        $leave = $leave->where('type_leave_id', $request->input('type'));
    }

    // Filter status leave
    if ($request->input('status')) {
        $leave = $leave->where('status_leave_id', $request->input('status'));
    }

    if ($request->input('start_date') && $request->input('end_date')) {
        $start = $request->input('start_date');
        $end   = $request->input('end_date');
        //dd($request->input('start_date'), $request->input('end_date'));

        if ($start && $end) {
            if ($start === $end) {
                // filter 1 hari
                $leave = $leave->whereDate('start_date', $start);
            } else {
                // filter range tanggal
                $leave = $leave->whereDate('start_date', '>=', $start)
                            ->whereDate('start_date', '<=', $end);
            }
        }
    }
    
        //dd($request->all());
        return DataTables::of($leave)
            ->addIndexColumn()
            ->make(true);
    }


    public function dropDownData()
    {

        $data = LeaveRequest::with('user_request', 'type_leave')->get();
   
        return response()->json(['data' => $data]);
    }

    //detail
    public function viewData($guid)
    {
        
        $data = LeaveRequest::with('user_request','user_request.department','user_request.position', 'user_approved', 'type_leave', 'status_leave')
                           ->where('guid', $guid)
                           ->first();
        

        return response()->json(['data' => $data]);
    }




    // public function create(InsertLeaveApproval $request)
    // {
    //     $user = $request->user();
    //     $userGuid = $user->guid;

    //     $currentYear = now()->year;
    //     $maxLeaveDays = config('constant.leave_request_max'); // maksimal cuti kerja per tahun pake constant
    //     $publicHolidays = DB::table('public_holidays')->pluck('date')->toArray(); // ambil semua tanggal libur

    //     // Ambil semua cuti user di tahun ini
    //     $leaves = LeaveRequest::where('user_request_guid', $userGuid)
    //                 ->whereYear('start_date', $currentYear)
    //                 ->whereNotIn('status_leave_id', [
    //                     config('constant.leave_request_draft'),
    //                     config('constant.leave_request_rejected')
    //                 ])
    //                 ->get();
        
    //     $totalDaysTaken = 0;
    //     foreach ($leaves as $leave) {
    //         if ($leave->start_date && $leave->end_date) {
    //             $start = Carbon::parse($leave->start_date);
    //             $end   = Carbon::parse($leave->end_date);

    //             while ($start->lte($end)) {
    //                 $formattedDate = $start->format('Y-m-d'); 
    //                 if ($start->dayOfWeek != Carbon::SATURDAY 
    //                     && $start->dayOfWeek != Carbon::SUNDAY 
    //                     && !in_array($formattedDate, $publicHolidays)) {
    //                     $totalDaysTaken++;
    //                 }
    //                 $start->addDay();
    //             }
    //         }
    //     }


    //     // Hitung hari kerja cuti yang diajukan sekarang
    //     $startNew = Carbon::parse($request->input('start_date'));
    //     $endNew   = Carbon::parse($request->input('end_date'));
    //     $newLeaveDays = 0;
    //         while ($startNew->lte($endNew)) {
    //             $formattedDate = $startNew->format('Y-m-d'); // tambahkan ini
    //             if ($startNew->dayOfWeek != Carbon::SATURDAY 
    //                 && $startNew->dayOfWeek != Carbon::SUNDAY 
    //                 && !in_array($formattedDate, $publicHolidays)) {
    //                 $newLeaveDays++;
    //             }
    //             $startNew->addDay();
    //         }


    //     //         dd([
    //     //     'totalDaysTaken' => $totalDaysTaken,
    //     //     'newLeaveDays' => $newLeaveDays,
    //     //     'sum' => $totalDaysTaken + $newLeaveDays,
    //     // ]);
    //     if (($totalDaysTaken + $newLeaveDays) >= $maxLeaveDays) {
    //         return redirect()->route('leave-approval-view-data')
    //                         ->with('errors_import', ['You have exceeded the maximum leave days for this year.']);
    //     }



    //     $statusId = $request->input('action') === 'draft'
    //         ? config('constant.leave_request_draft')
    //         : config('constant.leave_request_waiting');
        
    //         //dd($request->all());

            
    //     // create leave request
    //     LeaveRequest::create([
    //         'user_request_guid' => $user->guid,
    //         'type_leave_id'     => $request->input('type_leave_id'),
    //         'status_leave_id'   => $statusId,
    //         'start_date'        => $request->input('start_date'),
    //         'end_date'          => $request->input('end_date'),
    //         'description'       => $request->input('description'),
    //     ]);

    //     return redirect()->route('leave-approval-view-data')->with('success', 'Created data successfully');
    // }



public function update(EditLeaveApproval $request)
{
    $data = LeaveRequest::where('guid', $request->input('guid'))->firstOrFail();
    $user = $request->user();
    
    $userGuid  = $user->guid;
    $data->updated_by    = $userGuid;    
    $data->status_leave_id  = $request->input('status_edit');
    $data->reason           = $request->input('reason_edit');
    $data->approved_by_guid = $userGuid;
    $data->approved_at      = now();
         
    //dd(route('leave-approval-view-data'));

    $data->save();

    return redirect()->route('leave-approval-view-data')->with('success', 'Updated data successfully');
}



    public function destroy($guid)
    {
        $data = LeaveRequest::where('guid', $guid)->first();

        if (!$data) {
            return redirect()->route('leave-approval-view-data')->with('errors', 'Data not found');
        }

        $data->delete();

        return redirect()->route('leave-approval-view-data')->with('success', 'Deleted data successfully');
    }
}