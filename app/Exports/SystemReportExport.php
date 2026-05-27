<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class SystemReportExport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            new StudentExport(),
            new TeacherExport(),
            new DegreeExport(),
        ];
    }
}
