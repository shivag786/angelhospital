<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AppointmentController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'regex:/^(\+91[\-\s]?)?[6-9]\d{9}$/'],
            'email' => ['nullable', 'email', 'max:150'],
            'age' => ['nullable', 'integer', 'min:0', 'max:120'],
            'gender' => ['nullable', Rule::in(['male', 'female', 'other'])],
            'speciality_id' => ['nullable', 'exists:specialities,id'],
            'preferred_date' => ['required', 'date', 'after_or_equal:today', 'before:+6 months'],
            'preferred_time' => ['required', Rule::in(Appointment::TIME_SLOTS)],
            'message' => ['nullable', 'string', 'max:1000'],
        ], [
            'phone.regex' => 'Please enter a valid 10-digit Indian mobile number.',
        ]);

        $appointment = Appointment::create($data);

        return redirect()->route('appointment')
            ->with('appointment_ref', $appointment->reference)
            ->with('success', "Thank you, {$appointment->name}! Your appointment request has been received. Our team will call you shortly to confirm.");
    }
}
