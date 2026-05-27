@extends('layout.format')

@section('Title')
    Admin Dashboard
@endsection

@section('PageKicker', 'Administrator')
@section('PageHeading', 'Accounts Command Center')
@section('PageCopy', 'Monitor user roles, maintain account access, and generate system-level exports from a single control surface.')

@section('PageStyles')
    <link rel="stylesheet" href="{{ asset('css/student.css') }}">
@endsection

@section('Content')
    <div class="student-page">
        <section class="student-table-card">
            
            <div class="student-table-header">
                <div>
                    <h3>User Accounts</h3>
                    <p>Manage login accounts, roles, and account status from the admin dashboard.</p>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ url('/genPDF?type=system') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-file-earmark-pdf me-1"></i>Generate PDF
                    </a>
                    <a href="{{ url('/genExcel?type=system') }}" class="btn btn-outline-success">
                        <i class="bi bi-file-earmark-excel me-1"></i>Generate Excel
                    </a>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success mx-4 mt-4 mb-0" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                </div>
            @endif
            <div id="accountsTableRegion">
                @include('dashboards.partials.accounts_table', ['accounts' => $accounts])
            </div>
        </section>
        
        <section id="studentDetailsCard" class="student-table-card" style="display: none;">
            <div class="student-table-header">
                <div>
                    <h3 id="studentDetailsTitle">Student Details</h3>
                    <p>Selected student information will appear here.</p>
                </div>
            </div>
            <div id="studentDetails" class="student-table-wrap">
                <p class="student-empty mb-0">Click the view button to load student details.</p>
            </div>
        </section>

    </div>

@endsection
