<?php

namespace App\Exports;

use App\Models\Teacher;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class TeacherExport implements FromCollection, WithHeadings, WithTitle
{
    public function collection()
    {
        return Teacher::with('userAccount')
            ->orderBy('lname')
            ->orderBy('fname')
            ->get()
            ->map(function ($teacher) {
                return [
                    'id' => $teacher->id,
                    'first_name' => $teacher->fname,
                    'middle_name' => $teacher->mname,
                    'last_name' => $teacher->lname,
                    'contact_number' => $teacher->contactno,
                    'username' => $teacher->userAccount?->username ?? 'N/A',
                    'email' => $teacher->userAccount?->email ?? 'N/A',
                ];
            });
    }

    public function headings(): array
    {
        return ['ID', 'First Name', 'Middle Name', 'Last Name', 'Contact Number', 'Username', 'Email'];
    }

    public function title(): string
    {
        return 'Teachers';
    }
}
