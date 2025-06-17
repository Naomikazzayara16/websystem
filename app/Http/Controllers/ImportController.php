<?php

namespace App\Http\Controllers;

use App\Http\Requests\Import\ImportRequest;
use App\Imports\MainClientImport;
use App\Imports\MainCompanyImport;
use App\Imports\MainDepartmentImport;
use App\Imports\MainDivisionImport;
use App\Imports\MainImportAttendance;
use App\Imports\MainLeadsImport;
use App\Imports\MainNetworkImport;
use App\Imports\MainOfficeImport;
use App\Imports\MainPositionImport;
use App\Imports\MainProjectImport;
use App\Imports\MainUserImport;
use Illuminate\Support\Facades\Response;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException as ExcelValidationException;

class ImportController extends Controller
{

    public function index(){
        return view('dashboard.configuration.import_data.index');
    }

    /*************
     ** OFFICE **
     **************/
    public function downloadOffice()
    {
        $file = public_path('storage/templates/Office.xlsx');

        if (file_exists($file)) {
            return Response::download($file);
        } else {
            return redirect()->route('masterdata.office.view')->with('errors', 'Template not found');
        }
    }

    public function importOffice(ImportRequest $request)
    {
        Excel::import(new MainOfficeImport, $request->file('file'));

        return redirect()->route('masterdata.office.view')->with('success', 'Import data successfully');
    }

    /********************
     ** DEPARTMENT **
     ********************/
    public function downloadDepartment()
    {
        $file = public_path('storage/templates/Department.xlsx');

        if (file_exists($file)) {
            return Response::download($file);
        } else {
            return redirect()->route('masterdata.department.view')->with('errors', 'Template not found');
        }
    }

    public function importDepartment(ImportRequest $request)
    {
        Excel::import(new MainDepartmentImport, $request->file('file'));

        return redirect()->route('masterdata.department.view')->with('success', 'Import data successfully');
    }

    /*************
     ** DIVISION **
     **************/
    public function downloadDivision()
    {
        $file = public_path('storage/templates/Division.xlsx');

        if (file_exists($file)) {
            return Response::download($file);
        } else {
            return redirect()->route('masterdata.division.view')->with('errors', 'Template not found');
        }
    }

    public function importDivision(ImportRequest $request)
    {
        Excel::import(new MainDivisionImport, $request->file('file'));

        return redirect()->route('masterdata.division.view')->with('success', 'Import data successfully');
    }

    /********************
     ** POSITION **
     ********************/
    public function downloadPosition()
    {
        $file = public_path('storage/templates/Position.xlsx');

        if (file_exists($file)) {
            return Response::download($file);
        } else {
            return redirect()->route('masterdata.position.view')->with('errors', 'Template not found');
        }
    }

    public function importPosition(ImportRequest $request)
    {
        Excel::import(new MainPositionImport, $request->file('file'));

        return redirect()->route('masterdata.position.view')->with('success', 'Import data successfully');
    }

    /************
     ** USER **
     ************/
    public function downloadUser()
    {
        $file = public_path('storage/templates/User.xlsx');

        if (file_exists($file)) {
            return Response::download($file);
        } else {
            return redirect()->route('hr.user.view.data')->with('errors', 'Template not found');
        }
    }

    public function importUser(ImportRequest $request)
    {
        try {
            Excel::import(new MainUserImport, $request->file('file'));

            return redirect()->route('hr.user.view.data')->with('success', 'Import data successfully');

        } catch (ExcelValidationException $e) {
            $failures = $e->failures();

            $errorMessages = [];

            foreach ($failures as $failure) {
                $row = $failure->row();
                $attribute = $failure->attribute();
                $errors = implode(', ', $failure->errors());

                $errorMessages[] = "Baris {$row}, Kolom {$attribute}: {$errors}";
            }

             return redirect()->back()->with('errors_import', $errorMessages)->withInput();
        }
    }

    /************
     ** COMPANY **
     ************/
    public function downloadCompany()
    {
        $file = public_path('storage/templates/Company.xlsx');

        if (file_exists($file)) {
            return Response::download($file);
        } else {
            return redirect()->route('company-list.view.data')->with('errors', 'Template not found');
        }
    }

    public function importCompany(ImportRequest $request)
    {
        Excel::import(new MainCompanyImport, $request->file('file'));

        return redirect()->route('company-list.view.data')->with('success', 'Import data successfully');
    }

    /************
     ** CLIENT **
     ************/
    public function downloadClient()
    {
        $file = public_path('storage/templates/Client.xlsx');

        if (file_exists($file)) {
            return Response::download($file);
        } else {
            return redirect()->route('client-list.view.data')->with('errors', 'Template not found');
        }
    }

    public function importClient(ImportRequest $request)
    {
        Excel::import(new MainClientImport, $request->file('file'));

        return redirect()->route('client-list.view.data')->with('success', 'Import data successfully');
    }

    /************
     ** NETWORK **
     ************/
    public function downloadNetwork()
    {
        $file = public_path('storage/templates/Network.xlsx');

        if (file_exists($file)) {
            return Response::download($file);
        } else {
            return redirect()->route('network-list.view.data')->with('errors', 'Template not found');
        }
    }

    public function importNetwork(ImportRequest $request)
    {
        Excel::import(new MainNetworkImport, $request->file('file'));

        return redirect()->route('network-list.view.data')->with('success', 'Import data successfully');
    }

    /************
     ** LEADS **
     ************/
    public function downloadLeads()
    {
        $file = public_path('storage/templates/Leads.xlsx');

        if (file_exists($file)) {
            return Response::download($file);
        } else {
            return redirect()->route('leads-list.view.data')->with('errors', 'Template not found');
        }
    }

    public function importLeads(ImportRequest $request)
    {
        Excel::import(new MainLeadsImport, $request->file('file'));

        return redirect()->route('leads-list.view.data')->with('success', 'Import data successfully');
    }

     /************
     ** PROJECT **
     ************/
    public function importProject(ImportRequest $request)
    {
        Excel::import(new MainProjectImport, $request->file('file'));

        return redirect()->route('project-list.view.data')->with('success', 'Import data successfully');
    }

    /************
     ** ATTENDANCE **
     ************/
    public function importAttendance(ImportRequest $request)
    {
        Excel::import(new MainImportAttendance, $request->file('file'));

        return redirect()->route('hr.attendance.view.data')->with('success', 'Import data successfully');
    }
}
