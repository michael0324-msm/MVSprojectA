@extends('layout.format')

@section('Title')
    Edit Teacher
@endsection

@section('PageStyles')
    <link rel="stylesheet" href="{{ asset('css/add-student.css') }}">
@endsection

@section('Content')
    <div class="add-student-page">
        <section class="add-student-card">
            <div class="add-student-header">
                <div>
                    <p class="add-student-eyebrow">Teacher Management</p>
                    <h2>Edit Teacher</h2>
                    <p class="add-student-copy">Update the teacher account details. Leave the password blank if you do not want to change it.</p>
                </div>
                <a href="{{ route('teacher.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Back
                </a>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger mb-4" role="alert">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <input type="hidden" id="teacherId" value="{{ $teacher->id }}">
            <div id="message" class="mb-4"></div>

            <div class="add-student-form">
                <div class="add-student-grid">
                    <div class="form-group">
                        <label for="fname" class="form-label">First Name</label>
                        <input
                            type="text"
                            class="form-control"
                            id="fname"
                            name="fname"
                            value="{{ old('fname', $teacher->fname) }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="mname" class="form-label">Middle Name</label>
                        <input
                            type="text"
                            class="form-control"
                            id="mname"
                            name="mname"
                            value="{{ old('mname', $teacher->mname) }}"
                        >
                    </div>

                    <div class="form-group">
                        <label for="lname" class="form-label">Last Name</label>
                        <input
                            type="text"
                            class="form-control"
                            id="lname"
                            name="lname"
                            value="{{ old('lname', $teacher->lname) }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="contactno" class="form-label">Contact Number</label>
                        <input
                            type="text"
                            class="form-control"
                            id="contactno"
                            name="contactno"
                            value="{{ old('contactno', $teacher->contactno) }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="username" class="form-label">Username</label>
                        <input
                            type="text"
                            class="form-control"
                            id="username"
                            name="username"
                            value="{{ old('username', $teacher->userAccount->username) }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">Email</label>
                        <input
                            type="email"
                            class="form-control"
                            id="email"
                            name="email"
                            value="{{ old('email', $teacher->userAccount->email) }}"
                            required
                        >
                    </div>
                </div>

                <div class="add-student-actions">
                    <button id="updateTeacherBtn" type="button" class="btn btn-primary">Update Teacher</button>
                    <a href="{{ route('teacher.index') }}" class="btn btn-light">Cancel</a>
                </div>
            </div>
        </section>
    </div>
@endsection
