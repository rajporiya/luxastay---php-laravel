@extends('layouts.app')

@section('title', 'Book Room - LuxaStay')

@section('content')
<div class="container py-5">
    <h1 class="mb-5">Complete Your Booking</h1>

    <div class="row">
        <!-- Room Summary -->
        <div class="col-md-4 order-md-2 mb-4">
            <div class="card sticky-top" style="top: 20px;">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Booking Summary</h5>
                </div>
                <div class="card-body">
                    @php
                        $primaryImage = $room->getPrimaryImage();
                    @endphp
                    @if ($primaryImage)
                        <img src="{{ asset('storage/' . $primaryImage->image_path) }}" class="img-fluid rounded mb-3" style="height: 200px; object-fit: cover;">
                    @endif

                    <p class="mb-1"><strong>{{ ucfirst($room->room_type) }}</strong></p>
                    <p class="text-muted mb-3">Room #{{ $room->room_number }}</p>

                    <div class="mb-3" style="border-top: 1px solid #e0e0e0; padding-top: 1rem;">
                        <p class="mb-1"><strong>Check-in:</strong></p>
                        <p>{{ \Carbon\Carbon::parse($checkIn)->format('l, M d, Y') }}</p>

                        <p class="mb-1"><strong>Check-out:</strong></p>
                        <p>{{ \Carbon\Carbon::parse($checkOut)->format('l, M d, Y') }}</p>

                        <p class="mb-3"><strong>Number of Nights:</strong> {{ $nights }}</p>
                    </div>

                    <div style="border-top: 1px solid #e0e0e0; padding-top: 1rem;">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Price per night:</span>
                            <strong>${{ number_format($room->price_per_night, 2) }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>{{ $nights }} nights:</span>
                            <strong>${{ number_format($totalPrice, 2) }}</strong>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <h5>Total:</h5>
                            <h5 style="color: #D4AF37;"><strong>${{ number_format($totalPrice, 2) }}</strong></h5>
                        </div>
                    </div>

                    <p class="text-muted small mt-3">Payment will be collected at checkout.</p>
                </div>
            </div>
        </div>

        <!-- Booking Form -->
        <div class="col-md-8 order-md-1">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('bookings.store') }}" method="POST" id="bookingForm">
                        @csrf

                        <!-- Check-in & Check-out Dates (Hidden) -->
                        <input type="hidden" name="room_id" value="{{ $room->id }}">
                        <input type="hidden" name="check_in_date" value="{{ $checkIn }}">
                        <input type="hidden" name="check_out_date" value="{{ $checkOut }}">

                        <!-- Guest Information -->
                        <div class="mb-4">
                            <h5 class="mb-3">Guest Information</h5>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="number_of_guests" class="form-label">Number of Guests <span class="text-danger">*</span></label>
                                        <select class="form-select @error('number_of_guests') is-invalid @enderror" id="number_of_guests" name="number_of_guests" required>
                                            <option value="">Select number of guests</option>
                                            @for ($i = 1; $i <= $room->capacity; $i++)
                                                <option value="{{ $i }}">{{ $i }} {{ $i === 1 ? 'Guest' : 'Guests' }}</option>
                                            @endfor
                                        </select>
                                        @error('number_of_guests')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="guest_name" class="form-label">Guest Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('guest_name') is-invalid @enderror" id="guest_name" name="guest_name" value="{{ old('guest_name', auth()->user()->name) }}" required>
                                        @error('guest_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="guest_email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control @error('guest_email') is-invalid @enderror" id="guest_email" name="guest_email" value="{{ old('guest_email', auth()->user()->email) }}" required>
                                        @error('guest_email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="guest_phone" class="form-label">Phone Number <span class="text-danger">*</span></label>
                                        <input type="tel" class="form-control @error('guest_phone') is-invalid @enderror" id="guest_phone" name="guest_phone" value="{{ old('guest_phone', auth()->user()->phone) }}" required>
                                        @error('guest_phone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <!-- Special Requests -->
                        <div class="mb-4">
                            <h5 class="mb-3">Special Requests (Optional)</h5>

                            <div class="mb-3">
                                <label for="special_requests" class="form-label">Any special requirements?</label>
                                <textarea class="form-control @error('special_requests') is-invalid @enderror" id="special_requests" name="special_requests" rows="4" placeholder="e.g., High floor room, crib needed for baby, etc.">{{ old('special_requests') }}</textarea>
                                @error('special_requests')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted d-block mt-2">We'll do our best to accommodate your requests.</small>
                            </div>
                        </div>

                        <hr>

                        <!-- Terms & Conditions -->
                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input @error('terms_accepted') is-invalid @enderror" type="checkbox" id="terms_accepted" name="terms_accepted" value="1" required>
                                <label class="form-check-label" for="terms_accepted">
                                    I agree to the <a href="#" target="_blank">Terms & Conditions</a> and <a href="#" target="_blank">Cancellation Policy</a>
                                </label>
                                @error('terms_accepted')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success btn-lg flex-grow-1">
                                <i class="fas fa-check"></i> Confirm & Proceed to Payment
                            </button>
                            <a href="{{ route('rooms.show', $room) }}" class="btn btn-secondary btn-lg">
                                <i class="fas fa-arrow-left"></i> Back
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Important Information -->
            <div class="alert alert-info mt-4" role="alert">
                <h5 class="alert-heading"><i class="fas fa-info-circle"></i> Important Information</h5>
                <ul class="mb-0">
                    <li>Check-in time: 2:00 PM | Check-out time: 11:00 AM</li>
                    <li>Valid ID required at check-in</li>
                    <li>Cancellation must be made 48 hours before check-in for full refund</li>
                    <li>Additional taxes may apply</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('bookingForm').addEventListener('submit', function(e) {
        if (!document.getElementById('number_of_guests').value) {
            e.preventDefault();
            alert('Please select number of guests');
        }
    });
</script>
@endsection
