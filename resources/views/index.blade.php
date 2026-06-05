@extends('layouts.app')

@section('title', 'LuxaStay - Home')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container text-center">
        <h1 class="display-3 mb-4">Welcome to LuxaStay</h1>
        <p class="lead mb-4">Experience Luxury and Comfort Like Never Before</p>
        <a href="{{ route('rooms.index') }}" class="btn btn-primary btn-lg">Explore Our Rooms</a>
    </div>
</section>

<!-- Search Bar -->
<section class="py-5 bg-white" style="margin-top: -30px; position: relative; z-index: 10;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <form action="{{ route('rooms.search') }}" method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Check In</label>
                        <input type="date" name="check_in" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Check Out</label>
                        <input type="date" name="check_out" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Room Type</label>
                        <select name="room_type" class="form-select">
                            <option value="">All Types</option>
                            <option value="single">Single</option>
                            <option value="double">Double</option>
                            <option value="suite">Suite</option>
                            <option value="deluxe">Deluxe</option>
                            <option value="presidential">Presidential</option>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">Search Rooms</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Featured Rooms -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5">Featured Rooms</h2>
        <div class="row">
            @forelse ($featuredRooms as $room)
                <div class="col-md-4 mb-4">
                    <div class="card room-card">
                        @php
                            $primaryImage = $room->getPrimaryImage();
                        @endphp
                        @if ($primaryImage)
                            <img src="{{ asset('storage/' . $primaryImage->image_path) }}" class="card-img-top" alt="{{ $room->room_number }}">
                        @else
                            <img src="https://via.placeholder.com/300x200" class="card-img-top" alt="No image">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ ucfirst($room->room_type) }} Room #{{ $room->room_number }}</h5>
                            <p class="card-text text-muted">{{ Str::limit($room->description, 100) }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="price-badge">${{ number_format($room->price_per_night, 2) }}/night</span>
                                <a href="{{ route('rooms.show', $room) }}" class="btn btn-sm btn-primary">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center">No rooms available</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Amenities Section -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-5">Our Amenities</h2>
        <div class="row">
            @forelse ($amenities as $amenity)
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="text-center">
                        <div class="mb-3">
                            <i class="fas {{ $amenity->icon ?? 'fa-star' }} fa-3x" style="color: var(--secondary-color);"></i>
                        </div>
                        <h5>{{ $amenity->name }}</h5>
                        <p class="text-muted">{{ $amenity->description }}</p>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center">No amenities found</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Reviews Section -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5">Guest Reviews</h2>
        <div class="row">
            @forelse ($reviews as $review)
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="mb-3">
                                @for ($i = 0; $i < $review->rating; $i++)
                                    <i class="fas fa-star" style="color: var(--secondary-color);"></i>
                                @endfor
                            </div>
                            <p class="card-text">{{ $review->comment }}</p>
                            <footer class="blockquote-footer">{{ $review->user->name }}</footer>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center">No reviews yet</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

@endsection
