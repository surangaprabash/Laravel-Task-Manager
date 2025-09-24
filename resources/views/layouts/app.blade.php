<!doctype html>
<html lang="{{ str_replace('_','-',app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>{{ config('app.name', 'Task Manager') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; }
        .navbar-brand { font-weight: 600; }
        .card-hover:hover { transform: translateY(-5px); transition: 0.3s; }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="mb-4 bg-white shadow-sm navbar navbar-expand-lg">
    <div class="container">
        <a href="{{ url('/') }}" class="navbar-brand text-primary">
            <i class="fa-solid fa-list-check me-1"></i> Task Manager
        </a>
        <div class="gap-2 ms-auto d-flex">
            @auth
                <span class="align-self-center me-2">Hi, {{ Auth::user()->name }}</span>
                @if (Route::has('dashboard') && !request()->routeIs('dashboard'))
                    <a href="{{ url('/dashboard') }}" class="btn btn-primary btn-sm">
                        <i class="fa-solid fa-gauge me-1"></i> Dashboard
                    </a>
                @elseif (Route::has('dashboard') && request()->routeIs('dashboard'))
                    <a href="{{ url('/tasks') }}" class="btn btn-primary btn-sm">
                         <i class="fa-solid fa-list-check me-1"></i>All Tasks
                    </a>
                
                @endif

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">
                    <i class="fa-solid fa-right-to-bracket me-1"></i> Log in
                </a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">
                        <i class="fa-solid fa-user-plus me-1"></i> Register
                    </a>
                @endif
            @endauth
        </div>
    </div>
</nav>

<main class="py-4">
    <div class="container">
        @if(session('success'))
            <div class="alert alert-success rounded-3">
                {{ session('success') }}
            </div>
        @endif
        @yield('content')
    </div>
</main>

<!-- Footer -->
<footer class="py-4 mt-5 text-center bg-white shadow-sm text-muted">
    © {{ date('Y') }} Task Manager. All rights reserved.
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
