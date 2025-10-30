<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Reimbursement;
use App\Models\Room;
use App\Models\Office;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardFinanceController extends Controller
{
    public function index(Request $request)
    {
        // Inventory KPIs and aggregates
        $totalInventoryItems = Inventory::count();
        $totalRooms = Room::count();
        $totalOffices = Office::count();
        $totalCategories = (int) DB::table('parameter_details')->where('parameter_master_id', 36)->count();

        $totalInventoryValue = (int) Inventory::sum('price');
        $currentBookValue = (int) Inventory::get()->sum(function ($item) {
            return (int) round($item->getCurrentBookValue());
        });

        // Reimbursement KPIs
        $totalReimburseRequests = Reimbursement::count();
        
        // Reimbursement KPI Cards Data
        $totalReimbursement = Reimbursement::count(); // Total reimbursement
        $totalPendingApproval = Reimbursement::where('status_reimburse_id', 74)->count(); // Submitted status
        
        // Total approved/finish data (not per month)
        $totalApproved = Reimbursement::where('status_reimburse_id', 75)->count(); // Total data yang berstatus finish
        
        // Approved Amount - sum of total_paid_amount from all reimbursements
        $approvedAmount = Reimbursement::sum('total_paid_amount');
        
        // Status distribution (names/colors from parameter_details)
        $reimburseStatusRows = DB::table('parameter_details')
            ->where('parameter_master_id', config('constant.reimbursement_status_master'))
            ->select('id', 'value1', 'value3')
            ->orderBy('order_number', 'asc')
            ->get();

        $statusCountsMap = Reimbursement::select('status_reimburse_id', DB::raw('COUNT(*) as total'))
            ->groupBy('status_reimburse_id')
            ->pluck('total', 'status_reimburse_id');

        $statusNames = [];
        $statusCounts = [];
        $statusColors = [];
        foreach ($reimburseStatusRows as $row) {
            $statusNames[] = $row->value1;
            $statusCounts[] = (int) ($statusCountsMap[$row->id] ?? 0);
            $statusColors[] = $row->value3; // may be null; frontend handles fallback
        }

        $statusNamesJson = $statusNames;
        $statusCountsJson = $statusCounts;
        $statusColorsJson = $statusColors;
        
        // Reimbursement Category distribution for pie chart
        $reimburseCategoryRows = DB::table('parameter_details')
            ->where('parameter_master_id', config('constant.reimbursement_category_master'))
            ->select('id', 'value1', 'value3')
            ->orderBy('order_number', 'asc')
            ->get();

        $categoryCountsMap = Reimbursement::select('category_reimburse_id', DB::raw('COUNT(*) as total'))
            ->groupBy('category_reimburse_id')
            ->pluck('total', 'category_reimburse_id');

        $categoryNames = [];
        $categoryCounts = [];
        $categoryColors = [];
        foreach ($reimburseCategoryRows as $row) {
            $categoryNames[] = $row->value1;
            $categoryCounts[] = (int) ($categoryCountsMap[$row->id] ?? 0);
            $categoryColors[] = $row->value3; // may be null; frontend handles fallback
        }

        $categoryNamesJson = $categoryNames;
        $categoryCountsJson = $categoryCounts;
        $categoryColorsJson = $categoryColors;

        // Inventory Status distribution (used as pie)
        $inventoryStatusRows = DB::table('parameter_details')
            ->where('parameter_master_id', 35) // inventory status master from config
            ->select('id', 'value1')
            ->orderBy('order_number', 'asc')
            ->get();
        $inventoryStatusCounts = Inventory::select('status_inventories_id', DB::raw('COUNT(*) as total'))
            ->groupBy('status_inventories_id')
            ->pluck('total', 'status_inventories_id');
        $inventoryStatusNames = [];
        $inventoryStatusTotals = [];
        foreach ($inventoryStatusRows as $row) {
            $inventoryStatusNames[] = $row->value1;
            $inventoryStatusTotals[] = (int) ($inventoryStatusCounts[$row->id] ?? 0);
        }
        $statusPieLabelsJson = $inventoryStatusNames;
        $statusPieSeriesJson = $inventoryStatusTotals;

        // Office-wise inventory count and total price (for dual-axis chart)
        $officeMap = Office::select('guid','office_name')->get()->keyBy('guid');
        
        // Get inventory data grouped by office through room relationship
        // inventories.room_guid -> rooms.office_guid -> offices.guid
        $officeAgg = Inventory::select(
                'rooms.office_guid as office_guid',
                DB::raw('COUNT(inventories.guid) as total_items'),
                DB::raw('COALESCE(SUM(inventories.price),0) as total_value')
            )
            ->leftJoin('rooms', 'rooms.guid', '=', 'inventories.room_guid')
            ->whereNotNull('rooms.office_guid')
            ->groupBy('rooms.office_guid')
            ->get()
            ->keyBy('office_guid');
        
        $officeLabels = [];
        $officeItemCounts = [];
        $officeTotalValues = [];
        
        // Include all offices, even those without inventory
        foreach ($officeMap as $officeGuid => $office) {
            $officeLabels[] = $office->office_name ?? 'Unknown';
            $inventoryData = $officeAgg->get($officeGuid);
            $officeItemCounts[] = $inventoryData ? (int) $inventoryData->total_items : 0;
            $officeTotalValues[] = $inventoryData ? (int) $inventoryData->total_value : 0;
        }
        
        // Also include unassigned inventory (inventory without room)
        $unassignedCount = Inventory::whereNull('room_guid')->count();
        $unassignedValue = Inventory::whereNull('room_guid')->sum('price');
        
        if ($unassignedCount > 0) {
            $officeLabels[] = 'Unassigned';
            $officeItemCounts[] = (int) $unassignedCount;
            $officeTotalValues[] = (int) $unassignedValue;
        }
        
        // Debug: Check office data distribution
        \Log::info('Office Data Distribution:', [
            'office_aggregation_raw' => $officeAgg->toArray(),
            'office_labels' => $officeLabels,
            'office_item_counts' => $officeItemCounts,
            'office_total_values' => $officeTotalValues,
            'data_summary' => [
                'total_offices' => count($officeLabels),
                'offices_with_items' => count(array_filter($officeItemCounts, function($v) { return $v > 0; })),
                'offices_with_values' => count(array_filter($officeTotalValues, function($v) { return $v > 0; })),
                'max_items' => max($officeItemCounts),
                'max_values' => max($officeTotalValues),
                'total_items' => array_sum($officeItemCounts),
                'total_values' => array_sum($officeTotalValues)
            ],
            'office_data_pairs' => array_map(function($label, $items, $values) {
                return [
                    'office' => $label,
                    'items' => $items,
                    'values' => $values
                ];
            }, $officeLabels, $officeItemCounts, $officeTotalValues)
        ]);
        
        $officeLabelsJson = $officeLabels;
        $officeItemCountsJson = $officeItemCounts;
        $officeTotalValuesJson = $officeTotalValues;

        // Inventory Category treemap data
        $categoryRows = DB::table('parameter_details')
            ->where('parameter_master_id', 36) // inventory category master
            ->select('id', 'value1', 'value2')
            ->orderBy('order_number', 'asc')
            ->get()
            ->keyBy('id');
        $categoriesAgg = Inventory::select('category_inventories_id', DB::raw('COUNT(*) as total'))
            ->whereNotNull('category_inventories_id')
            ->groupBy('category_inventories_id')
            ->get();
        $categoryData = [];
        $categoryColors = [];
        $defaultColors = ['#3B82F6','#EF4444','#10B981','#F59E0B','#8B5CF6','#06B6D4','#84CC16','#F97316','#EC4899','#6B7280'];
        $ci = 0;
        foreach ($categoriesAgg as $cat) {
            $pd = $categoryRows[$cat->category_inventories_id] ?? null;
            $label = $pd?->value1 ?? 'Unknown';
            $categoryData[] = ['x' => $label, 'y' => (int) $cat->total];
            $categoryColors[] = $pd && !empty($pd->value2) ? $pd->value2 : $defaultColors[$ci % count($defaultColors)];
            $ci++;
        }
        // Debug: Check category data
        \Log::info('Category Data Debug:', [
            'category_rows' => $categoryRows->toArray(),
            'categories_agg' => $categoriesAgg->toArray(),
            'category_data' => $categoryData,
            'category_colors' => $categoryColors,
            'total_categories' => $totalCategories
        ]);
        
        $categoryDataJson = $categoryData;
        $categoryColorsJson = $categoryColors;

        // Reimbursement monthly trend data (Submitted, Approved) by items count
        $year = (int) date('Y');
        
        // Monthly submitted (status submitted only)
        $monthlySubmitted = Reimbursement::select(DB::raw('MONTH(created_at) as month'), DB::raw('COUNT(*) as total'))
            ->where('status_reimburse_id', 74) // Submitted status
            ->whereYear('created_at', $year)
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();
            
        // Monthly approved (approved reimbursements)
        $monthlyApproved = Reimbursement::select(DB::raw('MONTH(approve_at) as month'), DB::raw('COUNT(*) as total'))
            ->where('status_reimburse_id', 75) // Finish status
            ->whereNotNull('approve_at')
            ->whereYear('approve_at', $year)
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();
            
        // Monthly rejected removed per requirement
        $monthlyRejected = array_fill(1, 12, 0);
        
        $seriesSubmitted = [];
        $seriesApproved = [];
        $seriesRejected = [];
        for ($m = 1; $m <= 12; $m++) {
            $seriesSubmitted[] = (int) ($monthlySubmitted[$m] ?? 0);
            $seriesApproved[] = (int) ($monthlyApproved[$m] ?? 0);
            $seriesRejected[] = (int) ($monthlyRejected[$m] ?? 0);
        }
        
        $reimbursementSubmittedDataJson = $seriesSubmitted; // items count
        $reimbursementApprovedDataJson = $seriesApproved;   // items count
        $reimbursementRejectedDataJson = $seriesRejected; // kept for blade compatibility, not used on chart
        $reimbursementMonthLabelsJson = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        
        // Reimbursement monthly trend data by amount
        // Submitted lane: sum total_amount per month for status 74 using created_at
        $monthlySubmittedAmount = Reimbursement::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(COALESCE(total_amount,0)) as total_amount')
            )
            ->where('status_reimburse_id', 74)
            ->whereYear('created_at', $year)
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total_amount', 'month')
            ->toArray();

        // Finish lane: sum total_paid_amount per month for status 75 using approve_at
        $monthlyApprovedPaidAmount = Reimbursement::select(
                DB::raw('MONTH(approve_at) as month'),
                DB::raw('SUM(COALESCE(total_paid_amount,0)) as total_paid_amount')
            )
            ->where('status_reimburse_id', 75)
            ->whereNotNull('approve_at')
            ->whereYear('approve_at', $year)
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total_paid_amount', 'month')
            ->toArray();

        $seriesSubmittedAmount = [];
        $seriesApprovedAmount = [];
        for ($m = 1; $m <= 12; $m++) {
            $seriesSubmittedAmount[] = (float) ($monthlySubmittedAmount[$m] ?? 0);
            $seriesApprovedAmount[] = (float) ($monthlyApprovedPaidAmount[$m] ?? 0);
        }

        $reimbursementSubmittedAmountDataJson = $seriesSubmittedAmount;
        $reimbursementApprovedAmountDataJson = $seriesApprovedAmount;

        // Keep existing inventory data for backward compatibility
        $totalLeadsDataJson = $seriesSubmitted; // reuse existing blade var name
        $dealsDataJson = $seriesApproved;
        $monthLabelsJson = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];

        // Tables: Top Categories by Items and Recent Reimbursements summary
        $topCategories = Inventory::select('category_inventories_id', DB::raw('COUNT(*) as total'))
            ->whereNotNull('category_inventories_id')
            ->groupBy('category_inventories_id')
            ->orderBy('total', 'desc')
            ->take(10)
            ->get();
        $topClientsDataJson = $topCategories->map(function ($row) use ($categoryRows) {
            $pd = $categoryRows[$row->category_inventories_id] ?? null;
            return [
                'client_name' => $pd?->value1 ?? 'Unknown Category',
                'company_name' => 'Inventory Category',
                'total_leads' => (int) $row->total,
                'total_deals' => 0,
                'total_income' => 0,
            ];
        });

        $recentPaidAgg = Reimbursement::select(DB::raw('COUNT(*) as total_reimbursements'), DB::raw('SUM(COALESCE(total_amount,0)) as total_amount'))
            ->whereNotNull('paid_at')
            ->first();
        $topPicsDataJson = [[
            'pic_name' => 'Paid This Year',
            'position' => '-',
            'photo_url' => null,
            'gender' => 'N/A',
            'total_leads' => (int) ($seriesApproved ? array_sum($seriesApproved) : 0),
            'hot_call' => 0,
            'warm_call' => 0,
            'cold_call' => 0,
            'not_started' => 0,
            'pitching' => 0,
            'follow_up' => 0,
            'total_deals' => (int) ($recentPaidAgg->total_reimbursements ?? 0),
            'total_price' => (float) ($recentPaidAgg->total_amount ?? 0),
        ]];

        // Derive secondary KPIs for cards
        $totalPaidReimburse = Reimbursement::whereNotNull('paid_at')->count();
        $totalUnpaidReimburse = $totalReimburseRequests - $totalPaidReimburse;

        return view('dashboard.dashboard-finance.index', compact(
            'totalInventoryItems',
            'totalRooms',
            'totalOffices',
            'totalCategories',
            'totalInventoryValue',
            'currentBookValue',
            'totalReimburseRequests',
            'totalPaidReimburse',
            'totalUnpaidReimburse',
            'totalReimbursement',
            'totalPendingApproval',
            'totalApproved',
            'approvedAmount',
            'officeLabelsJson',
            'officeItemCountsJson',
            'officeTotalValuesJson',
            'statusPieLabelsJson',
            'statusPieSeriesJson',
            'statusNamesJson',
            'statusCountsJson',
            'statusColorsJson',
            'categoryNamesJson',
            'categoryCountsJson',
            'categoryColorsJson',
            'categoryDataJson',
            'reimbursementSubmittedDataJson',
            'reimbursementApprovedDataJson',
            'reimbursementRejectedDataJson',
            'reimbursementMonthLabelsJson',
            'reimbursementSubmittedAmountDataJson',
            'reimbursementApprovedAmountDataJson',
            'totalLeadsDataJson',
            'dealsDataJson',
            'monthLabelsJson',
            'topClientsDataJson',
            'topPicsDataJson'
        ));
    }

    public function reimbursementEmployeeSummary(Request $request)
    {
        // Aggregate reimbursements per employee (creator)
        $rows = Reimbursement::select(
                DB::raw('COALESCE(users.name, "Unknown") as employee_name'),
                DB::raw('users.nik as nip'),
                DB::raw('COALESCE(offices.office_name, "Unknown") as office_name'),
                DB::raw('COUNT(reimburse.guid) as total'),
                DB::raw('SUM(CASE WHEN reimburse.status_reimburse_id = 74 THEN 1 ELSE 0 END) as pending'),
                DB::raw('SUM(CASE WHEN reimburse.status_reimburse_id = 75 THEN 1 ELSE 0 END) as approved')
            )
            ->leftJoin('users', 'users.guid', '=', 'reimburse.created_by')
            ->leftJoin('offices', 'offices.guid', '=', 'users.office_guid')
            ->groupBy('users.name', 'users.nik', 'offices.office_name')
            ->orderByDesc('total')
            ->get();

        $data = [];
        $index = 1;
        foreach ($rows as $row) {
            $data[] = [
                'DT_RowIndex' => $index++,
                'employee_name' => $row->employee_name,
                'nip' => $row->nip,
                'office_name' => $row->office_name,
                'total' => (int) $row->total,
                'pending' => (int) $row->pending,
                'approved' => (int) $row->approved,
            ];
        }

        return response()->json(['data' => $data]);
    }
}