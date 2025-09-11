<?php

namespace App\Http\Controllers;

use App\Http\Requests\Import\ImportRequest;
use App\Imports\MainClientImport;
use App\Imports\MainCompanyImport;
use App\Imports\MainDepartmentImport;
use App\Imports\MainDivisionImport;
use App\Imports\MainImportAttendance;
use App\Imports\MainImportProduct;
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
        try {
            Excel::import(new MainOfficeImport, $request->file('file'));

            return redirect()->route('office-view-data')->with('success', 'Import data successfully');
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

    /********************
     ** DEPARTMENT **
     ********************/
    public function importDepartment(ImportRequest $request)
    {
        try {
            Excel::import(new MainDepartmentImport, $request->file('file'));

            return redirect()->route('department-view-data')->with('success', 'Import data successfully');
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

    /*************
     ** DIVISION **
     **************/

    public function importDivision(ImportRequest $request)
    {
        try {
            Excel::import(new MainDivisionImport, $request->file('file'));

            return redirect()->route('division-view-data')->with('success', 'Import data successfully');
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

    /********************
     ** POSITION **
     ********************/
    public function importPosition(ImportRequest $request)
    {
        try {
            Excel::import(new MainPositionImport, $request->file('file'));

            return redirect()->route('position-view-data')->with('success', 'Import data successfully');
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
     ** USER **
     ************/
    public function importUser(ImportRequest $request)
    {
        try {
            Excel::import(new MainUserImport, $request->file('file'));

            return redirect()->route('employee-view-data')->with('success', 'Import data successfully');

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
        try {
            Excel::import(new MainProjectImport, $request->file('file'));

            return redirect()->route('project-view-data')->with('success', 'Import data successfully');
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
     ** ATTENDANCE **
     ************/
    public function importAttendance(ImportRequest $request)
    {
        try {
            Excel::import(new MainImportAttendance, $request->file('file'));

            return redirect()->route('hr.attendance.view.data')->with('success', 'Import data successfully');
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
     ** PRODUCT **
     ************/
    public function importProduct(ImportRequest $request)
    {
        try {
            Excel::import(new MainImportProduct, $request->file('file'));

            return redirect()->route('product-view-data')->with('success', 'Import data successfully');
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
}
