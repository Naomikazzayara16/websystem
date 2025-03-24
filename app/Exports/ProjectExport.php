<?php

namespace App\Exports;

use App\Models\Project;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ProjectExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize, WithTitle
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Project::with('company', 'office', 'client', 'project_type', 'project_category', 'project_status', 'project_top', 'project_pm', 'project_pic', 'project_commercial')
                       ->get()
                       ->map(function ($project, $index){
                            return[
                                'No' => $index + 1,
                                'Number' => $project->project_number,
                                'Leads' => $project->leads_guid ?? '-',
                                'Name' => $project->project_name,
                                'Type' => $project->project_type->value1,
                                'Category' => $project->project_category->value1,
                                'TOP' => $project->project_top->value1,
                                'Status' => $project->project_status->value1,
                                'Office' => $project->office->office_name,
                                'Company' => $project->company->company_name,
                                'Client' => $project->client->client_name,
                                'Commercial' => $project->project_commercial->name,
                                'PIC' => $project->project_pic->name,
                                'Project Manager' => $project->project_pm->name,
                                'Start Date' => $project->start_date,
                                'Due Date' => $project->due_date,
                                'Description' => $project->description ?? '-',
                            ];
                       });
    }

    public function headings(): array
    {
        return ['No', 'Number', 'Leads', 'Name', 'Type', 'Category', 'TOP', 'Status', 'Office', 'Company', 'Client', 'Commercial', 'PIC', 'Project Manager', 'Start Date', 'Due Date', 'Description'];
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
        return 'Project Data';
    }
}
