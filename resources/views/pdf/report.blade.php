<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #111827;
        }

        h1, h2 {
            margin-bottom: 8px;
        }

        p {
            margin-top: 0;
            margin-bottom: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
        }

        th, td {
            border: 1px solid #d1d5db;
            padding: 6px 8px;
            text-align: left;
        }

        th {
            background: #f3f4f6;
        }
    </style>
</head>
<body>
    <h1>{{ $title }}</h1>
    <p>Generated on: {{ $date }}</p>

    @if (in_array($reportType, ['student', 'system']))
        <h2>Students</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Degree</th>
                    <th>Contact Number</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                @forelse (($students ?? collect()) as $student)
                    <tr>
                        <td>{{ $student->id }}</td>
                        <td>{{ trim($student->fname . ' ' . ($student->mname ? $student->mname . ' ' : '') . $student->lname) }}</td>
                        <td>{{ $student->degree?->degree_title ?? 'N/A' }}</td>
                        <td>{{ $student->contactno }}</td>
                        <td>{{ $student->userAccount?->email ?? 'N/A' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">No student records found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    @endif

    @if (in_array($reportType, ['teacher', 'system']))
        <h2>Teachers</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Contact Number</th>
                    <th>Username</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                @forelse (($teachers ?? collect()) as $teacher)
                    <tr>
                        <td>{{ $teacher->id }}</td>
                        <td>{{ trim($teacher->fname . ' ' . ($teacher->mname ? $teacher->mname . ' ' : '') . $teacher->lname) }}</td>
                        <td>{{ $teacher->contactno }}</td>
                        <td>{{ $teacher->userAccount?->username ?? 'N/A' }}</td>
                        <td>{{ $teacher->userAccount?->email ?? 'N/A' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">No teacher records found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    @endif

    @if (in_array($reportType, ['degree', 'system']))
        <h2>Degrees</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Degree Title</th>
                </tr>
            </thead>
            <tbody>
                @forelse (($degrees ?? collect()) as $degree)
                    <tr>
                        <td>{{ $degree->id }}</td>
                        <td>{{ $degree->degree_title }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2">No degree records found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    @endif
</body>
</html>
