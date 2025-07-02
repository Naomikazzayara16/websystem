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

        //STATUS
        $paramMasterLeads = ParameterMaster::where('parameter_master_name', 'Leads Status')->first();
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

        //NETWORK
        $network = Network::where('network_name', $row['network'])->first();

        //SENDER
        $sender = User::where('name', $row['sender'])->first();

        //QUOTATION PUBLISH
        $quotation_publish = $row['quotation_publish'];

        if (is_numeric($quotation_publish) && $quotation_publish != null) {
            $quotation_publish = Date::excelToDateTimeObject($quotation_publish)->format('Y-m-d');
        }
        else if($quotation_publish == null){
            $quotation_publish = null;
        }

        return new Lead([
            'leads_number' => $row['leads_number'],
            'leads_name' => $row['leads_name'],
            'type_leads_id' => $type->id,
            'category_leads_id' => $category->id,
            'top_leads_id' => $top->id,
            'status_leads_id' => $status->id,
            'company_guid' => $company->guid,
            'office_guid' => $office->guid,
            'pic_guid' => $pic->guid,
            'network_guid' => $network->guid,
            'client_guid' => $client->guid,
            'client_email' => $row['client_email'],
            'price' => $row['price'],
            'quotation_number' => $row['quotation_number'],
            'sender_guid' => $sender->guid,
            'quotation_publish' => $quotation_publish,
            'portofolio_publish' => $row['portofolio_publish'],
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
            'type' => 'required',
            'status' => 'required',
            'top' => 'required',
            'description' => 'required',
            'sender' => 'nullable | exists:users,name',
            'price' => 'required'
        ];
    }
}
