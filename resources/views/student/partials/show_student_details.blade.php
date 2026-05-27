<div class="student-details-grid">
    <div class="student-detail-item student-detail-span-full">
        <span class="student-detail-label">Student Photo</span>
        @if ($student->photo)
            <img src="{{ asset($student->photo) }}" alt="Student Photo" class="img-fluid rounded" style="max-width: 180px; max-height: 180px; object-fit: cover;">
        @else
            <strong>N/A</strong>
        @endif
    </div>

    <div class="student-detail-item">
        <span class="student-detail-label">Student ID</span>
        <strong>{{ $student->id }}</strong>
    </div>

    <div class="student-detail-item">
        <span class="student-detail-label">First Name</span>
        <strong>{{ $student->fname }}</strong>
    </div>

    <div class="student-detail-item">
        <span class="student-detail-label">Middle Name</span>
        <strong>{{ $student->mname ?: 'N/A' }}</strong>
    </div>

    <div class="student-detail-item">
        <span class="student-detail-label">Last Name</span>
        <strong>{{ $student->lname }}</strong>
    </div>

    <div class="student-detail-item">
        <span class="student-detail-label">Degree</span>
        <strong>{{ $student->degree->degree_title ?? 'N/A' }}</strong>
    </div>

    <div class="student-detail-item student-detail-span-full">
        <span class="student-detail-label">Email Address</span>
        <strong>{{ $student->userAccount?->email ?? 'N/A' }}</strong>
    </div>

    <div class="student-detail-item student-detail-span-full">
        <span class="student-detail-label">Contact Number</span>
        <strong>{{ $student->contactno }}</strong>
    </div>
</div>
