<?php

namespace App\Imports;

use App\Models\Client;
use App\Models\Company;
use App\Models\Lead;
use App\Models\Network;
use App\Models\Office;
use App\Models\ParameterDetail;
use App\Models\ParameterMaster;
use App\Models\User;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class LeadsImport implements ToModel, WithHeadingRow, WithValidation, SkipsEmptyRows
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        //CATEGORY
        $category = ParameterDetail::where('value1', $row['category'])->first();
        if ($category == null) {
            $order_number = ParameterDetail::where('parameter_master_id', config('constant.leads_category_master'))->orderByDesc('order_number')->first();

            $category = ParameterDetail::create([
                'order_number' => $order_number->order_number + 1,
                'parameter_master_id' => $order_number->id,
                'value1' => $row['category']
            ]);
        }

        //STATUS
        $status = ParameterDetail::where('value1', $row['status'])->where('parameter_master_id', config('constant.leads_status_master'))->first();
        if ($status == null) {

            $order_number = ParameterDetail::where('parameter_master_id', config('constant.leads_status_master'))->orderByDesc('order_number')->first();

            $status = ParameterDetail::create([
                'order_number' => $order_number->order_number + 1,
                'parameter_master_id' => $order_number->id,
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

        //NETWORK
        $network = Network::where('network_name', $row['network'])->first();

        //START DATE
        $start_date = $row['start_date'];

        if (is_numeric($start_date) && $start_date != null) {
            $start_date = Date::excelToDateTimeObject($start_date)->format('Y-m-d');
        }
        else if($start_date == null){
            $start_date = null;
        }

        //END DATE
        $end_date = $row['end_date'];

        if (is_numeric($end_date) && $end_date != null) {
            $end_date = Date::excelToDateTimeObject($end_date)->format('Y-m-d');
        }
        else if($end_date == null){
            $end_date = null;
        }

        //DEAL DATE
        $deal_date = $row['deal_date'];

        if (is_numeric($deal_date) && $deal_date != null) {
            $deal_date = Date::excelToDateTimeObject($deal_date)->format('Y-m-d');
        }
        else if($deal_date == null){
            $deal_date = null;
        }

        return new Lead([
            'leads_number' => $row['leads_number'],
            'leads_name' => $row['leads_name'],
            'category_leads_id' => $category->id,
            'status_leads_id' => $status->id,
            'company_guid' => $company->guid,
            'office_guid' => $office->guid,
            'pic_guid' => $pic->guid,
            'network_guid' => $network->guid,
            'client_guid' => $client->guid,
            'price' => $row['price'],
            'end_date' => $end_date,
            'start_date' => $start_date,
            'deal_date' => $deal_date,
            'description' => $row['description'],
        ]);
    }

    public function rules(): array
    {
        return [
            'leads_number' => 'required | unique:leads,leads_number',
            'leads_name' => 'required',
            'company' => 'required | exists:companies,company_name',
            'office' => 'required | exists:offices,office_name',
            'client' => 'required | exists:clients,client_name',
            'network' => 'required | exists:networks,network_name',
            'pic' => 'required | exists:users,name',
            'category' => 'required',
            'status' => 'required',
            'start_date' => 'required',
            'end_date' => 'required | after_or_equal:start_date',
            'price' => 'required',
            '*.deal_date'    => function ($attribute, $value, $onFailure) {
                $row = $this->currentRow ?? [];
                if (isset($row['status']) && strcasecmp(trim($row['status']), 'Deal') !== 0 && $value) {
                    $onFailure("Deal date can only be filled if status is Deal.");
                }
            },
        ];
    }
}

