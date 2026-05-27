<?php

namespace App\Http\Controllers;

use App\Exports\DegreeExport;
use App\Exports\SystemReportExport;
use App\Exports\TeacherExport;
use App\Exports\StudentExport;
use App\Models\Student;
use App\Models\Degree;
use App\Models\Teacher;
use App\Models\User;
use App\Models\UserAccounts;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;


class PagesController extends Controller
{
    private function getAdminAccounts()
    {
        return UserAccounts::with(['students', 'teachers'])
            ->orderBy('role')
            ->orderBy('username')
            ->paginate(10);
    }

    public function studentDashboard()
    {
        $loggedId = Session::get('logged_id');
        $user = UserAccounts::find($loggedId);
        $student = Student::with(['degree', 'courses', 'userAccount'])
            ->where('user_account_id', $loggedId)
            ->first();

        return view('dashboards.student', compact('user', 'student'));
    }

    public function teacherDashboard()
    {
        $loggedId = Session::get('logged_id');
        $user = UserAccounts::find($loggedId);
        $teacher = Teacher::where('user_account_id', $loggedId)->first();

        return view('dashboards.teacher', compact('user', 'teacher'));
    }

    public function adminDashboard()
    {
        $loggedId = Session::get('logged_id');
        $user = UserAccounts::find($loggedId);
        $accounts = $this->getAdminAccounts();

        return view('dashboards.admin', compact('user', 'accounts'));
    }

    public function adminAccountsTable()
    {
        $accounts = $this->getAdminAccounts();

        return response()->json([
            'html' => view('dashboards.partials.accounts_table', compact('accounts'))->render(),
        ]);
    }

    public function genPDF(Request $request)
    {
        $type = $request->query('type', 'system');

        $data = match ($type) {
            'student' => [
                'title' => 'Student Report',
                'date' => now()->format('F j, Y g:i A'),
                'reportType' => 'student',
                'students' => Student::with(['degree', 'userAccount'])->orderBy('lname')->orderBy('fname')->get(),
            ],
            'teacher' => [
                'title' => 'Teacher Report',
                'date' => now()->format('F j, Y g:i A'),
                'reportType' => 'teacher',
                'teachers' => Teacher::with('userAccount')->orderBy('lname')->orderBy('fname')->get(),
            ],
            'degree' => [
                'title' => 'Degree Report',
                'date' => now()->format('F j, Y g:i A'),
                'reportType' => 'degree',
                'degrees' => Degree::orderBy('degree_title')->get(),
            ],
            default => [
                'title' => 'System Report',
                'date' => now()->format('F j, Y g:i A'),
                'reportType' => 'system',
                'students' => Student::with(['degree', 'userAccount'])->orderBy('lname')->orderBy('fname')->get(),
                'teachers' => Teacher::with('userAccount')->orderBy('lname')->orderBy('fname')->get(),
                'degrees' => Degree::orderBy('degree_title')->get(),
            ],
        };

        $pdf = Pdf::loadView('pdf.report', $data);
        $filename = match ($type) {
            'student' => 'student-report.pdf',
            'teacher' => 'teacher-report.pdf',
            'degree' => 'degree-report.pdf',
            default => 'system-report.pdf',
        };

        return $pdf->download($filename);
    }

    public function exportStudents(Request $request)
    {
        $type = $request->query('type', 'system');

        return match ($type) {
            'student' => Excel::download(new StudentExport(), 'student-report.xlsx'),
            'teacher' => Excel::download(new TeacherExport(), 'teacher-report.xlsx'),
            'degree' => Excel::download(new DegreeExport(), 'degree-report.xlsx'),
            default => Excel::download(new SystemReportExport(), 'system-report.xlsx'),
        };
    }

    public function userProfile()
    {
        $user = User::with('profile')
            ->where('name', 'michael')
            ->first();

        if (!$user) {
            return 'User michael was not found in the users table.';
        }

        $bio = $user->profile?->bio ?? 'No profile bio available.';

        return $user->name . ' - ' . $bio;
    }

    public function userPost()
    {
        $user = User::with('posts')
            ->where('name', 'michael')
            ->first();

        if (!$user) {
            return 'User michael was not found in the users table.';
        }

        if ($user->posts->isEmpty()) {
            return $user->name . ' has no posts.';
        }

        $output = '';

        foreach ($user->posts as $post) {
            $output .= $user->name . ': ' . $post->content . ' - ' . $post->title . '<br>';
        }

        return $output;
    }
    
    public function studentCourses()
    {
        $student = Student::with(['courses', 'userAccount'])
            ->whereHas('userAccount', function ($query) {
                $query->where('username', 'michael');
            })
            ->first();

        if (!$student) {
            return 'Student record for michael was not found.';
        }

        if ($student->courses->isEmpty()) {
            return $student->fname . ' is not enrolled in any courses.';
        }

        $output = '';

        foreach ($student->courses as $course) {
            $output .= $student->fname . ' is enrolled in ' . $course->course_name . '<br>';
        }

        return $output;
    }
}
