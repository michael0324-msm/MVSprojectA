@extends('layout.format')

@section('Title')
    About Us
@endsection

@section('PageKicker', 'Project Story')
@section('PageHeading', 'About This System')
@section('PageCopy', 'A Laravel-based academic management platform redesigned around a brighter, cleaner interface with the same underlying workflows.')

@section('PageStyles')
    <style>
        .about-page {
            display: grid;
            gap: 1.5rem;
        }

        .about-hero {
            position: relative;
            overflow: hidden;
            padding: 2rem;
            border: 1px solid var(--border-soft);
            border-radius: 24px;
            background:
                radial-gradient(circle at top right, rgba(242, 140, 40, 0.18), transparent 30%),
                linear-gradient(145deg, rgba(255, 251, 246, 0.98), rgba(255, 238, 217, 0.96));
            box-shadow: var(--shadow-soft);
        }

        .about-hero::after {
            content: "";
            position: absolute;
            inset: auto -60px -60px auto;
            width: 180px;
            height: 180px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(242, 140, 40, 0.18), transparent 70%);
            pointer-events: none;
        }

        .about-eyebrow {
            margin: 0 0 0.75rem;
            color: var(--brand-strong);
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.18em;
            text-transform: uppercase;
        }

        .about-hero h2 {
            margin: 0 0 0.9rem;
            font-size: clamp(2rem, 4vw, 3rem);
            line-height: 1.05;
            color: var(--bg-dark);
        }

        .about-copy {
            max-width: 760px;
            margin: 0;
            color: var(--text-secondary);
            font-size: 1rem;
            line-height: 1.75;
        }

        .about-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1.5rem;
        }

        .about-card {
            padding: 1.5rem;
            border: 1px solid var(--border-soft);
            border-radius: 22px;
            background:
                linear-gradient(180deg, rgba(255, 251, 246, 0.98), rgba(255, 240, 222, 0.94));
            box-shadow: var(--shadow-soft);
        }

        .about-card h3 {
            margin: 0 0 0.75rem;
            color: var(--brand-strong);
            font-size: 1.05rem;
        }

        .about-card p,
        .about-card li {
            color: var(--text-secondary);
            line-height: 1.7;
        }

        .about-card ul {
            margin: 0;
            padding-left: 1.1rem;
        }

        .about-stack {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            margin-top: 1rem;
        }

        .about-pill {
            padding: 0.55rem 0.9rem;
            border: 1px solid var(--border-soft);
            border-radius: 999px;
            background: rgba(242, 140, 40, 0.1);
            color: var(--text-main);
            font-size: 0.88rem;
            font-weight: 600;
        }

        .about-wide {
            grid-column: 1 / -1;
        }

        @media (max-width: 768px) {
            .about-grid {
                grid-template-columns: 1fr;
            }

            .about-hero,
            .about-card {
                padding: 1.25rem;
            }
        }
    </style>
@endsection

@section('Content')
    <div class="about-page">
        <section class="about-hero">
            <p class="about-eyebrow">Project Overview</p>
            <h2>Student Information Management System</h2>
            <p class="about-copy">
                This project is a Laravel-based management system built to organize student, teacher, degree, and account records
                in one secured platform. It combines role-based access, session-based authentication, CRUD operations, AJAX workflows,
                and export features for day-to-day academic record handling.
            </p>
        </section>

        <section class="about-grid">
            <article class="about-card">
                <h3>Purpose</h3>
                <p>
                    The system centralizes academic information management so administrators can maintain records efficiently,
                    teachers can access their assigned data, and students can view their own profile through a role-specific dashboard.
                </p>
            </article>

            <article class="about-card">
                <h3>Core Modules</h3>
                <ul>
                    <li>Student management with profile details and photo support</li>
                    <li>Teacher account management with role-based access</li>
                    <li>Degree record maintenance and listing</li>
                    <li>Admin account overview with live table refresh</li>
                </ul>
            </article>

            <article class="about-card about-wide">
                <h3>Implemented Features</h3>
                <ul>
                    <li>Login, logout, and password change flow for first-time users</li>
                    <li>Role-based dashboards for admin, teacher, and student users</li>
                    <li>AJAX-driven create, update, and delete actions using jQuery</li>
                    <li>PDF and Excel report generation for students, teachers, degrees, and full system reports</li>
                    <li>Middleware protection for authenticated and restricted routes</li>
                </ul>
            </article>

            <article class="about-card about-wide">
                <h3>Technology Stack</h3>
                <p>
                    The project uses Laravel, Blade templates, Bootstrap, jQuery, DomPDF, and Laravel Excel to deliver a structured
                    admin workflow and export-ready reporting.
                </p>
                <div class="about-stack">
                    <span class="about-pill">Laravel</span>
                    <span class="about-pill">Blade</span>
                    <span class="about-pill">Bootstrap</span>
                    <span class="about-pill">jQuery</span>
                    <span class="about-pill">DomPDF</span>
                    <span class="about-pill">Laravel Excel</span>
                </div>
            </article>
        </section>
    </div>
@endsection
