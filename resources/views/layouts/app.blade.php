<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title', 'LuxaStay - Luxury Hotel Management')</title>

        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Font Awesome Icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        
        <style>
            :root {
                --primary-color: #0F172A;
                --secondary-color: #D4AF37;
                --background-color: #F8FAFC;
                --accent-color: #2563EB;
            }

            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background-color: var(--background-color);
            }

            .navbar {
                background-color: var(--primary-color);
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            }

            .navbar-brand {
                font-weight: bold;
                font-size: 1.5rem;
                color: var(--secondary-color) !important;
            }

            .nav-link {
                color: #fff !important;
                margin: 0 10px;
                transition: color 0.3s ease;
            }

            .nav-link:hover {
                color: var(--secondary-color) !important;
            }

            .hero-section {
                background: linear-gradient(rgba(15, 23, 42, 0.8), rgba(15, 23, 42, 0.8)), 
                            url('https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=1200') center/cover;
                color: white;
                padding: 100px 0;
                text-align: center;
                min-height: 500px;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .btn-primary {
                background-color: var(--secondary-color);
                border-color: var(--secondary-color);
                color: var(--primary-color);
            }

            .btn-primary:hover {
                background-color: #c49c1e;
                border-color: #c49c1e;
            }

            .room-card {
                border: none;
                border-radius: 10px;
                overflow: hidden;
                box-shadow: 0 5px 15px rgba(0,0,0,0.1);
                transition: transform 0.3s ease, box-shadow 0.3s ease;
                height: 100%;
            }

            .room-card:hover {
                transform: translateY(-10px);
                box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            }

            .room-card .card-title {
                color: var(--primary-color);
                font-weight: bold;
            }

            .price-badge {
                background-color: var(--secondary-color);
                color: var(--primary-color);
                padding: 5px 15px;
                border-radius: 20px;
                font-weight: bold;
            }

            .footer {
                background-color: var(--primary-color);
                color: white;
                padding: 50px 0 20px;
                margin-top: 50px;
            }

            .footer a {
                color: var(--secondary-color);
                text-decoration: none;
            }

            .footer a:hover {
                text-decoration: underline;
            }

            .admin-sidebar {
                background-color: var(--primary-color);
                min-height: 100vh;
                color: white;
            }

            .admin-sidebar .nav-link {
                color: #fff;
                margin: 5px 0;
                border-radius: 5px;
            }

            .admin-sidebar .nav-link.active {
                background-color: var(--secondary-color);
                color: var(--primary-color) !important;
            }

            .admin-sidebar .nav-link:hover {
                background-color: rgba(212, 175, 55, 0.3);
            }

            .admin-content {
                padding: 30px;
                background-color: var(--background-color);
            }

            .stat-card {
                background: white;
                padding: 20px;
                border-radius: 10px;
                box-shadow: 0 2px 10px rgba(0,0,0,0.05);
                text-align: center;
                border-top: 4px solid var(--secondary-color);
            }

            .stat-card h3 {
                color: var(--primary-color);
                font-weight: bold;
            }

            .stat-card .stat-number {
                font-size: 2rem;
                font-weight: bold;
                color: var(--secondary-color);
            }

            @media (max-width: 991px) {
                .navbar-brand {
                    font-size: 1.2rem;
                }
                .nav-link {
                    margin: 5px 0;
                }
            }
        </style>

        @yield('styles')
    </head>
    <body>
        @include('layouts.navbar')

        <main>
            @if ($errors->any())
                <div class="container mt-4">
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <h4 class="alert-heading">Error!</h4>
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                </div>
            @endif

            @if (session('success'))
                <div class="container mt-4">
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="container mt-4">
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>

        @include('layouts.footer')

        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        @yield('scripts')
    </body>
</html>
