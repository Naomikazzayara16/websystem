<?php

namespace App\Http\Controllers;

use App\Http\Requests\Import\ImportRequest;
use App\Imports\CompanyImport;

;

use App\Imports\DepartmentImport;
use App\Imports\DivisionImport;
use App\Imports\OfficeImport;
use App\Imports\PositionImport;
use App\Imports\UserImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Maatwebsite\Excel\Facades\Excel;

class ImportController extends Controller
{
    /*************
     ** OFFICE **
     **************/
    public function downloadOffice()
    {
        $file = storage_path('app/public/templates/Office.xlsx');

        if (file_exists($file)) {
            return Response::download($file);
        } else {
            return redirect()->route('masterdata.office.view.data')->with('errors', 'Template not found');
        }
    }

    public function importOffice(ImportRequest $request)
    {
        Excel::import(new OfficeImport, $request->file('file'));

        return redirect()->route('masterdata.office.view.data')->with('success', 'Import data successfully');
    }

    /********************
     ** DEPARTMENT **
     ********************/
    public function downloadDepartment()
    {
        $file = storage_path('app/public/templates/Department.xlsx');

        if (file_exists($file)) {
            return Response::download($file);
        } else {
            return redirect()->route('masterdata.department.view.data')->with('errors', 'Template not found');
        }
    }

    public function importDepartment(ImportRequest $request)
    {
        Excel::import(new DepartmentImport, $request->file('file'));

        return redirect()->route('masterdata.department.view.data')->with('success', 'Import data successfully');
    }

    /*************
     ** DIVISION **
     **************/
    public function downloadDivision()
    {
        $file = storage_path('app/templates/Division.xlsx');

        if (file_exists($file)) {
            return Response::download($file);
        } else {
            return redirect()->route('masterdata.division.view.data')->with('errors', 'Template not found');
        }
    }

    public function importDivision(ImportRequest $request)
    {
        Excel::import(new DivisionImport, $request->file('file'));

        return redirect()->route('masterdata.division.view.data')->with('success', 'Import data successfully');
    }

    /********************
     ** POSITION **
     ********************/
    public function downloadPosition()
    {
        $file = storage_path('app/public/templates/Position.xlsx');

        if (file_exists($file)) {
            return Response::download($file);
        } else {
            return redirect()->route('masterdata.position.view.data')->with('errors', 'Template not found');
        }
    }

    public function importPosition(ImportRequest $request)
    {
        Excel::import(new PositionImport, $request->file('file'));

        return redirect()->route('masterdata.position.view.data')->with('success', 'Import data successfully');
    }

    /************
     ** USER **
     ************/
    public function downloadUser()
    {
        $file = storage_path('app/public/templates/User.xlsx');

        if (file_exists($file)) {
            return Response::download($file);
        } else {
            return redirect()->route('hr.user.view.data')->with('errors', 'Template not found');
        }
    }

    public function importUser(ImportRequest $request)
    {
        Excel::import(new UserImport, $request->file('file'));

        return redirect()->route('hr.user.view.data')->with('success', 'Import data successfully');
    }

    /************
     ** COMPANY **
     ************/
    public function downloadCompany()
    {
        $file = storage_path('app/public/templates/Company.xlsx');

        if (file_exists($file)) {
            return Response::download($file);
        } else {
            return redirect()->route('company.view.data')->with('errors', 'Template not found');
        }
    }

    public function importCompany(ImportRequest $request)
    {
        Excel::import(new CompanyImport, $request->file('file'));

        return redirect()->route('company.view.data')->with('success', 'Import data successfully');
    }
}
