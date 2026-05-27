<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Student Portal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            color-scheme: light;
            --bg: #fff7f0;
            --panel: rgba(255, 251, 246, 0.92);
            --panel-strong: rgba(255, 243, 228, 0.98);
            --dark: #3a2418;
            --accent: #f28c28;
            --accent-strong: #d96b06;
            --accent-soft: #ffd7af;
            --text: #2d1b12;
            --muted: #7b5d4d;
            --border: rgba(184, 113, 40, 0.16);
            --shadow: 0 30px 70px rgba(146, 98, 53, 0.16);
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
                radial-gradient(circle at top left, rgba(242, 140, 40, 0.2), transparent 30%),
                radial-gradient(circle at bottom right, rgba(255, 211, 168, 0.5), transparent 34%),
                linear-gradient(180deg, #fff7f0 0%, #fff1e5 100%);
        }

        .shell {
            width: min(1040px, 100%);
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            border-radius: 32px;
            overflow: hidden;
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
            background: var(--panel);
        }

        .story {
            padding: 3rem;
            background:
                radial-gradient(circle at top right, rgba(255, 215, 175, 0.85), transparent 26%),
                linear-gradient(180deg, rgba(255, 248, 239, 0.96), rgba(255, 236, 211, 0.98));
            position: relative;
        }

        .story::after {
            content: "";
            position: absolute;
            inset: auto 2rem 2rem auto;
            width: 140px;
            height: 140px;
            border-radius: 28px;
            background: linear-gradient(135deg, rgba(242, 140, 40, 0.28), rgba(58, 36, 24, 0.9));
            transform: rotate(14deg);
            opacity: 0.9;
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
            margin: 1rem 0 0.85rem;
            font-size: clamp(2.6rem, 5vw, 4.5rem);
            line-height: 0.95;
            letter-spacing: -0.06em;
            color: var(--dark);
        }

        .story p {
            max-width: 420px;
            margin: 0;
            color: var(--muted);
            line-height: 1.8;
            font-size: 1rem;
        }

        .metrics {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1rem;
            margin-top: 2rem;
            max-width: 520px;
        }

        .metric {
            padding: 1rem;
            border-radius: 20px;
            background: rgba(255, 252, 248, 0.7);
            border: 1px solid rgba(184, 113, 40, 0.12);
        }

        .metric strong {
            display: block;
            font-size: 1.4rem;
            color: var(--dark);
        }

        .metric span {
            color: var(--muted);
            font-size: 0.88rem;
        }

        .card {
            padding: 2.4rem;
            background: var(--panel-strong);
        }

        .card h2 {
            margin: 0;
            font-size: 1.75rem;
            color: var(--dark);
        }

        .card-copy {
            margin: 0.55rem 0 1.8rem;
            color: var(--muted);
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

        .login-btn {
            width: 100%;
            margin-top: 0.5rem;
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

        .bottom-note {
            margin-top: 1.1rem;
            color: var(--muted);
            font-size: 0.9rem;
        }

        @media (max-width: 900px) {
            .shell {
                grid-template-columns: 1fr;
            }

            .story,
            .card {
                padding: 1.5rem;
            }

            .metrics {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <main class="shell">
        <section class="story">
            <span class="eyebrow">Academic Console</span>
            <h1>Warm, clean control over campus records.</h1>
            <p>Sign in to manage students, teachers, degree programs, exports, and account workflows from one streamlined workspace.</p>

            <div class="metrics">
                <div class="metric">
                    <strong>3</strong>
                    <span>Role dashboards</span>
                </div>
                <div class="metric">
                    <strong>PDF</strong>
                    <span>Report exports</span>
                </div>
                <div class="metric">
                    <strong>Live</strong>
                    <span>Admin updates</span>
                </div>
            </div>
        </section>

        <section class="card">
            <h2>User Login</h2>
            <p class="card-copy">Enter your account credentials to continue.</p>

            @if (session('message'))
                <div class="alert">{{ session('message') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('login.authenticate') }}" method="POST">
                @csrf
                <div class="field">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="{{ old('username') }}" autocomplete="username" required>
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" autocomplete="current-password" required>
                </div>

                <button type="submit" class="login-btn">Login to Dashboard</button>
            </form>

            <p class="bottom-note">Use the account provided by your administrator.</p>
        </section>
    </main>
</body>
</html>
