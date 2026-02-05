<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Management System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/simpledotcss/simple.min.css">
    <style>
        body { max-width: 1000px; margin: 0 auto; }
        .actions { display: flex; gap: 0.5rem; }
        .actions form { display: inline; }
        table { width: 100%; }
        .status { background: #ecfdf3; border: 1px solid #b7f5c0; padding: 0.5rem 0.75rem; }
        .error { color: #b91c1c; }
        header nav { display: flex; gap: 1rem; align-items: center; }
        header nav form { margin: 0; }
    </style>
</head>
<body>
<header>
    <h1>School Management System</h1>
    <nav>
        <a href="{{ route('students.index') }}">Students</a>
        <a href="{{ route('teachers.index') }}">Teachers</a>
        @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Logout</button>
            </form>
        @endauth
    </nav>
</header>

<main>
    @if(session('status'))
        <p class="status">{{ session('status') }}</p>
    @endif

    @yield('content')
</main>
</body>
</html>
