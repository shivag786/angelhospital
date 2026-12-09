<?php

/*
|--------------------------------------------------------------------------
| Hospital profile
|--------------------------------------------------------------------------
| Central place for the contact details shown across the website.
| Edit here (or via .env) instead of hunting through the Blade views.
*/

return [
    'name' => 'Angel Multispeciality & Cancer Care Hospital',
    'short_name' => 'Angel Hospital',
    'name_hi' => 'एंजल मल्टीस्पेशलिटी एण्ड कैंसर केयर हॉस्पिटल',
    'tagline' => 'Advanced Cancer Care, Delivered with Compassion',

    'doctor' => [
        'name' => 'Dr. Vinod Kumar Mudgal',
        'name_hi' => 'डॉ. विनोद मुदगल',
        'degrees' => 'MBBS, MS (General Surgery), MCh (Surgical Oncology)',
        'title' => 'Onco Surgeon & Cancer Specialist',
        'experience_years' => 14,
        'reg_no' => 'MP-9753',
        // Drop a portrait at public/images/doctor.jpg and it will be used automatically.
        'photo' => 'images/doctor.jpg',
    ],

    'phones' => ['7358630599', '7338984542'],
    'whatsapp' => '917358630599',
    'email' => env('HOSPITAL_EMAIL', 'info@angelhospital.in'),

    'address' => 'Adarsh Mill Road Tiraha, Near Naya Bahodapur Police Station, Central Jail Road, Lashkar, Gwalior - 474012 (M.P.)',
    'address_hi' => 'आदर्श मिल रोड तिराहा, नया बहोड़ापुर पुलिस स्टेशन के पास, सेन्ट्रल जेल रोड, लश्कर, ग्वालियर-474012 (म.प्र.)',
    'map_query' => 'Angel Multispeciality and Cancer Care Hospital, Central Jail Road, Lashkar, Gwalior',

    'timings' => [
        ['days' => 'Monday - Saturday', 'hours' => '10:00 AM - 07:00 PM'],
        ['days' => 'Sunday', 'hours' => 'By Appointment'],
        ['days' => 'Emergency', 'hours' => '24 x 7'],
    ],

    'social' => [
        'facebook' => '#',
        'instagram' => '#',
        'youtube' => '#',
    ],
];
