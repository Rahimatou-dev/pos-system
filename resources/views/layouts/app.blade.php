<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'POS System') }}</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    @stack('styles')

<style>
    body.dark-mode {
        background-color: #121212;
        color: #ffffff;
    }

    body.dark-mode .card,
    body.dark-mode .table,
    body.dark-mode .navbar,
    body.dark-mode .form-control {
        background-color: #1e1e1e !important;
        color: #ffffff !important;
        border-color: #333 !important;
    }

    body.dark-mode .table thead {
        background-color: #2a2a2a !important;
    }

    body.dark-mode .btn-primary {
        background-color: #0d6efd;
    }
</style>

</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <i class="bi bi-shop"></i> RAHIMA'S SHOP
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                
            <ul class="navbar-nav me-auto">
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" 
           href="{{ route('dashboard') }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('pos.*') ? 'active' : '' }}" 
           href="{{ route('pos.index') }}">
            <i class="bi bi-cart-check"></i> POS
        </a>
    </li>
    
    @if(auth()->user()->isAdmin())
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" 
               href="{{ route('products.index') }}">
                <i class="bi bi-box-seam"></i> Products
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" 
               href="{{ route('categories.index') }}">
                <i class="bi bi-tags"></i> Categories
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" 
               href="{{ route('users.index') }}">
                <i class="bi bi-people"></i> Users
            </a>
        </li>

<li class="nav-item">
        <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" 
           href="{{ route('reports.index') }}">
            <i class="bi bi-graph-up"></i> Reports
        </a>
    </li>

    @endif
    
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('sales.*') ? 'active' : '' }}" 
           href="{{ route('sales.index') }}">
            <i class="bi bi-clock-history"></i> Sales History
        </a>
    </li>
</ul>
<ul class="navbar-nav">
    <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
            <i class="bi bi-person-circle"></i> {{ Auth::user()->name }}
            @if(auth()->user()->isAdmin())
                <span class="badge bg-danger ms-1">Admin</span>
            @else
                <span class="badge bg-info ms-1">Cashier</span>
            @endif
        </a>
        <ul class="dropdown-menu dropdown-menu-end">
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
                 <button id="themeToggle" class="btn btn-outline-light ms-3">
                                 🌙 Dark Mode
                                 </button>
            </li>
        </ul>
    </li>
</ul>
            </div>
        </div>
    </nav>


    <!-- Main Content -->
    <main class="py-4">
        <div class="container-fluid">
            <!-- Alert Messages -->
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')

<script>
    const toggleBtn = document.getElementById('themeToggle');
    const body = document.body;

    // Load saved theme
    if (localStorage.getItem('theme') === 'dark') {
        body.classList.add('dark-mode');
        toggleBtn.innerText = "☀️ Light Mode";
    }

    toggleBtn.addEventListener('click', function () {
        body.classList.toggle('dark-mode');

        if (body.classList.contains('dark-mode')) {
            localStorage.setItem('theme', 'dark');
            toggleBtn.innerText = "☀️ Light Mode";
        } else {
            localStorage.setItem('theme', 'light');
            toggleBtn.innerText = "🌙 Dark Mode";
        }
    });
</script>

</body>
</html>