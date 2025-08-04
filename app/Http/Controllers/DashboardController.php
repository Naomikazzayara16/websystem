<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Session\Session;

use function Laravel\Prompts\select;

class DashboardController extends Controller
{
    public function index(){
        $totalLeads = Lead::count();
        $totalDeals = Lead::whereHas('status', function($query) {
            $query->where('value1', 'Deal');
        })->count();

        return view('dashboard.index', compact('totalLeads', 'totalDeals'));
    }
}