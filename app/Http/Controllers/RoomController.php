<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Amenity;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $query = Room::where('status', 'available');

        if ($request->has('room_type') && $request->room_type) {
            $query->where('room_type', $request->room_type);
        }

        if ($request->has('check_in') && $request->has('check_out')) {
            $checkIn = $request->check_in;
            $checkOut = $request->check_out;

            $rooms = $query->get()->filter(function ($room) use ($checkIn, $checkOut) {
                return $room->isAvailable($checkIn, $checkOut);
            })->values();
        } else {
            $rooms = $query->paginate(12);
        }

        return view('rooms.index', compact('rooms'));
    }

    public function show(Room $room)
    {
        return view('rooms.show', compact('room'));
    }

    public function search(Request $request)
    {
        $checkIn = $request->input('check_in');
        $checkOut = $request->input('check_out');
        $roomType = $request->input('room_type');
        $guests = $request->input('guests', 1);

        $query = Room::where('status', 'available');

        if ($roomType) {
            $query->where('room_type', $roomType);
        }

        if ($request->has('price_range')) {
            $price = $request->input('price_range');
            $query->where('price_per_night', '<=', $price);
        }

        $rooms = $query->get()->filter(function ($room) use ($checkIn, $checkOut) {
            return $room->isAvailable($checkIn, $checkOut);
        })->values();

        return view('rooms.search-results', compact('rooms', 'checkIn', 'checkOut', 'guests'));
    }
}
