<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Amenity;
use Illuminate\Http\Request;

class AmenityController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    public function index()
    {
        $amenities = Amenity::paginate(15);
        return view('admin.amenities.index', compact('amenities'));
    }

    public function create()
    {
        return view('admin.amenities.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|unique:amenities|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:100',
        ]);

        Amenity::create(array_merge($validated, ['is_active' => true]));
        return redirect()->route('admin.amenities.index')->with('success', 'Amenity created');
    }

    public function edit(Amenity $amenity)
    {
        return view('admin.amenities.edit', compact('amenity'));
    }

    public function update(Request $request, Amenity $amenity)
    {
        $validated = $request->validate([
            'name' => 'required|unique:amenities,name,' . $amenity->id . '|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:100',
        ]);

        $amenity->update($validated);
        return redirect()->route('admin.amenities.index')->with('success', 'Amenity updated');
    }

    public function destroy(Amenity $amenity)
    {
        $amenity->delete();
        return redirect()->back()->with('success', 'Amenity deleted');
    }

    public function toggleActive(Amenity $amenity)
    {
        $amenity->update(['is_active' => !$amenity->is_active]);
        return redirect()->back()->with('success', 'Amenity status updated');
    }
}
