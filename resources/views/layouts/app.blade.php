<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'LINGUA English Club')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
@auth
<div class="app-shell">
    <aside class="sidebar">
        <a class="brand" href="{{ route('dashboard') }}"><span class="brand-mark">L</span><span>LINGUA<small>ENGLISH CLUB</small></span></a>
        <div class="nav-label">MENU UTAMA</div>
        <nav>
            <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">▦ <span>Dashboard</span></a>
            @if(auth()->user()->role === 'siswa')
                <a class="{{ request()->routeIs('student.materials*') ? 'active' : '' }}" href="{{ route('student.materials') }}">▤ <span>Materi</span></a>
                <a class="{{ request()->routeIs('student.quizzes*') ? 'active' : '' }}" href="{{ route('student.quizzes') }}">✓ <span>Quiz</span></a>
                <a class="{{ request()->routeIs('student.results') ? 'active' : '' }}" href="{{ route('student.results') }}">▥ <span>Nilai Saya</span></a>
                <a class="{{ request()->routeIs('student.announcements') ? 'active' : '' }}" href="{{ route('student.announcements') }}">◉ <span>Pengumuman</span></a>
                <a class="{{ request()->routeIs('student.feedback') ? 'active' : '' }}" href="{{ route('student.feedback') }}">✉ <span>Feedback Guru</span></a>
                <a class="{{ request()->routeIs('student.achievements') ? 'active' : '' }}" href="{{ route('student.achievements') }}">★ <span>Prestasi</span></a>
            @else
                <div class="nav-label nav-gap">PENGELOLAAN GURU</div>
                <a class="{{ request()->routeIs('teacher.results') ? 'active' : '' }}" href="{{ route('teacher.results') }}">▥ <span>Nilai Quiz</span></a>
                <a class="{{ request()->routeIs('teacher.progress') ? 'active' : '' }}" href="{{ route('teacher.progress') }}">◷ <span>Progress Siswa</span></a>
                <a class="{{ request()->routeIs('teacher.materials') ? 'active' : '' }}" href="{{ route('teacher.materials') }}">▤ <span>Kelola Materi</span></a>
                <a class="{{ request()->routeIs('teacher.quizzes') ? 'active' : '' }}" href="{{ route('teacher.quizzes') }}">✓ <span>Kelola Quiz</span></a>
                <a class="{{ request()->routeIs('teacher.feedback') ? 'active' : '' }}" href="{{ route('teacher.feedback') }}">✉ <span>Feedback Siswa</span></a>
                <a class="{{ request()->routeIs('teacher.admin') ? 'active' : '' }}" href="{{ route('teacher.admin') }}">⚙ <span>Admin Panel</span></a>
            @endif
        </nav>
        <div class="sidebar-bottom"><div class="avatar">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</div><div class="user-info"><b>{{ auth()->user()->name }}</b><small>{{ strtoupper(auth()->user()->role) }}</small></div><form method="POST" action="{{ route('logout') }}">@csrf<button class="logout" type="submit" title="Keluar">↗</button></form></div>
    </aside>
    <main class="main-area">
        <header class="topbar"><div><span class="eyebrow">LINGUA ENGLISH CLUB</span><h1>@yield('heading','Dashboard')</h1></div><div class="top-user"><span class="online-dot"></span>{{ auth()->user()->name }}</div></header>
        <div class="content">
            @if(session('success'))<div class="alert success">{{ session('success') }}</div>@endif
            @if($errors->any())<div class="alert error">{{ $errors->first() }}</div>@endif
            @yield('content')
        </div>
    </main>
</div>
@else
    @yield('guest-content')
@endauth
</body></html>
