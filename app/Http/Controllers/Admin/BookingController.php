<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    public function index()
    {
        $bookings = Booking::with(['user', 'room'])->latest()->paginate(15);
        return view('admin.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        return view('admin.bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,checked_in,checked_out,cancelled,no_show',
        ]);

        $booking->update($validated);
        return redirect()->back()->with('success', 'Booking status updated successfully!');
    }

    public function search(Request $request)
    {
        $query = Booking::with(['user', 'room']);

        if ($request->has('booking_reference') && $request->booking_reference) {
            $query->where('booking_reference', 'like', '%' . $request->booking_reference . '%');
        }

        if ($request->has('guest_name') && $request->guest_name) {
            $query->whereHas('user', function ($q) {
                $q->where('name', 'like', '%' . request('guest_name') . '%');
            });
        }

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        if ($request->has('room_number') && $request->room_number) {
            $query->whereHas('room', function ($q) {
                $q->where('room_number', 'like', '%' . request('room_number') . '%');
            });
        }

        $bookings = $query->latest()->paginate(15);
        return view('admin.bookings.index', compact('bookings'));
    }

    public function checkIn(Booking $booking)
    {
        if ($booking->status !== 'confirmed') {
            return redirect()->back()->with('error', 'Only confirmed bookings can be checked in');
        }

        $booking->update(['status' => 'checked_in']);
        return redirect()->back()->with('success', 'Guest checked in successfully');
    }

    public function checkOut(Booking $booking)
    {
        $booking->update(['status' => 'checked_out']);
        return redirect()->back()->with('success', 'Guest checked out successfully');
    }
}
