@extends('layout.format')

@section('Title')
    Edit Account
@endsection

@section('PageKicker', 'Administration')
@section('PageHeading', 'Edit User Account')
@section('PageCopy', 'Adjust account status, credentials, and linked student data without altering the current update logic.')

@section('PageStyles')
    <link rel="stylesheet" href="{{ asset('css/add-student.css') }}">
@endsection

@section('Content')
    @php
        $studentProfile = $account->students->first();
    @endphp

    <div class="add-student-page">
        <section class="add-student-card">
            <div class="add-student-header">
                <div>
                    <p class="add-student-eyebrow">Account Management</p>
                    <h2>Edit Account</h2>
                    <p class="add-student-copy">Update the account details and, for student-linked accounts, the student information as well.</p>
                </div>
                <a href="{{ route('accounts.show', $account->id) }}" class="btn btn-outline-secondary">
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

            {{-- <form action="{{ route('accounts.update', $account->id) }}" method="POST" class="add-student-form">
                @csrf
                @method('PUT') --}}

                <div class="add-student-grid">
                    <input type="hidden" id="accountId" value="{{ $account->id }}">

                    <div class="form-group">
                        <label for="username" class="form-label">Username</label>
                        <input id="username" class="form-control" type="text" name="username" value="{{ old('username', $account->username) }}" required>
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">Email</label>
                        <input id="email" class="form-control" type="email" name="email" value="{{ old('email', $account->email) }}" required>
                    </div>

                    <div class="form-group">
                        <label for="role" class="form-label">Role</label>
                        <select id="role" class="form-control" name="role" required>
                            @foreach (['admin', 'teacher', 'student'] as $role)
                                <option value="{{ $role }}" {{ old('role', $account->role) === $role ? 'selected' : '' }}>
                                    {{ ucfirst($role) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="is_active" class="form-label">Status</label>
                        <select id="is_active" class="form-control" name="is_active" required>
                            <option value="1" {{ old('is_active', (string) $account->is_active) === '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('is_active', (string) $account->is_active) === '0' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">New Password</label>
                        <input id="password" class="form-control" type="password" name="password">
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">Confirm New Password</label>
                        <input id="password_confirmation" class="form-control" type="password" name="password_confirmation">
                    </div>

                    @if ($studentProfile)
                        <div class="form-group">
                            <label for="fname" class="form-label">First Name</label>
                            <input id="fname" class="form-control" type="text" name="fname" value="{{ old('fname', $studentProfile->fname) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="mname" class="form-label">Middle Name</label>
                            <input id="mname" class="form-control" type="text" name="mname" value="{{ old('mname', $studentProfile->mname) }}">
                        </div>

                        <div class="form-group">
                            <label for="lname" class="form-label">Last Name</label>
                            <input id="lname" class="form-control" type="text" name="lname" value="{{ old('lname', $studentProfile->lname) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="contactno" class="form-label">Contact Number</label>
                            <input id="contactno" class="form-control" type="text" name="contactno" value="{{ old('contactno', $studentProfile->contactno) }}" required>
                        </div>

                        <div class="form-group add-student-span-full">
                            <label for="degree_id" class="form-label">Degree</label>
                            <select id="degree_id" class="form-control" name="degree_id" required>
                                <option value="">Select degree</option>
                                @foreach ($degrees as $degree)
                                    <option value="{{ $degree->id }}" {{ (string) old('degree_id', $studentProfile->degree_id) === (string) $degree->id ? 'selected' : '' }}>
                                        {{ $degree->degree_title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                </div>

                <div id="message" class="message"></div>

                <div class="add-student-actions">
                    <button type="button" id="editAccountBtn" class="btn btn-primary">
                        <i class="bi bi-floppy-fill me-1"></i>Update Account
                    </button>
                    <a href="{{ route('accounts.show', $account->id) }}" class="btn btn-light">Cancel</a>
                </div>
            {{-- </form> --}}
        </section>
    </div>
@endsection
