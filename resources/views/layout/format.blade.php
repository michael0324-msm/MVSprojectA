<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('Title', 'My Website')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/layout.css') }}" rel="stylesheet">
    @yield('PageStyles')
</head>
@php
    $role = session('logged_role');
    $homeRoute = match ($role) {
        'admin' => route('admin.dashboard'),
        'teacher' => route('teacher.dashboard'),
        'student' => route('student.dashboard'),
        default => route('login'),
    };
@endphp
<body class="@yield('BodyClass')">
    <div class="site-shell">
        @section('Header')
            <nav class="navbar navbar-expand-lg">
                <div class="container">
                    <a class="navbar-brand" href="{{ $homeRoute }}">Student Information Management</a>

                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="navbarNav">
                        @if ($role)
                            <div class="site-user-chip me-lg-3">
                                <i class="bi bi-person-circle"></i>
                                <span>{{ session('logged_user') }} · {{ ucfirst($role) }}</span>
                            </div>
                        @endif

                        <ul class="navbar-nav ms-auto">
                            @if($role == 'admin')
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('student.*') ? 'active' : '' }}" href="{{ route('student.index') }}">Student</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('teacher.*') ? 'active' : '' }}" href="{{ route('teacher.index') }}">Teacher</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('degree.*') ? 'active' : '' }}" href="{{ route('degree.index') }}">Degree</a>
                                </li>
                            @endif

                            @if($role == 'teacher')
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}" href="{{ route('teacher.dashboard') }}">Teacher Dashboard</a>
                                </li>
                            @endif

                            @if($role == 'student')
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}" href="{{ route('student.dashboard') }}">Student Dashboard</a>
                                </li>
                            @endif

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('aboutUs') ? 'active' : '' }}" href="{{ route('aboutUs') }}">About Us</a>
                            </li>

                            @if ($role)
                                <li class="nav-item">
                                    <form action="{{ route('logout') }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to log out?');">
                                        @csrf
                                        <button type="submit" class="nav-link nav-logout btn btn-link border-0">Logout</button>
                                    </form>
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>
            </nav>
        @show

        <main class="page-frame">
            <section class="page-hero">
                <div>
                    <span class="page-kicker">@yield('PageKicker', 'Campus Workspace')</span>
                    <h1 class="page-title">@yield('PageHeading', trim($__env->yieldContent('Title')))</h1>
                    <p class="page-copy">@yield('PageCopy', 'Manage records, reports, and account flows through a refreshed academic workspace.')</p>
                </div>
                @yield('PageHeroActions')
            </section>

            <div class="page-panel">
                <div class="page-panel-body">
                    @yield('Content')
                </div>
            </div>
        </main>

        @section('Footer')
            <footer class="text-center">
                <small>&copy; 2026 Student and Degree Management.</small>
            </footer>
        @show

        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="{{ asset('js/app.js') }}"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    </div>
</body>
</html>
