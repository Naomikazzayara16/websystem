<?php

namespace App\Exports;

use App\Models\Client;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ClientExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize, WithTitle
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Client::with('company')
        ->get()
        ->map(function ($client, $index){
             return[
                 'No' => $index + 1,
                 'Code' => $client->code,
                 'Client Name' => $client->client_name,
                 'Company Name' => $client->company->company_name,
                 'Email' => $client->email ?? '-',
                 'Phone' => $client->phone_number ?? '-',
                 'ID Card' => $client->id_card ?? '-',
                 'NPWP' => $client->npwp ?? '-'
             ];
        });
    }

    public function headings(): array
    {
        return ['No', 'Code', 'Client Name', 'Company Name', 'Email', 'Phone', 'ID Card', 'NPWP'];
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
        return 'Client Data';
    }
}
