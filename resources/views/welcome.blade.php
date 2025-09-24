<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Task Manager</title>

    <!-- Tailwind (via Vite) -->
    @vite('resources/css/app.css')

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>
<body class="bg-light text-dark">

    <!-- Navbar -->
    <nav class="bg-white shadow-sm navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="/">
                <i class="fa-solid fa-list-check me-1"></i> Task Manager
            </a>
            <div class="gap-2 ms-auto d-flex align-items-center">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-primary btn-sm">
                            <i class="fa-solid fa-gauge me-1"></i> Dashboard
                        </a>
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
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="py-5 text-center">
        <div class="container">
            <h1 class="mb-3 display-5 fw-bold text-primary">Welcome to Task Manager</h1>
            <p class="lead text-secondary">
                A simple yet powerful Laravel application where you can register, log in, and manage your tasks.<br>
                Create, view, update, and delete your own tasks securely with an easy-to-use interface.
            </p>
            @auth
                <a href="{{ url('/dashboard') }}" class="mt-3 btn btn-lg btn-primary">
                    <i class="fa-solid fa-gauge me-1"></i> Go to Dashboard
                </a>
            @else
                <a href="{{ route('register') }}" class="mt-3 btn btn-lg btn-primary">
                    <i class="fa-solid fa-user-plus me-1"></i> Get Started
                </a>
            @endauth
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="text-center row">
                <div class="mb-4 col-md-4">
                    <div class="p-4 border shadow-sm rounded-3 h-100">
                        <i class="mb-3 fa-solid fa-user-shield fa-2x text-primary"></i>
                        <h5 class="fw-bold">Authentication</h5>
                        <p class="text-muted small">
                            Secure user registration & login using Laravel Breeze / Sanctum.
                        </p>
                    </div>
                </div>
                <div class="mb-4 col-md-4">
                    <div class="p-4 border shadow-sm rounded-3 h-100">
                        <i class="mb-3 fa-solid fa-tasks fa-2x text-success"></i>
                        <h5 class="fw-bold">Task Management</h5>
                        <p class="text-muted small">
                            Create, view, update & delete your own tasks with title, description & status.
                        </p>
                    </div>
                </div>
                <div class="mb-4 col-md-4">
                    <div class="p-4 border shadow-sm rounded-3 h-100">
                        <i class="mb-3 fa-solid fa-lock fa-2x text-danger"></i>
                        <h5 class="fw-bold">Data Security</h5>
                        <p class="text-muted small">
                            Each user can access only their own tasks to keep data safe.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-4 text-center bg-light text-muted">
        © {{ date('Y') }} Task Manager. All rights reserved.
    </footer>

    <!-- Bootstrap JS (optional) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
