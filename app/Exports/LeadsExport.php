<?php

namespace App\Exports;

use App\Models\Lead;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LeadsExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize, WithTitle
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Lead::with('leads_type', 'leads_status', 'leads_top', 'leads_category', 'leads_pic', 'network', 'company', 'client', 'office')
                       ->get()
                       ->map(function ($leads, $index){
                            return[
                                'No' => $index + 1,
                                'Leads Number' => $leads->leads_number,
                                'Leads Name' => $leads->leads_name,
                                'Type' => $leads->leads_type->value1,
                                'Category' => $leads->leads_category->value1,
                                'TOP' => $leads->leads_top->value1,
                                'Status' => $leads->leads_status->value1,
                                'Office' => $leads->office->office_name,
                                'Company' => $leads->company->company_name,
                                'Client' => $leads->company->company_name,
                                'PIC' => $leads->leads_pic->name,
                                'Network' => $leads->network->network_name,
                                'Description' => $leads->description ?? '-'
                            ];
                       });
    }

    public function headings(): array
    {
        return ['No', 'Leads Number', 'Leads Name', 'Type', 'Category', 'TOP', 'Status', 'Office','Company', 'Client', 'PIC', 'Network', 'Description'];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => 'solid',
                    'startColor' => ['rgb' => '375626']
                ],
                'alignment' => [
                    'horizontal' => 'center',
                    'vertical' => 'center'
                ]
            ]
        ];
    }

    public function title(): string
    {
        return 'Leads Data';
    }
}
