<div class="student-table-wrap table-responsive">
    <table class="student-table">
        <thead>
            <tr>
                <th>Full Name</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($accounts as $account)
                @php
                    $profile = $account->students->first() ?: $account->teachers->first();
                    $fullName = $profile
                        ? $profile->fname . ' ' . ($profile->mname ? $profile->mname . ' ' : '') . $profile->lname
                        : $account->username;
                @endphp
                <tr>
                    <td class="student-name">{{ $fullName }}</td>
                    <td class="student-name">{{ $account->username }}</td>
                    <td>{{ $account->email }}</td>
                    <td>{{ ucfirst($account->role) }}</td>
                    <td>
                        <div class="d-flex gap-2 align-items-center">
                            @if ($account->students->first())
                                <button
                                    type="button"
                                    class="btn btn-outline-info btn-sm view-student-btn"
                                    data-id="{{ $account->students->first()->id }}"
                                    title="View student"
                                >
                                    <i class="bi bi-eye-fill"></i>
                                </button>
                            @endif
                            <a href="{{ route('accounts.edit', $account->id) }}"
                                class="btn btn-outline-info btn-sm"
                                title="Edit account">
                                <i class="bi bi-pencil-fill"></i>
                            </a>
                            <button onclick="deleteAccount({{ $account->id }})" type="button" class="btn btn-outline-danger btn-sm" title="Delete account">
                                <i class="bi bi-trash-fill"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="student-empty">There are no user accounts in the data source.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div id="message" class="message"></div>
</div>

<div class="student-pagination">
    {{ $accounts->links() }}
</div>
