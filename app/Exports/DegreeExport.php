<?php

namespace App\Exports;

use App\Models\Degree;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class DegreeExport implements FromCollection, WithHeadings, WithTitle
{
    public function collection()
    {
        return Degree::orderBy('degree_title')
            ->get()
            ->map(function ($degree) {
                return [
                    'id' => $degree->id,
                    'degree_title' => $degree->degree_title,
                ];
            });
    }

    public function headings(): array
    {
        return ['ID', 'Degree Title'];
    }

    public function title(): string
    {
        return 'Degrees';
    }
}
