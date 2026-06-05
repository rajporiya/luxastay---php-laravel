@extends('layouts.app')

@section('title', 'Room Details - LuxaStay')

@section('content')
<div class="container py-5">
    <div class="row">
        <!-- Images Carousel -->
        <div class="col-md-6 mb-4">
            @if ($room->images->count())
                <div id="roomCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner" style="border-radius: 10px; overflow: hidden;">
                        @foreach ($room->images as $index => $image)
                            <div class="carousel-item @if ($index === 0) active @endif">
                                <img src="{{ asset('storage/' . $image->image_path) }}" class="d-block w-100" style="height: 400px; object-fit: cover;">
                            </div>
                        @endforeach
                    </div>
                    @if ($room->images->count() > 1)
                        <button class="carousel-control-prev" type="button" data-bs-target="#roomCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#roomCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    @endif
                </div>
            @else
                <img src="https://via.placeholder.com/600x400" class="w-100 rounded">
            @endif
        </div>

        <!-- Room Details -->
        <div class="col-md-6">
            <h1>{{ ucfirst($room->room_type) }} Room #{{ $room->room_number }}</h1>
            <p class="text-muted mb-3">Floor {{ $room->floor_number }}</p>

            <div class="mb-4">
                <h3 class="price-badge d-inline-block">${{ number_format($room->price_per_night, 2) }}/night</h3>
                <span class="badge bg-success ms-2">{{ ucfirst($room->status) }}</span>
            </div>

            <div class="mb-4">
                <h5>Room Information</h5>
                <ul class="list-unstyled">
                    <li><strong>Capacity:</strong> {{ $room->capacity }} guests</li>
                    <li><strong>Floor:</strong> {{ $room->floor_number }}</li>
                    <li><strong>Status:</strong> {{ ucfirst($room->status) }}</li>
                </ul>
            </div>

            <div class="mb-4">
                <h5>Description</h5>
                <p>{{ $room->description }}</p>
            </div>

            @if ($room->amenities->count())
                <div class="mb-4">
                    <h5>Amenities</h5>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach ($room->amenities as $amenity)
                            <span class="badge bg-light text-dark border">
                                <i class="fas {{ $amenity->icon ?? 'fa-check' }}"></i> {{ $amenity->name }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif

            @if (auth()->check())
                <a href="{{ route('bookings.create', ['room_id' => $room->id, 'check_in' => request('check_in'), 'check_out' => request('check_out')]) }}" class="btn btn-primary btn-lg w-100">
                    Book Now
                </a>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary btn-lg w-100">
                    Login to Book
                </a>
            @endif
        </div>
    </div>

    <!-- Reviews Section -->
    @if ($room->reviews->count())
        <div class="row mt-5">
            <div class="col-12">
                <h3 class="mb-4">Guest Reviews</h3>
                @foreach ($room->reviews as $review)
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="card-title mb-1">{{ $review->user->name }}</h6>
                                    <p class="text-muted small mb-2">{{ $review->created_at->diffForHumans() }}</p>
                                </div>
                                <div>
                                    @for ($i = 0; $i < $review->rating; $i++)
                                        <i class="fas fa-star" style="color: var(--secondary-color);"></i>
                                    @endfor
                                </div>
                            </div>
                            <p class="card-text">{{ $review->comment }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
