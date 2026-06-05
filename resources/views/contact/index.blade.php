@extends('layouts.app')

@section('title', 'Contact Us - LuxaStay')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h1 class="mb-4">Contact Us</h1>
            <p class="mb-4">Have any questions? We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>

            <div class="row mb-5">
                <div class="col-md-4 text-center mb-3">
                    <i class="fas fa-map-marker-alt fa-2x mb-3" style="color: var(--secondary-color);"></i>
                    <h6>Address</h6>
                    <p>123 Luxury Lane<br>Hotel City, HC 12345</p>
                </div>
                <div class="col-md-4 text-center mb-3">
                    <i class="fas fa-phone fa-2x mb-3" style="color: var(--secondary-color);"></i>
                    <h6>Phone</h6>
                    <p>+1 (555) 123-4567<br>+1 (555) 987-6543</p>
                </div>
                <div class="col-md-4 text-center mb-3">
                    <i class="fas fa-envelope fa-2x mb-3" style="color: var(--secondary-color);"></i>
                    <h6>Email</h6>
                    <p>info@luxastay.com<br>support@luxastay.com</p>
                </div>
            </div>

            <form action="{{ route('contact.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Your Name</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" required>
                    @error('name')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" required>
                    @error('email')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label">Phone Number (Optional)</label>
                    <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone">
                    @error('phone')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="subject" class="form-label">Subject</label>
                    <input type="text" class="form-control @error('subject') is-invalid @enderror" id="subject" name="subject" required>
                    @error('subject')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="message" class="form-label">Message</label>
                    <textarea class="form-control @error('message') is-invalid @enderror" id="message" name="message" rows="6" required></textarea>
                    @error('message')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-100">Send Message</button>
            </form>
        </div>
    </div>
</div>

<!-- Map Section -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="mb-4">Find Us</h2>
        <div style="height: 400px; background: #f0f0f0; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
            <p class="text-muted">Map placeholder - Integrate Google Maps API here</p>
        </div>
    </div>
</section>
@endsection
