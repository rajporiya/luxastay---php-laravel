<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactInquiry;
use Illuminate\Http\Request;

class ContactInquiryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    public function index()
    {
        $inquiries = ContactInquiry::latest()->paginate(15);
        return view('admin.contacts.index', compact('inquiries'));
    }

    public function show(ContactInquiry $inquiry)
    {
        $inquiry->update(['status' => 'read']);
        return view('admin.contacts.show', compact('inquiry'));
    }

    public function markAsRead(ContactInquiry $inquiry)
    {
        $inquiry->update(['status' => 'read']);
        return redirect()->back()->with('success', 'Marked as read');
    }

    public function respond(Request $request, ContactInquiry $inquiry)
    {
        $validated = $request->validate([
            'response' => 'required|string',
        ]);

        $inquiry->update([
            'admin_response' => $validated['response'],
            'status' => 'responded',
            'responded_at' => now(),
        ]);

        // Send email to user
        \Mail::send('emails.contact-response', ['inquiry' => $inquiry], function ($message) use ($inquiry) {
            $message->to($inquiry->email)->subject('Re: ' . $inquiry->subject);
        });

        return redirect()->back()->with('success', 'Response sent successfully');
    }
}
