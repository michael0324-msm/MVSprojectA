<?php

namespace App\Exports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class StudentExport implements FromCollection, WithHeadings, WithTitle
{
    public function collection()
    {
        return Student::with(['degree', 'userAccount'])
            ->orderBy('lname')
            ->orderBy('fname')
            ->get()
            ->map(function ($student) {
                return [
                    'id' => $student->id,
                    'first_name' => $student->fname,
                    'middle_name' => $student->mname,
                    'last_name' => $student->lname,
                    'degree' => $student->degree?->degree_title ?? 'N/A',
                    'contact_number' => $student->contactno,
                    'email' => $student->userAccount?->email ?? 'N/A',
                ];
            });
    }

    public function headings(): array
    {
        return ['ID', 'First Name', 'Middle Name', 'Last Name', 'Degree', 'Contact Number', 'Email'];
    }

    public function title(): string
    {
        return 'Students';
    }
}
