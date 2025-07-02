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
    public function importOffice(ImportRequest $request)
    {
        Excel::import(new MainOfficeImport, $request->file('file'));

        return redirect()->route('masterdata.office.view')->with('success', 'Import data successfully');
    }

    /********************
     ** DEPARTMENT **
     ********************/
    public function importDepartment(ImportRequest $request)
    {
        Excel::import(new MainDepartmentImport, $request->file('file'));

        return redirect()->route('masterdata.department.view')->with('success', 'Import data successfully');
    }

    /*************
     ** DIVISION **
     **************/

    public function importDivision(ImportRequest $request)
    {
        Excel::import(new MainDivisionImport, $request->file('file'));

        return redirect()->route('masterdata.division.view')->with('success', 'Import data successfully');
    }

    /********************
     ** POSITION **
     ********************/
    public function importPosition(ImportRequest $request)
    {
        Excel::import(new MainPositionImport, $request->file('file'));

        return redirect()->route('masterdata.position.view')->with('success', 'Import data successfully');
    }

    /************
     ** USER **
     ************/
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
    public function importCompany(ImportRequest $request)
    {
        try {
            Excel::import(new MainCompanyImport, $request->file('file'));

            return redirect()->route('company-view-data')->with('success', 'Import data successfully');

        }catch (ExcelValidationException $e) {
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
     ** CLIENT **
     ************/
    public function importClient(ImportRequest $request)
    {
        try {
            Excel::import(new MainClientImport, $request->file('file'));

            return redirect()->route('client-view-data')->with('success', 'Import data successfully');

        }catch (ExcelValidationException $e) {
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
     ** NETWORK **
     ************/
    public function importNetwork(ImportRequest $request)
    {
        try {
            Excel::import(new MainNetworkImport, $request->file('file'));

            return redirect()->route('network-view-data')->with('success', 'Import data successfully');

        }catch (ExcelValidationException $e) {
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
     ** LEADS **
     ************/
    public function importLeads(ImportRequest $request)
    {
        try {
            Excel::import(new MainLeadsImport, $request->file('file'));

            return redirect()->route('leads-view-data')->with('success', 'Import data successfully');

        }catch (ExcelValidationException $e) {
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
