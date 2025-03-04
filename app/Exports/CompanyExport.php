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
        $data = [];

        Company::with('client')->orderBy('created_at', 'asc')->get()->each(function ($company, $index) use (&$data) {
            $clients = $company->client;

            $data[] = [
                'No' => $index + 1,
                'Code' => $company->code,
                'Company Name' => $company->company_name,
                'Institute' => $company->institute,
                'Address' => $company->address,
                'Email' => $company->email ?? '-',
                'Phone Number' => $company->phone_number ?? '-',
                'Client Code' => $clients->isNotEmpty() ? $clients[0]->code : '-',
                'Client Name' => $clients->isNotEmpty() ? $clients[0]->client_name : '-',
                'Client Email' => $clients->isNotEmpty() ? ($clients[0]->email ?? '-') : '-',
                'Client Phone' => $clients->isNotEmpty() ? ($clients[0]->phone ?? '-') : '-',
            ];

            foreach ($clients->skip(1) as $client) {
                $data[] = [
                    'No' => '',
                    'Code' => '',
                    'Company Name' => '',
                    'Institute' => '',
                    'Address' => '',
                    'Email' => '',
                    'Phone Number' => '',
                    'Client Code' => $client->code,
                    'Client Name' => $client->client_name,
                    'Client Email' => $client->email ?? '-',
                    'Client Phone' => $client->phone ?? '-',
                ];
            }
        });

        return collect($data);
    }

    public function headings(): array
    {
        return ['No', 'Code', 'Company Name', 'Institute', 'Address', 'Email', 'Phone Number', 'Client Code', 'Client Name', 'Client Email', 'Client Phone'];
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
