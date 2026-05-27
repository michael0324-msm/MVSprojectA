@extends('layout.format')

@section('Title')
    Teacher Details
@endsection

@section('PageStyles')
    <link rel="stylesheet" href="{{ asset('css/add-student.css') }}">
@endsection

@section('Content')
    <div class="add-student-page">
        <section class="add-student-card">
            <div class="add-student-header">
                <div>
                    <p class="add-student-eyebrow">Teacher Account</p>
                    <h2>Teacher Details</h2>
                    <p class="add-student-copy">View the selected teacher account information.</p>
                </div>
                <a href="{{ route('teacher.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Back
                </a>
            </div>

            <div class="add-student-grid">
                <div class="form-group">
                    <label class="form-label">First Name</label>
                    <div class="form-control d-flex align-items-center">{{ $teacher->fname }}</div>
                </div>

                <div class="form-group">
                    <label class="form-label">Middle Name</label>
                    <div class="form-control d-flex align-items-center">{{ $teacher->mname ?: 'N/A' }}</div>
                </div>

                <div class="form-group">
                    <label class="form-label">Last Name</label>
                    <div class="form-control d-flex align-items-center">{{ $teacher->lname }}</div>
                </div>

                <div class="form-group">
                    <label class="form-label">Contact Number</label>
                    <div class="form-control d-flex align-items-center">{{ $teacher->contactno }}</div>
                </div>

                <div class="form-group">
                    <label class="form-label">Username</label>
                    <div class="form-control d-flex align-items-center">{{ $teacher->userAccount?->username }}</div>
                </div>

                <div class="form-group">
                    <label class="form-label">Email</label>
                    <div class="form-control d-flex align-items-center">{{ $teacher->userAccount?->email }}</div>
                </div>
            </div>

            <div class="add-student-actions mt-4">
                <a href="{{ route('teacher.edit', $teacher->id) }}" class="btn btn-primary">
                    <i class="bi bi-pencil-fill me-1"></i>Edit
                </a>
                <form action="{{ route('teacher.destroy', $teacher->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger">
                        <i class="bi bi-trash-fill me-1"></i>Delete
                    </button>
                </form>
            </div>
        </section>
    </div>
@endsection
