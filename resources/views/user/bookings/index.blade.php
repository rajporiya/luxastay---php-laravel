@extends('layouts.app')

@section('title', 'My Bookings - LuxaStay')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-6">
            <h1>My Bookings</h1>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('rooms.index') }}" class="btn btn-primary">Book a Room</a>
        </div>
    </div>

    @if ($bookings->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Booking Reference</th>
                        <th>Room</th>
                        <th>Check-In</th>
                        <th>Check-Out</th>
                        <th>Status</th>
                        <th>Amount</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bookings as $booking)
                        <tr>
                            <td><strong>{{ $booking->booking_reference }}</strong></td>
                            <td>
                                {{ ucfirst($booking->room->room_type) }} Room
                                <br>
                                <small class="text-muted">#{{ $booking->room->room_number }}</small>
                            </td>
                            <td>{{ $booking->check_in_date->format('M d, Y') }}</td>
                            <td>{{ $booking->check_out_date->format('M d, Y') }}</td>
                            <td>
                                @php
                                    $statusColors = [
                                        'pending' => 'warning',
                                        'confirmed' => 'success',
                                        'checked_in' => 'info',
                                        'checked_out' => 'secondary',
                                        'cancelled' => 'danger',
                                        'no_show' => 'danger',
                                    ];
                                @endphp
                                <span class="badge bg-{{ $statusColors[$booking->status] ?? 'secondary' }}">
                                    {{ ucfirst(str_replace('_', ' ', $booking->status)) }}
                                </span>
                            </td>
                            <td>${{ number_format($booking->final_price, 2) }}</td>
                            <td>
                                <a href="{{ route('bookings.show', $booking) }}" class="btn btn-sm btn-primary">View</a>
                                @if ($booking->status === 'pending')
                                    <a href="{{ route('payment.create', $booking) }}" class="btn btn-sm btn-success">Pay</a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $bookings->links() }}
    @else
        <div class="alert alert-info">
            You haven't made any bookings yet. 
            <a href="{{ route('rooms.index') }}">Explore our rooms</a> and make your first booking!
        </div>
    @endif
</div>
@endsection
