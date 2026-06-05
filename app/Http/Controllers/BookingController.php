<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Models\Payment;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function create(Request $request)
    {
        $room = Room::findOrFail($request->room_id);
        $checkIn = $request->check_in;
        $checkOut = $request->check_out;

        if (!$room->isAvailable($checkIn, $checkOut)) {
            return redirect()->back()->with('error', 'Room is not available for selected dates');
        }

        $checkInDate = Carbon::parse($checkIn);
        $checkOutDate = Carbon::parse($checkOut);
        $nights = $checkOutDate->diffInDays($checkInDate);
        $totalPrice = $room->price_per_night * $nights;

        return view('bookings.create', compact('room', 'checkIn', 'checkOut', 'nights', 'totalPrice'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'check_in_date' => 'required|date',
            'check_out_date' => 'required|date|after:check_in_date',
            'number_of_guests' => 'required|integer|min:1',
            'special_requests' => 'nullable|string',
        ]);

        $room = Room::findOrFail($validated['room_id']);
        
        if (!$room->isAvailable($validated['check_in_date'], $validated['check_out_date'])) {
            return redirect()->back()->with('error', 'Room is not available for selected dates');
        }

        $checkInDate = Carbon::parse($validated['check_in_date']);
        $checkOutDate = Carbon::parse($validated['check_out_date']);
        $nights = $checkOutDate->diffInDays($checkInDate);
        $totalPrice = $room->price_per_night * $nights;

        $booking = Booking::create([
            'user_id' => auth()->id(),
            'room_id' => $validated['room_id'],
            'check_in_date' => $validated['check_in_date'],
            'check_out_date' => $validated['check_out_date'],
            'number_of_guests' => $validated['number_of_guests'],
            'total_price' => $totalPrice,
            'discount_amount' => 0,
            'final_price' => $totalPrice,
            'special_requests' => $validated['special_requests'] ?? null,
            'booking_reference' => 'BOOK' . strtoupper(uniqid()),
        ]);

        return redirect()->route('payment.create', $booking);
    }

    public function index()
    {
        $bookings = auth()->user()->bookings()->latest()->paginate(10);
        return view('user.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        $this->authorize('view', $booking);
        return view('user.bookings.show', compact('booking'));
    }

    public function cancel(Booking $booking)
    {
        $this->authorize('update', $booking);

        if (in_array($booking->status, ['checked_in', 'checked_out', 'cancelled'])) {
            return redirect()->back()->with('error', 'Cannot cancel this booking');
        }

        $booking->update(['status' => 'cancelled']);

        if ($booking->payment && $booking->payment->status === 'completed') {
            // Process refund
        }

        return redirect()->back()->with('success', 'Booking cancelled successfully');
    }
}
