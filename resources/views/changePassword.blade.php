<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password | Student Portal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #fff8f1;
            --panel: rgba(255, 251, 246, 0.94);
            --dark: #3a2418;
            --accent: #f28c28;
            --accent-strong: #d96b06;
            --text: #2d1b12;
            --muted: #7b5d4d;
            --border: rgba(184, 113, 40, 0.16);
            --shadow: 0 28px 64px rgba(146, 98, 53, 0.16);
            --danger-bg: #fff0eb;
            --danger-border: #f2c1b2;
            --danger-text: #8d3f22;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            font-family: "Outfit", sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at top left, rgba(242, 140, 40, 0.2), transparent 28%),
                radial-gradient(circle at bottom right, rgba(255, 211, 168, 0.45), transparent 34%),
                linear-gradient(180deg, #fff8f2 0%, #fff1e5 100%);
        }

        .card {
            width: min(520px, 100%);
            padding: 2.2rem;
            border-radius: 30px;
            border: 1px solid var(--border);
            background: var(--panel);
            box-shadow: var(--shadow);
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
            margin: 1rem 0 0.5rem;
            font-size: clamp(2rem, 4vw, 3rem);
            line-height: 0.98;
            letter-spacing: -0.05em;
            color: var(--dark);
        }

        .copy {
            margin: 0 0 1.5rem;
            color: var(--muted);
            line-height: 1.7;
        }

        .alert {
            margin-bottom: 1rem;
            padding: 0.95rem 1rem;
            border-radius: 16px;
            border: 1px solid var(--danger-border);
            background: var(--danger-bg);
            color: var(--danger-text);
            font-size: 0.95rem;
        }

        .field {
            margin-bottom: 1rem;
        }

        label {
            display: block;
            margin-bottom: 0.55rem;
            color: #8a4b22;
            font-size: 0.8rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        input {
            width: 100%;
            padding: 1rem 1.05rem;
            border-radius: 16px;
            border: 1px solid var(--border);
            background: #fffdfa;
            color: var(--text);
            font: inherit;
        }

        input:focus {
            outline: none;
            border-color: rgba(242, 140, 40, 0.42);
            box-shadow: 0 0 0 0.22rem rgba(242, 140, 40, 0.12);
        }

        .submit-btn {
            width: 100%;
            border: 0;
            border-radius: 16px;
            padding: 1rem;
            background: linear-gradient(135deg, var(--accent-strong), var(--accent));
            color: #fff8f1;
            font: inherit;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 14px 26px rgba(217, 107, 6, 0.18);
        }
    </style>
</head>
<body>
    <main class="card">
        <span class="eyebrow">Security Step</span>
        <h1>Change Password</h1>
        <p class="copy">Update your current password before entering the dashboard.</p>

        @if (session('message'))
            <div class="alert">{{ session('message') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert">
                <ul style="margin: 0; padding-left: 1.2rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('password.change.update') }}" method="POST">
            @csrf

            <div class="field">
                <label for="current_password">Current Password</label>
                <input type="password" id="current_password" name="current_password" autocomplete="current-password" required>
            </div>

            <div class="field">
                <label for="new_password">New Password</label>
                <input type="password" id="new_password" name="new_password" autocomplete="new-password" required>
            </div>

            <div class="field">
                <label for="new_password_confirmation">Confirm New Password</label>
                <input type="password" id="new_password_confirmation" name="new_password_confirmation" autocomplete="new-password" required>
            </div>

            <button type="submit" class="submit-btn">Update Password</button>
        </form>
    </main>
</body>
</html>
