@extends('layout.format')

@section('Title')
    Add Student
@endsection

@section('PageKicker', 'Enrollment')
@section('PageHeading', 'Create Student Record')
@section('PageCopy', 'Register a new student and linked account while keeping the existing validation and AJAX submission flow.')

@section('PageStyles')
    <link rel="stylesheet" href="{{ asset('css/add-student.css') }}">
@endsection

@section('Content')
    <div class="add-student-page">
        <section class="add-student-card">
            <div class="add-student-header">
                <div>
                    <p class="add-student-eyebrow">Student Registration</p>
                    <h2>Add Student</h2>
                    <p class="add-student-copy">Fill in the student information below to create a new record.</p>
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

                <div class="add-student-grid">
                    <div class="form-group">
                        <label for="fname" class="form-label">First Name</label>
                        <input
                            id="fname"
                            class="form-control"
                            placeholder="Enter first name"
                            type="text"
                            name="fname"
                            value="{{ old('fname') }}"
                        >
                        {{-- error for specific field --}}
                        {{-- @error('fname')
                            <p style="color:red;">{{ $message }}</p>
                        @enderror --}}

                    </div>

                    <div class="form-group">
                        <label for="mname" class="form-label">Middle Name</label>
                        <input
                            id="mname"
                            class="form-control"
                            placeholder="Enter middle name"
                            type="text"
                            name="mname"
                            value="{{ old('mname') }}"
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
                            value="{{ old('lname') }}"
                        >
                    </div>

                    <div class="form-group add-student-span-full">
                        <label for="photo" class="form-label">Student Picture</label>
                        <div class="student-upload-field">
                            <input
                                id="photo"
                                class="form-control student-upload-input"
                                type="file"
                                name="photo"
                                accept="image/*"
                            >
                            <div class="student-upload-copy">
                                <span class="student-upload-title">Choose an image</span>
                                <span class="student-upload-hint">JPG, PNG, or WebP up to 2 MB</span>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="degree_id" class="form-label">Degree</label>
                        <select id="degree_id" class="form-control" name="degree_id">
                            <option value="">Select degree</option>
                            @foreach ($degrees as $degree)
                                <option value="{{ $degree->id }}" {{ old('degree_id') == $degree->id ? 'selected' : '' }}>
                                    {{ $degree->degree_title }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- <div class="form-group">
                        <label for="user_account_id" class="form-label">User Account</label>
                        <select id="user_account_id" class="form-control" name="user_account_id">
                            <option value="">Select user account</option>
                            @foreach ($userAccounts as $userAccount)
                                <option value="{{ $userAccount->id }}" {{ old('user_account_id') == $userAccount->id ? 'selected' : '' }}>
                                    {{ $userAccount->username }} ({{ $userAccount->email }})
                                </option>
                            @endforeach
                        </select>
                    </div> --}}

                    <div class="form-group add-student-span-full">
                        <label for="email" class="form-label">Email</label>
                        <input
                            id="email"
                            class="form-control"
                            placeholder="Enter email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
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
                            value="{{ old('contactno') }}"
                        >
                    </div>
                    <div class="form-group">
                        <label for="username" class="form-label">Username</label>
                        <input
                            id="username"
                            class="form-control"
                            placeholder="Enter username"
                            type="text"
                            name="username"
                            value="{{ old('username') }}"
                        >
                    </div>
                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <input
                            id="password"
                            class="form-control"
                            placeholder="Enter password"
                            type="password"
                            name="password"
                            value="{{ old('password') }}"
                        >
                    </div>
                </div>

                <div id="message" class="mb-3"></div>

                <div class="add-student-actions">
                    <button id="saveBtn" type="button" name="submit" class="btn btn-primary">
                        <i class="bi bi-floppy-fill me-1"></i>Save Student
                    </button>
                    <a href="{{ route('student.index') }}" class="btn btn-light">Cancel</a>
                </div>
        </section>
    </div>
@endsection
