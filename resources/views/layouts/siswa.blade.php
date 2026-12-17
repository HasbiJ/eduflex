<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'EduFlex Siswa')</title>
    <link rel="stylesheet" href="{{ asset('css/siswa.css') }}">
</head>
<body>
    <nav class="navbar">
        <a href="{{ route('siswa.dashboard') }}" class="brand">EduFlex</a>

        <div class="nav-links">
            <a href="{{ route('siswa.dashboard') }}" class="{{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}">Home</a>
            <a href="{{ route('siswa.subjects.index') }}" class="{{ request()->routeIs('siswa.subjects.*') ? 'active' : '' }}">Subjects</a>
            <a href="{{ route('siswa.submissions.index') }}" class="{{ request()->routeIs('siswa.submissions.*') ? 'active' : '' }}">Tasks</a>
            <a href="{{ route('siswa.videos.index') }}" class="{{ request()->routeIs('siswa.videos.*') ? 'active' : '' }}">Learning Video</a>
        </div>

        <div class="nav-user">
            <a href="{{ route('siswa.profile.index') }}" class="profile-link">
                @if(Auth::user()->student && Auth::user()->student->avatar)
                    <img src="{{ asset('storage/' . Auth::user()->student->avatar) }}" alt="Avatar" class="avatar-circle">
                @else
                    <div class="avatar-circle">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                @endif
                <span>{{ Auth::user()->name }}</span>
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-secondary btn-sm">Logout</button>
            </form>
        </div>
    </nav>

    <main class="container">
        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert-error">
                <ul style="margin-left: 18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="footer">
        &copy; {{ date('Y') }} EduFlex - Portal Pembelajaran Siswa
    </footer>
</body>
</html>