<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class MuralInspectionExport implements FromCollection, WithHeadings
{
    protected $inspections;

    public function __construct($inspections)
    {
        $this->inspections = $inspections;
    }

    public function collection(): Collection
    {
        return $this->inspections->map(function ($inspection) {
            return [
                $inspection->mural_code,
                $inspection->mural_name,
                $inspection->site_type,
                $inspection->inspection_date,
                $inspection->condition,
                $inspection->affected_area_percent,
                $inspection->inspection_notes,
                $inspection->follow_up_priority,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Mural Code',
            'Mural Name',
            'Site Type',
            'Inspection Date',
            'Condition',
            'Affected Area (%)',
            'Inspection Notes',
            'Follow-up Priority',
        ];
    }
}
