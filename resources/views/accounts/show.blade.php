@extends('layout.format')

@section('Title')
    Account Details
@endsection

@section('PageStyles')
    <link rel="stylesheet" href="{{ asset('css/add-student.css') }}">
@endsection

@section('Content')
    @php
        $studentProfile = $account->students->first();
        $fullName = $studentProfile
            ? trim($studentProfile->fname . ' ' . ($studentProfile->mname ? $studentProfile->mname . ' ' : '') . $studentProfile->lname)
            : $account->username;
    @endphp

    <div class="add-student-page">
        <section class="add-student-card">
            <div class="add-student-header">
                <div>
                    <p class="add-student-eyebrow">Account Details</p>
                    <h2>{{ $fullName }}</h2>
                    <p class="add-student-copy">View the selected account record and its linked profile information.</p>
                </div>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Back
                </a>
            </div>

            @if (session('success'))
                <div class="alert alert-success mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                </div>
            @endif

            <div class="add-student-grid">
                <div class="form-group">
                    <label class="form-label">Full Name</label>
                    <div class="form-control d-flex align-items-center">{{ $fullName }}</div>
                </div>
                <div class="form-group">
                    <label class="form-label">Username</label>
                    <div class="form-control d-flex align-items-center">{{ $account->username }}</div>
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <div class="form-control d-flex align-items-center">{{ $account->email }}</div>
                </div>
                <div class="form-group">
                    <label class="form-label">Role</label>
                    <div class="form-control d-flex align-items-center">{{ ucfirst($account->role) }}</div>
                </div>

                @if ($studentProfile)
                    <div class="form-group">
                        <label class="form-label">First Name</label>
                        <div class="form-control d-flex align-items-center">{{ $studentProfile->fname }}</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Middle Name</label>
                        <div class="form-control d-flex align-items-center">{{ $studentProfile->mname ?: 'N/A' }}</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Last Name</label>
                        <div class="form-control d-flex align-items-center">{{ $studentProfile->lname }}</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Degree</label>
                        <div class="form-control d-flex align-items-center">{{ $studentProfile->degree?->degree_title ?? 'Not assigned' }}</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Contact Number</label>
                        <div class="form-control d-flex align-items-center">{{ $studentProfile->contactno }}</div>
                    </div>
                @endif
            </div>

            <div class="add-student-actions mt-4">
                <a href="{{ route('accounts.edit', $account->id) }}" class="btn btn-primary">
                    <i class="bi bi-pencil-fill me-1"></i>Edit
                </a>
                <form action="{{ route('accounts.destroy', $account->id) }}" method="POST">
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
