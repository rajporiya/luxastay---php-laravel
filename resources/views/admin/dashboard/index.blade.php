@extends('layouts.app')

@section('title', 'Admin Dashboard - LuxaStay')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Admin Sidebar -->
        <div class="col-md-2 admin-sidebar">
            <div class="p-3">
                <h5 class="text-white mb-4">
                    <i class="fas fa-tachometer-alt"></i> Admin Panel
                </h5>
                <nav class="nav flex-column">
                    <a class="nav-link @if (request()->routeIs('admin.dashboard')) active @endif" href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                    <a class="nav-link @if (request()->routeIs('admin.rooms.*')) active @endif" href="{{ route('admin.rooms.index') }}">
                        <i class="fas fa-bed"></i> Rooms
                    </a>
                    <a class="nav-link @if (request()->routeIs('admin.bookings.*')) active @endif" href="{{ route('admin.bookings.index') }}">
                        <i class="fas fa-calendar"></i> Bookings
                    </a>
                    <a class="nav-link @if (request()->routeIs('admin.users.*')) active @endif" href="{{ route('admin.users.index') }}">
                        <i class="fas fa-users"></i> Users
                    </a>
                    <a class="nav-link @if (request()->routeIs('admin.payments.*')) active @endif" href="{{ route('admin.payments.index') }}">
                        <i class="fas fa-credit-card"></i> Payments
                    </a>
                    <a class="nav-link @if (request()->routeIs('admin.reviews.*')) active @endif" href="{{ route('admin.reviews.index') }}">
                        <i class="fas fa-star"></i> Reviews
                    </a>
                    <a class="nav-link @if (request()->routeIs('admin.galleries.*')) active @endif" href="{{ route('admin.galleries.index') }}">
                        <i class="fas fa-images"></i> Gallery
                    </a>
                    <a class="nav-link @if (request()->routeIs('admin.amenities.*')) active @endif" href="{{ route('admin.amenities.index') }}">
                        <i class="fas fa-check-circle"></i> Amenities
                    </a>
                    <a class="nav-link @if (request()->routeIs('admin.staff.*')) active @endif" href="{{ route('admin.staff.index') }}">
                        <i class="fas fa-user-tie"></i> Staff
                    </a>
                    <a class="nav-link @if (request()->routeIs('admin.contacts.*')) active @endif" href="{{ route('admin.contacts.index') }}">
                        <i class="fas fa-envelope"></i> Contact Inquiries
                    </a>
                    <hr class="bg-secondary">
                    <a class="nav-link" href="{{ route('admin.reports.revenue') }}">
                        <i class="fas fa-chart-line"></i> Reports
                    </a>
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 admin-content">
            <!-- Stats Cards -->
            <div class="row mb-5">
                <div class="col-md-3 mb-4">
                    <div class="stat-card">
                        <i class="fas fa-door-open fa-2x mb-3" style="color: var(--secondary-color);"></i>
                        <h3>{{ $totalRooms }}</h3>
                        <p>Total Rooms</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="stat-card">
                        <i class="fas fa-check-circle fa-2x mb-3" style="color: #28a745;"></i>
                        <h3>{{ $availableRooms }}</h3>
                        <p>Available Rooms</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="stat-card">
                        <i class="fas fa-user-friends fa-2x mb-3" style="color: #007bff;"></i>
                        <h3>{{ $totalUsers }}</h3>
                        <p>Total Users</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="stat-card">
                        <i class="fas fa-dollar-sign fa-2x mb-3" style="color: #28a745;"></i>
                        <h3>${{ number_format($totalRevenue, 2) }}</h3>
                        <p>Total Revenue</p>
                    </div>
                </div>
            </div>

            <!-- Today's Statistics -->
            <div class="row mb-5">
                <div class="col-md-12">
                    <h4 class="mb-3">Today's Statistics</h4>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <h3 style="color: var(--secondary-color);">{{ $todayBookings }}</h3>
                            <p class="text-muted">New Bookings</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <h3 style="color: #28a745;">{{ $todayCheckIns }}</h3>
                            <p class="text-muted">Check-Ins</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <h3 style="color: #dc3545;">{{ $todayCheckOuts }}</h3>
                            <p class="text-muted">Check-Outs</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-header">
                            <h5>Revenue (Last 30 Days)</h5>
                        </div>
                        <div class="card-body">
                            <p class="text-muted text-center">Chart visualization would go here - Integrate Chart.js</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-header">
                            <h5>Occupancy Rate</h5>
                        </div>
                        <div class="card-body">
                            <p class="text-muted text-center">Chart visualization would go here - Integrate Chart.js</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
