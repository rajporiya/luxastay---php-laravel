@extends('layouts.app')

@section('title', 'Rooms - LuxaStay')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Our Rooms</h1>

    <!-- Filter Form -->
    <div class="row mb-4">
        <div class="col-md-12">
            <form action="{{ route('rooms.index') }}" method="GET" class="row g-3">
                <div class="col-md-3">
                    <select name="room_type" class="form-select">
                        <option value="">All Room Types</option>
                        <option value="single" @selected(request('room_type') === 'single')>Single</option>
                        <option value="double" @selected(request('room_type') === 'double')>Double</option>
                        <option value="suite" @selected(request('room_type') === 'suite')>Suite</option>
                        <option value="deluxe" @selected(request('room_type') === 'deluxe')>Deluxe</option>
                        <option value="presidential" @selected(request('room_type') === 'presidential')>Presidential</option>
                    </select>
                </div>
                <div class="col-md-9">
                    <button type="submit" class="btn btn-primary">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Rooms Grid -->
    <div class="row">
        @forelse ($rooms as $room)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card room-card h-100">
                    @php
                        $primaryImage = $room->getPrimaryImage();
                    @endphp
                    @if ($primaryImage)
                        <img src="{{ asset('storage/' . $primaryImage->image_path) }}" class="card-img-top" alt="{{ $room->room_number }}" style="height: 250px; object-fit: cover;">
                    @else
                        <img src="https://via.placeholder.com/400x250" class="card-img-top" alt="No image">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ ucfirst($room->room_type) }} Room</h5>
                        <p class="card-text">
                            <strong>Room #{{ $room->room_number }}</strong><br>
                            <small class="text-muted">Capacity: {{ $room->capacity }} guests</small>
                        </p>
                        <p class="card-text">{{ Str::limit($room->description, 80) }}</p>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="price-badge">${{ number_format($room->price_per_night, 2) }}/night</span>
                            <span class="badge bg-success">{{ ucfirst($room->status) }}</span>
                        </div>

                        <a href="{{ route('rooms.show', $room) }}" class="btn btn-sm btn-primary w-100">
                            View Details
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">No rooms available at the moment.</div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if (method_exists($rooms, 'links'))
        <div class="d-flex justify-content-center mt-4">
            {{ $rooms->links() }}
        </div>
    @endif
</div>
@endsection
