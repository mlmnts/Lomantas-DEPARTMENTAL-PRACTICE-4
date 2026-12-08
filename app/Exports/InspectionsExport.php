<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class InspectionsExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(private Collection $inspections)
    {
    }

    public function collection(): Collection
    {
        return $this->inspections;
    }

    public function headings(): array
    {
        return ['Mural Code', 'Mural Name', 'Site Type', 'Inspection Date',
                'Condition', 'Affected Area (%)', 'Follow-up Priority'];
    }

    public function map($inspection): array
    {
        return [
            $inspection->mural_code,
            $inspection->mural_name,
            $inspection->site_type,
            $inspection->inspection_date->format('M d, Y'),
            $inspection->condition,
            $inspection->affected_area_percent,
            $inspection->follow_up_priority,
        ];
    }
}