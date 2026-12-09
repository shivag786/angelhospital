<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        return view('admin.settings', ['h' => config('hospital')]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'phone1' => ['required', 'regex:/^[6-9]\d{9}$/'],
            'phone2' => ['nullable', 'regex:/^[6-9]\d{9}$/'],
            'whatsapp' => ['required', 'regex:/^91[6-9]\d{9}$/'],
            'email' => ['required', 'email'],
            'address' => ['required', 'string', 'max:300'],
            'address_hi' => ['nullable', 'string', 'max:300'],
            'experience_years' => ['required', 'integer', 'min:1', 'max:60'],
            'timings' => ['required', 'array', 'min:1'],
            'timings.*.days' => ['nullable', 'string', 'max:60'],
            'timings.*.hours' => ['nullable', 'string', 'max:60'],
            'social.facebook' => ['nullable', 'url'],
            'social.instagram' => ['nullable', 'url'],
            'social.youtube' => ['nullable', 'url'],
        ], [
            'phone1.regex' => 'Enter a 10-digit mobile number without +91.',
            'phone2.regex' => 'Enter a 10-digit mobile number without +91.',
            'whatsapp.regex' => 'WhatsApp number must be 91 followed by the 10-digit mobile number.',
        ]);

        Setting::put([
            'phones' => array_values(array_filter([$data['phone1'], $data['phone2'] ?? null])),
            'whatsapp' => $data['whatsapp'],
            'email' => $data['email'],
            'address' => $data['address'],
            'address_hi' => $data['address_hi'] ?? '',
            'doctor.experience_years' => (int) $data['experience_years'],
            'timings' => collect($data['timings'])->filter(fn ($t) => filled($t['days']) && filled($t['hours']))->values()->all(),
            'social' => [
                'facebook' => $data['social']['facebook'] ?? '#',
                'instagram' => $data['social']['instagram'] ?? '#',
                'youtube' => $data['social']['youtube'] ?? '#',
            ],
        ]);

        return back()->with('success', 'Settings saved. The website now shows the new details.');
    }
}
