@extends('layouts.app')

@section('title', 'Dashboard - LuxaStay')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <h1>Welcome, {{ auth()->user()->name }}!</h1>
            <p class="text-muted">Here's your dashboard overview</p>
        </div>
    </div>

    <div class="row">
        <!-- Stats Cards -->
        <div class="col-md-4 mb-4">
            <div class="stat-card">
                <h5>Total Bookings</h5>
                <div class="stat-number">{{ auth()->user()->bookings()->count() }}</div>
                <small class="text-muted">All time bookings</small>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="stat-card">
                <h5>Upcoming Bookings</h5>
                <div class="stat-number">{{ auth()->user()->bookings()->where('check_in_date', '>=', now())->count() }}</div>
                <small class="text-muted">Active bookings</small>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="stat-card">
                <h5>Total Spent</h5>
                <div class="stat-number">${{ number_format(auth()->user()->payments()->where('status', 'completed')->sum('amount'), 2) }}</div>
                <small class="text-muted">On bookings</small>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <!-- Quick Actions -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Make a Booking</h5>
                    <p class="card-text">Browse and book your favorite rooms</p>
                    <a href="{{ route('rooms.index') }}" class="btn btn-primary">Browse Rooms</a>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">My Bookings</h5>
                    <p class="card-text">View and manage your hotel reservations</p>
                    <a href="{{ route('bookings.index') }}" class="btn btn-primary">View Bookings</a>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">My Profile</h5>
                    <p class="card-text">Update your personal information</p>
                    <a href="{{ route('profile.show') }}" class="btn btn-primary">Edit Profile</a>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Contact Us</h5>
                    <p class="card-text">Send us a message or inquiry</p>
                    <a href="{{ route('contact.index') }}" class="btn btn-primary">Contact</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Bookings -->
    @if (auth()->user()->bookings()->count() > 0)
        <div class="row mt-5">
            <div class="col-12">
                <h3 class="mb-4">Recent Bookings</h3>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Booking ID</th>
                                <th>Room</th>
                                <th>Check-In</th>
                                <th>Check-Out</th>
                                <th>Status</th>
                                <th>Amount</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse (auth()->user()->bookings()->latest()->take(5)->get() as $booking)
                                <tr>
                                    <td><strong>{{ $booking->booking_reference }}</strong></td>
                                    <td>{{ ucfirst($booking->room->room_type) }} #{{ $booking->room->room_number }}</td>
                                    <td>{{ $booking->check_in_date->format('M d, Y') }}</td>
                                    <td>{{ $booking->check_out_date->format('M d, Y') }}</td>
                                    <td>
                                        <span class="badge bg-{{ $booking->status === 'confirmed' ? 'success' : ($booking->status === 'cancelled' ? 'danger' : 'warning') }}">
                                            {{ ucfirst($booking->status) }}
                                        </span>
                                    </td>
                                    <td>${{ number_format($booking->final_price, 2) }}</td>
                                    <td>
                                        <a href="{{ route('bookings.show', $booking) }}" class="btn btn-sm btn-primary">View</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">No bookings yet</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
