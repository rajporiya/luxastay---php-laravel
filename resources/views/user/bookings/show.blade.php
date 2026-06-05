@extends('layouts.app')

@section('title', 'Booking Details - LuxaStay')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-8">
            <h1 class="mb-4">Booking Details</h1>

            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Booking Reference: {{ $booking->booking_reference }}</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p><strong>Status:</strong></p>
                            <span class="badge bg-success" style="font-size: 1rem;">{{ ucfirst(str_replace('_', ' ', $booking->status)) }}</span>
                        </div>
                        <div class="col-md-6 text-end">
                            <p><strong>Booking Date:</strong></p>
                            <p>{{ $booking->created_at->format('M d, Y \a\t h:i A') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Room Information -->
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Room Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            @php
                                $primaryImage = $booking->room->getPrimaryImage();
                            @endphp
                            @if ($primaryImage)
                                <img src="{{ asset('storage/' . $primaryImage->image_path) }}" class="img-fluid rounded" style="height: 250px; object-fit: cover;">
                            @endif
                        </div>
                        <div class="col-md-8">
                            <p>
                                <strong>Room Type:</strong> {{ ucfirst($booking->room->room_type) }}<br>
                                <strong>Room Number:</strong> {{ $booking->room->room_number }}<br>
                                <strong>Floor:</strong> {{ $booking->room->floor_number }}<br>
                                <strong>Capacity:</strong> {{ $booking->room->capacity }} guests<br>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stay Information -->
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Stay Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p>
                                <strong>Check-In Date:</strong><br>
                                {{ $booking->check_in_date->format('l, M d, Y') }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p>
                                <strong>Check-Out Date:</strong><br>
                                {{ $booking->check_out_date->format('l, M d, Y') }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p>
                                <strong>Number of Nights:</strong> {{ $booking->getNumberOfNights() }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p>
                                <strong>Number of Guests:</strong> {{ $booking->number_of_guests }}
                            </p>
                        </div>
                    </div>
                    @if ($booking->special_requests)
                        <p>
                            <strong>Special Requests:</strong><br>
                            {{ $booking->special_requests }}
                        </p>
                    @endif
                </div>
            </div>

            <!-- Pricing Information -->
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Pricing Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Room Price/Night:</strong> ${{ number_format($booking->room->price_per_night, 2) }}</p>
                            <p><strong>Number of Nights:</strong> {{ $booking->getNumberOfNights() }}</p>
                            <hr>
                            <p><strong>Subtotal:</strong> ${{ number_format($booking->total_price, 2) }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Discount:</strong> -${{ number_format($booking->discount_amount, 2) }}</p>
                            <hr>
                            <h5><strong>Final Amount:</strong> ${{ number_format($booking->final_price, 2) }}</h5>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Information -->
            @if ($booking->payment)
                <div class="card mb-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">Payment Information</h5>
                    </div>
                    <div class="card-body">
                        <p>
                            <strong>Payment Status:</strong> 
                            <span class="badge bg-{{ $booking->payment->status === 'completed' ? 'success' : 'warning' }}">
                                {{ ucfirst($booking->payment->status) }}
                            </span>
                        </p>
                        <p><strong>Payment Method:</strong> {{ ucfirst($booking->payment->payment_method) }}</p>
                        <p><strong>Transaction ID:</strong> {{ $booking->payment->transaction_id }}</p>
                        <p><strong>Payment Date:</strong> {{ $booking->payment->payment_date->format('M d, Y h:i A') }}</p>
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="col-md-4">
            <!-- Actions -->
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Actions</h5>
                </div>
                <div class="card-body">
                    @if ($booking->status === 'pending' && !$booking->payment)
                        <a href="{{ route('payment.create', $booking) }}" class="btn btn-success btn-lg w-100 mb-2">
                            <i class="fas fa-credit-card"></i> Make Payment
                        </a>
                    @endif

                    @if (in_array($booking->status, ['pending', 'confirmed']))
                        <form action="{{ route('bookings.cancel', $booking) }}" method="POST" class="mb-2">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-lg w-100" onclick="return confirm('Are you sure?')">
                                <i class="fas fa-times"></i> Cancel Booking
                            </button>
                        </form>
                    @endif

                    @if ($booking->payment && $booking->payment->status === 'completed')
                        <a href="{{ route('invoice.download', $booking) }}" class="btn btn-primary btn-lg w-100 mb-2">
                            <i class="fas fa-file-pdf"></i> Download Invoice
                        </a>
                    @endif

                    <a href="{{ route('bookings.index') }}" class="btn btn-secondary btn-lg w-100">
                        <i class="fas fa-arrow-left"></i> Back to Bookings
                    </a>
                </div>
            </div>

            <!-- Support -->
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Need Help?</h5>
                </div>
                <div class="card-body">
                    <p>If you have any questions about your booking, please contact our support team.</p>
                    <a href="{{ route('contact.index') }}" class="btn btn-primary w-100">Contact Support</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
