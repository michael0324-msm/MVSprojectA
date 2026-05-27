@php
    $studentProfile = $account->students->first();
    $fullName = $studentProfile
        ? trim($studentProfile->fname . ' ' . ($studentProfile->mname ? $studentProfile->mname . ' ' : '') . $studentProfile->lname)
        : $account->username;
@endphp

<div class="account-details-grid">
    <div class="account-detail-item account-detail-item-wide">
        <span class="account-detail-label">Full Name</span>
        <strong class="account-detail-value">{{ $fullName }}</strong>
    </div>
    <div class="account-detail-item">
        <span class="account-detail-label">Username</span>
        <strong class="account-detail-value">{{ $account->username }}</strong>
    </div>
    <div class="account-detail-item account-detail-item-wide">
        <span class="account-detail-label">Email</span>
        <strong class="account-detail-value">{{ $account->email }}</strong>
    </div>
    <div class="account-detail-item">
        <span class="account-detail-label">Role</span>
        <strong class="account-detail-value">{{ ucfirst($account->role) }}</strong>
    </div>

    @if ($studentProfile)
        <div class="account-detail-item">
            <span class="account-detail-label">First Name</span>
            <strong class="account-detail-value">{{ $studentProfile->fname }}</strong>
        </div>
        <div class="account-detail-item">
            <span class="account-detail-label">Middle Name</span>
            <strong class="account-detail-value">{{ $studentProfile->mname ?: 'N/A' }}</strong>
        </div>
        <div class="account-detail-item">
            <span class="account-detail-label">Last Name</span>
            <strong class="account-detail-value">{{ $studentProfile->lname }}</strong>
        </div>
        <div class="account-detail-item account-detail-item-wide">
            <span class="account-detail-label">Degree</span>
            <strong class="account-detail-value">{{ $studentProfile->degree?->degree_title ?? 'Not assigned' }}</strong>
        </div>
        <div class="account-detail-item account-detail-item-wide">
            <span class="account-detail-label">Contact Number</span>
            <strong class="account-detail-value">{{ $studentProfile->contactno }}</strong>
        </div>
    @endif
</div>
