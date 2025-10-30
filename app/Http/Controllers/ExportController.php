<?php

namespace App\Http\Controllers;

use App\Exports\AttendanceExport;
use App\Exports\ClientExport;
use App\Exports\CompanyExport;
use App\Exports\DepartmentExport;
use App\Exports\DivisionExport;
use App\Exports\LeadsExport;
use App\Exports\NetworkExport;
use App\Exports\OfficeExport;
use App\Exports\PositionExport;
use App\Exports\RoomExport;
use App\Exports\ProductTagExport;
use App\Exports\ProjectExport;
use App\Exports\UserExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\User;


class ExportController extends Controller
{
    public function exportOffice(){

        return Excel::download(new OfficeExport, 'Office.xlsx');
    }
    
    public function exportDepartment(){
        
        return Excel::download(new DepartmentExport, 'Department.xlsx');
    }

    public function exportDivision(){
        
        return Excel::download(new DivisionExport, 'Division.xlsx');
    }

    public function exportPosition(){
        
        return Excel::download(new PositionExport, 'Position.xlsx');
    }

    public function exportUser(){
        
        return Excel::download(new UserExport, 'User.xlsx');
    }

    public function exportCompany(){
        
        return Excel::download(new CompanyExport, 'Company.xlsx');
    }

    public function exportClient(){
        
        return Excel::download(new ClientExport, 'Client.xlsx');
    }

    public function exportNetwork(){
        
        return Excel::download(new NetworkExport, 'Network.xlsx');
    }

    public function exportLeads(){
        
        return Excel::download(new LeadsExport, 'Leads.xlsx');
    }

    public function exportProject(){
        
        return Excel::download(new ProjectExport, 'Project.xlsx');
    }

    public function exportAttendance(){
        
        return Excel::download(new AttendanceExport, 'Attendance.xlsx');
    }

    public function exportProductTag(){
        
        return Excel::download(new ProductTagExport, 'Product Tag.xlsx');
    }

    public function exportRoom(){
        return Excel::download(new RoomExport, 'Room.xlsx');
    }
}
