@extends('layouts.app')

@section('title', 'Payment - LuxaStay')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Complete Payment</h1>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Booking Details</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Booking Reference:</strong></p>
                            <p>{{ $booking->booking_reference }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Guest Name:</strong></p>
                            <p>{{ $booking->user->name }}</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Check-in:</strong></p>
                            <p>{{ $booking->check_in_date->format('M d, Y') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Check-out:</strong></p>
                            <p>{{ $booking->check_out_date->format('M d, Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Select Payment Method</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('payment.store') }}" method="POST" id="paymentForm">
                        @csrf
                        <input type="hidden" name="booking_id" value="{{ $booking->id }}">

                        <div class="row">
                            <!-- Stripe -->
                            <div class="col-md-6 mb-3">
                                <div class="card payment-option h-100" onclick="selectPaymentMethod('stripe')" style="cursor: pointer; border: 2px solid #e0e0e0; transition: all 0.3s;">
                                    <div class="card-body text-center">
                                        <div class="form-check d-flex justify-content-center mb-3">
                                            <input class="form-check-input" type="radio" name="payment_method" id="payment_stripe" value="stripe" required>
                                        </div>
                                        <i class="fab fa-cc-stripe" style="font-size: 3rem; color: #0066FF;"></i>
                                        <h5 class="mt-3">Credit/Debit Card</h5>
                                        <small class="text-muted d-block">Pay securely with Stripe</small>
                                        <p class="mt-3"><small>We accept all major credit and debit cards</small></p>
                                    </div>
                                </div>
                            </div>

                            <!-- Razorpay -->
                            <div class="col-md-6 mb-3">
                                <div class="card payment-option h-100" onclick="selectPaymentMethod('razorpay')" style="cursor: pointer; border: 2px solid #e0e0e0; transition: all 0.3s;">
                                    <div class="card-body text-center">
                                        <div class="form-check d-flex justify-content-center mb-3">
                                            <input class="form-check-input" type="radio" name="payment_method" id="payment_razorpay" value="razorpay" required>
                                        </div>
                                        <i class="fas fa-wallet" style="font-size: 3rem; color: #00A699;"></i>
                                        <h5 class="mt-3">Razorpay</h5>
                                        <small class="text-muted d-block">Pay using multiple methods</small>
                                        <p class="mt-3"><small>Cards, Net Banking, UPI, Wallets</small></p>
                                    </div>
                                </div>
                            </div>

                            <!-- Cash/UPI -->
                            <div class="col-md-6 mb-3">
                                <div class="card payment-option h-100" onclick="selectPaymentMethod('upi')" style="cursor: pointer; border: 2px solid #e0e0e0; transition: all 0.3s;">
                                    <div class="card-body text-center">
                                        <div class="form-check d-flex justify-content-center mb-3">
                                            <input class="form-check-input" type="radio" name="payment_method" id="payment_upi" value="upi" required>
                                        </div>
                                        <i class="fas fa-mobile-alt" style="font-size: 3rem; color: #108EE9;"></i>
                                        <h5 class="mt-3">UPI</h5>
                                        <small class="text-muted d-block">Instant payment via UPI</small>
                                        <p class="mt-3"><small>Google Pay, PhonePe, BHIM</small></p>
                                    </div>
                                </div>
                            </div>

                            <!-- Bank Transfer -->
                            <div class="col-md-6 mb-3">
                                <div class="card payment-option h-100" onclick="selectPaymentMethod('bank_transfer')" style="cursor: pointer; border: 2px solid #e0e0e0; transition: all 0.3s;">
                                    <div class="card-body text-center">
                                        <div class="form-check d-flex justify-content-center mb-3">
                                            <input class="form-check-input" type="radio" name="payment_method" id="payment_bank" value="bank_transfer" required>
                                        </div>
                                        <i class="fas fa-university" style="font-size: 3rem; color: #666;"></i>
                                        <h5 class="mt-3">Bank Transfer</h5>
                                        <small class="text-muted d-block">Direct bank transfer</small>
                                        <p class="mt-3"><small>Net Banking / NEFT</small></p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Form Container -->
                        <div id="paymentFormContainer" class="mt-4" style="display: none;">
                            <!-- Stripe Form -->
                            <div id="stripeFormContainer" class="payment-form" style="display: none;">
                                <h5 class="mb-3">Enter Card Details</h5>
                                <div id="card-element" class="form-control" style="height: 40px; padding-top: 10px;"></div>
                                <div id="card-errors" class="text-danger mt-2"></div>
                            </div>

                            <!-- Razorpay Form -->
                            <div id="razorpayFormContainer" class="payment-form" style="display: none;">
                                <p>Click "Proceed to Payment" to continue with Razorpay payment gateway.</p>
                            </div>

                            <!-- UPI Form -->
                            <div id="upiFormContainer" class="payment-form" style="display: none;">
                                <div class="mb-3">
                                    <label for="upi_id" class="form-label">UPI ID <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="upi_id" name="upi_id" placeholder="yourname@upi">
                                    <small class="text-muted">e.g., yourname@okhdfcbank, yourname@paytm</small>
                                </div>
                            </div>

                            <!-- Bank Transfer Details -->
                            <div id="bankFormContainer" class="payment-form" style="display: none;">
                                <div class="alert alert-info">
                                    <h6>Bank Details:</h6>
                                    <p class="mb-1"><strong>Account Holder:</strong> LuxaStay Hospitality</p>
                                    <p class="mb-1"><strong>Account Number:</strong> 1234567890</p>
                                    <p class="mb-1"><strong>Bank Name:</strong> HDFC Bank</p>
                                    <p class="mb-1"><strong>IFSC Code:</strong> HDFC0001234</p>
                                    <p class="mb-0"><strong>Reference:</strong> {{ $booking->booking_reference }}</p>
                                </div>
                                <p>Please mention your booking reference in the transfer description.</p>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Buttons -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success btn-lg flex-grow-1" id="submitBtn" disabled>
                                <span id="submitText">Select a Payment Method</span>
                            </button>
                            <a href="{{ route('bookings.show', $booking) }}" class="btn btn-secondary btn-lg">
                                <i class="fas fa-arrow-left"></i> Back
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Security Info -->
            <div class="alert alert-success">
                <i class="fas fa-lock"></i> <strong>Your payment is secure.</strong> We use industry-standard encryption to protect your information.
            </div>
        </div>

        <!-- Payment Summary Sidebar -->
        <div class="col-md-4">
            <div class="card sticky-top" style="top: 20px;">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Payment Summary</h5>
                </div>
                <div class="card-body">
                    <p class="mb-1"><strong>Room:</strong></p>
                    <p class="text-muted mb-3">{{ ucfirst($booking->room->room_type) }} - Room #{{ $booking->room->room_number }}</p>

                    <div style="border-top: 1px solid #e0e0e0; padding-top: 1rem;">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <strong>${{ number_format($booking->total_price, 2) }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Discount:</span>
                            <strong>-${{ number_format($booking->discount_amount, 2) }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Tax (GST):</span>
                            <strong>${{ number_format($booking->tax_amount ?? 0, 2) }}</strong>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <h5>Amount Due:</h5>
                            <h5 style="color: #D4AF37;"><strong>${{ number_format($booking->final_price, 2) }}</strong></h5>
                        </div>
                    </div>

                    <div class="mt-3 p-3" style="background-color: #f8f9fa; border-radius: 5px;">
                        <p class="text-muted small mb-0"><i class="fas fa-check-circle text-success"></i> Confirmation email will be sent after successful payment</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stripe JS -->
<script src="https://js.stripe.com/v3/"></script>

<script>
    const paymentOptions = document.querySelectorAll('.payment-option');
    const paymentFormContainer = document.getElementById('paymentFormContainer');
    const submitBtn = document.getElementById('submitBtn');
    const submitText = document.getElementById('submitText');

    function selectPaymentMethod(method) {
        document.getElementById('payment_' + method).checked = true;

        // Update payment form visibility
        document.querySelectorAll('.payment-form').forEach(form => form.style.display = 'none');

        switch(method) {
            case 'stripe':
                document.getElementById('stripeFormContainer').style.display = 'block';
                submitText.textContent = 'Pay ${{ number_format($booking->final_price, 2) }} with Card';
                paymentFormContainer.style.display = 'block';
                break;
            case 'razorpay':
                document.getElementById('razorpayFormContainer').style.display = 'block';
                submitText.textContent = 'Proceed to Razorpay';
                paymentFormContainer.style.display = 'block';
                break;
            case 'upi':
                document.getElementById('upiFormContainer').style.display = 'block';
                submitText.textContent = 'Pay via UPI';
                paymentFormContainer.style.display = 'block';
                break;
            case 'bank_transfer':
                document.getElementById('bankFormContainer').style.display = 'block';
                submitText.textContent = 'Confirm Bank Transfer';
                paymentFormContainer.style.display = 'block';
                break;
        }

        submitBtn.disabled = false;

        // Update border styling
        paymentOptions.forEach(option => {
            option.style.borderColor = '#e0e0e0';
            option.style.boxShadow = 'none';
        });

        event.currentTarget.style.borderColor = '#0F172A';
        event.currentTarget.style.boxShadow = '0 0 0 3px rgba(15, 23, 42, 0.1)';
    }

    // Initialize Stripe (optional - can be used for secure card handling)
    const stripe = Stripe('{{ env('STRIPE_PUBLIC_KEY') }}');
    const elements = stripe.elements();
</script>
@endsection
