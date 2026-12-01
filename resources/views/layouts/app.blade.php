<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SchoolGrade') · SchoolGrade</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pagination.css') }}">
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body>
<div class="shell" id="appShell">
    <button class="sidebar-backdrop" type="button" aria-label="Close navigation menu" data-sidebar-backdrop hidden></button>
    <aside class="sidebar" id="primarySidebar" aria-label="Main navigation">
        <a class="brand" href="{{ route('dashboard') }}">
            <span class="brand-mark">S</span>
            <span>SchoolGrade<small>ASSESSMENT & GRADING</small></span>
        </a>
        <div class="nav-label">GRADING WORKSPACE</div>
        <nav>
            <a href="{{ route('dashboard') }}" @class(['active' => request()->routeIs('dashboard')]) aria-current="{{ request()->routeIs('dashboard') ? 'page' : 'false' }}">◫ <span>Overview</span></a>
            @can('manage-school')
                <a href="{{ route('students.index') }}" @class(['active' => request()->routeIs('students.*')])>♙ <span>Students</span></a>
                <a href="{{ route('subjects.index') }}" @class(['active' => request()->routeIs('subjects.*')])>▤ <span>Subjects</span></a>
                <a href="{{ route('users.index') }}" @class(['active' => request()->routeIs('users.*')])>♧ <span>Users and Profile</span></a>
                <a href="{{ route('assignments.index') }}" @class(['active' => request()->routeIs('assignments.*')])>⌁ <span>Teaching assignments</span></a>
            @endcan
            <a href="{{ route('classes.index') }}" @class(['active' => request()->routeIs('classes.*')])>▦ <span>Class sections</span></a>
            <a href="{{ route('assessments.index') }}" @class(['active' => request()->routeIs('assessments.*')])>✓ <span>Assessments & grades</span></a>
            <div class="nav-label">PERFORMANCE & RECORDS</div>
            <a href="{{ route('reports.students') }}" @class(['active' => request()->routeIs('reports.students')])>
                ◷ <span>Student Reports</span>
            </a>
            
            <a href="{{ route('reports.classes') }}" @class(['active' => request()->routeIs('reports.classes')])>
                ▤ <span>Class Reports</span>
            </a>
            @can('manage-school')
                <a href="{{ route('audit.index') }}" @class(['active' => request()->routeIs('audit.*')])>☷ <span>Audit trail</span></a>
            @endcan
        </nav>
        <div class="sidebar-bottom">
            <a class="profile-shortcut" href="{{ route('profile.edit') }}" aria-label="Open your profile">
                <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div class="user-meta"><strong>{{ auth()->user()->name }}</strong><small>{{ ucfirst(auth()->user()->role) }}</small></div>
            </a>
            <form method="post" action="{{ route('logout') }}">
                @csrf
                <button class="icon-button" type="submit" aria-label="Sign out" title="Sign out">↗</button>
            </form>
        </div>
    </aside>
    <main class="main" id="mainContent">
        <header class="topbar">
            <div class="topbar-title">
                <button class="sidebar-toggle" type="button" data-sidebar-toggle aria-controls="primarySidebar" aria-expanded="true" aria-label="Hide sidebar" title="Show or hide sidebar"><span aria-hidden="true">☰</span></button>
                <div><div class="eyebrow">ASSESSMENT & GRADING</div><h1>@yield('heading', 'Overview')</h1></div>
            </div>
            <div class="top-actions">
                <span class="term-badge">ACADEMIC RECORDS</span>
                <span class="avatar avatar-small" aria-label="Signed in as {{ auth()->user()->name }}">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                <form method="post" action="{{ route('logout') }}" class="top-logout-form">
                    @csrf
                    <button class="button secondary signout-button" type="submit"><span aria-hidden="true">↗</span> Sign out</button>
                </form>
            </div>
        </header>
        <section class="content" id="pageContent">
            @if (session('success'))
                <div class="alert success" role="status">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert error" role="alert">{{ $errors->first() }}</div>
            @endif
            @if (session('error'))
                <div class="alert error" role="alert">{{ session('error') }}</div>
            @endif
            @yield('content')
        </section>
    </main>
</div>
</body>
</html>
