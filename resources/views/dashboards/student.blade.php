<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #fff8f1;
            --panel: rgba(255, 251, 246, 0.94);
            --card: rgba(255, 245, 234, 0.96);
            --dark: #3a2418;
            --accent: #f28c28;
            --accent-strong: #d96b06;
            --text: #2d1b12;
            --muted: #7b5d4d;
            --border: rgba(184, 113, 40, 0.14);
            --shadow: 0 28px 64px rgba(146, 98, 53, 0.16);
            --success-bg: #eef9ef;
            --success-border: #b2ddb6;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            padding: 24px;
            font-family: "Outfit", sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at top left, rgba(242, 140, 40, 0.18), transparent 28%),
                radial-gradient(circle at bottom right, rgba(255, 211, 168, 0.42), transparent 34%),
                linear-gradient(180deg, #fff8f2 0%, #fff1e5 100%);
        }

        .dashboard {
            width: min(1160px, 100%);
            margin: 0 auto;
            padding: 2rem;
            border-radius: 32px;
            background: var(--panel);
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
        }

        .hero {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 1.5rem;
            flex-wrap: wrap;
            margin-bottom: 1.75rem;
        }

        .eyebrow {
            display: inline-flex;
            padding: 0.48rem 0.9rem;
            border-radius: 999px;
            background: rgba(242, 140, 40, 0.12);
            color: var(--accent-strong);
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        h1 {
            margin: 1rem 0 0.6rem;
            font-size: clamp(2.4rem, 5vw, 4rem);
            line-height: 0.95;
            letter-spacing: -0.06em;
            color: var(--dark);
        }

        .hero p {
            max-width: 620px;
            margin: 0;
            color: var(--muted);
            line-height: 1.7;
        }

        .hero-actions {
            display: flex;
            gap: 0.8rem;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.95rem 1.25rem;
            border-radius: 16px;
            text-decoration: none;
            font-weight: 800;
            font-family: inherit;
            cursor: pointer;
        }

        .btn-primary {
            border: 0;
            color: #fff8f1;
            background: linear-gradient(135deg, var(--accent-strong), var(--accent));
            box-shadow: 0 14px 26px rgba(217, 107, 6, 0.18);
        }

        .btn-secondary {
            color: var(--dark);
            background: rgba(255, 249, 241, 0.95);
            border: 1px solid var(--border);
        }

        .alert {
            margin-bottom: 1.25rem;
            padding: 0.95rem 1rem;
            border-radius: 16px;
            border: 1px solid var(--success-border);
            background: var(--success-bg);
            color: #2c6234;
            font-size: 0.96rem;
            font-weight: 600;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(12, minmax(0, 1fr));
            gap: 1.2rem;
        }

        .card {
            grid-column: span 6;
            padding: 1.5rem;
            border-radius: 24px;
            background: var(--card);
            border: 1px solid var(--border);
        }

        .card-wide {
            grid-column: span 12;
        }

        .card h2 {
            margin: 0 0 1rem;
            color: var(--dark);
            font-size: 1.05rem;
            letter-spacing: -0.02em;
        }

        .meta {
            display: grid;
            gap: 0.9rem;
        }

        .meta-row {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            padding-bottom: 0.8rem;
            border-bottom: 1px solid rgba(184, 113, 40, 0.1);
            flex-wrap: wrap;
        }

        .meta-row:last-child {
            padding-bottom: 0;
            border-bottom: 0;
        }

        .label {
            color: var(--muted);
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            font-weight: 800;
        }

        .value {
            font-weight: 700;
        }

        .empty {
            color: var(--muted);
            line-height: 1.7;
        }

        @media (max-width: 900px) {
            .card,
            .card-wide {
                grid-column: span 12;
            }
        }
    </style>
</head>
<body>
    <main class="dashboard">
        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <section class="hero">
            <div>
                <span class="eyebrow">Student Portal</span>
                <h1>Welcome, {{ $student?->fname ?? $user?->username ?? 'Student' }}</h1>
                <p>This dashboard brings together your account, student record, and degree details in one warm, simplified workspace.</p>
            </div>

            <div class="hero-actions">
                <a href="{{ route('password.change.form', ['user' => $user?->id]) }}" class="btn btn-primary">Change Password</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-secondary">Logout</button>
                </form>
            </div>
        </section>

        <section class="grid">
            <article class="card">
                <h2>Account Information</h2>
                <div class="meta">
                    <div class="meta-row"><span class="label">Username</span><span class="value">{{ $user?->username ?? 'N/A' }}</span></div>
                    <div class="meta-row"><span class="label">Email</span><span class="value">{{ $user?->email ?? 'N/A' }}</span></div>
                    <div class="meta-row"><span class="label">Role</span><span class="value">{{ ucfirst($user?->role ?? 'student') }}</span></div>
                    <div class="meta-row"><span class="label">Status</span><span class="value">{{ ($user?->is_active ?? 0) ? 'Active' : 'Inactive' }}</span></div>
                </div>
            </article>

            <article class="card">
                <h2>Student Profile</h2>
                @if ($student)
                    <div class="meta">
                        <div class="meta-row"><span class="label">Full Name</span><span class="value">{{ $student->fname }} {{ $student->mname }} {{ $student->lname }}</span></div>
                        <div class="meta-row"><span class="label">Contact Number</span><span class="value">{{ $student->contactno }}</span></div>
                        <div class="meta-row"><span class="label">Degree</span><span class="value">{{ $student->degree?->degree_title ?? 'Not assigned' }}</span></div>
                    </div>
                @else
                    <p class="empty">No linked student profile was found for this account yet.</p>
                @endif
            </article>

            <article class="card card-wide">
                <h2>Degree Information</h2>
                @if ($student && $student->degree)
                    <div class="meta">
                        <div class="meta-row"><span class="label">Degree Title</span><span class="value">{{ $student->degree->degree_title }}</span></div>
                    </div>
                @else
                    <p class="empty">No degree is assigned to this student account yet.</p>
                @endif
            </article>
        </section>
    </main>
</body>
</html>
