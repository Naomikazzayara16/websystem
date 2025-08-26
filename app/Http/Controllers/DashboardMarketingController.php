<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\User;
use App\Models\Client;
use App\Models\Company;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Session\Session;

use function Laravel\Prompts\select;

class DashboardMarketingController extends Controller
{
    public function index(Request $request){     
        $totalClients = Client::count();
        $totalCompanies = Company::count();
        
        // Total leads 
        $totalLeads = Lead::count();
        
        // Total deals and non deals 
        $totalDeals = Lead::whereHas('status', function($query) {
            $query->where('value1', 'Deal');
        })->count();
        $totalNonDeals = $totalLeads - $totalDeals;
        
        // Leads Distribution by office
        $leadsDistribution = Lead::select('office_guid', DB::raw('count(*) as total'))
            ->with('office:guid,office_name')
            ->whereNotNull('office_guid')
            ->groupBy('office_guid')
            ->get();
        $officeNames = $leadsDistribution->map(function($item) {
            return $item->office ? $item->office->office_name : 'Unassigned';
        })->toArray();

        $officeCounts = $leadsDistribution->pluck('total')->toArray();
        $officeCounts = array_map('intval', $officeCounts);
 
        $officeNamesJson = json_encode($officeNames);
        $officeCountsJson = json_encode($officeCounts);
        
        // Lead Status Distribution
        $allLeadStatuses = DB::table('parameter_details')
            ->where('parameter_master_id', 15) 
            ->select('id', 'value1', 'value3')
            ->orderBy('order_number', 'asc')
            ->get();
            
        $statusNames = [];
        $statusCounts = [];
        $statusColors = [];

        $leadsStatus = Lead::select('status_leads_id', DB::raw('count(*) as total'))
            ->with('status:id,value1,value3')
            ->whereNotNull('status_leads_id')
            ->groupBy('status_leads_id')
            ->get()
            ->keyBy('status_leads_id');
        
        foreach ($allLeadStatuses as $status) {
            $statusNames[] = $status->value1;
            $statusColors[] = $status->value3;
            $count = isset($leadsStatus[$status->id]) ? $leadsStatus[$status->id]->total : 0;
            $statusCounts[] = $count;
        }

        if (count(array_filter($statusColors, fn($color) => !is_null($color))) === 0) {
            $statusColors = [];
        }
        
        $statusCounts = array_map('intval', $statusCounts);

        $statusNamesJson = json_encode($statusNames);
        $statusColorsJson = json_encode($statusColors);
        $statusCountsJson = json_encode($statusCounts);
        
        for ($i = 0; $i < count($statusNames); $i++) {
            $percentage = $totalLeads > 0 ? round(($statusCounts[$i] / $totalLeads) * 100, 2) : 0;
        }

       // Leads Category
        $allLeadCategories = DB::table('parameter_details')
            ->where('parameter_master_id', config('constant.leads_category_master')) 
            ->select('id', 'value1', 'value2')
            ->get()
            ->keyBy('id');
        
        $categoryData = [];
        $categoryColors = [];
        
        $defaultColors = [
            '#3B82F6', '#EF4444', '#10B981', '#F59E0B', '#8B5CF6', 
            '#06B6D4', '#84CC16', '#F97316', '#EC4899', '#6B7280'
        ];
        $colorIndex = 0;

        $leadsCategory = Lead::select('category_leads_id', DB::raw('count(*) as total'))
            ->with('category:id,value1,value2')
            ->whereNotNull('category_leads_id')
            ->groupBy('category_leads_id')
            ->orderBy('total', 'desc')
            ->get();

        foreach ($leadsCategory as $leadCat) {
            $category = $allLeadCategories[$leadCat->category_leads_id] ?? null;
            if ($category) {
                $categoryData[] = [
                    'x' => $category->value1,
                    'y' => intval($leadCat->total)
                ];
                // Use the category color if available, otherwise use default color
                $color = !empty($category->value2) ? $category->value2 : $defaultColors[$colorIndex % count($defaultColors)];
                $categoryColors[] = $color;
                $colorIndex++;
            } else {
                $categoryData[] = [
                    'x' => 'Unknown Category (ID: ' . $leadCat->category_leads_id . ')',
                    'y' => intval($leadCat->total)
                ];
                $categoryColors[] = $defaultColors[$colorIndex % count($defaultColors)];
                $colorIndex++;
            }
        }

        $categoryDataJson = json_encode($categoryData);
        $categoryColorsJson = json_encode($categoryColors);

        // Leads Report
        $totalLeadsData = Lead::select(DB::raw('MONTH(created_at) as month'), DB::raw('COUNT(*) as total'))
            ->whereYear('created_at', date('Y'))  
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('total', 'month')
            ->toArray();
            
        $dealsData = Lead::select(DB::raw('MONTH(created_at) as month'), DB::raw('COUNT(*) as total'))
            ->whereHas('status', function($query) {
                $query->where('value1', 'Deal');
            })
            ->whereYear('created_at', date('Y'))  
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('total', 'month')
            ->toArray();
        
        $monthlyTotalLeads = [];
        $monthlyDeals = [];
        for ($i = 1; $i <= 12; $i++) {
            $monthlyTotalLeads[] = $totalLeadsData[$i] ?? 0;
            $monthlyDeals[] = $dealsData[$i] ?? 0;
        }
        
        $monthLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

        $totalLeadsDataJson = json_encode($monthlyTotalLeads);
        $dealsDataJson = json_encode($monthlyDeals);
        $monthLabelsJson = json_encode($monthLabels);


        // Top 10 Valuable Clients DataTable by Total Income from leads price 
        $topClients = Lead::select(
                'client_guid', 
                DB::raw('COUNT(*) as total_leads'),
                DB::raw('SUM(CASE WHEN EXISTS(SELECT 1 FROM parameter_details pd WHERE pd.id = leads.status_leads_id AND pd.value1 = "Deal") THEN 1 ELSE 0 END) as total_deals'),
                DB::raw('SUM(COALESCE(price, 0)) as total_income')
            )
            ->whereNotNull('client_guid')
            ->groupBy('client_guid')
            ->orderBy('total_income', 'desc')
            ->take(10)
            ->get();

        $topClientsData = [];
        foreach ($topClients as $clientStat) {
            $clientData = Client::with('company')->find($clientStat->client_guid);
            if ($clientData) {
                $topClientsData[] = [
                    'client_name' => $clientData->client_name ?? 'Unknown Client',
                    'company_name' => $clientData->company->company_name ?? 'Unknown Company',
                    'total_leads' => intval($clientStat->total_leads),
                    'total_deals' => intval($clientStat->total_deals),
                    'total_income' => floatval($clientStat->total_income)
                ];
            }
        }
        $topClientsDataJson = json_encode($topClientsData);
        
        // Top 10 PIC Performance DataTable by Total Leads
        $topPics = Lead::select(
                'pic_guid',
                DB::raw('COUNT(*) as total_leads'),
                DB::raw('SUM(CASE WHEN EXISTS(SELECT 1 FROM parameter_details pd WHERE pd.id = leads.status_leads_id AND pd.value1 = "Hot Call") THEN 1 ELSE 0 END) as hot_call'),
                DB::raw('SUM(CASE WHEN EXISTS(SELECT 1 FROM parameter_details pd WHERE pd.id = leads.status_leads_id AND pd.value1 = "Warm Call") THEN 1 ELSE 0 END) as warm_call'),
                DB::raw('SUM(CASE WHEN EXISTS(SELECT 1 FROM parameter_details pd WHERE pd.id = leads.status_leads_id AND pd.value1 = "Cold Call") THEN 1 ELSE 0 END) as cold_call'),
                DB::raw('SUM(CASE WHEN EXISTS(SELECT 1 FROM parameter_details pd WHERE pd.id = leads.status_leads_id AND pd.value1 = "Not Started") THEN 1 ELSE 0 END) as not_started'),
                DB::raw('SUM(CASE WHEN EXISTS(SELECT 1 FROM parameter_details pd WHERE pd.id = leads.status_leads_id AND pd.value1 = "Pitching") THEN 1 ELSE 0 END) as pitching'),
                DB::raw('SUM(CASE WHEN EXISTS(SELECT 1 FROM parameter_details pd WHERE pd.id = leads.status_leads_id AND pd.value1 = "Follow Up") THEN 1 ELSE 0 END) as follow_up'),
                DB::raw('SUM(CASE WHEN EXISTS(SELECT 1 FROM parameter_details pd WHERE pd.id = leads.status_leads_id AND pd.value1 = "Deal") THEN 1 ELSE 0 END) as total_deals'),
                DB::raw('SUM(COALESCE(price, 0)) as total_price')
            )
            ->whereNotNull('pic_guid')
            ->groupBy('pic_guid')
            ->orderBy('total_leads', 'desc')
            ->take(10)
            ->get();

        $topPicsData = [];
        foreach ($topPics as $picStat) {
            $picData = User::with('position')->find($picStat->pic_guid);
            if ($picData) {
                $topPicsData[] = [
                    'pic_name' => $picData->name ?? 'Unknown PIC',
                    'position' => $picData->position->position_name ?? 'Unknown Position',
                    'photo_url' => $picData->photo_url,
                    'gender' => $picData->gender ?? 'male',
                    'total_leads' => intval($picStat->total_leads),
                    'hot_call' => intval($picStat->hot_call),
                    'warm_call' => intval($picStat->warm_call),
                    'cold_call' => intval($picStat->cold_call),
                    'not_started' => intval($picStat->not_started),
                    'pitching' => intval($picStat->pitching),
                    'follow_up' => intval($picStat->follow_up),
                    'total_deals' => intval($picStat->total_deals),
                    'total_price' => floatval($picStat->total_price)
                ];
            }
        }
        $topPicsDataJson = json_encode($topPicsData); 

        return view('dashboard.dashboard-marketing.index', compact(
            'totalClients', 
            'totalCompanies', 
            'totalLeads', 
            'totalDeals',
            'totalNonDeals',
            'officeNamesJson',
            'officeCountsJson',
            'statusNamesJson',
            'statusCountsJson',
            'statusColorsJson',
            'categoryDataJson',
            'categoryColorsJson',
            'totalLeadsDataJson',
            'dealsDataJson',
            'monthLabelsJson',
            'topClientsDataJson',
            'topPicsDataJson'
        ));
    }
    
}