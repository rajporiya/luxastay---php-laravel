<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Gallery;
use App\Models\Amenity;
use App\Models\Review;
use App\Models\ContactInquiry;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredRooms = Room::where('status', 'available')->take(6)->get();
        $galleries = Gallery::where('is_active', true)->orderBy('display_order')->take(12)->get();
        $amenities = Amenity::where('is_active', true)->get();
        $reviews = Review::where('is_approved', true)->latest()->take(6)->get();

        return view('index', compact('featuredRooms', 'galleries', 'amenities', 'reviews'));
    }

    public function rooms()
    {
        $rooms = Room::where('status', 'available')->paginate(12);
        return view('rooms.index', compact('rooms'));
    }

    public function gallery()
    {
        $galleries = Gallery::where('is_active', true)->orderBy('display_order')->paginate(20);
        return view('gallery.index', compact('galleries'));
    }

    public function amenities()
    {
        $amenities = Amenity::where('is_active', true)->get();
        return view('amenities.index', compact('amenities'));
    }

    public function facilities()
    {
        $amenities = Amenity::where('is_active', true)->get();
        return view('facilities.index', compact('amenities'));
    }

    public function contact()
    {
        return view('contact.index');
    }

    public function storeContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        ContactInquiry::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => 'new',
        ]);

        return redirect()->back()->with('success', 'Your message has been sent successfully. We will get back to you soon!');
    }
}
