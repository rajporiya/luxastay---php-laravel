<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    public function index()
    {
        $staff = Staff::paginate(15);
        return view('admin.staff.index', compact('staff'));
    }

    public function create()
    {
        return view('admin.staff.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|in:manager,receptionist,housekeeper,maintenance,chef,other',
            'email' => 'required|unique:staff|email',
            'phone' => 'nullable|string',
            'department' => 'nullable|string',
            'joining_date' => 'nullable|date',
            'bio' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('staff', 'public');
        }

        $validated['status'] = 'active';
        Staff::create($validated);
        return redirect()->route('admin.staff.index')->with('success', 'Staff member added');
    }

    public function edit(Staff $staff)
    {
        return view('admin.staff.edit', compact('staff'));
    }

    public function update(Request $request, Staff $staff)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|in:manager,receptionist,housekeeper,maintenance,chef,other',
            'email' => 'required|unique:staff,email,' . $staff->id . '|email',
            'phone' => 'nullable|string',
            'department' => 'nullable|string',
            'joining_date' => 'nullable|date',
            'bio' => 'nullable|string',
            'status' => 'required|in:active,inactive,on_leave',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($staff->image) {
                \Storage::disk('public')->delete($staff->image);
            }
            $validated['image'] = $request->file('image')->store('staff', 'public');
        }

        $staff->update($validated);
        return redirect()->route('admin.staff.index')->with('success', 'Staff member updated');
    }

    public function destroy(Staff $staff)
    {
        if ($staff->image) {
            \Storage::disk('public')->delete($staff->image);
        }
        $staff->delete();
        return redirect()->back()->with('success', 'Staff member deleted');
    }
}
