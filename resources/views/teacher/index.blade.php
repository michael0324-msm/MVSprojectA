@extends('layout.format')

@section('Title')
    Teacher List
@endsection

@section('PageKicker', 'Records')
@section('PageHeading', 'Teacher Directory')
@section('PageCopy', 'Manage teacher accounts, contact data, and exports through the same workflows in a new visual system.')

@section('PageStyles')
    <link rel="stylesheet" href="{{ asset('css/add-student.css') }}">
    <link rel="stylesheet" href="{{ asset('css/student.css') }}">
    <style>
        .student-table thead th {
            color: var(--accent);
        }

        .student-table tbody td {
            color: var(--text-main);
        }

        .student-name,
        .student-empty {
            color: var(--text-main);
        }
    </style>
@endsection

@section('Content')
    <div class="add-student-page">
        <section class="add-student-card">
            <div class="add-student-header">
                <div>
                    <p class="add-student-eyebrow">Teacher Management</p>
                    <h2>Teacher Accounts</h2>
                    <p class="add-student-copy">Manage teacher users created by the admin.</p>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ url('/genPDF?type=teacher') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-file-earmark-pdf me-1"></i>Generate PDF
                    </a>
                    <a href="{{ url('/genExcel?type=teacher') }}" class="btn btn-outline-success">
                        <i class="bi bi-file-earmark-excel me-1"></i>Generate Excel
                    </a>
                    <a href="{{ route('teacher.create') }}" class="btn btn-primary">Add Teacher</a>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success mb-4" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            <div id="message" class="mb-4"></div>

            <div class="student-table-wrap table-responsive">
                <table class="student-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Full Name</th>
                            <th>Contact No.</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($teachers as $teacher)
                            <tr>
                                <td>{{ $teacher->id }}</td>
                                <td class="student-name">
                                    {{ trim($teacher->fname . ' ' . ($teacher->mname ? $teacher->mname . ' ' : '') . $teacher->lname) }}
                                </td>
                                <td>{{ $teacher->contactno }}</td>
                                <td class="student-name">{{ $teacher->userAccount?->username ?? 'N/A' }}</td>
                                <td>{{ $teacher->userAccount?->email ?? 'N/A' }}</td>
                                <td>
                                    <div class="d-flex gap-2 align-items-center">
                                        <a href="{{ route('teacher.show', $teacher->id) }}" class="btn btn-outline-info btn-sm">View</a>
                                        <a href="{{ route('teacher.edit', $teacher->id) }}" class="btn btn-outline-info btn-sm">Edit</a>
                                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="deleteTeacher({{ $teacher->id }})">Delete</button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="student-empty">No teacher accounts found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="student-pagination mt-4">
                {{ $teachers->links() }}
            </div>
        </section>
    </div>
@endsection
