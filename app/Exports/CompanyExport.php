<?php

namespace App\Exports;

use App\Models\Company;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\FromCollection;

class CompanyExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize, WithTitle
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Company::with('city', 'province', 'country')
        ->get()
        ->map(function ($company, $index){
             return[
                 'No' => $index + 1,
                 'Code' => $company->code,
                 'Company Name' => $company->company_name,
                 'Institute' => $company->Institute ?? '-',
                 'Address' => $company->address ?? '-',
                 'Country' => $company->country->region_name ?? '-',
                 'Province' => $company->province->region_name ?? '-',
                 'City' => $company->city->region_name ?? '-',
                 'Phone Number' => $company->phone_number ?? '-',
                 'Email' => $company->email ?? '-',
                 'NPWP' => $company->npwp ?? '-',
                 'Website' => $company->website ?? '-',
                 'Url Legal' => $company->url_legal ?? '-'
             ];
        });
    }

    public function headings(): array
    {
        return ['No', 'Code', 'Company Name', 'Institute', 'Address', 'Country', 'Province', 'City', 'Phone Number', 'Email', 'NPWP', 'Website', 'Url Legal'];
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
        return 'Company Data';
    }
}
