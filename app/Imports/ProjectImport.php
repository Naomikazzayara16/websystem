<?php

namespace App\Imports;

use App\Models\Client;
use App\Models\Company;
use App\Models\Office;
use App\Models\ParameterDetail;
use App\Models\ParameterMaster;
use App\Models\Project;
use App\Models\User;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use PhpParser\Node\Expr\Cast\Double;

class ProjectImport implements ToModel, WithHeadingRow, WithValidation, SkipsEmptyRows
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        //START TYPE
        $type = ParameterDetail::where('value1', $row['type'])->first();

        if ($type == null) {

            $paramMaster = ParameterMaster::where('parameter_master_name', 'Project Type')->first();
            $order_number = ParameterDetail::where('parameter_master_id', $paramMaster->id)->orderByDesc('order_number')->first();

            $type = ParameterDetail::create([
                'order_number' => $order_number->order_number + 1,
                'parameter_master_id' => $paramMaster->id,
                'value1' => $row['type']
            ]);
        }

        //CATEGORY
        $category = ParameterDetail::where('value1', $row['category'])->first();
        if ($category == null) {

            $paramMaster = ParameterMaster::where('parameter_master_name', 'Project Category')->first();
            $order_number = ParameterDetail::where('parameter_master_id', $paramMaster->id)->orderByDesc('order_number')->first();

            $category = ParameterDetail::create([
                'order_number' => $order_number->order_number + 1,
                'parameter_master_id' => $paramMaster->id,
                'value1' => $row['category']
            ]);
        }


        //TOP
        $top = ParameterDetail::where('value1', $row['top'])->first();
        if ($top == null) {

            $paramMaster = ParameterMaster::where('parameter_master_name', 'Project TOP')->first();
            $order_number = ParameterDetail::where('parameter_master_id', $paramMaster->id)->orderByDesc('order_number')->first();

            $top = ParameterDetail::create([
                'order_number' => $order_number->order_number + 1,
                'parameter_master_id' => $paramMaster->id,
                'value1' => $row['top']
            ]);
        }

        //TOP
        $top = ParameterDetail::where('value1', $row['top'])->first();
        if ($top == null) {

            $paramMaster = ParameterMaster::where('parameter_master_name', 'Project TOP')->first();
            $order_number = ParameterDetail::where('parameter_master_id', $paramMaster->id)->orderByDesc('order_number')->first();

            $top = ParameterDetail::create([
                'order_number' => $order_number->order_number + 1,
                'parameter_master_id' => $paramMaster->id,
                'value1' => $row['top']
            ]);
        }

        //STATUS
        $paramMasterLeads = ParameterMaster::where('parameter_master_name', 'Project Status')->first();
        $status = ParameterDetail::where('value1', $row['status'])->where('parameter_master_id', $paramMasterLeads->id)->first();
        if ($status == null) {

            $order_number = ParameterDetail::where('parameter_master_id', $paramMasterLeads->id)->orderByDesc('order_number')->first();

            $status = ParameterDetail::create([
                'order_number' => $order_number->order_number + 1,
                'parameter_master_id' => $paramMasterLeads->id,
                'value1' => $row['status']
            ]);
        }

        //COMPANY
        $company = Company::where('company_name', $row['company'])->first();

        //CLIENT
        $client = Client::where('client_name', $row['client'])->first();

        //OFFICE
        $office = Office::where('office_name', $row['office'])->first();

        //PIC
        $pic = User::where('name', $row['pic'])->first();

        //PM
        $pm = User::where('name', $row['project_manager'])->first();

        //COMMERCIAL
        $com = User::where('name', $row['commercial'])->first();

        $start_date = $row['start_date'];

        if (is_numeric($start_date)) {
            $start_date = Date::excelToDateTimeObject($start_date)->format('Y-m-d');
        }

        $due_date = $row['due_date'];

        if (is_numeric($due_date)) {
            $due_date = Date::excelToDateTimeObject($due_date)->format('Y-m-d');
        }

        return new Project([
           'project_number' => $row['project_number'],
            'project_name' => $row['project_name'],
            'type_project_id' => $type->id,
            'category_project_id' => $category->id,
            'top_project_id' => $top->id,
            'status_project_id' => $status->id,
            'company_guid' => $company->guid,
            'office_guid' => $office->guid,
            'pic_guid' => $pic->guid,
            'pm_guid' => $pm->guid,
            'commercial_guid' => $com->guid,
            'client_guid' => $client->guid,
            'progress' => $row['progress'] != null ? (Double)str_replace(',', '.', $row['progress']) : 0,
            'description' => $row['description'],
            'start_date' => $start_date,
            'due_date' => $due_date
        ]);
    }

    public function rules(): array
    {
        return [
            'project_number' => 'required | unique:projects,project_number',
            'project_name' => 'required',
            'start_date' => 'required',
            'due_date' => 'required',
            'company' => 'required | exists:companies,company_name',
            'office' => 'required | exists:offices,office_name',
            'client' => 'required | exists:clients,client_name',
            'commercial' => 'required | exists:users,name',
            'project_manager' => 'required | exists:users,name',
            'pic' => 'required | exists:users,name',
            'category' => 'required',
            'type' => 'required',
            'status' => 'required',
            'top' => 'required',
        ];
    }
}
