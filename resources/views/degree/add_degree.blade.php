@extends('layout.format')

@section('Title')
    Add Degree
@endsection

@section('PageStyles')
    <link rel="stylesheet" href="{{ asset('css/add-student.css') }}">
@endsection

@section('Content')
    <div class="add-student-page">
        <section class="add-student-card">
            <div class="add-student-header">
                <div>
                    <p class="add-student-eyebrow">Degree Registration</p>
                    <h2>Add Degree</h2>
                    <p class="add-student-copy">Fill in the degree information below to create a new record.</p>
                </div>
                <a href="/degree" class="btn btn-outline-secondary">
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

            <div id="message" class="mb-4"></div>

            <div class="add-student-form">
                <div class="add-student-grid">
                    <div class="form-group">
                        <label for="degree_title" class="form-label">Degree Title</label>
                        <input
                            id="degree_title"
                            class="form-control"
                            placeholder="Enter degree title"
                            type="text"
                            name="degree_title"
                            value="{{ old('degree_title') }}"
                        >
                    </div>
                </div>

                <div class="add-student-actions">
                    <button id="saveDegreeBtn" type="button" name="submit" class="btn btn-primary">
                        <i class="bi bi-floppy-fill me-1"></i>Save Degree
                    </button>
                    <a href="/degree" class="btn btn-light">Cancel</a>
                </div>
            </div>
        </section>
    </div>
@endsection
