@extends('layout.format')

@section('Title')
    Degree
@endsection

@section('PageKicker', 'Programs')
@section('PageHeading', 'Degree Catalog')
@section('PageCopy', 'Maintain academic programs and export degree records with the same CRUD behavior already in place.')

@section('PageStyles')
    <link rel="stylesheet" href="{{ asset('css/student.css') }}">
@endsection

@section('Content')
    <div class="student-page">
        <section class="student-table-card">
            <div class="student-table-header">
                <div>
                    <h3>Degree List</h3>
                    <p>Manage degree records from the dashboard.</p>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ url('/genPDF?type=degree') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-file-earmark-pdf me-1"></i>Generate PDF
                    </a>
                    <a href="{{ url('/genExcel?type=degree') }}" class="btn btn-outline-success">
                        <i class="bi bi-file-earmark-excel me-1"></i>Generate Excel
                    </a>
                    <a href="{{ route('degree.create') }}" class="btn btn-primary">
                        <i class="bi bi-person-plus-fill me-1"></i>Add Degree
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
                            <th>Degree ID</th>
                            <th>Degree Name</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($degree as $deg)
                            <tr>
                                <td class="student-name">{{ $deg['id'] }}</td>
                                <td>{{ $deg['degree_title'] }}</td>
                                <td>
                                    <div class="d-flex gap-2 align-items-center">
                                        <a href="{{ route('degree.show', $deg['id']) }}" class="btn btn-outline-info btn-sm" title="View Degree">
                                            <i class="bi bi-eye-fill"></i>
                                        </a>
                                        <a href="{{ route('degree.edit', $deg['id']) }}" class="btn btn-outline-info btn-sm" title="Edit Degree">
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>
                                        <button type="button" class="btn btn-outline-danger btn-sm" title="Delete Degree" onclick="deleteDegree({{ $deg['id'] }})">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="student-empty">There are no degree in the data source!</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <div class="student-pagination">
            {{ $degree->links() }}
        </div>
    </div>
@endsection
