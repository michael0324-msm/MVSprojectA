@extends('layout.format')

@section('Title')
    Student List
@endsection

@section('PageKicker', 'Records')
@section('PageHeading', 'Student Directory')
@section('PageCopy', 'Browse, add, update, and export student records without changing the existing data flow.')

@section('PageStyles')
    <link rel="stylesheet" href="{{ asset('css/student.css') }}">
@endsection

@section('Content')
    <div class="student-page">
        <section class="student-table-card">
            <div class="student-table-header">
                <div>
                    <h3>Student List</h3>
                    <p>Manage student records from the dashboard.</p>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ url('/genPDF?type=student') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-file-earmark-pdf me-1"></i>Generate PDF
                    </a>
                    <a href="{{ url('/genExcel?type=student') }}" class="btn btn-outline-success">
                        <i class="bi bi-file-earmark-excel me-1"></i>Generate Excel
                    </a>
                    <a href="{{ route('student.create') }}" class="btn btn-primary">
                        <i class="bi bi-person-plus-fill me-1"></i>Add Student
                    </a>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success mx-4 mt-4 mb-0" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                </div>
            @endif

            <div id="message" class="mx-4 mt-4 mb-0"></div>

            <div class="student-table-wrap table-responsive">
                <table class="student-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Full Name</th>
                            <th>Degree</th>
                            <th>Contact Number</th>
                            <th>Email</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($students as $student)
                            <tr>
                                <td class="student-name">{{ $student->id }}</td>
                                <td class="student-name">
                                    {{ trim($student->fname . ' ' . ($student->mname ? $student->mname . ' ' : '') . $student->lname) }}
                                </td>
                                <td>{{ $student->degree?->degree_title ?? 'N/A' }}</td>
                                <td>{{ $student->contactno }}</td>
                                <td>{{ $student->userAccount?->email ?? 'N/A' }}</td>
                                <td>
                                    <div class="d-flex gap-2 align-items-center">
                                        <a href="{{ route('student.show', $student->id) }}" class="btn btn-outline-info btn-sm">View</a>
                                        <a href="{{ route('student.edit', $student->id) }}" class="btn btn-outline-info btn-sm">Edit</a>
                                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="deleteStudent({{ $student->id }})">Delete</button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="student-empty">No student records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <div class="student-pagination">
            {{ $students->links() }}
        </div>
    </div>
@endsection
