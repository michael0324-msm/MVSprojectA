@extends('layout.format')

@section('Title')
    Add Teacher
@endsection

@section('PageKicker', 'Faculty')
@section('PageHeading', 'Create Teacher Account')
@section('PageCopy', 'Add a teacher profile and linked credentials using the current AJAX-based creation flow.')

@section('PageStyles')
    <link rel="stylesheet" href="{{ asset('css/add-student.css') }}">
@endsection

@section('Content')
    <div class="add-student-page">
        <section class="add-student-card">
            <div class="add-student-header">
                <div>
                    <p class="add-student-eyebrow">Teacher Registration</p>
                    <h2>Add Teacher</h2>
                    <p class="add-student-copy">Create a new teacher account. The account will be assigned the `teacher` role automatically.</p>
                </div>
                <a href="{{ route('teacher.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Back
                </a>
            </div>

            @if (session('success'))
                <div class="alert alert-success mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger mb-4" role="alert">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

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
                            value="{{ old('fname') }}"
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
                            value="{{ old('mname') }}"
                        >
                    </div>

                    <div class="form-group">
                        <label for="lname" class="form-label">Last Name</label>
                        <input
                            type="text"
                            class="form-control"
                            id="lname"
                            name="lname"
                            value="{{ old('lname') }}"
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
                            value="{{ old('contactno') }}"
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
                            value="{{ old('username') }}"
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
                            value="{{ old('email') }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <input
                            type="password"
                            class="form-control"
                            id="password"
                            name="password"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">Confirm Password</label>
                        <input
                            type="password"
                            class="form-control"
                            id="password_confirmation"
                            name="password_confirmation"
                            required
                        >
                    </div>
                </div>

                <div class="add-student-actions">
                    <button id="saveTeacherBtn" type="button" class="btn btn-primary">
                        <i class="bi bi-person-plus-fill me-1"></i>Save Teacher
                    </button>
                    <a href="{{ route('teacher.index') }}" class="btn btn-light">Cancel</a>
                </div>
            </div>
        </section>
    </div>
@endsection
