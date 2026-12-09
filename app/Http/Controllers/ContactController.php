<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'regex:/^(\+91[\-\s]?)?[6-9]\d{9}$/'],
            'email' => ['nullable', 'email', 'max:150'],
            'subject' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:2000'],
        ], ['phone.regex' => 'Please enter a valid 10-digit Indian mobile number.']);

        ContactMessage::create($data);

        return back()->with('success', 'Thank you for reaching out. We will get back to you soon.');
    }

    public function storeTestimonial(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:60'],
            'treatment' => ['nullable', 'string', 'max:100'],
            'message' => ['required', 'string', 'min:20', 'max:1000'],
            'rating' => ['required', 'integer', 'between:1,5'],
        ]);

        Testimonial::create($data + ['is_approved' => false]);

        return back()->with('success', 'Thank you for sharing your experience! It will appear after review.');
    }
}
