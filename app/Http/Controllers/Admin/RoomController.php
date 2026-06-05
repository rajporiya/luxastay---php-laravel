<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomImage;
use App\Models\Amenity;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    public function index()
    {
        $rooms = Room::paginate(15);
        return view('admin.rooms.index', compact('rooms'));
    }

    public function create()
    {
        $amenities = Amenity::all();
        return view('admin.rooms.create', compact('amenities'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_number' => 'required|unique:rooms|string|max:50',
            'room_type' => 'required|in:single,double,suite,deluxe,presidential',
            'capacity' => 'required|integer|min:1',
            'price_per_night' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'features' => 'nullable|string',
            'status' => 'required|in:available,unavailable,maintenance',
            'floor_number' => 'nullable|integer',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'amenities' => 'nullable|array',
        ]);

        $room = Room::create($validated);

        // Handle image uploads
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('rooms', 'public');
                RoomImage::create([
                    'room_id' => $room->id,
                    'image_path' => $path,
                    'is_primary' => $index === 0,
                ]);
            }
        }

        // Attach amenities
        if ($request->has('amenities')) {
            $room->amenities()->sync($request->input('amenities'));
        }

        return redirect()->route('admin.rooms.index')->with('success', 'Room created successfully!');
    }

    public function edit(Room $room)
    {
        $amenities = Amenity::all();
        $selectedAmenities = $room->amenities->pluck('id')->toArray();
        return view('admin.rooms.edit', compact('room', 'amenities', 'selectedAmenities'));
    }

    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'room_number' => 'required|unique:rooms,room_number,' . $room->id . '|string|max:50',
            'room_type' => 'required|in:single,double,suite,deluxe,presidential',
            'capacity' => 'required|integer|min:1',
            'price_per_night' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'features' => 'nullable|string',
            'status' => 'required|in:available,unavailable,maintenance',
            'floor_number' => 'nullable|integer',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'amenities' => 'nullable|array',
        ]);

        $room->update($validated);

        // Handle new images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('rooms', 'public');
                RoomImage::create([
                    'room_id' => $room->id,
                    'image_path' => $path,
                    'is_primary' => false,
                ]);
            }
        }

        // Update amenities
        if ($request->has('amenities')) {
            $room->amenities()->sync($request->input('amenities'));
        }

        return redirect()->route('admin.rooms.index')->with('success', 'Room updated successfully!');
    }

    public function destroy(Room $room)
    {
        // Delete images
        $room->images()->each(function ($image) {
            \Storage::disk('public')->delete($image->image_path);
        });

        $room->delete();
        return redirect()->route('admin.rooms.index')->with('success', 'Room deleted successfully!');
    }
}
