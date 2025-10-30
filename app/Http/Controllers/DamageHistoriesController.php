<?php

namespace App\Http\Controllers;

use App\Models\DamageHistory;
use App\Models\Inventory;
use App\Models\ParameterDetail;
use App\Models\Room;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DamageHistoriesController extends Controller
{
    public function index()
    {
        $total = Inventory::count();
        $totalAssetValue = (int) Inventory::sum('price');
        $avgUsefulLife = (float) Inventory::whereNotNull('useful_life')->avg('useful_life');

        $categories = ParameterDetail::where('parameter_master_id', config('constant.inventory_category_master'))
            ->orderBy('order_number', 'asc')->get();
        $statuses = ParameterDetail::where('parameter_master_id', config('constant.inventory_status_master'))
            ->orderBy('order_number', 'asc')->get();
        $users = User::where('status_user_id', config('constant.employee_status_active'))
            ->select('name', 'guid')->orderBy('name', 'asc')->get();
        $vendorOptions = Vendor::where('status', 'active')->select('vendor_name', 'guid')->orderBy('vendor_name', 'asc')->get();
        $rooms = Room::select('guid', 'room_name')->orderBy('room_name', 'asc')->get();

        $categoryLabels = $categories->pluck('value1')->toArray();
        $categoryData = [];
        foreach ($categories as $cat) {
            $categoryData[] = Inventory::where('category_inventories_id', $cat->id)->count();
        }

        $roomCounts = Inventory::select('room_guid', DB::raw('COUNT(*) as total'))->groupBy('room_guid')->pluck('total', 'room_guid');
        $roomLabels = [];
        $roomData = [];
        foreach ($rooms as $room) {
            $roomLabels[] = $room->room_name;
            $roomData[] = (int) ($roomCounts[$room->guid] ?? 0);
        }

        $startMonth = now()->startOfMonth()->subMonths(11);
        $monthlyRaw = Inventory::select(DB::raw("DATE_FORMAT(purchase_date, '%Y-%m') as ym"), DB::raw('SUM(price) as total'))
            ->whereNotNull('purchase_date')
            ->where('purchase_date', '>=', $startMonth)
            ->groupBy('ym')
            ->orderBy('ym')
            ->pluck('total', 'ym');
        $monthlyLabels = [];
        $monthlyData = [];
        for ($i = 0; $i < 12; $i++) {
            $m = $startMonth->copy()->addMonths($i);
            $key = $m->format('Y-m');
            $monthlyLabels[] = $m->format('M Y');
            $monthlyData[] = (int) ($monthlyRaw[$key] ?? 0);
        }

        $stackedCategoryLabels = $categoryLabels;
        $stackedPriceData = [];
        $stackedResidualData = [];
        foreach ($categories as $cat) {
            $stackedPriceData[] = (int) Inventory::where('category_inventories_id', $cat->id)->sum('price');
            $stackedResidualData[] = (int) Inventory::where('category_inventories_id', $cat->id)->sum('residual_value');
        }

        // Depreciation: total per year across assets (from depreciation table)
        $depreciationLabels = [];
        $depreciationData = [];
        
        // Get max useful life to determine how many years to show
        $maxUsefulLife = Inventory::max('useful_life') ?? 5;
        $maxUsefulLife = min($maxUsefulLife, 10); // Limit to 10 years for chart readability
        
        for ($year = 1; $year <= $maxUsefulLife; $year++) {
            $depreciationLabels[] = "Year $year";
            $totalDepreciation = \App\Models\InventoriesDepreciation::where('year_number', $year)
                ->sum('depreciation_amount');
            $depreciationData[] = (int) $totalDepreciation;
        }

        $legacyVendors = ParameterDetail::where('parameter_master_id', config('constant.inventory_vendor_master', 37))
            ->orderBy('order_number', 'asc')->get();
        $vendorMap = $legacyVendors->keyBy('id');
        $vendors = $legacyVendors;
        $vendorCountRaw = Inventory::select('vendor_id', DB::raw('COUNT(*) as total'))
            ->groupBy('vendor_id')->orderByDesc('total')->limit(7)->get();
        $vendorValueRaw = Inventory::select('vendor_id', DB::raw('SUM(price) as total'))
            ->groupBy('vendor_id')->orderByDesc('total')->limit(7)->get();
        $vendorCountLabels = [];
        $vendorCountData = [];
        foreach ($vendorCountRaw as $row) {
            $label = optional($vendorMap->get($row->vendor_id))->value1 ?? 'Unknown';
            $vendorCountLabels[] = $label;
            $vendorCountData[] = (int) $row->total;
        }
        $vendorValueLabels = [];
        $vendorValueData = [];
        foreach ($vendorValueRaw as $row) {
            $label = optional($vendorMap->get($row->vendor_id))->value1 ?? 'Unknown';
            $vendorValueLabels[] = $label;
            $vendorValueData[] = (int) $row->total;
        }

        $summaryOffices = collect();
        $typeLabels = [];
        $typeData = [];
        $statusLabels = [];
        $statusData = [];
        $types = collect();
        $tops = collect();
        $offices = collect();
        $companies = collect();
        $clients = collect();
        $networks = collect();
        $status = $statuses;

        return view('dashboard.humanresources.inventory.damage_histories.index', compact(
            'total',
            'totalAssetValue',
            'avgUsefulLife',
            'categories',
            'statuses',
            'users',
            'vendorOptions',
            'vendors',
            'rooms',
            'summaryOffices',
            'categoryLabels',
            'categoryData',
            'roomLabels',
            'roomData',
            'monthlyLabels',
            'monthlyData',
            'stackedCategoryLabels',
            'stackedPriceData',
            'stackedResidualData',
            'depreciationLabels',
            'depreciationData',
            'vendorCountLabels',
            'vendorCountData',
            'vendorValueLabels',
            'vendorValueData',
            'typeLabels',
            'typeData',
            'statusLabels',
            'statusData',
            'types',
            'tops',
            'offices',
            'companies',
            'clients',
            'networks',
            'status'
        ));
    }

    public function listByInventory($guid)
    {
        $damageHistories = DamageHistory::where('inventory_guid', $guid)
            ->with(['userRepair', 'userLast', 'statusDamage'])
            ->orderBy('date_of_damage', 'desc')
            ->get();

        return response()->json(['data' => $damageHistories]);
    }

    public function store(Request $request)
    {
        if ($request->filled('repair_cost')) {
            $normalizedRepairCost = preg_replace('/[^0-9]/', '', (string)$request->input('repair_cost'));
            $request->merge(['repair_cost' => $normalizedRepairCost !== '' ? (int)$normalizedRepairCost : null]);
        }

        $request->validate([
            'inventory_guid' => 'required|exists:inventories,guid',
            'date_of_damage' => 'required|date',
            'description' => 'required|string|max:255',
            'repair_date' => 'nullable|date',
            'completion_date_of_repair' => 'nullable|date',
            'repair_cost' => 'nullable|integer|min:0',
            'status_damage_id' => 'nullable|exists:parameter_details,id',
            'user_repair_guid' => 'nullable|exists:users,guid',
            'user_last_guid' => 'nullable|exists:users,guid',
        ]);

        $damageHistory = DamageHistory::create([
            'inventory_guid' => $request->input('inventory_guid'),
            'date_of_damage' => $request->input('date_of_damage'),
            'description' => $request->input('description'),
            'repair_date' => $request->input('repair_date'),
            'completion_date_of_repair' => $request->input('completion_date_of_repair'),
            'repair_cost' => $request->input('repair_cost') !== null && $request->input('repair_cost') !== '' ? (int)$request->input('repair_cost') : null,
            'status_damage_id' => $request->input('status_damage_id'),
            'user_repair_guid' => $request->input('user_repair_guid'),
            'user_last_guid' => $request->input('user_last_guid'),
            'created_by' => auth()->user()->name ?? null,
        ]);

        return response()->json([
            'message' => 'Damage history created successfully',
            'data' => $damageHistory,
        ]);
    }

    // Temporary preview handlers (session-backed)
    public function tempAdd(Request $request)
    {
        if ($request->filled('repair_cost')) {
            $normalizedRepairCost = preg_replace('/[^0-9]/', '', (string)$request->input('repair_cost'));
            $request->merge(['repair_cost' => $normalizedRepairCost !== '' ? (int)$normalizedRepairCost : null]);
        }

        $request->validate([
            'inventory_guid' => 'required|exists:inventories,guid',
            'date_of_damage' => 'required|date',
            'description' => 'required|string|max:255',
            'repair_date' => 'nullable|date',
            'completion_date_of_repair' => 'nullable|date',
            'repair_cost' => 'nullable|integer|min:0',
            'status_damage_id' => 'nullable|exists:parameter_details,id',
            'user_repair_guid' => 'nullable|exists:users,guid',
            'user_last_guid' => 'nullable|exists:users,guid',
        ]);

        $inventoryGuid = $request->input('inventory_guid');
        $bucketKey = "temp_damage_histories.$inventoryGuid";
        $temp = session($bucketKey, []);
        $temp[] = [
            'inventory_guid' => $inventoryGuid,
            'date_of_damage' => $request->input('date_of_damage'),
            'description' => $request->input('description'),
            'repair_date' => $request->input('repair_date'),
            'completion_date_of_repair' => $request->input('completion_date_of_repair'),
            'repair_cost' => $request->input('repair_cost'),
            'status_damage_id' => $request->input('status_damage_id'),
            'user_repair_guid' => $request->input('user_repair_guid'),
            'user_last_guid' => $request->input('user_last_guid'),
        ];
        session([$bucketKey => $temp]);

        return response()->json(['message' => 'Added to preview', 'data' => $temp]);
    }

    public function tempList($guid)
    {
        $bucketKey = "temp_damage_histories.$guid";
        return response()->json(['data' => session($bucketKey, [])]);
    }

    public function tempClear($guid)
    {
        $bucketKey = "temp_damage_histories.$guid";
        session()->forget($bucketKey);
        return response()->json(['message' => 'Cleared preview']);
    }
}


