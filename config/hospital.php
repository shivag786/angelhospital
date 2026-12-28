<?php

/*
|--------------------------------------------------------------------------
| Hospital profile
|--------------------------------------------------------------------------
| Central place for the contact details shown across the website.
| Edit here (or via .env) instead of hunting through the Blade views.
*/

return [
    'name' => 'Angel Multispeciality & Cancer Hospital',
    'short_name' => 'Angel Hospital',
    'name_hi' => 'एंजल मल्टीस्पेशलिटी एण्ड कैंसर हॉस्पिटल',
    'tagline' => 'Your Health. Our Commitment.',
    'website' => 'angelhospital.com',

    'doctor' => [
        'name' => 'Dr. Vinod Kumar Mudgal',
        'name_hi' => 'डॉ. विनोद मुदगल',
        'degrees' => 'MBBS, MS (General Surgery), MCh (Surgical Oncology)',
        'title' => 'Onco Surgeon & Cancer Specialist',
        'experience_years' => 14,
        'reg_no' => 'MP-9753',
        // Drop a portrait at public/images/doctor.jpg and it will be used automatically.
        'photo' => 'images/doctor.jpg',
        'education' => [
            ['title' => 'MCh (Surgical Oncology)', 'institution' => 'Cancer Institute (WIA), Adyar, Chennai', 'year' => '2017'],
            ['title' => 'MS (General Surgery)', 'institution' => 'S.S. Medical College, Rewa', 'year' => '2012'],
            ['title' => 'MBBS', 'institution' => 'G.R. Medical College, Gwalior', 'year' => '2007'],
        ],
        'training' => [
            'Cancer Institute (WIA), Adyar, Chennai',
            'Tata Memorial Hospital, Mumbai',
            'HCG, Regency Hospital, Kanpur',
            'Cancer Hospital & Research Institute, Gwalior',
        ],
        'memberships' => ['Association of Surgeons of India', 'Association of Surgical Oncology, India'],
        'interests' => ['Head & Neck Cancers', 'Gynaecologic Cancers', 'Gastrointestinal Cancers'],
        'publication' => 'Published a paper in a Dr. M.G.R. medical publication',
        'expertise' => [
            ['icon' => 'fa-head-side-cough', 'title' => 'Head & Neck Cancer', 'text' => 'Commando surgery, wide excision, laryngectomy and reconstruction'],
            ['icon' => 'fa-ribbon', 'title' => 'Breast Cancer', 'text' => 'Breast-conserving surgery, reconstruction and radical mastectomy'],
            ['icon' => 'fa-lungs', 'title' => 'Thoracic Cancer', 'text' => 'Video-assisted thoracic surgery, lung lobectomy, oesophagectomy and thymoma surgery'],
            ['icon' => 'fa-bacteria', 'title' => 'Gastrointestinal Cancer', 'text' => 'Laparoscopic colorectal surgery, stomach cancer surgery, Whipple surgery, and major liver and gallbladder resections'],
            ['icon' => 'fa-venus', 'title' => 'Gynaecologic Cancer', 'text' => 'Minimally invasive surgery and radical resection of ovarian and uterine cancers'],
            ['icon' => 'fa-droplet', 'title' => 'Genitourinary Cancer', 'text' => 'Kidney tumour surgery, and endoscopic and radical surgery for bladder cancer'],
            ['icon' => 'fa-bone', 'title' => 'Bone & Soft Tissue Tumours', 'text' => 'Limb-salvage surgery with megaprosthesis'],
        ],
    ],

    'established' => '19 September 2024',
    'building_photo' => 'images/hospital-building.jpg',
    'videos' => ['videos/hospital-tour-1.mp4', 'videos/hospital-tour-2.mp4'],

    // Homepage achievement highlights.
    'achievements' => [
        ['icon' => 'fa-user-doctor', 'count' => 250, 'suffix' => '+', 'label' => 'Successful surgical procedures'],
        ['icon' => 'fa-ribbon', 'count' => 1000, 'suffix' => '+', 'label' => 'Cancer patients cared for'],
    ],

    // ---------- Hospital content (from the website content draft) ----------
    'about' => [
        'Angel Multispeciality & Cancer Hospital, Gwalior, is dedicated to providing comprehensive healthcare services with a focus on advanced surgical treatment, cancer care and patient-centred medical services. Our hospital brings together modern medical infrastructure, specialised surgical facilities and compassionate patient care under one roof.',
        'We strive to provide quality healthcare through a combination of advanced technology, surgical expertise, dedicated medical professionals and personalised attention to every patient. Our mission is to make comprehensive and specialised healthcare accessible to patients with a commitment to safety, trust and excellence.',
    ],

    'mission' => 'To deliver quality and affordable healthcare through advanced medical facilities, specialised surgical care and compassionate service.',
    'vision' => 'To become a trusted centre for multispeciality healthcare and comprehensive cancer care, bringing hope, healing and better healthcare services to every patient.',

    'facilities' => [
        ['icon' => 'fa-heart-pulse', 'title' => 'Intensive Care Unit (ICU)', 'text' => 'Dedicated critical care facilities with advanced patient monitoring and life-support systems for patients requiring specialised medical attention.'],
        ['icon' => 'fa-truck-medical', 'title' => 'Emergency Department', 'text' => 'Emergency assessment, medical intervention and stabilisation facilities for patients requiring urgent medical attention.'],
        ['icon' => 'fa-user-injured', 'title' => 'Trauma & Burn Unit', 'text' => 'Facilities for the assessment and management of traumatic injuries, accident cases and burn injuries.'],
        ['icon' => 'fa-bed-pulse', 'title' => 'Modular Operation Theatre', 'text' => 'Modern surgical infrastructure designed to support specialised and complex surgical procedures in a controlled sterile environment.'],
        ['icon' => 'fa-hand-holding-medical', 'title' => 'Cancer Care & Rehabilitation Centre', 'text' => 'Comprehensive surgical cancer care, post-operative support, rehabilitation and guidance for patients throughout their treatment journey.'],
    ],

    'surgical_specialities' => [
        ['icon' => 'fa-head-side-cough', 'title' => 'Head & Neck Oncology', 'items' => ['Head and Neck Cancer Surgery', 'Surgical management of head and neck tumours']],
        ['icon' => 'fa-ribbon', 'title' => 'Breast Surgery', 'items' => ['Breast Cancer Surgery', 'Modified Radical Mastectomy (MRM)', 'Breast Reconstruction Surgery', 'Breast Fibromatosis Surgery']],
        ['icon' => 'fa-bacteria', 'title' => 'Gastrointestinal & Pancreatic Surgery', 'items' => ['Pancreatic Surgery', 'Rectal Cancer Surgery', 'Gallbladder Cancer Surgery', 'Gallbladder Stone Surgery', 'Liver Resection Surgery']],
        ['icon' => 'fa-venus', 'title' => 'Gynaecological Surgery', 'items' => ['Ovarian Cyst Surgery', 'Ovarian Tumour Surgery', 'Uterine Cancer Surgery', 'Hysterectomy']],
        ['icon' => 'fa-droplet', 'title' => 'Urological Surgery', 'items' => ['Kidney Surgery', 'Urinary Bladder Tumour Surgery']],
        ['icon' => 'fa-bone', 'title' => 'Bone & Soft Tissue Oncology', 'items' => ['Bone Cancer Surgery', 'Soft Tissue Sarcoma Surgery']],
        ['icon' => 'fa-kit-medical', 'title' => 'Other Multispeciality Surgical Procedures', 'items' => ['Surgical treatment for other medical conditions based on individual patient requirements.']],
    ],

    'approach' => [
        ['icon' => 'fa-stethoscope', 'text' => 'Accurate clinical evaluation and diagnosis'],
        ['icon' => 'fa-clipboard-list', 'text' => 'Individualised treatment planning'],
        ['icon' => 'fa-bed-pulse', 'text' => 'Advanced surgical care'],
        ['icon' => 'fa-file-medical', 'text' => 'Pre-operative assessment and preparation'],
        ['icon' => 'fa-wave-square', 'text' => 'Post-operative monitoring and recovery'],
        ['icon' => 'fa-person-walking', 'text' => 'Rehabilitation and follow-up care'],
        ['icon' => 'fa-people-roof', 'text' => 'Compassionate support for patients and families'],
    ],

    'why_choose' => [
        ['icon' => 'fa-hospital', 'text' => 'Multispeciality healthcare services under one roof'],
        ['icon' => 'fa-ribbon', 'text' => 'Dedicated cancer care and surgical facilities'],
        ['icon' => 'fa-user-doctor', 'text' => 'Experience in complex surgical procedures'],
        ['icon' => 'fa-bed-pulse', 'text' => 'Modern modular operation theatre'],
        ['icon' => 'fa-heart-pulse', 'text' => 'ICU and emergency care facilities'],
        ['icon' => 'fa-user-injured', 'text' => 'Trauma and burn management'],
        ['icon' => 'fa-notes-medical', 'text' => 'Comprehensive post-operative care'],
        ['icon' => 'fa-hand-holding-heart', 'text' => 'Patient-focused treatment approach'],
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
