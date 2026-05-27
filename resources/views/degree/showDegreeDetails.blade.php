@extends('layout.format')

@section('Title')
    Degree Details
@endsection

@section('PageStyles')
    <link rel="stylesheet" href="{{ asset('css/show-student.css') }}">
@endsection

@section('Content')
    <div class="student-details-page">
        <section class="student-details-card">
            <div class="student-details-header">
                <div>
                    <p class="student-details-eyebrow">Degree Record</p>
                    <h2>{{ $degree->degree_title }}</h2>
                    <p class="student-details-copy">Review the saved degree information below.</p>
                </div>
                <a href="/degree" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Back
                </a>
            </div>

            <div class="student-details-grid">
                <div class="student-detail-item">
                    <span class="student-detail-label">Degree ID</span>
                    <strong>{{ $degree->id }}</strong>
                </div>

                <div class="student-detail-item">
                    <span class="student-detail-label">Degree Title</span>
                    <strong>{{ $degree->degree_title }}</strong>
                </div>
            </div>
        </section>
    </div>
@endsection
