<?php

namespace App\Http\Controllers;

use App\Http\Requests\SearchDataTable\SearchRequest;
use App\Models\Inventory;
use App\Models\InventoriesDepreciation;
use App\Models\Room;
use App\Models\ParameterDetail;
use App\Models\User;
use App\Models\Vendor;
use App\Models\UsageHistory;
use App\Models\DamageHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class InventoryController extends Controller
{
    public function index()
    {
        $total = Inventory::count();
        $totalAssetValue = (int) Inventory::sum('price');
        $avgUsefulLife = (float) Inventory::whereNotNull('useful_life')->avg('useful_life');

        // Dropdowns for inventory
        $categories = ParameterDetail::where('parameter_master_id', config('constant.inventory_category_master'))
            ->orderBy('order_number', 'asc')->get();
        $statuses = ParameterDetail::where('parameter_master_id', config('constant.inventory_status_master'))
            ->orderBy('order_number', 'asc')->get();
        $users = User::where('status_user_id', config('constant.employee_status_active'))
            ->select('name', 'guid')->orderBy('name', 'asc')->get();
        // New vendor options from vendors table
        $vendorOptions = Vendor::where('status', 'active')
            ->select('vendor_name', 'guid')
            ->orderBy('vendor_name', 'asc')
            ->get();

        // Rooms for dropdowns (use guid as value, room_name as label)
        $rooms = Room::select('guid', 'room_name')->orderBy('room_name', 'asc')->get();

        // Analytics datasets
        // Pie: distribution by category
        $categoryLabels = $categories->pluck('value1')->toArray();
        $categoryData = [];
        foreach ($categories as $cat) {
            $categoryData[] = Inventory::where('category_inventories_id', $cat->id)->count();
        }

        // Bar: count per room
        $roomCounts = Inventory::select('room_guid', DB::raw('COUNT(*) as total'))
            ->groupBy('room_guid')->pluck('total', 'room_guid');
        $roomLabels = [];
        $roomData = [];
        foreach ($rooms as $room) {
            $roomLabels[] = $room->room_name;
            $roomData[] = (int) ($roomCounts[$room->guid] ?? 0);
        }

        // Line/Area: monthly purchases (last 12 months)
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

        // Stacked Bar: price vs residual value by category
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
            $totalDepreciation = InventoriesDepreciation::where('year_number', $year)
                ->sum('depreciation_amount');
            $depreciationData[] = (int) $totalDepreciation;
        }

        // Vendor analytics (top 7 by count and by value)
        // Keep legacy analytics based on parameter_details vendor_id
        $legacyVendors = ParameterDetail::where('parameter_master_id', config('constant.inventory_vendor_master', 37))
            ->orderBy('order_number', 'asc')->get();
        $vendorMap = $legacyVendors->keyBy('id');
        // Provide legacy $vendors for blade compatibility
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

        // Placeholders retained for legacy blade references
        $summaryOffices = collect();
        $typeLabels = [];
        $typeData = [];
        $statusLabels = [];
        $statusData = [];
        // Additional placeholders for legacy blade variables
        $types = collect();
        $tops = collect();
        $offices = collect();
        $companies = collect();
        $clients = collect();
        $networks = collect();
        $status = $statuses;
        return view('dashboard.humanresources.inventory.item.index', compact(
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

    public function getDataTable(SearchRequest $request)
    {
        $inventories = Inventory::with('category', 'status', 'user', 'vendor', 'room')->orderBy('created_at', 'desc');

        if ($request->input('search')) {
            $inventories = $inventories->whereRaw('LOWER(inventories_name) LIKE ?', ['%' . strtolower($request->input('search')) . '%']);
        }

        if ($request->input('category')) {
            $inventories = $inventories->where('category_inventories_id', $request->input('category'));
        }

        if ($request->input('status')) {
            $inventories = $inventories->where('status_inventories_id', $request->input('status'));
        }

        if ($request->input('user')) {
            $inventories = $inventories->where('user_guid', $request->input('user'));
        }

        if ($request->input('vendor')) {
            $inventories = $inventories->where('vendor_guid', $request->input('vendor'));
        }

        if ($request->input('room')) {
            $inventories = $inventories->where('room_guid', $request->input('room'));
        }

        $data = new DataTables;

        return $data::of($inventories)
            ->addIndexColumn()
            ->addColumn('current_book_value', function ($row) {
                return $row->getCurrentBookValue();
            })
            ->addColumn('current_accumulated_depreciation', function ($row) {
                return $row->getCurrentAccumulatedDepreciation();
            })
            ->make(true);
    }

    public function usersDropdownData()
    {
        $users = User::where('status_user_id', config('constant.employee_status_active'))
            ->select('name', 'guid')
            ->orderBy('name', 'asc')
            ->get();
        return response()->json(['data' => $users]);
    }

    public function create(Request $request)
    {
        $price = (int)str_replace(['.', ','], ['', ''], $request->input('price', 0));
        $residualValue = (int)str_replace(['.', ','], ['', ''], $request->input('residual_value', 0));
        $usefulLife = (int)$request->input('useful_life', 0);

        $data = Inventory::create([
            'inventories_name' => $request->input('inventories_name'),
            'brand' => $request->input('brand'),
            'purchase_date' => $request->input('purchase_date'),
            'price' => $price,
            'residual_value' => $residualValue,
            'useful_life' => $usefulLife,
            'description' => $request->input('description'),
            'status_inventories_id' => $request->input('status_inventories_id'),
            'category_inventories_id' => $request->input('category_inventories_id'),
            'user_guid' => $request->input('user_guid') ?? auth()->user()->guid ?? null,
            'room_guid' => $request->input('room_guid'),
            'img_url' => $request->input('img_url'),
            'vendor_guid' => $request->input('vendor_guid'),
            'existing_inventory_code' => $request->input('existing_inventory_code'),
            'dokumen_url' => $request->input('dokumen_url'),
        ]);

        // Generate depreciation records if useful life is provided
        if ($usefulLife > 0 && $price > 0) {
            InventoriesDepreciation::generateDepreciationRecords($data->guid);
        }

        return redirect()->route('finance-inventory-view-data')->with('success', 'created data successfully');
    }

    public function dropDownData()
    {
        $data = Inventory::select('inventories_name', 'guid')->orderBy('inventories_name')->get();
        return response()->json(['data' => $data]);
    }

    public function viewData($guid)
    {
        $data = Inventory::where('guid', $guid)
            ->with('status', 'category', 'user', 'vendor', 'room', 'depreciations')
            ->first();
        
        if ($data) {
            // Add computed depreciation values
            $data->current_book_value = $data->getCurrentBookValue();
            $data->current_accumulated_depreciation = $data->getCurrentAccumulatedDepreciation();
        }
        
        return response()->json(['data' => $data]);
    }

    public function update(Request $request)
    {
        $price = (int)str_replace(['.', ','], ['', ''], $request->input('price_edit', 0));
        $residual = (int)str_replace(['.', ','], ['', ''], $request->input('residual_value_edit', 0));
        $usefulLife = (int)$request->input('useful_life_edit', 0);

        $data = Inventory::where('guid', $request->input('guid'))->firstOrFail();
        
        // Check if depreciation-related fields changed
        $depreciationChanged = ($data->price != $price) || 
                              ($data->residual_value != $residual) || 
                              ($data->useful_life != $usefulLife);
        
        $data->inventories_name = $request->input('inventories_name_edit');
        $data->brand = $request->input('brand_edit');
        $data->purchase_date = $request->input('purchase_date_edit');
        $data->price = $price;
        $data->residual_value = $residual;
        $data->useful_life = $usefulLife;
        $data->description = $request->input('description_edit');
        $data->status_inventories_id = $request->input('status_inventories_id_edit');
        $data->category_inventories_id = $request->input('category_inventories_id_edit');
        $data->user_guid = $request->input('user_guid_edit');
        $data->room_guid = $request->input('room_guid_edit');
        $data->img_url = $request->input('img_url_edit');
        $data->vendor_guid = $request->input('vendor_guid_edit');
        $data->existing_inventory_code = $request->input('existing_inventory_code_edit');
        $data->dokumen_url = $request->input('dokumen_url_edit');
        $data->save();

        // Regenerate depreciation records if relevant fields changed
        if ($depreciationChanged && $usefulLife > 0 && $price > 0) {
            InventoriesDepreciation::generateDepreciationRecords($data->guid);
        }

        // Commit staged histories from hidden JSON if provided
        $usageJson = $request->input('usage_histories_json');
        $damageJson = $request->input('damage_histories_json');

        if ($usageJson) {
            \Log::info('Processing usage histories JSON:', ['json' => $usageJson]);
            $items = json_decode($usageJson, true);
            if (is_array($items)) {
                \Log::info('Processing usage histories items:', ['count' => count($items)]);
                foreach ($items as $item) {
                    if (!is_array($item)) { continue; }
                    // Skip items that already exist in DB (contain guid) to avoid duplicating existing histories
                    if (!empty($item['guid'])) { 
                        \Log::info('Skipping existing usage history with guid:', ['guid' => $item['guid']]);
                        continue; 
                    }
                    $date = $item['date'] ?? null;
                    $oldUserGuid = $item['old_user_guid'] ?? null;
                    $newUserGuid = $item['new_user_guid'] ?? null;
                    $oldRoomGuid = $item['old_room_guid'] ?? null;
                    $newRoomGuid = $item['new_room_guid'] ?? null;
                    $statusUsageId = $item['status_usage_id'] ?? null;

                    // Duplicate guard: skip if identical record already exists
                    $dup = UsageHistory::where('inventory_guid', $data->guid)
                        ->whereDate('date', $date)
                        ->where(function($q) use ($oldUserGuid, $newUserGuid, $oldRoomGuid, $newRoomGuid, $statusUsageId) {
                            $q->where('old_user_guid', $oldUserGuid)
                              ->where('new_user_guid', $newUserGuid)
                              ->where('old_room_guid', $oldRoomGuid)
                              ->where('new_room_guid', $newRoomGuid)
                              ->where('status_usage_id', $statusUsageId);
                        })
                        ->exists();
                    if ($dup) { 
                        \Log::info('Skipping duplicate usage history:', ['item' => $item]);
                        continue; 
                    }

                    \Log::info('Creating new usage history:', ['item' => $item]);
                    UsageHistory::create([
                        'inventory_guid' => $data->guid,
                        'date' => $date,
                        'old_user_guid' => $oldUserGuid,
                        'new_user_guid' => $newUserGuid,
                        'old_room_guid' => $oldRoomGuid,
                        'new_room_guid' => $newRoomGuid,
                        'status_usage_id' => $statusUsageId,
                        'created_by' => auth()->user()->name ?? null,
                    ]);
                }
            }
        }

        if ($damageJson) {
            $items = json_decode($damageJson, true);
            if (is_array($items)) {
                foreach ($items as $item) {
                    if (!is_array($item)) { continue; }
                    
                    // Skip if this item already exists in database (has guid)
                    if (isset($item['guid']) && !empty($item['guid'])) {
                        continue;
                    }
                    
                    // Only create new damage history records
                    DamageHistory::create([
                        'inventory_guid' => $data->guid,
                        'date_of_damage' => $item['date_of_damage'] ?? null,
                        'description' => $item['description'] ?? null,
                        'repair_date' => $item['repair_date'] ?? null,
                        'completion_date_of_repair' => $item['completion_date_of_repair'] ?? null,
                        'repair_cost' => isset($item['repair_cost']) && $item['repair_cost'] !== '' ? (int)$item['repair_cost'] : null,
                        'status_damage_id' => $item['status_damage_id'] ?? null,
                        'user_repair_guid' => $item['user_repair_guid'] ?? null,
                        'user_last_guid' => $item['user_last_guid'] ?? null,
                        'created_by' => auth()->user()->name ?? null,
                    ]);
                }
            }
        }

        // Determine redirect based on referrer or default to main inventory page
        $referer = request()->headers->get('referer');
        if ($referer && str_contains($referer, 'damage-histories')) {
            return redirect()->route('finance-inventory-damage-histories-index')->with('success', 'Updated data successfully');
        } elseif ($referer && str_contains($referer, 'usage-histories')) {
            return redirect()->route('finance-inventory-usage-histories-index')->with('success', 'Updated data successfully');
        } else {
            return redirect()->route('finance-inventory-view-data')->with('success', 'Updated data successfully');
        }
    }

    public function destroy($guid)
    {
        $data = Inventory::where('guid', $guid)->first();

        if (!$data) {
            if (request()->expectsJson()) {
                return response()->json(['message' => 'Data not found'], 404);
            }
            return redirect()->route('finance-inventory-view-data')->with('errors', 'data not found');
        }

        $data->delete();

        if (request()->expectsJson()) {
            return response()->json(['message' => 'deleted data successfully']);
        }
        return redirect()->route('finance-inventory-view-data')->with('success', 'deleted data successfully');
    }

    public function addVendor(Request $request)
    {
        $request->validate([
            'inventory_vendor' => 'required|string|max:255',
            'contact' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'status_vendors' => 'nullable|integer|exists:parameter_details,id',
        ]);

        $vendor = Vendor::create([
            'inventory_vendor' => $request->input('inventory_vendor'),
            'contact' => $request->input('contact'),
            'address' => $request->input('address'),
            'status_vendors' => $request->input('status_vendors'),
            'created_by' => auth()->user()->name ?? null,
        ]);

        return response()->json([
            'message' => 'Vendor created successfully',
            'data' => $vendor,
        ]);
    }

    public function getUsageHistories($guid)
    {
        abort(404);
    }

    public function addUsageHistory(Request $request)
    {
        abort(404);
    }

    public function getDamageHistories($guid)
    {
        abort(404);
    }

    public function addDamageHistory(Request $request)
    {
        abort(404);
    }

    /**
     * Get depreciation data for specific inventory
     */
    public function getDepreciationData($guid)
    {
        $inventory = Inventory::where('guid', $guid)->first();
        if (!$inventory) {
            return response()->json(['message' => 'Inventory not found'], 404);
        }

        $depreciations = InventoriesDepreciation::where('inventory_guid', $guid)
            ->orderBy('year_number')
            ->get();

        return response()->json([
            'data' => $depreciations,
            'inventory' => $inventory,
            'current_book_value' => $inventory->getCurrentBookValue(),
            'current_accumulated_depreciation' => $inventory->getCurrentAccumulatedDepreciation(),
        ]);
    }

    /**
     * Regenerate depreciation records for specific inventory
     */
    public function regenerateDepreciation($guid)
    {
        $inventory = Inventory::where('guid', $guid)->first();
        if (!$inventory) {
            return response()->json(['message' => 'Inventory not found'], 404);
        }

        if ($inventory->useful_life <= 0 || $inventory->price <= 0) {
            return response()->json(['message' => 'Invalid useful life or price'], 400);
        }

        $success = InventoriesDepreciation::generateDepreciationRecords($guid);
        
        if ($success) {
            return response()->json(['message' => 'Depreciation records regenerated successfully']);
        } else {
            return response()->json(['message' => 'Failed to regenerate depreciation records'], 500);
        }
    }
}
