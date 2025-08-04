<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Session\Session;

use function Laravel\Prompts\select;

class DashboardProjectController extends Controller
{
    public function index(){

        return view('dashboard.dashboard-project.index');
    }
}