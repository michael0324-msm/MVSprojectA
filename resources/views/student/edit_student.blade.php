@extends('layout.format')

@section('Title')
    Edit Student
@endsection

@section('PageKicker', 'Enrollment')
@section('PageHeading', 'Edit Student Record')
@section('PageCopy', 'Update student information in place while preserving the existing save behavior and validation rules.')

@section('PageStyles')
    <link rel="stylesheet" href="{{ asset('css/add-student.css') }}">
@endsection

@section('Content')
    <div class="add-student-page">
        <section class="add-student-card">
            <div class="add-student-header">
                <div>
                    <p class="add-student-eyebrow">Student Registration</p>
                    <h2>Edit Student</h2>
                    <p class="add-student-copy">Update the student information below to save changes to this record.</p>
                </div>
                <a href="{{ route('student.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Back
                </a>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger mb-4">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                </div>
            @endif

            <div class="add-student-form">
                <div class="add-student-grid">
                    <div class="form-group">
                        <label for="fname" class="form-label">First Name</label>
                        <input type="hidden" id="studentId" value="{{ $student->id }}">
                        <input
                            id="fname"
                            class="form-control"
                            placeholder="Enter first name"
                            type="text"
                            name="fname"
                            value="{{ $student->fname }}"
                        >
                    </div>

                    <div class="form-group">
                        <label for="mname" class="form-label">Middle Name</label>
                        <input
                            id="mname"
                            class="form-control"
                            placeholder="Enter middle name"
                            type="text"
                            name="mname"
                            value="{{ $student->mname }}"
                        >
                    </div>

                    <div class="form-group">
                        <label for="lname" class="form-label">Last Name</label>
                        <input
                            id="lname"
                            class="form-control"
                            placeholder="Enter last name"
                            type="text"
                            name="lname"
                            value="{{ $student->lname }}"
                        >
                    </div>

                    <div class="form-group">
                        <label for="degree_id" class="form-label">Degree</label>
                        <select id="degree_id" class="form-control" name="degree_id">
                            <option value="">Select degree</option>
                            @foreach ($degrees as $degree)
                                <option value="{{ $degree->id }}" {{ old('degree_id', $student->degree_id) == $degree->id ? 'selected' : '' }}>
                                    {{ $degree->degree_title }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group add-student-span-full">
                        <label for="email" class="form-label">Email</label>
                        <input
                            id="email"
                            class="form-control"
                            placeholder="Enter email"
                            type="email"
                            name="email"
                            value="{{ old('email', $student->userAccount?->email) }}"
                        >
                    </div>

                    <div class="form-group add-student-span-full">
                        <label for="contactno" class="form-label">Contact Number</label>
                        <input
                            id="contactno"
                            class="form-control"
                            placeholder="Enter contact number"
                            type="text"
                            name="contactno"
                            value="{{ old('contactno', $student->contactno) }}"
                        >
                    </div>
                </div>

                <div id="message" class="mb-3"></div>

                <div class="add-student-actions">
                    <button id="updateStudentBtn" type="button" name="submit" class="btn btn-primary">
                        <i class="bi bi-floppy-fill me-1"></i>Update Student
                    </button>
                    <a href="{{ route('student.index') }}" class="btn btn-light">Cancel</a>
                </div>
            </div>
        </section>
    </div>
@endsection
